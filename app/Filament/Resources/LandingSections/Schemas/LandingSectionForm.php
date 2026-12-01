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
                Section::make('معلومات عامة')
                    ->schema([
                        TextInput::make('section_key')
                            ->label('مفتاح القسم')
                            ->required()
                            ->maxLength(100)
                            ->helperText('مفتاح برمجي فريد مثل: about_us أو chef_note.'),
                        TextInput::make('title')
                            ->label('العنوان')
                            ->required()
                            ->maxLength(255),
                        MarkdownEditor::make('content')
                            ->label('المحتوى (Markdown)')
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('الصورة')
                            ->image()
                            ->disk('media')
                            ->directory('media/sections')
                            ->imageEditor(),
                        Toggle::make('is_active')
                            ->label('نشط')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
