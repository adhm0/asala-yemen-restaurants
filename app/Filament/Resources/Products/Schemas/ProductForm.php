<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Allergen;
use App\Models\Branch;
use App\Models\Category;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('معلومات عامة')
                    ->schema([
                        TextInput::make('name')
                            ->label('اسم الطبق')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('المعرف (Slug)')
                            ->required()
                            ->maxLength(255),
                        Select::make('category_id')
                            ->label('القسم')
                            ->options(
                                fn () => Category::query()
                                    ->active()
                                    ->ordered()
                                    ->get()
                                    ->mapWithKeys(fn (Category $category) => [$category->id => $category->name]),
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        Textarea::make('description')
                            ->label('الوصف')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('التسعير')
                    ->schema([
                        TextInput::make('price')
                            ->label('السعر')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->step(0.01),
                        TextInput::make('offer_price')
                            ->label('سعر العرض')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->lt('price')
                            ->helperText('يجب أن يكون أقل من السعر الأساسي. اتركه فارغاً إذا لم يوجد خصم.'),
                    ])
                    ->columns(2),

                Section::make('التفاصيل')
                    ->schema([
                        TextInput::make('calories')
                            ->label('السعرات الحرارية')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('preparation_time_minutes')
                            ->label('وقت التحضير (بالدقائق)')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('sort_order')
                            ->label('الترتيب')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_spicy')
                            ->label('حار'),
                        Toggle::make('is_vegetarian')
                            ->label('نباتي'),
                        Toggle::make('is_featured')
                            ->label('طبق مميز'),
                        Toggle::make('is_available')
                            ->label('متاح')
                            ->default(true),
                    ])
                    ->columns(2),

                Section::make('الصور')
                    ->schema([
                        Repeater::make('images')
                            ->relationship('images')
                            ->label('صور الطبق')
                            ->schema([
                                FileUpload::make('image_path')
                                    ->label('الصورة')
                                    ->image()
                                    ->disk('media')
                                    ->directory('media/products')
                                    ->imageEditor()
                                    ->required(),
                                Toggle::make('is_primary')
                                    ->label('صورة رئيسية'),
                                TextInput::make('sort_order')
                                    ->label('الترتيب')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->columns(3)
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('إضافة صورة'),
                    ]),

                Section::make('مسببات الحساسية')
                    ->schema([
                        CheckboxList::make('allergens')
                            ->label('مسببات الحساسية')
                            ->relationship('allergens')
                            ->options(
                                fn () => Allergen::query()
                                    ->orderBy('id')
                                    ->get()
                                    ->mapWithKeys(fn (Allergen $allergen) => [$allergen->id => $allergen->name]),
                            )
                            ->columns(3),
                    ]),

                Section::make('التوفر والأسعار حسب الفرع')
                    ->schema([
                        Repeater::make('branchOverrides')
                            ->relationship('branchOverrides')
                            ->label('تخصيص الفروع')
                            ->schema([
                                Select::make('branch_id')
                                    ->label('الفرع')
                                    ->options(
                                        fn () => Branch::query()
                                            ->active()
                                            ->ordered()
                                            ->get()
                                            ->mapWithKeys(fn (Branch $branch) => [$branch->id => $branch->name]),
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                TextInput::make('price_override')
                                    ->label('سعر مخصص')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01),
                                TextInput::make('offer_price_override')
                                    ->label('سعر عرض مخصص')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01),
                                Toggle::make('is_available')
                                    ->label('متاح')
                                    ->default(true),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('إضافة تخصيص فرع'),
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
