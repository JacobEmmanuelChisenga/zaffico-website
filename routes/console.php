<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('zaffico:create-admin
    {--name= : Full name}
    {--email= : Login email address}
    {--password= : Password (prompted if omitted)}
    {--super : Allow this admin to manage other admin users}', function () {
    $data = [
        'name' => $this->option('name') ?? text('Name', required: true),
        'email' => $this->option('email') ?? text('Email', required: true),
        'password' => $this->option('password') ?? password('Password (min 12 characters)', required: true),
    ];

    $validator = Validator::make($data, [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:12'],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    $user = User::forceCreate([
        ...$data,
        'email_verified_at' => now(),
        'is_admin' => true,
        'is_super_admin' => (bool) $this->option('super'),
    ]);

    $this->info(($user->is_super_admin ? 'Super Admin' : 'Admin')." {$user->email} created.");

    return 0;
})->purpose('Create a ZAFFICO CMS admin user');
