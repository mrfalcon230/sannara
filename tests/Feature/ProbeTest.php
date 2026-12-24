<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProbeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'sannara.yt_dlp_binary' => base_path('tests/Fixtures/fake-ytdlp.sh'),
            'sannara.rate_limits.probe' => 100,
        ]);
    }

    public function test_it_returns_the_media_and_formats_from_yt_dlp(): void
    {
        $response = $this->postJson('/api/probe', ['url' => 'https://example.com/watch?v=abc']);

        $response->assertOk()
            ->assertJsonPath('media.title', 'Test clip')
            ->assertJsonPath('media.extractor', 'YouTube')
            ->assertJsonPath('media.duration_label', '1:15')
            ->assertJsonPath('formats.0.id', 'video-1080')
            ->assertJsonPath('formats.3.id', 'video-360')
            ->assertJsonPath('formats.4.id', 'audio-mp3');
    }

    public function test_it_rejects_a_link_that_is_not_a_url(): void
    {
        $this->postJson('/api/probe', ['url' => 'hello'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('url');
    }

    public function test_it_rejects_private_addresses(): void
    {
        $this->postJson('/api/probe', ['url' => 'http://127.0.0.1:8000/'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('url');
    }

    public function test_it_reports_a_yt_dlp_failure_as_a_readable_error(): void
    {
        config(['sannara.yt_dlp_binary' => '/bin/false']);

        $this->postJson('/api/probe', ['url' => 'https://example.com/watch?v=abc'])
            ->assertStatus(422)
            ->assertJsonStructure(['message']);
    }
}
