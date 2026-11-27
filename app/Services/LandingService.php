<?php

namespace App\Services;

use App\Models\HeroSlide;
use App\Models\LandingSection;
use App\Repositories\Contracts\BranchRepository;
use App\ViewModels\LandingView;

class LandingService
{
    public function __construct(
        private SettingsService $settings,
        private MenuService $menuService,
        private BranchRepository $branchRepository,
        private WorkingHoursService $workingHours,
        private HeroService $heroService,
    ) {}

    public function view(): LandingView
    {
        $currency = $this->settings->currency();
        $locale = $this->settings->locale();
        $defaultBranch = $this->settings->defaultBranch();
        $branches = $this->branchRepository->activeBranches();

        return new LandingView(
            restaurant: $this->settings->restaurant(),
            heroSlides: HeroSlide::query()->active()->ordered()->get(),
            sections: LandingSection::query()->active()->get(),
            featured: $defaultBranch !== null
                ? $this->menuService->featuredForBranch($defaultBranch, $currency, $locale)
                : collect(),
            defaultBranch: $defaultBranch,
            branches: $branches,
            branchOpenStatus: $this->workingHours->openStatusFor($branches),
            currency: $currency,
            hero: $this->heroService->view(),
            branchTodayHours: $this->workingHours->todaySummaryFor($branches),
            categories: $defaultBranch !== null
                ? $this->menuService->categoriesForBranch($defaultBranch, 4)
                : collect(),
        );
    }
}
