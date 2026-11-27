<?php

namespace Database\Factories;

use App\Models\Plantation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plantation>
 */
class PlantationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->words(2, true).' Plantation',
            'location' => fake()->city().', Zambia',
            'excerpt' => fake()->paragraph(2),
            'body' => collect(fake()->paragraphs(4))->map(fn (string $p) => "<p>{$p}</p>")->implode(''),
            'sort_order' => fake()->numberBetween(0, 20),
            'published_at' => fake()->dateTimeBetween('-1 year', '-1 day'),
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => true,
            'published_at' => fake()->dateTimeBetween('+1 day', '+1 month'),
        ]);
    }
}
