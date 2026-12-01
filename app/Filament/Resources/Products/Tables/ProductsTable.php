<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('primary_image_url')
                    ->label('الصورة')
                    ->square()
                    ->height(48),

                TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('القسم')
                    ->searchable(),

                TextColumn::make('price')
                    ->label('السعر')
                    ->money('SAR')
                    ->sortable(),

                TextColumn::make('offer_price')
                    ->label('سعر العرض')
                    ->money('SAR')
                    ->placeholder('—'),

                ToggleColumn::make('is_featured')
                    ->label('مميز'),

                ToggleColumn::make('is_available')
                    ->label('متاح'),

                TextColumn::make('sort_order')
                    ->label('الترتيب')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('القسم')
                    ->options(
                        fn () => Category::query()
                            ->active()
                            ->ordered()
                            ->get()
                            ->mapWithKeys(fn (Category $category) => [$category->id => $category->name]),
                    ),
                TernaryFilter::make('is_featured')
                    ->label('مميز'),
                TernaryFilter::make('is_available')
                    ->label('متاح'),
                TernaryFilter::make('is_spicy')
                    ->label('حار'),
                TernaryFilter::make('is_vegetarian')
                    ->label('نباتي'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }
}
