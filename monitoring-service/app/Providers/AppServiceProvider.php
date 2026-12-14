<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('oidc-api', function (Request $request) {
            $subject = $request->attributes->get('jwt_subject');

            $key = is_string($subject) && $subject !== ''
                ? 'user:' . $subject
                : 'ip:' . $request->ip();

            return Limit::perMinute(
                max(1, (int) config('oidc.batas_per_menit', 60))
            )->by($key);
        });
    }
}
