<?php

namespace Database\Seeders;

use App\Enums\BranchPhoneType;
use App\Enums\SocialPlatform;
use App\Models\Allergen;
use App\Models\Branch;
use App\Models\BranchPhone;
use App\Models\BranchWorkingHour;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\HeroSlide;
use App\Models\LandingSection;
use App\Models\MediaDefault;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Restaurant;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedUsers();
        $this->seedMediaDefaults();
        $restaurant = $this->seedBrand();
        $branches = $this->seedBranches($restaurant);
        $this->seedLandingContent($restaurant);
        $menu = $this->seedMenu($branches);
        $this->seedAllergens($menu['products']);
        $this->seedInquiries();
        $this->call(HeroSeeder::class);
    }

    private function seedMediaDefaults(): void
    {
        foreach (array_keys(MediaDefault::KEYS) as $key) {
            MediaDefault::firstOrCreate(['key' => $key]);
        }
    }

    private function seedUsers(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@asala.test'],
            [
                'name' => 'المدير',
                'password' => 'password',
            ],
        );
    }

    private function seedBrand(): Restaurant
    {
        $restaurant = Restaurant::factory()->create();

        foreach (SocialPlatform::cases() as $index => $platform) {
            SocialLink::create([
                'restaurant_id' => $restaurant->id,
                'platform' => $platform,
                'url' => "https://{$platform->value}.com/asala",
                'sort_order' => $index,
                'is_active' => true,
            ]);
        }

        return $restaurant;
    }

    /**
     * @return array<int, Branch>
     */
    private function seedBranches(Restaurant $restaurant): array
    {
        $branches = [];

        $main = Branch::factory()->main()->create([
            'restaurant_id' => $restaurant->id,
            'name' => ['ar' => 'الفرع الرئيسي — العليا', 'en' => 'Main Branch — Al Olaya'],
            'slug' => 'main-branch',
            'address_text' => ['ar' => 'شارع التحلية، حي العليا', 'en' => 'Tahlia Street, Al Olaya'],
            'city' => ['ar' => 'الرياض', 'en' => 'Riyadh'],
            'latitude' => 24.69067,
            'longitude' => 46.68515,
        ]);
        $branches[] = $main;

        $second = Branch::factory()->create([
            'restaurant_id' => $restaurant->id,
            'name' => ['ar' => 'فرع النخيل', 'en' => 'Al Nakheel Branch'],
            'slug' => 'nakheel-branch',
            'address_text' => ['ar' => 'طريق الملك فهد، حي النخيل', 'en' => 'King Fahd Road, Al Nakheel'],
            'city' => ['ar' => 'الرياض', 'en' => 'Riyadh'],
            'latitude' => 24.79564,
            'longitude' => 46.62521,
            'sort_order' => 1,
        ]);
        $branches[] = $second;

        foreach ($branches as $branch) {
            BranchPhone::create([
                'branch_id' => $branch->id,
                'phone_number' => '+966 500 000 000',
                'type' => BranchPhoneType::Mobile,
                'is_primary' => true,
                'sort_order' => 0,
            ]);
            BranchPhone::create([
                'branch_id' => $branch->id,
                'phone_number' => '+966 11 000 0000',
                'type' => BranchPhoneType::Landline,
                'is_primary' => false,
                'sort_order' => 1,
            ]);

            $this->seedWorkingHours($branch);
        }

        return $branches;
    }

    private function seedWorkingHours(Branch $branch): void
    {
        foreach (range(0, 6) as $day) {
            $isFriday = $day === 5;

            BranchWorkingHour::create([
                'branch_id' => $branch->id,
                'day_of_week' => $day,
                'shift_number' => 1,
                'opening_time' => $isFriday ? '13:00' : '12:00',
                'closing_time' => '01:00',
                'is_closed' => false,
            ]);

            BranchWorkingHour::create([
                'branch_id' => $branch->id,
                'day_of_week' => $day,
                'shift_number' => 2,
                'opening_time' => '19:00',
                'closing_time' => '23:00',
                'is_closed' => $isFriday,
            ]);
        }
    }

    private function seedLandingContent(Restaurant $restaurant): void
    {
        HeroSlide::create([
            'title' => ['ar' => 'نكهة الأصالة', 'en' => 'A Taste of Authenticity'],
            'subtitle' => ['ar' => 'أطباق تقليدية بلمسة عصرية', 'en' => 'Traditional dishes with a modern twist'],
            'media_type' => 'image',
            'media_path' => 'media/defaults/hero.svg',
            'cta_text' => ['ar' => 'استكشف القائمة', 'en' => 'Explore Menu'],
            'cta_url' => '#menu',
            'sort_order' => 0,
        ]);
        HeroSlide::create([
            'title' => ['ar' => 'جودة نختارها بعناية', 'en' => 'Quality We Choose Carefully'],
            'subtitle' => ['ar' => 'مكونات طازجة من أفضل الموردين', 'en' => 'Fresh ingredients from the best suppliers'],
            'media_type' => 'image',
            'media_path' => 'media/defaults/hero.svg',
            'cta_text' => ['ar' => 'تواصل معنا', 'en' => 'Contact Us'],
            'cta_url' => '#contact',
            'sort_order' => 1,
        ]);

        LandingSection::create([
            'section_key' => 'about_us',
            'title' => ['ar' => 'قصتنا', 'en' => 'Our Story'],
            'content' => [
                'ar' => 'منذ تأسيسنا ونحن نقدم أشهى الأطباق بنكهة أصيلة وخدمة راقية.',
                'en' => 'Since our founding we serve the finest dishes with an authentic flavor and refined service.',
            ],
        ]);
        LandingSection::create([
            'section_key' => 'chef_note',
            'title' => ['ar' => 'كلمة الشيف', 'en' => 'Chef\'s Note'],
            'content' => [
                'ar' => 'كل طبق يحمل لمسة من شغفي بالطهي.',
                'en' => 'Every dish carries a touch of my passion for cooking.',
            ],
        ]);
    }

    /**
     * @param  array<int, Branch>  $branches
     * @return array{categories: Collection<int, Category>, products: Collection<int, Product>}
     */
    private function seedMenu(array $branches): array
    {
        $categories = collect();
        $products = collect();

        $burgerCategory = Category::create([
            'name' => ['ar' => 'برجر', 'en' => 'Burgers'],
            'slug' => 'burgers',
            'description' => ['ar' => 'برجر شهي من لحم طازج', 'en' => 'Delicious burgers made with fresh meat'],
            'sort_order' => 0,
        ]);
        $categories->push($burgerCategory);

        $mainBranch = $branches[0];

        $products->push(Product::factory()->featured()->create([
            'category_id' => $burgerCategory->id,
            'name' => ['ar' => 'برجر أصالة كلاسيك', 'en' => 'Asala Classic Burger'],
            'slug' => 'asala-classic-burger',
            'price' => 25.00,
            'sort_order' => 0,
        ]));
        $products->push(Product::factory()->featured()->spicy()->create([
            'category_id' => $burgerCategory->id,
            'name' => ['ar' => 'برجر حار', 'en' => 'Spicy Burger'],
            'slug' => 'spicy-burger',
            'price' => 28.00,
            'offer_price' => 22.00,
            'sort_order' => 1,
        ]));
        $products->push(Product::factory()->vegetarian()->create([
            'category_id' => $burgerCategory->id,
            'name' => ['ar' => 'برجر نباتي', 'en' => 'Veggie Burger'],
            'slug' => 'veggie-burger',
            'price' => 23.00,
            'sort_order' => 2,
        ]));

        foreach ($products as $product) {
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => 'media/defaults/product.svg',
                'is_primary' => true,
                'sort_order' => 0,
            ]);
        }

        $mainBranch->products()->attach($products->pluck('id')->all(), [
            'is_available' => true,
        ]);

        return ['categories' => $categories, 'products' => $products];
    }

    /**
     * @param  Collection<int, Product>  $products
     */
    private function seedAllergens($products): void
    {
        $gluten = Allergen::create(['name' => ['ar' => 'جلوتين', 'en' => 'Gluten']]);
        $dairy = Allergen::create(['name' => ['ar' => 'ألبان', 'en' => 'Dairy']]);

        foreach ($products->take(2) as $product) {
            $product->allergens()->attach([$gluten->id, $dairy->id]);
        }
    }

    private function seedInquiries(): void
    {
        ContactMessage::create([
            'name' => 'سارة العلي',
            'email' => 'sara@example.com',
            'phone' => '+966 55 000 0000',
            'subject' => 'استفسار عام',
            'message' => 'أود الاستفسار عن أوقات العمل وموقع الفرع.',
            'is_read' => false,
        ]);
    }
}
