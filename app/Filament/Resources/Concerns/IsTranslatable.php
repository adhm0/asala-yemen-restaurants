<?php

namespace App\Filament\Resources\Concerns;

use LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable;

trait IsTranslatable
{
    use Translatable;

    public static function getTranslatableLocales(): array
    {
        return ['ar', 'en'];
    }
}
