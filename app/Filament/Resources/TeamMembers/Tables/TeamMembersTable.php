<?php

namespace App\Filament\Resources\TeamMembers\Tables;

use App\Enums\TeamGroup;
use App\Filament\Support\MediaTable;
use App\Models\TeamMember;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TeamMembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->modifyQueryUsing(fn ($query) => $query->orderBy('group'))
            ->columns([
                MediaTable::publicImage('photo', fn (TeamMember $record): ?string => $record->photoUrl())
                    ->circular(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('position')
                    ->searchable(),
                TextColumn::make('group')
                    ->badge()
                    ->color(fn (TeamGroup $state): string => $state === TeamGroup::Board ? 'info' : 'success'),
                IconColumn::make('is_active')
                    ->label('On website')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->options(TeamGroup::class),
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
