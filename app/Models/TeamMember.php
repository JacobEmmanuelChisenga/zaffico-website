<?php

namespace App\Models;

use App\Enums\TeamGroup;
use App\Models\Concerns\DeletesFiles;
use App\Support\PublicMedia;
use Database\Factories\TeamMemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'position', 'group', 'photo', 'bio', 'sort_order', 'is_active'])]
class TeamMember extends Model
{
    /** @use HasFactory<TeamMemberFactory> */
    use DeletesFiles, HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_active' => true,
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
            'group' => TeamGroup::class,
            'is_active' => 'boolean',
        ];
    }

    public function fileAttributes(): array
    {
        return ['photo'];
    }

    public function photoUrl(): ?string
    {
        return PublicMedia::url($this->photo);
    }

    protected function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    protected function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
