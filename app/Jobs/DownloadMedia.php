<?php

namespace App\Jobs;

use App\Downloads\DownloadRepository;
use App\Downloads\DownloadState;
use App\Services\YtDlp\YtDlp;
use App\Services\YtDlp\YtDlpException;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Runs one yt-dlp download in the background and keeps the cache state fresh.
 */
final class DownloadMedia implements ShouldQueue
{
    use Queueable;

    public int $timeout = 1800;

    public int $tries = 1;

    public function __construct(public readonly string $downloadId) {}

    /**
     * @return array<int, object>
     */
    public function middleware(): array
    {
        return [new \App\Jobs\Middleware\LimitConcurrentDownloads];
    }

    public function handle(YtDlp $ytdlp, DownloadRepository $downloads): void
    {
        $state = $downloads->find($this->downloadId);

        if (! $state instanceof DownloadState || $state->status === 'canceled') {
            return;
        }

        $directory = $this->directory($state);

        Storage::disk(config('sannara.disk'))->makeDirectory($directory);

        $absolute = Storage::disk(config('sannara.disk'))->path($directory);

        $downloads->put($state->with(['status' => 'downloading', 'progress' => 0.0]));

        try {
            $file = $ytdlp->download(
                $state->url,
                $state->format,
                $absolute,
                function (array $progress) use ($downloads, $state): bool {
                    if ($downloads->cancelRequested($state->id)) {
                        return false;
                    }

                    $downloads->put($state->with([
                        'status' => 'downloading',
                        'progress' => round($progress['percent'], 1),
                        'speed' => $progress['speed'],
                        'eta' => $progress['eta'],
                    ]));

                    return true;
                },
            );

            $downloads->put($state->with([
                'status' => 'finished',
                'progress' => 100.0,
                'speed' => null,
                'eta' => null,
                'filename' => basename($file),
                'size' => filesize($file) ?: null,
                'path' => $directory.'/'.basename($file),
                'expires_at' => now()->addMinutes(app(\App\Settings\Settings::class)->int('sannara.retention_minutes', 30)),
            ]));
        } catch (YtDlpException $exception) {
            if ($downloads->cancelRequested($state->id)) {
                Storage::disk(config('sannara.disk'))->deleteDirectory($directory);

                $downloads->put($state->with(['status' => 'canceled', 'progress' => 0.0]));

                return;
            }

            $downloads->put($state->with([
                'status' => 'failed',
                'speed' => null,
                'eta' => null,
                'error' => $exception->getMessage(),
            ]));
        }
    }

    public function failed(?Throwable $exception): void
    {
        $downloads = app(DownloadRepository::class);
        $state = $downloads->find($this->downloadId);

        if ($state instanceof DownloadState) {
            $downloads->put($state->with([
                'status' => 'failed',
                'error' => 'حصلت مشكلة في التنزيل. جرّب تاني.',
            ]));
        }
    }

    private function directory(DownloadState $state): string
    {
        return config('sannara.directory').'/'.$state->id;
    }
}
