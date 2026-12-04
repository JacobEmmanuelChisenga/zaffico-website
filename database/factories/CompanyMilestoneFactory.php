<?php

namespace Database\Factories;

use App\Models\CompanyMilestone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompanyMilestone>
 */
class CompanyMilestoneFactory extends Factory
{
    protected $model = CompanyMilestone::class;

    public function definition(): array
    {
        return [
            'year' => (string) fake()->year(),
            'date_label' => fake()->year(),
            'title' => fake()->sentence(3),
            'image' => 'luse-listing.jpg',
            'image_alt' => fake()->sentence(),
            'body' => '<p>'.fake()->paragraph().'</p>',
            'sort_order' => 0,
            'is_published' => true,
        ];
    }
}
