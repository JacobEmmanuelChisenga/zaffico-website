<?php

namespace Database\Seeders;

use App\Models\BackgroundPage;
use App\Models\CompanyMilestone;
use App\Models\ShareholdingEntry;
use App\Models\ShareholdingPage;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::content();
        ShareholdingPage::content();
        BackgroundPage::content();

        $holdings = config('zaffico.shareholding_structure.holdings', []);

        foreach ($holdings as $index => $holding) {
            ShareholdingEntry::query()->updateOrCreate(
                ['short_name' => $holding['short_name']],
                [
                    'name' => $holding['name'],
                    'percent' => $holding['percent'],
                    'detail' => $holding['detail'] ?? null,
                    'color' => $holding['color'] ?? '#4a8f3c',
                    'sort_order' => $index * 10,
                    'is_published' => true,
                ],
            );
        }

        $milestones = require __DIR__.'/data/company_milestones.php';

        foreach ($milestones as $milestone) {
            CompanyMilestone::query()->updateOrCreate(
                ['title' => $milestone['title'], 'year' => $milestone['year']],
                $milestone + ['is_published' => true],
            );
        }
    }
}
