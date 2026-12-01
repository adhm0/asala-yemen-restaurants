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
                Section::make('معلومات عامة')
                    ->schema([
                        TextInput::make('name')
                            ->label('الاسم')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('المعرف (Slug)')
                            ->required()
                            ->maxLength(255),
                        Select::make('parent_id')
                            ->label('القسم الأب')
                            ->options(
                                fn () => Category::query()
                                    ->active()
                                    ->ordered()
                                    ->get()
                                    ->mapWithKeys(fn (Category $category) => [$category->id => $category->name]),
                            )
                            ->searchable()
                            ->preload()
                            ->helperText('اتركه فارغاً ليكون قسماً رئيسياً.'),
                        FileUpload::make('image_path')
                            ->label('الصورة')
                            ->image()
                            ->disk('media')
                            ->directory('media/categories')
                            ->imageEditor(),
                        Toggle::make('is_active')
                            ->label('نشط')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('الترتيب')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),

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
