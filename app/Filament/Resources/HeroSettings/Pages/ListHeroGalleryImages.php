<?php

namespace App\Filament\Resources\HeroSettings\Pages;

use App\Filament\Resources\HeroSettings\HeroGalleryImageResource;
use Filament\Resources\Pages\ListRecords;

class ListHeroGalleryImages extends ListRecords
{
    protected static string $resource = HeroGalleryImageResource::class;
}
