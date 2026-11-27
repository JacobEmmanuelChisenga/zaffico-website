<?php

namespace App\Filament\Resources\Plantations\Pages;

use App\Filament\Resources\Plantations\PlantationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPlantation extends EditRecord
{
    protected static string $resource = PlantationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
