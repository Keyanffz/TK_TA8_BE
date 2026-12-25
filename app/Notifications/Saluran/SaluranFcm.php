<?php

namespace App\Notifications\Saluran;

use App\Jobs\KirimPushFcm;
use App\Models\User;
use App\Notifications\NotifikasiDatabase;

/**
 * Push ke HP tempat penerima sedang masuk, satu job per HP.
 */
class SaluranFcm
{
    /** Token palsu dari login berulang tidak boleh membanjiri antrean. */
    private const MAKS_HP = 10;

    public function send(User $penerima, NotifikasiDatabase $notifikasi): void
    {
        foreach ($penerima->tokenPush()->latest('id')->limit(self::MAKS_HP)->pluck('id') as $tokenId) {
            KirimPushFcm::dispatch($penerima->id, $tokenId, $notifikasi->toFcm($penerima));
        }
    }
}
