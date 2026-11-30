<?php

namespace App\Providers;

use App\Http\Requests\Auth\LoginWaliRequest;
use App\Models\User;
use App\Services\MediaService;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Dedoc\Scramble\Scramble;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator as ValidatorLaravel;
use Laravel\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

class AppServiceProvider extends ServiceProvider
{
    private const BATAS_LOGIN_STAFF_PER_AKUN_PER_MENIT = 3;

    private const BATAS_LOGIN_STAFF_PER_IP_PER_MENIT = 10;

    private const BATAS_LOGIN_GOOGLE_PER_IP_PER_MENIT = 10;

    private const BATAS_LOGIN_WALI_PER_AKUN_PER_MENIT = 5;

    private const BATAS_LOGIN_WALI_PER_IP_PER_MENIT = 20;

    private const BATAS_GAGAL_LOGIN_WALI_PER_AKUN_PER_JAM = 10;

    private const BATAS_GAGAL_LOGIN_WALI_PER_AKUN_PER_HARI = 30;

    private const BATAS_TAMBAH_ANAK_PER_MENIT = 5;

    private const BATAS_GAGAL_TAMBAH_ANAK_PER_NIS_PER_HARI = 10;

    private const BATAS_ABSEN_PER_MENIT = 10;

    private const BATAS_API_PER_MENIT = 120;

    private const BATAS_PENDAFTARAN_PUBLIK_PER_JAM = 3;

    private const BATAS_CEK_STATUS_PENDAFTARAN_PER_MENIT = 10;

    private const PANJANG_MINIMAL_PASSWORD = 8;

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        // Bawaan Carbon menulis JSON dalam UTC ("...Z"); kontrak A7 meminta offset +07:00.
        Carbon::serializeUsing(
            fn (CarbonInterface $waktu): string => $waktu->copy()->setTimezone(config('app.timezone'))->toIso8601String(),
        );

        Password::defaults(fn () => Password::min(self::PANJANG_MINIMAL_PASSWORD)->letters()->numbers());

        Sanctum::authenticateAccessTokensUsing(
            fn (PersonalAccessToken $token, bool $sah): bool => $sah
                && ($token->last_used_at ?? $token->created_at)->gt(now()->subMinutes((int) config('sanctum.batas_tidak_dipakai'))),
        );

        // Tanpa ini, Resource yang relasinya di-eager load ditulis `allOf: [$ref, { required: [...] }]`, dan
        // openapi-typescript menerjemahkan bagian kedua menjadi `Record<string, never>` sehingga semua field
        // Resource bertipe never di FE. Field relasi tetap terdokumentasi (opsional) di skema Resource.
        Scramble::configure()->withoutEagerLoadAnalysis();

        $this->daftarkanGate();
        $this->daftarkanRateLimiter();
        $this->daftarkanPesanUnggahanGagal();
    }

    /**
     * Pesan `uploaded` bawaan tidak menyebut sebab. File yang ditolak PHP (melebihi `upload_max_filesize`, terputus,
     * atau gagal ditulis) tidak pernah sampai ke aturan `max` aplikasi, jadi sebabnya dibaca dari kode galat file.
     */
    private function daftarkanPesanUnggahanGagal(): void
    {
        Validator::replacer('uploaded', function (string $pesan, string $atribut, string $aturan, array $parameter, ValidatorLaravel $validator): string {
            $file = Arr::get($validator->getData(), $atribut);

            return str_replace(':sebab', MediaService::sebabGagalUnggah($file instanceof UploadedFile ? $file : null), $pesan);
        });
    }

    private function daftarkanGate(): void
    {
        Gate::define('viewApiDocs', fn (?User $user = null): bool => ! $this->app->isProduction());
    }

    /**
     * Batas B7. Limiter `api` dihitung per user untuk request yang sudah login dan per IP untuk yang belum.
     */
    private function daftarkanRateLimiter(): void
    {
        // Batas per IP mencegah satu sumber mencoba banyak email/NIS berbeda. Batas per IP wali lebih longgar karena
        // banyak wali bisa berbagi satu IP (wifi sekolah, NAT operator seluler), sedangkan staff hanya belasan orang.
        RateLimiter::for('login-staff', fn (Request $request) => [
            Limit::perMinute(self::BATAS_LOGIN_STAFF_PER_AKUN_PER_MENIT)
                ->by('akun:'.Str::lower((string) $request->input('email')).'|'.$request->ip()),
            Limit::perMinute(self::BATAS_LOGIN_STAFF_PER_IP_PER_MENIT)->by('ip:'.$request->ip()),
        ]);

        // Email baru diketahui setelah ID token diverifikasi, jadi login Google hanya bisa dibatasi per IP.
        RateLimiter::for('login-google', fn (Request $request) => Limit::perMinute(self::BATAS_LOGIN_GOOGLE_PER_IP_PER_MENIT)
            ->by('ip:'.$request->ip()));

        // Password awal wali adalah tanggal lahir anak (hanya beberapa ratus kemungkinan), jadi kegagalan juga dihitung
        // per akun tanpa IP. Berganti IP tidak menambah jatah tebakan; hanya respons 422 (NIS atau password salah)
        // yang dihitung, sehingga login yang berhasil tidak mengurangi jatah.
        RateLimiter::for('login-wali', function (Request $request) {
            $akun = LoginWaliRequest::normalkanUsername((string) $request->input('username'));

            return [
                Limit::perMinute(self::BATAS_LOGIN_WALI_PER_AKUN_PER_MENIT)->by('akun:'.$akun.'|'.$request->ip()),
                Limit::perMinute(self::BATAS_LOGIN_WALI_PER_IP_PER_MENIT)->by('ip:'.$request->ip()),
                Limit::perHour(self::BATAS_GAGAL_LOGIN_WALI_PER_AKUN_PER_JAM)->by('gagal-jam:'.$akun)->after(self::gagal(...)),
                Limit::perDay(self::BATAS_GAGAL_LOGIN_WALI_PER_AKUN_PER_HARI)->by('gagal-hari:'.$akun)->after(self::gagal(...)),
            ];
        });

        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(self::BATAS_API_PER_MENIT)
            ->by($request->user() === null ? 'ip:'.$request->ip() : 'user:'.$request->user()->getAuthIdentifier()));

        RateLimiter::for('pendaftaran-publik', fn (Request $request) => Limit::perHour(self::BATAS_PENDAFTARAN_PUBLIK_PER_JAM)
            ->by((string) $request->ip()));

        // Kode pendaftaran berurutan dan tanggal lahir anak hanya berkisar satu-dua tahun, jadi percobaan dibatasi.
        RateLimiter::for('status-pendaftaran', fn (Request $request) => Limit::perMinute(self::BATAS_CEK_STATUS_PENDAFTARAN_PER_MENIT)
            ->by((string) $request->ip()));

        RateLimiter::for('absen', fn (Request $request) => Limit::perMinute(self::BATAS_ABSEN_PER_MENIT)
            ->by((string) $request->user()?->getAuthIdentifier()));

        // Batas per NIS mencegah tanggal lahir satu anak ditebak bergantian dari banyak akun wali.
        RateLimiter::for('tambah-anak', fn (Request $request) => [
            Limit::perMinute(self::BATAS_TAMBAH_ANAK_PER_MENIT)->by('user:'.$request->user()?->getAuthIdentifier()),
            Limit::perDay(self::BATAS_GAGAL_TAMBAH_ANAK_PER_NIS_PER_HARI)
                ->by('gagal-nis:'.LoginWaliRequest::normalkanUsername((string) $request->input('nis')))->after(self::gagal(...)),
        ]);
    }

    private static function gagal(Response $response): bool
    {
        return $response->getStatusCode() === Response::HTTP_UNPROCESSABLE_ENTITY;
    }
}
