<?php

namespace Tests\Unit;

use App\Services\YtDlp\FormatCatalog;
use PHPUnit\Framework\TestCase;

class FormatCatalogTest extends TestCase
{
    public function test_it_offers_the_qualities_yt_dlp_reports(): void
    {
        $catalog = new FormatCatalog;

        $options = $catalog->fromYtDlpFormats([
            ['height' => 1080, 'vcodec' => 'avc1', 'acodec' => 'none', 'filesize' => 50 * 1024 ** 2, 'tbr' => 4000],
            ['height' => 720, 'vcodec' => 'avc1', 'acodec' => 'none', 'filesize' => 25 * 1024 ** 2, 'tbr' => 2000],
            ['height' => 240, 'vcodec' => 'avc1', 'acodec' => 'none', 'filesize' => 5 * 1024 ** 2, 'tbr' => 300],
            ['vcodec' => 'none', 'acodec' => 'mp4a', 'filesize' => 2 * 1024 ** 2],
        ]);

        $this->assertSame(['video-1080', 'video-720', 'audio-mp3'], array_column($options, 'id'));
        $this->assertSame(52 * 1024 ** 2, $options[0]['filesize']);
        $this->assertSame('MP3 · 192kbps', $options[2]['label']);
    }

    public function test_audio_only_sources_get_no_video_option(): void
    {
        $catalog = new FormatCatalog;

        $options = $catalog->fromYtDlpFormats([
            ['ext' => 'mp3', 'vcodec' => 'none', 'acodec' => 'mp3', 'filesize' => 1024 ** 2],
        ]);

        $this->assertSame(['audio-mp3'], array_column($options, 'id'));
    }

    public function test_a_plain_file_link_is_treated_as_video(): void
    {
        $catalog = new FormatCatalog;

        $options = $catalog->fromYtDlpFormats([
            ['ext' => 'mp4', 'vcodec' => null, 'acodec' => null],
        ]);

        $this->assertSame('video-best', $options[0]['id']);
    }

    public function test_selectors_are_limited_to_known_formats(): void
    {
        $catalog = new FormatCatalog;

        $this->assertSame('bestvideo[height<=720]+bestaudio/best[height<=720]', $catalog->selectorFor('video-720'));
        $this->assertSame('bestaudio/best', $catalog->selectorFor('audio-mp3'));
        $this->assertNull($catalog->selectorFor('video-9999'));
        $this->assertNull($catalog->selectorFor('rm -rf /'));
    }
}
