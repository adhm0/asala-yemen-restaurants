<?php

namespace App\Models;

use App\Models\Concerns\HasMediaDefaults;
use Database\Factories\LandingSectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'section_key',
    'title',
    'content',
    'image_path',
    'is_active',
])]
class LandingSection extends Model
{
    /** @use HasFactory<LandingSectionFactory> */
    use HasFactory, HasMediaDefaults, HasTranslations, SoftDeletes;

    public array $translatable = ['title', 'content'];

    public function getImageUrlAttribute(): string
    {
        return $this->mediaUrl('image_path', 'hero');
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function forKey(Builder $query, string $sectionKey): Builder
    {
        return $query->where('section_key', $sectionKey);
    }
}
