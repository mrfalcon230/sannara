<?php

namespace Tests\Feature;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    private function user(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'email_verified_at' => now(),
            'plan' => 'free',
        ], $attributes));
    }

    public function test_a_user_can_subscribe_to_the_paid_plan(): void
    {
        $user = $this->user();

        $this->actingAs($user)
            ->post(route('checkout.store', 'pro'))
            ->assertRedirect(route('downloads.index'));

        $user->refresh();

        $this->assertSame('pro', $user->plan);
        $this->assertSame('pro', $user->currentPlan());
        $this->assertTrue($user->hasActiveSubscription());
        $this->assertNotNull($user->subscription_ends_at);
        $this->assertTrue($user->subscription_ends_at->isFuture());

        $subscription = Subscription::query()->firstWhere('user_id', $user->id);

        $this->assertNotNull($subscription);
        $this->assertSame('active', $subscription->status);
        $this->assertSame('sandbox', $subscription->provider);
        $this->assertStringStartsWith('sbx_', (string) $subscription->provider_reference);
        $this->assertSame((int) config('sannara.plans.pro.price_cents'), $subscription->price_cents);
    }

    public function test_the_free_plan_cannot_be_bought(): void
    {
        $this->actingAs($this->user())->post(route('checkout.store', 'free'))->assertNotFound();
        $this->actingAs($this->user())->post(route('checkout.store', 'gold'))->assertNotFound();
    }

    public function test_a_guest_cannot_check_out(): void
    {
        $this->post(route('checkout.store', 'pro'))->assertRedirect(route('login'));
    }

    public function test_cancelling_keeps_access_until_the_paid_period_ends(): void
    {
        $user = $this->user();
        $this->actingAs($user)->post(route('checkout.store', 'pro'));

        $endsAt = $user->fresh()->subscription_ends_at;

        $this->actingAs($user)->post(route('subscription.cancel'))->assertRedirect(route('downloads.index'));

        $user->refresh();

        $this->assertSame('pro', $user->currentPlan());
        $this->assertNull($user->subscription_renews_at);
        $this->assertSame($endsAt->timestamp, $user->subscription_ends_at->timestamp);
        $this->assertSame('canceled', Subscription::query()->first()->status);
    }

    public function test_the_renewal_command_extends_a_due_subscription(): void
    {
        $user = $this->user([
            'plan' => 'pro',
            'subscription_ends_at' => now()->subDay(),
            'subscription_renews_at' => now()->subDay(),
        ]);

        Subscription::query()->create([
            'user_id' => $user->id,
            'plan' => 'pro',
            'status' => 'active',
            'price_cents' => 4900,
            'currency' => 'EGP',
            'provider' => 'sandbox',
            'starts_at' => now()->subMonth(),
            'ends_at' => now()->subDay(),
            'renews_at' => now()->subDay(),
        ]);

        $this->artisan('sannara:renew-subscriptions')->assertSuccessful();

        $user->refresh();

        $this->assertTrue($user->subscription_ends_at->isFuture());
        $this->assertTrue($user->subscription_renews_at->isFuture());
        $this->assertSame('pro', $user->currentPlan());
    }

    public function test_the_renewal_command_skips_cancelled_subscriptions(): void
    {
        $user = $this->user([
            'plan' => 'pro',
            'subscription_ends_at' => now()->subDay(),
            'subscription_renews_at' => now()->subDay(),
        ]);

        Subscription::query()->create([
            'user_id' => $user->id,
            'plan' => 'pro',
            'status' => 'canceled',
            'price_cents' => 4900,
            'currency' => 'EGP',
            'provider' => 'sandbox',
            'canceled_at' => now()->subDays(3),
            'starts_at' => now()->subMonth(),
            'ends_at' => now()->subDay(),
        ]);

        $this->artisan('sannara:renew-subscriptions')->assertSuccessful();

        $this->assertTrue($user->fresh()->subscription_ends_at->isPast());
        $this->assertSame('free', $user->fresh()->currentPlan());
    }
}
