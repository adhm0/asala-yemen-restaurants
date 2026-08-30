<?php

namespace App\Filament\Resources\Restaurants\Pages;

use App\Filament\Resources\Restaurants\RestaurantResource;
use App\Models\Restaurant;
use Filament\Resources\Pages\EditRecord;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;

class EditRestaurant extends EditRecord
{
    use Translatable;

    protected static string $resource = RestaurantResource::class;

    public function mount(int|string|null $record = null): void
    {
        $record ??= Restaurant::query()->value('id');

        if ($record === null) {
            $record = Restaurant::create([
                'name' => ['ar' => 'مطعم', 'en' => 'Restaurant'],
            ]);
        }

        parent::mount($record);
    }

    protected function getHeaderActions(): array
    {
        return [
            LocaleSwitcher::make(),
        ];
    }
}
