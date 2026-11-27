<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CsrInitiativeSeeder extends Seeder
{
    public function run(): void
    {
        (new ContentSeeder)->seedCsr();
    }
}
