<?php

namespace Database\Factories;

use App\Enums\DocumentCategory;
use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->words(4, true)),
            'category' => fake()->randomElement(DocumentCategory::cases()),
            'file_path' => 'documents/'.fake()->uuid().'.pdf',
            'published_at' => fake()->dateTimeBetween('-2 years', 'now'),
            'is_published' => true,
        ];
    }
}
