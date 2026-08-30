<?php

namespace Tests\Feature\Services;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\Restaurant;
use App\Services\MenuService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuServiceTest extends TestCase
{
    use RefreshDatabase;

    private function makeBranch(): Branch
    {
        $restaurant = Restaurant::factory()->create();

        return Branch::factory()->create(['restaurant_id' => $restaurant->id]);
    }

    public function test_menu_for_branch_returns_available_products_only(): void
    {
        $branch = $this->makeBranch();
        $category = Category::factory()->create();

        $available = Product::factory()->create(['category_id' => $category->id]);
        Product::factory()->create(['category_id' => $category->id, 'is_available' => false]);

        $view = app(MenuService::class)->menuForBranch($branch, 'SAR', 'en');

        $this->assertSame(1, $view->categories->count());
        $this->assertSame(1, $view->categories->first()->products->count());
        $this->assertSame($available->id, $view->categories->first()->products->first()->id);
    }

    public function test_menu_for_branch_applies_branch_price_override(): void
    {
        $branch = $this->makeBranch();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id, 'price' => 25.00]);

        $branch->products()->attach($product->id, ['price_override' => 30.00, 'is_available' => true]);

        $view = app(MenuService::class)->menuForBranch($branch, 'SAR', 'en');
        $productView = $view->categories->first()->products->first();

        $this->assertSame('SAR 30', $productView->price);
    }

    public function test_menu_for_branch_falls_back_to_base_price_without_override(): void
    {
        $branch = $this->makeBranch();
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id, 'price' => 25.00]);

        $view = app(MenuService::class)->menuForBranch($branch, 'SAR', 'en');

        $this->assertSame('SAR 25', $view->categories->first()->products->first()->price);
    }

    public function test_menu_for_branch_excludes_product_marked_unavailable_for_branch(): void
    {
        $branch = $this->makeBranch();
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $branch->products()->attach($product->id, ['is_available' => false]);

        $view = app(MenuService::class)->menuForBranch($branch, 'SAR', 'en');

        $this->assertSame(0, $view->categories->first()->products->count());
    }

    public function test_featured_for_branch_returns_only_featured_products(): void
    {
        $branch = $this->makeBranch();
        $category = Category::factory()->create();

        Product::factory()->featured()->create(['category_id' => $category->id]);
        Product::factory()->create(['category_id' => $category->id]);

        $featured = app(MenuService::class)->featuredForBranch($branch, 'SAR', 'en');

        $this->assertSame(1, $featured->count());
    }
}
