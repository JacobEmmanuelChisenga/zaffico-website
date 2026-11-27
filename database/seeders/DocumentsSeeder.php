<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DocumentsSeeder extends Seeder
{
    public function run(): void
    {
        (new ContentSeeder)->seedDocuments();
    }
}
