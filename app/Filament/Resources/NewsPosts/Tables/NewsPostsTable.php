<?php

namespace App\Filament\Resources\NewsPosts\Tables;

use App\Filament\Support\MediaTable;
use App\Models\NewsPost;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class NewsPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                MediaTable::publicImage('cover_image', fn (NewsPost $record): ?string => $record->coverImageUrl())
                    ->label('Cover')
                    ->square(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(60)
                    ->wrap(),
                TextColumn::make('status')
                    ->badge()
                    ->state(fn (NewsPost $record): string => self::status($record))
                    ->color(fn (string $state): string => match ($state) {
                        'Published' => 'success',
                        'Scheduled' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('published_at')
                    ->label('Publish date')
                    ->dateTime('j M Y, H:i')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Last updated')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'published' => 'Published',
                        'scheduled' => 'Scheduled',
                        'draft' => 'Draft',
                    ])
                    ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? null) {
                        'published' => $query->published(),
                        'scheduled' => $query->where('is_published', true)->where('published_at', '>', now()),
                        'draft' => $query->where('is_published', false),
                        default => $query,
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function status(NewsPost $post): string
    {
        if (! $post->is_published) {
            return 'Draft';
        }

        return $post->published_at?->isFuture() ? 'Scheduled' : 'Published';
    }
}
