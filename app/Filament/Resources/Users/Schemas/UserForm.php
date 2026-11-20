<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Account')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email address')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->minLength(12)
                            ->helperText(fn (string $operation): string => $operation === 'create'
                                ? 'At least 12 characters. Ask the user to change it after first login.'
                                : 'Leave blank to keep the current password.')
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->dehydrated(fn (?string $state): bool => filled($state)),
                    ]),

                Section::make('Access')
                    ->schema([
                        Toggle::make('is_admin')
                            ->label('Admin')
                            ->helperText('Can log in to the CMS and manage content. Turn off to remove access.')
                            ->default(true)
                            ->live()
                            ->disabled(fn (?User $record): bool => self::isCurrentUser($record)),
                        Toggle::make('is_super_admin')
                            ->label('Super Admin')
                            ->helperText('Can also manage admin users. Give this to ICT staff only.')
                            ->visible(fn (Get $get): bool => (bool) $get('is_admin'))
                            ->disabled(fn (?User $record): bool => self::isCurrentUser($record)),
                    ]),
            ]);
    }

    private static function isCurrentUser(?User $record): bool
    {
        return $record !== null && $record->is(auth()->user());
    }
}
