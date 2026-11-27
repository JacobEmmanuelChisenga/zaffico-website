<?php

namespace App\Filament\Resources\CareerOpenings\Schemas;

use App\Filament\Support\SlugField;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class CareerOpeningForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Role')
                        ->description('Published roles appear on the public Careers page while the closing date has not passed (or is left open).')
                        ->schema([
                            ...SlugField::make('title'),
                            TextInput::make('department')
                                ->maxLength(120),
                            TextInput::make('location')
                                ->maxLength(120),
                            Select::make('employment_type')
                                ->options([
                                    'Full-time' => 'Full-time',
                                    'Part-time' => 'Part-time',
                                    'Contract' => 'Contract',
                                    'Internship' => 'Internship',
                                ]),
                            Textarea::make('summary')
                                ->required()
                                ->rows(4)
                                ->maxLength(1000)
                                ->helperText('Shown on the careers listing.'),
                            RichEditor::make('body')
                                ->helperText('Optional full job description on a dedicated page.')
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'link'],
                                    ['h2', 'h3'],
                                    ['bulletList', 'orderedList', 'blockquote'],
                                    ['undo', 'redo'],
                                ]),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Applications')
                        ->schema([
                            TextInput::make('application_email')
                                ->email()
                                ->helperText('Leave blank to use the careers page default email.'),
                            TextInput::make('application_url')
                                ->url()
                                ->helperText('Optional external application link (overrides email CTA when set).'),
                            DatePicker::make('closes_at')
                                ->label('Closing date')
                                ->helperText('Leave blank if the role stays open until filled.'),
                        ]),
                    Section::make('Publishing')
                        ->schema([
                            Toggle::make('is_published')
                                ->label('Published')
                                ->default(true),
                            DateTimePicker::make('published_at')
                                ->label('Publish date')
                                ->default(now())
                                ->required(fn (Get $get): bool => (bool) $get('is_published')),
                            TextInput::make('sort_order')
                                ->label('Order')
                                ->numeric()
                                ->default(0),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
