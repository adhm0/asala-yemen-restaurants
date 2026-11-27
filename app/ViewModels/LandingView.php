<?php

namespace App\ViewModels;

use App\Models\Branch;
use App\Models\HeroSlide;
use App\Models\LandingSection;
use App\Models\Restaurant;
use Illuminate\Support\Collection;

/**
 * Render-ready data for the public landing page.
 */
readonly class LandingView
{
    /**
     * @param  Collection<int, HeroSlide>  $heroSlides
     * @param  Collection<int, LandingSection>  $sections
     * @param  Collection<int, ProductView>  $featured
     * @param  Collection<int, Branch>  $branches
     * @param  array<int, bool>  $branchOpenStatus  keyed by branch id
     * @param  array<int, string>  $branchTodayHours  keyed by branch id
     * @param  Collection<int, CategoryView>  $categories
     */
    public function __construct(
        public ?Restaurant $restaurant,
        public Collection $heroSlides,
        public Collection $sections,
        public Collection $featured,
        public ?Branch $defaultBranch,
        public Collection $branches,
        public array $branchOpenStatus,
        public string $currency,
        public ?HeroView $hero = null,
        public array $branchTodayHours = [],
        public ?Collection $categories = null,
    ) {}
}
