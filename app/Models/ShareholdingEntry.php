<?php

namespace App\Models;

use App\Support\ShareholderLogo;
use Database\Factories\ShareholdingEntryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'short_name',
    'name',
    'percent',
    'detail',
    'color',
    'sort_order',
    'is_published',
])]
class ShareholdingEntry extends Model
{
    /** @use HasFactory<ShareholdingEntryFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_published' => true,
        'sort_order' => 0,
        'color' => '#586f3d',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'percent' => 'integer',
        ];
    }

    protected function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    protected function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('percent')->orderBy('name');
    }

    /**
     * @return array{short_name: string, name: string, percent: int, detail: ?string, color: string}
     */
    public function toChartArray(): array
    {
        return ShareholderLogo::enrichHolding([
            'short_name' => $this->short_name,
            'name' => $this->name,
            'percent' => $this->percent,
            'detail' => $this->detail,
            'color' => $this->color,
        ]);
    }
}
