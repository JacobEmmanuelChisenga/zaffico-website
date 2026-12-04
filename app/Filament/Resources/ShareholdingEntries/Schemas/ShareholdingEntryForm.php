<?php

namespace App\Filament\Resources\ShareholdingEntries\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ShareholdingEntryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Shareholder')
                    ->schema([
                        TextInput::make('short_name')
                            ->required()
                            ->maxLength(32)
                            ->helperText('Short label used in stat tiles, e.g. IDC.'),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('percent')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->maxValue(100)
                            ->suffix('%'),
                        Textarea::make('detail')->rows(2)->maxLength(500),
                        ColorPicker::make('color')->default('#586f3d'),
                        TextInput::make('sort_order')->numeric()->default(0),
                        Toggle::make('is_published')->label('Published')->default(true),
                    ]),
            ]);
    }
}
