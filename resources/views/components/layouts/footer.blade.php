@props([
    'restaurant' => null,
    'workingHours' => null,
])

<footer class="bg-dark-surface text-dark-surface-text">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:grid-cols-2 sm:gap-12 sm:py-16 lg:grid-cols-4 lg:px-8">
        <div class="lg:col-span-2">
            <div class="flex items-center gap-3">
                <img
                    src="{{ $restaurant?->logo_url ?? asset('media/defaults/logo.svg') }}"
                    alt="{{ $restaurant?->name ?? 'مطعم أصالة اليمن' }}"
                    class="h-11 w-11 shrink-0 rounded-full object-cover ring-2 ring-gold/40 sm:h-12 sm:w-12"
                >
                <span class="font-display text-xl font-bold sm:text-2xl">{{ $restaurant?->name ?? 'مطعم أصالة اليمن' }}</span>
            </div>
            <p class="mt-4 max-w-md text-sm leading-relaxed text-white/65">{{ $restaurant?->description ?? '' }}</p>

            @if ($restaurant && $restaurant->socialLinks->count())
                <div class="mt-6 flex flex-wrap gap-3">
                    @foreach ($restaurant->socialLinks as $social)
                        <a
                            href="{{ $social->url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex h-11 w-11 items-center justify-center rounded-full bg-white/5 text-white/80 transition hover:bg-gold hover:text-ink"
                            aria-label="{{ ucfirst($social->platform->value) }}"
                        >
                            @switch($social->platform->value)
                                @case('instagram')
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <rect width="18" height="18" x="3" y="3" rx="5" />
                                        <circle cx="12" cy="12" r="4" />
                                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                                    </svg>
                                    @break
                                @case('tiktok')
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5" />
                                    </svg>
                                    @break
                                @case('facebook')
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                                    </svg>
                                    @break
                                @case('x')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                    </svg>
                                    @break
                                @case('snapchat')
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 3c-2.8 0-4.5 2-4.5 4.8v1.7c-.6.2-1.3.1-1.7.6-.3.4 0 1 .7 1.2 1.1.4 1.3 1.2.4 2.5-.9 1.3-2.5 2-3.4 2.4-.5.2-.5.8.1 1 1 .4 2.2.7 2.8 1.5.4.5.3 1.1 1 1.2.8.1 1.6-.4 2.6-.4s1.8.5 2.6.4c.7-.1.6-.7 1-1.2.6-.8 1.8-1.1 2.8-1.5.6-.2.6-.8.1-1-.9-.4-2.5-1.1-3.4-2.4-.9-1.3-.7-2.1.4-2.5.7-.2 1-.8.7-1.2-.4-.5-1.1-.4-1.7-.6V7.8C16.5 5 14.8 3 12 3Z" />
                                    </svg>
                                    @break
                                @default
                                    <span class="text-xs font-semibold">{{ strtoupper(substr($social->platform->value, 0, 2)) }}</span>
                            @endswitch
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold">روابط سريعة</p>
            <ul class="mt-4 space-y-1 text-sm text-white/70 sm:mt-5 sm:space-y-3">
                <li><a href="{{ route('home') }}" class="inline-flex min-h-11 items-center transition hover:text-white">الرئيسية</a></li>
                <li><a href="{{ route('menu') }}" class="inline-flex min-h-11 items-center transition hover:text-white">القائمة</a></li>
                <li><a href="{{ route('home') }}#contact" class="inline-flex min-h-11 items-center transition hover:text-white">تواصل معنا</a></li>
            </ul>
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-gold">ساعات العمل</p>
            <p class="mt-4 text-sm leading-relaxed text-white/70 sm:mt-5">
                @if ($workingHours)
                    اليوم<br>{{ $workingHours }}
                @else
                    يومياً<br>12 ظهراً — 1 صباحاً
                @endif
            </p>
        </div>
    </div>

    <div class="border-t border-white/10 py-5 text-center text-xs text-white/45 sm:py-6">
        © {{ date('Y') }} {{ $restaurant?->name ?? 'مطعم أصالة اليمن' }}. جميع الحقوق محفوظة.
    </div>
</footer>
