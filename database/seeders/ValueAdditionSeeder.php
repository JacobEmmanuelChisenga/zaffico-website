<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ValueAdditionSeeder extends Seeder
{
    public function run(): void
    {
        (new ContentSeeder)->seedValueAddition();
    }
}
