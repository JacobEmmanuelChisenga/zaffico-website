<?php

namespace App\Filament\Resources\CsrInitiatives\Pages;

use App\Filament\Resources\CsrInitiatives\CsrInitiativeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCsrInitiative extends EditRecord
{
    protected static string $resource = CsrInitiativeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
