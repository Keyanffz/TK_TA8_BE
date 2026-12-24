<?php

use App\Enums\StatusTagihan;
use App\Models\ElemenPenilaian;
use App\Models\Kelas;
use App\Models\Murid;
use App\Models\Rapor;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * PNG polos: kepala file menyebut dimensinya, isinya tidak perlu ada karena gambarnya tidak boleh sampai dibuka.
 */
function pngBerdimensi(int $lebar, int $tinggi): UploadedFile
{
    $potongan = fn (string $jenis, string $isi): string => pack('N', strlen($isi)).$jenis.$isi.pack('N', crc32($jenis.$isi));
    $path = (string) tempnam(sys_get_temp_dir(), 'png');
    file_put_contents($path, "\x89PNG\r\n\x1a\n".$potongan('IHDR', pack('NN', $lebar, $tinggi)."\x08\x02\x00\x00\x00").$potongan('IDAT', (string) gzcompress('')).$potongan('IEND', ''));

    return new UploadedFile($path, 'foto.png', 'image/png', null, true);
}

it('menolak daftar isian yang melebihi batas tanpa memeriksa isiannya satu per satu', function (string $metode, string $url, string $kunci, int $maksimal, Closure $isian, array $lain = []) {
    $kepsek = buatKepalaSekolah();
    $ta = TahunAjaran::factory()->aktif()->create();
    $kelas = Kelas::factory()->for($ta)->create();
    $rapor = Rapor::factory()->create(['kelas_id' => $kelas->id, 'tahun_ajaran_id' => $ta->id, 'dibuat_oleh' => $kepsek->guru->id]);
    $url = strtr($url, ['{kelas}' => (string) $kelas->id, '{rapor}' => (string) $rapor->id]);
    $this->actingAs($kepsek);
    $jumlahQuery = 0;
    DB::listen(function () use (&$jumlahQuery): void {
        $jumlahQuery++;
    });

    $galat = $this->json($metode, $url, [$kunci => array_map($isian, range(1, $maksimal + 1)), ...$lain])->assertStatus(422)->json('errors');

    expect($galat)->toHaveKey($kunci)
        ->and(array_filter(array_keys($galat), fn (string $field): bool => str_starts_with($field, "{$kunci}.")))->toBe([])
        ->and($jumlahQuery)->toBeLessThan(15);
})->with([
    'absensi murid' => ['PUT', '/api/v1/kelas/{kelas}/absensi-murid', 'absensi', 50, fn () => fn (int $id): array => ['murid_id' => $id, 'status' => 'hadir'], ['tanggal' => '2026-10-05']],
    'status massal' => ['POST', '/api/v1/murid/status-massal', 'murid_ids', 500, fn () => fn (int $id): int => $id],
    'tagihan sekali bayar' => ['POST', '/api/v1/tagihan', 'murid_ids', 500, fn () => fn (int $id): int => $id],
    'pengumuman per murid' => ['POST', '/api/v1/pengumuman', 'murid_ids', 500, fn () => fn (int $id): int => $id, ['target' => 'murid']],
    'pengumuman per kelas' => ['POST', '/api/v1/pengumuman', 'kelas_ids', 50, fn () => fn (int $id): int => $id, ['target' => 'kelas']],
    'penempatan kelas' => ['POST', '/api/v1/kelas/{kelas}/murid', 'murid_ids', 50, fn () => fn (int $id): int => $id],
    'kenaikan kelas' => ['POST', '/api/v1/kelas/kenaikan', 'penempatan', 500, fn () => fn (int $id): array => ['murid_id' => $id, 'status' => 'lulus']],
    'isi rapor' => ['PUT', '/api/v1/rapor/{rapor}', 'detail', 50, fn () => fn (int $id): array => ['elemen_penilaian_id' => $id]],
    'imunisasi' => ['POST', '/api/v1/murid', 'imunisasi', 5, fn () => fn (int $ke): string => "vaksin {$ke}"],
]);

it('tetap memeriksa isian satu per satu selama jumlahnya di dalam batas', function () {
    $murid = Murid::factory()->create();

    $this->actingAs(buatKepalaSekolah())->postJson('/api/v1/murid/status-massal', ['murid_ids' => [$murid->id, 999999, $murid->id], 'status' => 'pindah', 'tanggal' => '2026-10-01'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['murid_ids.1', 'murid_ids.2']);
});

it('menolak angka rapor di luar rentang sebelum memeriksa jumlah desimalnya', function () {
    $kepsek = buatKepalaSekolah();
    $rapor = Rapor::factory()->create(['dibuat_oleh' => $kepsek->guru->id]);
    ElemenPenilaian::factory()->create();

    $galat = $this->actingAs($kepsek)->putJson("/api/v1/rapor/{$rapor->id}", ['tinggi_badan' => str_repeat('1', 5000).'.123'])->assertStatus(422)->json('errors.tinggi_badan');
    expect($galat)->toHaveCount(1)->and($galat[0])->toContain('antara');
});

it('menolak gambar berdimensi raksasa tanpa membukanya', function (string $metode, string $url, string $field, array $isi) {
    Storage::fake('public');
    Storage::fake('local');

    $this->actingAs(buatKepalaSekolah())->call($metode, $url, $isi, [], [$field => pngBerdimensi(9000, 9000)], ['HTTP_ACCEPT' => 'application/json'])
        ->assertStatus(422)
        ->assertJsonPath("errors.{$field}.0", 'Dimensi gambar terlalu besar (9000 x 9000 piksel). Maksimal 24 megapiksel; perkecil gambarnya lalu unggah lagi.');
})->with([
    'gambar pengaturan' => ['POST', '/api/v1/pengaturan/upload', 'gambar', []],
    'lampiran pengumuman' => ['POST', '/api/v1/pengumuman', 'lampiran', ['judul' => 'Libur', 'isi' => 'Libur sekolah.', 'target' => 'semua', 'publish' => '0']],
    'foto absen' => ['POST', '/api/v1/absensi', 'foto', ['jenis' => 'masuk', 'latitude' => '-6.99', 'longitude' => '110.42', 'akurasi' => '10']],
]);

it('membalas 404 untuk id yang terlalu panjang', function (string $url) {
    $this->actingAs(buatKepalaSekolah())->getJson($url)->assertNotFound()->assertJsonPath('code', 'NOT_FOUND');
})->with(['/api/v1/murid/99999999999999999999', '/api/v1/kelas/99999999999999999999/hari-sekolah']);

it('mencatat penolakan aturan bisnis dan izin di log level info, bukan error', function () {
    $tagihan = Tagihan::factory()->create(['status' => StatusTagihan::Dibatalkan]);
    $tingkat = [];
    Log::listen(function ($pesan) use (&$tingkat): void {
        $tingkat[] = $pesan->level;
    });

    $this->actingAs(buatKepalaSekolah())->postJson("/api/v1/tagihan/{$tagihan->id}/pembayaran", ['jumlah' => 1, 'tanggal_bayar' => today()->toDateString()])
        ->assertStatus(422)->assertJsonPath('code', 'BUSINESS_RULE');
    $this->actingAs(buatGuru()->user)->getJson('/api/v1/keringanan')->assertForbidden();

    expect($tingkat)->toBe(['info', 'info']);
});

it('membersihkan kunci limiter yang kedaluwarsa setiap hari', function () {
    DB::table('cache')->insert([
        ['key' => 'lama', 'value' => 'i:1;', 'expiration' => now()->subMinute()->getTimestamp()],
        ['key' => 'berlaku', 'value' => 'i:1;', 'expiration' => now()->addMinute()->getTimestamp()],
    ]);

    collect(app(Schedule::class)->events())->first(fn ($jadwal) => $jadwal->description === 'cache:hapus-kedaluwarsa')->run(app());

    expect(DB::table('cache')->pluck('key')->all())->toBe(['berlaku']);
});
