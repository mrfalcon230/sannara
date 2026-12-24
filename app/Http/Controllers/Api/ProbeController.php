<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProbeRequest;
use App\Models\User;
use App\Services\YtDlp\FormatCatalog;
use App\Services\YtDlp\YtDlp;
use App\Services\YtDlp\YtDlpException;
use Illuminate\Http\JsonResponse;

final class ProbeController extends Controller
{
    public function __invoke(ProbeRequest $request, YtDlp $ytdlp, FormatCatalog $catalog): JsonResponse
    {
        try {
            $payload = $ytdlp->probe((string) $request->string('url'));
        } catch (YtDlpException $exception) {
            return response()->json([
                'message' => 'مش قادر أقرا اللينك ده. اتأكد إنه شغّال ومش محتاج تسجيل دخول.',
                'detail' => $exception->getMessage(),
            ], 422);
        }

        $duration = (int) ($payload['duration'] ?? 0);
        $limit = app(\App\Settings\Settings::class)->int('sannara.max_duration_minutes', 180);

        if ($limit > 0 && $duration > $limit * 60) {
            return response()->json([
                'message' => 'الفيديو أطول من '.$limit.' دقيقة، وده أكبر من الحد المسموح.',
            ], 422);
        }

        $formats = $catalog->fromYtDlpFormats(is_array($payload['formats'] ?? null) ? $payload['formats'] : []);

        if ($formats === []) {
            return response()->json(['message' => 'مفيش صيغة متاحة للينك ده.'], 422);
        }

        $user = $request->user();
        $maxHeight = $user instanceof User ? $user->maxHeight() : app(\App\Settings\Settings::class)->int('sannara.plans.free.max_height', 720);

        $formats = array_map(function (array $format) use ($maxHeight): array {
            $height = $format['height'] ?? null;

            $format['locked'] = $height !== null && $height > $maxHeight;
            $format['locked_reason'] = $format['locked'] ? 'الخطة الحالية لحد '.$maxHeight.'p' : null;

            return $format;
        }, $formats);

        return response()->json([
            'media' => [
                'title' => (string) ($payload['title'] ?? 'فيديو'),
                'uploader' => (string) ($payload['uploader'] ?? $payload['channel'] ?? ''),
                'duration' => $duration,
                'duration_label' => $this->durationLabel($duration),
                'thumbnail' => $payload['thumbnail'] ?? null,
                'extractor' => $this->extractorName((string) ($payload['extractor_key'] ?? $payload['extractor'] ?? '')),
                'url' => (string) ($payload['webpage_url'] ?? $request->string('url')),
            ],
            'formats' => $formats,
            'plan' => [
                'name' => $user instanceof User ? $user->currentPlan() : 'free',
                'max_height' => $maxHeight,
                'remaining_today' => $user instanceof User ? $user->remainingDownloadsToday() : null,
            ],
        ]);
    }

    private function durationLabel(int $seconds): string
    {
        if ($seconds <= 0) {
            return '';
        }

        return sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60);
    }

    private function extractorName(string $key): string
    {
        return match (strtolower($key)) {
            'youtube' => 'YouTube',
            'facebook' => 'Facebook',
            'tiktok' => 'TikTok',
            'instagram' => 'Instagram',
            'twitter' => 'X',
            'soundcloud' => 'SoundCloud',
            'vimeo' => 'Vimeo',
            default => $key === '' ? 'موقع مدعوم' : $key,
        };
    }
}
