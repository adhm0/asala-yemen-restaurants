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
                Section::make('General')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255),
                        Select::make('category_id')
                            ->label('Category')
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
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Pricing')
                    ->schema([
                        TextInput::make('price')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->step(0.01),
                        TextInput::make('offer_price')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->lt('price')
                            ->helperText('Must be less than the regular price. Leave empty for no discount.'),
                    ])
                    ->columns(2),

                Section::make('Details')
                    ->schema([
                        TextInput::make('calories')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('preparation_time_minutes')
                            ->label('Preparation time (minutes)')
                            ->numeric()
                            ->minValue(0),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_spicy'),
                        Toggle::make('is_vegetarian'),
                        Toggle::make('is_featured'),
                        Toggle::make('is_available')
                            ->default(true),
                    ])
                    ->columns(2),

                Section::make('Media')
                    ->schema([
                        Repeater::make('images')
                            ->relationship('images')
                            ->label('Product images')
                            ->schema([
                                FileUpload::make('image_path')
                                    ->label('Image')
                                    ->image()
                                    ->disk('media')
                                    ->directory('media/products')
                                    ->imageEditor()
                                    ->required(),
                                Toggle::make('is_primary')
                                    ->label('Primary'),
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->columns(3)
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('Add image'),
                    ]),

                Section::make('Allergens')
                    ->schema([
                        CheckboxList::make('allergens')
                            ->relationship('allergens')
                            ->options(
                                fn () => Allergen::query()
                                    ->orderBy('id')
                                    ->get()
                                    ->mapWithKeys(fn (Allergen $allergen) => [$allergen->id => $allergen->name]),
                            )
                            ->columns(3),
                    ]),

                Section::make('Branch availability & pricing')
                    ->schema([
                        Repeater::make('branchOverrides')
                            ->relationship('branchOverrides')
                            ->label('Branch overrides')
                            ->schema([
                                Select::make('branch_id')
                                    ->label('Branch')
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
                                    ->label('Price override')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01),
                                TextInput::make('offer_price_override')
                                    ->label('Offer price override')
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01),
                                Toggle::make('is_available')
                                    ->default(true),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->defaultItems(0)
                            ->addActionLabel('Add branch override'),
                    ]),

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
