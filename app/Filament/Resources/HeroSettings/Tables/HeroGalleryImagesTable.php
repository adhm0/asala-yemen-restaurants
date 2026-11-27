<?php

namespace App\Filament\Resources\HeroSettings\Tables;

use App\Filament\Resources\HeroSettings\HeroGalleryImageResource;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class HeroGalleryImagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_url')
                    ->label('Photo')
                    ->square()
                    ->height(64),
                TextColumn::make('alt_text')
                    ->label('Image description')
                    ->formatStateUsing(fn (array|string|null $state): string => is_array($state)
                        ? ($state[app()->getLocale()] ?? $state['ar'] ?? $state['en'] ?? '')
                        : (string) $state),
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Visible'),
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Add gallery image')
                    ->url(fn (): string => HeroGalleryImageResource::getUrl('create')),
            ])
            ->recordActions([
                EditAction::make()
                    ->modalHeading('Edit hero gallery image'),
                DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }
}
