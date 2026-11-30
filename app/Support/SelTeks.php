<?php

namespace App\Support;

use Maatwebsite\Excel\DefaultValueBinder;
use Override;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

/**
 * Value binder semua ekspor Excel. Teks yang diawali `=` (misalnya nama dari formulir PPDB publik) disimpan
 * sebagai teks, bukan rumus, supaya file yang dibuka staf tidak menjalankan rumus kiriman orang lain.
 */
class SelTeks extends DefaultValueBinder
{
    #[Override]
    public static function dataTypeForValue(mixed $value): string
    {
        if (is_string($value) && str_starts_with($value, '=')) {
            return DataType::TYPE_STRING;
        }

        return parent::dataTypeForValue($value);
    }
}
