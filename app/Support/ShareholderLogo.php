<?php

namespace App\Support;

class ShareholderLogo
{
    private const FILENAME_BY_SHORT_NAME = [
        'IDC' => 'idc.png',
        'NAPSA' => 'napsa.png',
        'WCFCB' => 'wcfcb.png',
        'PUBLIC' => 'public.png',
    ];

    public static function urlForShortName(?string $shortName): ?string
    {
        if (blank($shortName)) {
            return null;
        }

        $key = strtoupper(trim($shortName));
        $filename = self::FILENAME_BY_SHORT_NAME[$key] ?? strtolower($key).'.png';
        $absolute = public_path('images/shareholders/'.$filename);

        if (! is_file($absolute)) {
            return null;
        }

        return asset('images/shareholders/'.$filename);
    }

    /**
     * @param  array<string, mixed>  $holding
     * @return array<string, mixed>
     */
    public static function enrichHolding(array $holding): array
    {
        if (filled($holding['logo_url'] ?? null)) {
            return $holding;
        }

        $holding['logo_url'] = self::urlForShortName($holding['short_name'] ?? null);

        return $holding;
    }
}