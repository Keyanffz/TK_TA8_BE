<?php

namespace App\Http\Requests\Kelas;

use App\Http\Requests\Concerns\MembatasiDaftarIsian;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TempatkanMuridRequest extends FormRequest
{
    use MembatasiDaftarIsian;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'murid_ids' => ['required', 'array', 'min:1', 'max:'.SimpanKelasRequest::KAPASITAS_MAKSIMAL],
            'murid_ids.*' => ['bail', 'integer', 'distinct', Rule::exists('murid', 'id')->withoutTrashed()],
        ];
    }

    /**
     * @return list<int>
     */
    public function muridIds(): array
    {
        return array_values(array_map('intval', (array) $this->input('murid_ids')));
    }
}
