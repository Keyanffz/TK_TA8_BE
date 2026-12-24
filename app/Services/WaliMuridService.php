<?php

namespace App\Services;

use App\Enums\Hubungan;
use App\Enums\Role;
use App\Enums\StatusAkun;
use App\Enums\StatusMurid;
use App\Exceptions\BusinessRuleException;
use App\Models\Murid;
use App\Models\User;
use App\Models\WaliMurid;
use App\Notifications\AnakTertautNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class WaliMuridService
{
    /** Satu pesan untuk NIS dan tanggal lahir, supaya percobaan tidak bisa memastikan NIS mana yang terdaftar. */
    public const PESAN_NIS_TIDAK_COCOK = 'NIS atau tanggal lahir anak tidak cocok, atau akun walinya sudah diatur sekolah. Periksa kembali NIS di kartu akun, atau minta Kepala Sekolah menautkan akun Anda.';

    /**
     * Akun wali untuk murid aktif yang belum tertaut ke wali mana pun, dibuat saat Kepala Sekolah mengisi NIS-nya
     * (`NisMuridService::isi()`): username NIS murid, password awal tanggal lahir anak (DDMMYYYY) yang wajib diganti saat
     * login pertama, dan nama kontak utama dari formulir (atau "Wali <nama panggilan>" kalau kosong) sampai wali
     * melengkapi profilnya. Wali ini menjadi kontak utama murid.
     * Pengisian NIS massal mengirim hash password awal yang sudah dibuat di luar transaksi (`$hashPasswordAwal`), karena
     * hashing ratusan password memakan waktu.
     */
    public function buatAkunOtomatis(Murid $murid, Hubungan $hubungan, ?string $noHp, ?string $nama, User $pelaku, ?string $hashPasswordAwal = null): WaliMurid
    {
        return DB::transaction(function () use ($murid, $hubungan, $noHp, $nama, $pelaku, $hashPasswordAwal): WaliMurid {
            $user = User::query()->create([
                'name' => $nama ?? 'Wali '.$murid->nama_panggilan,
                'username' => $murid->nis,
                'password' => $hashPasswordAwal ?? $murid->passwordAwalWali(),
                'wajib_ganti_password' => true,
                'role' => Role::WaliMurid,
                'status' => StatusAkun::Aktif,
                'no_hp' => $noHp,
            ]);
            $wali = $user->waliMurid()->create(['profil_lengkap' => false]);
            $murid->waliMurid()->attach($wali, ['hubungan' => $hubungan, 'is_kontak_utama' => true]);

            activity('akun')->causedBy($pelaku)->performedOn($user)->event('dibuat')
                ->withProperties(['murid_id' => $murid->id, 'username' => $user->username])
                ->log("Membuat akun wali murid {$user->username} untuk {$murid->nama_lengkap}");

            return $wali->setRelation('user', $user);
        });
    }

    /**
     * Wali yang sudah login menautkan kakak/adik ke akunnya dengan NIS dan tanggal lahir anak. Batas percobaan
     * diatur rate limiter `tambah-anak` di route. NIS dan tanggal lahir bukan rahasia (teman sekelas bisa tahu), jadi
     * cara ini hanya berlaku selama anak itu belum pernah punya akun wali yang dipakai dan tautannya belum diatur Kepala
     * Sekolah (`tautan_wali_dikunci`). Akun otomatisnya yang belum pernah dipakai dinonaktifkan. Wali ini menjadi kontak
     * utama kalau anak tidak punya wali lain.
     *
     * @throws BusinessRuleException
     */
    public function tambahAnak(WaliMurid $wali, string $nis, Carbon $tanggalLahir, Hubungan $hubungan): Murid
    {
        $murid = Murid::query()->where('nis', $nis)->first();

        // Anak yang tautannya dikunci dijawab sama walau tanggal lahirnya benar, supaya balasannya tidak memastikan tanggal
        // lahir itu. Password awal akun wali yang baru direset adalah tanggal lahir anak.
        if ($murid === null || ! $murid->tanggal_lahir->isSameDay($tanggalLahir) || $this->terkunciUntuk($murid, $wali)) {
            throw ValidationException::withMessages(['nis' => [self::PESAN_NIS_TIDAK_COCOK]]);
        }

        $waliLain = DB::transaction(function () use ($wali, $murid, $hubungan) {
            $murid = Murid::query()->lockForUpdate()->findOrFail($murid->id);
            $this->pastikanBisaDitambahkan($murid, $wali);
            $this->lepasAkunOtomatisBelumDipakai($murid, $wali->user);
            $murid->kunciTautanWali();
            $waliLain = $murid->waliMurid()->with('user')->get();

            $murid->waliMurid()->attach($wali, ['hubungan' => $hubungan, 'is_kontak_utama' => $waliLain->isEmpty()]);

            activity('wali')->causedBy($wali->user)->performedOn($murid)->event('tertaut')
                ->withProperties(['wali_murid_id' => $wali->id, 'hubungan' => $hubungan->value])
                ->log("{$wali->user->name} menambahkan {$murid->nama_lengkap} ke akunnya");

            return $waliLain;
        });

        Notification::send(
            User::query()->kepalaSekolahAktif()->get()->merge($waliLain->pluck('user')),
            new AnakTertautNotification($murid->id, $murid->nama_panggilan, $wali->user->name, (string) $wali->user->username, $hubungan->label()),
        );

        return $murid;
    }

    /**
     * Harus dipanggil setelah baris murid dikunci.
     *
     * @throws BusinessRuleException
     */
    private function pastikanBisaDitambahkan(Murid $murid, WaliMurid $wali): void
    {
        if ($murid->status !== StatusMurid::Aktif) {
            throw new BusinessRuleException("{$murid->nama_panggilan} tidak lagi berstatus aktif di sekolah sehingga tidak bisa ditambahkan. Hubungi pihak sekolah.");
        }
        if ($murid->waliMurid()->whereKey($wali->id)->exists()) {
            throw new BusinessRuleException("{$murid->nama_panggilan} sudah tertaut ke akun Anda.");
        }
        if ($this->terkunciUntuk($murid, $wali)) {
            throw new BusinessRuleException("Akun wali {$murid->nama_panggilan} diatur sekolah. Minta Kepala Sekolah menautkan akun Anda ke anak ini.");
        }
    }

    private function terkunciUntuk(Murid $murid, WaliMurid $wali): bool
    {
        return ! $murid->waliMurid()->whereKey($wali->id)->exists()
            && ($murid->tautan_wali_dikunci || $murid->waliMurid()->whereHas('user', fn ($user) => $user->where('wajib_ganti_password', false))->exists());
    }

    /**
     * Akun wali ini sudah dipakai, jadi wali lain tidak bisa lagi menautkan diri ke anak-anaknya lewat tambah anak.
     */
    public function kunciTautanAnak(WaliMurid $wali): void
    {
        $wali->murid()->where('tautan_wali_dikunci', false)->get()->each(fn (Murid $anak) => $anak->kunciTautanWali());
    }

    /**
     * Akun otomatis milik murid ini yang belum pernah dipakai (password awal belum diganti dan tidak tertaut ke
     * anak lain) dinonaktifkan dan tautannya dilepas, supaya tidak ada akun menganggur dengan password yang
     * mudah ditebak. Akun yang sudah dipakai tidak disentuh.
     */
    public function lepasAkunOtomatisBelumDipakai(Murid $murid, User $pelaku): ?WaliMurid
    {
        $wali = $this->akunOtomatisBelumDipakai($murid);

        if ($wali === null) {
            return null;
        }

        DB::transaction(function () use ($murid, $wali, $pelaku): void {
            $murid->waliMurid()->detach($wali->id);
            // Tanpa password, login ke akun ini selalu dibalas sama; kalau tidak, balasan "akun nonaktif" membenarkan tebakan
            // tanggal lahir anak.
            $wali->user->update(['status' => StatusAkun::Nonaktif, 'password' => null]);
            $wali->user->tokens()->delete();

            activity('akun')->causedBy($pelaku)->performedOn($wali->user)->event('dinonaktifkan')
                ->withProperties(['murid_id' => $murid->id, 'username' => $wali->user->username])
                ->log("Menonaktifkan akun wali murid {$wali->user->username} yang belum dipakai dan melepasnya dari {$murid->nama_lengkap}");
        });

        return $wali;
    }

    /**
     * Onboarding dan ubah profil oleh wali sendiri. `profil_lengkap` menjadi true setelah nomor HP, alamat, dan
     * pekerjaan terisi.
     *
     * @param  array{nama: string, no_hp: string, alamat?: string|null, pekerjaan?: string|null, nik?: string|null}  $data
     */
    public function lengkapiProfil(User $user, array $data): User
    {
        $this->simpanData($user->profilWaliMurid()->setRelation('user', $user), $data);

        return $user;
    }

    /**
     * Perubahan data wali oleh Kepala Sekolah, dicatat di log aktivitas (nama field saja, tanpa nilainya,
     * karena berisi NIK dan nomor HP).
     *
     * @param  array{nama?: string, no_hp?: string, alamat?: string, pekerjaan?: string, nik?: string|null}  $data
     */
    public function perbarui(WaliMurid $wali, array $data, User $kepalaSekolah): WaliMurid
    {
        $diubah = $this->simpanData($wali, $data);

        if ($diubah !== []) {
            activity('akun')->causedBy($kepalaSekolah)->performedOn($wali->user)->event('data_diubah')
                ->withProperties(['field' => $diubah])
                ->log("Mengubah data wali murid {$wali->user->name}: ".implode(', ', $diubah));
        }

        return $wali;
    }

    /**
     * Setelah tanggal lahir murid dikoreksi, password awal akun otomatisnya yang belum pernah dipakai ikut diganti
     * ke tanggal lahir baru, supaya kartu akun tetap berlaku. Akun yang sudah dipakai tidak disentuh.
     */
    public function sesuaikanPasswordAwal(Murid $murid, User $pelaku): ?WaliMurid
    {
        $wali = $this->akunOtomatisBelumDipakai($murid);

        if ($wali === null) {
            return null;
        }

        $disesuaikan = DB::transaction(function () use ($wali, $murid): bool {
            // Wali bisa mengganti password-nya sendiri di saat yang sama; password baru itu tidak boleh tertimpa.
            $akun = User::query()->lockForUpdate()->findOrFail($wali->user_id);

            return $akun->wajib_ganti_password && $akun->forceFill(['password' => $murid->passwordAwalWali()])->save();
        });

        if (! $disesuaikan) {
            return null;
        }

        activity('akun')->causedBy($pelaku)->performedOn($wali->user)->event('password_disesuaikan')
            ->withProperties(['murid_id' => $murid->id])
            ->log("Menyesuaikan password awal wali murid {$wali->user->username} dengan tanggal lahir baru {$murid->nama_lengkap}");

        return $wali;
    }

    /**
     * Mengembalikan password wali ke tanggal lahir anak yang dia jadi kontak utamanya, lalu mewajibkan ganti
     * password dan mencabut semua sesi. Kalau kontak utama untuk beberapa anak, dipakai anak yang NIS-nya menjadi
     * username, lalu anak yang paling awal tertaut. Status akun tidak diubah.
     *
     * @return Murid anak yang tanggal lahirnya menjadi password
     *
     * @throws BusinessRuleException
     */
    public function resetPassword(WaliMurid $wali, User $kepalaSekolah): Murid
    {
        $anak = $wali->murid()->wherePivot('is_kontak_utama', true)->orderByPivot('created_at')->orderBy('murid.id')->get();
        $acuan = $anak->firstWhere('nis', $wali->user->username) ?? $anak->first();

        if ($acuan === null) {
            throw new BusinessRuleException("{$wali->user->name} bukan kontak utama anak mana pun, jadi password awalnya tidak bisa ditentukan. Jadikan wali ini kontak utama salah satu anak terlebih dahulu.");
        }

        DB::transaction(function () use ($wali, $acuan): void {
            // Wali bisa mengganti password awalnya sejak akun ini dimuat; tanpa memuat ulang, `wajib_ganti_password` tidak
            // tertulis lagi dan password tanggal lahir berlaku tanpa kewajiban ganti.
            $wali->setRelation('user', User::query()->lockForUpdate()->findOrFail($wali->user_id));

            if (! $wali->user->wajib_ganti_password) {
                $this->kunciTautanAnak($wali);
            }

            $wali->user->forceFill(['password' => $acuan->passwordAwalWali(), 'wajib_ganti_password' => true])->save();
            $wali->user->tokens()->delete();
        });

        activity('akun')->causedBy($kepalaSekolah)->performedOn($wali->user)->event('password_direset')
            ->withProperties(['murid_id' => $acuan->id])
            ->log("Mengembalikan password wali murid {$wali->user->name} ke tanggal lahir {$acuan->nama_lengkap}");

        return $acuan;
    }

    /**
     * Menonaktifkan akun mencabut semua tokennya (B4).
     *
     * @throws BusinessRuleException
     */
    public function ubahStatus(WaliMurid $wali, StatusAkun $statusBaru, User $kepalaSekolah): WaliMurid
    {
        $statusLama = $wali->user->status;

        if (! in_array($statusLama, [StatusAkun::Aktif, StatusAkun::Nonaktif], true)) {
            throw new BusinessRuleException("Status akun wali murid ini ({$statusLama->label()}) tidak bisa diubah menjadi {$statusBaru->label()}.");
        }

        DB::transaction(function () use ($wali, $statusBaru): void {
            $wali->user->update(['status' => $statusBaru]);

            if ($statusBaru === StatusAkun::Nonaktif) {
                $wali->user->tokens()->delete();
            }
        });

        activity('akun')->causedBy($kepalaSekolah)->performedOn($wali->user)->event('status_diubah')
            ->withProperties(['dari' => $statusLama->value, 'ke' => $statusBaru->value])
            ->log("Mengubah status akun wali murid {$wali->user->name} menjadi {$statusBaru->label()}");

        return $wali;
    }

    /**
     * @param  array{nama?: string, no_hp?: string, alamat?: string|null, pekerjaan?: string|null, nik?: string|null}  $data
     * @return list<string> nama field yang nilainya berubah
     */
    private function simpanData(WaliMurid $wali, array $data): array
    {
        $user = $wali->user;
        $user->fill(array_filter(['name' => $data['nama'] ?? null, 'no_hp' => $data['no_hp'] ?? null], fn (?string $nilai): bool => $nilai !== null));
        $wali->fill(array_intersect_key($data, array_flip(['alamat', 'pekerjaan', 'nik'])));

        $diubah = array_map(fn (string $kolom): string => $kolom === 'name' ? 'nama' : $kolom, [...array_keys($user->getDirty()), ...array_keys($wali->getDirty())]);
        $wali->profil_lengkap = filled($user->no_hp) && filled($wali->alamat) && filled($wali->pekerjaan);

        DB::transaction(function () use ($user, $wali): void {
            $user->save();
            $wali->save();
        });

        return $diubah;
    }

    /**
     * Akun otomatis murid ini yang belum pernah dipakai: username sama dengan NIS murid, password awal belum
     * diganti, dan hanya tertaut ke murid ini (akun keluarga yang password-nya direset tidak termasuk).
     */
    private function akunOtomatisBelumDipakai(Murid $murid): ?WaliMurid
    {
        return $murid->waliMurid()->with('user')->withCount('murid')->get()
            ->first(fn (WaliMurid $calon): bool => $calon->user->username === $murid->nis
                && $calon->user->wajib_ganti_password
                && $calon->murid_count === 1);
    }
}
