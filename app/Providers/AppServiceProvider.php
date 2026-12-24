<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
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
        $settings = app(\App\Settings\Settings::class);

        RateLimiter::for('probe', fn (Request $request) => Limit::perMinute(
            $settings->int('sannara.rate_limits.probe', 20)
        )->by($request->ip()));

        RateLimiter::for('downloads', fn (Request $request) => Limit::perMinute(
            $settings->int('sannara.rate_limits.downloads', 10)
        )->by($request->ip()));

        RateLimiter::for('status', fn (Request $request) => Limit::perMinute(
            $settings->int('sannara.rate_limits.status', 240)
        )->by($request->ip()));

        RateLimiter::for('auth', fn (Request $request) => [
            Limit::perMinute(10)->by($request->ip()),
        ]);

        Gate::define('admin', fn (\App\Models\User $user) => $user->isAdmin());
    }
}
