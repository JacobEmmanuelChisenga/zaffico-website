<?php

namespace App\Filament\Resources\CsrInitiatives;

use App\Filament\Resources\CsrInitiatives\Pages\CreateCsrInitiative;
use App\Filament\Resources\CsrInitiatives\Pages\EditCsrInitiative;
use App\Filament\Resources\CsrInitiatives\Pages\ListCsrInitiatives;
use App\Filament\Resources\CsrInitiatives\Schemas\CsrInitiativeForm;
use App\Filament\Resources\CsrInitiatives\Tables\CsrInitiativesTable;
use App\Models\CsrInitiative;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CsrInitiativeResource extends Resource
{
    protected static ?string $model = CsrInitiative::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHeart;

    protected static string|UnitEnum|null $navigationGroup = 'Organisation';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'CSR';

    protected static ?string $modelLabel = 'CSR initiative';

    protected static ?string $pluralModelLabel = 'CSR initiatives';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CsrInitiativeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CsrInitiativesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCsrInitiatives::route('/'),
            'create' => CreateCsrInitiative::route('/create'),
            'edit' => EditCsrInitiative::route('/{record}/edit'),
        ];
    }
}
