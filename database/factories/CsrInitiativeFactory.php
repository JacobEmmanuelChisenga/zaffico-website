<?php

namespace Database\Factories;

use App\Models\CsrInitiative;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CsrInitiative>
 */
class CsrInitiativeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->sentence(3), '.'),
            'theme' => fake()->optional()->words(3, true),
            'subtitle' => fake()->optional()->sentence(),
            'summary' => fake()->paragraph(2),
            'body' => collect(fake()->paragraphs(2))->map(fn (string $p) => "<p>{$p}</p>")->implode(''),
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
}
