<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255),
                        Select::make('parent_id')
                            ->label('Parent category')
                            ->options(
                                fn () => Category::query()
                                    ->active()
                                    ->ordered()
                                    ->get()
                                    ->mapWithKeys(fn (Category $category) => [$category->id => $category->name]),
                            )
                            ->searchable()
                            ->preload()
                            ->helperText('Leave empty for a top-level category.'),
                        FileUpload::make('image_path')
                            ->label('Image')
                            ->image()
                            ->disk('media')
                            ->directory('media/categories')
                            ->imageEditor(),
                        Toggle::make('is_active')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),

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
