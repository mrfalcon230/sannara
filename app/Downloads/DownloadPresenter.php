<?php

namespace App\Downloads;

use Illuminate\Support\Facades\URL;

final class DownloadPresenter
{
    /**
     * @return array<string, mixed>
     */
    public static function toArray(DownloadState $state): array
    {
        return [
            'id' => $state->id,
            'status' => $state->status,
            'progress' => round($state->progress, 1),
            'title' => $state->title,
            'filename' => $state->filename,
            'size' => $state->size,
            'size_label' => self::sizeLabel($state->size),
            'speed_label' => self::speedLabel($state->speed),
            'eta_label' => $state->eta === null ? null : 'باقي '.$state->eta,
            'download_url' => $state->status === 'finished' && $state->userId !== null
                ? URL::temporarySignedRoute('downloads.file', $state->expiresAt, [
                    'download' => $state->id,
                    'user' => $state->userId,
                ])
                : null,
            'expires_label' => self::minutesLabel($state),
            'error' => $state->error,
        ];
    }

    private static function sizeLabel(?int $bytes): ?string
    {
        if ($bytes === null || $bytes <= 0) {
            return null;
        }

        return $bytes >= 1024 ** 3
            ? number_format($bytes / 1024 ** 3, 2).' GB'
            : number_format($bytes / 1024 ** 2, 1).' MB';
    }

    private static function speedLabel(?string $speed): ?string
    {
        if ($speed === null) {
            return null;
        }

        return str_replace(['KiB/s', 'MiB/s', 'GiB/s'], [' KB/s', ' MB/s', ' GB/s'], $speed);
    }

    private static function minutesLabel(DownloadState $state): string
    {
        $minutes = max(1, (int) now()->diffInMinutes($state->expiresAt, false));

        return $minutes.' دقيقة';
    }
}
