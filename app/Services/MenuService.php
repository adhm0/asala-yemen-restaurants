<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\Product;
use App\Repositories\Contracts\MenuRepository;
use App\ViewModels\CategoryView;
use App\ViewModels\MenuView;
use App\ViewModels\ProductView;
use Illuminate\Support\Collection;

class MenuService
{
    public function __construct(
        private MenuRepository $menuRepository,
    ) {}

    /**
     * Resolve the full menu for a branch as a render-ready MenuView.
     * Branch-specific price overrides from the pivot are applied.
     */
    public function menuForBranch(Branch $branch, string $currency = 'SAR', string $locale = 'en', string $search = '', ?string $categorySlug = null): MenuView
    {
        $priceService = new PriceService($currency, $locale);

        $categories = $this->menuRepository
            ->menuForBranch($branch, trim($search), $categorySlug)
            ->map(fn ($category) => new CategoryView(
                id: $category->id,
                name: $category->name,
                slug: $category->slug,
                imagePath: $category->image_path,
                description: $category->description,
                products: $category->products->map(
                    fn (Product $product) => $this->toProductView($product, $branch, $priceService),
                ),
            ));

        return new MenuView($categories, $currency);
    }

    /**
     * Featured dishes for the homepage showcase.
     *
     * @return Collection<int, ProductView>
     */
    public function featuredForBranch(Branch $branch, string $currency = 'SAR', string $locale = 'en'): Collection
    {
        $priceService = new PriceService($currency, $locale);

        return $this->menuRepository
            ->featuredForBranch($branch)
            ->map(fn (Product $product) => $this->toProductView($product, $branch, $priceService));
    }

    /**
     * Active menu categories for the homepage teaser.
     *
     * @return Collection<int, CategoryView>
     */
    public function categoriesForBranch(Branch $branch, int $limit = 4): Collection
    {
        return $this->menuRepository
            ->categoriesForBranch($branch, $limit)
            ->map(fn ($category): CategoryView => new CategoryView(
                id: $category->id,
                name: $category->name,
                slug: $category->slug,
                imagePath: $category->image_url,
                description: $category->description,
                products: collect(),
            ));
    }

    private function toProductView(Product $product, Branch $branch, PriceService $priceService): ProductView
    {
        $pivot = $product->branches->firstWhere('id', $branch->id);

        $price = $pivot?->pivot->price_override ?? $product->price;
        $offerPrice = $pivot?->pivot->offer_price_override ?? $product->offer_price;

        return new ProductView(
            id: $product->id,
            name: $product->name,
            slug: $product->slug,
            description: $product->description,
            price: $priceService->format($price),
            offerPrice: $offerPrice !== null ? $priceService->format($offerPrice) : null,
            isSpicy: $product->is_spicy,
            isVegetarian: $product->is_vegetarian,
            isAvailable: $product->is_available,
            primaryImageUrl: $product->primary_image_url,
        );
    }
}
