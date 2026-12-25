<?php

namespace App\Providers;

use App\Enums\KodeError;
use App\Enums\Perangkat;
use App\Http\Requests\Auth\LoginWaliRequest;
use App\Http\Requests\Pendaftaran\StatusPendaftaranPublikRequest;
use App\Models\User;
use App\Services\MediaService;
use App\Support\IpDikenal;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Closure;
use Dedoc\Scramble\Scramble;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator as ValidatorLaravel;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

class AppServiceProvider extends ServiceProvider
{
    private const BATAS_LOGIN_STAFF_PER_AKUN_PER_MENIT = 3;

    private const BATAS_LOGIN_STAFF_PER_IP_PER_MENIT = 10;

    private const BATAS_GAGAL_LOGIN_STAFF_PER_AKUN_PER_JAM = 20;

    private const BATAS_LOGIN_GOOGLE_PER_IP_PER_MENIT = 10;

    private const BATAS_RESET_PASSWORD_PER_IP_PER_MENIT = 5;

    private const BATAS_GAGAL_PASSWORD_LAMA_PER_JAM = 10;

    private const BATAS_GAGAL_PASSWORD_LAMA_PER_HARI = 30;

    private const BATAS_LOGIN_WALI_PER_AKUN_PER_MENIT = 5;

    private const BATAS_LOGIN_WALI_PER_IP_PER_MENIT = 20;

    private const BATAS_GAGAL_LOGIN_WALI_PER_AKUN_PER_JAM = 10;

    private const BATAS_GAGAL_LOGIN_WALI_PER_AKUN_PER_HARI = 30;

    private const BATAS_GAGAL_LOGIN_WALI_PER_IP_PER_HARI = 300;

    private const BATAS_TAMBAH_ANAK_PER_MENIT = 5;

    private const BATAS_GAGAL_TAMBAH_ANAK_PER_NIS_PER_HARI = 10;

    private const BATAS_GAGAL_TAMBAH_ANAK_PER_AKUN_PER_HARI = 20;

    private const BATAS_GAGAL_NIK_ANAK_PER_HARI = 10;

    private const BATAS_ABSEN_PER_MENIT = 10;

    private const BATAS_PDF_PER_MENIT = 30;

    private const BATAS_UNGGAH_FOTO_PER_MENIT = 30;

    private const BATAS_API_PER_MENIT = 120;

    private const BATAS_PENDAFTARAN_PER_JAM = 3;

    private const BATAS_PENDAFTARAN_PER_HARI = 10;

    private const BATAS_KIRIM_FORMULIR_PENDAFTARAN_PER_MENIT = 10;

    private const BATAS_CEK_STATUS_PENDAFTARAN_PER_MENIT = 10;

    private const BATAS_GAGAL_CEK_STATUS_PER_KODE_PER_HARI = 20;

    private const BATAS_GAGAL_CEK_STATUS_PER_IP_PER_HARI = 50;

    private const PANJANG_MINIMAL_PASSWORD = 8;

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        // Bawaan Carbon menulis JSON dalam UTC ("...Z"); kontrak A7 meminta offset +07:00.
        Carbon::serializeUsing(
            fn (CarbonInterface $waktu): string => $waktu->copy()->setTimezone(config('app.timezone'))->toIso8601String(),
        );

        Password::defaults(fn () => Password::min(self::PANJANG_MINIMAL_PASSWORD)->letters()->numbers());

        Sanctum::authenticateAccessTokensUsing(function (PersonalAccessToken $token, bool $sah): bool {
            $batas = $token->name === Perangkat::Mobile->value ? 'sanctum.batas_tidak_dipakai_mobile' : 'sanctum.batas_tidak_dipakai';

            return $sah && ($token->last_used_at ?? $token->created_at)->gt(now()->subMinutes((int) config($batas)));
        });

        // Tanpa ini, Resource yang relasinya di-eager load ditulis `allOf: [$ref, { required: [...] }]`, dan
        // openapi-typescript menerjemahkan bagian kedua menjadi `Record<string, never>` sehingga semua field
        // Resource bertipe never di FE. Field relasi tetap terdokumentasi (opsional) di skema Resource.
        Scramble::configure()->withoutEagerLoadAnalysis();

        // PDF di sini tidak memakai JavaScript, sedangkan bawaan laravel-dompdf mengizinkannya.
        config(['dompdf.options.enable_javascript' => false]);

        $this->daftarkanGate();
        $this->daftarkanLimiterAkun();
        $this->daftarkanLimiterFitur();
        $this->daftarkanPesanUnggahanGagal();
    }

    /**
     * Pesan `uploaded` bawaan tidak menyebut sebab. File yang ditolak PHP (melebihi `upload_max_filesize`, terputus,
     * atau gagal ditulis) tidak pernah sampai ke aturan `max` aplikasi, jadi sebabnya dibaca dari kode galat file.
     */
    private function daftarkanPesanUnggahanGagal(): void
    {
        Validator::replacer('uploaded', function (string $pesan, string $atribut, string $aturan, array $parameter, ValidatorLaravel $validator): string {
            $file = Arr::get($validator->getData(), $atribut);

            return str_replace(':sebab', MediaService::sebabGagalUnggah($file instanceof UploadedFile ? $file : null), $pesan);
        });
    }

    private function daftarkanGate(): void
    {
        Gate::define('viewApiDocs', fn (?User $user = null): bool => ! $this->app->isProduction());
    }

    /**
     * Batas B7 untuk percobaan kredensial. Kegagalan dihitung per akun tanpa IP, supaya berganti IP tidak menambah jatah
     * tebakan; IP yang pernah berhasil masuk dihitung terpisah (`IpDikenal`) supaya pemilik akun tidak ikut terkunci.
     */
    private function daftarkanLimiterAkun(): void
    {
        // Batas per IP mencegah satu sumber mencoba banyak email/NIS berbeda. Batas per IP wali lebih longgar karena
        // banyak wali bisa berbagi satu IP (wifi sekolah, NAT operator seluler), sedangkan staff hanya belasan orang.
        RateLimiter::for('login-staff', function (Request $request) {
            $email = User::normalkanEmail(self::teks($request, 'email'));

            return [
                Limit::perMinute(self::BATAS_LOGIN_STAFF_PER_AKUN_PER_MENIT)->by("akun:{$email}|".self::ip($request)),
                Limit::perMinute(self::BATAS_LOGIN_STAFF_PER_IP_PER_MENIT)->by('ip:'.self::ip($request)),
                Limit::perHour(self::BATAS_GAGAL_LOGIN_STAFF_PER_AKUN_PER_JAM)
                    ->by('gagal-jam:'.IpDikenal::lingkup("staff:{$email}", self::ip($request)))->after(self::gagal(...)),
            ];
        });

        // Email baru diketahui setelah ID token diverifikasi, jadi login Google hanya bisa dibatasi per IP.
        RateLimiter::for('login-google', fn (Request $request) => Limit::perMinute(self::BATAS_LOGIN_GOOGLE_PER_IP_PER_MENIT)
            ->by('ip:'.self::ip($request)));

        // Hanya respons 422 (NIS atau password salah) yang dihitung, sehingga login yang berhasil tidak mengurangi jatah.
        RateLimiter::for('login-wali', function (Request $request) {
            $akun = LoginWaliRequest::normalkanUsername(self::teks($request, 'username'));
            $lingkup = IpDikenal::lingkup("wali:{$akun}", self::ip($request));

            return [
                Limit::perMinute(self::BATAS_LOGIN_WALI_PER_AKUN_PER_MENIT)->by("akun:{$akun}|".self::ip($request)),
                Limit::perMinute(self::BATAS_LOGIN_WALI_PER_IP_PER_MENIT)->by('ip:'.self::ip($request)),
                Limit::perHour(self::BATAS_GAGAL_LOGIN_WALI_PER_AKUN_PER_JAM)->by("gagal-jam:{$lingkup}")->after(self::gagal(...)),
                Limit::perDay(self::BATAS_GAGAL_LOGIN_WALI_PER_AKUN_PER_HARI)->by("gagal-hari:{$lingkup}")->after(self::gagal(...)),
                // Satu password yang dicoba ke banyak NIS tidak pernah menyentuh batas per akun. Wali yang pernah masuk dari
                // IP ini tidak ikut terkunci oleh kegagalan orang lain di wifi yang sama.
                ...(IpDikenal::dikenal("wali:{$akun}", $request->ip()) ? [] : [
                    Limit::perDay(self::BATAS_GAGAL_LOGIN_WALI_PER_IP_PER_HARI)->by('gagal-ip:'.self::ip($request))->after(self::gagal(...)),
                ]),
            ];
        });

        RateLimiter::for('reset-password', fn (Request $request) => Limit::perMinute(self::BATAS_RESET_PASSWORD_PER_IP_PER_MENIT)
            ->by('ip:'.self::ip($request)));

        // Pemegang token yang ditinggal terbuka tidak boleh menebak password lama tanpa batas.
        RateLimiter::for('ganti-password', fn (Request $request) => [
            Limit::perHour(self::BATAS_GAGAL_PASSWORD_LAMA_PER_JAM)->by('jam:'.self::kunciUser($request))->after(self::galatDi('current_password')),
            Limit::perDay(self::BATAS_GAGAL_PASSWORD_LAMA_PER_HARI)->by('hari:'.self::kunciUser($request))->after(self::galatDi('current_password')),
        ]);

        // Batas per NIS mencegah tanggal lahir satu anak ditebak bergantian dari banyak akun wali; batas per akun mencegah
        // satu akun mencoba banyak NIS.
        RateLimiter::for('tambah-anak', fn (Request $request) => [
            Limit::perMinute(self::BATAS_TAMBAH_ANAK_PER_MENIT)->by(self::kunciUser($request)),
            Limit::perDay(self::BATAS_GAGAL_TAMBAH_ANAK_PER_NIS_PER_HARI)
                ->by('gagal-nis:'.LoginWaliRequest::normalkanUsername(self::teks($request, 'nis')))->after(self::gagal(...)),
            Limit::perDay(self::BATAS_GAGAL_TAMBAH_ANAK_PER_AKUN_PER_HARI)->by('gagal-akun:'.self::kunciUser($request))->after(self::gagal(...)),
        ]);

        // NIK yang ditolak karena sudah dipakai memberi tahu bahwa NIK itu terdaftar, jadi percobaannya dibatasi.
        RateLimiter::for('lengkapi-anak', fn (Request $request) => Limit::perDay(self::BATAS_GAGAL_NIK_ANAK_PER_HARI)
            ->by(self::kunciUser($request))->after(self::galatDi('nik')));
    }

    /**
     * Batas B7 selain kredensial. Limiter `api` dihitung per user untuk request yang sudah login dan per IP untuk yang
     * belum.
     */
    private function daftarkanLimiterFitur(): void
    {
        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(self::BATAS_API_PER_MENIT)->by(self::kunciUser($request)));

        // Formulir yang isiannya belum benar boleh diperbaiki dan dikirim lagi tanpa mengurangi jatah pendaftaran.
        RateLimiter::for('pendaftaran', function (Request $request) {
            $isianBenar = fn (Response $respons): bool => self::isi($respons)['code'] !== KodeError::ValidationError->value;

            return [
                Limit::perMinute(self::BATAS_KIRIM_FORMULIR_PENDAFTARAN_PER_MENIT)->by('kirim:'.self::kunciUser($request)),
                Limit::perHour(self::BATAS_PENDAFTARAN_PER_JAM)->by('daftar:'.self::kunciUser($request))->after($isianBenar),
                Limit::perDay(self::BATAS_PENDAFTARAN_PER_HARI)->by('daftar-hari:'.self::kunciUser($request))->after($isianBenar),
            ];
        });

        // Kode pendaftaran berurutan dan tanggal lahir anak hanya berkisar satu-dua tahun, jadi percobaan dibatasi per IP
        // dan per kode. Kode dibaca dari query seperti di `StatusPendaftaranPublikRequest`: `input()` mendahulukan isi
        // JSON, sehingga kode asal di body membuat setiap tebakan terhitung sebagai kode lain.
        RateLimiter::for('status-pendaftaran', function (Request $request) {
            $kode = $request->query('kode');
            $kode = StatusPendaftaranPublikRequest::normalkanKode(is_string($kode) ? $kode : '');
            $tidakCocok = fn (Response $respons): bool => $respons->getStatusCode() === Response::HTTP_NOT_FOUND;

            return [
                Limit::perMinute(self::BATAS_CEK_STATUS_PENDAFTARAN_PER_MENIT)->by(self::ip($request)),
                Limit::perDay(self::BATAS_GAGAL_CEK_STATUS_PER_KODE_PER_HARI)
                    ->by('gagal-kode:'.IpDikenal::lingkup("ppdb:{$kode}", self::ip($request)))->after($tidakCocok),
                Limit::perDay(self::BATAS_GAGAL_CEK_STATUS_PER_IP_PER_HARI)->by('gagal-ip:'.self::ip($request))->after($tidakCocok),
            ];
        });

        RateLimiter::for('absen', fn (Request $request) => Limit::perMinute(self::BATAS_ABSEN_PER_MENIT)->by(self::kunciUser($request)));

        // Membuat PDF dan mengolah foto memakai CPU dan memori jauh lebih banyak daripada request biasa.
        RateLimiter::for('pdf', fn (Request $request) => Limit::perMinute(self::BATAS_PDF_PER_MENIT)->by(self::kunciUser($request)));
        RateLimiter::for('unggah-foto', fn (Request $request) => Limit::perMinute(self::BATAS_UNGGAH_FOTO_PER_MENIT)->by(self::kunciUser($request)));
    }

    private static function kunciUser(Request $request): string
    {
        return $request->user() === null ? 'ip:'.self::ip($request) : 'user:'.$request->user()->getAuthIdentifier();
    }

    private static function ip(Request $request): string
    {
        return IpDikenal::blok($request->ip());
    }

    /**
     * Limiter berjalan sebelum validasi, jadi isian bisa saja berupa array.
     */
    private static function teks(Request $request, string $kunci): string
    {
        $isi = $request->input($kunci);

        return is_string($isi) ? $isi : '';
    }

    private static function gagal(Response $respons): bool
    {
        return $respons->getStatusCode() === Response::HTTP_UNPROCESSABLE_ENTITY;
    }

    /**
     * @return Closure(Response): bool
     */
    private static function galatDi(string $field): Closure
    {
        return fn (Response $respons): bool => isset(self::isi($respons)['errors'][$field]);
    }

    /**
     * @return array{code: string|null, errors: array<string, list<string>>|null}
     */
    private static function isi(Response $respons): array
    {
        $data = $respons instanceof JsonResponse ? $respons->getData(true) : [];

        return ['code' => $data['code'] ?? null, 'errors' => $data['errors'] ?? null];
    }
}
