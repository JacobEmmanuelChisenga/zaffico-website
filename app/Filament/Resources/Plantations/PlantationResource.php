<?php

namespace App\Filament\Resources\Plantations;

use App\Filament\Resources\Plantations\Pages\CreatePlantation;
use App\Filament\Resources\Plantations\Pages\EditPlantation;
use App\Filament\Resources\Plantations\Pages\ListPlantations;
use App\Filament\Resources\Plantations\Schemas\PlantationForm;
use App\Filament\Resources\Plantations\Tables\PlantationsTable;
use App\Models\Plantation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PlantationResource extends Resource
{
    protected static ?string $model = Plantation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Plantations';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return PlantationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PlantationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPlantations::route('/'),
            'create' => CreatePlantation::route('/create'),
            'edit' => EditPlantation::route('/{record}/edit'),
        ];
    }
}
