<?php

namespace Database\Seeders;

use App\Models\CareerOpening;
use App\Models\CareerPage;
use Illuminate\Database\Seeder;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        CareerPage::content();

        CareerOpening::query()->updateOrCreate(
            ['slug' => 'graduate-forestry-trainee'],
            [
                'title' => 'Graduate Forestry Trainee',
                'department' => 'Plantations',
                'location' => 'Ndola',
                'employment_type' => 'Full-time',
                'summary' => 'Support nursery and plantation operations while completing structured on-the-job training across Zaffico Plc forest estates.',
                'body' => '<p>Successful candidates rotate through silviculture, fire management and harvesting teams. A degree or diploma in forestry, environmental science or a related field is required.</p>',
                'application_email' => null,
                'closes_at' => now()->addMonths(2)->toDateString(),
                'sort_order' => 1,
                'is_published' => true,
                'published_at' => now()->subWeek(),
            ]
        );
    }
}
