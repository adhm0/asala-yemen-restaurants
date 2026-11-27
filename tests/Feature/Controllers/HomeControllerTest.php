<?php

namespace Tests\Feature\Controllers;

use App\Models\Branch;
use App\Models\BranchWorkingHour;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\LandingSection;
use App\Models\Product;
use App\Models\Restaurant;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_200_with_seeded_content(): void
    {
        Restaurant::factory()->create();
        HeroSlide::factory()->count(2)->create();
        LandingSection::factory()->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('مطعم أصالة اليمن');
    }

    public function test_hides_inactive_hero_slides(): void
    {
        Restaurant::factory()->create();
        HeroSlide::factory()->create(['is_active' => false]);

        $response = $this->get('/');

        $this->assertStringNotContainsString(
            'hidden-slide',
            $response->getContent(),
        );
    }

    public function test_renders_enhanced_landing_sections_and_branch_hours(): void
    {
        $restaurant = Restaurant::factory()->create();
        $branch = Branch::factory()->main()->create(['restaurant_id' => $restaurant->id]);

        BranchWorkingHour::create([
            'branch_id' => $branch->id,
            'day_of_week' => CarbonImmutable::now()->dayOfWeek,
            'shift_number' => 1,
            'opening_time' => '12:00',
            'closing_time' => '23:30',
            'is_closed' => false,
        ]);

        $category = Category::factory()->create(['name' => ['ar' => 'المشويات', 'en' => 'Grills']]);
        $product = Product::factory()->create(['category_id' => $category->id, 'is_available' => true]);
        $product->branches()->attach($branch->id, ['is_available' => true]);

        LandingSection::factory()->create([
            'section_key' => 'chef_note',
            'title' => ['ar' => 'كلمة الشيف', 'en' => "Chef's Note"],
            'content' => ['ar' => 'نكهات متوارثة بشغف.', 'en' => 'Inherited flavors.'],
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('مكونات طازجة يومياً')
            ->assertSee('المشويات')
            ->assertSee('كلمة الشيف')
            ->assertSee('مساحات صُممت لراحتكم')
            ->assertSee('ماذا يقول زوارنا عنا')
            ->assertSee('12:00 — 23:30');
    }
}
