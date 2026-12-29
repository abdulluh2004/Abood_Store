<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class RemoveFilamentTestAdmin extends Command
{
    protected $signature = 'app:remove-filament-test-admin';

    protected $description = 'Remove the temporary Filament test administrator in local or testing environments';

    public function handle(): int
    {
        if (! in_array(app()->environment(), ['local', 'testing'], true)) {
            $this->components->error('This command is restricted to local and testing environments.');

            return self::FAILURE;
        }

        $email = env('TEST_ADMIN_EMAIL');

        if (! is_string($email) || $email === '') {
            $this->components->error('Set TEST_ADMIN_EMAIL as a process environment variable.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if (
            ! $user
            || $user->first_name !== 'Filament'
            || $user->last_name !== 'Test Admin'
            || ! str_starts_with((string) $user->email, 'filament-test-')
            || ! str_ends_with((string) $user->email, '@local.test')
        ) {
            $this->components->error('No matching temporary administrator was found.');

            return self::FAILURE;
        }

        $deleted = $user->delete();

        if (! $deleted) {
            $this->components->error('The temporary administrator could not be removed.');

            return self::FAILURE;
        }

        $this->components->info("Temporary test administrator {$email} removed.");

        return self::SUCCESS;
    }
}
