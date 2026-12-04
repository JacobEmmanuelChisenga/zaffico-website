<?php

namespace App\Filament\Resources\BackgroundPages\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BackgroundPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Our Background page')
                    ->description('Top section on /about/background. Timeline items are managed under Company milestones.')
                    ->schema([
                        TextInput::make('intro_eyebrow')->maxLength(120),
                        TextInput::make('intro_title')->maxLength(255),
                        Textarea::make('intro_body')->rows(4),
                        Repeater::make('facts')
                            ->label('Key facts')
                            ->schema([
                                TextInput::make('value')->required()->maxLength(64),
                                TextInput::make('label')->required()->maxLength(255),
                            ])
                            ->columns(2)
                            ->defaultItems(4),
                    ]),
            ]);
    }
}
