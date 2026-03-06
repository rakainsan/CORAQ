<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Rate limiter login: 3 percobaan setiap 10 menit per username+IP
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinutes(10, 3)->by(
                $request->input('username') . '|' . $request->ip()
            );
        });
    }
}