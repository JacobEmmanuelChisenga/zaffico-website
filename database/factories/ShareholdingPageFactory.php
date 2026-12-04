<?php

namespace Database\Factories;

use App\Models\ShareholdingPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShareholdingPage>
 */
class ShareholdingPageFactory extends Factory
{
    protected $model = ShareholdingPage::class;

    public function definition(): array
    {
        $structure = config('zaffico.shareholding_structure');

        return [
            'slug' => ShareholdingPage::DEFAULT_SLUG,
            'lead' => $structure['lead'],
            'intro_paragraphs' => $structure['intro'],
        ];
    }
}
