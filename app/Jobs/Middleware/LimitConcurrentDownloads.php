<?php

namespace App\Jobs\Middleware;

use App\Settings\Settings;
use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Caps how many yt-dlp processes run at once. When every slot is busy the job
 * goes back on the queue instead of piling up another process.
 */
final class LimitConcurrentDownloads
{
    public function __construct(private readonly int $releaseAfter = 3) {}

    public function handle(object $job, Closure $next): void
    {
        $limit = max(1, app(Settings::class)->int('sannara.max_concurrent_downloads', 4));
        $slot = $this->acquire($limit);

        if ($slot === null) {
            $job->release($this->releaseAfter);

            return;
        }

        try {
            $next($job);
        } finally {
            Cache::forget($slot);
        }
    }

    private function acquire(int $limit): ?string
    {
        for ($index = 1; $index <= $limit; $index++) {
            $key = 'sannara:slot:'.$index;

            if (Cache::add($key, true, now()->addHour())) {
                return $key;
            }
        }

        return null;
    }
}
