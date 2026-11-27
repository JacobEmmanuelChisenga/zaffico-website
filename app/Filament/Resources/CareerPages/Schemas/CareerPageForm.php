<?php

namespace App\Filament\Resources\CareerPages\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CareerPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Careers page')
                    ->description('Introduction and application instructions on the public /careers page.')
                    ->schema([
                        Textarea::make('lead')
                            ->required()
                            ->rows(2)
                            ->maxLength(500)
                            ->helperText('Short line under the page title.'),
                        RichEditor::make('intro')
                            ->toolbarButtons([
                                ['bold', 'italic', 'link'],
                                ['bulletList', 'orderedList'],
                                ['undo', 'redo'],
                            ]),
                        RichEditor::make('how_to_apply')
                            ->label('How to apply')
                            ->toolbarButtons([
                                ['bold', 'italic', 'link'],
                                ['bulletList', 'orderedList'],
                                ['undo', 'redo'],
                            ]),
                        TextInput::make('contact_email')
                            ->email()
                            ->helperText('Default email for role applications when a job has no specific address.'),
                    ]),
            ]);
    }
}
