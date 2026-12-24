<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/**
 * Ukuran file tidak menggambarkan memori yang dibutuhkan untuk membuka gambar: PNG polos 100 KB bisa berisi ratusan juta
 * piksel. Dimensi dibaca dari kepala file, tanpa membuka gambarnya.
 */
class BatasPiksel implements ValidationRule
{
    /**
     * GD memakai 4 byte per piksel: 24 megapiksel terukur 130 MB dari `memory_limit` 256 MB di image Docker, masih ada ruang
     * untuk salinan kedua kalau fotonya harus diputar. Foto dari FE sudah dikecilkan ke 1600 piksel.
     */
    private const MEGAPIKSEL_MAKSIMAL = 24;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $ukuran = $value instanceof UploadedFile && $value->isValid() ? @getimagesize((string) $value->getRealPath()) : false;

        if ($ukuran !== false && self::MEGAPIKSEL_MAKSIMAL * 1_000_000 < $ukuran[0] * $ukuran[1]) {
            $fail("Dimensi gambar terlalu besar ({$ukuran[0]} x {$ukuran[1]} piksel). Maksimal ".self::MEGAPIKSEL_MAKSIMAL.' megapiksel; perkecil gambarnya lalu unggah lagi.');
        }
    }
}
