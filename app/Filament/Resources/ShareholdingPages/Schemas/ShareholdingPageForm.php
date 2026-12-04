<?php

namespace App\Filament\Resources\ShareholdingPages\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ShareholdingPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Shareholding page')
                    ->description('Introductory copy on /about/shareholding. Percentages are managed under Shareholdings.')
                    ->schema([
                        Textarea::make('lead')->required()->rows(2)->maxLength(500),
                        Repeater::make('intro_paragraphs')
                            ->label('Introduction paragraphs')
                            ->simple(Textarea::make('paragraph')->required()->rows(3))
                            ->defaultItems(1),
                    ]),
            ]);
    }
}
