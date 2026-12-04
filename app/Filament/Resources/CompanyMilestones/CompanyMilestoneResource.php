<?php

namespace App\Filament\Resources\CompanyMilestones;

use App\Filament\Resources\CompanyMilestones\Pages\CreateCompanyMilestone;
use App\Filament\Resources\CompanyMilestones\Pages\EditCompanyMilestone;
use App\Filament\Resources\CompanyMilestones\Pages\ListCompanyMilestones;
use App\Filament\Resources\CompanyMilestones\Schemas\CompanyMilestoneForm;
use App\Filament\Resources\CompanyMilestones\Tables\CompanyMilestonesTable;
use App\Models\CompanyMilestone;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CompanyMilestoneResource extends Resource
{
    protected static ?string $model = CompanyMilestone::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Company milestones';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CompanyMilestoneForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CompanyMilestonesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCompanyMilestones::route('/'),
            'create' => CreateCompanyMilestone::route('/create'),
            'edit' => EditCompanyMilestone::route('/{record}/edit'),
        ];
    }
}
