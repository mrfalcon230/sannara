<?php

namespace Tests\Feature;

use App\Downloads\DownloadRepository;
use App\Jobs\DownloadMedia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class DownloadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'sannara.yt_dlp_binary' => base_path('tests/Fixtures/fake-ytdlp.sh'),
            'sannara.rate_limits.downloads' => 100,
            'sannara.rate_limits.status' => 1000,
            'sannara.retention_minutes' => 30,
        ]);
    }

    private function user(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'email_verified_at' => now(),
            'plan' => 'free',
        ], $attributes));
    }

    public function test_a_guest_cannot_start_a_download(): void
    {
        Queue::fake();

        $this->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-360',
        ])->assertStatus(401);
    }

    public function test_an_unverified_user_cannot_start_a_download(): void
    {
        Queue::fake();

        $this->actingAs($this->user(['email_verified_at' => null]))
            ->postJson('/api/downloads', [
                'url' => 'https://example.com/watch?v=abc',
                'format' => 'video-360',
            ])->assertStatus(403);
    }

    public function test_it_queues_a_download_and_returns_its_state(): void
    {
        Queue::fake();

        $response = $this->actingAs($this->user())->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-720',
        ]);

        $response->assertStatus(202)
            ->assertJsonPath('download.status', 'queued')
            ->assertJsonPath('download.progress', 0);

        Queue::assertPushed(DownloadMedia::class);
    }

    public function test_it_rejects_an_unknown_format(): void
    {
        Queue::fake();

        $this->actingAs($this->user())->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-9999',
        ])->assertStatus(422)->assertJsonValidationErrors('format');
    }

    public function test_the_whole_download_runs_and_serves_a_signed_file(): void
    {
        config(['queue.default' => 'sync']);

        $user = $this->user();

        $id = $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-360',
        ])->json('download.id');

        $state = app(DownloadRepository::class)->find($id);

        $this->assertSame('finished', $state->status);
        $this->assertSame(100.0, $state->progress);
        $this->assertSame('test-clip.mp4', $state->filename);
        $this->assertSame($user->id, $state->userId);

        $this->actingAs($user)->getJson("/api/downloads/{$id}")
            ->assertOk()
            ->assertJsonPath('download.status', 'finished')
            ->assertJsonPath('download.size', 2048);

        $url = $this->actingAs($user)->getJson("/api/downloads/{$id}")->json('download.download_url');

        $this->actingAs($user)->get($url)->assertOk();
    }

    public function test_cancel_marks_the_download_canceled(): void
    {
        Queue::fake();

        $user = $this->user();

        $id = $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'audio-mp3',
        ])->json('download.id');

        $this->actingAs($user)->deleteJson("/api/downloads/{$id}")
            ->assertOk()
            ->assertJsonPath('download.status', 'canceled');

        $this->assertTrue(app(DownloadRepository::class)->cancelRequested($id));
    }

    public function test_unknown_downloads_are_a_404(): void
    {
        $this->actingAs($this->user())->getJson('/api/downloads/01JUNK')->assertNotFound();
    }

    public function test_an_unsigned_file_link_is_refused(): void
    {
        $this->actingAs($this->user())->get('/downloads/01JUNK/file')->assertForbidden();
    }
}
