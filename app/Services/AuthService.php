<?php

namespace App\Services;

use App\Enums\Perangkat;
use App\Enums\Role;
use App\Enums\StatusAkun;
use App\Exceptions\AksesAkunDitolakException;
use App\Exceptions\BusinessRuleException;
use App\Exceptions\LayananTidakTersediaException;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Timebox;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    private const ROLE_STAFF = [Role::SuperAdmin, Role::Guru];

    /** Kolom yang menentukan boleh tidaknya akun masuk. */
    private const KOLOM_KREDENSIAL = ['password', 'email', 'username', 'google_sub', 'status'];

    private const TAUTAN_RESET_PER_JAM = 3;

    /** Lebih lama dari satu kali hashing password, supaya waktu respons tidak membedakan email terdaftar dan tidak. */
    private const MIKRODETIK_RESPONS_RESET = 1_000_000;

    public function __construct(
        private readonly MediaService $media,
        private readonly GoogleIdTokenVerifier $google,
        private readonly WaliMuridService $waliMurid,
        private readonly Timebox $timebox,
    ) {}

    /**
     * Login password hanya untuk Kepala Sekolah; guru tidak punya password dan mendapat balasan yang sama dengan
     * email yang tidak terdaftar. Status akun baru dicek setelah password terbukti benar, supaya orang yang tidak
     * tahu password tidak bisa mengetahui status akun seseorang.
     *
     * @return array{token: string, user: User}
     *
     * @throws AksesAkunDitolakException
     */
    public function loginStaff(string $email, string $password, Perangkat $perangkat): array
    {
        $user = User::query()->with('guru')->where('email', $email)->where('role', Role::SuperAdmin)->first();

        if (! $this->passwordCocok($user, $password)) {
            throw ValidationException::withMessages(['email' => ['Email atau password salah.']]);
        }

        $this->pastikanAktif($user);

        return ['token' => $this->buatToken($user, $perangkat), 'user' => $user];
    }

    /**
     * Login wali murid dengan NIS anak sebagai username. Akun yang masih memakai password awal tetap mendapat
     * token, tetapi hanya bisa mengganti password sampai `wajib_ganti_password` bernilai false.
     *
     * @return array{token: string, user: User}
     *
     * @throws AksesAkunDitolakException
     */
    public function loginWali(string $username, string $password, Perangkat $perangkat): array
    {
        $user = User::query()->where('username', $username)->where('role', Role::WaliMurid)->first();

        if (! $this->passwordCocok($user, $password)) {
            throw ValidationException::withMessages(['username' => ['NIS atau password salah.']]);
        }

        $this->pastikanAktif($user);

        return ['token' => $this->buatToken($user, $perangkat), 'user' => $user];
    }

    /**
     * Login guru dan Kepala Sekolah dengan ID token Google. Google hanya membuktikan pemilik email; akunnya tetap
     * harus sudah dibuat Kepala Sekolah, jadi login ini tidak pernah membuat akun. `sub` Google disimpan saat login
     * pertama, dan login berikutnya harus dari akun Google yang sama.
     *
     * @return array{token: string, user: User}
     *
     * @throws AksesAkunDitolakException
     * @throws LayananTidakTersediaException
     */
    public function loginGoogle(string $idToken, Perangkat $perangkat): array
    {
        $profil = $this->google->verifikasi($idToken);

        if ($profil === null) {
            throw ValidationException::withMessages(['credential' => ['Login Google tidak valid atau sudah kedaluwarsa. Coba masuk dengan Google lagi.']]);
        }

        if (! $profil['email_verified']) {
            throw ValidationException::withMessages(['credential' => ['Email akun Google ini belum terverifikasi. Gunakan akun Google yang emailnya sudah terverifikasi.']]);
        }

        $user = User::query()->with('guru')->where('email', $profil['email'])->whereIn('role', self::ROLE_STAFF)->first();

        if ($user === null) {
            throw ValidationException::withMessages(['credential' => ['Akun Google ini tidak terdaftar sebagai guru atau Kepala Sekolah. Minta Kepala Sekolah mendaftarkan email Google Anda.']]);
        }

        // Akun yang terhapus tetap memegang unique index, jadi ikut diperiksa.
        $subDipakaiAkunLain = User::withTrashed()->where('google_sub', $profil['sub'])->whereKeyNot($user->id)->exists();

        if (($user->google_sub !== null && $user->google_sub !== $profil['sub']) || $subDipakaiAkunLain) {
            throw ValidationException::withMessages(['credential' => ['Email ini sudah terhubung dengan akun Google lain. Hubungi Kepala Sekolah untuk memperbarui email akun Anda.']]);
        }

        // Untuk email di luar Gmail dan Google Workspace (klaim `hd`), Google hanya mencatat verifikasi saat akun dibuat;
        // alamatnya bisa sudah berpindah pemilik. Login berikutnya aman karena dicocokkan lewat `sub`.
        if ($user->google_sub === null && ! $profil['dikelola_google']) {
            throw ValidationException::withMessages(['credential' => ['Akun Google ini menggunakan email di luar Gmail dan Google Workspace. Minta Kepala Sekolah mendaftarkan alamat Gmail Anda.']]);
        }

        $this->pastikanAktif($user);

        $user->google_sub ??= $profil['sub'];

        return ['token' => $this->buatToken($user, $perangkat), 'user' => $user];
    }

    /**
     * @throws AksesAkunDitolakException
     */
    public function pastikanAktif(User $user): void
    {
        if ($user->status !== StatusAkun::Aktif) {
            throw AksesAkunDitolakException::untuk($user->status);
        }
    }

    /**
     * Reset password, ganti email, dan penonaktifan akun mencabut semua token. Kalau salah satunya selesai setelah
     * kredensial diperiksa, token baru tidak boleh terbit dari kredensial lama itu.
     *
     * @throws BusinessRuleException
     */
    private function buatToken(User $user, Perangkat $perangkat): string
    {
        return DB::transaction(function () use ($user, $perangkat): string {
            $this->pastikanKredensialTetap($user);
            $user->forceFill(['last_login_at' => now()])->save();

            return $user->createToken($perangkat->value)->plainTextToken;
        });
    }

    /**
     * Harus dipanggil di dalam transaksi; baris akunnya dikunci sampai transaksi selesai.
     *
     * @throws BusinessRuleException
     */
    private function pastikanKredensialTetap(User $user): void
    {
        $terkini = User::query()->lockForUpdate()->find($user->id);

        foreach (self::KOLOM_KREDENSIAL as $kolom) {
            if ($terkini?->getRawOriginal($kolom) !== $user->getRawOriginal($kolom)) {
                throw new BusinessRuleException('Data login akun ini baru saja diubah. Masuk lagi dengan data yang terbaru.');
            }
        }
    }

    /**
     * Satu token FCM mewakili satu HP. Login lama di HP itu bisa tertinggal di server (keluar saat tidak ada internet),
     * jadi tokennya dilepas dari sana supaya notifikasi satu keluarga tidak tampil di HP yang sudah dipakai akun lain.
     */
    public function daftarkanPerangkat(User $user, string $fcmToken): void
    {
        $login = $user->currentAccessToken();

        DB::transaction(function () use ($login, $fcmToken): void {
            PersonalAccessToken::query()->where('fcm_token', $fcmToken)->whereKeyNot($login->getKey())->update(['fcm_token' => null]);
            $login->forceFill(['fcm_token' => $fcmToken])->save();
        });
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    /**
     * Hanya Kepala Sekolah yang dikirimi tautan: guru login lewat Google, dan wali murid tidak punya email serta
     * meminta reset password ke sekolah. Hasil dan waktu responsnya tidak dibedakan ke klien supaya keberadaan email
     * tidak bocor. Lewat batas per jam, tautan terakhir yang sudah dikirim tetap berlaku.
     */
    public function kirimTautanResetPassword(string $email): void
    {
        $this->timebox->call(function () use ($email): void {
            if ($this->akunPassword($email) !== null) {
                RateLimiter::attempt("tautan-reset:{$email}", self::TAUTAN_RESET_PER_JAM, fn () => Password::broker()->sendResetLink(['email' => $email]), 3600);
            }
        }, self::MIKRODETIK_RESPONS_RESET);
    }

    public function resetPassword(string $token, string $email, string $passwordBaru): void
    {
        $status = $this->timebox->call(fn (): string => $this->akunPassword($email) === null
            ? Password::INVALID_USER
            : Password::broker()->reset(
                ['token' => $token, 'email' => $email, 'password' => $passwordBaru],
                fn (User $user, string $password) => DB::transaction(function () use ($user, $password): void {
                    User::query()->lockForUpdate()->findOrFail($user->id);
                    $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                    $user->tokens()->delete();
                }),
            ), self::MIKRODETIK_RESPONS_RESET);

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => ['Tautan reset password tidak valid atau sudah kedaluwarsa. Minta tautan baru dari halaman lupa password.'],
            ]);
        }
    }

    /**
     * @param  array{name: string, no_hp?: string|null}  $data
     */
    public function perbaruiProfil(User $user, array $data, ?UploadedFile $avatar): User
    {
        $avatarLama = $user->avatar_path;

        $this->media->denganGambar($avatar, MediaService::DISK_PUBLIK, 'avatar', fn (?string $avatarBaru) => $user->fill([
            'name' => $data['name'],
            'no_hp' => $data['no_hp'] ?? $user->no_hp,
            'avatar_path' => $avatarBaru ?? $avatarLama,
        ])->save());

        if ($avatar !== null) {
            $this->media->hapus($avatarLama, MediaService::DISK_PUBLIK);
        }

        return $user;
    }

    /**
     * Sesi lain (perangkat lain) ikut dikeluarkan; sesi yang sedang dipakai tetap berlaku. Setelah wali mengganti
     * password awalnya, anak-anaknya hanya bisa ditautkan ke akun lain oleh Kepala Sekolah.
     *
     * @throws BusinessRuleException password diubah dari tempat lain setelah password lama diperiksa
     */
    public function gantiPassword(User $user, string $passwordBaru): void
    {
        DB::transaction(function () use ($user, $passwordBaru): void {
            $this->pastikanKredensialTetap($user);
            $user->forceFill(['password' => $passwordBaru, 'wajib_ganti_password' => false])->save();
            $user->tokens()->whereKeyNot($user->currentAccessToken()->getKey())->delete();

            if ($user->waliMurid !== null) {
                $this->waliMurid->kunciTautanAnak($user->waliMurid);
            }
        });
    }

    /**
     * Akun yang tidak ditemukan (termasuk role yang bukan milik endpoint login) atau tanpa password tetap melewati
     * Hash::check terhadap hash palsu, supaya waktu respons tidak membedakan akun ada dan tidak ada.
     *
     * @phpstan-assert-if-true User $user
     */
    private function passwordCocok(?User $user, string $password): bool
    {
        $hashAkun = $user?->password;
        $cocok = Hash::check($password, $hashAkun ?? $this->hashPalsu());

        return $cocok && $hashAkun !== null;
    }

    /**
     * Dibuat sekali lalu disimpan di cache: membuat hash di setiap request justru membuat jalur akun tidak ada
     * dua kali lebih lambat. Cost ada di kunci cache, jadi hash ikut dibuat ulang kalau BCRYPT_ROUNDS berubah.
     */
    private function hashPalsu(): string
    {
        return Cache::rememberForever(
            'auth:hash-palsu:'.Hash::getDefaultDriver().':'.config('hashing.bcrypt.rounds'),
            fn (): string => Hash::make(Str::random(40)),
        );
    }

    private function akunPassword(string $email): ?User
    {
        return User::query()
            ->where('email', $email)
            ->where('role', Role::SuperAdmin)
            ->whereNotNull('password')
            ->first();
    }
}
