<?php

namespace App\Models;

use App\Models\Concerns\HasMediaDefaults;
use Database\Factories\AllergenFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'name',
    'icon_path',
])]
class Allergen extends Model
{
    /** @use HasFactory<AllergenFactory> */
    use HasFactory, HasMediaDefaults, HasTranslations;

    public array $translatable = ['name'];

    public function getIconUrlAttribute(): string
    {
        return $this->mediaUrl('icon_path', 'category');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }
}
