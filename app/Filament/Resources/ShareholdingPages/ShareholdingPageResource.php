<?php

namespace App\Filament\Resources\ShareholdingPages;

use App\Filament\Concerns\RegistersSingletonNavigation;
use App\Filament\Resources\ShareholdingPages\Pages\EditShareholdingPage;
use App\Filament\Resources\ShareholdingPages\Schemas\ShareholdingPageForm;
use App\Models\ShareholdingPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ShareholdingPageResource extends Resource
{
    use RegistersSingletonNavigation;

    protected static ?string $model = ShareholdingPage::class;

    public static function getRelations(): array
    {
        return [];
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartPie;

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Shareholding page';

    public static function form(Schema $schema): Schema
    {
        return ShareholdingPageForm::configure($schema);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'edit' => EditShareholdingPage::route('/{record}/edit'),
        ];
    }

    public static function singletonRecord(): Model
    {
        return ShareholdingPage::content();
    }
}
