<?php

namespace App\Filament\Resources\HeroSettings\Pages;

use App\Filament\Resources\HeroSettings\HeroGalleryImageResource;
use App\Models\HeroSetting;
use Filament\Resources\Pages\CreateRecord;

class CreateHeroGalleryImage extends CreateRecord
{
    protected static string $resource = HeroGalleryImageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['hero_setting_id'] = HeroSetting::query()->firstOrCreate(
            ['key' => 'home'],
            ['headline_line_one' => ['ar' => 'مرحباً بكم في أصالة', 'en' => 'Welcome to Asala']],
        )->getKey();

        return $data;
    }
}
