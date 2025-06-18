<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\LogoSetting;
use Illuminate\Support\Facades\View;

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
        $logo = LogoSetting::latest()->first(); // Ambil logo terbaru
        View::share('logoSetting', $logo);
    }
}
