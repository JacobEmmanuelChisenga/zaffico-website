<?php

namespace App\Filament\Resources\CsrInitiatives\Tables;

use App\Filament\Support\MediaTable;
use App\Models\CsrInitiative;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CsrInitiativesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                MediaTable::publicImage('image', fn (CsrInitiative $record): ?string => $record->imageUrl())
                    ->square()
                    ->toggleable(),
                TextColumn::make('title')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('theme')
                    ->toggleable()
                    ->wrap(),
                TextColumn::make('published_at')
                    ->label('Publish date')
                    ->date('j M Y')
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_published')
                    ->label('Published'),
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
}
