<?php

namespace App\Console\Commands;

use App\Modules\Identity\Enums\Role;
use App\Modules\Identity\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('admin:create')]
#[Description('Create a marketplace administrator account')]
class CreateAdmin extends Command
{
    public function handle(): int
    {
        $account = Validator::make([
            'name' => trim((string) $this->ask('Name')),
            'email' => trim((string) $this->ask('Email')),
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        if ($account->fails()) {
            $this->error($account->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Password', false);

        if (! is_string($password) || mb_strlen($password) < 8 || strlen($password) > 72) {
            $this->error('Use a password with at least 8 characters and at most 72 bytes.');

            return self::FAILURE;
        }

        if ($password !== $this->secret('Confirm password', false)) {
            $this->error('The passwords must match.');

            return self::FAILURE;
        }

        User::create([
            ...$account->validated(),
            'password' => $password,
            'role' => Role::ADMIN,
        ]);

        $this->info('Administrator account created.');

        return self::SUCCESS;
    }
}
