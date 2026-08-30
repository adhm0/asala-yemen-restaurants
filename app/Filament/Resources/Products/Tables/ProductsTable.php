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
                    ->label('Image')
                    ->square()
                    ->height(48),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Category')
                    ->searchable(),

                TextColumn::make('price')
                    ->money('SAR')
                    ->sortable(),

                TextColumn::make('offer_price')
                    ->label('Offer')
                    ->money('SAR')
                    ->placeholder('—'),

                ToggleColumn::make('is_featured'),

                ToggleColumn::make('is_available'),

                TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Category')
                    ->options(
                        fn () => Category::query()
                            ->active()
                            ->ordered()
                            ->get()
                            ->mapWithKeys(fn (Category $category) => [$category->id => $category->name]),
                    ),
                TernaryFilter::make('is_featured')
                    ->label('Featured'),
                TernaryFilter::make('is_available')
                    ->label('Available'),
                TernaryFilter::make('is_spicy')
                    ->label('Spicy'),
                TernaryFilter::make('is_vegetarian')
                    ->label('Vegetarian'),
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
