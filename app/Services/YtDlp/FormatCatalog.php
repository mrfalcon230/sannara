<?php

namespace App\Services\YtDlp;

/**
 * Turns the raw yt-dlp format list into the handful of choices the page offers.
 */
final class FormatCatalog
{
    /** @var array<int, string> */
    private const VIDEO_HEIGHTS = [1080 => '1080p · Full HD', 720 => '720p · HD', 480 => '480p', 360 => '360p'];

    /** @var array<int, string> */
    private const SELECTORS = [
        1080 => 'bestvideo[height<=1080]+bestaudio/best[height<=1080]',
        720 => 'bestvideo[height<=720]+bestaudio/best[height<=720]',
        480 => 'bestvideo[height<=480]+bestaudio/best[height<=480]',
        360 => 'bestvideo[height<=360]+bestaudio/best[height<=360]',
    ];

    /**
     * @param  array<int, array<string, mixed>>  $formats
     * @return array<int, array<string, mixed>>
     */
    public function fromYtDlpFormats(array $formats): array
    {
        $video = array_filter($formats, fn (array $format) => $this->isVideo($format));
        $tall = array_filter($video, fn (array $format) => ! empty($format['height']));

        $bestAudioSize = $this->bestAudioSize($formats);
        $options = [];

        foreach (self::VIDEO_HEIGHTS as $height => $label) {
            $matching = array_filter($tall, fn (array $format) => (int) $format['height'] === $height);

            if ($matching === []) {
                continue;
            }

            $best = collect($matching)->sortByDesc(fn (array $format) => $format['tbr'] ?? 0)->first();
            $size = $this->sizeOf($best);

            $options[] = [
                'id' => 'video-'.$height,
                'kind' => 'video',
                'label' => $label,
                'ext' => 'mp4',
                'height' => $height,
                'filesize' => $size === null ? null : $size + (int) $bestAudioSize,
                'filesize_label' => $this->label($size === null ? null : $size + (int) $bestAudioSize),
                'note' => null,
            ];
        }

        if ($options === [] && $video !== []) {
            $best = collect($tall)->sortByDesc(fn (array $format) => $format['height'] ?? 0)->first() ?? [];

            $options[] = [
                'id' => 'video-best',
                'kind' => 'video',
                'label' => 'أفضل جودة متاحة',
                'ext' => 'mp4',
                'height' => $best['height'] ?? null,
                'filesize' => null,
                'filesize_label' => null,
                'note' => isset($best['height']) ? $best['height'].'p' : null,
            ];
        }

        $options[] = [
            'id' => 'audio-mp3',
            'kind' => 'audio',
            'label' => 'MP3 · 192kbps',
            'ext' => 'mp3',
            'height' => null,
            'filesize' => null,
            'filesize_label' => $bestAudioSize === null ? null : $this->label((int) $bestAudioSize),
            'note' => 'صوت فقط',
        ];

        return $options;
    }

    /**
     * The height a format id asks for, when it asks for one.
     */
    public function heightOf(string $id): ?int
    {
        return preg_match('/^video-(\d{3,4})$/', $id, $matches) === 1 ? (int) $matches[1] : null;
    }

    /**
     * Keep a request inside the plan's quality ceiling without failing it:
     * an explicit height above the ceiling is refused earlier, a "best" pick is
     * quietly lowered to the highest the plan allows.
     */
    public function capToHeight(string $id, int $maxHeight): string
    {
        if ($this->heightOf($id) === null) {
            if ($id !== 'video-best') {
                return $id;
            }

            $allowed = array_filter(array_keys(self::SELECTORS), fn (int $height) => $height <= $maxHeight);

            return $allowed === [] ? 'video-360' : 'video-'.max($allowed);
        }

        $height = (int) $this->heightOf($id);

        if ($height <= $maxHeight) {
            return $id;
        }

        $allowed = array_filter(array_keys(self::SELECTORS), fn (int $candidate) => $candidate <= $maxHeight);

        return $allowed === [] ? 'video-360' : 'video-'.max($allowed);
    }

    public function selectorFor(string $id): ?string
    {
        if ($id === 'audio-mp3') {
            return 'bestaudio/best';
        }

        if ($id === 'video-best') {
            return 'bestvideo+bestaudio/best';
        }

        if (preg_match('/^video-(\d{3,4})$/', $id, $matches) === 1) {
            return self::SELECTORS[(int) $matches[1]] ?? null;
        }

        return null;
    }

    /**
     * yt-dlp reports an explicit "none" video codec for audio-only formats, and
     * leaves the codec unknown for a plain file link, so the extension decides.
     *
     * @param  array<string, mixed>  $format
     */
    private function isVideo(array $format): bool
    {
        if (($format['vcodec'] ?? 'none') !== 'none') {
            return true;
        }

        return in_array(strtolower((string) ($format['ext'] ?? '')), ['mp4', 'webm', 'mkv', 'mov'], true)
            && ($format['acodec'] ?? 'none') === 'none';
    }

    /**
     * @param  array<int, array<string, mixed>>  $formats
     */
    private function bestAudioSize(array $formats): ?int
    {
        $audio = array_filter($formats, fn (array $format) => ($format['vcodec'] ?? 'none') === 'none' && ($format['acodec'] ?? 'none') !== 'none');

        $size = collect($audio)
            ->map(fn (array $format) => $this->sizeOf($format))
            ->filter()
            ->max();

        return $size === null ? null : (int) $size;
    }

    /**
     * @param  array<string, mixed>  $format
     */
    private function sizeOf(array $format): ?int
    {
        $size = $format['filesize'] ?? $format['filesize_approx'] ?? null;

        return is_numeric($size) ? (int) $size : null;
    }

    private function label(?int $bytes): ?string
    {
        if ($bytes === null || $bytes <= 0) {
            return null;
        }

        return $bytes >= 1024 ** 3
            ? number_format($bytes / 1024 ** 3, 1).' GB'
            : number_format($bytes / 1024 ** 2, 0).' MB';
    }
}
