<?php

namespace Database\Factories;

use App\Models\HeroSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSetting>
 */
class HeroSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => 'home',
            'badge_text' => ['ar' => 'أصالة، نكهة تستحق التجربة', 'en' => 'Asala, a taste worth discovering'],
            'headline_line_one' => ['ar' => 'نكهة تجمعنا', 'en' => 'Good food.'],
            'headline_line_two' => ['ar' => 'وأصالة تلهمنا', 'en' => 'Great company.'],
            'headline_line_three' => ['ar' => 'في كل لقمة', 'en' => 'Always Asala.'],
            'description' => ['ar' => 'اكتشف أطباقنا المحضرة بعناية واستمتع بلحظات لا تنسى.', 'en' => 'Discover thoughtfully prepared dishes and make every meal a moment to remember.'],
            'primary_cta_text' => ['ar' => 'استكشف القائمة', 'en' => 'Explore the menu'],
            'primary_cta_url' => '/menu',
            'secondary_cta_text' => ['ar' => 'تواصل معنا', 'en' => 'Visit us'],
            'secondary_cta_url' => '/#contact',
            'search_enabled' => true,
            'search_placeholder' => ['ar' => 'ابحث عن طبقك المفضل...', 'en' => 'Find your next favourite dish...'],
            'search_button_text' => ['ar' => 'بحث', 'en' => 'Search'],
            'popular_label' => ['ar' => 'اكتشف أصنافنا:', 'en' => 'Explore our categories:'],
            'is_active' => true,
        ];
    }
}
