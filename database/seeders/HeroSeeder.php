<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\HeroSetting;
use App\Models\HeroSlide;
use App\Models\LandingSection;
use App\Models\ProductImage;
use App\Models\Restaurant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HeroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            if (HeroSetting::query()->where('key', 'home')->exists()) {
                return;
            }

            $slide = HeroSlide::query()->active()->ordered()->first();
            $restaurant = Restaurant::query()->first();
            $hero = HeroSetting::create([
                'key' => 'home',
                'badge_text' => $restaurant?->getTranslations('name') ?: ['ar' => 'مرحباً بكم في مطعم أصالة اليمن', 'en' => 'Welcome to Asalat Al-Yaman'],
                'headline_line_one' => $slide?->getTranslations('title') ?: ['ar' => 'نكهة تجمعنا', 'en' => 'Good food.'],
                'headline_line_two' => ['ar' => 'وأصالة تلهمنا', 'en' => 'Great company.'],
                'headline_line_three' => ['ar' => 'في كل لقمة', 'en' => 'Always Asala.'],
                'description' => $slide?->getTranslations('subtitle') ?: ['ar' => 'اكتشف أطباقنا المحضرة بعناية واستمتع بلحظات لا تنسى.', 'en' => 'Discover thoughtfully prepared dishes and make every meal a moment to remember.'],
                'primary_cta_text' => ['ar' => 'استكشف القائمة', 'en' => 'Explore the menu'],
                'primary_cta_url' => '/menu',
                'secondary_cta_text' => ['ar' => 'تواصل معنا', 'en' => 'Visit us'],
                'secondary_cta_url' => '/#contact',
                'search_enabled' => true,
                'search_placeholder' => ['ar' => 'ابحث عن طبقك المفضل...', 'en' => 'Find your next favourite dish...'],
                'search_button_text' => ['ar' => 'بحث', 'en' => 'Search'],
                'popular_label' => ['ar' => 'اكتشف أصنافنا:', 'en' => 'Explore our categories:'],
                'is_active' => true,
            ]);

            $images = collect();
            foreach (ProductImage::query()->with('product')->orderBy('sort_order')->limit(12)->get() as $image) {
                if ($image->product !== null) {
                    $images->push(['image_path' => $image->image_path, 'alt_text' => $image->product->getTranslations('name')]);
                }
            }
            foreach (HeroSlide::query()->active()->ordered()->where('media_type', 'image')->get() as $image) {
                $images->push(['image_path' => $image->media_path, 'alt_text' => $image->getTranslations('title')]);
            }
            foreach (LandingSection::query()->active()->whereNotNull('image_path')->get() as $image) {
                $images->push(['image_path' => $image->image_path, 'alt_text' => $image->getTranslations('title')]);
            }
            foreach (Category::query()->active()->ordered()->whereNotNull('image_path')->get() as $image) {
                $images->push(['image_path' => $image->image_path, 'alt_text' => $image->getTranslations('name')]);
            }
            if ($images->isEmpty()) {
                $images->push(['image_path' => 'media/defaults/product.svg', 'alt_text' => ['ar' => 'طبق من أصالة', 'en' => 'A dish from Asala']]);
            }
            foreach ($images->unique('image_path')->take(18)->values() as $index => $image) {
                $hero->galleryImages()->create([...$image, 'sort_order' => $index, 'is_active' => true]);
            }
            foreach (Category::query()->active()->ordered()->limit(6)->get() as $index => $category) {
                $hero->popularCategorySelections()->create(['category_id' => $category->id, 'sort_order' => $index]);
            }
        });
    }
}
