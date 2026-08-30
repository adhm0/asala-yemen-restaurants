<?php

namespace App\Models;

use App\Models\Concerns\HasMediaDefaults;
use Database\Factories\RestaurantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'name',
    'logo_path',
    'favicon_path',
    'description',
    'default_currency',
    'meta_title',
    'meta_description',
    'og_image_path',
])]
class Restaurant extends Model
{
    /** @use HasFactory<RestaurantFactory> */
    use HasFactory, HasMediaDefaults, HasTranslations;

    public array $translatable = ['name', 'description', 'meta_title', 'meta_description'];

    public function getLogoUrlAttribute(): string
    {
        return $this->mediaUrl('logo_path', 'logo');
    }

    public function getFaviconUrlAttribute(): string
    {
        return $this->mediaUrl('favicon_path', 'favicon');
    }

    public function getOgImageUrlAttribute(): string
    {
        return $this->mediaUrl('og_image_path', 'og_image');
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class);
    }
}
