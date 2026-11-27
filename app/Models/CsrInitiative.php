<?php

namespace App\Models;

use App\Models\Concerns\DeletesFiles;
use App\Models\Concerns\HasSlug;
use App\Support\PublicMedia;
use Database\Factories\CsrInitiativeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @method static Builder<CsrInitiative> published()
 * @method static Builder<CsrInitiative> ordered()
 */
#[Fillable([
    'title', 'slug', 'theme', 'subtitle', 'summary', 'body', 'image',
    'news_post_id', 'sort_order', 'is_published', 'published_at',
])]
class CsrInitiative extends Model
{
    /** @use HasFactory<CsrInitiativeFactory> */
    use DeletesFiles, HasFactory, HasSlug;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_published' => false,
        'sort_order' => 0,
    ];

    /**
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
        return ['image'];
    }

    public function newsPost(): BelongsTo
    {
        return $this->belongsTo(NewsPost::class);
    }

    public function imageUrl(): ?string
    {
        return PublicMedia::url($this->image);
    }

    public function hasDetailPage(): bool
    {
        return filled(strip_tags((string) $this->body));
    }

    public function relatedNewsUrl(): ?string
    {
        $post = $this->newsPost;

        if (! $post || ! $post->is_published || $post->published_at === null || $post->published_at->isFuture()) {
            return null;
        }

        return route('news.show', $post->slug);
    }

    protected function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    protected function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }
}
