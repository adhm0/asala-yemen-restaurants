<?php

namespace Database\Factories;

use App\Models\LandingSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LandingSection>
 */
class LandingSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'section_key' => fake()->unique()->slug(),
            'title' => ['ar' => 'قصتنا', 'en' => 'Our Story'],
            'content' => ['ar' => 'نحكي قصة الأصالة والذوق الرفيع', 'en' => 'A story of authenticity and fine taste'],
            'image_path' => null,
            'is_active' => true,
        ];
    }
}
