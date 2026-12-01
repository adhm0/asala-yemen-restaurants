<?php

namespace App\Filament\Resources\SocialLinks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class SocialLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('platform')
                    ->label('الأيقونة')
                    ->icon(fn (string $state): string => match ($state) {
                        'instagram' => 'heroicon-o-camera',
                        'tiktok' => 'heroicon-o-musical-note',
                        'facebook' => 'heroicon-o-thumb-up',
                        'x' => 'heroicon-o-at-symbol',
                        'snapchat' => 'heroicon-o-sparkles',
                        default => 'heroicon-o-link',
                    }),

                TextColumn::make('platform')
                    ->label('المنصة'),

                TextColumn::make('url')
                    ->label('الرابط')
                    ->searchable()
                    ->limit(40),

                ToggleColumn::make('is_active')
                    ->label('نشط'),

                TextColumn::make('sort_order')
                    ->label('الترتيب')
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('نشط'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }
}
