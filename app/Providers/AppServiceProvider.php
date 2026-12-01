<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // $settings tersedia di semua view; composer agar nilai dievaluasi saat render.
        View::composer('*', function ($view) {
            $view->with('settings', Setting::allCached());
        });
    }
}
