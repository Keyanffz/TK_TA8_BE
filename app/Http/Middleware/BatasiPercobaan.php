<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Routing\Middleware\ThrottleRequests;

/**
 * `throttle` bawaan menghitung limit `after()` setelah respons keluar, jadi percobaan yang dikirim bersamaan lolos
 * semua sebelum satu pun kegagalannya tercatat. Di sini jatah diambil sebelum permintaan diproses, lalu dikembalikan
 * kalau responsnya ternyata tidak dihitung.
 */
class BatasiPercobaan extends ThrottleRequests
{
    /**
     * @param  array<int, object>  $limits
     */
    protected function handleRequest($request, Closure $next, array $limits)
    {
        foreach ($limits as $limit) {
            if ($this->limiter->tooManyAttempts($limit->key, $limit->maxAttempts)) {
                throw $this->buildException($request, $limit->key, $limit->maxAttempts, $limit->responseCallback);
            }
        }

        foreach ($limits as $limit) {
            if ($this->limiter->hit($limit->key, $limit->decaySeconds) > $limit->maxAttempts) {
                throw $this->buildException($request, $limit->key, $limit->maxAttempts, $limit->responseCallback);
            }
        }

        $response = $next($request);

        foreach ($limits as $limit) {
            if ($limit->afterCallback && ! ($limit->afterCallback)($response)) {
                $this->limiter->decrement($limit->key, $limit->decaySeconds);
            }

            $response = $this->addHeaders($response, $limit->maxAttempts, $this->calculateRemainingAttempts($limit->key, $limit->maxAttempts));
        }

        return $response;
    }
}
