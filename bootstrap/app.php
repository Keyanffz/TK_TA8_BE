<?php

use App\Exceptions\AksesAkunDitolakException;
use App\Exceptions\ApiExceptionRenderer;
use App\Exceptions\BusinessRuleException;
use App\Exceptions\IzinKurangException;
use App\Http\Middleware\BatasiPercobaan;
use App\Http\Middleware\EnsureAccountActive;
use App\Http\Middleware\EnsureIzin;
use App\Http\Middleware\EnsurePasswordDiganti;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\ForceJsonResponse;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Psr\Log\LogLevel;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        apiPrefix: 'api/v1',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [ForceJsonResponse::class]);

        $middleware->alias([
            'akun.aktif' => EnsureAccountActive::class,
            'password.diganti' => EnsurePasswordDiganti::class,
            'role' => EnsureRole::class,
            'izin' => EnsureIzin::class,
            'throttle' => BatasiPercobaan::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Penolakan yang memang bagian dari aturan bukan gangguan server; di level error, satu akun bisa membanjiri log.
        foreach ([BusinessRuleException::class, IzinKurangException::class, AksesAkunDitolakException::class] as $penolakan) {
            $exceptions->level($penolakan, LogLevel::INFO);
        }

        $exceptions->render(new ApiExceptionRenderer);
    })->create();
