<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Company profile')
                    ->description('Shown in the header, footer, home page and About sections.')
                    ->schema([
                        TextInput::make('legal_name')->required()->maxLength(255),
                        TextInput::make('tagline')->maxLength(255),
                        Textarea::make('vision')->rows(2)->maxLength(1000),
                        Textarea::make('mission')->rows(3)->maxLength(2000),
                        Textarea::make('intro')
                            ->label('Home intro')
                            ->helperText('Short line used on the home page hero.')
                            ->rows(2),
                        Textarea::make('summary')->rows(3),
                        Textarea::make('about')
                            ->label('Home about paragraph')
                            ->rows(3),
                        TextInput::make('buy_online_url')->label('Buy online URL')->url()->maxLength(500),
                    ]),
                Section::make('Contact')
                    ->schema([
                        Repeater::make('address_lines')
                            ->label('Address lines')
                            ->simple(TextInput::make('line')->required()->maxLength(255))
                            ->defaultItems(1)
                            ->columnSpanFull(),
                        TextInput::make('contact.phone')->label('Phone')->maxLength(50),
                        TextInput::make('contact.email')->label('Email')->email()->maxLength(255),
                        TextInput::make('contact.hours')->label('Office hours')->maxLength(255),
                        TextInput::make('contact.map_embed_url')->label('Map embed URL')->url()->maxLength(1000),
                        TextInput::make('contact.map_link')->label('Map link URL')->url()->maxLength(1000),
                    ]),
                Section::make('Social media')
                    ->schema([
                        TextInput::make('social.facebook')->label('Facebook')->url()->maxLength(500),
                        TextInput::make('social.x')->label('X (Twitter)')->url()->maxLength(500),
                        TextInput::make('social.linkedin')->label('LinkedIn')->url()->maxLength(500),
                        TextInput::make('social.instagram')->label('Instagram')->url()->maxLength(500),
                        TextInput::make('social.youtube')->label('YouTube')->url()->maxLength(500),
                    ])
                    ->columns(2),
                Section::make('Investor relations')
                    ->schema([
                        Textarea::make('investor_lead')->label('Investor page lead')->rows(2),
                        TextInput::make('luse_url')->label('LuSE issuer URL')->url()->maxLength(500),
                        TextInput::make('investor_contact_email')->email()->maxLength(255),
                    ]),
            ]);
    }
}
