<?php

use App\Models\Murid;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * `tautan_wali_dikunci`: anak ini sudah pernah punya akun wali yang dipakai, atau tautannya sudah diatur Kepala
 * Sekolah, jadi wali lain tidak bisa menautkan diri lewat `POST /wali/tambah-anak`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('murid', function (Blueprint $table) {
            $table->boolean('tautan_wali_dikunci')->default(false)->after('data_lengkap');
        });

        $akunDipakai = DB::table('users')->where('wajib_ganti_password', false)->pluck('id')
            ->merge(DB::table('activity_log')->where('log_name', 'akun')->where('event', 'password_direset')
                ->where('subject_type', (new User)->getMorphClass())->pluck('subject_id'));
        $muridIds = DB::table('murid_wali')->join('wali_murid', 'wali_murid.id', '=', 'murid_wali.wali_murid_id')
            ->whereIn('wali_murid.user_id', $akunDipakai->unique())->pluck('murid_id')
            ->merge(DB::table('activity_log')->where('log_name', 'wali')->whereIn('event', ['tertaut', 'dilepas'])
                ->where('subject_type', (new Murid)->getMorphClass())->pluck('subject_id'));

        foreach ($muridIds->unique()->chunk(500) as $kelompok) {
            DB::table('murid')->whereIn('id', $kelompok)->update(['tautan_wali_dikunci' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('murid', function (Blueprint $table) {
            $table->dropColumn('tautan_wali_dikunci');
        });
    }
};
