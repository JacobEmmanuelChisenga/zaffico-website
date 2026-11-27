<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Default CMS logins for local and staging (password: password).
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $accounts = [
            [
                'email' => 'superadmin@zaffico.co.zm',
                'name' => 'Zaffico Super Admin',
                'is_super_admin' => true,
            ],
            [
                'email' => 'admin@zaffico.co.zm',
                'name' => 'Zaffico Admin',
                'is_super_admin' => false,
            ],
        ];

        foreach ($accounts as $account) {
            User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $password,
                    'email_verified_at' => now(),
                    'is_admin' => true,
                    'is_super_admin' => $account['is_super_admin'],
                ],
            );
        }
    }
}