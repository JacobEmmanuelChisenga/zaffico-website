<?php

namespace App\Models;

use Database\Factories\ShareholdingPageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'lead', 'intro_paragraphs'])]
class ShareholdingPage extends Model
{
    /** @use HasFactory<ShareholdingPageFactory> */
    use HasFactory;

    public const DEFAULT_SLUG = 'shareholding';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'intro_paragraphs' => 'array',
        ];
    }

    public static function content(): self
    {
        $structure = config('zaffico.shareholding_structure');

        return static::query()->firstOrCreate(
            ['slug' => self::DEFAULT_SLUG],
            [
                'lead' => $structure['lead'],
                'intro_paragraphs' => $structure['intro'],
            ],
        );
    }
}
