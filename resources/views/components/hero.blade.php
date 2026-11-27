@props(['hero'])

<section class="hero-split overflow-hidden border-b border-line/60" aria-labelledby="hero-heading">
    <div @class([
        'mx-auto grid max-w-6xl items-center gap-10 px-4 pb-10 pt-28 sm:gap-14 sm:pt-32 lg:min-h-hero-min lg:gap-12 lg:px-8 lg:py-24',
        'lg:grid-cols-2' => count($hero->galleryColumns),
    ])>
        <div class="relative z-10 py-4 lg:py-10">
            @if ($hero->badge)
                <p class="inline-flex max-w-full items-center gap-3 rounded-full border border-line/70 bg-surface-raised px-4 py-2.5 text-sm font-medium text-ink shadow-soft">
                    <span class="size-2 shrink-0 rounded-full bg-gold" aria-hidden="true"></span>
                    {{ $hero->badge }}
                </p>
            @endif

            <h1 id="hero-heading" class="mt-6 space-y-2 font-display text-4xl font-bold leading-snug text-ink sm:text-5xl lg:text-6xl">
                @foreach ($hero->headlineLines as $line)
                    <span @class([
                        'flex items-center gap-3',
                        'text-accent-deep' => $line['style'] === 'accent',
                        'text-gold' => $line['style'] === 'gold',
                    ])>
                        @if ($line['style'] === 'accent')
                            <svg class="size-8 shrink-0 text-gold sm:size-10" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                                <path d="m20 3 4.5 11.5L37 12l-8 10 6 11-12-4-7 8-1-13L3 20l12-5z" stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                            </svg>
                        @endif
                        <span>{{ $line['text'] }}</span>
                        @if ($line['style'] === 'gold')
                            <svg class="size-8 shrink-0 text-accent-deep sm:size-10" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                                <circle cx="20" cy="20" r="17" stroke="currentColor" stroke-width="2" />
                                <path d="m12 20 5 5 11-11" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        @endif
                    </span>
                @endforeach
            </h1>

            @if ($hero->description)
                <p class="mt-6 max-w-xl text-base leading-relaxed text-ink-muted sm:text-lg">{{ $hero->description }}</p>
            @endif

            @if ($hero->searchEnabled)
                <form method="GET" action="{{ route('menu') }}" role="search" class="mt-8 flex items-center gap-2 rounded-full border border-ink-faint/60 bg-surface-raised p-1.5 ps-4 shadow-card focus-within:ring-2 focus-within:ring-accent/30">
                    <svg class="size-5 shrink-0 text-ink-faint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <circle cx="10.5" cy="10.5" r="6.5" /><path d="m16 16 4.5 4.5" stroke-linecap="round" />
                    </svg>
                    <label for="hero-search" class="sr-only">{{ $hero->searchPlaceholder ?: $hero->searchButtonText }}</label>
                    <input id="hero-search" name="q" type="search" maxlength="150" placeholder="{{ $hero->searchPlaceholder }}" class="min-w-0 flex-1 bg-transparent py-3 text-sm text-ink outline-none placeholder:text-ink-faint sm:text-base">
                    <button type="submit" class="min-h-12 shrink-0 rounded-full bg-accent px-5 py-3 text-sm font-semibold text-white transition hover:bg-accent-deep sm:px-7">{{ $hero->searchButtonText }}</button>
                </form>
            @endif

            @if (count($hero->popularCategories))
                <div class="mt-5 flex flex-wrap items-center gap-2">
                    @if ($hero->popularLabel)
                        <span class="me-1 text-sm font-semibold text-ink-muted">{{ $hero->popularLabel }}</span>
                    @endif
                    @foreach ($hero->popularCategories as $category)
                        <a href="{{ $category['url'] }}" class="inline-flex min-h-11 items-center rounded-full border border-line bg-surface-raised px-4 py-2 text-sm text-ink-muted transition hover:border-accent hover:text-accent-deep">{{ $category['name'] }}</a>
                    @endforeach
                </div>
            @endif

            @if (($hero->primaryCtaText && $hero->primaryCtaUrl) || ($hero->secondaryCtaText && $hero->secondaryCtaUrl))
                <div class="mt-8 flex flex-wrap gap-3">
                    @if ($hero->primaryCtaText && $hero->primaryCtaUrl)
                        <a href="{{ $hero->primaryCtaUrl }}" class="inline-flex min-h-12 items-center justify-center gap-3 rounded-full bg-accent px-7 py-3 text-sm font-semibold text-white shadow-soft transition hover:bg-accent-deep">
                            {{ $hero->primaryCtaText }}
                            <span aria-hidden="true">&larr;</span>
                        </a>
                    @endif
                    @if ($hero->secondaryCtaText && $hero->secondaryCtaUrl)
                        <a href="{{ $hero->secondaryCtaUrl }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-line bg-surface-raised px-7 py-3 text-sm font-semibold text-ink transition hover:border-accent hover:text-accent-deep">{{ $hero->secondaryCtaText }}</a>
                    @endif
                </div>
            @endif
        </div>

        @if (count($hero->galleryColumns))
            <x-hero-gallery :columns="$hero->galleryColumns" />
        @endif
    </div>
</section>
