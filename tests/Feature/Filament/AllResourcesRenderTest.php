<?php

namespace Tests\Feature\Filament;

use App\Models\Allergen;
use App\Models\Branch;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\HeroGalleryImage;
use App\Models\HeroSetting;
use App\Models\HeroSlide;
use App\Models\LandingSection;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllResourcesRenderTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create();
    }

    public function test_all_resource_list_pages_render(): void
    {
        $this->actingAs($this->admin());

        Category::factory()->count(2)->create();
        Product::factory()->count(2)->create();
        $branch = Branch::factory()->create();
        HeroSlide::factory()->count(2)->create();
        HeroSetting::factory()->create(['key' => 'home']);
        LandingSection::factory()->create();
        Restaurant::factory()->create();
        Allergen::factory()->count(2)->create();
        ContactMessage::factory()->create();

        $paths = [
            '/admin/categories',
            '/admin/products',
            '/admin/branches',
            '/admin/hero-slides',
            '/admin/hero-settings/hero-gallery-images',
            '/admin/landing-sections',
            '/admin/social-links',
            '/admin/allergens',
            '/admin/contact-messages',
            '/admin/media-defaults',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertSuccessful($path);
        }
    }

    public function test_restaurant_edit_page_renders(): void
    {
        Restaurant::factory()->create();

        $this->actingAs($this->admin())
            ->get('/admin/restaurants/1/edit')
            ->assertSuccessful();
    }

    public function test_hero_gallery_list_create_and_edit_pages_render(): void
    {
        $this->actingAs($this->admin());

        $hero = HeroSetting::factory()->create(['key' => 'home']);
        $image = HeroGalleryImage::factory()->create(['hero_setting_id' => $hero->id]);

        $this->get('/admin/hero-settings/hero-gallery-images')->assertSuccessful();
        $this->get('/admin/hero-settings/hero-gallery-images/create')->assertSuccessful();
        $this->get("/admin/hero-settings/hero-gallery-images/{$image->id}/edit")->assertSuccessful();
    }

    public function test_branch_create_and_edit_pages_render(): void
    {
        $this->actingAs($this->admin());

        $this->get('/admin/branches/create')->assertSuccessful();

        $branch = Branch::factory()->create();
        $this->get("/admin/branches/{$branch->id}/edit")->assertSuccessful();
    }
}
