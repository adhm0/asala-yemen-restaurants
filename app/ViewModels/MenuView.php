<?php

namespace App\ViewModels;

use Illuminate\Support\Collection;

/**
 * Render-ready menu data for a branch, with branch-specific pricing applied.
 */
readonly class MenuView
{
    /**
     * @param  Collection<int, CategoryView>  $categories
     */
    public function __construct(
        public Collection $categories,
        public ?string $currency,
    ) {}

    public function categories(): Collection
    {
        return $this->categories;
    }

    public function isEmpty(): bool
    {
        return $this->categories->every(fn (CategoryView $category) => $category->products->isEmpty());
    }
}
