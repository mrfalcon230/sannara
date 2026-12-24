<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MakeAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_promotes_an_existing_account(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->artisan('sannara:make-admin', ['email' => $user->email])->assertSuccessful();

        $this->assertTrue($user->fresh()->isAdmin());
    }

    public function test_it_fails_for_an_unknown_email(): void
    {
        $this->artisan('sannara:make-admin', ['email' => 'nobody@example.com'])->assertFailed();
    }
}
