<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Binary
    |--------------------------------------------------------------------------
    |
    | The yt-dlp executable used for probing links and downloading media. You
    | may point this at a wrapper script if your server needs extra flags.
    |
    */

    'yt_dlp_binary' => env('SANNA_YTDLP_BINARY', 'yt-dlp'),

    'ffmpeg_binary' => env('SANNA_FFMPEG_BINARY', 'ffmpeg'),

    /*
    |--------------------------------------------------------------------------
    | Limits
    |--------------------------------------------------------------------------
    |
    | Guardrails applied before a link is accepted and while it downloads.
    |
    */

    'max_duration_minutes' => (int) env('SANNA_MAX_DURATION_MINUTES', 180),

    'max_filesize_mb' => (int) env('SANNA_MAX_FILESIZE_MB', 2048),

    'max_concurrent_downloads' => (int) env('SANNA_MAX_CONCURRENT', 4),

    'probe_timeout_seconds' => (int) env('SANNA_PROBE_TIMEOUT', 45),

    'download_timeout_seconds' => (int) env('SANNA_DOWNLOAD_TIMEOUT', 1800),

    /*
    |--------------------------------------------------------------------------
    | Retention
    |--------------------------------------------------------------------------
    |
    | Finished files are deleted from disk after this many minutes.
    |
    */

    'retention_minutes' => (int) env('SANNA_RETENTION_MINUTES', 30),

    'disk' => env('SANNA_DISK', 'local'),

    'directory' => 'downloads',

    /*
    |--------------------------------------------------------------------------
    | Rate limits (requests per minute, per IP)
    |--------------------------------------------------------------------------
    */

    'rate_limits' => [
        'probe' => (int) env('SANNA_RATE_PROBE', 20),
        'downloads' => (int) env('SANNA_RATE_DOWNLOADS', 10),
        'status' => (int) env('SANNA_RATE_STATUS', 240),
    ],

    /*
    |--------------------------------------------------------------------------
    | Domains
    |--------------------------------------------------------------------------
    |
    | Blocked domains are always refused; when the allow list is not empty only
    | those domains are accepted.
    |
    */

    'domains' => [
        'blocked' => env('SANNA_BLOCKED_DOMAINS', ''),
        'allowed' => env('SANNA_ALLOWED_DOMAINS', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Plans
    |--------------------------------------------------------------------------
    |
    | Every limit here is enforced on the server, never in the browser.
    |
    */

    'plans' => [
        'free' => [
            'label' => 'المجانية',
            'daily_downloads' => (int) env('SANNA_FREE_DAILY', 3),
            'max_height' => (int) env('SANNA_FREE_MAX_HEIGHT', 720),
            'priority' => false,
            'ads' => true,
            'price_cents' => 0,
            'currency' => 'EGP',
        ],
        'pro' => [
            'label' => 'المدفوعة',
            'daily_downloads' => (int) env('SANNA_PRO_DAILY', 50),
            'max_height' => (int) env('SANNA_PRO_MAX_HEIGHT', 1080),
            'priority' => true,
            'ads' => false,
            'price_cents' => (int) env('SANNA_PRO_PRICE_CENTS', 4900),
            'currency' => 'EGP',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Ads
    |--------------------------------------------------------------------------
    |
    | Off by default: with the flag down the page renders zero ad markup and
    | the browser makes zero requests to Google.
    |
    */

    'ads' => [
        'enabled' => (bool) env('ADSENSE_ENABLED', false),
        'client' => env('ADSENSE_CLIENT'),
        'slots' => [
            'home-below' => env('ADSENSE_SLOT_HOME_BELOW'),
            'downloads-side' => env('ADSENSE_SLOT_DOWNLOADS_SIDE'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Interface copy
    |--------------------------------------------------------------------------
    */

    'supported_sites_label' => env('SANNA_SUPPORTED_SITES_LABEL', '١٨٠٠'),

];
