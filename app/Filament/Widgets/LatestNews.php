<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\NewsPosts\NewsPostResource;
use App\Filament\Resources\NewsPosts\Tables\NewsPostsTable;
use App\Models\NewsPost;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestNews extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Recently updated news';

    public function table(Table $table): Table
    {
        return $table
            ->query(NewsPost::query()->latest('updated_at')->limit(5))
            ->paginated(false)
            ->recordUrl(fn (NewsPost $record): string => NewsPostResource::getUrl('edit', ['record' => $record]))
            ->columns([
                TextColumn::make('title')
                    ->limit(70),
                TextColumn::make('status')
                    ->badge()
                    ->state(fn (NewsPost $record): string => NewsPostsTable::status($record))
                    ->color(fn (string $state): string => match ($state) {
                        'Published' => 'success',
                        'Scheduled' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->since(),
            ]);
    }
}
