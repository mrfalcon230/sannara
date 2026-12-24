<?php

namespace App\Services\YtDlp;

use Symfony\Component\Process\Process;

/**
 * Thin, testable wrapper around the yt-dlp binary.
 */
final class YtDlp
{
    public function __construct(
        private readonly FormatCatalog $catalog,
        private readonly ?string $binary = null,
        private readonly ?string $ffmpeg = null,
    ) {}

    /**
     * Read a link without downloading anything.
     *
     * @return array<string, mixed>
     *
     * @throws YtDlpException
     */
    public function probe(string $url): array
    {
        $process = new Process([
            $this->binary(), '-J', '--no-playlist', '--no-warnings', '--no-progress', '--socket-timeout', '15', $url,
        ]);

        $process->setTimeout((float) config('sannara.probe_timeout_seconds'));
        $process->run();

        if (! $process->isSuccessful()) {
            throw YtDlpException::fromStderr($process->getErrorOutput().$process->getOutput());
        }

        $payload = json_decode($process->getOutput(), true);

        if (! is_array($payload)) {
            throw new YtDlpException('مش قادر أقرا بيانات الفيديو ده.');
        }

        if (($payload['_type'] ?? null) === 'playlist' && isset($payload['entries'][0])) {
            $payload = $payload['entries'][0];
        }

        return $payload;
    }

    /**
     * Download a single link, reporting progress through the callback.
     *
     * @param  callable(array{percent: float, speed: ?string, eta: ?string}): bool  $onProgress  return false to cancel
     *
     * @throws YtDlpException
     */
    public function download(string $url, string $formatId, string $directory, callable $onProgress): string
    {
        $selector = $this->catalog->selectorFor($formatId);

        if ($selector === null) {
            throw new YtDlpException('صيغة غير معروفة.');
        }

        $command = [
            $this->binary(),
            '--no-playlist',
            '--no-warnings',
            '--newline',
            '--no-color',
            '--restrict-filenames',
            '--socket-timeout', '15',
            '--retries', '3',
            '-f', $selector,
            '-o', $directory.'/%(title).120B [%(id)s].%(ext)s',
            '--merge-output-format', 'mp4',
        ];

        if ($this->ffmpeg !== null) {
            array_push($command, '--ffmpeg-location', $this->ffmpeg);
        }

        if ($formatId === 'audio-mp3') {
            array_push($command, '-x', '--audio-format', 'mp3', '--audio-quality', '192K');
        }

        $maxBytes = app(\App\Settings\Settings::class)->int('sannara.max_filesize_mb', 2048) * 1024 * 1024;

        if ($maxBytes > 0) {
            array_push($command, '--max-filesize', (string) $maxBytes);
        }

        $command[] = $url;

        $process = new Process($command, null, ['PYTHONUNBUFFERED' => '1']);
        $process->setTimeout((float) config('sannara.download_timeout_seconds'));
        $process->start();

        $buffer = '';

        while ($process->isRunning()) {
            $chunk = $process->getIncrementalOutput();
            $buffer .= $chunk;

            if ($chunk !== '') {
                foreach (explode("\n", $buffer) as $line) {
                    $progress = $this->parseProgress($line);

                    if ($progress !== null && $onProgress($progress) === false) {
                        $process->stop(1);

                        throw new YtDlpException('اتلغى.');
                    }
                }

                $buffer = (string) substr($buffer, (int) strrpos($buffer, "\n"));
            }

            usleep(200_000);
        }

        if (! $process->isSuccessful()) {
            throw YtDlpException::fromStderr($process->getErrorOutput().$process->getOutput());
        }

        $file = $this->finishedFile($directory);

        if ($file === null) {
            throw new YtDlpException('التنزيل خلص بس الملف مش موجود. جرّب تاني.');
        }

        return $file;
    }

    /**
     * @return array{percent: float, speed: ?string, eta: ?string}|null
     */
    private function parseProgress(string $line): ?array
    {
        if (! preg_match('/\[download\]\s+([\d.]+)%(?:.*?at\s+([\d.]+\w*\/s|Unknown speed))?(?:.*?ETA\s+([\d:]+|Unknown))?/', $line, $matches)) {
            return null;
        }

        return [
            'percent' => (float) $matches[1],
            'speed' => ($matches[2] ?? '') === 'Unknown speed' ? null : ($matches[2] ?? null),
            'eta' => ($matches[3] ?? '') === 'Unknown' ? null : ($matches[3] ?? null),
        ];
    }

    private function finishedFile(string $directory): ?string
    {
        $files = glob($directory.'/*') ?: [];

        $files = array_values(array_filter(
            $files,
            fn (string $file) => is_file($file) && ! str_ends_with($file, '.part') && ! str_ends_with($file, '.ytdl'),
        ));

        if ($files === []) {
            return null;
        }

        usort($files, fn (string $a, string $b) => filesize($b) <=> filesize($a));

        return $files[0];
    }

    private function binary(): string
    {
        return $this->binary ?? (string) config('sannara.yt_dlp_binary');
    }
}
