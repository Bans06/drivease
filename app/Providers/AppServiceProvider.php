<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        date_default_timezone_set(config('app.timezone', 'Asia/Kathmandu'));
        View::composer('*', function ($view): void {
            $view->with('rentalSettings', Setting::query()->pluck('value', 'key'));
        });
    }
}
