<?php

namespace Database\Factories;

use App\Models\CareerOpening;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CareerOpening>
 */
class CareerOpeningFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'department' => fake()->optional()->randomElement(['Plantations', 'Human Resources', 'Finance', 'Commercial']),
            'location' => fake()->optional()->randomElement(['Ndola', 'Kalulushi', 'Lusaka']),
            'employment_type' => fake()->optional()->randomElement(['Full-time', 'Contract', 'Internship']),
            'summary' => fake()->paragraph(2),
            'body' => collect(fake()->paragraphs(3))->map(fn (string $p) => "<p>{$p}</p>")->implode(''),
            'closes_at' => fake()->optional()->dateTimeBetween('+1 week', '+3 months'),
            'sort_order' => fake()->numberBetween(0, 10),
            'published_at' => fake()->dateTimeBetween('-1 month', '-1 day'),
            'is_published' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'closes_at' => today()->subDay(),
        ]);
    }
}
