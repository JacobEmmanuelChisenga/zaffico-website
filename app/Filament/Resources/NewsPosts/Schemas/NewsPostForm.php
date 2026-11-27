<?php

namespace App\Filament\Resources\NewsPosts\Schemas;

use App\Filament\Support\FileUploads;
use App\Filament\Support\SlugField;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class NewsPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Article')
                        ->schema([
                            ...SlugField::make('title'),
                            Textarea::make('excerpt')
                                ->helperText('A short summary shown in news lists and on the home page.')
                                ->maxLength(300)
                                ->rows(3),
                            RichEditor::make('body')
                                ->required()
                                ->fileAttachmentsDisk('public')
                                ->fileAttachmentsDirectory('news/attachments')
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'link'],
                                    ['h2', 'h3'],
                                    ['bulletList', 'orderedList', 'blockquote'],
                                    ['attachFiles'],
                                    ['undo', 'redo'],
                                ]),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Publishing')
                        ->schema([
                            Toggle::make('is_published')
                                ->label('Published')
                                ->helperText('Off keeps the article as a draft.'),
                            DateTimePicker::make('published_at')
                                ->label('Publish date')
                                ->helperText('Set a future date to schedule the article.')
                                ->default(now())
                                ->required(fn (Get $get): bool => (bool) $get('is_published')),
                        ]),
                    Section::make('Cover image')
                        ->schema([
                            FileUploads::publicImage(
                                FileUpload::make('cover_image')
                                    ->hiddenLabel()
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('news')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120),
                            ),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
