<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

final class MakeAdmin extends Command
{
    protected $signature = 'sannara:make-admin {email : Email of an existing account}';

    protected $description = 'Give an existing account access to the admin panel';

    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if ($user === null) {
            $this->error('مفيش حساب بالإيميل ده. اعمل حساب من الموقع الأول.');

            return self::FAILURE;
        }

        $user->forceFill(['is_admin' => true])->save();

        $this->info("{$user->email} بقى أدمن.");

        return self::SUCCESS;
    }
}
