<?php

use App\Enums\LevelIzin;
use App\Enums\ModulIzin;
use App\Enums\StatusMurid;
use App\Models\AbsensiMurid;
use App\Models\Kelas;
use App\Models\Murid;
use App\Models\Rapor;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\OrangTuaService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;

beforeEach(function () {
    $this->kepsek = buatKepalaSekolah();
});

function dataMurid(array $timpa = []): array
{
    return [
        'nama_lengkap' => 'Aisyah Putri Ramadhani',
        'nama_panggilan' => 'Aisyah',
        'jenis_kelamin' => 'P',
        'tempat_lahir' => 'Semarang',
        'tanggal_lahir' => '2022-03-14',
        'agama' => 'Islam',
        'alamat' => 'Jl. Kedungmundu Raya No. 21, Tembalang, Semarang',
        'anak_ke' => 2,
        'nik' => '3374015403220001',
        'catatan_khusus' => 'Alergi udang.',
        'tanggal_masuk' => '2026-07-13',
        ...$timpa,
    ];
}

it('menambah murid tanpa NIS dan tanpa akun wali sampai Kepala Sekolah mengisi NIS', function () {
    $this->actingAs($this->kepsek)->postJson('/api/v1/murid', dataMurid())
        ->assertCreated()
        ->assertJsonPath('data.nis', null)
        ->assertJsonPath('data.status', 'aktif')
        ->assertJsonPath('data.tanggal_lahir', '2022-03-14')
        ->assertJsonPath('data.kelas', null)
        ->assertJsonPath('data.wali', [])
        ->assertJsonPath('message', 'Aisyah Putri Ramadhani ditambahkan. Akun wali murid dibuat setelah Kepala Sekolah mengisi NIS.');

    expect(User::query()->where('role', 'wali_murid')->exists())->toBeFalse();
});

it('menyimpan foto murid di disk private dan mengembalikan signed URL', function () {
    Storage::fake('local');

    $response = $this->actingAs($this->kepsek)->post('/api/v1/murid', dataMurid([
        'foto' => UploadedFile::fake()->image('aisyah.png', 800, 1000),
    ]))->assertCreated();

    $murid = Murid::query()->findOrFail($response->json('data.id'));
    Storage::disk('local')->assertExists($murid->foto_path);
    expect($murid->foto_path)->toStartWith('murid/')
        ->and($response->json('data.foto_url'))->toContain('/api/v1/media/')->toContain('signature=');
});

it('memvalidasi isian murid', function (array $data, string $field) {
    Murid::factory()->create(['nisn' => '0221234567']);

    $this->actingAs($this->kepsek)->postJson('/api/v1/murid', dataMurid($data))
        ->assertStatus(422)
        ->assertJsonValidationErrors([$field]);
})->with([
    'nama lengkap kosong' => [['nama_lengkap' => ''], 'nama_lengkap'],
    'jenis kelamin asing' => [['jenis_kelamin' => 'X'], 'jenis_kelamin'],
    'tanggal lahir di masa depan' => [['tanggal_lahir' => '2099-01-01'], 'tanggal_lahir'],
    'NISN sudah digunakan' => [['nisn' => '0221234567'], 'nisn'],
    'NIK bukan 16 digit' => [['nik' => '3374'], 'nik'],
    'status diisi saat menambah' => [['status' => 'lulus'], 'status'],
    'foto bukan gambar' => [['foto' => 'bukan-file'], 'foto'],
]);

it('menolak status dan tanggal keluar saat menambah murid', function () {
    $this->actingAs($this->kepsek)->postJson('/api/v1/murid', dataMurid(['status' => 'lulus', 'tanggal_keluar' => '2027-06-25']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['status', 'tanggal_keluar']);
});

it('menolak status dan tanggal keluar saat memperbarui data murid karena status punya endpoint sendiri', function () {
    $murid = Murid::factory()->create();

    $this->actingAs($this->kepsek)->putJson("/api/v1/murid/{$murid->id}", dataMurid(['status' => 'keluar', 'tanggal_keluar' => '2026-09-15']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['status', 'tanggal_keluar']);

    expect($murid->fresh()?->status)->toBe(StatusMurid::Aktif);
});

it('mengganti foto murid dan menghapus foto lama', function () {
    Storage::fake('local');
    Storage::disk('local')->put('murid/lama.jpg', 'foto lama');
    $murid = Murid::factory()->create(['foto_path' => 'murid/lama.jpg']);

    $this->actingAs($this->kepsek)->put("/api/v1/murid/{$murid->id}", dataMurid([
        'foto' => UploadedFile::fake()->image('baru.jpg'),
    ]))->assertOk();

    Storage::disk('local')->assertMissing('murid/lama.jpg');
    Storage::disk('local')->assertExists((string) $murid->fresh()?->foto_path);
});

it('menghapus murid yang salah input beserta penempatannya', function () {
    $kelas = Kelas::factory()->for(TahunAjaran::factory()->aktif())->create();
    $murid = Murid::factory()->create();
    $kelas->murid()->attach($murid);

    $this->actingAs($this->kepsek)->deleteJson("/api/v1/murid/{$murid->id}")->assertOk();

    expect(Murid::query()->find($murid->id))->toBeNull()
        ->and($kelas->kelasMurid()->count())->toBe(0);
});

it('membebaskan NISN murid yang dihapus supaya bisa dipakai saat murid itu dimasukkan ulang', function () {
    $salahInput = Murid::factory()->create(['nisn' => '0221234567']);

    $this->actingAs($this->kepsek)->deleteJson("/api/v1/murid/{$salahInput->id}")->assertOk();

    $this->postJson('/api/v1/murid', dataMurid(['nisn' => '0221234567']))
        ->assertCreated()
        ->assertJsonPath('data.nisn', '0221234567');
});

it('menolak menghapus murid yang sudah punya tagihan, rapor, atau absensi', function (Closure $riwayat) {
    $murid = Murid::factory()->create();
    $riwayat($murid);

    $this->actingAs($this->kepsek)->deleteJson("/api/v1/murid/{$murid->id}")
        ->assertStatus(422)
        ->assertJsonPath('code', 'BUSINESS_RULE');

    expect(Murid::query()->find($murid->id))->not->toBeNull();
})->with([
    'tagihan' => [fn (Murid $murid) => Tagihan::factory()->for($murid)->create()],
    'rapor' => [fn (Murid $murid) => Rapor::factory()->for($murid)->create()],
    'absensi' => [fn (Murid $murid) => AbsensiMurid::factory()->for($murid)->create()],
]);

it('hanya Kepala Sekolah yang bisa menambah, mengubah, dan menghapus murid', function (Closure $akun) {
    $murid = Murid::factory()->create();
    $user = $akun();

    $this->actingAs($user)->postJson('/api/v1/murid', dataMurid())->assertForbidden();
    $this->actingAs($user)->putJson("/api/v1/murid/{$murid->id}", dataMurid(['status' => 'aktif']))->assertForbidden();
    $this->actingAs($user)->deleteJson("/api/v1/murid/{$murid->id}")->assertForbidden();
})->with([
    'guru' => [fn () => buatGuru()->user],
    'wali murid' => [fn () => User::factory()->waliMurid()->create()],
]);

it('mencatat penambahan, perubahan, dan penghapusan murid tanpa menyalin isi datanya', function () {
    $guru = buatGuru();
    $guru->izin()->create(['modul' => ModulIzin::DataMurid, 'level' => LevelIzin::Kelola]);
    $id = $this->actingAs($guru->user)->postJson('/api/v1/murid', dataMurid())->assertCreated()->json('data.id');
    $ubah = dataMurid(['alamat' => 'Jl. Pahlawan No. 8, Semarang', 'nik' => '3374015403220009', 'ayah' => ['nama' => 'Yusuf Maulana']]);
    $this->putJson("/api/v1/murid/{$id}", $ubah)->assertOk();
    $this->putJson("/api/v1/murid/{$id}", $ubah)->assertOk();
    $this->deleteJson("/api/v1/murid/{$id}")->assertOk();

    $log = Activity::query()->where('log_name', 'murid')->where('subject_id', $id)->orderBy('id')->get();
    expect($log->pluck('event')->all())->toBe(['dibuat', 'diubah', 'dihapus'])
        ->and($log->pluck('causer_id')->unique()->all())->toBe([$guru->user_id])
        ->and($log[1]->properties['field'])->toEqualCanonicalizing(['alamat', 'nik', 'ayah'])
        ->and($log->toJson())->not->toContain('3374015403220009')->not->toContain('Pahlawan')->not->toContain('Yusuf');
});

it('tidak mencatat log dan tidak meninggalkan foto kalau penyimpanan murid gagal', function (string $metode, string $url) {
    Storage::fake('local');
    $lama = Murid::factory()->create(['foto_path' => 'murid/lama.jpg']);
    Storage::disk('local')->put('murid/lama.jpg', 'foto');
    $this->mock(OrangTuaService::class)->shouldReceive('simpan')->andThrow(new RuntimeException('Penyimpanan gagal.'));

    $this->actingAs($this->kepsek)->call($metode, str_replace('{id}', (string) $lama->id, $url), dataMurid(), [], ['foto' => UploadedFile::fake()->image('baru.jpg')], ['HTTP_ACCEPT' => 'application/json'])
        ->assertStatus(500);

    expect(Storage::disk('local')->allFiles())->toBe(['murid/lama.jpg'])
        ->and(Activity::query()->where('log_name', 'murid')->count())->toBe(0);
})->with(['tambah' => ['POST', '/api/v1/murid'], 'ubah' => ['PUT', '/api/v1/murid/{id}']]);

it('tidak menghapus tanggal keluar atau status lewat isian kosong di ubah data murid', function () {
    $murid = Murid::factory()->create(['status' => 'keluar', 'tanggal_keluar' => '2026-09-01']);
    $isi = $murid->only(['nama_lengkap', 'nama_panggilan', 'tempat_lahir', 'agama', 'alamat']);

    $this->actingAs(buatKepalaSekolah())->putJson("/api/v1/murid/{$murid->id}", [
        ...$isi, 'jenis_kelamin' => $murid->jenis_kelamin->value, 'tanggal_lahir' => $murid->tanggal_lahir->toDateString(),
        'tanggal_masuk' => $murid->tanggal_masuk->toDateString(), 'status' => '', 'tanggal_keluar' => '',
    ])->assertOk();

    expect($murid->fresh()?->tanggal_keluar?->toDateString())->toBe('2026-09-01')
        ->and($murid->fresh()?->status->value)->toBe('keluar');
});
