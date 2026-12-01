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
                Section::make('الهوية البصرية')
                    ->schema([
                        TextInput::make('name')
                            ->label('اسم المطعم')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('description')
                            ->label('الوصف')
                            ->columnSpanFull(),
                        FileUpload::make('logo_path')
                            ->label('الشعار')
                            ->image()
                            ->disk('media')
                            ->directory('media/brand')
                            ->imageEditor(),
                        FileUpload::make('favicon_path')
                            ->label('أيقونة المتصفح (Favicon)')
                            ->image()
                            ->disk('media')
                            ->directory('media/brand'),
                        FileUpload::make('og_image_path')
                            ->label('صورة المشاركة (Open Graph)')
                            ->image()
                            ->disk('media')
                            ->directory('media/brand')
                            ->imageEditor(),
                    ])
                    ->columns(2),

                Section::make('العملة')
                    ->schema([
                        TextInput::make('default_currency')
                            ->label('العملة الافتراضية (ISO 4217)')
                            ->required()
                            ->maxLength(3)
                            ->default('SAR'),
                    ]),

                Section::make('تحسين محركات البحث (SEO)')
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('عنوان الصفحة')
                            ->maxLength(255),
                        TextInput::make('meta_description')
                            ->label('وصف الصفحة')
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->collapsed(),
            ]);
    }
}
