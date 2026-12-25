<?php

use Stevebauman\Purify\Cache\CacheDefinitionCache;
use Stevebauman\Purify\Definitions\Html5Definition;

return [
    'default' => 'default',

    /*
     * Hanya elemen yang bisa dibuat editor teks FE (`editor-teks.tsx`) untuk pengumuman dan konten website. Gambar tidak
     * termasuk: `<img>` ke server lain memberi tahu server itu siapa saja yang membuka pengumuman, dan isinya bisa
     * diganti setelah terbit.
     */
    'configs' => [
        'default' => [
            'Core.Encoding' => 'utf-8',
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' => 'p,br,hr,h2,h3,strong,b,em,i,u,s,blockquote,ul,ol[start],li,a[href]',
            'HTML.Nofollow' => true,
            'URI.AllowedSchemes' => ['http' => true, 'https' => true, 'mailto' => true, 'tel' => true],
        ],
    ],

    'definitions' => Html5Definition::class,

    'css-definitions' => null,

    'serializer' => [
        'driver' => env('CACHE_STORE', 'file'),
        'cache' => CacheDefinitionCache::class,
    ],
];
