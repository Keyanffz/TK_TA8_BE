<?php

namespace App\Services;

use App\Enums\Role;
use App\Enums\StatusAkun;
use App\Exceptions\BusinessRuleException;
use App\Models\Kelas;
use App\Models\Murid;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DokumenPdf;

/**
 * Kartu akun wali murid ukuran A6 untuk dibagikan sekolah: NIS anak sebagai username dan password awal
 * (`Murid::passwordAwalWali()`).
 */
class KartuAkunService
{
    public function __construct(private readonly PengaturanService $pengaturan) {}

    /**
     * @throws BusinessRuleException
     */
    public function buat(Murid $murid): DokumenPdf
    {
        return Pdf::loadView('pdf.kartu-akun', $this->isi($murid))
            ->setPaper('a6', 'portrait')
            ->setOption('isFontSubsettingEnabled', true);
    }

    /**
     * Kartu hanya berlaku kalau akun dengan username NIS murid ini ada dan aktif. Akun otomatis yang dinonaktifkan
     * karena anaknya ditambahkan ke akun kakak/adik tidak bisa dipakai login lagi.
     *
     * @return array{sekolah: array{nama: string, alamat: string, telepon: string, email: string, logo: string|null}, murid: Murid, kelas: Kelas|null, password_awal: string, alamat_website: string}
     *
     * @throws BusinessRuleException
     */
    public function isi(Murid $murid): array
    {
        if ($murid->nis === null) {
            throw new BusinessRuleException("NIS {$murid->nama_panggilan} belum diisi Kepala Sekolah sehingga akun walinya belum dibuat.");
        }

        $akunAktif = User::query()
            ->where('username', $murid->nis)
            ->where('role', Role::WaliMurid)
            ->where('status', StatusAkun::Aktif)
            ->exists();

        if (! $akunAktif) {
            throw new BusinessRuleException("Tidak ada akun wali aktif dengan username {$murid->nis}. {$murid->nama_panggilan} mungkin sudah ditambahkan ke akun wali kakak/adiknya; lihat daftar wali di detail murid.");
        }

        return [
            'sekolah' => $this->pengaturan->kopSekolah(),
            'murid' => $murid,
            'kelas' => $murid->loadMissing('kelasAktif')->kelasAktif->first(),
            'password_awal' => $murid->passwordAwalWali(),
            'alamat_website' => rtrim((string) config('app.frontend_url'), '/').Role::WaliMurid->halamanLogin(),
        ];
    }

    /**
     * NIS boleh berisi garis miring, yang tidak boleh ada di nama file unduhan.
     */
    public function namaFile(Murid $murid): string
    {
        return 'kartu-akun-'.preg_replace('/[^A-Za-z0-9._-]/', '-', (string) $murid->nis).'.pdf';
    }
}
