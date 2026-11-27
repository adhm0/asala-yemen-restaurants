@props([
    'restaurant' => null,
])

<header
    x-data="{ open: false }"
    class="fixed inset-x-0 top-0 z-50 border-b border-line bg-surface-raised/95 shadow-soft backdrop-blur"
>
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 lg:px-8">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
            <img
                src="{{ $restaurant?->logo_url ?? asset('media/defaults/logo.svg') }}"
                alt="{{ $restaurant?->name ?? 'مطعم أصالة اليمن' }}"
                class="h-10 w-10 shrink-0 rounded-full object-cover ring-2 ring-gold/40 sm:h-11 sm:w-11"
            >
            <span class="truncate font-display text-lg font-bold text-ink sm:text-xl">
                {{ $restaurant?->name ?? 'مطعم أصالة اليمن' }}
            </span>
        </a>

        <nav class="hidden items-center gap-8 text-sm font-medium md:flex">
            <a href="{{ route('home') }}" class="text-ink-muted transition hover:text-accent-deep">الرئيسية</a>
            <a href="{{ route('menu') }}" class="text-ink-muted transition hover:text-accent-deep">القائمة</a>
            <a href="{{ route('home') }}#contact" class="text-ink-muted transition hover:text-accent-deep">تواصل معنا</a>
        </nav>

        <a
            href="{{ route('menu') }}"
            class="hidden min-h-11 items-center rounded-full bg-accent px-6 py-2.5 text-sm font-semibold text-white shadow-soft transition hover:bg-accent-deep hover:shadow-raised md:inline-flex"
        >
            استكشف القائمة
        </a>

        <button
            type="button"
            class="inline-flex h-11 w-11 items-center justify-center rounded-full md:hidden"
            @click="open = !open"
            aria-label="القائمة"
            :aria-expanded="open.toString()"
            aria-controls="mobile-navigation"
        >
            <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
            <svg x-show="open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div id="mobile-navigation" x-cloak x-show="open" x-transition class="border-t border-line bg-surface px-4 py-3 md:hidden">
        <nav class="flex flex-col text-sm font-medium text-ink-muted">
            <a href="{{ route('home') }}" @click="open = false" class="flex min-h-12 items-center border-b border-line/60 transition hover:text-accent-deep">الرئيسية</a>
            <a href="{{ route('menu') }}" @click="open = false" class="flex min-h-12 items-center border-b border-line/60 transition hover:text-accent-deep">القائمة</a>
            <a href="{{ route('home') }}#contact" @click="open = false" class="flex min-h-12 items-center transition hover:text-accent-deep">تواصل معنا</a>
        </nav>
    </div>
</header>
