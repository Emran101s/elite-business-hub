<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

// There is no public registration: accounts are created from the server.
Artisan::command('orbit:create-user', function () {
    $data = [
        'name' => text('Name', required: true),
        'email' => text('Email', required: true),
        'password' => password('Password (at least 12 characters)', required: true),
    ];

    $validator = Validator::make($data, [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', Password::min(12)],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }

        return 1;
    }

    $hasAdmin = User::where('role', 'admin')->where('status', '!=', 'Inactive')->exists();
    $data['role'] = confirm('Is this account an Administrator?', default: ! $hasAdmin) ? 'admin' : 'staff';

    User::create($data);
    $this->info('Account created.');

    return 0;
})->purpose('Create an ORBIT sign-in account');
