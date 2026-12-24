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
        $this->configureRateLimiting();
    }

    /**
     * Every limit is per IP and configurable, because one shared server has to
     * survive being linked somewhere busy.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('probe', fn (Request $request) => Limit::perMinute(
            (int) config('sannara.rate_limits.probe')
        )->by($request->ip()));

        RateLimiter::for('downloads', fn (Request $request) => Limit::perMinute(
            (int) config('sannara.rate_limits.downloads')
        )->by($request->ip()));

        RateLimiter::for('status', fn (Request $request) => Limit::perMinute(
            (int) config('sannara.rate_limits.status')
        )->by($request->ip()));
    }
}
