<?php

namespace App\Models;

use App\Models\Concerns\DeletesFiles;
use App\Models\Concerns\HasSlug;
use App\Support\PublicMedia;
use Database\Factories\GalleryAlbumFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @method static Builder<GalleryAlbum> published()
 */
#[Fillable(['title', 'slug', 'description', 'cover_image', 'is_published'])]
class GalleryAlbum extends Model
{
    /** @use HasFactory<GalleryAlbumFactory> */
    use DeletesFiles, HasFactory, HasSlug;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_published' => true,
    ];

    protected static function booted(): void
    {
        // Delete items through Eloquent so their image files are removed too.
        static::deleting(function (GalleryAlbum $album) {
            $album->items()->get()->each->delete();
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function fileAttributes(): array
    {
        return ['cover_image'];
    }

    public function coverImageUrl(): ?string
    {
        return PublicMedia::url($this->cover_image);
    }

    /**
     * @return HasMany<GalleryItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(GalleryItem::class)->orderBy('sort_order');
    }

    protected function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
