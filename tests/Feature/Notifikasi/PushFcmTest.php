<?php

use App\Enums\StatusAbsensi;
use App\Enums\TargetPengumuman;
use App\Jobs\KirimNotifikasiPengumuman;
use App\Models\Absensi;
use App\Models\AksesAbsenSusulan;
use App\Models\Guru;
use App\Models\Murid;
use App\Models\Pengumuman;
use App\Models\Rapor;
use App\Models\User;
use App\Notifications\AbsensiDikoreksiNotification;
use App\Notifications\AbsensiSusulanDiberikanNotification;
use App\Notifications\AbsensiTercatatNotification;
use App\Notifications\AnakTertautNotification;
use App\Notifications\PengumumanBaruNotification;
use App\Notifications\RaporDiajukanNotification;
use App\Notifications\RaporRevisiNotification;
use App\Notifications\TagihanTertundaNotification;
use App\Services\PushFcmService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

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

function raporRania(): Rapor
{
    $murid = Murid::factory()->create(['nama_lengkap' => 'Rania Putri', 'nama_panggilan' => 'Rania']);

    return Rapor::factory()->for($murid)->create(['id' => 81])->load(['murid', 'kelas', 'tahunAjaran', 'pembuat.user']);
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

it('tanpa akun layanan Firebase notifikasi hanya masuk dashboard', function () {
    Http::preventStrayRequests();
    config(['services.fcm.kredensial' => null]);
    $guru = buatGuru()->user;

    foreach ([$this->wali, $guru] as $penerima) {
        masukDariHp($penerima, "hp-{$penerima->id}");
        $penerima->notify(new PengumumanBaruNotification($this->pengumuman));
    }

    Http::assertNothingSent();
    expect($guru->notifications()->count())->toBe(1)->and($this->wali->notifications()->count())->toBe(1);
});

it('push untuk guru dan Kepala Sekolah hanya memuat label jenis dan alamat halamannya', function (Closure $penerima, Closure $notifikasi, string $label, string $halaman) {
    palsukanFcm();
    $user = $penerima();
    masukDariHp($user, 'hp-staf');

    $user->notify($notifikasi($user));

    $push = pushTerkirim();
    expect($push)->toHaveCount(1)
        ->and($push[0]['notification'])->toBe(['title' => $label, 'body' => 'Buka aplikasi untuk melihat isinya.'])
        ->and($push[0]['data'])->toBe(['id' => $user->notifications()->value('id'), 'url' => $halaman])
        ->and(json_encode($push))->not->toContain('Rania')->not->toContain('demam')->not->toContain('Izin');
})->with([
    'pengumuman' => [fn () => buatGuru()->user, fn () => new PengumumanBaruNotification(Pengumuman::factory()->create(['id' => 71, 'judul' => 'Rania demam'])), 'Pengumuman baru', '/mudarris/pengumuman/71'],
    'absensi dikoreksi' => [
        fn () => buatGuru()->user,
        fn (User $guru) => new AbsensiDikoreksiNotification(
            Absensi::factory()->for($guru)->create(['tanggal' => '2026-11-30', 'status' => StatusAbsensi::Izin, 'catatan_koreksi' => 'Anaknya demam']), false, buatKepalaSekolah(),
        ),
        'Absensi dikoreksi', '/mudarris/absensi/riwayat?bulan=2026-11',
    ],
    'akses susulan' => [
        fn () => buatGuru()->user,
        fn (User $guru) => new AbsensiSusulanDiberikanNotification(AksesAbsenSusulan::factory()->for($guru)->create(['catatan' => 'Kemarin demam'])),
        'Akses absen susulan', '/mudarris/absensi',
    ],
    'rapor direvisi' => [
        fn () => buatGuru()->user,
        fn () => new RaporRevisiNotification(raporRania(), 'Tulis soal demam Rania'),
        'Rapor perlu revisi', '/mudarris/rapor/81',
    ],
    'wali tertaut' => [fn () => buatKepalaSekolah(), fn () => new AnakTertautNotification(5, 'Rania', 'Dewi', 'TA20260041', 'Ibu'), 'Wali murid tertaut', '/mudarris/murid/5'],
    'pendaftar PPDB' => [fn () => buatKepalaSekolah(), fn () => notifikasiPendaftarBaru(12, 'Rania'), 'Pendaftaran PPDB baru', '/mudarris/ppdb/12'],
    'tagihan belum dibuat' => [fn () => buatKepalaSekolah(), fn () => TagihanTertundaNotification::terlewat(now()), 'Tagihan belum dibuat', '/mudarris/tagihan'],
]);

it('tidak membunyikan HP untuk absen yang dikirim sendiri dan rapor yang diajukan satu per anak', function (Closure $notifikasi) {
    Http::preventStrayRequests();
    $user = buatKepalaSekolah();
    masukDariHp($user, 'hp-staf');

    $user->notify($notifikasi($user));

    Http::assertNothingSent();
    expect($user->notifications()->count())->toBe(1);
})->with([
    'absen sendiri' => [fn (User $user) => new AbsensiTercatatNotification(Absensi::factory()->for($user)->create())],
    'rapor diajukan' => [fn () => new RaporDiajukanNotification(raporRania())],
]);

it('push guru berhenti begitu keluar, tautan Google direset, atau akunnya dinonaktifkan', function (Closure $putuskan) {
    Http::preventStrayRequests();
    $guru = buatGuru();
    $guru->user->forceFill(['google_sub' => SUB_GOOGLE])->save();
    $token = masukDariHp($guru->user, 'hp-guru');

    $putuskan($this, $guru, $token);
    $guru->user->notify(new PengumumanBaruNotification($this->pengumuman));

    Http::assertNothingSent();
    expect($guru->user->tokens()->count())->toBe(0);
})->with([
    'keluar' => [fn (TestCase $test, Guru $guru, string $token) => $test->withToken($token)->postJson('/api/v1/auth/logout')->assertOk()],
    'tautan Google direset' => [fn (TestCase $test, Guru $guru) => $test->actingAs(buatKepalaSekolah())->postJson("/api/v1/guru/{$guru->id}/reset-google")->assertOk()],
    'dinonaktifkan' => [fn (TestCase $test, Guru $guru) => $test->actingAs(buatKepalaSekolah())->patchJson("/api/v1/guru/{$guru->id}/status", ['status' => 'nonaktif'])->assertOk()],
]);

it('mendaftarkan HP di login yang sedang dipakai dan melepasnya dari akun lain', function (string $url, Closure $pemilik) {
    $waliLain = User::factory()->waliMurid()->create();
    masukDariHp($waliLain, 'hp-bersama');
    $user = $pemilik();

    $this->withToken(masukDariHp($user, null))->putJson("/api/v1{$url}", ['fcm_token' => 'hp-bersama'])
        ->assertOk()
        ->assertJsonPath('data', null);

    expect($user->tokenPush()->pluck('fcm_token')->all())->toBe(['hp-bersama'])->and($waliLain->tokenPush()->count())->toBe(0);
})->with([
    'wali di aplikasi 1.0.2' => ['/wali/perangkat', fn () => User::factory()->waliMurid()->create()],
    'wali' => ['/perangkat', fn () => User::factory()->waliMurid()->create()],
    'guru' => ['/perangkat', fn () => buatGuru()->user],
    'Kepala Sekolah' => ['/perangkat', fn () => buatKepalaSekolah()],
]);

it('menolak pendaftaran HP dengan password awal, token FCM yang tidak wajar, atau tanpa login', function () {
    $this->putJson('/api/v1/perangkat', ['fcm_token' => 'hp'])->assertUnauthorized();

    $token = masukDariHp(buatGuru()->user, null);
    foreach ([null, '', 'ada spasi', str_repeat('a', 513), ['a']] as $salah) {
        $this->withToken($token)->putJson('/api/v1/perangkat', ['fcm_token' => $salah])->assertUnprocessable()->assertJsonValidationErrorFor('fcm_token');
    }

    $this->app['auth']->forgetGuards();
    $waliBaru = User::factory()->waliMurid()->create(['wajib_ganti_password' => true]);
    $this->withToken(masukDariHp($waliBaru, null))->putJson('/api/v1/perangkat', ['fcm_token' => 'hp'])
        ->assertForbidden()
        ->assertJsonPath('code', 'PASSWORD_WAJIB_DIGANTI');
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
