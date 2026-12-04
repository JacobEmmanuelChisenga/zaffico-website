<?php

namespace App\Filament\Resources\BackgroundPages;

use App\Filament\Concerns\RegistersSingletonNavigation;
use App\Filament\Resources\BackgroundPages\Pages\EditBackgroundPage;
use App\Filament\Resources\BackgroundPages\Schemas\BackgroundPageForm;
use App\Models\BackgroundPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class BackgroundPageResource extends Resource
{
    use RegistersSingletonNavigation;

    protected static ?string $model = BackgroundPage::class;

    public static function getRelations(): array
    {
        return [];
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Background page';

    public static function form(Schema $schema): Schema
    {
        return BackgroundPageForm::configure($schema);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'edit' => EditBackgroundPage::route('/{record}/edit'),
        ];
    }

    public static function singletonRecord(): Model
    {
        return BackgroundPage::content();
    }
}
