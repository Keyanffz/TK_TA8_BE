<?php

use App\Enums\Hubungan;
use App\Models\Murid;
use App\Models\User;
use App\Models\WaliMurid;
use App\Notifications\ResetPasswordNotification;
use App\Services\WaliMuridService;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;

/**
 * Akun wali otomatis Kirana (NIS TA20260007, lahir 15 Maret 2021) dan Kepala Sekolah dengan password.
 */
beforeEach(function () {
    $this->freezeTime();
    $this->kepsek = buatKepalaSekolah();
    $this->kepsek->update(['email' => 'sekolah@tkta8.test', 'password' => 'rahasia123']);
    $this->kirana = Murid::factory()->create(['nis' => 'TA20260007', 'tanggal_lahir' => '2021-03-15']);
    $this->wali = app(WaliMuridService::class)->buatAkunOtomatis($this->kirana, Hubungan::Ibu, null, null, $this->kepsek);
});

function masukWali(object $test, string $ip, string $password, string $username = 'TA20260007'): object
{
    return $test->withServerVariables(['REMOTE_ADDR' => $ip])->postJson('/api/v1/auth/wali/login', ['username' => $username, 'password' => $password]);
}

function masukStaff(object $test, string $ip, string $password, string $email = 'sekolah@tkta8.test'): object
{
    return $test->withServerVariables(['REMOTE_ADDR' => $ip])->postJson('/api/v1/auth/staff/login', ['email' => $email, 'password' => $password]);
}

it('menolak ejaan NIS dengan huruf mirip sebelum password diperiksa, sama seperti NIS yang tidak terdaftar', function (string $username) {
    $asing = masukWali($this, '203.0.113.1', '15032021', 'TA20269999')->assertStatus(422)->json();

    expect(masukWali($this, '203.0.113.1', '15032021', $username)->assertStatus(422)->json())->toBe($asing);
})->with(['huruf lebar' => 'ＴＡ20260007', 'huruf beraksen' => 'TÀ20260007', 'angka lebar' => 'TA2026000７', 'karakter tak terlihat' => "TA2026\u{200B}0007"]);

it('hanya menemukan akun staff dengan email yang sama persis setelah dinormalkan', function () {
    masukStaff($this, '203.0.113.1', 'rahasia123', ' Sekolah@TKTA8.test ')->assertOk();
    masukStaff($this, '203.0.113.2', 'rahasia123', 'sekolâh@tkta8.test')->assertStatus(422);
    masukStaff($this, '203.0.113.3', 'rahasia123', 'ｓekolah@tkta8.test')->assertStatus(422);
    expect(User::factory()->create(['email' => 'sekolâh@tkta8.test'])->exists)->toBeTrue();
});

it('membatasi 20 login staff gagal per jam per email walau IP-nya berganti', function () {
    foreach (range(1, 20) as $ke) {
        masukStaff($this, "203.0.113.{$ke}", 'salahsalah1')->assertStatus(422);
    }

    masukStaff($this, '203.0.113.99', 'rahasia123')->assertTooManyRequests();
    masukStaff($this, '203.0.113.99', 'salahsalah1', 'lain@tkta8.test')->assertStatus(422);
});

it('tetap menerima pemilik akun dari IP yang pernah berhasil masuk saat jatah gagal akunnya dihabiskan orang lain', function () {
    masukWali($this, '198.51.100.7', '15032021')->assertOk();

    foreach (range(1, 10) as $ke) {
        masukWali($this, "203.0.113.{$ke}", 'salahSalah1')->assertStatus(422);
    }

    masukWali($this, '203.0.113.99', '15032021')->assertTooManyRequests();
    masukWali($this, '198.51.100.7', '15032021')->assertOk();
});

it('menghitung percobaan yang masih berjalan, jadi tebakan bersamaan tidak melewati batas gagal', function () {
    foreach (range(1, 9) as $ke) {
        masukWali($this, "203.0.113.{$ke}", 'salahSalah1')->assertStatus(422);
    }

    // Percobaan ke-11 datang saat percobaan ke-10 masih memeriksa password.
    $status = [];
    Hash::shouldReceive('check')->andReturnUsing(function () use (&$status): bool {
        if ($status === []) {
            $status[] = null;
            $status[] = masukWali($this, '203.0.113.50', '15032021')->status();
        }

        return false;
    });
    Hash::shouldReceive('getDefaultDriver')->andReturn('bcrypt');
    masukWali($this, '203.0.113.10', 'salahSalah1')->assertStatus(422);

    expect($status[1])->toBe(429);
});

it('membatasi 10 password lama yang salah per jam saat ganti password', function () {
    $wali = WaliMurid::factory()->create()->user;
    $wali->update(['password' => 'melati2026']);
    $token = $wali->createToken('web')->plainTextToken;
    $ganti = fn (string $lama, string $baru = 'mawarMerah26') => $this->withToken($token)
        ->putJson('/api/v1/auth/password', ['current_password' => $lama, 'password' => $baru, 'password_confirmation' => $baru]);

    foreach (range(1, 12) as $_) {
        $ganti('melati2026', 'pendek')->assertStatus(422)->assertJsonMissingPath('errors.current_password');
    }
    foreach (range(1, 10) as $_) {
        $ganti('salahSalah1')->assertStatus(422)->assertJsonPath('errors.current_password.0', fn (string $pesan): bool => $pesan !== '');
    }

    $ganti('melati2026')->assertTooManyRequests()->assertHeader('Retry-After');
    $this->travel(61)->minutes();
    $ganti('melati2026')->assertOk();
});

it('tidak memberi token kalau password direset saat login sedang berjalan', function () {
    $sudah = false;
    Event::listen(TransactionBeginning::class, function () use (&$sudah): void {
        if (! $sudah) {
            $sudah = true;
            DB::table('users')->where('id', $this->kepsek->id)->update(['password' => Hash::make('passwordBaru2026')]);
        }
    });

    masukStaff($this, '203.0.113.1', 'rahasia123')->assertStatus(422)->assertJsonPath('code', 'BUSINESS_RULE');
    expect($this->kepsek->tokens()->count())->toBe(0);
});

it('tidak menimpa password hasil reset dengan ganti password yang sedang berjalan', function () {
    $token = $this->kepsek->createToken('web')->plainTextToken;
    $sudah = false;
    Event::listen(TransactionBeginning::class, function () use (&$sudah): void {
        if (! $sudah) {
            $sudah = true;
            DB::table('users')->where('id', $this->kepsek->id)->update(['password' => Hash::make('passwordBaru2026')]);
        }
    });

    $this->withToken($token)->putJson('/api/v1/auth/password', ['current_password' => 'rahasia123', 'password' => 'penyusup2026', 'password_confirmation' => 'penyusup2026'])
        ->assertStatus(422)->assertJsonPath('code', 'BUSINESS_RULE');
    // Reset tiruan di atas ikut dibatalkan bersama transaksinya, jadi yang diperiksa hanya password penyusup tidak tersimpan.
    expect(Hash::check('penyusup2026', (string) $this->kepsek->fresh()?->password))->toBeFalse();
});

it('tidak menimpa password baru wali saat tanggal lahir anak diubah di waktu yang sama', function () {
    $this->wali->user->load('waliMurid');
    DB::table('users')->where('id', $this->wali->user_id)->update(['password' => Hash::make('kiranaCeria21')]);
    $sudah = false;
    Event::listen(TransactionBeginning::class, function () use (&$sudah): void {
        if (! $sudah && DB::transactionLevel() > 2) {
            $sudah = true;
            DB::table('users')->where('id', $this->wali->user_id)->update(['wajib_ganti_password' => false]);
        }
    });

    $this->kirana->update(['tanggal_lahir' => '2021-03-16']);
    DB::transaction(fn () => app(WaliMuridService::class)->sesuaikanPasswordAwal($this->kirana, $this->kepsek));

    expect($sudah)->toBeTrue()->and(Hash::check('kiranaCeria21', (string) $this->wali->user->fresh()?->password))->toBeTrue();
});

it('menolak email yang terlalu panjang sebelum formatnya diperiksa di ketiga formulir', function (string $url, array $isi) {
    $pas = str_repeat('n', 64).'@'.str_repeat('a', 60).'.'.str_repeat('b', 60).'.'.str_repeat('c', 60).'.tka.id';
    expect(strlen($pas))->toBe(254);
    $galat = fn (mixed $email): ?string => $this->postJson($url, ['email' => $email, ...$isi])->json('errors.email.0');

    expect($galat("n{$pas}"))->toContain('254')
        ->and($galat($pas) ?? '')->not->toContain('254')
        ->and($galat(['a@b.id']))->toBeString()
        ->and($galat('bukan-email'))->toContain('valid');
})->with([
    'login' => ['/api/v1/auth/staff/login', ['password' => 'x']],
    'lupa password' => ['/api/v1/auth/forgot-password', []],
    'reset password' => ['/api/v1/auth/reset-password', ['token' => 'x', 'password' => 'passwordBaru2026', 'password_confirmation' => 'passwordBaru2026']],
]);

it('membalas 422, bukan galat server, untuk isian berbentuk array', function (string $url, array $isi, string $metode = 'POST') {
    $token = $this->kepsek->createToken('web')->plainTextToken;

    $this->withToken($metode === 'PUT' ? $token : '')->json($metode, $url, $isi)->assertStatus(422)->assertJsonPath('code', 'VALIDATION_ERROR');
})->with([
    'login wali' => ['/api/v1/auth/wali/login', ['username' => ['a'], 'password' => 'x']],
    'login staff' => ['/api/v1/auth/staff/login', ['email' => ['a'], 'password' => 'x']],
    'PPDB publik' => ['/api/v1/public/pendaftaran', ['status_yatim_piatu' => ['a'], 'kontak_utama' => ['b']]],
    'ganti password' => ['/api/v1/auth/password', ['current_password' => ['a'], 'password' => ['b']], 'PUT'],
]);

it('tetap mewajibkan ganti password setelah direset walau wali baru saja mengganti password awalnya', function () {
    $wali = WaliMurid::query()->with('user')->findOrFail($this->wali->id);
    DB::table('users')->where('id', $wali->user_id)->update(['wajib_ganti_password' => false, 'password' => Hash::make('kiranaCeria21')]);

    app(WaliMuridService::class)->resetPassword($wali, $this->kepsek);

    $akun = User::query()->findOrFail($wali->user_id);
    expect($akun->wajib_ganti_password)->toBeTrue()->and(Hash::check('15032021', (string) $akun->password))->toBeTrue();
});

it('mengenkripsi token reset password di antrean', function () {
    config(['queue.default' => 'database']);
    $this->kepsek->notify(new ResetPasswordNotification('token-rahasia-uji'));

    expect(DB::table('jobs')->sole()->payload)->not->toContain('token-rahasia-uji');
});

it('membatasi 300 login wali gagal per hari per IP walau NIS-nya berganti, kecuali untuk wali yang pernah masuk dari IP itu', function () {
    $dikenal = app(WaliMuridService::class)->buatAkunOtomatis(Murid::factory()->create(['nis' => 'TA20260008', 'tanggal_lahir' => '2021-04-20']), Hubungan::Ibu, null, null, $this->kepsek);
    masukWali($this, '203.0.113.5', '20042021', (string) $dikenal->user->username)->assertOk();

    foreach (range(1, 300) as $ke) {
        if ($ke % 20 === 1) {
            $this->travel(2)->minutes();
        }
        masukWali($this, '203.0.113.5', '15032021', sprintf('TA2025%04d', $ke))->assertStatus(422);
    }
    $this->travel(2)->minutes();

    masukWali($this, '203.0.113.5', '15032021')->assertTooManyRequests();
    masukWali($this, '203.0.113.5', '20042021', 'TA20260008')->assertOk();
    masukWali($this, '203.0.113.6', '15032021')->assertOk();
});

it('menghitung satu blok IPv6 /64 sebagai satu pengunjung', function () {
    foreach (range(1, 10) as $ke) {
        masukStaff($this, "2001:db8:1:2::{$ke}", 'salahsalah1', "orang{$ke}@tkta8.test")->assertStatus(422);
    }

    masukStaff($this, '2001:db8:1:2:ffff::1', 'salahsalah1', 'orang99@tkta8.test')->assertTooManyRequests();
    masukStaff($this, '2001:db8:1:3::1', 'salahsalah1', 'orang99@tkta8.test')->assertStatus(422);
});

it('tidak membiarkan nama akun berisi IP menghabiskan jatah IP yang dikenal', function () {
    masukStaff($this, '198.51.100.7', 'rahasia123')->assertOk();

    foreach (range(1, 20) as $ke) {
        masukStaff($this, "203.0.113.{$ke}", 'salahsalah1', 'sekolah@tkta8.test|198.51.100.7')->assertStatus(422);
    }

    masukStaff($this, '198.51.100.7', 'rahasia123')->assertOk();
});
