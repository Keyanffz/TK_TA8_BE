<?php

namespace App\Http\Requests\Pengumuman;

use App\Enums\LevelIzin;
use App\Enums\ModulIzin;
use App\Enums\TargetPengumuman;
use App\Http\Requests\Concerns\MembatasiDaftarIsian;
use App\Http\Requests\Murid\UbahStatusMassalRequest;
use App\Models\Kelas;
use App\Models\Murid;
use App\Models\User;
use App\Services\MediaService;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use LogicException;

/**
 * `POST /pengumuman` dan `PUT /pengumuman/{id}` (B6.10). Kepala Sekolah dan pemegang izin kelola pengumuman bebas
 * memilih target; guru lain hanya `kelas` (kelas yang dia ampu) atau `murid` (murid di kelasnya). `is_publik` hanya
 * untuk target `semua`. `publish: false` menyimpan sebagai draft. Body boleh JSON, atau multipart kalau membawa
 * `lampiran`; `hapus_lampiran` hanya berpengaruh di `PUT`.
 */
class SimpanPengumumanRequest extends FormRequest
{
    use MembatasiDaftarIsian;

    private const MAKSIMAL_KELAS = 50;

    private const TARGET_GURU = [TargetPengumuman::Kelas, TargetPengumuman::Murid];

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $target = $this->targetTerbatas() ? Rule::enum(TargetPengumuman::class)->only(self::TARGET_GURU) : Rule::enum(TargetPengumuman::class);

        return [
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string', 'max:50000'],
            'target' => ['required', $target],
            'kelas_ids' => ['required_if:target,'.TargetPengumuman::Kelas->value, 'prohibited_unless:target,'.TargetPengumuman::Kelas->value, 'array', 'max:'.self::MAKSIMAL_KELAS],
            'kelas_ids.*' => ['bail', 'integer', 'distinct', 'exists:kelas,id', $this->kelasDiampu(...)],
            'murid_ids' => ['required_if:target,'.TargetPengumuman::Murid->value, 'prohibited_unless:target,'.TargetPengumuman::Murid->value, 'array', 'max:'.UbahStatusMassalRequest::MAKSIMAL_MURID],
            'murid_ids.*' => ['bail', 'integer', 'distinct', 'exists:murid,id', $this->muridDiKelasnya(...)],
            'is_publik' => ['sometimes', 'boolean', $this->publikHanyaUntukSemua(...)],
            'is_pinned' => ['sometimes', 'boolean'],
            'publish' => ['required', 'boolean'],
            /** Satu file PDF atau gambar, maksimal 5 MB. Di `PUT`, menggantikan lampiran lama. */
            'lampiran' => ['nullable', ...MediaService::aturanDokumen(), Rule::prohibitedIf(fn (): bool => $this->boolean('hapus_lampiran'))],
            /** `true` menghapus lampiran yang ada. Tidak boleh bersama `lampiran`. */
            'hapus_lampiran' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'target.enum' => $this->targetTerbatas()
                ? 'Guru hanya dapat membuat pengumuman untuk kelas yang diampu atau murid di kelasnya.'
                : 'Target pengumuman tidak dikenal.',
            'kelas_ids.required_if' => 'Pilih minimal satu kelas.',
            'murid_ids.required_if' => 'Pilih minimal satu murid.',
            'kelas_ids.prohibited_unless' => 'Daftar kelas hanya diisi untuk target kelas.',
            'murid_ids.prohibited_unless' => 'Daftar murid hanya diisi untuk target murid.',
            'lampiran.mimes' => 'Lampiran harus berupa PDF atau gambar (JPG, PNG, WebP).',
            'lampiran.max' => 'Ukuran lampiran maksimal 5 MB.',
            'lampiran.prohibited' => 'Pilih salah satu: ganti lampiran atau hapus lampiran.',
        ];
    }

    public function lampiran(): ?UploadedFile
    {
        $file = $this->validated('lampiran');

        return $file instanceof UploadedFile ? $file : null;
    }

    public function hapusLampiran(): bool
    {
        return $this->boolean('hapus_lampiran');
    }

    /**
     * @return array<string, mixed>
     */
    public function dataPengumuman(): array
    {
        return collect($this->validated())->only(['judul', 'isi', 'target', 'is_publik', 'is_pinned'])->all();
    }

    public function target(): TargetPengumuman
    {
        return $this->enum('target', TargetPengumuman::class) ?? throw new LogicException('Target sudah divalidasi wajib ada.');
    }

    /**
     * @return list<int>
     */
    public function kelasIds(): array
    {
        return array_map(intval(...), $this->validated('kelas_ids', []));
    }

    /**
     * @return list<int>
     */
    public function muridIds(): array
    {
        return array_map(intval(...), $this->validated('murid_ids', []));
    }

    /**
     * Guru tanpa izin kelola pengumuman hanya boleh menyasar kelas yang diampu dan murid di kelasnya.
     */
    private function targetTerbatas(): bool
    {
        $user = $this->user();

        return $user instanceof User && ! $user->punyaIzin(ModulIzin::Pengumuman, LevelIzin::Kelola);
    }

    private function kelasDiampu(string $attribute, mixed $value, Closure $fail): void
    {
        $user = $this->user();

        if ($this->targetTerbatas() && $user instanceof User && ! Kelas::query()->diampuOleh($user)->whereKey($value)->exists()) {
            $fail('Anda hanya dapat memilih kelas yang Anda ampu.');
        }
    }

    private function muridDiKelasnya(string $attribute, mixed $value, Closure $fail): void
    {
        $user = $this->user();

        if ($this->targetTerbatas() && $user instanceof User && ! Murid::query()->visibleTo($user)->whereKey($value)->exists()) {
            $fail('Anda hanya dapat memilih murid di kelas yang Anda ampu.');
        }
    }

    private function publikHanyaUntukSemua(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->boolean('is_publik') && $this->input('target') !== TargetPengumuman::Semua->value) {
            $fail('Hanya pengumuman untuk semua yang dapat ditampilkan di website.');
        }
    }
}
