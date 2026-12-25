<?php

namespace App\Exports;

use App\Services\ImportMuridService;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * `GET /murid/import/template`: sheet Murid berisi judul kolom untuk diisi, sheet Petunjuk berisi aturan tiap kolom.
 * Import hanya membaca sheet pertama. Dengan `$gagal`, sheet Murid berisi baris gagal beserta alasannya.
 *
 * @phpstan-import-type BarisPratinjau from ImportMuridService
 */
class TemplateImportMuridExport implements Export, WithMultipleSheets
{
    /**
     * @param  list<BarisPratinjau>  $gagal
     */
    public function __construct(private readonly array $gagal = []) {}

    /**
     * @return list<Export>
     */
    public function sheets(): array
    {
        return [new TemplateMuridSheet($this->gagal), new PetunjukImportMuridSheet];
    }
}
