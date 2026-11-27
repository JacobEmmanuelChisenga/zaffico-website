<?php

namespace App\Filament\Support;

use App\Support\PublicMedia;
use Closure;
use Filament\Tables\Columns\ImageColumn;

class MediaTable
{
    public static function publicImage(string $name, Closure|string|null $resolver = null): ImageColumn
    {
        $resolver ??= fn ($record): ?string => PublicMedia::url($record->{$name} ?? null);

        return ImageColumn::make($name)
            ->checkFileExistence(false)
            ->getStateUsing($resolver);
    }
}
