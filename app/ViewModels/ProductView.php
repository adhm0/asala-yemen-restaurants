<?php

namespace App\ViewModels;

/**
 * Render-ready product with branch pricing and formatting resolved.
 */
readonly class ProductView
{
    public function __construct(
        public int $id,
        public string $name,
        public ?string $slug,
        public ?string $description,
        public string $price,
        public ?string $offerPrice,
        public bool $isSpicy,
        public bool $isVegetarian,
        public bool $isAvailable,
        public string $primaryImageUrl,
    ) {}
}
