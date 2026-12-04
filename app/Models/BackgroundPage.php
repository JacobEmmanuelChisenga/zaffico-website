<?php

namespace App\Models;

use Database\Factories\BackgroundPageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'intro_eyebrow', 'intro_title', 'intro_body', 'facts'])]
class BackgroundPage extends Model
{
    /** @use HasFactory<BackgroundPageFactory> */
    use HasFactory;

    public const DEFAULT_SLUG = 'background';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'facts' => 'array',
        ];
    }

    public static function content(): self
    {
        return static::query()->firstOrCreate(
            ['slug' => self::DEFAULT_SLUG],
            [
                'intro_eyebrow' => 'Who we are',
                'intro_title' => 'Zambia\'s largest forestry company',
                'intro_body' => 'ZAFFICO PLC is the country\'s largest forestry company. The Corporation was incorporated in September 1982 as a Limited Company under the then Companies Act Cap 388 of the Laws of Zambia.',
                'facts' => [
                    ['value' => '1982', 'label' => 'Year of incorporation'],
                    ['value' => '50,000 ha', 'label' => 'Land acquired for new plantations'],
                    ['value' => '140,000', 'label' => 'Treated poles a year, plant capacity'],
                    ['value' => 'LuSE', 'label' => 'Listed on the Lusaka Securities Exchange in 2020'],
                ],
            ],
        );
    }
}
