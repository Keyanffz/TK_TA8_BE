<?php

namespace App\Http\Requests\Murid;

use App\Enums\Hubungan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * `POST /murid/{id}/wali`: akun wali yang sudah ada dan hubungannya dengan murid.
 */
class TautkanWaliRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'wali_murid_id' => ['required', 'integer', Rule::exists('wali_murid', 'id')],
            'hubungan' => ['required', Rule::enum(Hubungan::class)],
        ];
    }

    public function hubungan(): Hubungan
    {
        return Hubungan::from($this->string('hubungan')->toString());
    }
}
