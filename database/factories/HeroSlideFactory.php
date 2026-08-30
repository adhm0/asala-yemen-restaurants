<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ['ar' => 'مرحباً بكم في أصالة', 'en' => 'Welcome to Asala'],
            'subtitle' => ['ar' => 'أشهى الأطباق بانتظاركم', 'en' => 'The tastiest dishes await you'],
            'media_type' => 'image',
            'media_path' => 'media/defaults/hero.svg',
            'poster_path' => null,
            'cta_text' => ['ar' => 'استكشف القائمة', 'en' => 'Explore the menu'],
            'cta_url' => '#menu',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
