<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\DaftarkanPerangkatRequest;
use App\Models\User;
use App\Services\AuthService;
use App\Support\ApiResponse;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;

class PerangkatController extends Controller
{
    /**
     * Mendaftarkan HP yang sedang dipakai untuk menerima push. Dikirim aplikasi setelah masuk dan setiap token FCM-nya
     * berganti. Pendaftarannya berlaku selama login itu berlaku, dan token FCM yang sama dilepas dari login lain.
     *
     * `PUT /perangkat` untuk semua role. `PUT /wali/perangkat` sama persis dan tetap ada untuk aplikasi 1.0.2.
     */
    public function __invoke(DaftarkanPerangkatRequest $request, #[CurrentUser] User $user, AuthService $service): JsonResponse
    {
        $service->daftarkanPerangkat($user, $request->string('fcm_token')->toString());

        return ApiResponse::success(null, 'HP ini akan menerima notifikasi.');
    }
}
