<?php

namespace App\Notifications;

use App\Enums\JenisNotifikasi;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Str;

/**
 * Dikirim ke Kepala Sekolah dan wali lain yang sudah tertaut ke anak yang sama saat wali menambahkan anak ke
 * akunnya, supaya penautan oleh orang yang tidak dikenal (misalnya NIS dan tanggal lahir diketahui orang lain)
 * cepat ketahuan.
 */
class AnakTertautNotification extends NotifikasiDatabase
{
    public function __construct(
        private readonly int $muridId,
        private readonly string $namaAnak,
        private readonly string $namaWali,
        private readonly string $usernameWali,
        private readonly string $hubungan,
    ) {}

    protected function jenis(): JenisNotifikasi
    {
        return JenisNotifikasi::AnakTertaut;
    }

    protected function judul(): string
    {
        return 'Wali murid baru tertaut';
    }

    protected function pesan(object $notifiable): string
    {
        // Nama dan hubungan diisi sendiri oleh wali itu; username (NIS anak pertamanya) tidak, jadi Kepala Sekolah bisa
        // memastikan akunnya. Wali lain tidak diberi username karena itu data masuk akun orang.
        $akun = $this->untukKepalaSekolah($notifiable) ? "{$this->namaWali}, username {$this->usernameWali}," : $this->namaWali;

        return "{$akun} menautkan akunnya ke {$this->namaAnak} sebagai ".Str::lower($this->hubungan).'.';
    }

    protected function url(object $notifiable): string
    {
        return $this->untukKepalaSekolah($notifiable)
            ? $this->halaman($notifiable, "/murid/{$this->muridId}")
            : $this->halaman($notifiable, '/anak');
    }

    private function untukKepalaSekolah(object $notifiable): bool
    {
        return $notifiable instanceof User && $notifiable->role === Role::SuperAdmin;
    }
}
