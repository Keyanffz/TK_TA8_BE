<?php

namespace App\Models;

use App\Enums\StatusKelasMurid;
use App\Enums\StatusMurid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Penempatan murid di kelas. Pivot dengan id sendiri karena statusnya
 * diperbarui saat kenaikan kelas.
 */
class KelasMurid extends Pivot
{
    public $incrementing = true;

    protected $table = 'kelas_murid';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusKelasMurid::class,
        ];
    }

    /**
     * Penempatan milik murid yang masih bersekolah. Wali murid hanya melihat kabar dan foto kelas dari penempatan ini,
     * termasuk kelas tahun lalu setelah anaknya naik atau tinggal kelas. Status murid ikut diperiksa karena murid yang
     * keluar setelah diproses naik kelas sudah punya penempatan di tahun ajaran berikutnya.
     *
     * @param  Builder<self>  $query
     */
    public function scopeMasihBersekolah(Builder $query): void
    {
        $query->whereNotIn('status', [StatusKelasMurid::Lulus, StatusKelasMurid::Keluar])
            ->whereHas('murid', fn (Builder $murid) => $murid->where('status', StatusMurid::Aktif));
    }

    /**
     * Penempatan yang sedang dijalani: murid ini duduk di kelas itu sekarang. Kenaikan kelas biasanya diproses sebelum
     * tahun ajaran selesai, jadi murid yang sudah ditandai naik atau tinggal kelas tetap ditagih, diabsen, dan dinilai di
     * kelas lamanya sampai tahun ajaran berikutnya diaktifkan.
     *
     * @param  Builder<self>  $query
     */
    public function scopeBerjalan(Builder $query): void
    {
        $query->whereHas('murid', fn (Builder $murid) => $murid->where('status', StatusMurid::Aktif))
            ->where(fn (Builder $penempatan) => $penempatan
                ->where('status', StatusKelasMurid::Aktif)
                ->orWhere(fn (Builder $diproses) => $diproses
                    ->whereIn('status', [StatusKelasMurid::Naik, StatusKelasMurid::Tinggal])
                    ->whereHas('kelas.tahunAjaran', fn (Builder $tahunAjaran) => $tahunAjaran->where('is_aktif', true))));
    }

    /**
     * @return BelongsTo<Kelas, $this>
     */
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * @return BelongsTo<Murid, $this>
     */
    public function murid(): BelongsTo
    {
        return $this->belongsTo(Murid::class);
    }
}
