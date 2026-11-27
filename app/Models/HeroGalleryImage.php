<?php

namespace App\Models;

use App\Models\Concerns\HasMediaDefaults;
use Database\Factories\HeroGalleryImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['hero_setting_id', 'image_path', 'alt_text', 'link_url', 'sort_order', 'is_active'])]
class HeroGalleryImage extends Model
{
    /** @use HasFactory<HeroGalleryImageFactory> */
    use HasFactory, HasMediaDefaults;

    public function heroSetting(): BelongsTo
    {
        return $this->belongsTo(HeroSetting::class);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->mediaUrl('image_path', 'hero');
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'alt_text' => 'array'];
    }
}
