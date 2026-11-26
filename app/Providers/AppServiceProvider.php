<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Model::preventSilentlyDiscardingAttributes();
        RateLimiter::for('pendaftaran', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
        RateLimiter::for('cek-nim', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));

        // Saat pengembangan: N+1 yang tak sengaja menjadi error
        Model::preventLazyLoading(! $this->app->isProduction());

        // Tombol halaman polos (tanpa Tailwind)
        Paginator::defaultView('pagination::default');
    }
}
