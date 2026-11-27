<?php

namespace App\Filament\Resources\CareerOpenings;

use App\Filament\Resources\CareerOpenings\Pages\CreateCareerOpening;
use App\Filament\Resources\CareerOpenings\Pages\EditCareerOpening;
use App\Filament\Resources\CareerOpenings\Pages\ListCareerOpenings;
use App\Filament\Resources\CareerOpenings\Schemas\CareerOpeningForm;
use App\Filament\Resources\CareerOpenings\Tables\CareerOpeningsTable;
use App\Models\CareerOpening;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CareerOpeningResource extends Resource
{
    protected static ?string $model = CareerOpening::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static string|UnitEnum|null $navigationGroup = 'Careers';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Job openings';

    protected static ?string $modelLabel = 'job opening';

    protected static ?string $pluralModelLabel = 'Job openings';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CareerOpeningForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CareerOpeningsTable::configure($table);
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
            'index' => ListCareerOpenings::route('/'),
            'create' => CreateCareerOpening::route('/create'),
            'edit' => EditCareerOpening::route('/{record}/edit'),
        ];
    }
}
