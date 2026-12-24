<?php

namespace App\Console\Commands;

use App\Billing\SubscriptionService;
use Illuminate\Console\Command;

final class RenewSubscriptions extends Command
{
    protected $signature = 'sannara:renew-subscriptions';

    protected $description = 'Charge and extend every paid subscription that is due';

    public function handle(SubscriptionService $subscriptions): int
    {
        $due = $subscriptions->dueForRenewal();

        foreach ($due as $user) {
            $subscriptions->renew($user);
            $this->line("Renewed #{$user->id} ({$user->email})");
        }

        $this->info("Renewed {$due->count()} subscription(s).");

        return self::SUCCESS;
    }
}
