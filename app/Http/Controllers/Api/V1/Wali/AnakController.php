<?php

namespace App\Http\Controllers\Api\V1\Wali;

use App\Http\Controllers\Controller;
use App\Http\Requests\Wali\LengkapiDataAnakRequest;
use App\Http\Requests\Wali\TambahAnakRequest;
use App\Http\Resources\AnakWaliResource;
use App\Http\Resources\MuridDetailResource;
use App\Models\User;
use App\Services\MuridService;
use App\Services\WaliMuridService;
use App\Support\ApiResponse;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;

class AnakController extends Controller
{
    /**
     * Anak yang tertaut ke akun wali murid yang sedang login.
     */
    public function index(#[CurrentUser] User $user): JsonResponse
    {
        $anak = $user->profilWaliMurid()->murid()->with('kelasAktif')->orderBy('nama_panggilan')->get();

        return ApiResponse::success(AnakWaliResource::collection($anak));
    }

    /**
     * Menambahkan kakak/adik ke akun wali yang sedang login dengan NIS dan tanggal lahir anak.
     *
     * Dibatasi 5 percobaan per menit dan 20 kegagalan per hari per akun, serta 10 kegagalan per hari per NIS. NIS atau
     * tanggal lahir yang tidak cocok, dan anak yang akun walinya sudah pernah dipakai atau tautannya pernah diatur Kepala
     * Sekolah, dibalas 422 `VALIDATION_ERROR` di `nis` dengan pesan yang sama: hanya Kepala Sekolah yang bisa menautkan
     * anak seperti itu. Anak yang sudah tertaut ke akun ini atau tidak aktif dibalas 422 `BUSINESS_RULE`. Akun wali
     * otomatis anak itu yang belum pernah dipakai dinonaktifkan dan tautannya dilepas.
     */
    public function tambah(TambahAnakRequest $request, #[CurrentUser] User $user, WaliMuridService $service): JsonResponse
    {
        $wali = $user->profilWaliMurid()->setRelation('user', $user);
        $murid = $service->tambahAnak($wali, $request->string('nis')->toString(), $request->tanggalLahir(), $request->hubungan());
        $anak = $wali->murid()->with('kelasAktif')->findOrFail($murid->id);

        return ApiResponse::success(new AnakWaliResource($anak), "{$anak->nama_panggilan} berhasil ditambahkan ke akun Anda.");
    }

    /**
     * Wali melengkapi isian formulir data anaknya yang masih kosong, termasuk NIK. Isian yang sudah terisi tidak bisa
     * diubah: nilai lain untuk isian itu dibalas 422 `VALIDATION_ERROR` di field tersebut, dan perubahan dilakukan
     * lewat sekolah. Anak yang tidak tertaut ke akun ini dibalas 404 sebelum isiannya diperiksa. NIK yang ditolak dibatasi
     * 10 kali per hari per akun.
     */
    public function lengkapi(LengkapiDataAnakRequest $request, int $id, #[CurrentUser] User $user, MuridService $service): JsonResponse
    {
        $murid = $service->lengkapi($user->profilWaliMurid()->murid()->findOrFail($id), $request->validated(), $user);

        return ApiResponse::success(new MuridDetailResource($murid->muatDetail()), "Data {$murid->nama_panggilan} tersimpan.");
    }
}
