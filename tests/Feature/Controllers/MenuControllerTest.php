<?php

namespace Tests\Feature\Controllers;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use App\Models\Restaurant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_200_with_menu_content(): void
    {
        $restaurant = Restaurant::factory()->create();
        $branch = Branch::factory()->main()->create(['restaurant_id' => $restaurant->id]);
        $category = Category::factory()->create();
        Product::factory()->create([
            'category_id' => $category->id,
            'name' => ['ar' => 'برجر أصالة', 'en' => 'Asala Burger'],
        ]);

        $this->get('/menu')
            ->assertOk()
            ->assertSee('برجر أصالة');
    }

    public function test_returns_200_when_no_branch_exists(): void
    {
        Restaurant::factory()->create();

        $this->get('/menu')
            ->assertOk();
    }
}
