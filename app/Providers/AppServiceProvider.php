<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        // Paksa semua URL dan asset menggunakan protokol HTTPS ketika diakses via Ngrok
        if (request()->hasHeader('x-forwarded-proto') || config('app.env') !== 'local') {
            URL::forceScheme('https');
        }
    }
}