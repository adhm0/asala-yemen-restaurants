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
                Section::make('المحتوى')
                    ->schema([
                        TextInput::make('title')
                            ->label('العنوان')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('subtitle')
                            ->label('العنوان الفرعي')
                            ->maxLength(255),
                        Select::make('media_type')
                            ->label('نوع الوسائط')
                            ->options(MediaType::class)
                            ->default(MediaType::Image)
                            ->required(),
                        FileUpload::make('media_path')
                            ->label('الوسائط (صورة أو فيديو)')
                            ->disk('media')
                            ->directory('media/hero')
                            ->imageEditor()
                            ->required(),
                        FileUpload::make('poster_path')
                            ->label('صورة الغلاف (للفيديو)')
                            ->image()
                            ->disk('media')
                            ->directory('media/hero')
                            ->helperText('صورة بديلة تظهر أثناء تحميل الفيديو.'),
                        TextInput::make('cta_text')
                            ->label('نص الزر'),
                        TextInput::make('cta_url')
                            ->label('رابط الزر'),
                        TextInput::make('sort_order')
                            ->label('الترتيب')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->label('نشط')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
