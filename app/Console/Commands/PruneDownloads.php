<?php

namespace App\Console\Commands;

use App\Downloads\DownloadRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

final class PruneDownloads extends Command
{
    protected $signature = 'sannara:prune';

    protected $description = 'Delete downloaded files older than the retention window';

    public function handle(DownloadRepository $downloads): int
    {
        $disk = Storage::disk(config('sannara.disk'));
        $root = (string) config('sannara.directory');
        $cutoff = now()->subMinutes(app(\App\Settings\Settings::class)->int('sannara.retention_minutes', 30))->getTimestamp();

        $removed = 0;

        foreach ($disk->directories($root) as $directory) {
            $modified = $disk->lastModified($directory);

            if ($modified > $cutoff) {
                continue;
            }

            $disk->deleteDirectory($directory);
            $downloads->forget(basename($directory));
            $removed++;
        }

        $this->info("Pruned {$removed} download(s).");

        return self::SUCCESS;
    }
}
