<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->warn('Sample data is not seeded in production. Use `php artisan zaffico:create-admin --super` instead.');

            return;
        }

        $this->call(AdminUserSeeder::class);
        $this->call(ContentSeeder::class);
    }
}
