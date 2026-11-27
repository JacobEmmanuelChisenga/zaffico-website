<?php

namespace App\Filament\Resources\ValueAdditionSections;

use App\Filament\Resources\ValueAdditionSections\Pages\CreateValueAdditionSection;
use App\Filament\Resources\ValueAdditionSections\Pages\EditValueAdditionSection;
use App\Filament\Resources\ValueAdditionSections\Pages\ListValueAdditionSections;
use App\Filament\Resources\ValueAdditionSections\Schemas\ValueAdditionSectionForm;
use App\Filament\Resources\ValueAdditionSections\Tables\ValueAdditionSectionsTable;
use App\Models\ValueAdditionSection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ValueAdditionSectionResource extends Resource
{
    protected static ?string $model = ValueAdditionSection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Value addition';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return ValueAdditionSectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ValueAdditionSectionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListValueAdditionSections::route('/'),
            'create' => CreateValueAdditionSection::route('/create'),
            'edit' => EditValueAdditionSection::route('/{record}/edit'),
        ];
    }
}
