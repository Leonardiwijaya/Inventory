<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Route::prefix('api/user')
            ->middleware([
                'api',
                'throttle:api',
            ])->group(base_path('routes/user_api.php'));

        $this->configureRateLimiting();
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            return [
                Limit::perMinute(5)->by(
                    strtolower($request->email).'|'.$request->ip()
                ),

                Limit::perMinute(50)->by(
                    $request->ip()
                ),
            ];
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(5)
                ->by($request->ip());
        });
    }
}
