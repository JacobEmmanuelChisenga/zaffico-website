<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use App\Enums\TeamGroup;
use App\Filament\Support\FileUploads;
use App\Models\TeamMember;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Profile')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('position')
                            ->helperText('For example: Board Chairperson, Managing Director.')
                            ->required()
                            ->maxLength(255),
                        ToggleButtons::make('group')
                            ->options(TeamGroup::class)
                            ->default(TeamGroup::Management)
                            ->inline()
                            ->required(),
                        Textarea::make('bio')
                            ->label('Biography')
                            ->rows(6),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make([
                    Section::make('Visibility')
                        ->schema([
                            Toggle::make('is_active')
                                ->label('Show on website')
                                ->default(true),
                        ]),
                    Section::make('Photo')
                        ->description('Square, head-and-shoulders photos look best.')
                        ->schema([
                            FileUploads::publicImage(
                                FileUpload::make('photo')
                                    ->hiddenLabel()
                                    ->image()
                                    ->imageEditor()
                                    ->imageAspectRatio('1:1')
                                    ->automaticallyCropImagesToAspectRatio()
                                    ->disk('public')
                                    ->directory('team')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120),
                            ),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    /**
     * New members go to the end of their group.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function withNextSortOrder(array $data): array
    {
        $group = $data['group'] instanceof TeamGroup ? $data['group']->value : $data['group'];
        $data['sort_order'] = (int) TeamMember::where('group', $group)->max('sort_order') + 1;

        return $data;
    }
}
