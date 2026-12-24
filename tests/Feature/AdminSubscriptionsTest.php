<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSubscriptionsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email_verified_at' => now(), 'is_admin' => true]);
    }

    public function test_an_admin_can_grant_a_subscription_by_email(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($this->admin())
            ->post(route('admin.subscriptions.grant'), [
                'email' => $user->email,
                'plan' => 'pro',
                'days' => 60,
            ])->assertRedirect();

        $user->refresh();

        $this->assertSame('pro', $user->plan);
        $this->assertTrue($user->subscription_ends_at->isFuture());
        $this->assertTrue($user->subscription_ends_at->greaterThan(now()->addDays(59)));
        $this->assertDatabaseHas('audit_logs', ['action' => 'subscription.granted']);
    }

    public function test_an_admin_can_cancel_and_extend(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($admin)->post(route('admin.subscriptions.grant'), [
            'email' => $user->email,
            'plan' => 'pro',
            'days' => 30,
        ]);

        $before = $user->fresh()->subscription_ends_at;

        $this->actingAs($admin)
            ->post(route('admin.subscriptions.extend', $user), ['days' => 30])
            ->assertRedirect();

        $this->assertTrue($user->fresh()->subscription_ends_at->greaterThan($before));

        $this->actingAs($admin)
            ->post(route('admin.subscriptions.cancel', $user))
            ->assertRedirect();

        $this->assertNull($user->fresh()->subscription_renews_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'subscription.canceled']);
    }

    public function test_granting_to_an_unknown_email_fails(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.subscriptions.grant'), [
                'email' => 'nobody@example.com',
                'plan' => 'pro',
                'days' => 30,
            ])->assertSessionHasErrors('email');
    }
}
