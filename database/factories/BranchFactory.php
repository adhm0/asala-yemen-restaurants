<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'restaurant_id' => Restaurant::factory(),
            'name' => ['ar' => 'الفرع الرئيسي', 'en' => 'Main Branch'],
            'slug' => fake()->unique()->slug(),
            'address_text' => ['ar' => 'الرياض، حي العليا', 'en' => 'Riyadh, Al Olaya'],
            'city' => ['ar' => 'الرياض', 'en' => 'Riyadh'],
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'google_maps_url' => fake()->url(),
            'is_main' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function main(): static
    {
        return $this->state(fn (array $attributes) => ['is_main' => true]);
    }
}
