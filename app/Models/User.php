<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_blocked' => 'boolean',
            'blocked_at' => 'datetime',
            'subscription_ends_at' => 'datetime',
            'subscription_renews_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Download, $this>
     */
    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
    }

    /**
     * @return HasMany<Subscription, $this>
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * @return HasOne<Subscription, $this>
     */
    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->latestOfMany();
    }

    public function hasActiveSubscription(): bool
    {
        return $this->currentPlan() !== 'free'
            && $this->subscription_ends_at !== null
            && $this->subscription_ends_at->isFuture();
    }

    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    /**
     * The plan actually in force: a paid plan that lapsed falls back to free.
     */
    public function currentPlan(): string
    {
        if ($this->plan === 'free') {
            return 'free';
        }

        if ($this->subscription_ends_at !== null && $this->subscription_ends_at->isPast()) {
            return 'free';
        }

        return array_key_exists($this->plan, config('sannara.plans')) ? $this->plan : 'free';
    }

    /**
     * @return array<string, mixed>
     */
    public function planLimits(): array
    {
        $plan = $this->currentPlan();

        return [
            'label' => config('sannara.plans.'.$plan.'.label'),
            'daily_downloads' => app(\App\Settings\Settings::class)->int('sannara.plans.'.$plan.'.daily_downloads', 0),
            'max_height' => app(\App\Settings\Settings::class)->int('sannara.plans.'.$plan.'.max_height', 360),
            'priority' => (bool) config('sannara.plans.'.$plan.'.priority'),
            'ads' => (bool) config('sannara.plans.'.$plan.'.ads'),
            'price_cents' => app(\App\Settings\Settings::class)->int('sannara.plans.'.$plan.'.price_cents', 0),
            'currency' => config('sannara.plans.'.$plan.'.currency'),
        ];
    }

    public function isBlocked(): bool
    {
        return $this->is_blocked === true;
    }

    public function dailyDownloadLimit(): int
    {
        return (int) $this->planLimits()['daily_downloads'];
    }

    public function maxHeight(): int
    {
        return (int) $this->planLimits()['max_height'];
    }

    public function downloadsToday(): int
    {
        return $this->downloads()
            ->where('created_at', '>=', Carbon::now()->startOfDay())
            ->count();
    }

    public function remainingDownloadsToday(): int
    {
        return max(0, $this->dailyDownloadLimit() - $this->downloadsToday());
    }
}
