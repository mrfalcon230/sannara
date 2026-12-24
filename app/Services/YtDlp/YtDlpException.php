<?php

namespace App\Services\YtDlp;

use RuntimeException;

final class YtDlpException extends RuntimeException
{
    public static function fromStderr(string $output): self
    {
        $lines = array_values(array_filter(array_map('trim', explode("\n", $output))));

        $message = collect($lines)
            ->first(fn (string $line) => str_starts_with($line, 'ERROR:')) ?? end($lines) ?: 'yt-dlp failed.';

        return new self(str_replace('ERROR: ', '', (string) $message));
    }
}
