<?php

namespace Database\Factories;

use App\Enums\TeamGroup;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TeamMember>
 */
class TeamMemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'position' => fake()->jobTitle(),
            'group' => TeamGroup::Management,
            'bio' => fake()->paragraph(4),
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    public function board(): static
    {
        return $this->state(fn (array $attributes) => [
            'group' => TeamGroup::Board,
        ]);
    }
}
