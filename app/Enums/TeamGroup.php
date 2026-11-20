<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TeamGroup: string implements HasLabel
{
    case Board = 'board';
    case Management = 'management';

    public function getLabel(): string
    {
        return match ($this) {
            self::Board => 'Board of Directors',
            self::Management => 'Management Team',
        };
    }
}
