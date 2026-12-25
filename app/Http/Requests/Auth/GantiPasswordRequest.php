<?php

namespace App\Http\Requests\Auth;

use App\Models\Murid;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class GantiPasswordRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['bail', 'required', 'string', 'current_password:sanctum'],
            'password' => ['required', 'string', 'confirmed', 'different:current_password', Password::defaults(), Rule::notIn($this->passwordMudahDitebak())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'password.not_in' => 'Password baru tidak boleh sama dengan tanggal lahir anak atau password awal.',
        ];
    }

    /**
     * Tanggal lahir setiap anak yang tertaut diketahui orang lain, dan password awalnya tertulis di kartu akun.
     *
     * @return list<string>
     */
    private function passwordMudahDitebak(): array
    {
        /** @var User $user */
        $user = $this->user();

        if ($user->loadMissing('waliMurid')->waliMurid === null) {
            return [];
        }

        return $user->waliMurid->murid()->get()->flatMap(fn (Murid $anak): array => [$anak->tanggal_lahir->format('dmY'), $anak->passwordAwalWali()])->values()->all();
    }
}
