<?php

use App\Support\SelTeks;

// Hanya value binder yang diubah; pengaturan maatwebsite/excel lain memakai bawaan paket.
return [
    'value_binder' => [
        'default' => SelTeks::class,
    ],
];
