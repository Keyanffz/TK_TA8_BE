<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\Import;
use Maatwebsite\Excel\Concerns\WithReadFilter;
use Maatwebsite\Excel\Excel as JenisFile;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Exception as SpreadsheetException;
use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;
use ZipArchive;

/**
 * Sheet pertama file import sebagai array baris. Batas jumlah data (500 baris) baru bisa dihitung setelah sheet terbaca,
 * sedangkan file kecil bisa memuai menjadi ratusan MB: isinya dikompresi, dan satu sel di baris 30.000 membuat semua baris
 * di atasnya ikut dibentuk. Karena itu ukuran isi, baris, dan kolom dibatasi sebelum array dibuat.
 */
final class LembarImport implements Import, IReadFilter, WithReadFilter
{
    /** Dua kali batas data, untuk judul, judul ulang, dan baris kosong di rekapan guru. */
    public const BARIS_MAKSIMAL = 1000;

    /** Template murid berisi puluhan kolom; kolom di luar template memang diabaikan. */
    private const KOLOM_MAKSIMAL = 120;

    /** Satu teks panjang bisa dirujuk puluhan ribu sel, lalu tersalin di setiap sel saat isinya dirapikan. */
    private const BYTE_SEL_MAKSIMAL = 2000;

    private const BYTE_ISI_MAKSIMAL = 10 * 1024 * 1024;

    private bool $barisBerlebih = false;

    private function __construct() {}

    /**
     * @param  JenisFile::XLSX|JenisFile::CSV  $jenis
     * @return list<array<int, mixed>>
     *
     * @throws ValidationException
     */
    public static function baca(UploadedFile $file, string $jenis, string $pesanTidakTerbaca): array
    {
        if ($jenis === JenisFile::XLSX && self::byteIsi($file) > self::BYTE_ISI_MAKSIMAL) {
            throw ValidationException::withMessages(['file' => 'Isi file terlalu besar untuk diimpor. Hapus sheet dan kolom yang tidak digunakan, atau bagi menjadi beberapa file.']);
        }

        $lembar = new self;

        try {
            $sel = array_values(Excel::toArray($lembar, $file, null, $jenis)[0] ?? []);
        } catch (SpreadsheetException) {
            throw ValidationException::withMessages(['file' => $pesanTidakTerbaca]);
        }

        if ($lembar->barisBerlebih) {
            throw ValidationException::withMessages(['file' => 'File berisi sel di bawah baris '.self::BARIS_MAKSIMAL.'. Hapus baris kosong berformat di bawah data, atau bagi menjadi beberapa file.']);
        }

        foreach ($sel as $baris) {
            foreach ($baris as $isi) {
                if (is_string($isi) && strlen($isi) > self::BYTE_SEL_MAKSIMAL) {
                    throw ValidationException::withMessages(['file' => 'File berisi sel dengan teks lebih dari '.self::BYTE_SEL_MAKSIMAL.' karakter. Persingkat isinya, lalu unggah lagi.']);
                }
            }
        }

        return $sel;
    }

    public function readFilter(): IReadFilter
    {
        return $this;
    }

    public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
    {
        if ($row > self::BARIS_MAKSIMAL) {
            $this->barisBerlebih = true;

            return false;
        }

        return Coordinate::columnIndexFromString($columnAddress) <= self::KOLOM_MAKSIMAL;
    }

    /**
     * Ukuran semua isi .xlsx setelah dibuka, dari daftar isi zip. Ekstensinya tidak dibedakan: sheet dicari lewat
     * relasi di dalam file, jadi nama berkasnya bisa apa saja.
     */
    private static function byteIsi(UploadedFile $file): int
    {
        $zip = new ZipArchive;

        if ($zip->open((string) $file->getRealPath(), ZipArchive::RDONLY) !== true) {
            return 0;
        }

        $byte = 0;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $byte += $zip->statIndex($i)['size'] ?? 0;
        }

        $zip->close();

        return $byte;
    }
}
