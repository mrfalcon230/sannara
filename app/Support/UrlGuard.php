<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

/**
 * Rejects links that are not plain public http(s) URLs.
 *
 * A downloader that fetches whatever a visitor pastes is a server-side request
 * forgery machine, so the host is resolved and private / reserved ranges are
 * refused before yt-dlp ever sees the link.
 */
final class UrlGuard
{
    private const BLOCKED_HOSTS = ['localhost', 'localhost.localdomain', 'metadata.google.internal'];

    /**
     * @throws ValidationException
     */
    public static function assertPublicUrl(string $url): void
    {
        $parts = parse_url($url);

        if ($parts === false || empty($parts['host']) || empty($parts['scheme'])) {
            self::reject('اللينك مش شكله صح. الصق لينك كامل يبدأ بـ https://');
        }

        if (! in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
            self::reject('بنقبل بس لينكات http و https.');
        }

        $host = strtolower(trim($parts['host'], '[]'));

        if (in_array($host, self::BLOCKED_HOSTS, true)) {
            self::reject('اللينك ده مش مسموح.');
        }

        foreach (self::resolve($host) as $address) {
            if (! filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                self::reject('اللينك ده مش مسموح.');
            }
        }
    }

    /**
     * @return array<int, string>
     */
    private static function resolve(string $host): array
    {
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return [$host];
        }

        $addresses = gethostbynamel($host);

        if ($addresses === false) {
            self::reject('مش قادر أوصل للسيرفر بتاع اللينك ده. اتأكد إنه شغّال.');
        }

        return $addresses;
    }

    /**
     * @throws ValidationException
     */
    private static function reject(string $message): never
    {
        throw ValidationException::withMessages(['url' => $message]);
    }
}
