<?php

namespace App\Filament\Resources\MediaDefaults\Schemas;

use App\Models\MediaDefault;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class MediaDefaultForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('key')
                    ->label('المفتاح')
                    ->options(fn () => collect(MediaDefault::KEYS)->mapWithKeys(
                        fn (string $file, string $key) => [$key => ucfirst(str_replace('_', ' ', $key))],
                    ))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default('product'),

                FileUpload::make('image_path')
                    ->label('الصورة الافتراضية المخصصة')
                    ->image()
                    ->disk('media')
                    ->directory('media/defaults')
                    ->imageEditor()
                    ->helperText('اتركه فارغاً لاستخدام الصورة الافتراضية المدمجة.'),
            ]);
    }
}
