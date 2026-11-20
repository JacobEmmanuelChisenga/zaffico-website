<?php

namespace Database\Seeders;

use App\Models\User;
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

        User::factory()->superAdmin()->create([
            'name' => 'Test Admin',
            'email' => 'test@example.com',
        ]);

        $this->call(ContentSeeder::class);
    }
}
