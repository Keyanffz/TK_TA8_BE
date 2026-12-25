<?php

namespace App\Models;

use App\Enums\Role;
use App\Enums\Tingkat;
use Carbon\CarbonInterface;
use Database\Factories\KelasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

#[Fillable(['tahun_ajaran_id', 'nama', 'tingkat', 'wali_kelas_id', 'guru_pendamping_id', 'kapasitas', 'hari_sekolah'])]
class Kelas extends Model
{
    /** @use HasFactory<KelasFactory> */
    use HasFactory;

    /** Sama dengan default kolom `kelas.kapasitas` (A4). */
    public const KAPASITAS_BAWAAN = 20;

    protected $table = 'kelas';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tingkat' => Tingkat::class,
            'kapasitas' => 'integer',
            'hari_sekolah' => 'array',
        ];
    }

    /**
     * Hari sekolah mingguan absensi murid (nomor hari ISO, 1 = Senin), terpisah dari hari kerja absensi guru.
     */
    public function hariSekolah(CarbonInterface $tanggal): bool
    {
        return in_array($tanggal->dayOfWeekIso, $this->hari_sekolah, true);
    }

    public function liburPada(CarbonInterface $tanggal): ?LiburKelas
    {
        return $this->libur()
            ->whereDate('tanggal_mulai', '<=', $tanggal->toDateString())
            ->whereDate('tanggal_selesai', '>=', $tanggal->toDateString())
            ->first();
    }

    /**
     * Kelas di tahun ajaran aktif yang diampu user (sebagai wali kelas atau guru pendamping).
     *
     * @param  Builder<self>  $query
     */
    public function scopeDiampuOleh(Builder $query, User $user): void
    {
        $guruIds = Guru::query()->select('id')->where('user_id', $user->id);

        $query->whereHas('tahunAjaran', fn (Builder $tahunAjaran) => $tahunAjaran->where('is_aktif', true))
            ->where(fn (Builder $kelas) => $kelas
                ->whereIn('wali_kelas_id', $guruIds)
                ->orWhereIn('guru_pendamping_id', $guruIds));
    }

    /**
     * Kelas yang diikuti anak wali ini (`KelasMurid::masihBersekolah()`).
     *
     * @param  Builder<self>  $query
     */
    public function scopeDiikutiAnak(Builder $query, User $wali): void
    {
        $query->whereHas('kelasMurid', fn (Builder $penempatan) => $penempatan
            ->masihBersekolah()
            ->whereHas('murid', fn (Builder $murid) => $murid->visibleTo($wali)));
    }

    /**
     * Kelas untuk fitur khusus pengampu (absensi murid, ekspor rapor kelas): Kepala Sekolah kelas mana pun, guru hanya
     * kelas yang ia ampu di tahun ajaran aktif. Izin modul tidak membuka kelas lain; kelas di luar jangkauan → 404.
     *
     * @throws NotFoundHttpException
     */
    public static function untukPengampu(int $id, User $user): self
    {
        $query = self::query()->with('tahunAjaran');
        if ($user->role !== Role::SuperAdmin) {
            $query->diampuOleh($user);
        }

        return $query->find($id) ?? throw new NotFoundHttpException;
    }

    /**
     * Relasi yang ditampilkan `KelasResource` di detail kelas, termasuk daftar murid urut nama. Murid yang sudah pindah
     * atau keluar hanya ikut untuk pengguna yang boleh membuka datanya (`Murid::dataMuridUntuk()`).
     */
    public function muatDetail(User $user): static
    {
        return $this->load([
            'tahunAjaran', 'waliKelas.user', 'guruPendamping.user',
            'murid' => fn (BelongsToMany $murid) => $murid->dataMuridUntuk($user)->orderBy('nama_lengkap'),
        ])->loadCount('muridAktif');
    }

    /**
     * @return BelongsTo<TahunAjaran, $this>
     */
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    /**
     * @return BelongsTo<Guru, $this>
     */
    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    /**
     * @return BelongsTo<Guru, $this>
     */
    public function guruPendamping(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_pendamping_id');
    }

    /**
     * @return BelongsToMany<Murid, $this, KelasMurid>
     */
    public function murid(): BelongsToMany
    {
        return $this->belongsToMany(Murid::class, 'kelas_murid')
            ->using(KelasMurid::class)
            ->withPivot('id', 'status')
            ->withTimestamps();
    }

    /**
     * Murid yang penempatannya sedang dijalani (`KelasMurid::berjalan()`); dipakai untuk jumlah murid, batas kapasitas, dan
     * absensi.
     *
     * @return BelongsToMany<Murid, $this, KelasMurid>
     */
    public function muridAktif(): BelongsToMany
    {
        return $this->murid()->whereIn('kelas_murid.id', KelasMurid::query()->berjalan()->select('kelas_murid.id'));
    }

    /**
     * @return HasMany<KelasMurid, $this>
     */
    public function kelasMurid(): HasMany
    {
        return $this->hasMany(KelasMurid::class);
    }

    /**
     * @return HasMany<LiburKelas, $this>
     */
    public function libur(): HasMany
    {
        return $this->hasMany(LiburKelas::class);
    }

    /**
     * @return HasMany<KegiatanKelas, $this>
     */
    public function kegiatan(): HasMany
    {
        return $this->hasMany(KegiatanKelas::class);
    }

    /**
     * @return HasMany<Rapor, $this>
     */
    public function rapor(): HasMany
    {
        return $this->hasMany(Rapor::class);
    }

    /**
     * @return BelongsToMany<Pengumuman, $this>
     */
    public function pengumuman(): BelongsToMany
    {
        return $this->belongsToMany(Pengumuman::class, 'pengumuman_kelas');
    }
}
