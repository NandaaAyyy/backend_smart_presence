<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    // ... (Konstanta, property, dan metode 'configureRateLimiting' lainnya)

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            // Ini memanggil fungsi di bawah. Urutan pemanggilan biasanya di sini.
            $this->mapApiRoutes(); 
            $this->mapWebRoutes();
        });
    }

    // =========================================================
    // LOKASI METODE YANG ANDA CARI ADA DI BAWAH INI (Di dalam Class)
    // =========================================================

    /**
     * Define the "api" routes for the application.
     * These routes are typically stateless.
     */
    protected function mapApiRoutes(): void
    {
        Route::middleware('api')
            ->prefix('api')
            ->group(base_path('routes/api.php'));
    }

    /**
     * Define the "web" routes for the application.
     */
    protected function mapWebRoutes(): void
    {
        Route::middleware('web')
            ->group(base_path('routes/web.php'));
    }
    
    // ... (metode 'configureRateLimiting' lainnya)
}