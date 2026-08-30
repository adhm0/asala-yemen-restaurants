<?php

namespace App\Filament\Resources\HeroSlides\Schemas;

use App\Enums\MediaType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Content')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('subtitle')
                            ->maxLength(255),
                        Select::make('media_type')
                            ->options(MediaType::class)
                            ->default(MediaType::Image)
                            ->required(),
                        FileUpload::make('media_path')
                            ->label('Media (image or video)')
                            ->disk('media')
                            ->directory('media/hero')
                            ->imageEditor()
                            ->required(),
                        FileUpload::make('poster_path')
                            ->label('Poster (for videos)')
                            ->image()
                            ->disk('media')
                            ->directory('media/hero')
                            ->helperText('Fallback preview shown while a video loads.'),
                        TextInput::make('cta_text')
                            ->label('Button label'),
                        TextInput::make('cta_url')
                            ->label('Button link'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
