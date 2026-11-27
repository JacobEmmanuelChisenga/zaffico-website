<?php

namespace Database\Factories;

use App\Models\ValueAdditionSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ValueAdditionSection>
 */
class ValueAdditionSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->sentence(3), '.'),
            'excerpt' => fake()->paragraph(1),
            'body' => collect(fake()->paragraphs(3))->map(fn (string $p) => "<p>{$p}</p>")->implode(''),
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
