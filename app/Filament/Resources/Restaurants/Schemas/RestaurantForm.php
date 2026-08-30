<?php

namespace App\Filament\Resources\Restaurants\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RestaurantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Branding')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('description')
                            ->columnSpanFull(),
                        FileUpload::make('logo_path')
                            ->label('Logo')
                            ->image()
                            ->disk('media')
                            ->directory('media/brand')
                            ->imageEditor(),
                        FileUpload::make('favicon_path')
                            ->label('Favicon')
                            ->image()
                            ->disk('media')
                            ->directory('media/brand'),
                        FileUpload::make('og_image_path')
                            ->label('Open Graph image')
                            ->image()
                            ->disk('media')
                            ->directory('media/brand')
                            ->imageEditor(),
                    ])
                    ->columns(2),

                Section::make('Currency')
                    ->schema([
                        TextInput::make('default_currency')
                            ->label('Default currency (ISO 4217)')
                            ->required()
                            ->maxLength(3)
                            ->default('SAR'),
                    ]),

                Section::make('SEO')
                    ->schema([
                        TextInput::make('meta_title')
                            ->maxLength(255),
                        TextInput::make('meta_description')
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->collapsed(),
            ]);
    }
}
