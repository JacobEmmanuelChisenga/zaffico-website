<?php

namespace App\Filament\Resources\ShareholdingEntries;

use App\Filament\Resources\ShareholdingEntries\Pages\CreateShareholdingEntry;
use App\Filament\Resources\ShareholdingEntries\Pages\EditShareholdingEntry;
use App\Filament\Resources\ShareholdingEntries\Pages\ListShareholdingEntries;
use App\Filament\Resources\ShareholdingEntries\Schemas\ShareholdingEntryForm;
use App\Filament\Resources\ShareholdingEntries\Tables\ShareholdingEntriesTable;
use App\Models\ShareholdingEntry;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ShareholdingEntryResource extends Resource
{
    protected static ?string $model = ShareholdingEntry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Shareholdings';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ShareholdingEntryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ShareholdingEntriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListShareholdingEntries::route('/'),
            'create' => CreateShareholdingEntry::route('/create'),
            'edit' => EditShareholdingEntry::route('/{record}/edit'),
        ];
    }
}
