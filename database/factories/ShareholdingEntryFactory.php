<?php

namespace Database\Factories;

use App\Models\ShareholdingEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShareholdingEntry>
 */
class ShareholdingEntryFactory extends Factory
{
    protected $model = ShareholdingEntry::class;

    public function definition(): array
    {
        return [
            'short_name' => 'IDC',
            'name' => 'Industrial Development Corporation (IDC)',
            'percent' => 65,
            'detail' => 'Majority shareholder.',
            'color' => '#586f3d',
            'sort_order' => 0,
            'is_published' => true,
        ];
    }
}
