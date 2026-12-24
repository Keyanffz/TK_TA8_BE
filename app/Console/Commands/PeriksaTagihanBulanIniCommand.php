<?php

namespace App\Console\Commands;

use App\Exceptions\PeriodeDiLuarTahunAjaranException;
use App\Models\Tagihan;
use App\Models\User;
use App\Notifications\TagihanTertundaNotification;
use App\Services\TagihanService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/**
 * `tagihan:generate` hanya berjalan tanggal 1. Kalau server mati saat itu, atau belum ada jenis tagihan yang bisa dibuat,
 * tidak ada yang memberi tahu. Command ini tidak membuat tagihan: Kepala Sekolah yang memutuskan dan menjalankan generate.
 */
#[Signature('tagihan:periksa-bulan-ini {--dry-run : Hanya menampilkan hasil tanpa mengirim notifikasi}')]
#[Description('Memberi tahu Kepala Sekolah sekali kalau tagihan bulanan bulan ini belum dibuat')]
class PeriksaTagihanBulanIniCommand extends Command
{
    public function handle(TagihanService $tagihanService): int
    {
        $bulan = now()->startOfMonth();

        if (Tagihan::query()->whereDate('periode', $bulan)->exists()) {
            $this->info("Tagihan {$bulan->translatedFormat('F Y')} sudah ada.");

            return self::SUCCESS;
        }

        try {
            $notifikasi = $tagihanService->generateBulanan($bulan, simulasi: true)['dibuat'] > 0
                ? TagihanTertundaNotification::terlewat($bulan)
                : TagihanTertundaNotification::tanpaSasaran($bulan);
        } catch (PeriodeDiLuarTahunAjaranException $e) {
            $notifikasi = TagihanTertundaNotification::diLuarTahunAjaran($e);
        }

        $this->warn("Tagihan {$bulan->translatedFormat('F Y')} belum dibuat.");

        if (! $this->option('dry-run')) {
            User::query()->kepalaSekolahAktif()->get()
                ->reject(fn (User $kepalaSekolah): bool => $notifikasi->sudahDikirimKe($kepalaSekolah))
                ->each(fn (User $kepalaSekolah) => $kepalaSekolah->notify($notifikasi));
        }

        return self::SUCCESS;
    }
}
