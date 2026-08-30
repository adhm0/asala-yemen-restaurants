<?php

namespace App\Models;

use Database\Factories\BranchFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'restaurant_id',
    'name',
    'slug',
    'address_text',
    'city',
    'latitude',
    'longitude',
    'google_maps_url',
    'is_main',
    'is_active',
    'sort_order',
])]
class Branch extends Model
{
    /** @use HasFactory<BranchFactory> */
    use HasFactory, HasTranslations, SoftDeletes;

    public array $translatable = ['name', 'address_text', 'city'];

    protected static function booted(): void
    {
        static::saving(function (Branch $branch) {
            if (! $branch->is_main) {
                return;
            }

            static::where('restaurant_id', $branch->restaurant_id)
                ->where('id', '!=', $branch->id)
                ->update(['is_main' => false]);
        });
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function main(Builder $query): Builder
    {
        return $query->where('is_main', true);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function phones(): HasMany
    {
        return $this->hasMany(BranchPhone::class);
    }

    public function workingHours(): HasMany
    {
        return $this->hasMany(BranchWorkingHour::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot(['price_override', 'offer_price_override', 'is_available']);
    }
}
