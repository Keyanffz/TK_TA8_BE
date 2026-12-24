<?php

use App\Enums\TargetPengumuman;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Pengumuman yang targetnya pernah dipersempit masih menyimpan `is_publik` lama dan tetap tampil di website.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('pengumuman')->where('is_publik', true)->where('target', '!=', TargetPengumuman::Semua->value)->update(['is_publik' => false]);
    }

    public function down(): void {}
};
