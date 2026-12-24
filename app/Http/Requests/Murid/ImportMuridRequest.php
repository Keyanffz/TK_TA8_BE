<?php

namespace App\Http\Requests\Murid;

use App\Enums\Agama;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use LogicException;

/**
 * `POST /murid/import/pratinjau` dan `POST /murid/import` (multipart): file .xlsx atau .csv dari template, maksimal
 * 2 MB. CSV boleh memakai pemisah koma atau titik koma. `agama` dan `tanggal_masuk` opsional: nilai bawaan untuk baris
 * yang kolomnya kosong.
 */
class ImportMuridRequest extends FormRequest
{
    private const UKURAN_MAKSIMAL_KB = 2048;

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:'.self::UKURAN_MAKSIMAL_KB, 'mimes:xlsx,csv,txt', 'extensions:xlsx,csv'],
            /** Agama untuk baris yang kolom agamanya kosong. */
            'agama' => ['nullable', Rule::enum(Agama::class)],
            /** Tanggal masuk (YYYY-MM-DD) untuk baris yang kolom tanggal masuknya kosong. */
            'tanggal_masuk' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.mimes' => 'File harus berformat .xlsx atau .csv.',
            'file.extensions' => 'File harus berformat .xlsx atau .csv.',
            'file.max' => 'Ukuran file maksimal 2 MB. Bagi data menjadi beberapa file.',
            'agama.'.Enum::class => 'Agama bawaan harus salah satu dari: '.implode(', ', array_column(Agama::cases(), 'value')).'.',
            'tanggal_masuk.date_format' => 'Tanggal masuk bawaan harus berformat YYYY-MM-DD, misalnya 2025-07-14.',
            'tanggal_masuk.before_or_equal' => 'Tanggal masuk bawaan tidak boleh setelah hari ini.',
        ];
    }

    /**
     * @return array{agama: string|null, tanggal_masuk: string|null}
     */
    public function bawaan(): array
    {
        return [
            'agama' => $this->filled('agama') ? $this->string('agama')->toString() : null,
            'tanggal_masuk' => $this->filled('tanggal_masuk') ? $this->string('tanggal_masuk')->toString() : null,
        ];
    }

    public function berkas(): UploadedFile
    {
        $file = $this->validated('file');

        return $file instanceof UploadedFile ? $file : throw new LogicException('File sudah divalidasi wajib ada.');
    }
}
