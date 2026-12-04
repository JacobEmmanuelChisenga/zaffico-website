<?php

namespace App\Filament\Resources\SiteSettings\Pages;

use App\Filament\Resources\SiteSettings\SiteSettingResource;
use Filament\Resources\Pages\EditRecord;

class EditSiteSetting extends EditRecord
{
    protected static string $resource = SiteSettingResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $lines = collect($data['contact']['address'] ?? [])
            ->map(fn (string $line) => ['line' => $line])
            ->all();

        $data['address_lines'] = $lines === [] ? [['line' => '']] : $lines;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $contact = $data['contact'] ?? [];
        $contact['address'] = collect($data['address_lines'] ?? [])
            ->map(fn (array|string $item) => is_array($item) ? ($item['line'] ?? '') : $item)
            ->filter(fn (string $line) => filled($line))
            ->values()
            ->all();

        $data['contact'] = $contact;
        unset($data['address_lines']);

        return $data;
    }
}
