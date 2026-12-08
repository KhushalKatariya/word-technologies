<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an administrator account using interactive prompts';

    public function handle(): int
    {
        $name = $this->ask('Administrator name');
        $email = $this->ask('Administrator email');
        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            ['name' => ['required', 'string', 'max:190'], 'email' => ['required', 'email', 'max:190', 'unique:users,email']],
        );

        if ($validator->fails()) {
            $this->components->error($validator->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimum 12 characters)');
        Validator::make(['password' => $password], ['password' => ['required', Password::min(12)]])->validate();
        $confirmation = $this->secret('Confirm password');
        if (! hash_equals((string) $password, (string) $confirmation)) {
            $this->components->error('Passwords do not match.');

            return self::FAILURE;
        }

        $user = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);
        $user->forceFill(['is_admin' => true])->save();

        $this->components->info('Administrator account created.');

        return self::SUCCESS;
    }
}
