<?php

namespace App\Billing;

use App\Models\User;
use Illuminate\Support\Str;

/**
 * A stand-in payment provider. It never touches the network and it never moves
 * money: every charge succeeds and returns a reference. Swap this class for a
 * real gateway (Paymob, Stripe, ...) behind the same method signature.
 */
final class SandboxGateway
{
    public function charge(User $user, string $plan, int $amountCents, string $currency): string
    {
        return 'sbx_'.Str::lower(Str::random(20));
    }

    public function refund(string $reference): void
    {
        // Nothing to reverse in the sandbox.
    }
}
