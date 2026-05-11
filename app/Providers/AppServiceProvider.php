<?php

namespace App\Providers;

use App\Services\DiscordAlertService;
use App\Support\ApiResponse;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            $maxAttempts = (int) config('api.rate_limit_per_minute', 10);
            $key = optional($request->user())->id ?: $request->ip();

            return Limit::perMinute($maxAttempts)
                ->by($key)
                ->response(function (Request $request, array $headers) use ($maxAttempts) {
                    app(DiscordAlertService::class)->sendRateLimitAlert($request, $headers, $maxAttempts + 1);

                    return ApiResponse::error('Demasiadas solicitudes. Intenta nuevamente en unos segundos.', 429, [
                        'limit_per_minute' => $maxAttempts,
                        'attempts_reported' => $maxAttempts + 1,
                        'retry_after' => $headers['Retry-After'] ?? null,
                    ], $headers);
                });
        });
    }
}
