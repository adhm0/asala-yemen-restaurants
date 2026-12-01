<?php

namespace App\Filament\Resources\MediaDefaults;

use App\Filament\Resources\MediaDefaults\Pages\CreateMediaDefault;
use App\Filament\Resources\MediaDefaults\Pages\EditMediaDefault;
use App\Filament\Resources\MediaDefaults\Pages\ListMediaDefaults;
use App\Filament\Resources\MediaDefaults\Schemas\MediaDefaultForm;
use App\Filament\Resources\MediaDefaults\Tables\MediaDefaultsTable;
use App\Models\MediaDefault;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MediaDefaultResource extends Resource
{
    protected static ?string $model = MediaDefault::class;

    protected static string|UnitEnum|null $navigationGroup = 'الإعدادات';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?string $navigationLabel = 'الصور الافتراضية';

    protected static ?string $modelLabel = 'صورة افتراضية';

    protected static ?string $pluralModelLabel = 'الصور الافتراضية';

    public static function form(Schema $schema): Schema
    {
        return MediaDefaultForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MediaDefaultsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMediaDefaults::route('/'),
            'create' => CreateMediaDefault::route('/create'),
            'edit' => EditMediaDefault::route('/{record}/edit'),
        ];
    }
}
