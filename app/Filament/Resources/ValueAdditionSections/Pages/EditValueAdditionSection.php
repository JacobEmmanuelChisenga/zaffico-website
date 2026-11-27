<?php

namespace App\Filament\Resources\ValueAdditionSections\Pages;

use App\Filament\Resources\ValueAdditionSections\ValueAdditionSectionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditValueAdditionSection extends EditRecord
{
    protected static string $resource = ValueAdditionSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
