<?php

use App\Exports\TemplateNisMuridExport;
use App\Models\Murid;
use App\Support\SelTeks;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;

it('menyimpan teks berawalan = di ekspor Excel sebagai teks, bukan rumus', function () {
    expect(config('excel.value_binder.default'))->toBe(SelTeks::class)
        ->and(SelTeks::dataTypeForValue('=HYPERLINK("https://contoh.invalid","x")'))->toBe(DataType::TYPE_STRING)
        ->and(SelTeks::dataTypeForValue('Bima'))->toBe(DataType::TYPE_STRING)
        ->and(SelTeks::dataTypeForValue(12))->toBe(DataType::TYPE_NUMERIC);

    $murid = Murid::factory()->create(['nama_lengkap' => '=1+1']);

    $isi = Excel::raw(new TemplateNisMuridExport(Murid::query()->whereKey($murid->id)->get()), Maatwebsite\Excel\Excel::XLSX);
    $berkas = tempnam(sys_get_temp_dir(), 'ekspor');
    file_put_contents($berkas, $isi);
    $sel = IOFactory::load($berkas)->getActiveSheet()->getCell('B2');
    unlink($berkas);

    expect($sel->getDataType())->toBe(DataType::TYPE_STRING)
        ->and($sel->getValue())->toBe('=1+1');
});
