<?php

namespace Database\Seeders\Demo;

use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Induk semua seeder data contoh. `db:seed --class` dan `call()` sama-sama lewat `__invoke()`, jadi seeder yang
 * dijalankan sendiri pun ditolak di production.
 */
abstract class SeederDemo extends Seeder
{
    /**
     * @param  array<int|string, mixed>  $parameters
     */
    public function __invoke(array $parameters = []): mixed
    {
        if (app()->isProduction()) {
            throw new RuntimeException(class_basename($this).' berisi data contoh dan tidak boleh dijalankan di production.');
        }

        return parent::__invoke($parameters);
    }
}
