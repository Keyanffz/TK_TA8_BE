<?php

use App\Models\Murid;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Akun wali yang belum mengganti password awalnya masih memakai tanggal lahir anak, yang bisa ditebak. Password-nya
 * diganti ke kode kartu akun (`Murid::passwordAwalWali()`), jadi kartu yang sudah dibagikan ke wali itu harus dicetak
 * ulang. Akun yang password-nya sudah diganti wali tidak disentuh.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->gantiPassword(fn (Murid $murid): string => $murid->passwordAwalWali());
    }

    public function down(): void
    {
        $this->gantiPassword(fn (Murid $murid): string => $murid->tanggal_lahir->format('dmY'));
    }

    /**
     * Anak acuannya sama dengan `WaliMuridService::resetPassword()`: yang NIS-nya menjadi username, lalu yang paling awal
     * tertaut.
     *
     * @param  Closure(Murid): string  $password
     */
    private function gantiPassword(Closure $password): void
    {
        $akun = DB::table('users')->join('wali_murid', 'wali_murid.user_id', '=', 'users.id')
            ->where('users.wajib_ganti_password', true)->whereNotNull('users.password')
            ->get(['users.id', 'users.username', 'wali_murid.id as wali_id']);

        foreach ($akun as $satu) {
            $anak = Murid::query()->join('murid_wali', 'murid_wali.murid_id', '=', 'murid.id')
                ->where('murid_wali.wali_murid_id', $satu->wali_id)->where('murid_wali.is_kontak_utama', true)
                ->orderBy('murid_wali.created_at')->orderBy('murid.id')->get('murid.*');
            $acuan = $anak->firstWhere('nis', $satu->username) ?? $anak->first();

            if ($acuan !== null) {
                DB::table('users')->where('id', $satu->id)->update(['password' => Hash::make($password($acuan))]);
            }
        }
    }
};
