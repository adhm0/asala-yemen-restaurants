<?php

namespace App\Filament\Resources\MediaDefaults\Pages;

use App\Filament\Resources\MediaDefaults\MediaDefaultResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMediaDefaults extends ListRecords
{
    protected static string $resource = MediaDefaultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
