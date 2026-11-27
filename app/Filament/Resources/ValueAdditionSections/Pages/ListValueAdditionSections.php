<?php

namespace App\Filament\Resources\ValueAdditionSections\Pages;

use App\Filament\Resources\ValueAdditionSections\ValueAdditionSectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListValueAdditionSections extends ListRecords
{
    protected static string $resource = ValueAdditionSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
