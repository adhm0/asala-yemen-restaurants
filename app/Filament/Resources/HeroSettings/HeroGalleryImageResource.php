<?php

namespace App\Filament\Resources\HeroSettings;

use App\Filament\Resources\HeroSettings\Pages\CreateHeroGalleryImage;
use App\Filament\Resources\HeroSettings\Pages\EditHeroGalleryImage;
use App\Filament\Resources\HeroSettings\Pages\ListHeroGalleryImages;
use App\Filament\Resources\HeroSettings\Schemas\HeroGalleryImageForm;
use App\Filament\Resources\HeroSettings\Tables\HeroGalleryImagesTable;
use App\Models\HeroGalleryImage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class HeroGalleryImageResource extends Resource
{
    protected static ?string $model = HeroGalleryImage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'الصفحة الرئيسية';

    protected static ?string $navigationLabel = 'معرض الواجهة';

    protected static ?string $modelLabel = 'صورة معرض الواجهة';

    protected static ?string $pluralModelLabel = 'صور معرض الواجهة';

    public static function form(Schema $schema): Schema
    {
        return HeroGalleryImageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HeroGalleryImagesTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('heroSetting', fn (Builder $query) => $query->where('key', 'home'));
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHeroGalleryImages::route('/'),
            'create' => CreateHeroGalleryImage::route('/create'),
            'edit' => EditHeroGalleryImage::route('/{record}/edit'),
        ];
    }
}
