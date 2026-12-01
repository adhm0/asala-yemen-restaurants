<?php

namespace App\Filament\Resources\MediaDefaults\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MediaDefaultsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')
                    ->label('المفتاح')
                    ->searchable(),

                ImageColumn::make('preview')
                    ->label('المعاينة')
                    ->state(fn ($record) => $record->mediaDefaultUrl($record->key))
                    ->square()
                    ->height(48),

                ImageColumn::make('image_path')
                    ->label('الصورة المخصصة')
                    ->disk('media')
                    ->visibility('public')
                    ->placeholder('الصورة الافتراضية المدمجة')
                    ->square()
                    ->height(48),

                TextColumn::make('updated_at')
                    ->label('آخر تحديث')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
