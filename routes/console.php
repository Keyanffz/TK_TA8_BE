<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Schedule::command('tagihan:generate')->monthlyOn(1, '00:10');
Schedule::command('tagihan:periksa-bulan-ini')->dailyAt('06:30');
Schedule::command('tagihan:tandai-terlambat')->dailyAt('00:30');
Schedule::command('tagihan:pengingat')->dailyAt('07:00');

// Jam masuk tutup diatur Kepala Sekolah, jadi command dijalankan berkala dan sendiri memeriksa apakah jam itu
// sudah lewat di hari kerja; menjalankannya berulang tidak membuat baris ganda.
Schedule::command('absensi:tandai-tidak-hadir')->everyTenMinutes();
Schedule::command('absensi:hapus-foto-lama')->dailyAt('01:00');
Schedule::command('pengaturan:bersihkan-gambar')->dailyAt('02:00');

Schedule::command('sanctum:prune-expired --hours=24')->dailyAt('02:30');
// Kunci limiter dibuat dari email, NIS, atau IP pengirim dan hanya terhapus kalau kunci yang sama dibaca lagi.
Schedule::call(fn () => DB::table('cache')->where('expiration', '<', now()->getTimestamp())->delete())
    ->name('cache:hapus-kedaluwarsa')->dailyAt('02:40');
