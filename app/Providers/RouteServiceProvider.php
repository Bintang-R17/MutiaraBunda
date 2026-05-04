<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            $username = (string) $request->input('username', '');
            $key = strtolower($username) . '|' . $request->ip();

            return Limit::perMinute(5)->by($key);
        });

        // 1. RATE LIMITING: Proteksi terhadap mass-access data NIK
        RateLimiter::for('nik.access', function (Request $request) {
            return Limit::perMinute(10)->by($request->user()?->id ?: $request->ip())->response(function (Request $request, array $headers) {
                Log::warning('NIK Access Rate Limit Exceeded', [
                    'ip' => $request->ip(),
                    'user_id' => $request->user()?->id,
                    'path' => $request->fullUrl()
                ]);
                return response('Terlalu banyak permintaan akses data sensitif. Silakan coba lagi nanti.', 429, $headers);
            });
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
