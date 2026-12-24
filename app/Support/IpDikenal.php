<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\IpUtils;

/**
 * IP yang pernah berhasil masuk ke sebuah akun (atau membuka sebuah kode pendaftaran). Batas gagal per akun dihitung
 * tanpa IP supaya berganti IP tidak menambah jatah tebakan, tetapi itu juga membuat orang lain bisa menghabiskan jatah
 * milik akun itu. Dari IP yang dikenal, kegagalan dihitung terpisah, jadi pemiliknya tidak ikut terkunci.
 */
final class IpDikenal
{
    /** Sama dengan umur token Sanctum. */
    private const HARI_DIINGAT = 30;

    /**
     * Satu pelanggan IPv6 biasanya memegang satu blok /64 utuh, jadi alamatnya dihitung per blok itu.
     */
    public static function blok(?string $ip): string
    {
        return $ip === null ? '' : IpUtils::anonymize($ip, 0, 8);
    }

    public static function ingat(string $akun, ?string $ip): void
    {
        Cache::put(self::kunci($akun, $ip), true, now()->addDays(self::HARI_DIINGAT));
    }

    public static function dikenal(string $akun, ?string $ip): bool
    {
        return Cache::has(self::kunci($akun, $ip));
    }

    /**
     * Kunci limiter kegagalan untuk akun ini dari IP ini. Nama akun berasal dari isian yang belum divalidasi, jadi kedua
     * bentuk kunci dibedakan di awal: tanpa itu akun "a|1.2.3.4" menghabiskan jatah IP 1.2.3.4 milik akun "a".
     */
    public static function lingkup(string $akun, ?string $ip): string
    {
        return self::dikenal($akun, $ip) ? 'dikenal:'.self::blok($ip)."|{$akun}" : "lain:{$akun}";
    }

    private static function kunci(string $akun, ?string $ip): string
    {
        return 'ip-dikenal:'.hash('sha256', "{$akun}|".self::blok($ip));
    }
}
