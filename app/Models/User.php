<?php

namespace App\Models;

use App\Enums\LevelIzin;
use App\Enums\ModulIzin;
use App\Enums\Perangkat;
use App\Enums\Role;
use App\Enums\StatusAkun;
use App\Enums\StatusMurid;
use App\Exceptions\IzinKurangException;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Sanctum\PersonalAccessToken;
use LogicException;

#[Fillable(['name', 'email', 'username', 'password', 'wajib_ganti_password', 'role', 'status', 'no_hp', 'avatar_path', 'email_verified_at', 'last_login_at'])]
#[Hidden(['password', 'remember_token', 'google_sub'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * Nilai bawaan kolom yang sama dengan database, supaya model yang baru dibuat langsung punya nilainya.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'wajib_ganti_password' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'wajib_ganti_password' => 'boolean',
            'role' => Role::class,
            'status' => StatusAkun::class,
        ];
    }

    /**
     * Email dibandingkan tanpa membedakan huruf besar (login Google, cek unik), jadi selalu disimpan huruf kecil.
     *
     * @return Attribute<string|null, string|null>
     */
    protected function email(): Attribute
    {
        return Attribute::make(set: fn (?string $email): ?string => $email === null ? null : self::normalkanEmail($email));
    }

    /**
     * Satu bentuk email untuk penyimpanan, pencarian akun, klaim Google, dan kunci pembatas percobaan. Kolomnya
     * berkolasi biner, jadi dua alamat dianggap sama hanya kalau bentuk ini sama persis.
     */
    public static function normalkanEmail(string $email): string
    {
        return Str::lower(trim($email));
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeKepalaSekolahAktif(Builder $query): void
    {
        $query->where('role', Role::SuperAdmin)->where('status', StatusAkun::Aktif);
    }

    /**
     * Wali murid yang masih punya anak berstatus aktif. Wali yang semua anaknya sudah lulus, pindah, atau keluar
     * tidak lagi menerima pengumuman umum (target `semua` dan `wali_murid`), tetapi akunnya tetap aktif untuk
     * tagihan lama, kwitansi, rapor, dan PPDB adik (A2.14).
     *
     * @param  Builder<self>  $query
     */
    public function scopeWaliDenganAnakAktif(Builder $query): void
    {
        $query->where('role', Role::WaliMurid)
            ->whereHas('waliMurid.murid', fn (Builder $murid) => $murid->where('status', StatusMurid::Aktif));
    }

    /**
     * Peserta absensi: guru dan Kepala Sekolah yang akunnya aktif. Guru nonaktif tidak ikut absensi.
     *
     * @param  Builder<self>  $query
     */
    public function scopePesertaAbsensi(Builder $query): void
    {
        $query->whereIn('role', [Role::SuperAdmin, Role::Guru])->where('status', StatusAkun::Aktif);
    }

    /**
     * @return HasMany<Absensi, $this>
     */
    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    /**
     * @return HasOne<Guru, $this>
     */
    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class);
    }

    /**
     * @return HasOne<WaliMurid, $this>
     */
    public function waliMurid(): HasOne
    {
        return $this->hasOne(WaliMurid::class);
    }

    /**
     * Login aplikasi mobile yang masih berlaku dan HP-nya terdaftar untuk push. Login kedaluwarsa baru dihapus malam
     * harinya, jadi umurnya diperiksa di sini.
     *
     * @return MorphMany<PersonalAccessToken, $this>
     */
    public function tokenPush(): MorphMany
    {
        return $this->tokens()->where('name', Perangkat::Mobile->value)->whereNotNull('fcm_token')
            ->where('created_at', '>', now()->subMinutes((int) config('sanctum.expiration')));
    }

    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    /**
     * Akun wali murid selalu punya profil wali (dibuat bersamaan dengan akunnya).
     */
    public function profilWaliMurid(): WaliMurid
    {
        return $this->waliMurid ?? throw new LogicException("Akun #{$this->id} tidak punya profil wali murid.");
    }

    /**
     * Profil guru milik guru atau Kepala Sekolah (A2.1), dipakai sebagai pembuat kegiatan kelas dan rapor.
     */
    public function profilGuru(): Guru
    {
        return $this->guru ?? throw new LogicException("Akun #{$this->id} tidak punya profil guru.");
    }

    /**
     * Izin per modul (A2.13): Kepala Sekolah selalu kelola semua modul, guru sesuai `izin_guru`, wali murid tidak
     * punya izin. Dibaca dari database di setiap request tanpa cache, jadi izin yang dicabut Kepala Sekolah langsung
     * berlaku di request berikutnya.
     *
     * @return array<string, LevelIzin|null> level per nilai `ModulIzin`, berisi semua modul
     */
    public function izinEfektif(): array
    {
        $modul = array_column(ModulIzin::cases(), 'value');

        return match ($this->role) {
            Role::SuperAdmin => array_fill_keys($modul, LevelIzin::Kelola),
            Role::Guru => $this->loadMissing('guru.izin')->guru?->izinPerModul() ?? array_fill_keys($modul, null),
            Role::WaliMurid => array_fill_keys($modul, null),
        };
    }

    public function punyaIzin(ModulIzin $modul, LevelIzin $level = LevelIzin::Lihat): bool
    {
        return $this->izinEfektif()[$modul->value]?->mencakup($level) ?? false;
    }

    /**
     * @throws IzinKurangException
     */
    public function pastikanIzin(ModulIzin $modul, LevelIzin $level): void
    {
        if (! $this->punyaIzin($modul, $level)) {
            throw IzinKurangException::untuk($modul, $level);
        }
    }
}
