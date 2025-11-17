<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;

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
        // Daftarkan folder 'layouts' sebagai path untuk komponen anonim 'layouts'
        Blade::anonymousComponentPath(resource_path('views/layouts'), 'layouts');
    }
}
