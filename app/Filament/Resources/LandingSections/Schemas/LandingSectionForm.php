<?php

namespace App\Filament\Resources\LandingSections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LandingSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General')
                    ->schema([
                        TextInput::make('section_key')
                            ->label('Section key')
                            ->required()
                            ->maxLength(100)
                            ->helperText('Unique code key, e.g. about_us, chef_note.'),
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        MarkdownEditor::make('content')
                            ->label('Body (markdown)')
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Image')
                            ->image()
                            ->disk('media')
                            ->directory('media/sections')
                            ->imageEditor(),
                        Toggle::make('is_active')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
