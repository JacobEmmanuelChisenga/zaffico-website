<?php

namespace Database\Factories;

use App\Enums\GalleryItemType;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gallery_album_id' => GalleryAlbum::factory(),
            'type' => GalleryItemType::Image,
            'image_path' => 'gallery/items/'.fake()->uuid().'.jpg',
            'caption' => fake()->sentence(6),
            'sort_order' => 0,
        ];
    }

    public function video(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => GalleryItemType::Video,
            'image_path' => null,
            'video_url' => 'https://www.youtube.com/watch?v='.fake()->regexify('[A-Za-z0-9_-]{11}'),
        ]);
    }
}
