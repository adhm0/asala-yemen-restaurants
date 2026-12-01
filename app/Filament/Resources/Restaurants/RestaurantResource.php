<?php

namespace App\Filament\Resources\Restaurants;

use App\Filament\Resources\Concerns\IsTranslatable;
use App\Filament\Resources\Restaurants\Pages\EditRestaurant;
use App\Models\Restaurant;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class RestaurantResource extends Resource
{
    use IsTranslatable;

    protected static ?string $model = Restaurant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'الإعدادات';

    protected static ?string $navigationLabel = 'بيانات المطعم';

    protected static ?string $modelLabel = 'المطعم';

    protected static ?string $recordTitleAttribute = 'name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getIndexUrl(array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?Model $tenant = null, bool $shouldGuessMissingParameters = false): string
    {
        return static::getUrl('edit', ['record' => Restaurant::query()->value('id') ?? 1]);
    }

    public static function getPages(): array
    {
        return [
            'edit' => EditRestaurant::route('/{record}/edit'),
        ];
    }

    /**
     * Single-record resource: always target the first restaurant.
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereKey(Restaurant::query()->value('id'))
            ->limit(1);
    }
}
