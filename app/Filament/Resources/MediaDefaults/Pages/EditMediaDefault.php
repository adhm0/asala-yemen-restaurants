<?php

namespace App\Filament\Resources\MediaDefaults\Pages;

use App\Filament\Resources\MediaDefaults\MediaDefaultResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMediaDefault extends EditRecord
{
    protected static string $resource = MediaDefaultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
