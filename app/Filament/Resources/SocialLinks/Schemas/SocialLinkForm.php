<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use App\Enums\SocialPlatform;
use App\Models\Restaurant;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('restaurant_id')
                    ->label('Restaurant')
                    ->options(
                        fn () => Restaurant::query()
                            ->orderBy('id')
                            ->get()
                            ->mapWithKeys(fn (Restaurant $restaurant) => [$restaurant->id => $restaurant->name]),
                    )
                    ->default(fn () => Restaurant::query()->value('id'))
                    ->required(),
                Select::make('platform')
                    ->options(SocialPlatform::class)
                    ->required(),
                TextInput::make('url')
                    ->url()
                    ->required(),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }
}
