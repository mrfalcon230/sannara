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
    | Interface copy
    |--------------------------------------------------------------------------
    */

    'supported_sites_label' => env('SANNA_SUPPORTED_SITES_LABEL', '١٨٠٠'),

];
