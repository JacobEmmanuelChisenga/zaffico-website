<?php

namespace App\Filament\Resources\CareerOpenings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CareerOpeningsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('department')
                    ->toggleable(),
                TextColumn::make('location')
                    ->toggleable(),
                TextColumn::make('closes_at')
                    ->label('Closes')
                    ->date('j M Y')
                    ->placeholder('Open')
                    ->sortable(),
                TextColumn::make('published_at')
                    ->label('Published')
                    ->date('j M Y')
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label('Live')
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
