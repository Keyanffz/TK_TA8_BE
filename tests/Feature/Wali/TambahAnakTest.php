<?php

use App\Enums\Hubungan;
use App\Enums\StatusAkun;
use App\Enums\StatusMurid;
use App\Models\Kelas;
use App\Models\Murid;
use App\Models\TahunAjaran;
use App\Models\WaliMurid;
use App\Notifications\AnakTertautNotification;
use App\Services\WaliMuridService;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    Notification::fake();
    $this->kepsek = buatKepalaSekolah();
    $this->wali = WaliMurid::factory()->create();
    $this->wali->murid()->attach(Murid::factory()->create(), ['hubungan' => Hubungan::Ibu, 'is_kontak_utama' => true]);
    $this->adik = Murid::factory()->create(['nis' => 'TA20260031', 'nama_panggilan' => 'Kirana', 'tanggal_lahir' => '2022-03-09']);
    $this->akunAdik = app(WaliMuridService::class)->buatAkunOtomatis($this->adik, Hubungan::Wali, null, null, $this->kepsek);
});

function tambahAnak(object $test, WaliMurid $wali, array $timpa = []): object
{
    return $test->actingAs($wali->user)->postJson('/api/v1/wali/tambah-anak', [
        'nis' => 'TA20260031',
        'tanggal_lahir' => '2022-03-09',
        'hubungan' => 'ibu',
        ...$timpa,
    ]);
}

it('menautkan adik dan menonaktifkan akun otomatisnya yang belum dipakai', function () {
    $kelas = Kelas::factory()->for(TahunAjaran::factory()->aktif())->create(['nama' => 'TK A2']);
    $this->adik->kelas()->attach($kelas);
    $this->akunAdik->user->createToken('web');

    tambahAnak($this, $this->wali)
        ->assertOk()
        ->assertJsonPath('message', 'Kirana berhasil ditambahkan ke akun Anda.')
        ->assertJsonPath('data.id', $this->adik->id)
        ->assertJsonPath('data.kelas', ['id' => $kelas->id, 'nama' => 'TK A2'])
        ->assertJsonPath('data.hubungan', 'ibu')
        ->assertJsonPath('data.is_kontak_utama', true);

    expect($this->adik->waliMurid()->pluck('wali_murid.id')->all())->toBe([$this->wali->id])
        ->and($this->akunAdik->user->fresh()?->status)->toBe(StatusAkun::Nonaktif)
        ->and($this->akunAdik->user->tokens()->count())->toBe(0);

    $log = Activity::query()->where('log_name', 'wali')->sole();
    expect($log->event)->toBe('tertaut')
        ->and($log->causer_id)->toBe($this->wali->user_id)
        ->and($log->subject_id)->toBe($this->adik->id)
        ->and(Activity::query()->where('log_name', 'akun')->where('event', 'dinonaktifkan')->where('subject_id', $this->akunAdik->user_id)->exists())->toBeTrue();

    Notification::assertSentTo($this->kepsek, AnakTertautNotification::class);
    Notification::assertNotSentTo($this->akunAdik->user, AnakTertautNotification::class);

    $this->getJson('/api/v1/auth/me')->assertJsonCount(2, 'data.wali_murid.anak');
});

it('menolak menautkan sendiri anak yang sudah punya akun wali aktif', function () {
    $this->akunAdik->user->update(['wajib_ganti_password' => false, 'password' => 'ayahKirana22']);

    tambahAnak($this, $this->wali)
        ->assertStatus(422)
        ->assertJsonPath('errors.nis', [WaliMuridService::PESAN_NIS_TIDAK_COCOK]);

    expect($this->adik->waliMurid()->count())->toBe(1)
        ->and($this->akunAdik->user->fresh()?->status)->toBe(StatusAkun::Aktif);

    Notification::assertNothingSent();
});

it('menolak menautkan sendiri anak yang akun walinya pernah dipakai walau akun itu nonaktif atau sudah direset', function (Closure $ubah) {
    $token = $this->akunAdik->user->createToken('web')->plainTextToken;
    $this->withToken($token)->putJson('/api/v1/auth/password', [
        'current_password' => $this->adik->passwordAwalWali(), 'password' => 'ayahKirana22', 'password_confirmation' => 'ayahKirana22',
    ])->assertOk();
    app('auth')->forgetGuards();
    $this->withoutToken();
    $ubah($this);

    $terkunci = tambahAnak($this, $this->wali)->assertStatus(422)->json();
    expect($terkunci)->toBe(tambahAnak($this, $this->wali, ['tanggal_lahir' => '2022-01-01'])->assertStatus(422)->json());
    expect($this->adik->waliMurid()->pluck('wali_murid.id')->all())->toBe([$this->akunAdik->id]);
})->with([
    'dinonaktifkan' => [fn ($test) => $test->actingAs($test->kepsek)->patchJson("/api/v1/wali-murid/{$test->akunAdik->id}/status", ['status' => 'nonaktif'])->assertOk()],
    'password direset' => [fn ($test) => $test->actingAs($test->kepsek)->postJson("/api/v1/wali-murid/{$test->akunAdik->id}/reset-password")->assertOk()],
]);

it('menolak wali yang tautannya dilepas Kepala Sekolah menautkan dirinya lagi, tetapi Kepala Sekolah bisa', function () {
    tambahAnak($this, $this->wali)->assertOk();
    $this->actingAs($this->kepsek)->deleteJson("/api/v1/murid/{$this->adik->id}/wali/{$this->wali->id}")->assertOk();

    tambahAnak($this, $this->wali)->assertStatus(422)->assertJsonPath('code', 'VALIDATION_ERROR');
    tambahAnak($this, WaliMurid::factory()->create())->assertStatus(422)->assertJsonPath('code', 'VALIDATION_ERROR');
    expect($this->adik->waliMurid()->count())->toBe(0);

    $this->actingAs($this->kepsek)->postJson("/api/v1/murid/{$this->adik->id}/wali", ['wali_murid_id' => $this->wali->id, 'hubungan' => 'ibu'])->assertOk();
    expect($this->adik->waliMurid()->pluck('wali_murid.id')->all())->toBe([$this->wali->id]);
});

it('menolak wali kedua yang menambahkan anak yang sama bersamaan', function () {
    $lain = WaliMurid::factory()->create();
    $sudah = false;
    Event::listen(TransactionBeginning::class, function () use (&$sudah, $lain): void {
        if (! $sudah) {
            $sudah = true;
            app(WaliMuridService::class)->tambahAnak($lain->load('user'), 'TA20260031', Carbon::parse('2022-03-09'), Hubungan::Ayah);
        }
    });

    tambahAnak($this, $this->wali)->assertStatus(422);
    // Tautan wali lain di atas ikut dibatalkan bersama transaksi tiruannya; yang diperiksa hanya permintaan kedua ditolak.
    expect($this->wali->murid()->whereKey($this->adik->id)->exists())->toBeFalse();
});

it('menyebut username wali yang menautkan hanya ke Kepala Sekolah', function () {
    $this->wali->user->update(['name' => 'Ibu Kirana', 'username' => 'TA20250010']);
    tambahAnak($this, $this->wali)->assertOk();

    Notification::assertSentTo($this->kepsek, AnakTertautNotification::class, fn (AnakTertautNotification $notifikasi): bool => $notifikasi
        ->toDatabase($this->kepsek)['pesan'] === 'Ibu Kirana, username TA20250010, menautkan akunnya ke Kirana sebagai ibu.'
        && $notifikasi->toDatabase($this->akunAdik->user)['pesan'] === 'Ibu Kirana menautkan akunnya ke Kirana sebagai ibu.');
});

it('membatasi 10 percobaan tambah anak gagal per hari untuk satu NIS dari akun mana pun', function () {
    $this->freezeTime();

    foreach (range(1, 10) as $ke) {
        $penebak = WaliMurid::factory()->create();
        tambahAnak($this, $penebak, ['tanggal_lahir' => sprintf('2022-01-%02d', $ke)])->assertStatus(422);
    }

    tambahAnak($this, $this->wali)->assertTooManyRequests();
    tambahAnak($this, $this->wali, ['nis' => 'TA20269999'])->assertStatus(422);

    $this->travel(1)->day();
    tambahAnak($this, $this->wali)->assertOk();
});

it('tidak menonaktifkan akun otomatis yang juga tertaut ke anak lain', function () {
    $this->akunAdik->murid()->attach(Murid::factory()->create(), ['hubungan' => Hubungan::Ayah, 'is_kontak_utama' => true]);

    tambahAnak($this, $this->wali)->assertOk();

    expect($this->akunAdik->user->fresh()?->status)->toBe(StatusAkun::Aktif)
        ->and($this->adik->waliMurid()->count())->toBe(2);
});

it('menerima NIS yang diketik dengan huruf kecil atau spasi', function () {
    tambahAnak($this, $this->wali, ['nis' => ' ta2026 0031 '])->assertOk();
});

it('menolak NIS atau tanggal lahir yang tidak cocok dengan pesan yang sama', function (array $timpa) {
    tambahAnak($this, $this->wali, $timpa)
        ->assertStatus(422)
        ->assertJsonPath('code', 'VALIDATION_ERROR')
        ->assertJsonPath('errors.nis', [WaliMuridService::PESAN_NIS_TIDAK_COCOK]);

    expect($this->akunAdik->user->fresh()?->status)->toBe(StatusAkun::Aktif);
})->with([
    'NIS tidak terdaftar' => [['nis' => 'TA20269999']],
    'tanggal lahir salah' => [['tanggal_lahir' => '2022-03-10']],
    'NIS dengan huruf lebar yang disamakan kolasi database' => [['nis' => 'ＴＡ20260031']],
]);

it('menolak anak yang sudah tertaut ke akun yang sama', function () {
    tambahAnak($this, $this->wali)->assertOk();

    tambahAnak($this, $this->wali)
        ->assertStatus(422)
        ->assertJsonPath('code', 'BUSINESS_RULE')
        ->assertJsonPath('message', 'Kirana sudah tertaut ke akun Anda.');
});

it('menolak anak yang tidak lagi aktif di sekolah', function () {
    $this->adik->update(['status' => StatusMurid::Pindah, 'tanggal_keluar' => '2026-09-01']);

    tambahAnak($this, $this->wali)
        ->assertStatus(422)
        ->assertJsonPath('code', 'BUSINESS_RULE');
});

it('memvalidasi isian tambah anak', function (array $timpa, string $field) {
    tambahAnak($this, $this->wali, $timpa)
        ->assertStatus(422)
        ->assertJsonValidationErrors([$field]);
})->with([
    'NIS kosong' => [['nis' => ''], 'nis'],
    'format tanggal salah' => [['tanggal_lahir' => '09-03-2022'], 'tanggal_lahir'],
    'hubungan asing' => [['hubungan' => 'kakek'], 'hubungan'],
]);

it('membatasi 5 percobaan tambah anak per menit per akun wali', function () {
    foreach (range(1, 5) as $_) {
        tambahAnak($this, $this->wali, ['nis' => 'TA20269999'])->assertStatus(422);
    }

    tambahAnak($this, $this->wali)
        ->assertTooManyRequests()
        ->assertJsonPath('code', 'TOO_MANY_REQUESTS');

    tambahAnak($this, WaliMurid::factory()->create(), ['nis' => 'TA20269999'])->assertStatus(422);
});

it('hanya tersedia untuk wali murid yang sudah mengganti password awal', function () {
    $this->actingAs(buatGuru()->user)->postJson('/api/v1/wali/tambah-anak', [])->assertForbidden();

    $this->wali->user->update(['wajib_ganti_password' => true]);
    tambahAnak($this, $this->wali)
        ->assertForbidden()
        ->assertJsonPath('code', 'PASSWORD_WAJIB_DIGANTI');
});

it('membatasi 20 percobaan tambah anak gagal per hari per akun walau NIS-nya berganti', function () {
    $wali = WaliMurid::factory()->create();
    $coba = fn (int $ke) => $this->actingAs($wali->user)->postJson('/api/v1/wali/tambah-anak', ['nis' => sprintf('TA2025%04d', $ke), 'tanggal_lahir' => '2021-03-15', 'hubungan' => 'ibu']);

    foreach (range(1, 20) as $ke) {
        if ($ke % 5 === 1) {
            $this->travel(2)->minutes();
        }
        $coba($ke)->assertStatus(422);
    }

    $this->travel(2)->minutes();
    $coba(21)->assertTooManyRequests();
});
