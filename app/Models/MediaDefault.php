<?php

namespace App\Models;

use App\Models\Concerns\HasMediaDefaults;
use Database\Factories\MediaDefaultFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'key',
    'image_path',
])]
class MediaDefault extends Model
{
    /** @use HasFactory<MediaDefaultFactory> */
    use HasFactory, HasMediaDefaults;

    public const KEYS = [
        'product' => 'product.svg',
        'hero' => 'hero.svg',
        'category' => 'category.svg',
        'logo' => 'logo.svg',
        'favicon' => 'favicon.svg',
        'og_image' => 'og-image.svg',
    ];

    public static function bundledPathFor(string $key): string
    {
        return 'media/defaults/'.(self::KEYS[$key] ?? 'product.svg');
    }
}
