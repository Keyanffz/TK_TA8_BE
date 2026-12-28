<?php

namespace App\Services;

use App\Enums\Role;
use App\Enums\StatusAkun;
use App\Exceptions\BusinessRuleException;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class GuruService
{
    private const KOLOM_AKUN = ['name', 'email', 'no_hp'];

    private const KOLOM_PROFIL = [
        'nip', 'nuptk', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat',
        'pendidikan_terakhir', 'jabatan', 'tampil_di_landing',
    ];

    public function __construct(private readonly MediaService $media) {}

    /**
     * Guru tidak punya password: login hanya lewat Google dengan email yang didaftarkan di sini.
     *
     * @param  array<string, mixed>  $data
     */
    public function buat(array $data, ?UploadedFile $foto): Guru
    {
        $guru = $this->media->denganGambar($foto, MediaService::DISK_PUBLIK, 'guru', fn (?string $fotoBaru): Guru => DB::transaction(function () use ($data, $fotoBaru): Guru {
            $user = User::query()->create([
                ...Arr::only($data, self::KOLOM_AKUN),
                'role' => Role::Guru,
                'status' => StatusAkun::Aktif,
            ]);

            return $user->guru()->create([
                ...Arr::only($data, self::KOLOM_PROFIL),
                'foto_path' => $fotoBaru,
            ]);
        }));

        return $guru->load(['user', 'izin']);
    }

    /**
     * Izin modul guru diubah lewat `IzinGuruService`, bukan di sini.
     *
     * @param  array<string, mixed>  $data
     */
    public function perbarui(Guru $guru, array $data, ?UploadedFile $foto, User $kepalaSekolah): Guru
    {
        $fotoLama = $guru->foto_path;

        $this->media->denganGambar($foto, MediaService::DISK_PUBLIK, 'guru', fn (?string $fotoBaru) => DB::transaction(function () use ($guru, $data, $fotoLama, $fotoBaru, $kepalaSekolah): void {
            $guru->user->fill(Arr::only($data, self::KOLOM_AKUN));

            // Akun Google yang terikat milik email lama; email baru harus bisa login dengan akun Google-nya sendiri.
            // Sesi yang dibuka lewat akun Google lama ikut dicabut, sama seperti reset tautan Google.
            if ($guru->user->isDirty('email')) {
                $guru->user->google_sub = null;
                $guru->user->tokens()->delete();
                activity('akun')->causedBy($kepalaSekolah)->performedOn($guru->user)->event('email_diubah')
                    ->withProperties(['dari' => $guru->user->getOriginal('email'), 'ke' => $guru->user->email])
                    ->log("Mengganti email akun {$guru->user->name}");
            }

            $guru->user->save();
            $guru->fill([...Arr::only($data, self::KOLOM_PROFIL), 'foto_path' => $fotoBaru ?? $fotoLama])->save();
        }));

        if ($foto !== null) {
            $this->media->hapus($fotoLama, MediaService::DISK_PUBLIK);
        }

        return $guru;
    }

    /**
     * Melepas akun Google yang terikat, misalnya karena guru membuat ulang akun Google dengan email yang sama. Login
     * Google berikutnya dengan email itu mengikat akun Google yang dipakai saat itu. Semua sesi dicabut, karena sesi
     * itu dibuat lewat akun Google yang tautannya baru saja dilepas.
     *
     * @throws BusinessRuleException
     */
    public function resetGoogle(Guru $guru, User $kepalaSekolah): Guru
    {
        if ($guru->user->google_sub === null) {
            throw new BusinessRuleException("{$guru->user->name} belum pernah masuk dengan Google sehingga tidak ada tautan Google yang perlu direset.");
        }

        DB::transaction(function () use ($guru): void {
            $guru->user->forceFill(['google_sub' => null])->save();
            $guru->user->tokens()->delete();
        });

        activity('akun')->causedBy($kepalaSekolah)->performedOn($guru->user)->event('google_direset')
            ->log("Mereset tautan Google akun {$guru->user->name}");

        return $guru;
    }

    /**
     * Menonaktifkan akun mencabut semua tokennya (B4), sehingga guru langsung keluar dari semua perangkat.
     *
     * @throws BusinessRuleException
     */
    public function ubahStatus(Guru $guru, StatusAkun $statusBaru, User $kepalaSekolah): Guru
    {
        if ($guru->milikKepalaSekolah()) {
            throw new BusinessRuleException('Profil Kepala Sekolah tidak dapat dinonaktifkan.');
        }

        $statusLama = $guru->user->status;

        DB::transaction(function () use ($guru, $statusBaru): void {
            $guru->user->update(['status' => $statusBaru]);

            if ($statusBaru === StatusAkun::Nonaktif) {
                $guru->user->tokens()->delete();
            }
        });

        activity('akun')->causedBy($kepalaSekolah)->performedOn($guru->user)->event('status_diubah')
            ->withProperties(['dari' => $statusLama->value, 'ke' => $statusBaru->value])
            ->log("Mengubah status akun guru {$guru->user->name} menjadi {$statusBaru->label()}");

        return $guru;
    }
}
