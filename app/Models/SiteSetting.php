<?php

namespace App\Models;

use Database\Factories\SiteSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'legal_name',
    'tagline',
    'vision',
    'mission',
    'intro',
    'summary',
    'about',
    'buy_online_url',
    'contact',
    'social',
    'investor_lead',
    'luse_url',
    'investor_contact_email',
])]
class SiteSetting extends Model
{
    /** @use HasFactory<SiteSettingFactory> */
    use HasFactory;

    public const DEFAULT_SLUG = 'site';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contact' => 'array',
            'social' => 'array',
        ];
    }

    public static function content(): self
    {
        return static::query()->firstOrCreate(
            ['slug' => self::DEFAULT_SLUG],
            self::defaultsFromConfig(),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultsFromConfig(): array
    {
        $investor = config('zaffico.investor', []);

        return [
            'legal_name' => config('zaffico.legal_name'),
            'tagline' => config('zaffico.tagline'),
            'vision' => config('zaffico.vision'),
            'mission' => config('zaffico.mission'),
            'intro' => config('zaffico.intro'),
            'summary' => config('zaffico.summary'),
            'about' => config('zaffico.about'),
            'buy_online_url' => config('zaffico.buy_online_url'),
            'contact' => config('zaffico.contact'),
            'social' => config('zaffico.social'),
            'investor_lead' => $investor['lead'] ?? null,
            'luse_url' => $investor['luse_url'] ?? null,
            'investor_contact_email' => $investor['investor_contact_email'] ?? null,
        ];
    }
}
