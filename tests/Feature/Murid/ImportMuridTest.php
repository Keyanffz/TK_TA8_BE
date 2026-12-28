<?php

use App\Enums\StatusKelasMurid;
use App\Enums\StatusMurid;
use App\Exceptions\BusinessRuleException;
use App\Models\Kelas;
use App\Models\KelasMurid;
use App\Models\Murid;
use App\Models\OrangTua;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\KelasService;
use App\Support\KolomImportMurid;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as TanggalExcel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Spatie\Activitylog\Models\Activity;

/**
 * Tahun ajaran aktif 2026/2027 dengan kelas TK A1 (kapasitas 20). Tahun ajaran 2018/2019 tercatat (selesai 22 Juni
 * 2019) untuk tanggal lulus bawaan alumni lama.
 */
beforeEach(function () {
    Carbon::setTestNow('2026-10-05 09:00:00');

    $this->kepsek = buatKepalaSekolah();
    $tahunAjaran = TahunAjaran::factory()->aktif()->create(['nama' => '2026/2027', 'tanggal_mulai' => '2026-07-13', 'tanggal_selesai' => '2027-06-25']);
    TahunAjaran::factory()->create(['nama' => '2018/2019', 'tanggal_mulai' => '2018-07-16', 'tanggal_selesai' => '2019-06-22']);
    $this->kelasA1 = Kelas::factory()->for($tahunAjaran)->create(['nama' => 'TK A1', 'kapasitas' => 20]);
});

/**
 * @param  array<string, string|int|float|null>  $timpa
 * @return array<string, string|int|float|null>
 */
function barisMurid(array $timpa = []): array
{
    return [
        'nama_lengkap' => 'Raka Aditya Pratama',
        'nama_panggilan' => 'Raka',
        'nisn' => '0211234501',
        'jenis_kelamin' => 'L',
        'tempat_lahir' => 'Semarang',
        'tanggal_lahir' => '2021-05-14',
        'agama' => 'Islam',
        'alamat' => 'Jl. Pandanaran No. 5, Semarang',
        'tanggal_masuk' => '2026-07-13',
        ...$timpa,
    ];
}

/**
 * @param  list<array<string, string|int|float|null>>  $baris
 * @param  list<string>|null  $judul
 */
function fileXlsx(array $baris, ?array $judul = null): UploadedFile
{
    $judul ??= array_keys(KolomImportMurid::petunjuk());
    $spreadsheet = new Spreadsheet;
    $spreadsheet->getActiveSheet()->fromArray([
        $judul,
        ...array_map(fn (array $isi): array => array_map(fn (string $kolom) => $isi[$kolom] ?? null, $judul), $baris),
    ]);
    $path = tempnam(sys_get_temp_dir(), 'import-murid');
    (new Xlsx($spreadsheet))->save($path);

    return new UploadedFile($path, 'data-murid.xlsx', null, null, true);
}

it('menyediakan template Excel dengan sheet Murid dan Petunjuk', function () {
    $respons = $this->actingAs($this->kepsek)->get('/api/v1/murid/import/template')->assertOk();
    $spreadsheet = IOFactory::load($respons->getFile()->getPathname());

    expect($respons->headers->get('content-disposition'))->toContain('template-import-murid.xlsx')
        ->and($spreadsheet->getSheetNames())->toBe(['Murid', 'Petunjuk'])
        ->and($spreadsheet->getSheet(0)->toArray()[0])->toBe(array_map(KolomImportMurid::judul(...), array_keys(KolomImportMurid::petunjuk())))
        ->and($spreadsheet->getSheet(0)->toArray()[0][0])->toBe('nama_lengkap*')
        ->and($spreadsheet->getSheet(0)->getStyle('C2')->getNumberFormat()->getFormatCode())->toBe('@')
        ->and($spreadsheet->getSheet(1)->getHighestRow())->toBe(count(KolomImportMurid::petunjuk()) + 1);
});

it('memeriksa setiap baris di pratinjau tanpa menyimpan apa pun', function () {
    Murid::factory()->create(['nama_lengkap' => 'Nadia Salsabila', 'nisn' => '0211234599']);

    $respons = $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => fileXlsx([
        barisMurid(['kelas' => 'tk a1']),
        barisMurid(['nisn' => '0211234502', 'nama_lengkap' => null]),
        barisMurid(['nisn' => '0211234503', 'tanggal_lahir' => 'Mei 2021']),
        barisMurid(['nisn' => '0211234599']),
        barisMurid(['nama_lengkap' => 'Raka Kembar']),
        barisMurid(['nisn' => null, 'status' => 'lulus', 'tahun_lulus' => 2019, 'tanggal_masuk' => '2017-07-17']),
        barisMurid(['nisn' => '0211234504', 'status' => 'lulus']),
        barisMurid(['nisn' => '0211234505', 'kelas' => 'TK Z9']),
        barisMurid(['nisn' => '0211234506', 'keterangan' => 'Murid baru']),
    ])])->assertOk();

    expect($respons->json('data.ringkasan'))->toBe(['total' => 9, 'valid' => 2, 'invalid' => 7])
        ->and($respons->json('data.baris.*.nomor'))->toBe([2, 3, 4, 5, 6, 7, 8, 9, 10])
        ->and($respons->json('data.baris.*.valid'))->toBe([true, false, false, false, false, true, false, false, false])
        ->and($respons->json('data.baris.0.data.status'))->toBe('aktif')
        ->and($respons->json('data.baris.1.alasan'))->toBe(['Nama lengkap wajib diisi.'])
        ->and($respons->json('data.baris.2.alasan'))->toBe(['Tanggal lahir harus berformat YYYY-MM-DD, misalnya 2021-05-14.'])
        ->and($respons->json('data.baris.3.alasan'))->toBe(['NISN 0211234599 sudah digunakan Nadia Salsabila.'])
        ->and($respons->json('data.baris.4.alasan'))->toBe(['NISN 0211234501 sama dengan baris 2.'])
        ->and($respons->json('data.baris.6.alasan'))->toBe(['Tahun lulus wajib diisi untuk murid yang lulus.'])
        ->and($respons->json('data.baris.7.alasan'))->toBe(['Kelas TK Z9 tidak ada di tahun ajaran aktif.'])
        ->and($respons->json('data.baris.8.alasan'))->toBe(['Keterangan hanya diisi untuk murid lulus, pindah, atau keluar.'])
        ->and(Murid::query()->count())->toBe(1);
});

it('menyimpan baris valid tanpa NIS dan akun wali, lalu mengembalikan baris gagal', function () {
    $respons = $this->actingAs($this->kepsek)->post('/api/v1/murid/import', ['file' => fileXlsx([
        barisMurid(['kelas' => 'TK A1']),
        barisMurid(['nisn' => null, 'nama_lengkap' => 'Bagas Wicaksono', 'status' => 'lulus', 'tahun_lulus' => 2019, 'tanggal_masuk' => '2017-07-17']),
        barisMurid(['nisn' => null, 'nama_lengkap' => 'Citra Maharani', 'status' => 'lulus', 'tahun_lulus' => 2015, 'tanggal_masuk' => '2013-07-15']),
        barisMurid(['nisn' => null, 'nama_lengkap' => 'Dafa Ramadhan', 'status' => 'pindah', 'sekolah_tujuan' => 'TK Pertiwi', 'tanggal_masuk' => '2020-07-13']),
        barisMurid(['nisn' => '0211234509', 'jenis_kelamin' => 'X']),
    ])])
        ->assertOk()
        ->assertJsonPath('message', '4 murid diimpor, 1 baris gagal.')
        ->assertJsonPath('data.dibuat', 4)
        ->assertJsonMissingPath('data.akun_wali_dibuat')
        ->assertJsonPath('data.gagal.0.nomor', 6)
        ->assertJsonPath('data.gagal.0.alasan', ['Jenis kelamin diisi L atau P.']);

    $raka = Murid::query()->where('nisn', '0211234501')->sole();
    $bagas = Murid::query()->where('nama_lengkap', 'Bagas Wicaksono')->sole();

    expect($raka->nis)->toBeNull()
        ->and(KelasMurid::query()->where('murid_id', $raka->id)->sole()->status)->toBe(StatusKelasMurid::Aktif)
        ->and($bagas->nis)->toBeNull()
        ->and($bagas->status)->toBe(StatusMurid::Lulus)
        ->and($bagas->tanggal_keluar?->toDateString())->toBe('2019-06-22')
        ->and(Murid::query()->where('nama_lengkap', 'Citra Maharani')->sole()->tanggal_keluar?->toDateString())->toBe('2015-06-30')
        ->and(Murid::query()->where('nama_lengkap', 'Dafa Ramadhan')->sole()->tanggal_keluar)->toBeNull()
        ->and(User::query()->where('role', 'wali_murid')->count())->toBe(0)
        ->and(Activity::query()->where('log_name', 'murid')->where('event', 'diimpor')->sole()->properties->all())
        ->toBe(['nama_file' => 'data-murid.xlsx', 'dibuat' => 4, 'gagal' => 1]);
});

it('mengirim laporan baris gagal sebagai Excel berkolom teks yang bisa diperbaiki lalu diimpor ulang', function () {
    $gagal = barisMurid(['nisn' => '0211234509', 'nik' => '3374051405210009', 'jenis_kelamin' => 'X', 'kontak_utama' => 'Ayah', 'ayah_nama' => '=1+1', 'ayah_no_hp' => '081234567890']);
    $respons = $this->actingAs($this->kepsek)->post('/api/v1/murid/import', ['file' => fileXlsx([$gagal])])->assertOk();

    $path = tempnam(sys_get_temp_dir(), 'laporan-gagal');
    file_put_contents($path, base64_decode((string) $respons->json('data.laporan_gagal'), true));
    $spreadsheet = IOFactory::load($path);
    $sheet = $spreadsheet->getSheetByName('Murid');
    $kolom = array_flip(array_map(fn (mixed $judul): string => rtrim((string) $judul, '*'), $sheet->toArray()[0]));
    $sel = fn (string $nama) => $sheet->getCell([$kolom[$nama] + 1, 2]);

    expect($kolom['alasan'])->toBe(0)
        ->and($sel('alasan')->getValue())->toBe('Jenis kelamin diisi L atau P.')
        ->and($spreadsheet->getSheetNames())->toBe(['Murid', 'Petunjuk']);
    foreach (['nisn' => '0211234509', 'nik' => '3374051405210009', 'ayah_no_hp' => '081234567890', 'ayah_nama' => '=1+1', 'tanggal_lahir' => '2021-05-14'] as $nama => $isi) {
        expect($sel($nama)->getValue())->toBe($isi)->and($sel($nama)->getDataType())->toBe(DataType::TYPE_STRING);
    }
    foreach (['nisn', 'nik', 'ayah_no_hp', 'tanggal_lahir'] as $nama) {
        expect($sel($nama)->getStyle()->getNumberFormat()->getFormatCode())->toBe('@');
    }
    expect($sel('jenis_kelamin')->getDataValidation()->getType())->toBe(DataValidation::TYPE_LIST);

    $sel('jenis_kelamin')->setValue('L');
    (new Xlsx($spreadsheet))->save($path);
    $this->post('/api/v1/murid/import', ['file' => new UploadedFile($path, 'gagal.xlsx', null, null, true)])
        ->assertOk()->assertJsonPath('data.dibuat', 1)->assertJsonPath('data.laporan_gagal', null);
    expect(Murid::query()->sole()->nik)->toBe('3374051405210009')
        ->and(OrangTua::query()->where('peran', 'ayah')->sole()->no_hp)->toBe('081234567890');
});

it('membaca tanggal berformat Excel dan CSV berpemisah titik koma', function () {
    $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => fileXlsx([
        barisMurid(['tanggal_lahir' => TanggalExcel::stringToExcel('2021-05-14'), 'nisn' => 211234501.0]),
    ])])
        ->assertOk()
        ->assertJsonPath('data.baris.0.data.tanggal_lahir', '2021-05-14')
        ->assertJsonPath('data.baris.0.data.nisn', '211234501')
        ->assertJsonPath('data.baris.0.alasan', ['NISN harus terdiri dari 10 angka.']);

    $csv = "nama_lengkap;nama_panggilan;jenis_kelamin;tempat_lahir;tanggal_lahir;agama;alamat;tanggal_masuk;status;tahun_lulus;alasan\n"
        ."Eka Saputri;Eka;P;Semarang;03/02/2016;Islam;Jl. Sriwijaya 10, Semarang;15/07/2019;lulus;2021;NISN kosong\n";

    $this->post('/api/v1/murid/import', ['file' => UploadedFile::fake()->createWithContent('alumni.csv', $csv)])
        ->assertOk()
        ->assertJsonPath('data.dibuat', 1);

    $eka = Murid::query()->where('nama_lengkap', 'Eka Saputri')->sole();
    expect($eka->tanggal_lahir->toDateString())->toBe('2016-02-03')
        ->and($eka->tahun_lulus)->toBe(2021)
        ->and($eka->tanggal_keluar?->toDateString())->toBe('2021-06-30');
});

it('menolak baris tanpa NISN yang nama dan tanggal lahirnya sudah terdaftar', function () {
    Murid::factory()->create(['nama_lengkap' => 'Raka Aditya Pratama', 'tanggal_lahir' => '2021-05-14']);

    $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => fileXlsx([barisMurid(['nisn' => null])])])
        ->assertOk()
        ->assertJsonPath('data.baris.0.alasan', ['Murid bernama Raka Aditya Pratama dengan tanggal lahir yang sama sudah terdaftar. Isi NISN jika ini murid yang berbeda.']);
});

it('menerima baris yang NISN-nya pernah dipakai murid yang sudah dihapus', function () {
    $salahInput = Murid::factory()->create(['nama_lengkap' => 'Raka Aditya', 'nisn' => '0211234501']);
    $this->actingAs($this->kepsek)->deleteJson("/api/v1/murid/{$salahInput->id}")->assertOk();

    $this->post('/api/v1/murid/import/pratinjau', ['file' => fileXlsx([barisMurid()])])
        ->assertOk()
        ->assertJsonPath('data.baris.0.alasan', []);
});

it('menolak baris yang melebihi sisa kapasitas kelas', function () {
    $this->kelasA1->update(['kapasitas' => 1]);

    $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => fileXlsx([
        barisMurid(['kelas' => 'TK A1']),
        barisMurid(['nisn' => '0211234502', 'nama_lengkap' => 'Salma Azzahra', 'kelas' => 'TK A1']),
    ])])
        ->assertOk()
        ->assertJsonPath('data.baris.0.valid', true)
        ->assertJsonPath('data.baris.1.alasan', ['Kelas TK A1 sudah penuh (kapasitas 1).']);
});

it('membatalkan seluruh import kalau penyimpanan gagal di tengah transaksi', function () {
    $this->mock(KelasService::class)->shouldReceive('tempatkanMurid')->andThrow(new BusinessRuleException('Kelas TK A1 hanya memiliki sisa 0 tempat.'));

    $this->actingAs($this->kepsek)->post('/api/v1/murid/import', ['file' => fileXlsx([
        barisMurid(),
        barisMurid(['nisn' => '0211234502', 'nama_lengkap' => 'Salma Azzahra', 'kelas' => 'TK A1']),
    ])])
        ->assertStatus(422)
        ->assertJsonPath('code', 'BUSINESS_RULE');

    expect(Murid::query()->count())->toBe(0)
        ->and(User::query()->where('role', 'wali_murid')->count())->toBe(0);
});

it('menolak file tanpa kolom wajib, tanpa data, atau lebih dari 500 baris', function (Closure $file, string $pesan) {
    $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => $file()])
        ->assertStatus(422)
        ->assertJsonPath('errors.file.0', $pesan);
})->with([
    'kolom wajib hilang' => [
        fn () => fileXlsx([barisMurid()], ['nama_lengkap', 'nama_panggilan', 'jenis_kelamin']),
        'Kolom wajib tidak ada di file: tempat_lahir, tanggal_lahir, alamat. Gunakan template dari tombol Unduh Template, atau lengkapi judul kolom Excel Anda.',
    ],
    'hanya judul kolom' => [fn () => fileXlsx([]), 'File tidak berisi data murid. Isi data di bawah judul kolom.'],
    'lebih dari 500 baris' => [
        fn () => fileXlsx(array_fill(0, 501, barisMurid())),
        'File berisi 501 baris, sedangkan satu import maksimal 500 baris. Bagi menjadi beberapa file.',
    ],
    'bukan Excel atau CSV' => [fn () => UploadedFile::fake()->create('murid.pdf', 10, 'application/pdf'), 'File harus berformat .xlsx atau .csv.'],
]);

it('memberi template kolom formulir dengan dropdown dari daftar pilihan di sheet Petunjuk', function () {
    $respons = $this->actingAs($this->kepsek)->get('/api/v1/murid/import/template')->assertOk();
    $spreadsheet = IOFactory::load($respons->getFile()->getPathname());
    $murid = $spreadsheet->getSheet(0);
    $judul = $murid->toArray()[0];
    $kolomAgama = Coordinate::stringFromColumnIndex((int) array_search('agama', $judul, true) + 1);
    $kolomHpAyah = Coordinate::stringFromColumnIndex((int) array_search('ayah_no_hp', $judul, true) + 1);
    $validasi = collect($murid->getDataValidationCollection())->first(fn (DataValidation $satu): bool => str_starts_with((string) $satu->getSqref(), "{$kolomAgama}2"));

    expect($judul)->toContain('kontak_utama', 'ayah_pekerjaan', 'wali_hubungan')
        ->and($validasi?->getType())->toBe(DataValidation::TYPE_LIST)
        ->and($validasi?->getFormula1())->toBe("'Petunjuk'!\$F\$2:\$F\$7")
        ->and($murid->getStyle("{$kolomHpAyah}2")->getNumberFormat()->getFormatCode())->toBe('@')
        ->and($spreadsheet->getSheet(1)->getCell('F1')->getValue())->toBe('Agama')
        ->and($spreadsheet->getSheet(1)->getCell('F2')->getValue())->toBe('Islam');
});

it('mengimpor kolom formulir dari label pilihan dan menyimpan orang tua', function () {
    $this->actingAs($this->kepsek)->post('/api/v1/murid/import', ['file' => fileXlsx([barisMurid([
        'agama' => 'islam',
        'kewarganegaraan' => 'WNI',
        'golongan_darah' => 'ab',
        'imunisasi' => 'BCG, Campak/MR',
        'kontak_utama' => 'Ibu',
        'ibu_status' => 'Kandung',
        'ibu_nama' => 'Siti Nurhaliza',
        'ibu_pekerjaan' => 'Mengurus rumah tangga',
        'ibu_alamat_rumah' => 'sama',
        'ibu_no_hp' => '081234500011',
    ])])])->assertOk()->assertJsonPath('data.dibuat', 1);

    $murid = Murid::query()->with('orangTua')->where('nisn', '0211234501')->sole();
    $ibu = $murid->orangTua->sole();
    expect($murid->kewarganegaraan?->value)->toBe('wni')
        ->and($murid->golongan_darah?->value)->toBe('AB')
        ->and($murid->imunisasi)->toBe(['bcg', 'campak_mr'])
        ->and($murid->kontak_utama?->value)->toBe('ibu')
        ->and($murid->data_lengkap)->toBeFalse()
        ->and($ibu->pekerjaan?->value)->toBe('mengurus_rumah_tangga')
        ->and($ibu->alamat_sama_dengan_anak)->toBeTrue()
        ->and($ibu->alamat_rumah)->toBeNull();
});

it('menolak pilihan di luar daftar, NIK dobel, dan kontak utama tanpa nomor HP di pratinjau', function () {
    Murid::factory()->create(['nama_lengkap' => 'Nadia Salsabila', 'nik' => '3374010101210001']);

    $respons = $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => fileXlsx([
        barisMurid(['ayah_nama' => 'Hendra', 'ayah_status' => 'Kakek']),
        barisMurid(['nisn' => '0211234502', 'nik' => '3374010101210001']),
        barisMurid(['nisn' => '0211234503', 'nik' => '3374010101210002']),
        barisMurid(['nisn' => '0211234504', 'nik' => '3374010101210002']),
        barisMurid(['nisn' => '0211234505', 'kontak_utama' => 'ibu', 'ibu_nama' => 'Siti']),
    ])])->assertOk();

    expect($respons->json('data.baris.*.valid'))->toBe([false, false, true, false, false])
        ->and($respons->json('data.baris.0.alasan'))->toBe(['Status ayah tidak ada di daftar pilihan. Lihat sheet Petunjuk.'])
        ->and($respons->json('data.baris.1.alasan'))->toBe(['NIK 3374010101210001 sudah digunakan Nadia Salsabila.'])
        ->and($respons->json('data.baris.3.alasan'))->toBe(['NIK 3374010101210002 sama dengan baris 4.'])
        ->and($respons->json('data.baris.4.alasan'))->toBe(['Nomor HP ibu wajib diisi karena ibu dipilih sebagai kontak utama.']);
});

/**
 * Excel rekapan guru (data karangan): dua blok tahun ajaran dalam satu sheet, tiap blok diawali label tahun ajaran, baris
 * judul, lalu sub-judul. Alamat Lengkap digabung tiga kolom dan sub-judulnya Kelurahan dan Kecamatan. Baris pertama blok
 * tidak bernomor, dan blok pertama berakhir dengan baris bernomor yang kosong.
 *
 * @param  list<list<string|int|float|null>>  $blokPertama
 * @param  list<list<string|int|float|null>>  $blokKedua
 */
function fileExcelGuru(array $blokPertama, array $blokKedua): UploadedFile
{
    $judul = ['No', 'Nama Lengkap', 'L/P', 'Tempat Lahir', 'Tanggal Lahir', 'Nama Ayah', 'Perkerjaan ', 'Nama Ibu', 'Pekerjaan', 'Alamat Lengkap', null, null];
    $subJudul = [null, null, null, null, null, null, null, null, null, null, 'Kelurahan', 'Kecamatan '];
    $spreadsheet = new Spreadsheet;
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('awal');
    $sheet->fromArray([['2025/2026'], $judul, $subJudul, ...$blokPertama, ['2026/2027'], $judul, $subJudul, ...$blokKedua]);
    $sheet->mergeCells('J2:L2');
    $sheet->mergeCells('J'.(5 + count($blokPertama)).':L'.(5 + count($blokPertama)));
    $path = tempnam(sys_get_temp_dir(), 'rekapan-guru');
    (new Xlsx($spreadsheet))->save($path);

    return new UploadedFile($path, 'rekapan-guru.xlsx', null, null, true);
}

function fileRekapanGuru(): UploadedFile
{
    $alamat = 'Jl. Pandanaran No. 5 RT 02/RW 03';

    return fileExcelGuru([
        [null, 'Aisyah Putri Rahma ', 'p', 'Semarang ', '4 Desember 2021', 'Budi Santoso', 'Swasta', 'Siti Rahma', 'Ibu Rumah Tangga', $alamat, 'Mugassari', 'Semarang Selatan'],
        [1, 'Bima Satria Wijaya', 'L', 'Semarang', TanggalExcel::stringToExcel('2021-03-10'), 'Hendra Wijaya', 'Wirausaha', 'Dewi Lestari', null, $alamat, 'Randusari', 'Semarang Selatan'],
        [2, 'Citra Wijaya', 'p', 'Semarang', TanggalExcel::stringToExcel('2021-03-10'), 'Hendra Wijaya', 'Wirausaha', 'Dewi Lestari', null, $alamat, 'Randusari', 'Semarang Selatan'],
        [3, null, null, null, null, null, null, null, null, null, null, null],
    ], [
        [null, 'Aisyah Putri Rahma', 'P', 'Semarang', TanggalExcel::stringToExcel('2021-12-04'), 'Budi Santoso', 'Swasta', 'Siti Rahma', 'Ibu Rumah Tangga', $alamat, 'Mugassari', 'Semarang Selatan'],
        [1, 'Dimas Prasetyo', 'L', 'Kendal', '12 agustus 2021', 'Agus Prasetyo', 'Dokter', 'Ratna Sari', 'PNS', $alamat, 'Bendungan', 'Gajahmungkur'],
        [2, 'Eka Lestari', 'P', 'Demak', '1 Januari 2022', 'Joko Susilo', 'Security', 'Sri Wahyuni', 'Karyawan Swasta', null, null, null],
    ]);
}

it('membaca Excel rekapan guru dengan blok ganda, judul dua baris, dan format data campuran', function () {
    $respons = $this->actingAs($this->kepsek)
        ->post('/api/v1/murid/import/pratinjau', ['file' => fileRekapanGuru(), 'agama' => 'Islam', 'tanggal_masuk' => '2026-07-13'])
        ->assertOk();
    $baris = $respons->json('data.baris');

    expect($respons->json('data.ringkasan'))->toBe(['total' => 6, 'valid' => 4, 'invalid' => 2])
        ->and(array_column($baris, 'nomor'))->toBe([4, 5, 6, 11, 12, 13])
        ->and(array_column($baris, 'valid'))->toBe([true, true, true, false, true, false])
        ->and(Arr::only($baris[0]['data'], ['nama_lengkap', 'nama_panggilan', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'tanggal_masuk', 'alamat', 'desa_kelurahan', 'kecamatan', 'ayah_nama', 'ayah_pekerjaan', 'ibu_nama', 'ibu_pekerjaan']))->toMatchArray([
            'nama_lengkap' => 'Aisyah Putri Rahma',
            'nama_panggilan' => 'Aisyah',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Semarang',
            'tanggal_lahir' => '2021-12-04',
            'agama' => 'Islam',
            'tanggal_masuk' => '2026-07-13',
            'alamat' => 'Jl. Pandanaran No. 5 RT 02/RW 03',
            'desa_kelurahan' => 'Mugassari',
            'kecamatan' => 'Semarang Selatan',
            'ayah_nama' => 'Budi Santoso',
            'ayah_pekerjaan' => 'karyawan_swasta',
            'ibu_nama' => 'Siti Rahma',
            'ibu_pekerjaan' => 'mengurus_rumah_tangga',
        ])
        ->and($baris[1]['data']['tanggal_lahir'])->toBe('2021-03-10')
        ->and($baris[1]['data']['ayah_pekerjaan'])->toBe('wiraswasta')
        ->and($baris[1]['data']['ibu_pekerjaan'])->toBeNull()
        ->and($baris[2]['data']['jenis_kelamin'])->toBe('P')
        ->and($baris[3]['alasan'])->toBe(['Nama lengkap dan tanggal lahir sama dengan baris 4.'])
        ->and($baris[4]['data'])->toMatchArray(['tanggal_lahir' => '2021-08-12', 'ayah_pekerjaan' => 'lainnya', 'ayah_pekerjaan_lainnya' => 'Dokter', 'ibu_pekerjaan' => 'pns_tni_polri'])
        ->and($baris[5]['alasan'])->toBe(['Alamat wajib diisi.'])
        ->and($baris[5]['data'])->toMatchArray(['tanggal_lahir' => '2022-01-01', 'ayah_pekerjaan_lainnya' => 'Security', 'ibu_pekerjaan' => 'karyawan_swasta'])
        ->and(Murid::query()->count())->toBe(0);
});

it('menyimpan baris valid dari Excel rekapan guru dan melaporkan baris gagal dengan nomor barisnya', function () {
    $this->actingAs($this->kepsek)
        ->post('/api/v1/murid/import', ['file' => fileRekapanGuru(), 'agama' => 'Islam', 'tanggal_masuk' => '2026-07-13'])
        ->assertOk()
        ->assertJsonPath('data.dibuat', 4)
        ->assertJsonPath('data.gagal.*.nomor', [11, 13]);

    $dimas = Murid::query()->where('nama_lengkap', 'Dimas Prasetyo')->sole();
    $ayah = OrangTua::query()->where('murid_id', $dimas->id)->where('peran', 'ayah')->sole();

    expect(Murid::query()->count())->toBe(4)
        ->and($dimas->agama)->toBe('Islam')
        ->and($dimas->tanggal_masuk->toDateString())->toBe('2026-07-13')
        ->and($dimas->data_lengkap)->toBeFalse()
        ->and($ayah->pekerjaan?->value)->toBe('lainnya')
        ->and($ayah->pekerjaan_lainnya)->toBe('Dokter');
});

it('mengisi nama panggilan dari kata pertama, agama dan tanggal masuk dari pilihan saat unggah, dan nilai di baris menang', function () {
    $file = fn () => fileXlsx([
        barisMurid(['nama_panggilan' => null, 'agama' => null, 'tanggal_masuk' => null]),
        barisMurid(['nisn' => '0211234502', 'nama_lengkap' => 'Salma Azzahra', 'agama' => 'kristen', 'tanggal_masuk' => '2025-07-14']),
    ]);

    $dengan = $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => $file(), 'agama' => 'Islam', 'tanggal_masuk' => '2026-07-13'])->assertOk();
    $tanpa = $this->post('/api/v1/murid/import/pratinjau', ['file' => $file()])->assertOk();

    expect($dengan->json('data.baris.*.valid'))->toBe([true, true])
        ->and($dengan->json('data.baris.0.data'))->toMatchArray(['nama_panggilan' => 'Raka', 'agama' => 'Islam', 'tanggal_masuk' => '2026-07-13'])
        ->and($dengan->json('data.baris.1.data'))->toMatchArray(['agama' => 'Kristen', 'tanggal_masuk' => '2025-07-14'])
        ->and($tanpa->json('data.baris.0.alasan'))->toBe([
            'Agama kosong. Isi kolom agama atau pilih agama bawaan saat mengunggah.',
            'Tanggal masuk kosong. Isi kolom tanggal_masuk atau isi tanggal masuk bawaan saat mengunggah.',
        ])
        ->and($tanpa->json('data.baris.1.valid'))->toBeTrue();
});

it('menolak agama bawaan di luar daftar dan tanggal masuk bawaan setelah hari ini', function () {
    $this->actingAs($this->kepsek)->postJson('/api/v1/murid/import/pratinjau', ['file' => fileXlsx([barisMurid()]), 'agama' => 'Majusi', 'tanggal_masuk' => '2026-10-06'])
        ->assertStatus(422)
        ->assertJsonPath('errors.agama.0', 'Agama bawaan harus salah satu dari: Islam, Kristen, Katolik, Hindu, Buddha, Konghucu.')
        ->assertJsonPath('errors.tanggal_masuk.0', 'Tanggal masuk bawaan tidak boleh setelah hari ini.');
});

it('mencocokkan pekerjaan lewat label, kode, dan alias, menyimpan sisanya sebagai lainnya, dan menolak teks lebih dari 100 karakter', function () {
    $respons = $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => fileXlsx([
        barisMurid(['ayah_pekerjaan' => 'Karyawan Swasta', 'ibu_pekerjaan' => 'SWASTA']),
        barisMurid(['nisn' => '0211234502', 'ayah_pekerjaan' => 'wirausaha', 'ibu_pekerjaan' => 'pns']),
        barisMurid(['nisn' => '0211234503', 'ayah_pekerjaan' => 'buruh', 'ibu_pekerjaan' => 'Lainnya']),
        barisMurid(['nisn' => '0211234504', 'ayah_pekerjaan' => 'Tukang Bangunan', 'ayah_pekerjaan_lainnya' => 'Tukang batu']),
        barisMurid(['nisn' => '0211234505', 'ayah_pekerjaan' => str_repeat('a', 100)]),
        barisMurid(['nisn' => '0211234506', 'ayah_pekerjaan' => str_repeat('a', 101)]),
    ])])->assertOk();
    $data = $respons->json('data.baris.*.data');

    expect($respons->json('data.baris.*.valid'))->toBe([true, true, true, true, true, false])
        ->and([$data[0]['ayah_pekerjaan'], $data[0]['ibu_pekerjaan']])->toBe(['karyawan_swasta', 'karyawan_swasta'])
        ->and([$data[1]['ayah_pekerjaan'], $data[1]['ibu_pekerjaan']])->toBe(['wiraswasta', 'pns_tni_polri'])
        ->and([$data[2]['ayah_pekerjaan'], $data[2]['ibu_pekerjaan'], $data[2]['ibu_pekerjaan_lainnya']])->toBe(['buruh', 'lainnya', null])
        ->and([$data[3]['ayah_pekerjaan'], $data[3]['ayah_pekerjaan_lainnya']])->toBe(['lainnya', 'Tukang batu'])
        ->and([$data[4]['ayah_pekerjaan'], strlen($data[4]['ayah_pekerjaan_lainnya'])])->toBe(['lainnya', 100])
        ->and($respons->json('data.baris.5.alasan'))->toHaveCount(1);
});

it('tetap membaca judul template bertanda bintang dan file lama tanpa kolom bawaan', function () {
    $judul = array_keys(KolomImportMurid::petunjuk());
    $isi = barisMurid();
    $spreadsheet = new Spreadsheet;
    $spreadsheet->getActiveSheet()->fromArray([
        array_map(KolomImportMurid::judul(...), $judul),
        array_map(fn (string $kolom) => $isi[$kolom] ?? null, $judul),
    ]);
    $path = tempnam(sys_get_temp_dir(), 'template-murid');
    (new Xlsx($spreadsheet))->save($path);

    $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => new UploadedFile($path, 'template.xlsx', null, null, true)])
        ->assertOk()
        ->assertJsonPath('data.baris.0.nomor', 2)
        ->assertJsonPath('data.baris.0.valid', true);
});

it('menandai murid hasil import belum lengkap, membuatkan akun Wali dari nama panggilan setelah NIS diisi, dan wali bisa melengkapi sisanya', function () {
    $this->actingAs($this->kepsek)->post('/api/v1/murid/import', ['file' => fileXlsx([barisMurid([
        'ayah_nama' => 'Hendra Pratama', 'ayah_pekerjaan' => 'Swasta', 'ibu_nama' => 'Siti Aminah', 'ibu_pekerjaan' => 'Ibu Rumah Tangga',
    ])])])->assertOk()->assertJsonPath('data.dibuat', 1);

    $murid = Murid::query()->sole();
    expect($murid->data_lengkap)->toBeFalse()
        ->and(User::query()->where('role', 'wali_murid')->count())->toBe(0);

    $this->patchJson("/api/v1/murid/{$murid->id}/nis", ['nis' => 'TA20260001'])->assertOk();

    $wali = User::query()->where('username', 'TA20260001')->sole();
    expect($wali->name)->toBe('Wali Raka')
        ->and($wali->no_hp)->toBeNull();

    $wali->update(['wajib_ganti_password' => false]);
    $orangTua = ['status' => 'kandung', 'tempat_lahir' => 'Semarang', 'tanggal_lahir' => '1990-01-02', 'agama' => 'Islam', 'kewarganegaraan' => 'wni', 'pendidikan_terakhir' => 'slta', 'alamat_sama_dengan_anak' => true];

    $this->actingAs($wali)->patchJson("/api/v1/wali/anak/{$murid->id}", [
        'nik' => '3374011405210001',
        'desa_kelurahan' => 'Mugassari',
        'kecamatan' => 'Semarang Selatan',
        'kabupaten_kota' => 'Kota Semarang',
        'provinsi' => 'Jawa Tengah',
        'kewarganegaraan' => 'wni',
        'anak_ke' => 1,
        'status_yatim_piatu' => 'tidak',
        'kontak_utama' => 'ibu',
        'ayah' => $orangTua,
        'ibu' => [...$orangTua, 'no_hp' => '081234500011'],
    ])->assertOk()->assertJsonPath('data.data_kurang', [])->assertJsonPath('data.data_lengkap', true);
});

it('menerima 500 baris data di antara judul ulang dan baris kosong', function () {
    $baris = array_map(fn (int $ke): array => barisMurid(['nisn' => null, 'nama_lengkap' => "Murid {$ke}"]), range(1, 500));

    $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => fileXlsx([...array_fill(0, 40, []), ...$baris])])
        ->assertOk()
        ->assertJsonPath('data.ringkasan', ['total' => 500, 'valid' => 500, 'invalid' => 0]);
});

it('menolak file kecil yang selnya berjauhan tanpa membentuk semua baris di antaranya', function (int $baris) {
    $spreadsheet = new Spreadsheet;
    $spreadsheet->getActiveSheet()->fromArray([array_keys(KolomImportMurid::petunjuk()), array_values(barisMurid())]);
    $spreadsheet->getActiveSheet()->setCellValue([400, $baris], 'x');
    $path = (string) tempnam(sys_get_temp_dir(), 'import-murid');
    (new Xlsx($spreadsheet))->save($path);
    unset($spreadsheet);
    gc_collect_cycles();
    memory_reset_peak_usage();
    $sebelum = memory_get_usage();

    $this->actingAs($this->kepsek)->post('/api/v1/murid/import', ['file' => new UploadedFile($path, 'jarang.xlsx', null, null, true)])
        ->assertStatus(422)
        ->assertJsonPath('errors.file.0', 'File berisi sel di bawah baris 1000. Hapus baris kosong berformat di bawah data, atau bagi menjadi beberapa file.');

    expect((memory_get_peak_usage() - $sebelum) / 1024 / 1024)->toBeLessThan(32)
        ->and(Murid::query()->count())->toBe(0);
})->with([1001, 30000]);

it('menolak file yang isinya memuai jauh setelah dibuka', function () {
    $path = (string) tempnam(sys_get_temp_dir(), 'import-murid');
    copy(fileXlsx([barisMurid()])->getRealPath(), $path);
    $zip = new ZipArchive;
    $zip->open($path);
    $zip->addFromString('xl/sharedStrings.xml', '<sst>'.str_repeat(' ', 11 * 1024 * 1024).'</sst>');
    $zip->close();

    $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => new UploadedFile($path, 'memuai.xlsx', null, null, true)])
        ->assertStatus(422)
        ->assertJsonPath('errors.file.0', 'Isi file terlalu besar untuk diimpor. Hapus sheet dan kolom yang tidak digunakan, atau bagi menjadi beberapa file.');
});

it('menghitung isi file yang memuai walau ekstensinya bukan xml', function () {
    $path = (string) tempnam(sys_get_temp_dir(), 'import-murid');
    copy(fileXlsx([barisMurid()])->getRealPath(), $path);
    $zip = new ZipArchive;
    $zip->open($path);
    $zip->addFromString('xl/worksheets/sheet1.bin', str_repeat(' ', 11 * 1024 * 1024));
    $zip->close();

    $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => new UploadedFile($path, 'memuai.xlsx', null, null, true)])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['file']);
});

it('menolak sel berisi teks yang sangat panjang', function () {
    $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => fileXlsx([barisMurid(['alamat' => str_repeat('a', 2001)])])])
        ->assertStatus(422)
        ->assertJsonPath('errors.file.0', 'File berisi sel dengan teks lebih dari 2000 karakter. Persingkat isinya, lalu unggah lagi.');
});

it('tidak membentuk sejuta baris dari satu baris kosong berformat di dasar sheet', function () {
    $path = (string) tempnam(sys_get_temp_dir(), 'import-murid');
    copy(fileXlsx([barisMurid()])->getRealPath(), $path);
    $zip = new ZipArchive;
    $zip->open($path);
    $sheet = (string) $zip->getFromName('xl/worksheets/sheet1.xml');
    $zip->addFromString('xl/worksheets/sheet1.xml', str_replace('</sheetData>', '<row r="1048576" hidden="1" ht="30" customHeight="1"/></sheetData>', $sheet));
    $zip->close();
    gc_collect_cycles();
    memory_reset_peak_usage();
    $sebelum = memory_get_usage();

    $this->actingAs($this->kepsek)->post('/api/v1/murid/import/pratinjau', ['file' => new UploadedFile($path, 'kosong.xlsx', null, null, true)]);

    expect((memory_get_peak_usage() - $sebelum) / 1024 / 1024)->toBeLessThan(32);
});
