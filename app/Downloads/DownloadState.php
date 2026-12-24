<?php

namespace App\Downloads;

use Illuminate\Support\Carbon;

/**
 * The state of one download, stored in the cache so the app needs no database.
 */
final class DownloadState
{
    public function __construct(
        public readonly string $id,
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

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function create(string $id, string $url, string $format, Carbon $expiresAt): self
    {
        return new self(
            id: $id,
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

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function with(array $attributes): self
    {
        return new self(
            id: $attributes['id'] ?? $this->id,
            url: $attributes['url'] ?? $this->url,
            format: $attributes['format'] ?? $this->format,
            status: $attributes['status'] ?? $this->status,
            progress: $attributes['progress'] ?? $this->progress,
            speed: $attributes['speed'] ?? $this->speed,
            eta: $attributes['eta'] ?? $this->eta,
            title: $attributes['title'] ?? $this->title,
            filename: $attributes['filename'] ?? $this->filename,
            size: $attributes['size'] ?? $this->size,
            path: $attributes['path'] ?? $this->path,
            error: $attributes['error'] ?? $this->error,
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

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            url: $data['url'],
            format: $data['format'],
            status: $data['status'],
            progress: (float) $data['progress'],
            speed: $data['speed'] ?? null,
            eta: $data['eta'] ?? null,
            title: $data['title'] ?? null,
            filename: $data['filename'] ?? null,
            size: $data['size'] ?? null,
            path: $data['path'] ?? null,
            error: $data['error'] ?? null,
            createdAt: Carbon::parse($data['created_at']),
            expiresAt: Carbon::parse($data['expires_at']),
        );
    }
}
