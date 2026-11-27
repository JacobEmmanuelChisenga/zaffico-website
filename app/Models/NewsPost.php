<?php

namespace App\Models;

use App\Models\Concerns\DeletesFiles;
use App\Models\Concerns\HasSlug;
use App\Support\PublicMedia;
use Database\Factories\NewsPostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static Builder<NewsPost> published()
 */
#[Fillable(['title', 'slug', 'excerpt', 'body', 'cover_image', 'published_at', 'is_published'])]
class NewsPost extends Model
{
    /** @use HasFactory<NewsPostFactory> */
    use DeletesFiles, HasFactory, HasSlug;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_published' => false,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function fileAttributes(): array
    {
        return ['cover_image'];
    }

    public function isDocumentCover(): bool
    {
        return $this->cover_image === 'document';
    }

    public function coverImageUrl(): ?string
    {
        if ($this->isDocumentCover()) {
            return null;
        }

        return PublicMedia::url($this->cover_image);
    }

    /**
     * Published and with a publish date that has been reached.
     */
    protected function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
