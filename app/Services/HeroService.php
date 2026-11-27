<?php

namespace App\Services;

use App\Models\HeroSetting;
use App\ViewModels\HeroView;

class HeroService
{
    public function view(): ?HeroView
    {
        $hero = HeroSetting::query()->where('key', 'home')->where('is_active', true)
            ->with([
                'galleryImages' => fn ($query) => $query->where('is_active', true),
                'popularCategorySelections.category',
            ])->first();

        if ($hero === null) {
            return null;
        }

        $lines = [];
        foreach (['headline_line_one' => 'plain', 'headline_line_two' => 'accent', 'headline_line_three' => 'gold'] as $field => $style) {
            if (filled($hero->{$field})) {
                $lines[] = ['text' => $hero->{$field}, 'style' => $style];
            }
        }

        $images = $hero->galleryImages->map(fn ($image): array => [
            'url' => $image->image_url,
            'alt' => $image->alt_text[app()->getLocale()] ?? $image->alt_text[config('app.fallback_locale')] ?? $image->alt_text['ar'] ?? $image->alt_text['en'] ?? '',
            'link' => $this->safeLink($image->link_url),
        ])->values();
        $columns = [];
        if ($images->isNotEmpty()) {
            $columns = [[], [], []];
            for ($index = 0; $index < max(9, $images->count()); $index++) {
                $columns[$index % 3][] = $images[$index % $images->count()];
            }
        }

        $categories = [];
        foreach ($hero->popularCategorySelections as $selection) {
            $category = $selection->category;
            if ($category !== null && $category->is_active) {
                $categories[] = ['name' => $category->name, 'url' => route('menu', ['category' => $category->slug])];
            }
        }

        return new HeroView(
            badge: $hero->badge_text,
            headlineLines: $lines,
            description: $hero->description,
            primaryCtaText: $hero->primary_cta_text,
            primaryCtaUrl: $this->safeLink($hero->primary_cta_url),
            secondaryCtaText: $hero->secondary_cta_text,
            secondaryCtaUrl: $this->safeLink($hero->secondary_cta_url),
            searchEnabled: $hero->search_enabled,
            searchPlaceholder: $hero->search_placeholder,
            searchButtonText: $hero->search_button_text ?: __('Search'),
            popularLabel: $hero->popular_label,
            popularCategories: $categories,
            galleryColumns: $columns,
        );
    }

    private function safeLink(?string $url): ?string
    {
        return $url !== null && preg_match('~^(?:https?://[^\s]+|/(?!/)[^\s]*|#[^\s]*)$~i', $url) === 1
            ? $url
            : null;
    }
}
