@props([
    'product',
])

<article class="group flex overflow-hidden rounded-md bg-surface-raised shadow-card ring-1 ring-line/60 transition duration-300 hover:shadow-raised sm:flex-col">
    <div class="relative w-28 shrink-0 overflow-hidden self-stretch sm:w-full sm:aspect-[4/3]">
        <img
            src="{{ $product->primaryImageUrl }}"
            alt="{{ $product->name }}"
            loading="lazy"
            class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-110"
        >
        <div class="absolute inset-0 bg-gradient-to-t from-ink/30 to-transparent opacity-0 transition group-hover:opacity-100"></div>

        <div class="absolute start-2 top-2 flex flex-col gap-1.5">
            @if ($product->isVegetarian)
                <span class="rounded-full bg-accent-soft px-2.5 py-0.5 text-[10px] font-semibold text-accent-deep shadow-soft sm:text-xs sm:px-3 sm:py-1">نباتي</span>
            @endif
            @if ($product->isSpicy)
                <span class="rounded-full bg-gold-soft px-2.5 py-0.5 text-[10px] font-semibold text-gold shadow-soft sm:text-xs sm:px-3 sm:py-1">حار</span>
            @endif
        </div>
    </div>

    <div class="flex min-w-0 flex-1 flex-col gap-1 p-4 sm:gap-2 sm:p-5">
        <h3 class="truncate font-display text-lg font-bold text-ink sm:text-xl">{{ $product->name }}</h3>
        @if ($product->description)
            <p class="text-sm leading-relaxed text-ink-muted line-clamp-2">{{ $product->description }}</p>
        @endif

        <div class="mt-auto flex items-center justify-between gap-3 pt-3 sm:border-t sm:border-line/70 sm:pt-4">
            <x-price :amount="$product->price" :strike="$product->offerPrice" />
        </div>
    </div>
</article>
