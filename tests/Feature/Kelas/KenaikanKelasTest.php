<?php

use App\Enums\Hubungan;
use App\Enums\StatusKelasMurid;
use App\Enums\StatusMurid;
use App\Models\JenisTagihan;
use App\Models\KegiatanKelas;
use App\Models\Kelas;
use App\Models\KelasMurid;
use App\Models\Murid;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Models\WaliMurid;
use Illuminate\Support\Carbon;

/**
 * Tahun ajaran aktif 2026/2027: Aisyah dan Bima di TK A1, Citra di TK B1.
 * Tahun ajaran tujuan 2027/2028: TK B1 baru (kapasitas 2) dan TK A1 baru.
 */
beforeEach(function () {
    $this->kepsek = buatKepalaSekolah();
    $this->aktif = TahunAjaran::factory()->aktif()->create(['nama' => '2026/2027', 'tanggal_selesai' => '2027-06-25']);
    $this->tujuan = TahunAjaran::factory()->create(['nama' => '2027/2028']);

    $this->a1 = Kelas::factory()->for($this->aktif)->create(['nama' => 'TK A1', 'tingkat' => 'A']);
    $this->b1 = Kelas::factory()->for($this->aktif)->create(['nama' => 'TK B1', 'tingkat' => 'B']);
    $this->b1Baru = Kelas::factory()->for($this->tujuan)->create(['nama' => 'TK B1', 'tingkat' => 'B', 'kapasitas' => 2]);
    $this->a1Baru = Kelas::factory()->for($this->tujuan)->create(['nama' => 'TK A1', 'tingkat' => 'A']);

    $this->aisyah = Murid::factory()->create();
    $this->bima = Murid::factory()->create();
    $this->citra = Murid::factory()->create();
    $this->a1->murid()->attach([$this->aisyah->id, $this->bima->id]);
    $this->b1->murid()->attach($this->citra);
});

function statusPenempatan(Kelas $kelas, Murid $murid): ?StatusKelasMurid
{
    return KelasMurid::query()->where('kelas_id', $kelas->id)->where('murid_id', $murid->id)->first()?->status;
}

it('menaikkan, meninggalkan, dan meluluskan murid dalam satu permintaan', function () {
    $this->actingAs($this->kepsek)->postJson('/api/v1/kelas/kenaikan', [
        'tahun_ajaran_tujuan_id' => $this->tujuan->id,
        'penempatan' => [
            ['murid_id' => $this->aisyah->id, 'kelas_tujuan_id' => $this->b1Baru->id, 'status' => 'naik'],
            ['murid_id' => $this->bima->id, 'kelas_tujuan_id' => $this->a1Baru->id, 'status' => 'tinggal'],
            ['murid_id' => $this->citra->id, 'kelas_tujuan_id' => null, 'status' => 'lulus'],
        ],
    ])
        ->assertOk()
        ->assertJsonPath('data', ['naik' => 1, 'tinggal' => 1, 'lulus' => 1])
        ->assertJsonPath('message', 'Kenaikan kelas ke 2027/2028 tersimpan: 1 naik, 1 tinggal kelas, 1 lulus.');

    expect(statusPenempatan($this->a1, $this->aisyah))->toBe(StatusKelasMurid::Naik)
        ->and(statusPenempatan($this->b1Baru, $this->aisyah))->toBe(StatusKelasMurid::Aktif)
        ->and(statusPenempatan($this->a1, $this->bima))->toBe(StatusKelasMurid::Tinggal)
        ->and(statusPenempatan($this->a1Baru, $this->bima))->toBe(StatusKelasMurid::Aktif)
        ->and(statusPenempatan($this->b1, $this->citra))->toBe(StatusKelasMurid::Lulus)
        ->and($this->citra->fresh()?->status)->toBe(StatusMurid::Lulus)
        ->and($this->citra->fresh()?->tanggal_keluar?->toDateString())->toBe('2027-06-25')
        ->and($this->aisyah->fresh()?->status)->toBe(StatusMurid::Aktif);
});

it('membatalkan seluruh kenaikan kalau satu kelas tujuan melebihi kapasitas', function () {
    $this->b1Baru->murid()->attach(Murid::factory()->create());

    $this->actingAs($this->kepsek)->postJson('/api/v1/kelas/kenaikan', [
        'tahun_ajaran_tujuan_id' => $this->tujuan->id,
        'penempatan' => [
            ['murid_id' => $this->aisyah->id, 'kelas_tujuan_id' => $this->b1Baru->id, 'status' => 'naik'],
            ['murid_id' => $this->bima->id, 'kelas_tujuan_id' => $this->b1Baru->id, 'status' => 'naik'],
            ['murid_id' => $this->citra->id, 'status' => 'lulus'],
        ],
    ])
        ->assertStatus(422)
        ->assertJsonPath('code', 'BUSINESS_RULE');

    expect(statusPenempatan($this->a1, $this->aisyah))->toBe(StatusKelasMurid::Aktif)
        ->and(statusPenempatan($this->b1, $this->citra))->toBe(StatusKelasMurid::Aktif)
        ->and($this->citra->fresh()?->status)->toBe(StatusMurid::Aktif);
});

it('menolak kenaikan yang melanggar aturan', function (Closure $permintaan) {
    $this->actingAs($this->kepsek)->postJson('/api/v1/kelas/kenaikan', $permintaan->call($this))
        ->assertStatus(422)
        ->assertJsonPath('code', 'BUSINESS_RULE');

    expect(KelasMurid::query()->where('status', '!=', StatusKelasMurid::Aktif)->count())->toBe(0);
})->with([
    'tahun ajaran tujuan sama dengan yang aktif' => [fn () => [
        'tahun_ajaran_tujuan_id' => $this->aktif->id,
        'penempatan' => [['murid_id' => $this->aisyah->id, 'kelas_tujuan_id' => $this->b1->id, 'status' => 'naik']],
    ]],
    'kelas tujuan bukan di tahun ajaran tujuan' => [fn () => [
        'tahun_ajaran_tujuan_id' => $this->tujuan->id,
        'penempatan' => [['murid_id' => $this->aisyah->id, 'kelas_tujuan_id' => $this->b1->id, 'status' => 'naik']],
    ]],
    'murid tanpa kelas di tahun ajaran aktif' => [fn () => [
        'tahun_ajaran_tujuan_id' => $this->tujuan->id,
        'penempatan' => [['murid_id' => Murid::factory()->create()->id, 'kelas_tujuan_id' => $this->b1Baru->id, 'status' => 'naik']],
    ]],
    'murid sudah memiliki kelas di tahun ajaran tujuan' => [function () {
        $this->a1Baru->murid()->attach($this->aisyah);

        return [
            'tahun_ajaran_tujuan_id' => $this->tujuan->id,
            'penempatan' => [['murid_id' => $this->aisyah->id, 'kelas_tujuan_id' => $this->b1Baru->id, 'status' => 'naik']],
        ];
    }],
]);

it('memvalidasi isian kenaikan kelas', function (array $penempatan, string $field) {
    $this->actingAs($this->kepsek)->postJson('/api/v1/kelas/kenaikan', [
        'tahun_ajaran_tujuan_id' => $this->tujuan->id,
        'penempatan' => [['murid_id' => $this->aisyah->id, ...$penempatan]],
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors([$field]);
})->with([
    'naik tanpa kelas tujuan' => [['status' => 'naik'], 'penempatan.0.kelas_tujuan_id'],
    'lulus dengan kelas tujuan' => [['status' => 'lulus', 'kelas_tujuan_id' => 1], 'penempatan.0.kelas_tujuan_id'],
    'status keluar tidak digunakan di kenaikan' => [['status' => 'keluar'], 'penempatan.0.status'],
]);

/**
 * Kenaikan diproses 20 Mei 2027, sebulan sebelum tahun ajaran selesai: Aisyah naik, Bima tinggal kelas.
 */
function prosesKenaikanMei(object $test): void
{
    Carbon::setTestNow('2027-05-20 09:00:00');
    $test->actingAs($test->kepsek)->postJson('/api/v1/kelas/kenaikan', [
        'tahun_ajaran_tujuan_id' => $test->tujuan->id,
        'penempatan' => [
            ['murid_id' => $test->aisyah->id, 'kelas_tujuan_id' => $test->b1Baru->id, 'status' => 'naik'],
            ['murid_id' => $test->bima->id, 'kelas_tujuan_id' => $test->a1Baru->id, 'status' => 'tinggal'],
        ],
    ])->assertOk();
}

it('tetap menagih, mengabsen, dan menghitung murid di kelas lama sampai tahun ajaran baru diaktifkan', function () {
    $this->aktif->update(['tanggal_mulai' => '2026-07-13']);
    $this->tujuan->update(['tanggal_mulai' => '2027-07-12', 'tanggal_selesai' => '2028-06-23']);
    $waliKelas = buatGuru();
    $this->a1->update(['wali_kelas_id' => $waliKelas->id]);
    $spp = JenisTagihan::factory()->for($this->aktif)->create(['nama' => 'SPP', 'tingkat' => null]);
    prosesKenaikanMei($this);

    Carbon::setTestNow('2027-06-01 08:00:00');
    $this->artisan('tagihan:generate')->assertSuccessful();
    expect(Tagihan::query()->where('jenis_tagihan_id', $spp->id)->pluck('murid_id')->all())->toEqualCanonicalizing([$this->aisyah->id, $this->bima->id, $this->citra->id]);

    $tagihan = Tagihan::query()->where('murid_id', $this->aisyah->id)->sole();
    $this->actingAs($waliKelas->user)->postJson("/api/v1/tagihan/{$tagihan->id}/pembayaran", ['jumlah' => 1000, 'tanggal_bayar' => '2027-06-01'])->assertCreated();
    $this->putJson("/api/v1/kelas/{$this->a1->id}/absensi-murid", ['tanggal' => '2027-06-01', 'absensi' => [
        ['murid_id' => $this->aisyah->id, 'status' => 'hadir'], ['murid_id' => $this->bima->id, 'status' => 'hadir'],
    ]])->assertOk();
    $this->getJson("/api/v1/kelas/{$this->a1->id}")->assertJsonPath('data.jumlah_murid', 2);

    $this->actingAs($this->kepsek)->postJson("/api/v1/tahun-ajaran/{$this->tujuan->id}/aktifkan")->assertOk();
    $this->getJson("/api/v1/kelas/{$this->a1->id}")->assertJsonPath('data.jumlah_murid', 0);
    $this->getJson("/api/v1/kelas/{$this->b1Baru->id}")->assertJsonPath('data.jumlah_murid', 1);
});

it('hanya meluluskan murid yang belum diproses naik kelas saat meluluskan satu kelas', function () {
    prosesKenaikanMei($this);
    $dimas = Murid::factory()->create();
    $this->a1->murid()->attach($dimas);

    $this->postJson('/api/v1/murid/status-massal', ['kelas_id' => $this->a1->id, 'status' => 'lulus', 'tanggal' => '2027-05-20', 'tahun_lulus' => 2027])
        ->assertOk()->assertJsonPath('data.diubah', 1);

    expect($this->aisyah->fresh()?->status)->toBe(StatusMurid::Aktif)->and($dimas->fresh()?->status)->toBe(StatusMurid::Lulus);
});

it('menutup kelas lama dan kelas tahun berikutnya untuk murid yang keluar setelah diproses naik kelas', function () {
    $ibu = WaliMurid::factory()->create();
    $this->aisyah->waliMurid()->attach($ibu, ['hubungan' => Hubungan::Ibu, 'is_kontak_utama' => true]);
    prosesKenaikanMei($this);
    $this->patchJson("/api/v1/murid/{$this->aisyah->id}/status", ['status' => 'keluar', 'tanggal' => '2027-05-20'])->assertOk();
    $kegiatan = KegiatanKelas::factory()->for($this->b1Baru)->create();

    $this->getJson("/api/v1/kelas/{$this->a1->id}")->assertJsonPath('data.jumlah_murid', 1);
    $this->actingAs($this->kepsek)->postJson("/api/v1/tahun-ajaran/{$this->tujuan->id}/aktifkan")->assertOk();
    $this->getJson("/api/v1/kelas/{$this->b1Baru->id}")->assertJsonPath('data.jumlah_murid', 0);
    $this->actingAs($ibu->user)->getJson("/api/v1/kegiatan/{$kegiatan->id}")->assertNotFound();
});
