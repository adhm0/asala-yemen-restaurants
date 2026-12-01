<?php

namespace App\Filament\Resources\Allergens\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AllergenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('الاسم')
                    ->required()
                    ->maxLength(100),
                FileUpload::make('icon_path')
                    ->label('الأيقونة')
                    ->image()
                    ->disk('media')
                    ->directory('media/allergens'),
            ]);
    }
}
