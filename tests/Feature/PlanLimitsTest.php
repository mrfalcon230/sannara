<?php

namespace Tests\Feature;

use App\Models\Download;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PlanLimitsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'sannara.yt_dlp_binary' => base_path('tests/Fixtures/fake-ytdlp.sh'),
            'sannara.rate_limits.downloads' => 100,
            'sannara.rate_limits.status' => 1000,
        ]);
    }

    private function user(string $plan = 'free', array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'email_verified_at' => now(),
            'plan' => $plan,
        ], $attributes));
    }

    public function test_the_free_plan_stops_at_its_daily_limit(): void
    {
        Queue::fake();

        $user = $this->user();

        $limit = (int) config('sannara.plans.free.daily_downloads');

        foreach (range(1, $limit) as $ignored) {
            Download::query()->create([
                'user_id' => $user->id,
                'url' => 'https://example.com/watch?v=abc',
                'format' => 'video-360',
                'status' => 'finished',
                'progress' => 100,
                'created_at' => now(),
            ]);
        }

        $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-360',
        ])->assertStatus(429);

        $this->assertSame($limit, $user->downloads()->count());
    }

    public function test_yesterdays_downloads_do_not_count(): void
    {
        Queue::fake();

        $user = $this->user();

        Download::query()->create([
            'user_id' => $user->id,
            'url' => 'https://example.com/old',
            'format' => 'video-360',
            'status' => 'finished',
            'progress' => 100,
            'created_at' => now()->subDay(),
        ]);

        $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-360',
        ])->assertStatus(202);
    }

    public function test_the_free_plan_cannot_ask_for_1080p(): void
    {
        Queue::fake();

        $this->actingAs($this->user())->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-1080',
        ])->assertStatus(422)->assertJsonStructure(['message', 'upgrade']);
    }

    public function test_the_paid_plan_can_ask_for_1080p(): void
    {
        Queue::fake();

        $user = $this->user('pro', ['subscription_ends_at' => now()->addMonth()]);

        $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-1080',
        ])->assertStatus(202);
    }

    public function test_an_expired_paid_plan_falls_back_to_free_limits(): void
    {
        Queue::fake();

        $user = $this->user('pro', ['subscription_ends_at' => now()->subDay()]);

        $this->assertSame('free', $user->currentPlan());

        $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-1080',
        ])->assertStatus(422);
    }

    public function test_a_best_quality_pick_is_capped_instead_of_refused(): void
    {
        Queue::fake();

        $user = $this->user();

        $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-best',
        ])->assertStatus(202);

        $this->assertSame('video-720', $user->downloads()->first()->format);
    }
}
