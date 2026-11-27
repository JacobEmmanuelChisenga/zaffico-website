<?php

namespace App\Filament\Resources\GalleryAlbums\RelationManagers;

use App\Enums\GalleryItemType;
use App\Filament\Support\FileUploads;
use App\Filament\Support\MediaTable;
use App\Models\GalleryItem;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Photos and videos';

    protected static ?string $modelLabel = 'item';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                ToggleButtons::make('type')
                    ->options(GalleryItemType::class)
                    ->default(GalleryItemType::Image)
                    ->inline()
                    ->live()
                    ->required(),
                FileUploads::publicImage(
                    FileUpload::make('image_path')
                        ->label('Image')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('gallery/items')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(5120)
                        ->visible(fn (Get $get): bool => self::typeIs($get('type'), GalleryItemType::Image))
                        ->required(fn (Get $get): bool => self::typeIs($get('type'), GalleryItemType::Image)),
                ),
                TextInput::make('video_url')
                    ->label('Video link')
                    ->helperText('Paste a YouTube or Vimeo link.')
                    ->url()
                    ->regex('/^https?:\/\/(www\.)?(youtube\.com|youtu\.be|vimeo\.com)\//i')
                    ->validationMessages(['regex' => 'The link must be a YouTube or Vimeo address.'])
                    ->visible(fn (Get $get): bool => self::typeIs($get('type'), GalleryItemType::Video))
                    ->required(fn (Get $get): bool => self::typeIs($get('type'), GalleryItemType::Video)),
                TextInput::make('caption')
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('caption')
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                MediaTable::publicImage('image_path', fn (GalleryItem $record): ?string => $record->imageUrl())
                    ->label('Preview')
                    ->square(),
                TextColumn::make('type')
                    ->badge(),
                TextColumn::make('caption')
                    ->searchable()
                    ->placeholder('No caption')
                    ->limit(50),
                TextColumn::make('video_url')
                    ->label('Video link')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                Action::make('uploadImages')
                    ->label('Upload images')
                    ->icon(Heroicon::OutlinedArrowUpTray)
                    ->schema([
                        FileUpload::make('images')
                            ->hiddenLabel()
                            ->multiple()
                            ->image()
                            ->disk('public')
                            ->directory('gallery/items')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->maxFiles(50)
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        $album = $this->getOwnerRecord();
                        $nextOrder = (int) $album->items()->max('sort_order');

                        foreach ($data['images'] as $path) {
                            $album->items()->create([
                                'type' => GalleryItemType::Image,
                                'image_path' => $path,
                                'sort_order' => ++$nextOrder,
                            ]);
                        }

                        Notification::make()
                            ->title(count($data['images']).' images added')
                            ->success()
                            ->send();
                    }),
                CreateAction::make()
                    ->label('Add item')
                    ->mutateDataUsing(function (array $data): array {
                        $data['sort_order'] = (int) $this->getOwnerRecord()->items()->max('sort_order') + 1;

                        return self::clearUnusedField($data);
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateDataUsing(fn (array $data): array => self::clearUnusedField($data)),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private static function clearUnusedField(array $data): array
    {
        if (self::typeIs($data['type'] ?? null, GalleryItemType::Video)) {
            $data['image_path'] = null;
        } else {
            $data['video_url'] = null;
        }

        return $data;
    }

    private static function typeIs(mixed $state, GalleryItemType $type): bool
    {
        return ($state instanceof GalleryItemType ? $state : GalleryItemType::tryFrom((string) $state)) === $type;
    }
}
