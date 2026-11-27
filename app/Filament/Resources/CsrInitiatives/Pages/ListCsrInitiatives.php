<?php

namespace App\Filament\Resources\CsrInitiatives\Pages;

use App\Filament\Resources\CsrInitiatives\CsrInitiativeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCsrInitiatives extends ListRecords
{
    protected static string $resource = CsrInitiativeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
