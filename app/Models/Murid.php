<?php

namespace App\Models;

use App\Enums\JenisKelamin;
use App\Enums\ModulIzin;
use App\Enums\Role;
use App\Enums\StatusMurid;
use App\Support\FormulirMurid;
use App\Support\KelengkapanFormulir;
use Carbon\CarbonInterface;
use Database\Factories\MuridFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'nis', 'nisn', 'nik', 'nama_lengkap', 'nama_panggilan', 'jenis_kelamin', 'tempat_lahir',
    'tanggal_lahir', 'agama', 'alamat', 'anak_ke', 'foto_path', 'catatan_khusus', 'status',
    'tanggal_masuk', 'tanggal_keluar', 'tahun_lulus', 'sekolah_tujuan', 'keterangan_status',
    ...FormulirMurid::KOLOM_ANAK, ...FormulirMurid::KOLOM_BERKAS,
])]
class Murid extends Model
{
    /** @use HasFactory<MuridFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'murid';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jenis_kelamin' => JenisKelamin::class,
            'tanggal_lahir' => 'date',
            'anak_ke' => 'integer',
            'status' => StatusMurid::class,
            'tanggal_masuk' => 'date',
            'tanggal_keluar' => 'date',
            'tahun_lulus' => 'integer',
            ...FormulirMurid::CAST_ANAK,
            'data_lengkap' => 'boolean',
            'tautan_wali_dikunci' => 'boolean',
            'kk_diterima_at' => 'datetime',
            'akta_diterima_at' => 'datetime',
        ];
    }

    /**
     * Menghitung ulang `data_lengkap` dari isian murid dan orang tuanya. Dipanggil setiap data formulir disimpan.
     */
    public function perbaruiKelengkapan(): void
    {
        $this->load('orangTua');
        $this->forceFill(['data_lengkap' => KelengkapanFormulir::untukMurid($this) === []])->save();
    }

    /**
     * Setelah ini wali lain tidak bisa menautkan diri lewat `POST /wali/tambah-anak`; tautan baru hanya dibuat Kepala
     * Sekolah lewat `POST /murid/{id}/wali`.
     */
    public function kunciTautanWali(): void
    {
        $this->forceFill(['tautan_wali_dikunci' => true])->save();
    }

    /**
     * Password awal akun wali murid: tanggal lahir anak dengan format DDMMYYYY.
     */
    public function passwordAwalWali(): string
    {
        return self::passwordAwalDari($this->tanggal_lahir);
    }

    public static function passwordAwalDari(CarbonInterface $tanggalLahir): string
    {
        return $tanggalLahir->format('dmY');
    }

    /**
     * Kepala Sekolah: semua murid. Guru: murid di kelas yang diampu pada tahun ajaran aktif.
     * Wali murid: anaknya sendiri.
     *
     * @param  Builder<self>  $query
     */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        match ($user->role) {
            Role::SuperAdmin => null,
            Role::Guru => $query->whereHas('kelas', fn (Builder $kelas) => $kelas->diampuOleh($user)),
            Role::WaliMurid => $query->whereHas('waliMurid', fn (Builder $wali) => $wali->where('user_id', $user->id)),
        };
    }

    /**
     * Daftar dan detail murid (`GET /murid`): pemegang izin lihat data murid melihat semua murid, termasuk alumni;
     * selain itu sama dengan `visibleTo`. Scope lain (tagihan, rapor, pengumuman) tetap memakai `visibleTo`, supaya
     * izin data murid tidak ikut membuka data modul lain.
     *
     * @param  Builder<self>  $query
     */
    public function scopeDataMuridUntuk(Builder $query, User $user): void
    {
        if (! $user->punyaIzin(ModulIzin::DataMurid)) {
            $query->visibleTo($user);
        }
    }

    /**
     * Relasi yang ditampilkan `MuridDetailResource`: kelas aktif, wali yang tertaut, dan riwayat status.
     */
    public function muatDetail(): static
    {
        return $this->load(['kelasAktif', 'waliMurid.user', 'riwayatStatus.pengubah', 'orangTua', 'kkDiterimaOleh', 'aktaDiterimaOleh']);
    }

    /**
     * `$denganNisn` hanya untuk daftar yang menampilkan NISN. Di daftar lain, murid yang muncul untuk sepotong angka memberi
     * tahu isi NISN-nya.
     *
     * @param  Builder<self>  $query
     */
    public function scopeCari(Builder $query, ?string $kata, bool $denganNisn = false): void
    {
        if ($kata === null) {
            return;
        }

        $query->where(fn (Builder $murid) => $murid
            ->where('nama_lengkap', 'like', "%{$kata}%")
            ->orWhere('nama_panggilan', 'like', "%{$kata}%")
            ->orWhere('nis', 'like', "%{$kata}%")
            ->when($denganNisn, fn (Builder $murid) => $murid->orWhere('nisn', 'like', "%{$kata}%")));
    }

    /**
     * @return BelongsToMany<WaliMurid, $this, MuridWali>
     */
    public function waliMurid(): BelongsToMany
    {
        return $this->belongsToMany(WaliMurid::class, 'murid_wali')
            ->using(MuridWali::class)
            ->withPivot('hubungan', 'is_kontak_utama', 'created_at');
    }

    /**
     * @return BelongsToMany<Kelas, $this, KelasMurid>
     */
    public function kelas(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'kelas_murid')
            ->using(KelasMurid::class)
            ->withPivot('id', 'status')
            ->withTimestamps();
    }

    /**
     * Kelas murid di tahun ajaran aktif (paling banyak satu, dijaga service penempatan).
     *
     * @return BelongsToMany<Kelas, $this, KelasMurid>
     */
    public function kelasAktif(): BelongsToMany
    {
        return $this->kelas()->whereHas('tahunAjaran', fn (Builder $tahunAjaran) => $tahunAjaran->where('is_aktif', true));
    }

    /**
     * @return HasMany<KelasMurid, $this>
     */
    public function kelasMurid(): HasMany
    {
        return $this->hasMany(KelasMurid::class);
    }

    /**
     * Terbaru dulu.
     *
     * @return HasMany<RiwayatStatusMurid, $this>
     */
    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusMurid::class)->latest('tanggal')->latest('id');
    }

    /**
     * @return HasMany<Tagihan, $this>
     */
    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class);
    }

    /**
     * @return HasMany<Keringanan, $this>
     */
    public function keringanan(): HasMany
    {
        return $this->hasMany(Keringanan::class);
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
        return $this->belongsToMany(Pengumuman::class, 'pengumuman_murid');
    }

    /**
     * @return HasOne<Pendaftaran, $this>
     */
    public function pendaftaran(): HasOne
    {
        return $this->hasOne(Pendaftaran::class);
    }

    /**
     * @return HasMany<AbsensiMurid, $this>
     */
    public function absensiMurid(): HasMany
    {
        return $this->hasMany(AbsensiMurid::class);
    }

    /**
     * Ayah, ibu, dan wali dari formulir, satu baris per peran.
     *
     * @return HasMany<OrangTua, $this>
     */
    public function orangTua(): HasMany
    {
        return $this->hasMany(OrangTua::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function kkDiterimaOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kk_diterima_oleh');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function aktaDiterimaOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'akta_diterima_oleh');
    }
}
