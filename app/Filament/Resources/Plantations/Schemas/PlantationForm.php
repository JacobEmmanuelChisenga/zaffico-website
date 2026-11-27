<?php

namespace App\Filament\Resources\Plantations\Schemas;

use App\Filament\Support\SlugField;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PlantationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Plantation')
                        ->schema([
                            ...SlugField::make('title'),
                            TextInput::make('location')
                                ->helperText('District or province shown under the title, for example “Ndola and Luanshya, Copperbelt”.')
                                ->maxLength(255),
                            Textarea::make('excerpt')
                                ->helperText('A short summary for the plantations list and the footer context.')
                                ->maxLength(500)
                                ->rows(3),
                            RichEditor::make('body')
                                ->required()
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'link'],
                                    ['h2', 'h3'],
                                    ['bulletList', 'orderedList', 'blockquote'],
                                    ['undo', 'redo'],
                                ]),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Publishing')
                        ->schema([
                            Toggle::make('is_published')
                                ->label('Published')
                                ->helperText('Off keeps the page as a draft.')
                                ->default(true),
                            DateTimePicker::make('published_at')
                                ->label('Publish date')
                                ->default(now())
                                ->required(fn (Get $get): bool => (bool) $get('is_published')),
                            TextInput::make('sort_order')
                                ->label('Order')
                                ->numeric()
                                ->helperText('Lower numbers appear first in the list and footer.')
                                ->default(0),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
