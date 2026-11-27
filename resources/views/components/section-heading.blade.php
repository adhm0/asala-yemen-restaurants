@props([
    'eyebrow' => null,
    'title' => '',
    'lede' => null,
    'light' => false,
])

<div class="mx-auto max-w-2xl text-center">
    @if ($eyebrow)
        <p class="flex items-center justify-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-gold">
            <span class="h-px w-8 bg-gold/50"></span>
            <span>{{ $eyebrow }}</span>
            <span class="h-px w-8 bg-gold/50"></span>
        </p>
    @endif
    <h2 @class([
        'mt-3 font-display text-3xl font-bold leading-tight sm:mt-4 sm:text-4xl lg:text-5xl',
        'text-white' => $light,
        'text-ink' => ! $light,
    ])>
        {{ $title }}
    </h2>
    @if ($lede)
        <p @class([
            'mt-3 text-base leading-relaxed sm:mt-4 sm:text-lg',
            'text-white/70' => $light,
            'text-ink-muted' => ! $light,
        ])>
            {{ $lede }}
        </p>
    @endif
</div>
