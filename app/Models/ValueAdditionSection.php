<?php

namespace App\Models;

use App\Models\Concerns\DeletesFiles;
use App\Models\Concerns\HasSlug;
use App\Support\PublicMedia;
use Database\Factories\ValueAdditionSectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'excerpt', 'body', 'image', 'sort_order', 'is_published', 'published_at'])]
class ValueAdditionSection extends Model
{
    /** @use HasFactory<ValueAdditionSectionFactory> */
    use DeletesFiles, HasFactory, HasSlug;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_published' => false,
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
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function fileAttributes(): array
    {
        return ['image'];
    }

    public function imageUrl(): ?string
    {
        return PublicMedia::url($this->image);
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
