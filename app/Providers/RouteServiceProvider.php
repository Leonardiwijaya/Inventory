<?php

namespace App\Providers;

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
            ->middleware('api')
            ->group(base_path('routes/user_api.php'));

        Route::prefix('api/employeer')
            ->middleware('api')
            ->group(base_path('routes/employee_api.php'));
    }
}
