<?php

namespace App\Models;

use App\Models\Concerns\HasMediaDefaults;
use Database\Factories\ProductFactory;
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
    'category_id',
    'name',
    'slug',
    'description',
    'price',
    'offer_price',
    'calories',
    'preparation_time_minutes',
    'is_spicy',
    'is_vegetarian',
    'is_featured',
    'is_available',
    'meta_title',
    'meta_description',
    'sort_order',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, HasMediaDefaults, HasTranslations, SoftDeletes;

    public array $translatable = ['name', 'description', 'meta_title', 'meta_description'];

    /**
     * Public URL of the primary image, or the default product placeholder.
     */
    public function getPrimaryImageUrlAttribute(): string
    {
        return $this->mediaUrlFromPath($this->primaryImage->first()?->image_path, 'product');
    }

    #[Scope]
    protected function available(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    #[Scope]
    protected function featured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Products available at a given branch: no pivot row, or pivot marked available.
     */
    #[Scope]
    protected function availableForBranch(Builder $query, Branch $branch): Builder
    {
        return $query->whereDoesntHave('branches', function (Builder $q) use ($branch) {
            $q->where('branches.id', $branch->id)->where('is_available', false);
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage(): HasMany
    {
        return $this->hasMany(ProductImage::class)->where('is_primary', true);
    }

    public function allergens(): BelongsToMany
    {
        return $this->belongsToMany(Allergen::class);
    }

    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(Branch::class)
            ->withPivot(['price_override', 'offer_price_override', 'is_available']);
    }

    /**
     * Editable pivot rows for the branch availability & pricing repeater.
     */
    public function branchOverrides(): HasMany
    {
        return $this->hasMany(BranchProduct::class);
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'offer_price' => 'decimal:2',
            'is_spicy' => 'boolean',
            'is_vegetarian' => 'boolean',
            'is_featured' => 'boolean',
            'is_available' => 'boolean',
        ];
    }
}
