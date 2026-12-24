<?php

namespace App\Http\Requests\Auth;

use App\Enums\Perangkat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoginWaliRequest extends FormRequest
{
    /**
     * Bentuk NIS setelah dinormalkan. Kolasi database menyamakan huruf beraksen dan huruf lebar dengan huruf biasa,
     * jadi ejaan seperti itu ditolak sebelum pencarian akun; kalau tidak, setiap ejaan mendapat jatah percobaan sendiri.
     */
    public const POLA_NIS = '#^[A-Z0-9./-]+$#D';

    /**
     * NIS ditulis dengan huruf besar (`TA2026…`), tetapi wali sering mengetiknya dengan huruf kecil atau spasi.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('username'))) {
            $this->merge(['username' => self::normalkanUsername($this->input('username'))]);
        }
    }

    public static function normalkanUsername(string $username): string
    {
        return strtoupper((string) preg_replace('/\s+/', '', $username));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'username' => ['bail', 'required', 'string', 'max:20', 'regex:'.self::POLA_NIS],
            'password' => ['required', 'string'],
            'perangkat' => ['sometimes', Rule::enum(Perangkat::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['username.regex' => 'NIS atau password salah.'];
    }

    public function perangkat(): Perangkat
    {
        return $this->enum('perangkat', Perangkat::class) ?? Perangkat::Web;
    }
}
