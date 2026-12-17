<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PromoteUserToAdmin extends Command
{
    protected $signature = 'app:make-admin {email : Email of an existing user}';

    protected $description = 'Grant administrator access to an existing account';

    public function handle(): int
    {
        $user = User::where('email', strtolower($this->argument('email')))->first();

        if (! $user) {
            $this->error('No user exists with that email address.');

            return self::FAILURE;
        }

        if ($user->is_admin) {
            $this->info('This account is already an administrator.');

            return self::SUCCESS;
        }

        $user->forceFill(['is_admin' => true])->save();

        $this->info("Administrator access granted to {$user->email}.");

        return self::SUCCESS;
    }
}
