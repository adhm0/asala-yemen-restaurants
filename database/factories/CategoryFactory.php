<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['ar' => 'برجر', 'en' => 'Burgers'],
            'slug' => fake()->unique()->slug(),
            'description' => ['ar' => 'برجر شهي من لحم طازج', 'en' => 'Delicious burgers made with fresh meat'],
            'image_path' => null,
            'meta_title' => ['ar' => 'برجر', 'en' => 'Burgers'],
            'meta_description' => ['ar' => 'أشهى أنواع البرجر', 'en' => 'The tastiest burgers'],
            'sort_order' => 0,
            'is_active' => true,
        ];
    }

    public function parent(Category $parent): static
    {
        return $this->state(fn (array $attributes) => ['parent_id' => $parent->id]);
    }
}
