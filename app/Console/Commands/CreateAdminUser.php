<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdminUser extends Command
{
    protected $signature = 'cirms:create-admin';

    protected $description = 'Create an administrator account (public registration can never create one)';

    public function handle(): int
    {
        $name     = $this->ask('Full name');
        $email    = $this->ask('Email address');
        $password = $this->secret('Password (minimum 8 characters, input is hidden)');
        $confirm  = $this->secret('Confirm password');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirm],
            [
                'name'     => ['required', 'string', 'max:255'],
                'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'confirmed', Password::min(8)],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        // forceFill: the approval fields are deliberately NOT mass-assignable on the model.
        $user = (new User)->forceFill([
            'name'                => $name,
            'email'               => $email,
            'password'            => $password,   // hashed automatically by the model's cast
            'email_verified_at'   => now(),
            'registration_status' => 'approved',
            'is_active'           => true,
        ]);
        $user->save();

        $user->assignRole('admin');

        $this->info("Administrator created: {$email}");

        return self::SUCCESS;
    }
}
