<?php

namespace App\Filament\Resources\GalleryAlbums\Schemas;

use App\Filament\Support\FileUploads;
use App\Filament\Support\SlugField;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryAlbumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Album')
                    ->schema([
                        ...SlugField::make('title'),
                        Textarea::make('description')
                            ->rows(3),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Visibility')
                        ->schema([
                            Toggle::make('is_published')
                                ->label('Published')
                                ->default(true),
                        ]),
                    Section::make('Cover image')
                        ->schema([
                            FileUploads::publicImage(
                                FileUpload::make('cover_image')
                                    ->hiddenLabel()
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('gallery/covers')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120),
                            ),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
