<?php

namespace App\Filament\Resources\ShareholdingEntries\Pages;

use App\Filament\Resources\ShareholdingEntries\ShareholdingEntryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListShareholdingEntries extends ListRecords
{
    protected static string $resource = ShareholdingEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
