<?php

namespace Database\Factories;

use App\Models\HeroGalleryImage;
use App\Models\HeroSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroGalleryImage>
 */
class HeroGalleryImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hero_setting_id' => HeroSetting::factory(),
            'image_path' => 'media/defaults/product.svg',
            'alt_text' => ['ar' => 'طبق من أصالة', 'en' => 'A dish from Asala'],
            'link_url' => null,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
