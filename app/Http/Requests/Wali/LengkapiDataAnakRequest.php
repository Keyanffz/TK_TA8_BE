<?php

namespace App\Http\Requests\Wali;

use App\Http\Requests\Concerns\MembatasiDaftarIsian;
use App\Models\User;
use App\Support\FormulirMurid;
use Illuminate\Foundation\Http\FormRequest;

/**
 * `PATCH /wali/anak/{id}`: isian formulir yang masih kosong. Isian yang sudah terisi tidak bisa diubah wali; nilai
 * lain untuk isian itu ditolak di `MuridService::lengkapi()`.
 */
class LengkapiDataAnakRequest extends FormRequest
{
    use MembatasiDaftarIsian;

    /**
     * Anak orang lain dibalas 404 sebelum isiannya diperiksa.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->profilWaliMurid()->murid()->findOrFail((int) $this->route('id'))->exists;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            // Pemakaian NIK oleh murid lain diperiksa paling akhir di `MuridService::lengkapi()`.
            'nik' => ['nullable', 'digits:16'],
            'anak_ke' => ['nullable', 'integer', 'min:1', 'max:20'],
            ...FormulirMurid::aturanAnak(),
            ...FormulirMurid::aturanOrangTua(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return FormulirMurid::atribut();
    }
}
