<?php

namespace App\Models;

use Database\Factories\HeroSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'key', 'badge_text', 'headline_line_one', 'headline_line_two', 'headline_line_three',
    'description', 'primary_cta_text', 'primary_cta_url', 'secondary_cta_text',
    'secondary_cta_url', 'search_enabled', 'search_placeholder', 'search_button_text',
    'popular_label', 'is_active',
])]
class HeroSetting extends Model
{
    /** @use HasFactory<HeroSettingFactory> */
    use HasFactory, HasTranslations;

    public array $translatable = [
        'badge_text', 'headline_line_one', 'headline_line_two', 'headline_line_three',
        'description', 'primary_cta_text', 'secondary_cta_text', 'search_placeholder',
        'search_button_text', 'popular_label',
    ];

    public function galleryImages(): HasMany
    {
        return $this->hasMany(HeroGalleryImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function popularCategorySelections(): HasMany
    {
        return $this->hasMany(HeroPopularCategory::class)->orderBy('sort_order')->orderBy('id');
    }

    protected function casts(): array
    {
        return [
            'search_enabled' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
