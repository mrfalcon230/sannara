<?php

namespace App\Downloads;

use App\Models\Download;

/**
 * Downloads live in the database now that every one of them has an owner, but
 * the rest of the app still talks to this narrow interface.
 */
final class DownloadRepository
{
    public function put(DownloadState $state): void
    {
        Download::query()->updateOrCreate(
            ['id' => $state->id],
            [
                'user_id' => $state->userId,
                'url' => $state->url,
                'format' => $state->format,
                'status' => $state->status,
                'progress' => $state->progress,
                'speed' => $state->speed,
                'eta' => $state->eta,
                'title' => $state->title,
                'filename' => $state->filename,
                'size' => $state->size,
                'path' => $state->path,
                'error' => $state->error,
                'expires_at' => $state->expiresAt,
            ],
        );
    }

    public function find(string $id): ?DownloadState
    {
        $download = Download::query()->find($id);

        return $download instanceof Download ? DownloadState::fromModel($download) : null;
    }

    public function findForUser(string $id, int $userId): ?DownloadState
    {
        $download = Download::query()->whereKey($id)->where('user_id', $userId)->first();

        return $download instanceof Download ? DownloadState::fromModel($download) : null;
    }

    public function forget(string $id): void
    {
        Download::query()->whereKey($id)->delete();
    }

    public function requestCancel(string $id): void
    {
        Download::query()->whereKey($id)->update(['cancel_requested' => true]);
    }

    public function cancelRequested(string $id): bool
    {
        return (bool) Download::query()->whereKey($id)->value('cancel_requested');
    }
}
