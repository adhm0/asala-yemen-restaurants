<?php

namespace App\ViewModels;

use Illuminate\Support\Collection;

/**
 * Render-ready category with its resolved products for a branch.
 */
readonly class CategoryView
{
    /**
     * @param  Collection<int, ProductView>  $products
     */
    public function __construct(
        public int $id,
        public string $name,
        public ?string $slug,
        public ?string $imagePath,
        public ?string $description,
        public Collection $products,
    ) {}
}
