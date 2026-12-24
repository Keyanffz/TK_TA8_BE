<?php

namespace App\Http\Controllers\Api\V1\Absensi;

use App\Enums\JenisAbsensi;
use App\Enums\LevelIzin;
use App\Enums\ModulIzin;
use App\Exports\RekapAbsensiExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Absensi\AbsenRequest;
use App\Http\Requests\Absensi\BulanAbsensiRequest;
use App\Http\Requests\Absensi\EksporRekapAbsensiRequest;
use App\Http\Requests\Absensi\HarianAbsensiRequest;
use App\Http\Requests\Absensi\KoreksiAbsensiBaruRequest;
use App\Http\Requests\Absensi\KoreksiAbsensiRequest;
use App\Http\Requests\Absensi\RiwayatAbsensiRequest;
use App\Http\Resources\AbsensiResource;
use App\Http\Resources\AksesAbsenSusulanResource;
use App\Models\Absensi;
use App\Models\AksesAbsenSusulan;
use App\Models\User;
use App\Services\AbsensiService;
use App\Services\AbsenSusulanService;
use App\Services\MediaService;
use App\Services\RekapAbsensiService;
use App\Support\ApiResponse;
use App\Support\Jangkauan;
use Dedoc\Scramble\Attributes\Response;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response as HttpResponse;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AbsensiController extends Controller
{
    public function __construct(private readonly AbsensiService $absensiService) {}

    /**
     * Status absensi hari ini untuk pengguna yang login: apakah hari kerja, jam tiap jenis absen hari ini (jam khusus
     * hari itu kalau ada, selain itu jam bawaan) dan apakah sedang terbuka menurut jam server, absensi yang sudah
     * tercatat, serta lokasi dan radius sekolah untuk menampilkan jarak di FE. `hari_kerja` false kalau hari itu di
     * luar hari kerja atau termasuk tanggal libur. Sebelum `tanggal_mulai`, `terbuka` selalu false.
     * `pulang.boleh_lebih_awal` true kalau absen pulang sekarang akan diterima sebagai pulang lebih awal (dengan
     * keterangan): hari kerja, tidak sebelum `tanggal_mulai`, jam pulang hari ini belum buka, absen masuk hari ini
     * hadir atau terlambat, dan belum absen pulang. `susulan` berisi akses absen susulan milik pengguna yang belum
     * dipakai dan belum kedaluwarsa, urut tanggal.
     *
     * @response array{
     *     success: true,
     *     message: string,
     *     data: array{
     *         tanggal: string,
     *         waktu_server: string,
     *         hari_kerja: bool,
     *         tanggal_libur: bool,
     *         tanggal_mulai: string|null,
     *         lokasi: array{latitude: float, longitude: float}|null,
     *         radius_meter: int,
     *         batas_akurasi_meter: int,
     *         masuk: array{buka: string, batas_terlambat: string, tutup: string, terbuka: bool, absensi: AbsensiResource|null},
     *         pulang: array{buka: string, tutup: string, terbuka: bool, absensi: AbsensiResource|null, boleh_lebih_awal: bool},
     *         susulan: list<AksesAbsenSusulanResource>
     *     },
     *     meta: null
     * }
     */
    public function hariIni(#[CurrentUser] User $user): JsonResponse
    {
        $sekarang = now();
        $aturan = $this->absensiService->aturan();
        $tercatat = $this->absensiService->absensiTanggal($user, $sekarang);
        $libur = $aturan->tanggalLibur($sekarang);
        $hariKerja = $aturan->hariKerja($sekarang) && ! $libur;
        $berlaku = $hariKerja && $aturan->sudahMulai($sekarang);
        $jenis = fn (JenisAbsensi $jenis): array => [
            'terbuka' => $berlaku && $aturan->jendelaTerbuka($jenis, $sekarang),
            'absensi' => $tercatat->has($jenis->value) ? new AbsensiResource($tercatat->get($jenis->value)) : null,
        ];

        return ApiResponse::success([
            'tanggal' => $sekarang->toDateString(),
            'waktu_server' => $sekarang->toIso8601String(),
            'hari_kerja' => $hariKerja,
            'tanggal_libur' => $libur,
            'tanggal_mulai' => $aturan->tanggalMulai,
            'lokasi' => $aturan->lokasi,
            'radius_meter' => $aturan->radiusMeter,
            'batas_akurasi_meter' => $aturan->batasAkurasiMeter,
            'masuk' => [...$aturan->jamMasuk($sekarang), ...$jenis(JenisAbsensi::Masuk)],
            'pulang' => [
                ...$aturan->jamPulang($sekarang),
                ...$jenis(JenisAbsensi::Pulang),
                'boleh_lebih_awal' => $berlaku && $aturan->belumBuka(JenisAbsensi::Pulang, $sekarang)
                    && $tercatat->get(JenisAbsensi::Masuk->value)?->status?->perluAbsenPulang() === true
                    && ! $tercatat->has(JenisAbsensi::Pulang->value),
            ],
            'susulan' => AksesAbsenSusulanResource::collection(
                AksesAbsenSusulan::query()->aktif()->with('pemberi')->where('user_id', $user->id)->orderBy('tanggal')->orderBy('jenis')->get(),
            ),
        ]);
    }

    /**
     * Absen masuk atau pulang (`multipart/form-data`). Ditolak 422 `BUSINESS_RULE` dengan pesan yang
     * menjelaskan sebabnya: sebelum tanggal mulai absensi, bukan hari kerja, tanggal libur, di luar jam, sudah absen jenis itu hari ini, absen
     * pulang tanpa absen masuk hadir atau terlambat, akurasi lokasi melebihi batas, atau di luar radius sekolah. Status absen masuk
     * `hadir` atau `terlambat` ditentukan dari jam server. Absen masuk dengan `status` `izin` atau `sakit` tidak butuh
     * lokasi, tetapi butuh `keterangan` dan foto; hari itu tidak ada absen pulang. Absen pulang sebelum jam pulang
     * buka diterima sebagai pulang lebih awal (`pulang_awal` true) kalau `keterangan` diisi, tanpa persetujuan.
     * Dibatasi 10 kali per menit per pengguna.
     */
    public function store(AbsenRequest $request, #[CurrentUser] User $user): JsonResponse
    {
        $absensi = $this->absensiService->absen(
            $user,
            $request->jenis(),
            $request->berhalangan(),
            $request->posisi(),
            $request->keterangan(),
            $request->foto(),
        );

        return ApiResponse::success(
            new AbsensiResource($absensi),
            "{$absensi->namaAbsen()} tercatat pukul {$absensi->waktu?->format('H:i')}.",
            status: 201,
        );
    }

    /**
     * Riwayat absensi satu peserta dalam 1–3 bulan (`jumlah_bulan` bulan yang berakhir di `bulan`), terbaru dulu,
     * tanpa paginasi. Guru hanya melihat riwayatnya sendiri; Kepala Sekolah dan pemegang izin lihat laporan absensi
     * bisa membuka riwayat peserta lain lewat `user_id`.
     */
    public function index(RiwayatAbsensiRequest $request, #[CurrentUser] User $user): JsonResponse
    {
        $userId = $request->userId() ?? $user->id;

        if ($userId !== $user->id) {
            $user->pastikanIzin(ModulIzin::LaporanAbsensi, LevelIzin::Lihat);
        }

        [$awal, $akhir] = $request->rentang();
        $absensi = Absensi::query()->with('pengoreksi')
            ->where('user_id', $userId)
            ->whereDate('tanggal', '>=', $awal->toDateString())
            ->whereDate('tanggal', '<=', $akhir->toDateString())
            ->orderByDesc('tanggal')
            ->orderBy('jenis')
            ->get();

        return ApiResponse::success(AbsensiResource::collection($absensi));
    }

    /**
     * Foto absensi. Hanya pemilik absensi, Kepala Sekolah, dan pemegang izin lihat laporan absensi; guru lain dibalas
     * 404. Absensi tanpa foto
     * (tidak hadir, atau foto sudah melewati masa simpan) juga 404.
     */
    #[Response(200, 'Foto absensi (JPEG)', mediaType: 'image/jpeg', type: 'string', format: 'binary')]
    public function foto(int $id, MediaService $media): StreamedResponse
    {
        $absensi = Absensi::query()->findOrFail($id);
        Jangkauan::pastikanTerlihat($absensi);

        return ($absensi->foto_path === null ? null : $media->responsPrivat($absensi->foto_path)) ?? abort(404);
    }

    /**
     * Mengoreksi status absen masuk dengan catatan wajib dan lampiran opsional (foto atau PDF, multipart). Lampiran
     * baru menggantikan lampiran lama. Pengoreksi dan waktunya tersimpan di absensi itu. Koreksi menjadi izin, sakit, atau
     * tidak hadir menghapus absen pulang yang sudah tercatat di tanggal itu. Pemegang izin kelola laporan
     * absensi tidak bisa mengoreksi absensinya sendiri (422 `BUSINESS_RULE`).
     */
    public function koreksi(KoreksiAbsensiRequest $request, int $id, #[CurrentUser] User $user): JsonResponse
    {
        $hasil = $this->absensiService->koreksi(Absensi::query()->findOrFail($id), $request->status(), $request->catatan(), $user, $request->lampiran());
        $pesan = "Status absensi dikoreksi menjadi {$request->status()->label()}.";

        return ApiResponse::success(new AbsensiResource($hasil['absensi']), $hasil['pulang_dihapus'] ? "{$pesan} Absen pulang tanggal itu dihapus." : $pesan);
    }

    /**
     * Mencatat absen masuk atau pulang (`jenis`, bawaan `masuk`) untuk peserta yang belum punya absen jenis itu pada
     * tanggal tersebut, misalnya guru lupa absen padahal masuk atau lupa absen pulang. Catatan wajib, lampiran (foto
     * atau PDF, multipart) opsional; `status` wajib
     * untuk absen masuk dan tidak boleh dikirim untuk absen pulang; waktu, lokasi, dan foto kosong. Ditolak 422
     * `BUSINESS_RULE` kalau akun bukan peserta absensi, tanggal setelah hari ini atau sebelum tanggal mulai absensi,
     * bukan hari kerja, tanggal libur, absen jenis itu sudah ada (absen masuk dikoreksi lewat
     * `PATCH /absensi/{id}/koreksi`), untuk absen pulang belum ada absen masuk hadir atau terlambat, atau guru
     * mencatat absensinya sendiri.
     */
    public function koreksiBaru(KoreksiAbsensiBaruRequest $request, #[CurrentUser] User $user): JsonResponse
    {
        $absensi = $this->absensiService->koreksiBaru($request->integer('user_id'), $request->tanggal(), $request->jenis(), $request->status(), $request->catatan(), $user, $request->lampiran());

        return ApiResponse::success(
            new AbsensiResource($absensi),
            "Absen {$absensi->jenis->value} dicatat".($absensi->status === null ? '.' : " dengan status {$absensi->status->label()}."),
            status: 201,
        );
    }

    /**
     * Absen masuk dan pulang semua peserta pada satu tanggal (bawaan hari ini), urut nama. Pesertanya sama dengan
     * rekap: guru dan Kepala Sekolah yang aktif, ditambah akun nonaktif yang punya absensi di tanggal itu.
     * `hari_kerja`, `tanggal_libur`, dan `tanggal_mulai` sama artinya dengan di `GET /absensi/hari-ini`.
     * `akses_susulan` berisi akses absen susulan peserta untuk tanggal itu, termasuk yang sudah dipakai atau kedaluwarsa.
     * `bisa_beri_susulan` true kalau tanggal itu hari ini atau hari kerja terakhir sebelumnya dan bukan hari libur, yaitu
     * tanggal yang bisa diberi akses absen susulan.
     *
     * @response array{
     *     success: true,
     *     message: string,
     *     data: array{
     *         tanggal: string,
     *         hari_kerja: bool,
     *         tanggal_libur: bool,
     *         tanggal_mulai: string|null,
     *         bisa_beri_susulan: bool,
     *         peserta: list<array{
     *             user: array{id: int, nama: string, jabatan: string|null},
     *             masuk: AbsensiResource|null,
     *             pulang: AbsensiResource|null,
     *             akses_susulan: list<AksesAbsenSusulanResource>
     *         }>
     *     },
     *     meta: null
     * }
     */
    public function harian(HarianAbsensiRequest $request, RekapAbsensiService $rekap, AbsenSusulanService $susulan): JsonResponse
    {
        $tanggal = $request->tanggal();
        $aturan = $this->absensiService->aturan();
        $libur = $aturan->tanggalLibur($tanggal);
        $resource = fn (?Absensi $absensi): ?AbsensiResource => $absensi === null ? null : new AbsensiResource($absensi);

        return ApiResponse::success([
            'tanggal' => $tanggal->toDateString(),
            'hari_kerja' => $aturan->hariKerja($tanggal) && ! $libur,
            'tanggal_libur' => $libur,
            'tanggal_mulai' => $aturan->tanggalMulai,
            'bisa_beri_susulan' => $susulan->tanggalBisaDiberikan($tanggal),
            'peserta' => array_map(fn (array $baris): array => [
                'user' => $baris['user'],
                'masuk' => $resource($baris['masuk']),
                'pulang' => $resource($baris['pulang']),
                'akses_susulan' => AksesAbsenSusulanResource::collection($baris['akses_susulan']),
            ], $rekap->harian($tanggal)),
        ]);
    }

    /**
     * Rekap per peserta untuk 1–3 bulan (`jumlah_bulan` bulan yang berakhir di `bulan`): jumlah hadir, terlambat,
     * izin, sakit, tidak hadir, dan hari yang tidak absen pulang.
     *
     * @response array{
     *     success: true,
     *     message: string,
     *     data: list<array{
     *         user: array{id: int, nama: string, jabatan: string|null},
     *         hadir: int, terlambat: int, izin: int, sakit: int, tidak_hadir: int, tidak_absen_pulang: int
     *     }>,
     *     meta: null
     * }
     */
    public function rekap(BulanAbsensiRequest $request, RekapAbsensiService $rekap): JsonResponse
    {
        return ApiResponse::success($rekap->rekap(...$request->rentang()));
    }

    /**
     * Rekap yang sama dengan `GET /absensi/rekap` sebagai file Excel (`format=xlsx`, bawaan) atau PDF berkop sekolah
     * (`format=pdf`), ditambah absensi harian: jam masuk, jam pulang, status, dan keterangan setiap peserta per hari
     * kerja yang bukan tanggal libur, termasuk yang belum datang, ditambah tanggal lain yang punya absensinya (Excel:
     * sheet Harian; PDF: satu bagian per peserta, mulai halaman baru). Nama file menyebut bulannya, misalnya `rekap-absensi-2026-10.xlsx` atau
     * `rekap-absensi-2026-08-sampai-2026-10.pdf`.
     */
    #[Response(200, 'Rekap absensi (.xlsx)', mediaType: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', type: 'string', format: 'binary')]
    #[Response(200, 'Rekap absensi (.pdf)', mediaType: 'application/pdf', type: 'string', format: 'binary')]
    public function export(EksporRekapAbsensiRequest $request, RekapAbsensiService $rekap): HttpResponse|BinaryFileResponse
    {
        [$awal, $akhir] = $request->rentang();
        $namaFile = RekapAbsensiService::namaFile($awal, $akhir).'.'.$request->formatFile();

        return $request->formatFile() === 'pdf'
            ? $rekap->pdf($awal, $akhir)->download($namaFile)
            : Excel::download(new RekapAbsensiExport($rekap->rekap($awal, $akhir), $rekap->harianPerPeserta($awal, $akhir)), $namaFile);
    }
}
