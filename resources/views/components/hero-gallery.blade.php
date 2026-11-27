@props(['columns'])

<div x-data="{ paused: false }" class="hero-gallery relative min-w-0" :class="{ 'is-paused': paused }">
    <div class="hero-gallery-window grid h-hero-gallery-mobile grid-cols-2 gap-3 overflow-hidden sm:grid-cols-3 sm:gap-4 lg:h-hero-gallery">
        @foreach ($columns as $column)
            <div @class(['min-w-0', 'hidden sm:block' => $loop->last])>
                <div @class(['hero-gallery-track', 'hero-gallery-track-reverse' => $loop->index === 1])>
                    <div class="grid gap-3 pb-3 sm:gap-4 sm:pb-4">
                        @foreach ($column as $image)
                            <x-hero-gallery-tile :image="$image" :priority="$loop->parent->first && $loop->first" />
                        @endforeach
                    </div>
                    <div class="hero-gallery-copy grid gap-3 pb-3 sm:gap-4 sm:pb-4" aria-hidden="true" inert>
                        @foreach ($column as $image)
                            <x-hero-gallery-tile :image="$image" duplicate />
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="hero-gallery-controls mt-3 flex justify-end">
        <button x-cloak type="button" @click="paused = !paused" :aria-pressed="paused.toString()" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-line bg-surface-raised px-4 py-2 text-xs font-medium text-ink-muted shadow-soft hover:text-accent-deep">
            <svg x-show="!paused" class="size-4" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M4 3h3v10H4zm5 0h3v10H9z" /></svg>
            <svg x-show="paused" class="size-4" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="m5 3 8 5-8 5z" /></svg>
            <span x-show="!paused">إيقاف حركة المعرض</span>
            <span x-show="paused">استئناف حركة المعرض</span>
        </button>
    </div>
</div>
