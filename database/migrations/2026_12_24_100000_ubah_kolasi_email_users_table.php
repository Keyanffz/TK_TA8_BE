<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Kolasi `utf8mb4_unicode_ci` menyamakan huruf beraksen dan huruf lebar dengan huruf biasa, sedangkan aplikasi
 * menganggapnya alamat yang berbeda. Email akun dibandingkan persis setelah dinormalkan (huruf kecil, tanpa spasi).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Unik menurut kolasi lama berarti tetap unik setelah menjadi huruf kecil, jadi tidak ada akun yang bentrok.
        DB::table('users')->whereNotNull('email')->update(['email' => DB::raw('LOWER(TRIM(email))')]);

        $this->ubahKolasi('utf8mb4_bin');
    }

    public function down(): void
    {
        $this->ubahKolasi('utf8mb4_unicode_ci');
    }

    private function ubahKolasi(string $kolasi): void
    {
        // SQLite (test) selalu membandingkan teks secara biner.
        if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            Schema::table('users', fn (Blueprint $table) => $table->string('email')->nullable()->collation($kolasi)->change());
        }
    }
};
