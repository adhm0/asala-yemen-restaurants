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
                    ->options(fn () => collect(MediaDefault::KEYS)->mapWithKeys(
                        fn (string $file, string $key) => [$key => ucfirst(str_replace('_', ' ', $key))],
                    ))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->default('product'),

                FileUpload::make('image_path')
                    ->label('Custom default image')
                    ->image()
                    ->disk('media')
                    ->directory('media/defaults')
                    ->imageEditor()
                    ->helperText('Leave empty to use the bundled placeholder.'),
            ]);
    }
}
