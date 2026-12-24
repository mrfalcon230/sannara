<?php

namespace App\Http\Controllers\Api;

use App\Downloads\DownloadPresenter;
use App\Downloads\DownloadRepository;
use App\Downloads\DownloadState;
use App\Http\Controllers\Controller;
use App\Http\Requests\StartDownloadRequest;
use App\Jobs\DownloadMedia;
use App\Models\User;
use App\Services\YtDlp\FormatCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class DownloadController extends Controller
{
    public function __construct(
        private readonly DownloadRepository $downloads,
        private readonly FormatCatalog $catalog,
    ) {}

    public function store(StartDownloadRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->isBlocked()) {
            return response()->json(['message' => 'الحساب ده موقوف. كلّم الإدارة.'], 403);
        }

        if ($user->remainingDownloadsToday() <= 0) {
            return response()->json([
                'message' => 'خلصت الـ'.$user->dailyDownloadLimit().' تنزيل بتوع النهارده في الخطة '.$user->planLimits()['label'].'.',
                'upgrade' => $user->currentPlan() === 'free' ? route('pricing') : null,
            ], 429);
        }

        $requested = (string) $request->string('format');
        $height = $this->catalog->heightOf($requested);

        if ($height !== null && $height > $user->maxHeight()) {
            return response()->json([
                'message' => 'الجودة دي مش في خطتك. الخطة '.$user->planLimits()['label'].' لحد '.$user->maxHeight().'p.',
                'upgrade' => route('pricing'),
            ], 422);
        }

        $format = $this->catalog->capToHeight($requested, $user->maxHeight());

        $id = (string) Str::ulid();

        $state = DownloadState::create(
            id: $id,
            userId: $user->id,
            url: (string) $request->string('url'),
            format: $format,
            expiresAt: now()->addMinutes(app(\App\Settings\Settings::class)->int('sannara.retention_minutes', 30)),
        );

        $this->downloads->put($state);

        DownloadMedia::dispatch($id)->onQueue($user->planLimits()['priority'] ? 'high' : 'default');

        return response()->json(['download' => DownloadPresenter::toArray($state)], 202);
    }

    public function show(Request $request, string $download): JsonResponse
    {
        $state = $this->downloads->findForUser($download, (int) $request->user()->id);

        if (! $state instanceof DownloadState) {
            return response()->json(['message' => 'التنزيل ده مش موجود أو انتهت صلاحيته.'], 404);
        }

        return response()->json(['download' => DownloadPresenter::toArray($state)]);
    }

    public function destroy(Request $request, string $download): JsonResponse
    {
        $state = $this->downloads->findForUser($download, (int) $request->user()->id);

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
