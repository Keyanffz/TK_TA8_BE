<?php

namespace App\Http\Requests\Wali;

use Illuminate\Foundation\Http\FormRequest;

class DaftarkanPerangkatRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return ['fcm_token' => ['required', 'string', 'max:512', 'regex:/^[\w:-]+$/D']];
    }
}
