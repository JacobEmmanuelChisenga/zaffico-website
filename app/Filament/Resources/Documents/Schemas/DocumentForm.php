<?php

namespace App\Filament\Resources\Documents\Schemas;

use App\Enums\DocumentCategory;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DocumentForm
{
    public const ACCEPTED_TYPES = [
        'application/pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Document')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Select::make('category')
                            ->options(DocumentCategory::class)
                            ->required(),
                        FileUpload::make('file_path')
                            ->label('File')
                            ->helperText('PDF, Word (.docx) or Excel (.xlsx), up to 20 MB.')
                            ->disk('public')
                            ->directory('documents')
                            ->acceptedFileTypes(self::ACCEPTED_TYPES)
                            ->maxSize(20480)
                            ->downloadable()
                            ->required(),
                    ])
                    ->columnSpan(['lg' => 2]),

                Section::make('Publishing')
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Published')
                            ->default(true),
                        DatePicker::make('published_at')
                            ->label('Publish date')
                            ->default(today()),
                    ])
                    ->columnSpan(['lg' => 1]),
            ]);
    }
}
