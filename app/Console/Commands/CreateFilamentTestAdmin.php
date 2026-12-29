<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateFilamentTestAdmin extends Command
{
    protected $signature = 'app:create-filament-test-admin';

    protected $description = 'Create a temporary Filament test administrator in local or testing environments';

    public function handle(): int
    {
        if (! in_array(app()->environment(), ['local', 'testing'], true)) {
            $this->components->error('This command is restricted to local and testing environments.');

            return self::FAILURE;
        }

        $email = env('TEST_ADMIN_EMAIL');
        $password = env('TEST_ADMIN_PASSWORD');

        if (! is_string($email) || $email === '' || ! is_string($password) || $password === '') {
            $this->components->error('Set TEST_ADMIN_EMAIL and TEST_ADMIN_PASSWORD as process environment variables.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->components->error('A user with that email already exists. Existing accounts were not modified.');

            return self::FAILURE;
        }

        $user = User::forceCreate([
            'first_name' => 'Filament',
            'last_name' => 'Test Admin',
            'email' => $email,
            'password' => Hash::make($password),
        ]);
        $user->forceFill(['is_admin' => '1'])->save();

        $this->components->info("Temporary test administrator created for {$email}. It was not added to source control.");

        return self::SUCCESS;
    }
}
