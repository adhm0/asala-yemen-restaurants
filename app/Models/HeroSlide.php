<?php

namespace App\Models;

use App\Enums\MediaType;
use App\Models\Concerns\HasMediaDefaults;
use Database\Factories\HeroSlideFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'title',
    'subtitle',
    'media_type',
    'media_path',
    'poster_path',
    'cta_text',
    'cta_url',
    'sort_order',
    'is_active',
])]
class HeroSlide extends Model
{
    /** @use HasFactory<HeroSlideFactory> */
    use HasFactory, HasMediaDefaults, HasTranslations, SoftDeletes;

    public array $translatable = ['title', 'subtitle', 'cta_text'];

    public function getMediaUrlAttribute(): string
    {
        return $this->mediaUrl('media_path', 'hero');
    }

    public function getPosterUrlAttribute(): string
    {
        return $this->mediaUrl('poster_path', 'hero');
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    protected function casts(): array
    {
        return [
            'media_type' => MediaType::class,
            'is_active' => 'boolean',
        ];
    }
}
