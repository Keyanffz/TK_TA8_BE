<?php

use App\Models\User;
use App\Models\WaliMurid;
use App\Notifications\ResetPasswordNotification;
use Carbon\CarbonInterval;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Sleep;

const PESAN_TAUTAN_TERKIRIM = 'Jika email ini terdaftar sebagai akun Kepala Sekolah, tautan untuk mengatur ulang password sudah dikirim. Periksa kotak masuk atau folder spam.';

// Waktu respons sengaja diratakan `Timebox`; test tidak perlu menunggunya.
beforeEach(fn () => Sleep::fake());

it('mengirim tautan reset yang mengarah ke halaman frontend', function () {
    Notification::fake();
    $kepsek = buatKepalaSekolah();

    $this->postJson('/api/v1/auth/forgot-password', ['email' => strtoupper($kepsek->email)])
        ->assertOk()
        ->assertJsonPath('message', PESAN_TAUTAN_TERKIRIM);

    Notification::assertSentTo($kepsek, ResetPasswordNotification::class, function (ResetPasswordNotification $notifikasi) use ($kepsek): bool {
        $email = $notifikasi->toMail($kepsek);

        return $email->subject === 'Atur ulang password'
            && str_starts_with((string) $email->actionUrl, 'http://localhost:3000/mudarris/reset-password?token=')
            && str_contains((string) $email->actionUrl, 'email='.urlencode($kepsek->email));
    });
});

it('memberi respons yang sama untuk email yang tidak bisa direset', function (Closure $email) {
    Notification::fake();

    $this->postJson('/api/v1/auth/forgot-password', ['email' => $email()])
        ->assertOk()
        ->assertJsonPath('message', PESAN_TAUTAN_TERKIRIM);

    Notification::assertNothingSent();
})->with([
    'email tidak terdaftar' => [fn () => 'tidak.ada@gmail.com'],
    'akun guru' => [fn () => buatGuru()->user->email],
    'akun wali murid yang memiliki email' => [fn () => WaliMurid::factory()->for(User::factory()->waliMurid()->state(['email' => 'dewi.lestari@wali.tkta8.test']))->create()->user->email],
]);

it('mengatur password baru dan mencabut semua sesi lama', function () {
    $kepsek = buatKepalaSekolah();
    $kepsek->createToken('web');
    $kepsek->createToken('mobile');
    $token = Password::broker()->createToken($kepsek);

    $this->postJson('/api/v1/auth/reset-password', [
        'token' => $token,
        'email' => $kepsek->email,
        'password' => 'passwordBaru2026',
        'password_confirmation' => 'passwordBaru2026',
    ])->assertOk()->assertJsonPath('message', 'Password berhasil diatur ulang. Silakan masuk dengan password baru.');

    expect(Hash::check('passwordBaru2026', (string) $kepsek->fresh()?->password))->toBeTrue()
        ->and($kepsek->tokens()->count())->toBe(0);

    $this->postJson('/api/v1/auth/staff/login', ['email' => $kepsek->email, 'password' => 'passwordBaru2026'])->assertOk();
});

it('menolak token reset yang salah atau sudah dipakai', function () {
    $kepsek = buatKepalaSekolah();
    $token = Password::broker()->createToken($kepsek);
    $data = ['email' => $kepsek->email, 'password' => 'passwordBaru2026', 'password_confirmation' => 'passwordBaru2026'];

    $this->postJson('/api/v1/auth/reset-password', [...$data, 'token' => 'token-karangan'])
        ->assertStatus(422)
        ->assertJsonPath('errors.email', ['Tautan reset password tidak valid atau sudah kedaluwarsa. Minta tautan baru dari halaman lupa password.']);

    $this->postJson('/api/v1/auth/reset-password', [...$data, 'token' => $token])->assertOk();
    $this->postJson('/api/v1/auth/reset-password', [...$data, 'token' => $token])->assertStatus(422);
});

it('menolak token reset yang kedaluwarsa', function () {
    $kepsek = buatKepalaSekolah();
    $token = Password::broker()->createToken($kepsek);
    $this->travel(61)->minutes();

    $this->postJson('/api/v1/auth/reset-password', [
        'token' => $token,
        'email' => $kepsek->email,
        'password' => 'passwordBaru2026',
        'password_confirmation' => 'passwordBaru2026',
    ])->assertStatus(422)->assertJsonValidationErrors(['email']);
});

it('tidak mereset password akun guru', function () {
    $guru = buatGuru()->user;
    $token = Password::broker()->createToken($guru);

    $this->postJson('/api/v1/auth/reset-password', [
        'token' => $token,
        'email' => $guru->email,
        'password' => 'passwordBaru2026',
        'password_confirmation' => 'passwordBaru2026',
    ])->assertStatus(422)->assertJsonValidationErrors(['email']);

    expect($guru->fresh()?->password)->toBeNull();
});

it('tidak mereset password akun wali murid', function () {
    $wali = User::factory()->waliMurid()->create();

    $this->postJson('/api/v1/auth/reset-password', [
        'token' => 'apa-saja',
        'email' => $wali->email,
        'password' => 'passwordBaru2026',
        'password_confirmation' => 'passwordBaru2026',
    ])->assertStatus(422);

    expect(Hash::check('passwordBaru2026', (string) $wali->fresh()?->password))->toBeFalse();
});

it('menunggu sampai lama respons yang sama untuk email terdaftar dan tidak terdaftar', function (string $url, array $isi) {
    Notification::fake();
    $kepsek = buatKepalaSekolah();

    foreach ([$kepsek->email, 'tidak.ada@gmail.com'] as $email) {
        $this->postJson($url, ['email' => $email, ...$isi]);
    }

    Sleep::assertSlept(fn (CarbonInterval $lama): bool => $lama->totalMilliseconds > 500, 2);
})->with([
    'minta tautan' => ['/api/v1/auth/forgot-password', []],
    'gunakan tautan' => ['/api/v1/auth/reset-password', ['token' => 'token-karangan', 'password' => 'passwordBaru2026', 'password_confirmation' => 'passwordBaru2026']],
]);

it('mengirim paling banyak 3 tautan reset per jam tanpa mengubah responsnya', function () {
    Notification::fake();
    $kepsek = buatKepalaSekolah();

    foreach (range(1, 5) as $ke) {
        $this->travel(61)->seconds();
        $this->withServerVariables(['REMOTE_ADDR' => "203.0.113.{$ke}"])
            ->postJson('/api/v1/auth/forgot-password', ['email' => $kepsek->email])
            ->assertOk()
            ->assertJsonPath('message', PESAN_TAUTAN_TERKIRIM);
    }

    Notification::assertSentToTimes($kepsek, ResetPasswordNotification::class, 3);
});

it('membatasi permintaan reset password 5 kali per menit per IP', function () {
    foreach (range(1, 5) as $_) {
        $this->postJson('/api/v1/auth/forgot-password', ['email' => 'tidak.ada@gmail.com'])->assertOk();
    }

    $this->postJson('/api/v1/auth/forgot-password', ['email' => 'tidak.ada@gmail.com'])->assertTooManyRequests();
});
