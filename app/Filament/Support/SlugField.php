<?php

namespace App\Filament\Support;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

/**
 * A title (or name) input paired with a slug input that fills itself in while the slug is untouched.
 */
class SlugField
{
    /**
     * @return array{0: TextInput, 1: TextInput}
     */
    public static function make(string $source, string $label = 'Title'): array
    {
        return [
            TextInput::make($source)
                ->label($label)
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                    if (blank($get('slug')) || $get('slug') === Str::slug((string) $old)) {
                        $set('slug', Str::slug((string) $state));
                    }
                }),
            TextInput::make('slug')
                ->label('Web address (slug)')
                ->helperText('Filled in from the '.Str::lower($label).'. Only lowercase letters, numbers and dashes.')
                ->required()
                ->maxLength(255)
                ->alphaDash()
                ->unique(ignoreRecord: true),
        ];
    }
}
