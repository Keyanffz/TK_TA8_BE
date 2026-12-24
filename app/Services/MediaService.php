<?php

namespace App\Services;

use App\Rules\BatasPiksel;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\ImageManager;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Penyimpanan file dan URL-nya (B5). File private (foto anak, bukti bayar, lampiran pengumuman) disajikan lewat
 * signed URL `GET /media/{token}` yang berisi path terenkripsi, bukan path mentah.
 */
class MediaService
{
    public const DISK_PRIVAT = 'local';

    public const DISK_PUBLIK = 'public';

    public const MENIT_BERLAKU_URL_PRIVAT = 30;

    /** Batas per file B5: 5 MB. */
    public const UKURAN_MAKSIMAL_KB = 5 * 1024;

    public const EKSTENSI_GAMBAR = ['jpg', 'jpeg', 'png', 'webp'];

    /** Lampiran pengumuman boleh berupa gambar atau PDF (B5). */
    public const EKSTENSI_DOKUMEN = [...self::EKSTENSI_GAMBAR, 'pdf'];

    private const LEBAR_MAKSIMAL_GAMBAR = 1600;

    private const KUALITAS_JPEG = 80;

    private const BYTE_PER_MB = 1024 * 1024;

    /**
     * Pengisi `:sebab` di pesan `uploaded` menurut kode galat unggahan PHP. File itu ditolak PHP sebelum validasi
     * aplikasi berjalan, jadi batas yang disebut adalah batas server (`upload_max_filesize` dan `post_max_size`
     * di `php.ini`), bukan batas 5 MB di B5.
     */
    public static function sebabGagalUnggah(?UploadedFile $file): string
    {
        return match ($file?->getError()) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'karena ukurannya lebih dari '.self::formatUkuran(UploadedFile::getMaxFilesize()).'. Pilih file yang lebih kecil.',
            UPLOAD_ERR_PARTIAL => 'karena sambungan terputus. Periksa sambungan internet, lalu coba lagi.',
            default => 'karena ada gangguan di server sekolah. Coba unggah ulang beberapa saat lagi.',
        };
    }

    /**
     * Aturan validasi unggahan gambar (B5), dipakai semua FormRequest yang menerima gambar.
     *
     * @return list<string|BatasPiksel>
     */
    public static function aturanGambar(int $maksimalKb = self::UKURAN_MAKSIMAL_KB): array
    {
        return ['image', 'mimes:'.implode(',', self::EKSTENSI_GAMBAR), "max:{$maksimalKb}", new BatasPiksel];
    }

    /**
     * @return list<string|BatasPiksel>
     */
    public static function aturanDokumen(): array
    {
        return ['file', 'mimes:'.implode(',', self::EKSTENSI_DOKUMEN), 'max:'.self::UKURAN_MAKSIMAL_KB, new BatasPiksel];
    }

    /**
     * Gambar diproses seperti `simpanGambar()`; PDF disimpan apa adanya dengan nama acak.
     */
    public function simpanDokumen(UploadedFile $file, string $disk, string $folder): string
    {
        if ($file->getMimeType() !== 'application/pdf') {
            return $this->simpanGambar($file, $disk, $folder);
        }

        return (string) Storage::disk($disk)->putFileAs($folder, $file, Str::uuid().'.pdf');
    }

    /**
     * Gambar diperkecil ke lebar maksimal 1600 px, diputar sesuai EXIF, disimpan sebagai JPEG kualitas 80
     * dengan nama acak. Metadata EXIF (termasuk lokasi GPS) dibuang karena sebagian besar foto berisi anak.
     */
    public function simpanGambar(UploadedFile $file, string $disk, string $folder): string
    {
        $gambar = ImageManager::usingDriver(Driver::class, strip: true)
            ->decodePath((string) $file->getRealPath())
            ->scaleDown(width: self::LEBAR_MAKSIMAL_GAMBAR)
            ->encode(new JpegEncoder(self::KUALITAS_JPEG));

        $path = $folder.'/'.Str::uuid().'.jpg';
        Storage::disk($disk)->put($path, (string) $gambar);

        return $path;
    }

    /**
     * Menyimpan gambar lalu menjalankan `$simpan` dengan path-nya (null kalau tidak ada gambar). Kalau `$simpan` gagal,
     * file yang baru disimpan dihapus lagi supaya tidak ada foto tanpa pemilik.
     *
     * @template THasil
     *
     * @param  callable(?string): THasil  $simpan
     * @return THasil
     */
    public function denganGambar(?UploadedFile $file, string $disk, string $folder, callable $simpan): mixed
    {
        $path = $file === null ? null : $this->simpanGambar($file, $disk, $folder);

        try {
            return $simpan($path);
        } catch (Throwable $e) {
            $this->hapus($path, $disk);

            throw $e;
        }
    }

    public function hapus(?string $path, string $disk): void
    {
        if ($path !== null) {
            Storage::disk($disk)->delete($path);
        }
    }

    public function urlPublik(?string $path): ?string
    {
        return $path === null ? null : Storage::disk(self::DISK_PUBLIK)->url($path);
    }

    /**
     * Signature dihitung dari path relatif supaya URL tetap valid di balik proxy/HTTPS terminator
     * yang mengubah skema atau host.
     */
    public function urlPrivat(?string $path): ?string
    {
        if ($path === null) {
            return null;
        }

        $token = strtr(rtrim(Crypt::encryptString($path), '='), '+/', '-_');

        return url(URL::temporarySignedRoute(
            'media',
            now()->addMinutes(self::MENIT_BERLAKU_URL_PRIVAT),
            ['token' => $token],
            absolute: false,
        ));
    }

    public function respons(string $token): ?StreamedResponse
    {
        try {
            $path = Crypt::decryptString(strtr($token, '-_', '+/'));
        } catch (DecryptException) {
            return null;
        }

        return $this->responsPrivat($path);
    }

    /**
     * Menyajikan file private langsung, untuk endpoint yang memeriksa hak akses sendiri
     * (misalnya `GET /pembayaran/{id}/bukti`). `$nama` menjadi nama file saat diunduh; tanpa `$nama`, nama acak
     * di disk yang dipakai. Null kalau file tidak ada.
     */
    public function responsPrivat(string $path, ?string $nama = null): ?StreamedResponse
    {
        if (! Storage::disk(self::DISK_PRIVAT)->exists($path)) {
            return null;
        }

        return Storage::disk(self::DISK_PRIVAT)->response($path, $nama, [
            'Cache-Control' => 'private, max-age='.(self::MENIT_BERLAKU_URL_PRIVAT * 60),
        ]);
    }

    /** 2097152 → "2 MB", 1572864 → "1,5 MB". */
    private static function formatUkuran(int|float $byte): string
    {
        if ($byte < self::BYTE_PER_MB) {
            return max(1, (int) round($byte / 1024)).' KB';
        }

        $megabyte = round($byte / self::BYTE_PER_MB, 1);

        return number_format($megabyte, floor($megabyte) === $megabyte ? 0 : 1, ',', '.').' MB';
    }
}
