<?php

namespace App\Filament\Resources\HeroSettings\Pages;

use App\Filament\Resources\HeroSettings\HeroGalleryImageResource;
use Filament\Resources\Pages\EditRecord;

class EditHeroGalleryImage extends EditRecord
{
    protected static string $resource = HeroGalleryImageResource::class;
}
