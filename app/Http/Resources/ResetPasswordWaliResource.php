<?php

namespace App\Http\Resources;

use App\Models\WaliMurid;
use Illuminate\Http\Request;

/**
 * Balasan reset password wali: bentuk daftar ditambah password awal, karena kartu akun tidak bisa diunduh kalau username
 * wali bukan NIS anak yang kodenya dipakai.
 *
 * @mixin WaliMurid
 */
class ResetPasswordWaliResource extends WaliMuridResource
{
    public function __construct(WaliMurid $wali, private readonly string $passwordAwal)
    {
        parent::__construct($wali);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'password_awal' => $this->passwordAwal,
        ];
    }
}
