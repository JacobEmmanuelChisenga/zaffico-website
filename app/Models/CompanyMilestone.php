<?php

namespace App\Models;

use App\Support\PublicMedia;
use Database\Factories\CompanyMilestoneFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'year',
    'date_label',
    'title',
    'image',
    'image_alt',
    'image_contain',
    'body',
    'sort_order',
    'is_published',
])]
class CompanyMilestone extends Model
{
    /** @use HasFactory<CompanyMilestoneFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_published' => true,
        'sort_order' => 0,
        'image_contain' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'image_contain' => 'boolean',
        ];
    }

    protected function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    protected function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('year');
    }

    public function imageUrl(): string
    {
        if (blank($this->image)) {
            return '';
        }

        // Legacy seeded filenames (rebranding.png) live under public/images/background/.
        if (! str_contains($this->image, '/')) {
            return asset('images/background/'.$this->image);
        }

        return PublicMedia::url($this->image) ?? asset($this->image);
    }
}
