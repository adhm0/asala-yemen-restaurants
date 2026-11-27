<?php

namespace App\ViewModels;

readonly class HeroView
{
    /**
     * @param  array<int, array{text: string, style: string}>  $headlineLines
     * @param  array<int, array<int, array{url: string, alt: string, link: ?string}>>  $galleryColumns
     * @param  array<int, array{name: string, url: string}>  $popularCategories
     */
    public function __construct(
        public ?string $badge,
        public array $headlineLines,
        public ?string $description,
        public ?string $primaryCtaText,
        public ?string $primaryCtaUrl,
        public ?string $secondaryCtaText,
        public ?string $secondaryCtaUrl,
        public bool $searchEnabled,
        public ?string $searchPlaceholder,
        public string $searchButtonText,
        public ?string $popularLabel,
        public array $popularCategories,
        public array $galleryColumns,
    ) {}
}
