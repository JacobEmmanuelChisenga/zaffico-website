<?php

namespace App\Filament\Resources\CompanyMilestones\Schemas;

use App\Filament\Support\FileUploads;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompanyMilestoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make([
                    Section::make('Milestone')
                        ->schema([
                            TextInput::make('title')->required()->maxLength(255),
                            TextInput::make('year')->required()->maxLength(16),
                            TextInput::make('date_label')
                                ->label('Date label')
                                ->helperText('Shown as the eyebrow above the title, e.g. “12 February 2020”.')
                                ->maxLength(120),
                            RichEditor::make('body')
                                ->toolbarButtons([
                                    ['bold', 'italic', 'link'],
                                    ['bulletList', 'orderedList'],
                                    ['undo', 'redo'],
                                ])
                                ->columnSpanFull(),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make('Media & visibility')
                        ->schema([
                            FileUploads::milestoneImage(
                                FileUpload::make('image')
                                    ->label('Milestone image')
                                    ->required()
                                    ->image()
                                    ->imageEditor()
                                    ->imageAspectRatio('3:2')
                                    ->automaticallyCropImagesToAspectRatio()
                                    ->disk('public')
                                    ->directory('milestones')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(5120)
                                    ->helperText('Landscape photos work best in the timeline (3:2).'),
                            ),
                            TextInput::make('image_alt')->label('Image alt text')->maxLength(255),
                            Toggle::make('image_contain')
                                ->label('Contain image in frame')
                                ->helperText('Use for logos on a white panel.')
                                ->default(false),
                            TextInput::make('sort_order')->numeric()->default(0),
                            Toggle::make('is_published')->label('Published')->default(true),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }
}
