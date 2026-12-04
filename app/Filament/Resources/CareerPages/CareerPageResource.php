<?php

namespace App\Filament\Resources\CareerPages;

use App\Filament\Concerns\RegistersSingletonNavigation;
use App\Filament\Resources\CareerPages\Pages\EditCareerPage;
use App\Filament\Resources\CareerPages\Schemas\CareerPageForm;
use App\Models\CareerPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class CareerPageResource extends Resource
{
    use RegistersSingletonNavigation;

    protected static ?string $model = CareerPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|UnitEnum|null $navigationGroup = 'Careers';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Careers page';

    protected static ?string $modelLabel = 'careers page';

    protected static ?string $pluralModelLabel = 'Careers page';

    public static function form(Schema $schema): Schema
    {
        return CareerPageForm::configure($schema);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'edit' => EditCareerPage::route('/{record}/edit'),
        ];
    }

    public static function singletonRecord(): Model
    {
        return CareerPage::content();
    }
}
