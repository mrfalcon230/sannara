<?php

namespace App\Downloads;

use Illuminate\Contracts\Cache\Repository as Cache;

final class DownloadRepository
{
    public function __construct(private readonly Cache $cache) {}

    public function put(DownloadState $state): void
    {
        $this->cache->put($this->key($state->id), $state->toArray(), now()->addHours(4));
    }

    public function find(string $id): ?DownloadState
    {
        $data = $this->cache->get($this->key($id));

        return is_array($data) ? DownloadState::fromArray($data) : null;
    }

    public function forget(string $id): void
    {
        $this->cache->forget($this->key($id));
        $this->cache->forget($this->cancelKey($id));
    }

    public function requestCancel(string $id): void
    {
        $this->cache->put($this->cancelKey($id), true, now()->addHours(1));
    }

    public function cancelRequested(string $id): bool
    {
        return (bool) $this->cache->get($this->cancelKey($id), false);
    }

    private function key(string $id): string
    {
        return 'sannara:download:'.$id;
    }

    private function cancelKey(string $id): string
    {
        return 'sannara:cancel:'.$id;
    }
}
