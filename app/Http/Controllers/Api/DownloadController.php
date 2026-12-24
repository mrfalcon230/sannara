<?php

namespace App\Http\Controllers\Api;

use App\Downloads\DownloadPresenter;
use App\Downloads\DownloadRepository;
use App\Downloads\DownloadState;
use App\Http\Controllers\Controller;
use App\Http\Requests\StartDownloadRequest;
use App\Jobs\DownloadMedia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class DownloadController extends Controller
{
    public function __construct(private readonly DownloadRepository $downloads) {}

    public function store(StartDownloadRequest $request): JsonResponse
    {
        $id = (string) Str::ulid();

        $state = DownloadState::create(
            id: $id,
            url: (string) $request->string('url'),
            format: (string) $request->string('format'),
            expiresAt: now()->addMinutes((int) config('sannara.retention_minutes')),
        );

        $this->downloads->put($state);
        DownloadMedia::dispatch($id);

        return response()->json(['download' => DownloadPresenter::toArray($state)], 202);
    }

    public function show(string $download): JsonResponse
    {
        $state = $this->downloads->find($download);

        if (! $state instanceof DownloadState) {
            return response()->json(['message' => 'التنزيل ده مش موجود أو انتهت صلاحيته.'], 404);
        }

        return response()->json(['download' => DownloadPresenter::toArray($state)]);
    }

    public function destroy(string $download): JsonResponse
    {
        $state = $this->downloads->find($download);

        if (! $state instanceof DownloadState) {
            return response()->json(['message' => 'التنزيل ده مش موجود.'], 404);
        }

        $this->downloads->requestCancel($download);

        if (in_array($state->status, ['queued', 'downloading'], true)) {
            $this->downloads->put($state->with(['status' => 'canceled', 'speed' => null, 'eta' => null]));
        }

        return response()->json(['download' => DownloadPresenter::toArray($state->with(['status' => 'canceled']))]);
    }
}
