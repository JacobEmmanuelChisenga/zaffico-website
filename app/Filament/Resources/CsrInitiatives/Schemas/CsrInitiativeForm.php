<?php

namespace App\Filament\Resources\CsrInitiatives\Schemas;

use App\Filament\Support\FileUploads;
use App\Filament\Support\SlugField;
use App\Models\NewsPost;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class CsrInitiativeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Programme')
                        ->description('Each initiative appears on the public CSR page. Add a full story in Body for its own profile page.')
                        ->schema([
                            ...SlugField::make('title'),
                            TextInput::make('theme')
                                ->helperText('Short label above the title, for example “Miles of Hope, Shelter of Care”.')
                                ->maxLength(120),
                            TextInput::make('subtitle')
                                ->helperText('Secondary line under the title, for example “ZAFFICO Marathon”.')
                                ->maxLength(255),
                            Textarea::make('summary')
                                ->required()
                                ->helperText('Shown on the CSR listing and About teaser card.')
                                ->rows(4)
                                ->maxLength(1000),
                            RichEditor::make('body')
                                ->helperText('Optional. When filled in, visitors can open a dedicated programme page.')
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
                                    ->directory('csr')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120),
                            ),
                        ]),
                    Section::make('Related news')
                        ->schema([
                            Select::make('news_post_id')
                                ->label('Link to news article')
                                ->helperText('Optional “Read the full story” link on the card.')
                                ->searchable()
                                ->nullable()
                                ->options(fn (): array => NewsPost::query()
                                    ->orderByDesc('published_at')
                                    ->limit(100)
                                    ->pluck('title', 'id')
                                    ->all()),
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
