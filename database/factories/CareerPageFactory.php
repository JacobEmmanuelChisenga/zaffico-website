<?php

namespace Database\Factories;

use App\Models\CareerPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CareerPage>
 */
class CareerPageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => CareerPage::DEFAULT_SLUG,
            'lead' => fake()->sentence(),
            'intro' => '<p>'.fake()->paragraph().'</p>',
            'how_to_apply' => '<p>'.fake()->paragraph().'</p>',
            'contact_email' => fake()->safeEmail(),
        ];
    }
}
