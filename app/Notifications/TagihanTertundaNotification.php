<?php

namespace App\Notifications;

use App\Enums\JenisNotifikasi;
use App\Exceptions\PeriodeDiLuarTahunAjaranException;
use App\Models\User;
use Carbon\CarbonInterface;

/**
 * Dikirim ke Kepala Sekolah saat tagihan bulanan bulan berjalan belum dibuat: bulan itu di luar tahun ajaran aktif, jadwal
 * otomatis tanggal 1 terlewat, atau belum ada jenis tagihan dan murid yang bisa ditagih.
 */
class TagihanTertundaNotification extends NotifikasiDatabase
{
    private function __construct(
        private readonly string $bulan,
        private readonly string $penjelasan,
        private readonly string $halaman,
    ) {}

    public static function diLuarTahunAjaran(PeriodeDiLuarTahunAjaranException $penyebab): self
    {
        $sebab = $penyebab->tahunAjaran === null
            ? 'belum ada tahun ajaran aktif'
            : "bulan itu di luar tahun ajaran aktif {$penyebab->tahunAjaran}";

        return new self(
            $penyebab->periode->translatedFormat('F Y'),
            "karena {$sebab}. Aktifkan tahun ajaran yang sesuai, lalu buat tagihannya melalui generate tagihan manual.",
            '/tahun-ajaran',
        );
    }

    public static function terlewat(CarbonInterface $bulan): self
    {
        return new self(
            $bulan->translatedFormat('F Y'),
            'karena jadwal otomatis tanggal 1 terlewat. Buat tagihannya melalui generate tagihan manual.',
            '/tagihan',
        );
    }

    public static function tanpaSasaran(CarbonInterface $bulan): self
    {
        return new self(
            $bulan->translatedFormat('F Y'),
            'karena belum ada jenis tagihan bulanan yang aktif untuk murid di tahun ajaran ini. Periksa jenis tagihan dan penempatan kelas, lalu buat tagihannya melalui generate tagihan manual.',
            '/keuangan/jenis-tagihan',
        );
    }

    /**
     * Sekali per bulan, apa pun sebabnya.
     */
    public function sudahDikirimKe(User $kepalaSekolah): bool
    {
        return $kepalaSekolah->notifications()->where('type', self::class)->where('data->judul', $this->judul())->exists();
    }

    protected function jenis(): JenisNotifikasi
    {
        return JenisNotifikasi::TagihanTertunda;
    }

    protected function judul(): string
    {
        return "Tagihan {$this->bulan} belum dibuat";
    }

    protected function pesan(object $notifiable): string
    {
        return "Tagihan bulanan {$this->bulan} belum dibuat {$this->penjelasan}";
    }

    protected function url(object $notifiable): string
    {
        return $this->halaman($notifiable, $this->halaman);
    }
}
