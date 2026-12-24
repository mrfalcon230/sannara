<?php

namespace App\Billing;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use InvalidArgumentException;

final class SubscriptionService
{
    public function __construct(private readonly SandboxGateway $gateway) {}

    /**
     * @return array{subscription: Subscription, reference: string}
     */
    public function subscribe(User $user, string $plan, int $days = 30): array
    {
        $plans = config('sannara.plans');

        if (! isset($plans[$plan]) || $plan === 'free') {
            throw new InvalidArgumentException('خطة غير معروفة.');
        }

        $price = (int) $plans[$plan]['price_cents'];
        $currency = (string) $plans[$plan]['currency'];

        $reference = $this->gateway->charge($user, $plan, $price, $currency);

        $startsAt = Carbon::now();
        $endsAt = $startsAt->copy()->addDays($days);

        $subscription = Subscription::query()->create([
            'user_id' => $user->id,
            'plan' => $plan,
            'status' => 'active',
            'price_cents' => $price,
            'currency' => $currency,
            'provider' => 'sandbox',
            'provider_reference' => $reference,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'renews_at' => $endsAt,
        ]);

        $user->forceFill([
            'plan' => $plan,
            'subscription_ends_at' => $endsAt,
            'subscription_renews_at' => $endsAt,
        ])->save();

        return ['subscription' => $subscription, 'reference' => $reference];
    }

    /**
     * Access continues until the period the user already paid for runs out.
     */
    public function cancel(User $user): void
    {
        $user->subscriptions()
            ->where('status', 'active')
            ->update(['status' => 'canceled', 'canceled_at' => Carbon::now(), 'renews_at' => null]);

        $user->forceFill(['subscription_renews_at' => null])->save();
    }

    public function renew(User $user): Subscription
    {
        $plan = $user->plan;

        $current = $user->subscriptions()->where('status', 'active')->latest()->first()
            ?? $user->subscriptions()->latest()->first();

        $price = (int) (config('sannara.plans.'.$plan.'.price_cents') ?? 0);
        $currency = (string) (config('sannara.plans.'.$plan.'.currency') ?? 'EGP');

        $reference = $this->gateway->charge($user, $plan, $price, $currency);

        $base = $user->subscription_ends_at !== null && $user->subscription_ends_at->isFuture()
            ? $user->subscription_ends_at->copy()
            : Carbon::now();

        $endsAt = $base->addDays(30);

        $current?->forceFill([
            'status' => 'active',
            'renews_at' => $endsAt,
            'ends_at' => $endsAt,
            'provider_reference' => $reference,
        ])->save();

        $user->forceFill([
            'plan' => $plan,
            'subscription_ends_at' => $endsAt,
            'subscription_renews_at' => $endsAt,
        ])->save();

        return $current ?? Subscription::query()->create([
            'user_id' => $user->id,
            'plan' => $plan,
            'status' => 'active',
            'price_cents' => $price,
            'currency' => $currency,
            'provider' => 'sandbox',
            'provider_reference' => $reference,
            'starts_at' => Carbon::now(),
            'ends_at' => $endsAt,
            'renews_at' => $endsAt,
        ]);
    }

    /**
     * Users whose paid period has run out and who did not cancel.
     *
     * @return Collection<int, User>
     */
    public function dueForRenewal(): Collection
    {
        return User::query()
            ->where('plan', '!=', 'free')
            ->whereNotNull('subscription_renews_at')
            ->where('subscription_renews_at', '<=', Carbon::now())
            ->whereDoesntHave('subscriptions', fn ($query) => $query->whereNotNull('canceled_at'))
            ->get();
    }
}
