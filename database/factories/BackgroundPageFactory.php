<?php

namespace Database\Factories;

use App\Models\BackgroundPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BackgroundPage>
 */
class BackgroundPageFactory extends Factory
{
    protected $model = BackgroundPage::class;

    public function definition(): array
    {
        return [
            'slug' => BackgroundPage::DEFAULT_SLUG,
            'intro_eyebrow' => 'Who we are',
            'intro_title' => 'Zambia\'s largest forestry company',
            'intro_body' => 'ZAFFICO PLC is the country\'s largest forestry company.',
            'facts' => [
                ['value' => '1982', 'label' => 'Year of incorporation'],
            ],
        ];
    }
}
