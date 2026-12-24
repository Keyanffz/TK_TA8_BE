<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Support\Str;

/**
 * Laravel tetap menjalankan aturan `kunci.*` walau `kunci` sudah melanggar `max`, termasuk `distinct` yang membandingkan
 * semua pasangan dan `exists` yang membuat satu kueri per isian. Di sini aturan per isian dilepas kalau jumlahnya melebihi
 * `max` daftarnya, jadi permintaan itu ditolak dari jumlahnya saja.
 */
trait MembatasiDaftarIsian
{
    /**
     * @return array<string, mixed>
     */
    protected function validationRules(): array
    {
        $aturan = parent::validationRules();

        foreach ($aturan as $kunci => $isi) {
            $maksimal = collect(is_array($isi) ? $isi : [])->first(fn (mixed $satu): bool => is_string($satu) && str_starts_with($satu, 'max:'));
            $kiriman = $this->input($kunci);

            if (is_string($maksimal) && is_array($kiriman) && count($kiriman) > (int) Str::after($maksimal, 'max:')) {
                $aturan = array_filter($aturan, fn (string $lain): bool => ! str_starts_with($lain, "{$kunci}."), ARRAY_FILTER_USE_KEY);
            }
        }

        return $aturan;
    }
}
