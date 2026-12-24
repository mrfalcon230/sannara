<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email_verified_at' => now(), 'is_admin' => true]);
    }

    public function test_an_admin_can_change_a_users_plan_and_it_is_audited(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($admin)
            ->patch(route('admin.users.update', $user), ['plan' => 'pro', 'days' => 30])
            ->assertRedirect();

        $user->refresh();

        $this->assertSame('pro', $user->plan);
        $this->assertTrue($user->subscription_ends_at->isFuture());

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'user.plan',
            'actor_id' => $admin->id,
            'subject_id' => (string) $user->id,
        ]);
    }

    public function test_an_admin_can_block_and_unblock_a_user(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($admin)->post(route('admin.users.block', $user))->assertRedirect();

        $this->assertTrue($user->fresh()->is_blocked);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.blocked', 'subject_id' => (string) $user->id]);

        $this->actingAs($admin)->post(route('admin.users.block', $user))->assertRedirect();

        $this->assertFalse($user->fresh()->is_blocked);
    }

    public function test_a_blocked_user_cannot_download(): void
    {
        Queue::fake();

        $user = User::factory()->create(['email_verified_at' => now(), 'is_blocked' => true]);

        $this->actingAs($user)->postJson('/api/downloads', [
            'url' => 'https://example.com/watch?v=abc',
            'format' => 'video-360',
        ])->assertStatus(403);
    }

    public function test_an_admin_cannot_block_or_delete_themselves(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.users.block', $admin))->assertForbidden();
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertForbidden();

        $this->assertFalse($admin->fresh()->is_blocked);
    }

    public function test_deleting_a_user_is_audited(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();

        $this->actingAs($admin)->delete(route('admin.users.destroy', $user))->assertRedirect();

        $this->assertModelMissing($user);
        $this->assertDatabaseHas('audit_logs', ['action' => 'user.deleted']);
    }
}
