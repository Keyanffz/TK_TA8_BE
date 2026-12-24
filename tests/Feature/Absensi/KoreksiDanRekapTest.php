<?php

use App\Enums\StatusAbsensi;
use App\Enums\StatusAkun;
use App\Models\Absensi;
use App\Models\User;
use App\Services\RekapAbsensiService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Spatie\Activitylog\Models\Activity;

/**
 * Jumat, 2 Oktober 2026 pukul 10:00. Bu Nur: 1 Oktober hadir dengan foto dan sudah pulang, 2 Oktober
 * terlambat dan belum pulang, 30 September ditandai tidak hadir.
 */
beforeEach(function () {
    Carbon::setTestNow('2026-10-02 10:00:00');
    Storage::fake('local');
    Storage::disk('local')->put('absensi/nur.jpg', 'isi-foto');
    aturAbsensi(['tanggal_mulai' => '2026-09-01']);
    $this->kepsek = buatKepalaSekolah();
    $this->nur = buatGuru(atributGuru: ['jabatan' => 'Guru Kelas'])->user;
    $this->nur->update(['name' => 'Nur Aini, S.Pd.']);
    $this->dwi = buatGuru()->user;

    $this->masukKamis = Absensi::factory()->for($this->nur)->create(['tanggal' => '2026-10-01', 'waktu' => '2026-10-01 06:55:00', 'foto_path' => 'absensi/nur.jpg']);
    Absensi::factory()->for($this->nur)->pulang()->create(['tanggal' => '2026-10-01', 'waktu' => '2026-10-01 12:10:00']);
    Absensi::factory()->for($this->nur)->create(['tanggal' => '2026-10-02', 'waktu' => '2026-10-02 07:40:00', 'status' => StatusAbsensi::Terlambat]);
    $this->tidakHadir = Absensi::factory()->for($this->nur)->tidakHadir()->create(['tanggal' => '2026-09-30']);
});

it('melayani foto absensi untuk pemiliknya dan Kepala Sekolah', function (Closure $siapa) {
    $respons = $this->actingAs($siapa($this))->get("/api/v1/absensi/{$this->masukKamis->id}/foto")
        ->assertOk()
        ->assertHeader('Cache-Control', 'max-age=1800, private');

    expect($respons->streamedContent())->toBe('isi-foto');
})->with([
    'pemilik' => [fn ($test) => $test->nur],
    'Kepala Sekolah' => [fn ($test) => $test->kepsek],
]);

it('menolak guru lain membuka foto absensi dengan 404', function () {
    $this->actingAs($this->dwi)->getJson("/api/v1/absensi/{$this->masukKamis->id}/foto")
        ->assertNotFound()
        ->assertJsonPath('code', 'NOT_FOUND');
});

it('menolak wali murid dan pengunjung tanpa login membuka foto absensi', function () {
    $this->getJson("/api/v1/absensi/{$this->masukKamis->id}/foto")->assertUnauthorized();

    $this->actingAs(User::factory()->waliMurid()->create())->getJson("/api/v1/absensi/{$this->masukKamis->id}/foto")
        ->assertForbidden()
        ->assertJsonPath('code', 'FORBIDDEN');
});

it('membalas 404 untuk absensi tanpa foto', function () {
    $this->actingAs($this->kepsek)->getJson("/api/v1/absensi/{$this->tidakHadir->id}/foto")->assertNotFound();
});

it('tidak menyimpan foto absensi di disk publik', function () {
    Storage::fake('public');
    Carbon::setTestNow('2026-10-03 06:50:00');
    aturAbsensi(['lokasi' => ['latitude' => LATITUDE_SEKOLAH, 'longitude' => LONGITUDE_SEKOLAH]]);

    $this->actingAs($this->dwi)->post('/api/v1/absensi', isianAbsen())->assertCreated();

    expect(Storage::disk('public')->allFiles())->toBe([]);
});

it('mencatat koreksi status oleh Kepala Sekolah beserta catatan, pengoreksi, dan waktunya', function () {
    $this->actingAs($this->kepsek)->patchJson("/api/v1/absensi/{$this->tidakHadir->id}/koreksi", [
        'status' => 'hadir', 'catatan' => 'Mengikuti pelatihan di dinas, surat tugas ada.',
    ])
        ->assertOk()
        ->assertJsonPath('message', 'Status absensi dikoreksi menjadi Hadir.')
        ->assertJsonPath('data.status', 'hadir')
        ->assertJsonPath('data.catatan_koreksi', 'Mengikuti pelatihan di dinas, surat tugas ada.')
        ->assertJsonPath('data.dikoreksi_oleh', ['id' => $this->kepsek->id, 'nama' => $this->kepsek->name])
        ->assertJsonPath('data.dikoreksi_at', '2026-10-02T10:00:00+07:00');

    $tersimpan = $this->tidakHadir->fresh();
    $log = Activity::query()->where('log_name', 'absensi')->sole();
    expect($tersimpan?->status)->toBe(StatusAbsensi::Hadir)
        ->and($tersimpan?->dikoreksi_oleh)->toBe($this->kepsek->id)
        ->and($log->causer_id)->toBe($this->kepsek->id)
        ->and($log->event)->toBe('dikoreksi')
        ->and($log->properties->all())->toMatchArray(['user_id' => $this->nur->id, 'tanggal' => '2026-09-30', 'sebelum' => 'tidak_hadir', 'sesudah' => 'hadir']);
});

it('menolak koreksi oleh guru, termasuk untuk absensinya sendiri', function () {
    $this->actingAs($this->nur)->patchJson("/api/v1/absensi/{$this->tidakHadir->id}/koreksi", ['status' => 'hadir', 'catatan' => 'Saya hadir.'])
        ->assertForbidden()
        ->assertJsonPath('code', 'FORBIDDEN');

    expect($this->tidakHadir->fresh()?->status)->toBe(StatusAbsensi::TidakHadir)
        ->and(Activity::query()->where('log_name', 'absensi')->count())->toBe(0);
});

it('mewajibkan catatan dan status yang dikenal saat koreksi', function (array $isian, string $field) {
    $this->actingAs($this->kepsek)->patchJson("/api/v1/absensi/{$this->tidakHadir->id}/koreksi", $isian)
        ->assertStatus(422)
        ->assertJsonPath('code', 'VALIDATION_ERROR')
        ->assertJsonValidationErrors([$field]);

    expect($this->tidakHadir->fresh()?->status)->toBe(StatusAbsensi::TidakHadir);
})->with([
    'tanpa catatan' => [['status' => 'hadir'], 'catatan'],
    'catatan kosong' => [['status' => 'hadir', 'catatan' => '   '], 'catatan'],
    'status asing' => [['status' => 'cuti', 'catatan' => 'Cuti keluarga.'], 'status'],
]);

it('menolak koreksi absen pulang dan koreksi ke status yang sama', function () {
    $pulang = Absensi::query()->where('jenis', 'pulang')->sole();

    $this->actingAs($this->kepsek)->patchJson("/api/v1/absensi/{$pulang->id}/koreksi", ['status' => 'hadir', 'catatan' => 'Salah pilih.'])
        ->assertStatus(422)
        ->assertJsonPath('code', 'BUSINESS_RULE');
    $this->actingAs($this->kepsek)->patchJson("/api/v1/absensi/{$this->tidakHadir->id}/koreksi", ['status' => 'tidak_hadir', 'catatan' => 'Tetap.'])
        ->assertStatus(422)
        ->assertJsonPath('message', 'Status absensi ini sudah Tidak Hadir.');
});

it('mengizinkan absen pulang setelah status tidak hadir dikoreksi menjadi hadir', function () {
    aturAbsensi(['lokasi' => ['latitude' => LATITUDE_SEKOLAH, 'longitude' => LONGITUDE_SEKOLAH]]);
    $pagi = Absensi::factory()->for($this->dwi)->tidakHadir()->create(['tanggal' => '2026-10-02']);
    $this->actingAs($this->kepsek)->patchJson("/api/v1/absensi/{$pagi->id}/koreksi", ['status' => 'hadir', 'catatan' => 'Sinyal GPS hilang, hadir sejak pagi.'])->assertOk();
    Carbon::setTestNow('2026-10-02 12:00:00');

    $this->actingAs($this->dwi)->post('/api/v1/absensi', isianAbsen('pulang'))->assertCreated();
});

it('menampilkan riwayat pribadi guru per bulan, terbaru dulu', function () {
    Absensi::factory()->for($this->dwi)->create(['tanggal' => '2026-10-01']);

    $this->actingAs($this->nur)->getJson('/api/v1/absensi?bulan=2026-10')
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonPath('data.0.tanggal', '2026-10-02')
        ->assertJsonPath('data.0.status', 'terlambat')
        ->assertJsonPath('data.1.tanggal', '2026-10-01')
        ->assertJsonPath('data.1.jenis', 'masuk')
        ->assertJsonPath('data.1.ada_foto', true)
        ->assertJsonPath('data.2.jenis', 'pulang');

    $this->actingAs($this->nur)->getJson('/api/v1/absensi?bulan=2026-09')->assertJsonCount(1, 'data')->assertJsonPath('data.0.status', 'tidak_hadir');
    $this->actingAs($this->nur)->getJson('/api/v1/absensi')->assertJsonCount(3, 'data');
});

it('menolak guru membuka riwayat peserta lain, dan mengizinkan Kepala Sekolah', function () {
    $this->actingAs($this->dwi)->getJson("/api/v1/absensi?bulan=2026-10&user_id={$this->nur->id}")
        ->assertForbidden()
        ->assertJsonPath('code', 'FORBIDDEN');

    $this->actingAs($this->kepsek)->getJson("/api/v1/absensi?bulan=2026-10&user_id={$this->nur->id}")
        ->assertOk()
        ->assertJsonCount(3, 'data');
    $this->actingAs($this->kepsek)->getJson('/api/v1/absensi?bulan=2026-10')->assertOk()->assertJsonCount(0, 'data');
});

it('merekap absensi per bulan per peserta', function () {
    $nonaktif = buatGuru(StatusAkun::Nonaktif)->user;

    $rekap = collect($this->actingAs($this->kepsek)->getJson('/api/v1/absensi/rekap?bulan=2026-10')->assertOk()->json('data'))->keyBy('user.id');

    expect($rekap)->toHaveCount(3)
        ->and($rekap[$this->nur->id])->toBe([
            'user' => ['id' => $this->nur->id, 'nama' => 'Nur Aini, S.Pd.', 'jabatan' => 'Guru Kelas'],
            'hadir' => 1, 'terlambat' => 1, 'izin' => 0, 'sakit' => 0, 'tidak_hadir' => 0, 'tidak_absen_pulang' => 0,
        ])
        ->and($rekap[$this->dwi->id])->toMatchArray(['hadir' => 0, 'terlambat' => 0, 'tidak_hadir' => 0, 'tidak_absen_pulang' => 0])
        ->and($rekap[$this->kepsek->id]['user']['jabatan'])->toBe('Kepala Sekolah')
        ->and($rekap->has($nonaktif->id))->toBeFalse();

    $september = collect($this->actingAs($this->kepsek)->getJson('/api/v1/absensi/rekap?bulan=2026-09')->json('data'))->keyBy('user.id');
    expect($september[$this->nur->id])->toMatchArray(['hadir' => 0, 'tidak_hadir' => 1]);
});

it('menghitung tidak absen pulang setelah jam pulang tutup', function () {
    Carbon::setTestNow('2026-10-02 15:01:00');
    $rekap = collect($this->actingAs($this->kepsek)->getJson('/api/v1/absensi/rekap?bulan=2026-10')->json('data'))->keyBy('user.id');
    expect($rekap[$this->nur->id]['tidak_absen_pulang'])->toBe(1);

    Carbon::setTestNow('2026-10-03 06:00:00');
    $rekap = collect($this->actingAs($this->kepsek)->getJson('/api/v1/absensi/rekap?bulan=2026-10')->json('data'))->keyBy('user.id');
    expect($rekap[$this->nur->id]['tidak_absen_pulang'])->toBe(1);
});

it('tetap merekap guru nonaktif yang punya absensi di bulan itu', function () {
    $this->nur->update(['status' => StatusAkun::Nonaktif]);

    $rekap = collect($this->actingAs($this->kepsek)->getJson('/api/v1/absensi/rekap?bulan=2026-10')->json('data'))->keyBy('user.id');

    expect($rekap[$this->nur->id]['hadir'])->toBe(1);
});

it('mengekspor rekap sebagai file Excel dengan satu sel per kolom', function () {
    $respons = $this->actingAs($this->kepsek)->get('/api/v1/absensi/rekap/export?bulan=2026-10')
        ->assertOk()
        ->assertDownload('rekap-absensi-2026-10.xlsx');

    $baris = IOFactory::load($respons->baseResponse->getFile()->getPathname())->getActiveSheet()->toArray(formatData: false);
    expect($baris[0])->toBe(['Nama', 'Jabatan', 'Hadir', 'Terlambat', 'Izin', 'Sakit', 'Tidak Hadir', 'Tidak Absen Pulang'])
        ->and($baris)->toHaveCount(4)
        ->and($baris)->toContain(['Nur Aini, S.Pd.', 'Guru Kelas', 1, 1, 0, 0, 0, 0]);
});

it('mengekspor rekap sebagai PDF berkop sekolah dengan nama panjang dan bergelar', function () {
    $this->nur->update(['name' => 'Dra. Hj. Siti Nurhasanah Kusumawardhani Prameswari, S.Pd., M.Pd.']);

    $respons = $this->actingAs($this->kepsek)->get('/api/v1/absensi/rekap/export?bulan=2026-10&format=pdf')
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
    expect($respons->headers->get('content-disposition'))->toContain('rekap-absensi-2026-10.pdf')
        ->and(substr((string) $respons->getContent(), 0, 4))->toBe('%PDF');

    $this->view('pdf.rekap-absensi', app(RekapAbsensiService::class)->isiPdf(Carbon::parse('2026-08-01'), Carbon::parse('2026-10-31')))
        ->assertSee('REKAP ABSENSI GURU DAN KEPALA SEKOLAH')
        ->assertSee('Agustus – Oktober 2026')
        ->assertSee('Dra. Hj. Siti Nurhasanah Kusumawardhani Prameswari, S.Pd., M.Pd.');
});

it('menolak format ekspor selain xlsx dan pdf', function () {
    $this->actingAs($this->kepsek)->getJson('/api/v1/absensi/rekap/export?format=csv')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['format']);
});

it('menolak guru membuka rekap dan ekspornya', function () {
    $this->actingAs($this->nur)->getJson('/api/v1/absensi/rekap')->assertForbidden();
    $this->actingAs($this->nur)->getJson('/api/v1/absensi/rekap/export')->assertForbidden();
});

it('menolak bulan yang formatnya salah', function () {
    $this->actingAs($this->kepsek)->getJson('/api/v1/absensi/rekap?bulan=10-2026')
        ->assertStatus(422)
        ->assertJsonValidationErrors(['bulan']);
});

it('merekap 1 sampai 3 bulan yang berakhir di bulan yang dipilih', function (int $jumlahBulan, array $nur) {
    Absensi::factory()->for($this->nur)->create(['tanggal' => '2026-08-03']);
    Absensi::factory()->for($this->nur)->pulang()->create(['tanggal' => '2026-08-03']);
    Absensi::factory()->for($this->nur)->create(['tanggal' => '2026-07-31']);
    Absensi::factory()->for($this->nur)->create(['tanggal' => '2026-11-02']);

    $rekap = collect($this->actingAs($this->kepsek)->getJson("/api/v1/absensi/rekap?bulan=2026-10&jumlah_bulan={$jumlahBulan}")->assertOk()->json('data'))->keyBy('user.id');

    expect($rekap[$this->nur->id])->toMatchArray($nur);
})->with([
    'satu bulan' => [1, ['hadir' => 1, 'terlambat' => 1, 'tidak_hadir' => 0]],
    'dua bulan' => [2, ['hadir' => 1, 'terlambat' => 1, 'tidak_hadir' => 1]],
    'tiga bulan' => [3, ['hadir' => 2, 'terlambat' => 1, 'tidak_hadir' => 1, 'tidak_absen_pulang' => 0]],
]);

it('ikut merekap akun nonaktif yang punya absensi di salah satu bulan rentang', function () {
    $fitri = buatGuru(StatusAkun::Nonaktif)->user;
    Absensi::factory()->for($fitri)->create(['tanggal' => '2026-08-20']);

    $peserta = fn (int $jumlah) => collect($this->actingAs($this->kepsek)->getJson("/api/v1/absensi/rekap?bulan=2026-10&jumlah_bulan={$jumlah}")->json('data'))->pluck('user.id');

    expect($peserta(3))->toContain($fitri->id)
        ->and($peserta(2))->not->toContain($fitri->id);
});

it('menamai file ekspor menurut rentang bulannya', function (string $query, string $nama) {
    $this->actingAs($this->kepsek)->get("/api/v1/absensi/rekap/export?{$query}")
        ->assertOk()
        ->assertDownload($nama);
})->with([
    'tiga bulan' => ['bulan=2026-10&jumlah_bulan=3', 'rekap-absensi-2026-08-sampai-2026-10.xlsx'],
    'melewati tahun, PDF' => ['bulan=2026-01&jumlah_bulan=2&format=pdf', 'rekap-absensi-2025-12-sampai-2026-01.pdf'],
    'satu bulan' => ['bulan=2026-10&jumlah_bulan=1', 'rekap-absensi-2026-10.xlsx'],
]);

it('menampilkan riwayat satu peserta untuk beberapa bulan sekaligus', function () {
    Absensi::factory()->for($this->nur)->create(['tanggal' => '2026-08-03']);

    $this->actingAs($this->kepsek)->getJson("/api/v1/absensi?bulan=2026-10&jumlah_bulan=2&user_id={$this->nur->id}")
        ->assertOk()
        ->assertJsonCount(4, 'data')
        ->assertJsonPath('data.0.tanggal', '2026-10-02')
        ->assertJsonPath('data.3.tanggal', '2026-09-30');
    $this->actingAs($this->nur)->getJson('/api/v1/absensi?bulan=2026-10&jumlah_bulan=3')->assertJsonCount(5, 'data');
});

it('menolak jumlah bulan di luar 1 sampai 3', function (string $url, string $jumlah) {
    $this->actingAs($this->kepsek)->getJson("{$url}?bulan=2026-10&jumlah_bulan={$jumlah}")
        ->assertStatus(422)
        ->assertJsonPath('code', 'VALIDATION_ERROR')
        ->assertJsonValidationErrors(['jumlah_bulan']);
})->with([
    'rekap nol' => ['/api/v1/absensi/rekap', '0'],
    'rekap empat' => ['/api/v1/absensi/rekap', '4'],
    'ekspor empat' => ['/api/v1/absensi/rekap/export', '4'],
    'riwayat bukan angka' => ['/api/v1/absensi', 'dua'],
]);

it('menghapus absen pulang dan fotonya saat absen masuk dikoreksi menjadi tidak datang', function (string $status) {
    Storage::disk('local')->put('absensi/pulang.jpg', 'isi-foto');
    $pulang = Absensi::query()->where('user_id', $this->nur->id)->where('jenis', 'pulang')->sole();
    $pulang->update(['foto_path' => 'absensi/pulang.jpg']);

    $this->actingAs($this->kepsek)->patchJson("/api/v1/absensi/{$this->masukKamis->id}/koreksi", ['status' => $status, 'catatan' => 'Surat dokter.'])
        ->assertOk()
        ->assertJsonPath('message', fn (string $pesan): bool => str_ends_with($pesan, 'Absen pulang tanggal itu dihapus.'));

    expect($pulang->fresh())->toBeNull()
        ->and($this->masukKamis->fresh()?->status->value)->toBe($status)
        ->and(Storage::disk('local')->exists('absensi/pulang.jpg'))->toBeFalse()
        ->and(Storage::disk('local')->exists('absensi/nur.jpg'))->toBeTrue()
        ->and(Activity::query()->where('event', 'pulang_dihapus')->sole()->properties['waktu'])->toBe('12:10');
})->with(['izin', 'sakit', 'tidak_hadir']);

it('mempertahankan absen pulang saat absen masuk dikoreksi menjadi terlambat', function () {
    $this->actingAs($this->kepsek)->patchJson("/api/v1/absensi/{$this->masukKamis->id}/koreksi", ['status' => 'terlambat', 'catatan' => 'Datang 07:30.'])
        ->assertOk()
        ->assertJsonPath('message', fn (string $pesan): bool => ! str_contains($pesan, 'pulang'));

    expect(Absensi::query()->where('user_id', $this->nur->id)->where('jenis', 'pulang')->count())->toBe(1);
});
