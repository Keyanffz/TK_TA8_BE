<?php

use App\Enums\Hubungan;
use App\Enums\Role;
use App\Enums\StatusAkun;
use App\Models\Murid;
use App\Models\User;
use App\Models\WaliMurid;
use App\Services\WaliMuridService;
use Illuminate\Support\Facades\Hash;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    $this->kepsek = buatKepalaSekolah();
});

function dataMuridBaru(array $timpa = []): array
{
    return [
        'nama_lengkap' => 'Raka Aditya Pratama',
        'nama_panggilan' => 'Raka',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Semarang',
        'tanggal_lahir' => '2021-11-05',
        'agama' => 'Islam',
        'alamat' => 'Jl. Pedurungan Kidul No. 8, Semarang',
        'tanggal_masuk' => '2026-07-13',
        ...$timpa,
    ];
}

/**
 * Murid ditambahkan lewat `POST /murid`, lalu NIS-nya diisi Kepala Sekolah sehingga akun walinya dibuat.
 */
function muridDenganNis(object $test, User $kepsek, string $nis = 'TA20260001'): Murid
{
    $id = $test->actingAs($kepsek)->postJson('/api/v1/murid', dataMuridBaru())->assertCreated()->json('data.id');
    $test->actingAs($kepsek)->patchJson("/api/v1/murid/{$id}/nis", ['nis' => $nis])->assertOk();

    return Murid::query()->findOrFail($id);
}

it('membuat akun wali dengan username NIS dan password kode kartu akun saat Kepala Sekolah mengisi NIS', function () {
    $id = $this->actingAs($this->kepsek)->postJson('/api/v1/murid', dataMuridBaru())->json('data.id');

    $response = $this->actingAs($this->kepsek)->patchJson("/api/v1/murid/{$id}/nis", ['nis' => 'ta 2026 0001'])
        ->assertOk()
        ->assertJsonPath('message', 'NIS TA20260001 tersimpan untuk Raka Aditya Pratama. Akun wali dibuat dengan username TA20260001; kartu akunnya dapat diunduh.')
        ->assertJsonPath('data.nis', 'TA20260001')
        ->assertJsonPath('data.wali.0.nama', 'Wali Raka')
        ->assertJsonPath('data.wali.0.email', null)
        ->assertJsonPath('data.wali.0.hubungan', 'wali')
        ->assertJsonPath('data.wali.0.is_kontak_utama', true);

    $nis = $response->json('data.nis');
    $user = User::query()->where('username', $nis)->sole();

    expect($user->role)->toBe(Role::WaliMurid)
        ->and($user->status)->toBe(StatusAkun::Aktif)
        ->and($user->email)->toBeNull()
        ->and($user->wajib_ganti_password)->toBeTrue()
        ->and(Hash::check(Murid::query()->findOrFail($id)->passwordAwalWali(), (string) $user->password))->toBeTrue()
        ->and($user->waliMurid?->profil_lengkap)->toBeFalse();

    $log = Activity::query()->where('log_name', 'akun')->where('event', 'dibuat')->sole();
    expect($log->causer_id)->toBe($this->kepsek->id)
        ->and($log->subject_id)->toBe($user->id)
        ->and($log->properties->all())->toBe(['murid_id' => $response->json('data.id'), 'username' => $nis]);

    $this->postJson('/api/v1/auth/wali/login', ['username' => $nis, 'password' => Murid::query()->findOrFail($id)->passwordAwalWali()])
        ->assertOk()
        ->assertJsonPath('data.user.wajib_ganti_password', true)
        ->assertJsonPath('data.user.wali_murid.anak.0.nama_panggilan', 'Raka');
});

it('membatalkan pengisian NIS kalau akun walinya gagal dibuat', function () {
    $id = $this->actingAs($this->kepsek)->postJson('/api/v1/murid', dataMuridBaru())->json('data.id');
    $this->mock(WaliMuridService::class)->shouldReceive('buatAkunOtomatis')->andThrow(new RuntimeException('Gagal menulis akun.'));

    $this->actingAs($this->kepsek)->patchJson("/api/v1/murid/{$id}/nis", ['nis' => 'TA20260001'])->assertServerError();

    expect(Murid::query()->findOrFail($id)->nis)->toBeNull()
        ->and(Activity::query()->where('event', 'nis_diisi')->exists())->toBeFalse();
});

it('menonaktifkan akun wali otomatis yang belum dipakai dan membebaskan NIS-nya saat murid dihapus', function () {
    $murid = muridDenganNis($this, $this->kepsek);
    $akun = User::query()->where('username', 'TA20260001')->sole();
    $akun->createToken('web');

    $this->actingAs($this->kepsek)->deleteJson("/api/v1/murid/{$murid->id}")->assertOk();

    expect($akun->fresh()?->status)->toBe(StatusAkun::Nonaktif)
        ->and($akun->fresh()?->username)->toBeNull()
        ->and(Murid::withTrashed()->findOrFail($murid->id)->nis)->toBeNull()
        ->and($akun->tokens()->count())->toBe(0)
        ->and($akun->waliMurid?->murid()->count())->toBe(0)
        ->and(Activity::query()->where('log_name', 'akun')->where('event', 'dinonaktifkan')->where('subject_id', $akun->id)->exists())->toBeTrue();
});

it('tidak menyentuh akun wali yang sudah dipakai saat murid dihapus', function () {
    $murid = Murid::factory()->create(['nis' => 'TA20260005']);
    $wali = WaliMurid::factory()->for(User::factory()->waliMurid()->state(['username' => 'TA20260005']))->create();
    $murid->waliMurid()->attach($wali, ['hubungan' => Hubungan::Ibu, 'is_kontak_utama' => true]);

    $this->actingAs($this->kepsek)->deleteJson("/api/v1/murid/{$murid->id}")->assertOk();

    expect($wali->user->fresh()?->status)->toBe(StatusAkun::Aktif);
});

it('membuat password awal yang tetap per murid, berbeda antarmurid, dan bukan tanggal lahir', function () {
    [$raka, $salma] = Murid::factory()->count(2)->create(['tanggal_lahir' => '2021-11-05']);
    $kode = $raka->passwordAwalWali();

    expect($kode)->toMatch('/^[bcdfghjkmnpqrstvwxyz2-9]{8}$/')
        ->and($raka->fresh()?->passwordAwalWali())->toBe($kode)
        ->and($salma->passwordAwalWali())->not->toBe($kode);

    config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
    expect($raka->passwordAwalWali())->not->toBe($kode);
});

it('tidak mengubah password akun wali saat tanggal lahir murid dikoreksi', function () {
    $murid = muridDenganNis($this, $this->kepsek);

    $this->actingAs($this->kepsek)->putJson("/api/v1/murid/{$murid->id}", dataMuridBaru(['tanggal_lahir' => '2021-12-06']))->assertOk();

    $this->postJson('/api/v1/auth/wali/login', ['username' => 'TA20260001', 'password' => $murid->passwordAwalWali()])->assertOk();
    $this->postJson('/api/v1/auth/wali/login', ['username' => 'TA20260001', 'password' => '06122021'])->assertStatus(422);
});

it('memindahkan akun lama yang belum mengganti password awalnya ke kode kartu akun', function () {
    $murid = muridDenganNis($this, $this->kepsek);
    $belum = User::query()->where('username', 'TA20260001')->sole();
    $belum->update(['password' => '05112021']);
    $sudah = User::factory()->waliMurid()->create(['password' => 'rakaCeria21']);
    WaliMurid::factory()->for($sudah)->create()->murid()->attach($murid, ['hubungan' => Hubungan::Ayah, 'is_kontak_utama' => false]);
    $dilepas = WaliMurid::factory()->for(User::factory()->waliMurid()->wajibGantiPassword()->state(['password' => null]))->create();
    $migrasi = require database_path('migrations/2026_12_25_100000_ganti_password_awal_wali_ke_kode_kartu.php');

    $migrasi->up();
    expect(Hash::check($murid->passwordAwalWali(), (string) $belum->fresh()?->password))->toBeTrue()
        ->and(Hash::check('rakaCeria21', (string) $sudah->fresh()?->password))->toBeTrue()
        ->and($dilepas->user->fresh()?->password)->toBeNull();

    $migrasi->down();
    expect(Hash::check('05112021', (string) $belum->fresh()?->password))->toBeTrue();
});
