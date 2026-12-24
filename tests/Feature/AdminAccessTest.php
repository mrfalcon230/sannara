<?php

namespace Tests\Feature;

use App\Models\Download;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email_verified_at' => now(), 'is_admin' => true]);
    }

    private function member(): User
    {
        return User::factory()->create(['email_verified_at' => now(), 'is_admin' => false]);
    }

    /**
     * @return array<int, string>
     */
    private function adminPages(): array
    {
        return [
            route('admin.dashboard'),
            route('admin.users'),
            route('admin.subscriptions'),
            route('admin.downloads'),
            route('admin.settings'),
            route('admin.audit'),
        ];
    }

    public function test_a_guest_is_sent_to_login(): void
    {
        foreach ($this->adminPages() as $page) {
            $this->get($page)->assertRedirect(route('login'));
        }
    }

    public function test_a_normal_user_gets_403_on_every_admin_page(): void
    {
        $member = $this->member();

        foreach ($this->adminPages() as $page) {
            $this->actingAs($member)->get($page)->assertForbidden();
        }
    }

    public function test_a_normal_user_cannot_use_admin_write_endpoints(): void
    {
        $member = $this->member();
        $victim = User::factory()->create();

        $this->actingAs($member)
            ->patch(route('admin.users.update', $victim), ['plan' => 'pro'])
            ->assertForbidden();

        $this->actingAs($member)
            ->put(route('admin.settings.update'), ['sannara_plans_free_daily_downloads' => 999])
            ->assertForbidden();

        $this->actingAs($member)
            ->post(route('admin.users.block', $victim))
            ->assertForbidden();

        $this->actingAs($member)
            ->delete(route('admin.users.destroy', $victim))
            ->assertForbidden();

        $this->actingAs($member)
            ->post(route('admin.subscriptions.grant'), [
                'email' => $victim->email,
                'plan' => 'pro',
                'days' => 30,
            ])
            ->assertForbidden();

        $this->assertSame('free', $victim->fresh()->plan);
        $this->assertFalse($victim->fresh()->is_blocked);
    }

    public function test_an_admin_can_open_every_page(): void
    {
        $admin = $this->admin();

        foreach ($this->adminPages() as $page) {
            $this->actingAs($admin)->get($page)->assertOk();
        }
    }

    public function test_the_admin_link_only_shows_for_admins(): void
    {
        $this->actingAs($this->member())->get('/my-downloads')->assertDontSee(route('admin.dashboard'));
        $this->actingAs($this->admin())->get('/my-downloads')->assertSee(route('admin.dashboard'));
    }
}
