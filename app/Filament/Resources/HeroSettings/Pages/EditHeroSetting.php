<?php

namespace App\Filament\Resources\HeroSettings\Pages;

use App\Filament\Resources\HeroSettings\HeroSettingResource;
use App\Models\HeroSetting;
use Filament\Resources\Pages\EditRecord;
use LaraZeus\SpatieTranslatable\Actions\LocaleSwitcher;
use LaraZeus\SpatieTranslatable\Resources\Pages\EditRecord\Concerns\Translatable;

class EditHeroSetting extends EditRecord
{
    use Translatable;

    protected static string $resource = HeroSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            LocaleSwitcher::make(),
        ];
    }

    public function mount(int|string|null $record = null): void
    {
        $hero = HeroSetting::query()->firstOrCreate(['key' => 'home'], [
            'headline_line_one' => ['ar' => 'مرحباً بكم في أصالة', 'en' => 'Welcome to Asala'],
        ]);

        parent::mount($record ?? $hero->getKey());
    }
}
