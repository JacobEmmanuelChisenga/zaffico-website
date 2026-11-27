<?php

namespace App\Models;

use App\Enums\GalleryItemType;
use App\Models\Concerns\DeletesFiles;
use App\Support\PublicMedia;
use Database\Factories\GalleryItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['gallery_album_id', 'type', 'image_path', 'video_url', 'caption', 'sort_order'])]
class GalleryItem extends Model
{
    /** @use HasFactory<GalleryItemFactory> */
    use DeletesFiles, HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'sort_order' => 0,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => GalleryItemType::class,
        ];
    }

    public function fileAttributes(): array
    {
        return ['image_path'];
    }

    public function imageUrl(): ?string
    {
        if ($this->type !== GalleryItemType::Image || blank($this->image_path)) {
            return null;
        }

        return PublicMedia::url($this->image_path);
    }

    /**
     * @return BelongsTo<GalleryAlbum, $this>
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'gallery_album_id');
    }
}
