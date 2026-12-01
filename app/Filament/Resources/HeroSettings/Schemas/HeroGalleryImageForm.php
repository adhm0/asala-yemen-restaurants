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
                Section::make('صورة المعرض')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('الصورة')
                            ->image()
                            ->disk('media')
                            ->directory('media/hero-gallery')
                            ->maxSize(5120)
                            ->imageEditor()
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('alt_text.ar')
                            ->label('وصف الصورة (عربي)')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('alt_text.en')
                            ->label('وصف الصورة (إنجليزي)')
                            ->maxLength(255),
                        TextInput::make('link_url')
                            ->label('الرابط')
                            ->maxLength(255)
                            ->rules(['regex:~^(?:https?://[^\s]+|/(?!/)[^\s]*|#[^\s]*)$~i'])
                            ->helperText('استخدم رابط https:// أو مساراً داخل الموقع مثل /menu أو مرساة مثل #contact.'),
                        TextInput::make('sort_order')
                            ->label('الترتيب')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->label('ظاهر في الموقع')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
