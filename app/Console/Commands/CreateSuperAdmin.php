<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

#[Signature('app:create-super-admin {email : Email address for the super admin}')]
#[Description('Create a protected super-admin account')]
class CreateSuperAdmin extends Command
{
    public function handle(): int
    {
        $name = $this->ask('Super admin name');
        $password = $this->secret('Password (minimum 12 characters with upper, lower, number, and symbol)');
        $passwordConfirmation = $this->secret('Confirm password');

        if ($password !== $passwordConfirmation) {
            $this->error('The password confirmation does not match.');

            return self::FAILURE;
        }

        $validated = Validator::make([
            'name' => $name,
            'email' => $this->argument('email'),
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ])->validate();

        $user = new User;
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = $validated['password'];
        $user->role = UserRole::SuperAdmin;
        $user->save();

        $this->info("Super admin account created for {$user->email}.");

        return self::SUCCESS;
    }
}
