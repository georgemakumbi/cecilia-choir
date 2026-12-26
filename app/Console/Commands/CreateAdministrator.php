<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class CreateAdministrator extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an administrator account and assign an existing role';

    public function handle(): int
    {
        $roles = Role::query()->where('guard_name', 'web')->orderBy('name')->pluck('name')->all();

        if ($roles === []) {
            $this->error('No administrator roles exist. Run the database seeders first.');

            return self::FAILURE;
        }

        $name = trim($this->ask('Administrator name'));
        $email = mb_strtolower(trim($this->ask('Administrator email')));

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Enter a name and a valid email address.');

            return self::FAILURE;
        }

        if (User::query()->where('email', $email)->exists()) {
            $this->error('An account already uses that email address.');

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimum 12 characters)');

        if (! is_string($password) || mb_strlen($password) < 12) {
            $this->error('The password must contain at least 12 characters.');

            return self::FAILURE;
        }

        $roleName = $this->choice('Administrator role', $roles);

        DB::transaction(function () use ($name, $email, $password, $roleName): void {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);

            $user->assignRole($roleName);
        });

        $this->info("Administrator {$email} created with the {$roleName} role.");

        return self::SUCCESS;
    }
}
