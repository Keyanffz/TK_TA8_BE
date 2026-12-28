<?php

/** Kalimat yang dilihat pengguna memakai bahasa formal, sama dengan web dan aplikasi (padanannya di `PROMPT_BE_TK.md` Bagian C3). */
it('tidak memakai kata tidak formal di pesan untuk pengguna', function () {
    $app = dirname(__DIR__, 2).'/app';
    $temuan = [];

    foreach (['Exceptions', 'Http', 'Notifications', 'Services', 'Support'] as $folder) {
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("{$app}/{$folder}", FilesystemIterator::SKIP_DOTS)) as $berkas) {
            foreach (token_get_all((string) file_get_contents((string) $berkas)) as $token) {
                if (is_array($token) && in_array($token[0], [T_CONSTANT_ENCAPSED_STRING, T_ENCAPSED_AND_WHITESPACE], true)
                    && str_contains($token[1], ' ') && preg_match('/\b(kalau|bisa|punya|pakai|dipakai|memakai|supaya)\b/i', $token[1]) === 1) {
                    $temuan[] = basename((string) $berkas).":{$token[2]} {$token[1]}";
                }
            }
        }
    }

    expect($temuan)->toBe([]);
});
