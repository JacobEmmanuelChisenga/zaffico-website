<?php

namespace App\Filament\Resources\ShareholdingPages\Pages;

use App\Filament\Resources\ShareholdingPages\ShareholdingPageResource;
use Filament\Resources\Pages\EditRecord;

class EditShareholdingPage extends EditRecord
{
    protected static string $resource = ShareholdingPageResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['intro_paragraphs'] = collect($data['intro_paragraphs'] ?? [])
            ->map(fn (string $paragraph) => ['paragraph' => $paragraph])
            ->all();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['intro_paragraphs'] = collect($data['intro_paragraphs'] ?? [])
            ->map(fn (array|string $item) => is_array($item) ? ($item['paragraph'] ?? '') : $item)
            ->filter(fn (string $paragraph) => filled($paragraph))
            ->values()
            ->all();

        return $data;
    }
}
