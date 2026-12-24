<?php

namespace Tests\Feature;

use App\Models\Download;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * The most common bug in download sites: a link that works for whoever holds
 * it. These tests pin the owner down.
 */
class DownloadOwnershipTest extends TestCase
{
    use RefreshDatabase;

    private function finishedDownloadFor(User $owner): Download
    {
        Storage::disk(config('sannara.disk'))->put('downloads/test/file.mp4', 'video-bytes');

        return Download::query()->create([
            'user_id' => $owner->id,
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-360',
            'status' => 'finished',
            'progress' => 100,
            'filename' => 'file.mp4',
            'size' => 11,
            'path' => 'downloads/test/file.mp4',
            'expires_at' => now()->addMinutes(30),
        ]);
    }

    private function signedUrl(Download $download): string
    {
        return URL::temporarySignedRoute('downloads.file', $download->expires_at, [
            'download' => $download->id,
            'user' => $download->user_id,
        ]);
    }

    public function test_the_owner_can_download_the_file(): void
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $download = $this->finishedDownloadFor($owner);

        $this->actingAs($owner)
            ->get($this->signedUrl($download))
            ->assertOk();
    }

    public function test_another_user_with_the_signed_link_is_refused(): void
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $intruder = User::factory()->create(['email_verified_at' => now()]);
        $download = $this->finishedDownloadFor($owner);

        $this->actingAs($intruder)
            ->get($this->signedUrl($download))
            ->assertForbidden();
    }

    public function test_a_guest_with_the_signed_link_does_not_get_the_file(): void
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $download = $this->finishedDownloadFor($owner);

        $response = $this->get($this->signedUrl($download));

        $this->assertTrue(in_array($response->status(), [302, 403], true));
        $response->assertDontSee('video-bytes');
    }

    public function test_a_tampered_user_parameter_breaks_the_signature(): void
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $intruder = User::factory()->create(['email_verified_at' => now()]);
        $download = $this->finishedDownloadFor($owner);

        $url = str_replace('user='.$owner->id, 'user='.$intruder->id, $this->signedUrl($download));

        $this->actingAs($intruder)->get($url)->assertForbidden();
    }

    public function test_another_user_cannot_read_someone_elses_download_state(): void
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $intruder = User::factory()->create(['email_verified_at' => now()]);
        $download = $this->finishedDownloadFor($owner);

        $this->actingAs($intruder)
            ->getJson('/api/downloads/'.$download->id)
            ->assertNotFound();
    }

    public function test_another_user_cannot_cancel_someone_elses_download(): void
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $intruder = User::factory()->create(['email_verified_at' => now()]);
        $download = $this->finishedDownloadFor($owner);

        $this->actingAs($intruder)
            ->deleteJson('/api/downloads/'.$download->id)
            ->assertNotFound();

        $this->assertFalse((bool) $download->fresh()->cancel_requested);
    }

    public function test_my_downloads_only_lists_my_own(): void
    {
        $owner = User::factory()->create(['email_verified_at' => now()]);
        $intruder = User::factory()->create(['email_verified_at' => now()]);

        $mine = $this->finishedDownloadFor($owner);
        $theirs = Download::query()->create([
            'user_id' => $intruder->id,
            'url' => 'https://example.com/other',
            'format' => 'video-360',
            'status' => 'queued',
            'progress' => 0,
        ]);

        $response = $this->actingAs($owner)->get('/my-downloads');

        $response->assertOk();
        $this->assertStringContainsString($mine->id, $response->getContent());
        $this->assertStringNotContainsString($theirs->id, $response->getContent());
    }
}
