<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Download;
use App\Models\Setting;
use App\Models\User;
use App\Settings\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email_verified_at' => now(), 'is_admin' => true]);
    }

    public function test_saving_a_setting_stores_it_and_writes_an_audit_row(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'sannara_plans_free_daily_downloads' => 7,
            'sannara_retention_minutes' => 45,
            'sannara_ads_enabled' => '1',
        ])->assertRedirect();

        $this->assertSame('7', Setting::query()->find('sannara.plans.free.daily_downloads')->value);
        $this->assertSame('45', Setting::query()->find('sannara.retention_minutes')->value);
        $this->assertTrue(app(Settings::class)->bool('sannara.ads.enabled'));

        $audit = AuditLog::query()->where('action', 'settings.update')->get();

        $this->assertGreaterThanOrEqual(3, $audit->count());
        $this->assertSame($admin->id, $audit->first()->actor_id);
        $this->assertNotNull($audit->first()->old_value);
        $this->assertNotNull($audit->first()->new_value);
    }

    public function test_a_saved_limit_changes_what_the_server_allows(): void
    {
        Queue::fake();

        $admin = $this->admin();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'sannara_plans_free_daily_downloads' => 1,
        ])->assertRedirect();

        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-360',
        ])->assertStatus(202);

        $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-360',
        ])->assertStatus(429);
    }

    public function test_an_invalid_value_is_rejected(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), [
            'sannara_plans_free_max_height' => 9999,
        ])->assertSessionHasErrors();

        $this->assertNull(Setting::query()->find('sannara.plans.free.max_height'));
    }

    public function test_unknown_keys_are_ignored(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), [
            'sannara.yt_dlp_binary' => '/bin/rm',
        ])->assertRedirect();

        $this->assertNull(Setting::query()->find('sannara.yt_dlp_binary'));
        $this->assertSame('yt-dlp', config('sannara.yt_dlp_binary'));
    }

    public function test_a_blocked_domain_is_refused_and_an_allow_list_restricts_everything_else(): void
    {
        Queue::fake();

        $admin = $this->admin();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'sannara_domains_blocked' => "tiktok.com",
        ])->assertRedirect();

        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://www.tiktok.com/@user/video/123',
            'format' => 'video-360',
        ])->assertStatus(422)->assertJsonValidationErrors('url');

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'sannara_domains_blocked' => '',
            'sannara_domains_allowed' => "youtube.com",
        ])->assertRedirect();

        $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://vimeo.com/12345',
            'format' => 'video-360',
        ])->assertStatus(422)->assertJsonValidationErrors('url');
    }

    public function test_the_site_keeps_working_when_the_settings_table_is_empty(): void
    {
        $this->assertSame(30, app(Settings::class)->int('sannara.retention_minutes', 30));
        $this->assertSame((int) config('sannara.plans.free.daily_downloads'), app(Settings::class)->int('sannara.plans.free.daily_downloads', 0));
    }
}
