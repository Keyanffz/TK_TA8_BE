<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Mengirim push ke aplikasi mobile lewat Firebase Cloud Messaging (HTTP v1). Akun layanannya dibaca dari file JSON di
 * server; tanpa file itu push mati dan notifikasi lain tetap jalan.
 */
class PushFcmService
{
    public const URL_TOKEN = 'https://oauth2.googleapis.com/token';

    private const CAKUPAN = 'https://www.googleapis.com/auth/firebase.messaging';

    private const KUNCI_CACHE = 'fcm:token-akses';

    /** Token akses Google berlaku 60 menit. */
    private const MASA_CACHE_MENIT = 50;

    private const BATAS_WAKTU_DETIK = 10;

    /** Aplikasinya sudah dihapus, atau tokennya milik proyek Firebase lain. */
    private const TOKEN_TIDAK_BERLAKU = ['UNREGISTERED', 'SENDER_ID_MISMATCH'];

    public function aktif(): bool
    {
        return filled(config('services.fcm.kredensial'));
    }

    /**
     * @param  array{judul: string, isi: string, data: array<string, string>}  $push
     * @return bool false kalau FCM menyatakan token HP itu sudah tidak berlaku
     *
     * @throws RequestException|ConnectionException
     */
    public function kirim(string $tokenHp, array $push): bool
    {
        $kredensial = $this->kredensial();
        $respons = Http::withToken($this->tokenAkses($kredensial))
            ->timeout(self::BATAS_WAKTU_DETIK)
            ->post("https://fcm.googleapis.com/v1/projects/{$kredensial['project_id']}/messages:send", [
                'message' => [
                    'token' => $tokenHp,
                    'notification' => ['title' => $push['judul'], 'body' => $push['isi']],
                    'data' => $push['data'],
                    'android' => [
                        'priority' => 'HIGH',
                        // Tag yang sama saling mengganti di HP, jadi job yang diulang tidak menampilkan notifikasi dobel.
                        'notification' => ['channel_id' => 'kabar', 'tag' => $push['data']['id']],
                    ],
                ],
            ]);

        if (array_intersect((array) $respons->json('error.details.*.errorCode'), self::TOKEN_TIDAK_BERLAKU) !== []) {
            return false;
        }

        $respons->throw();

        return true;
    }

    /**
     * @param  array{project_id: string, client_email: string, private_key: string}  $kredensial
     */
    private function tokenAkses(array $kredensial): string
    {
        return Cache::remember(self::KUNCI_CACHE, now()->addMinutes(self::MASA_CACHE_MENIT), function () use ($kredensial): string {
            $sekarang = now()->getTimestamp();
            $pernyataan = JWT::encode([
                'iss' => $kredensial['client_email'],
                'scope' => self::CAKUPAN,
                'aud' => self::URL_TOKEN,
                'iat' => $sekarang,
                'exp' => $sekarang + 3600,
            ], $kredensial['private_key'], 'RS256');

            $token = Http::asForm()->timeout(self::BATAS_WAKTU_DETIK)->post(self::URL_TOKEN, [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $pernyataan,
            ])->throw()->json('access_token');

            return is_string($token) ? $token : throw new RuntimeException('Google tidak mengirim token akses untuk FCM.');
        });
    }

    /**
     * @return array{project_id: string, client_email: string, private_key: string}
     */
    private function kredensial(): array
    {
        $lokasi = (string) config('services.fcm.kredensial');
        $isi = is_readable($lokasi) ? json_decode((string) file_get_contents($lokasi), true) : null;

        if (! is_array($isi) || ! isset($isi['project_id'], $isi['client_email'], $isi['private_key'])) {
            throw new RuntimeException('File akun layanan Firebase di FCM_KREDENSIAL tidak dapat dibaca atau isinya tidak lengkap.');
        }

        return ['project_id' => $isi['project_id'], 'client_email' => $isi['client_email'], 'private_key' => $isi['private_key']];
    }
}
