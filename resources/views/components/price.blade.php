@props([
    'amount' => '',
    'strike' => null,
])

<span class="inline-flex items-baseline gap-2 whitespace-nowrap">
    <span @class([
        'tabular-nums font-semibold',
        'text-ink-faint line-through' => $strike,
        'text-gold' => ! $strike,
    ])>
        {{ $amount }}
    </span>
    @if ($strike)
        <span class="text-lg font-bold tabular-nums text-gold">{{ $strike }}</span>
    @endif
</span>
