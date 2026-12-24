<?php

namespace App\Downloads;

use App\Models\Download;
use Illuminate\Support\Carbon;

/**
 * A plain snapshot of one download, so the rest of the app never depends on
 * Eloquent directly.
 */
final class DownloadState
{
    public function __construct(
        public readonly string $id,
        public readonly ?int $userId,
        public readonly string $url,
        public readonly string $format,
        public readonly string $status,
        public readonly float $progress,
        public readonly ?string $speed,
        public readonly ?string $eta,
        public readonly ?string $title,
        public readonly ?string $filename,
        public readonly ?int $size,
        public readonly ?string $path,
        public readonly ?string $error,
        public readonly Carbon $createdAt,
        public readonly Carbon $expiresAt,
    ) {}

    public static function create(string $id, ?int $userId, string $url, string $format, Carbon $expiresAt): self
    {
        return new self(
            id: $id,
            userId: $userId,
            url: $url,
            format: $format,
            status: 'queued',
            progress: 0.0,
            speed: null,
            eta: null,
            title: null,
            filename: null,
            size: null,
            path: null,
            error: null,
            createdAt: Carbon::now(),
            expiresAt: $expiresAt,
        );
    }

    public static function fromModel(Download $download): self
    {
        return new self(
            id: $download->id,
            userId: $download->user_id,
            url: $download->url,
            format: $download->format,
            status: $download->status,
            progress: (float) $download->progress,
            speed: $download->speed,
            eta: $download->eta,
            title: $download->title,
            filename: $download->filename,
            size: $download->size,
            path: $download->path,
            error: $download->error,
            createdAt: $download->created_at ?? Carbon::now(),
            expiresAt: $download->expires_at ?? Carbon::now()->addMinutes(30),
        );
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function with(array $attributes): self
    {
        return new self(
            id: $attributes['id'] ?? $this->id,
            userId: $attributes['user_id'] ?? $this->userId,
            url: $attributes['url'] ?? $this->url,
            format: $attributes['format'] ?? $this->format,
            status: $attributes['status'] ?? $this->status,
            progress: $attributes['progress'] ?? $this->progress,
            speed: array_key_exists('speed', $attributes) ? $attributes['speed'] : $this->speed,
            eta: array_key_exists('eta', $attributes) ? $attributes['eta'] : $this->eta,
            title: $attributes['title'] ?? $this->title,
            filename: $attributes['filename'] ?? $this->filename,
            size: $attributes['size'] ?? $this->size,
            path: $attributes['path'] ?? $this->path,
            error: array_key_exists('error', $attributes) ? $attributes['error'] : $this->error,
            createdAt: $this->createdAt,
            expiresAt: $attributes['expires_at'] ?? $this->expiresAt,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->userId,
            'url' => $this->url,
            'format' => $this->format,
            'status' => $this->status,
            'progress' => $this->progress,
            'speed' => $this->speed,
            'eta' => $this->eta,
            'title' => $this->title,
            'filename' => $this->filename,
            'size' => $this->size,
            'path' => $this->path,
            'error' => $this->error,
            'created_at' => $this->createdAt->toIso8601String(),
            'expires_at' => $this->expiresAt->toIso8601String(),
        ];
    }
}
