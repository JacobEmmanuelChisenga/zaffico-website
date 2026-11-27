<?php

namespace App\Filament\Resources\ValueAdditionSections\Schemas;

use App\Filament\Support\FileUploads;
use App\Filament\Support\SlugField;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ValueAdditionSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Section')
                        ->description('Each section appears on the public Value addition page in order.')
                        ->schema([
                            ...SlugField::make('title'),
                            Textarea::make('excerpt')
                                ->helperText('Optional summary shown under the section heading.')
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
                    Section::make('Photo')
                        ->schema([
                            FileUploads::publicImage(
                                FileUpload::make('image')
                                    ->hiddenLabel()
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('value-addition')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120)
                                    ->helperText('Optional. Shown beside the section text on large screens.'),
                            ),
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
