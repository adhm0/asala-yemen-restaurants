@props(['image', 'duplicate' => false, 'priority' => false])

<figure class="relative aspect-[3/4] overflow-hidden rounded-lg bg-surface-sunken shadow-card ring-1 ring-line/60">
    <img src="{{ $image['url'] }}" alt="{{ $duplicate ? '' : $image['alt'] }}" width="360" height="480" loading="{{ $priority ? 'eager' : 'lazy' }}" @if ($priority) fetchpriority="high" @endif class="h-full w-full object-cover">
    @if (! $duplicate && $image['link'])
        <a href="{{ $image['link'] }}" aria-label="{{ $image['alt'] }}" class="absolute inset-0 rounded-lg focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-accent"></a>
    @endif
</figure>
