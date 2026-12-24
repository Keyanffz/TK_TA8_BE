<?php

namespace App\Http\Requests\Guru;

use App\Enums\JenisKelamin;
use App\Http\Requests\Concerns\MenormalkanEmail;
use App\Models\Guru;
use App\Models\User;
use App\Rules\NomorHp;
use App\Services\MediaService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

/**
 * Dipakai `POST /guru` dan `PUT /guru/{id}`; saat memperbarui, email boleh sama dengan milik guru itu sendiri.
 * `email` adalah alamat akun Google yang dipakai guru untuk login.
 */
class SimpanGuruRequest extends FormRequest
{
    use MenormalkanEmail;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $akun = $this->route('id') === null ? null : Guru::query()->with('user')->find($this->route('id'))?->user;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [...self::aturanEmail(), Rule::unique('users', 'email')->ignore($akun?->id)],
            // Wajib hanya saat Kepala Sekolah mengganti email akunnya sendiri: pemegang email baru bisa masuk dengan Google
            // atau meminta tautan reset, jadi sesi yang tertinggal terbuka tidak boleh cukup untuk mengambil alih akun.
            'current_password' => $this->gantiEmailSendiri($akun) ? ['bail', 'required', 'string', 'current_password:sanctum'] : ['nullable', 'string'],
            'no_hp' => ['required', new NomorHp],
            'jenis_kelamin' => ['required', Rule::enum(JenisKelamin::class)],
            'nip' => ['nullable', 'string', 'max:30'],
            'nuptk' => ['nullable', 'digits:16'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date_format:Y-m-d', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'pendidikan_terakhir' => ['nullable', 'string', 'max:100'],
            'jabatan' => ['sometimes', 'string', 'max:100'],
            'tampil_di_landing' => ['sometimes', 'boolean'],
            'foto' => ['nullable', ...MediaService::aturanGambar()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['current_password.required' => 'Masukkan password Anda untuk mengganti email akun ini.'];
    }

    private function gantiEmailSendiri(?User $akun): bool
    {
        return $akun !== null && $akun->is($this->user()) && $this->input('email') !== $akun->email;
    }

    public function foto(): ?UploadedFile
    {
        $file = $this->validated('foto');

        return $file instanceof UploadedFile ? $file : null;
    }
}
