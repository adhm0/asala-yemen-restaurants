<?php

namespace App\Filament\Resources\HeroSettings;

use App\Filament\Resources\Concerns\IsTranslatable;
use App\Filament\Resources\HeroSettings\Pages\EditHeroSetting;
use App\Filament\Resources\HeroSettings\Schemas\HeroSettingForm;
use App\Models\HeroSetting;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class HeroSettingResource extends Resource
{
    use IsTranslatable;

    protected static ?string $model = HeroSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'الصفحة الرئيسية';

    protected static ?string $navigationLabel = 'إعدادات الواجهة';

    protected static ?string $modelLabel = 'إعدادات الواجهة';

    public static function form(Schema $schema): Schema
    {
        return HeroSettingForm::configure($schema);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getIndexUrl(array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null, bool $shouldGuessMissingParameters = false): string
    {
        return static::getUrl('edit', ['record' => HeroSetting::query()->where('key', 'home')->value('id') ?? 1]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('key', 'home');
    }

    public static function getPages(): array
    {
        return [
            'edit' => EditHeroSetting::route('/{record}/edit'),
        ];
    }
}
