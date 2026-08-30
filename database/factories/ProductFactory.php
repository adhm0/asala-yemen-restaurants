<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => ['ar' => 'برجر كلاسيك', 'en' => 'Classic Burger'],
            'slug' => fake()->unique()->slug(),
            'description' => ['ar' => 'قطعة لحم مع الصلصة الخاصة', 'en' => 'Beef patty with signature sauce'],
            'price' => fake()->randomFloat(2, 10, 60),
            'offer_price' => null,
            'calories' => fake()->numberBetween(250, 1200),
            'preparation_time_minutes' => fake()->numberBetween(10, 40),
            'is_spicy' => false,
            'is_vegetarian' => false,
            'is_featured' => false,
            'is_available' => true,
            'meta_title' => ['ar' => 'برجر كلاسيك', 'en' => 'Classic Burger'],
            'meta_description' => ['ar' => 'برجر كلاسيك شهي', 'en' => 'A tasty classic burger'],
            'sort_order' => 0,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => ['is_featured' => true]);
    }

    public function spicy(): static
    {
        return $this->state(fn (array $attributes) => ['is_spicy' => true]);
    }

    public function vegetarian(): static
    {
        return $this->state(fn (array $attributes) => ['is_vegetarian' => true]);
    }

    public function onOffer(float $offerPrice): static
    {
        return $this->state(fn (array $attributes) => ['offer_price' => $offerPrice]);
    }
}
