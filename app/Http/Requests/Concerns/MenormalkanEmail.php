<?php

namespace App\Http\Requests\Concerns;

use App\Models\User;

/**
 * Email akun disimpan huruf kecil, jadi input juga dinormalkan sebelum validasi `unique` dan pencarian akun.
 * Tanpa ini, `Guru@Gmail.com` lolos cek unik di SQLite dan tidak ditemukan saat login.
 */
trait MenormalkanEmail
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => User::normalkanEmail($this->input('email'))]);
        }
    }

    /**
     * Panjang diperiksa sebelum format: pemeriksaan domain internasional di aturan `email` mahal untuk teks yang sangat
     * panjang, dan alamat email yang sah tidak lebih dari 254 karakter.
     *
     * @return list<string>
     */
    protected static function aturanEmail(): array
    {
        return ['bail', 'required', 'string', 'max:254', 'email'];
    }
}
