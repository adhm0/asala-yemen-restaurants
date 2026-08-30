<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductResourceTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_list_products_renders(): void
    {
        Product::factory()->count(3)->create();

        $this->actingAs($this->admin())
            ->get('/admin/products')
            ->assertSuccessful();
    }

    public function test_create_product_page_renders(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/products/create')
            ->assertSuccessful();
    }

    public function test_edit_product_page_renders(): void
    {
        $product = Product::factory()->create();

        $this->actingAs($this->admin())
            ->get("/admin/products/{$product->id}/edit")
            ->assertSuccessful();
    }

    public function test_create_product_requires_name_and_category(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => null,
                'category_id' => null,
            ])
            ->call('create')
            ->assertHasFormErrors(['name' => 'required', 'category_id' => 'required']);
    }

    public function test_creates_product_with_translatable_name(): void
    {
        $this->actingAs($this->admin());
        $category = Category::factory()->create();

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Asala Burger',
                'slug' => 'asala-burger',
                'category_id' => $category->id,
                'price' => 25,
                'is_available' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'name->en' => 'Asala Burger',
        ]);
    }
}
