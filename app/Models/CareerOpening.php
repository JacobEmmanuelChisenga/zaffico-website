<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Database\Factories\CareerOpeningFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title', 'slug', 'department', 'location', 'employment_type',
    'summary', 'body', 'application_email', 'application_url', 'closes_at',
    'sort_order', 'is_published', 'published_at',
])]
class CareerOpening extends Model
{
    /** @use HasFactory<CareerOpeningFactory> */
    use HasFactory, HasSlug;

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
            'closes_at' => 'date',
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function applicationEmail(): string
    {
        return $this->application_email
            ?: CareerPage::content()->contact_email
            ?: (string) config('zaffico.contact.email');
    }

    public function isClosed(): bool
    {
        if ($this->closes_at === null) {
            return false;
        }

        return today()->gt($this->closes_at);
    }

    public function hasDetailPage(): bool
    {
        return filled(strip_tags((string) $this->body));
    }

    protected function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    protected function scopeAcceptingApplications(Builder $query): Builder
    {
        return $query->where(fn (Builder $q) => $q
            ->whereNull('closes_at')
            ->orWhereDate('closes_at', '>=', today()));
    }

    protected function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('published_at')->orderBy('title');
    }
}
