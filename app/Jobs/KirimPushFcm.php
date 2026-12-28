<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\PushFcmService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Satu push ke satu HP. Dipisah per HP supaya token yang rusak atau gangguan FCM tidak menghentikan pengiriman ke
 * penerima lain; pengumuman dikirim ke ratusan akun dalam satu job.
 */
class KirimPushFcm implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [60, 300];

    /**
     * @param  array{judul: string, isi: string, data: array{id: string, url: string}}  $push
     */
    public function __construct(public readonly int $userId, public readonly int $tokenId, public readonly array $push) {}

    public function handle(PushFcmService $fcm): void
    {
        // Dibaca ulang karena penerimanya bisa sudah keluar dari HP itu selama job menunggu.
        $token = User::query()->find($this->userId)?->tokenPush()->find($this->tokenId);

        if ($token !== null && ! $fcm->kirim((string) $token->getAttribute('fcm_token'), $this->push)) {
            $token->forceFill(['fcm_token' => null])->save();
        }
    }
}
