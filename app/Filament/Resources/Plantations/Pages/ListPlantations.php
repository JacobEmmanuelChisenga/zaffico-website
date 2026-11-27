<?php

namespace App\Filament\Resources\Plantations\Pages;

use App\Filament\Resources\Plantations\PlantationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPlantations extends ListRecords
{
    protected static string $resource = PlantationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
