<?php

namespace App\Filament\Resources\HeroSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroGalleryImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Gallery image')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('Photo')
                            ->image()
                            ->disk('media')
                            ->directory('media/hero-gallery')
                            ->maxSize(5120)
                            ->imageEditor()
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('alt_text.ar')
                            ->label('Image description (Arabic)')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('alt_text.en')
                            ->label('Image description (English)')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('link_url')
                            ->maxLength(255)
                            ->rules(['regex:~^(?:https?://[^\s]+|/(?!/)[^\s]*|#[^\s]*)$~i'])
                            ->helperText('Use an https:// link, a site path such as /menu, or an anchor such as #contact.'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->label('Visible on website')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
