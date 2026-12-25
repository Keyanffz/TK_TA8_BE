<?php

use App\Enums\TargetPengumuman;
use App\Jobs\KirimNotifikasiPengumuman;
use App\Models\Murid;
use App\Models\Pengumuman;
use App\Models\User;
use App\Notifications\PengumumanBaruNotification;
use App\Services\PushFcmService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

const URL_KIRIM = 'https://fcm.googleapis.com/v1/projects/tk-uji/messages:send';

beforeEach(function () {
    openssl_pkey_export(kunciGooglePalsu()['privat'], $kunciPrivat);
    $this->kredensial = tempnam(sys_get_temp_dir(), 'fcm');
    file_put_contents($this->kredensial, json_encode([
        'project_id' => 'tk-uji', 'client_email' => 'push@tk-uji.iam.gserviceaccount.com', 'private_key' => $kunciPrivat,
    ]));
    config(['services.fcm.kredensial' => $this->kredensial]);

    $this->wali = User::factory()->waliMurid()->create();
    $this->pengumuman = Pengumuman::factory()->create([
        'judul' => 'Tunggakan SPP Rania', 'isi' => '<p>Mohon dilunasi.</p><ul><li>Juli</li><li>Agustus</li></ul>',
    ]);
});

afterEach(fn () => unlink($this->kredensial));

function palsukanFcm(array $balasanKirim = ['name' => 'projects/tk-uji/messages/1'], int $status = 200): void
{
    Http::preventStrayRequests();
    Http::fake([
        PushFcmService::URL_TOKEN => Http::response(['access_token' => 'token-akses-uji', 'expires_in' => 3600]),
        URL_KIRIM => Http::response($balasanKirim, $status),
    ]);
}

function masukDariHp(User $user, ?string $fcmToken): string
{
    $token = $user->createToken('mobile');
    $token->accessToken->forceFill(['fcm_token' => $fcmToken])->save();

    return $token->plainTextToken;
}

/** Bawaannya berhenti di 128 MB, dan proses test yang sudah menjalankan ratusan test bisa melewatinya. */
function kerjakanAntrean(): void
{
    Artisan::call('queue:work', ['--stop-when-empty' => true, '--memory' => 0]);
}

function pushTerkirim(): array
{
    return Http::recorded(fn (Request $permintaan) => $permintaan->url() === URL_KIRIM)->map(fn (array $catatan) => $catatan[0]['message'])->values()->all();
}

it('mengirim push tanpa nama anak dan isi pengumuman ke setiap HP tempat wali masuk', function () {
    palsukanFcm();
    masukDariHp($this->wali, 'hp-ayah');
    masukDariHp($this->wali, 'hp-ibu');
    masukDariHp($this->wali, null);
    $this->wali->createToken('web')->accessToken->forceFill(['fcm_token' => 'browser'])->save();

    $this->wali->notify(new PengumumanBaruNotification($this->pengumuman));

    $push = pushTerkirim();
    expect(array_column($push, 'token'))->toEqualCanonicalizing(['hp-ayah', 'hp-ibu'])
        ->and($push[0]['notification'])->toBe(['title' => 'Pengumuman baru', 'body' => 'Buka aplikasi untuk melihat isinya.'])
        ->and($push[0]['data'])->toBe(['id' => $this->wali->notifications()->value('id'), 'url' => "/dashboard/pengumuman/{$this->pengumuman->id}"])
        ->and(json_encode($push))->not->toContain('Rania')->not->toContain('dilunasi');
    Http::assertSent(fn (Request $permintaan) => $permintaan->url() !== URL_KIRIM || $permintaan->hasHeader('Authorization', 'Bearer token-akses-uji'));
});

it('meminta token akses Google sekali untuk beberapa push', function () {
    palsukanFcm();
    masukDariHp($this->wali, 'hp-ayah');

    $this->wali->notify(new PengumumanBaruNotification($this->pengumuman));
    $this->wali->notify(new PengumumanBaruNotification($this->pengumuman));

    expect(pushTerkirim())->toHaveCount(2);
    Http::assertSentCount(3);
});

it('tidak mengirim push ke login yang sudah keluar atau kedaluwarsa', function () {
    palsukanFcm();
    $token = masukDariHp($this->wali, 'hp-lama');
    $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();
    masukDariHp($this->wali, 'hp-ditinggal');

    $this->travel(31)->days();
    $this->wali->notify(new PengumumanBaruNotification($this->pengumuman));

    expect(pushTerkirim())->toBe([])->and($this->wali->notifications()->count())->toBe(1);
});

it('melupakan HP yang aplikasinya sudah dihapus atau memakai proyek Firebase lain', function (string $kode, int $status) {
    palsukanFcm(['error' => ['code' => $status, 'details' => [['@type' => 'lain'], ['errorCode' => $kode]]]], $status);
    masukDariHp($this->wali, 'hp-tanpa-aplikasi');

    $this->wali->notify(new PengumumanBaruNotification($this->pengumuman));

    expect($this->wali->tokenPush()->count())->toBe(0)->and($this->wali->tokens()->count())->toBe(1);
})->with([['UNREGISTERED', 404], ['SENDER_ID_MISMATCH', 403]]);

it('satu HP yang gagal tidak menghentikan pengumuman untuk wali lain', function () {
    config(['queue.default' => 'database']);
    Http::preventStrayRequests();
    Http::fake([
        PushFcmService::URL_TOKEN => Http::response(['access_token' => 'token-akses-uji']),
        URL_KIRIM => fn (Request $permintaan) => $permintaan['message']['token'] === 'token-ngawur'
            ? Http::response(['error' => ['code' => 400, 'details' => [['errorCode' => 'INVALID_ARGUMENT']]]], 400)
            : Http::response(['name' => 'ok']),
    ]);
    $murid = Murid::factory()->count(2)->create();
    $waliLain = User::factory()->waliMurid()->create();
    $murid[0]->waliMurid()->attach($this->wali->waliMurid()->firstOrCreate(), ['hubungan' => 'ayah', 'is_kontak_utama' => true]);
    $murid[1]->waliMurid()->attach($waliLain->waliMurid()->firstOrCreate(), ['hubungan' => 'ibu', 'is_kontak_utama' => true]);
    masukDariHp($this->wali, 'token-ngawur');
    masukDariHp($this->wali, 'hp-ayah');
    masukDariHp($waliLain, 'hp-ibu');
    $this->pengumuman->update(['target' => TargetPengumuman::WaliMurid, 'published_at' => now()]);

    KirimNotifikasiPengumuman::dispatch($this->pengumuman->id);
    kerjakanAntrean();

    expect(array_column(pushTerkirim(), 'token'))->toEqualCanonicalizing(['token-ngawur', 'hp-ayah', 'hp-ibu'])
        ->and($this->wali->notifications()->count())->toBe(1)
        ->and($waliLain->notifications()->count())->toBe(1)
        ->and(DB::table('jobs')->count())->toBe(1);
});

it('tidak mengirim push yang menunggu di antrean setelah wali keluar', function () {
    config(['queue.default' => 'database']);
    palsukanFcm();
    $token = masukDariHp($this->wali, 'hp-ayah');
    $this->wali->notifyNow(new PengumumanBaruNotification($this->pengumuman));
    $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();

    kerjakanAntrean();

    expect(pushTerkirim())->toBe([])->and(DB::table('jobs')->count())->toBe(0);
});

it('mengirim paling banyak ke sepuluh login terbaru', function () {
    palsukanFcm();
    foreach (range(1, 12) as $ke) {
        masukDariHp($this->wali, "hp-{$ke}");
    }

    $this->wali->notify(new PengumumanBaruNotification($this->pengumuman));

    expect(array_column(pushTerkirim(), 'token'))->toEqualCanonicalizing(array_map(fn (int $ke): string => "hp-{$ke}", range(3, 12)));
});

it('tanpa akun layanan Firebase, dan untuk guru, notifikasi hanya masuk dashboard', function () {
    Http::preventStrayRequests();
    masukDariHp($this->wali, 'hp-ayah');
    $guru = buatGuru()->user;
    masukDariHp($guru, 'hp-guru');

    $guru->notify(new PengumumanBaruNotification($this->pengumuman));
    config(['services.fcm.kredensial' => null]);
    $this->wali->notify(new PengumumanBaruNotification($this->pengumuman));

    Http::assertNothingSent();
    expect($guru->notifications()->count())->toBe(1)->and($this->wali->notifications()->count())->toBe(1);
});

it('mendaftarkan HP di login yang sedang dipakai dan melepasnya dari akun lain', function () {
    $waliLain = User::factory()->waliMurid()->create();
    masukDariHp($waliLain, 'hp-bersama');
    $token = masukDariHp($this->wali, null);

    $this->withToken($token)->putJson('/api/v1/wali/perangkat', ['fcm_token' => 'hp-bersama'])
        ->assertOk()
        ->assertJsonPath('data', null);

    expect($this->wali->tokenPush()->pluck('fcm_token')->all())->toBe(['hp-bersama'])->and($waliLain->tokenPush()->count())->toBe(0);
});

it('menolak token FCM yang tidak wajar dan akun selain wali murid', function () {
    $token = masukDariHp($this->wali, null);
    foreach ([null, '', 'ada spasi', str_repeat('a', 513), ['a']] as $salah) {
        $this->withToken($token)->putJson('/api/v1/wali/perangkat', ['fcm_token' => $salah])->assertUnprocessable()->assertJsonValidationErrorFor('fcm_token');
    }

    $this->app['auth']->forgetGuards();
    $this->withToken(masukDariHp(buatGuru()->user, null))->putJson('/api/v1/wali/perangkat', ['fcm_token' => 'hp'])->assertForbidden();
    $this->app['auth']->forgetGuards();
    $this->withoutToken()->putJson('/api/v1/wali/perangkat', ['fcm_token' => 'hp'])->assertUnauthorized();
});

it('cuplikan pengumuman memberi spasi antara butir daftar dan judul', function () {
    $this->pengumuman->update(['isi' => '<p>Isi <a href="https://a.test">formulir</a>.</p><h3>Yang dibawa</h3><ol><li>Baju putih</li><li>Bekal</li></ol><p>Terima kasih.</p>']);
    config(['services.fcm.kredensial' => null]);

    $this->wali->notify(new PengumumanBaruNotification($this->pengumuman));

    expect($this->wali->notifications()->first()->data['pesan'])->toBe('Isi formulir. Yang dibawa Baju putih Bekal Terima kasih.');
});
