<?php

namespace Database\Factories;

use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Restaurant>
 */
class RestaurantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['ar' => 'مطعم أصالة اليمن', 'en' => 'Asalat Al-Yaman Restaurant'],
            'logo_path' => null,
            'favicon_path' => null,
            'description' => ['ar' => 'أكلات أصيلة بلمسة عصرية', 'en' => 'Authentic cuisine with a modern touch'],
            'default_currency' => 'SAR',
            'meta_title' => ['ar' => 'مطعم أصالة اليمن', 'en' => 'Asalat Al-Yaman Restaurant'],
            'meta_description' => ['ar' => 'مطعم يقدم أكلات أصيلة', 'en' => 'Restaurant serving authentic dishes'],
            'og_image_path' => null,
        ];
    }
}
