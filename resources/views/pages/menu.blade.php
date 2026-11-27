<x-layouts.app :restaurant="$restaurant" title="القائمة">
    {{-- Page header --}}
    <section class="relative flex min-h-[38svh] items-center overflow-hidden bg-dark-surface pt-20 sm:min-h-[42svh] sm:pt-24">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 30% 30%, var(--color-gold) 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="relative mx-auto w-full max-w-6xl px-4 lg:px-8">
            <div class="text-center text-white">
                <p class="flex items-center justify-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-gold sm:tracking-[0.25em]">
                    <span class="h-px w-8 bg-gold"></span>
                    القائمة
                    <span class="h-px w-8 bg-gold"></span>
                </p>
                <h1 class="mt-4 font-display text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl">قائمة الطعام</h1>
                @if ($branch)
                    <p class="mt-3 text-white/70 sm:mt-4">{{ $branch->name }}</p>
                @endif
            </div>
        </div>
    </section>

    <section class="py-12 sm:py-16 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 lg:px-8">
            <form method="GET" action="{{ route('menu') }}" role="search" class="mx-auto mb-8 flex max-w-2xl flex-wrap items-center gap-3">
                <label for="menu-search" class="sr-only">ابحث في القائمة</label>
                <input id="menu-search" type="search" name="q" value="{{ $search }}" maxlength="150" placeholder="ابحث في القائمة..." class="min-h-12 min-w-0 flex-1 rounded-full border border-line bg-surface-raised px-5 text-ink placeholder:text-ink-faint">
                @if ($categorySlug)
                    <input type="hidden" name="category" value="{{ $categorySlug }}">
                @endif
                <button type="submit" class="min-h-12 rounded-full bg-accent px-6 py-3 text-sm font-semibold text-white hover:bg-accent-deep">بحث</button>
                @if ($search !== '' || $categorySlug)
                    <a href="{{ route('menu') }}" class="inline-flex min-h-11 items-center px-2 text-sm font-medium text-accent-deep underline">مسح الفلاتر</a>
                @endif
                @error('q')<p class="w-full text-sm text-danger">{{ $message }}</p>@enderror
            </form>
            @if ($menu === null || $menu->isEmpty())
                <p class="py-20 text-center text-lg text-ink-muted">لا توجد أصناف متاحة حالياً.</p>
            @else
                <div x-data="{ active: 'all' }">
                    {{-- Sticky category filter --}}
                    <div class="sticky top-[68px] z-30 -mx-4 bg-surface/95 px-4 py-3 backdrop-blur sm:top-[76px]">
                        <div class="flex gap-2 overflow-x-auto pb-1 lg:flex-wrap lg:justify-center">
                            <button
                                type="button"
                                class="shrink-0 whitespace-nowrap rounded-full border px-5 py-2.5 text-sm font-medium transition"
                                :class="active === 'all' ? 'border-accent bg-accent text-white shadow-soft' : 'border-line bg-surface-raised text-ink-muted hover:text-accent-deep'"
                                @click="active = 'all'"
                            >
                                الكل
                            </button>
                            @foreach ($menu->categories as $category)
                                <button
                                    type="button"
                                    class="shrink-0 whitespace-nowrap rounded-full border px-5 py-2.5 text-sm font-medium transition"
                                    :class="active === '{{ $category->id }}' ? 'border-accent bg-accent text-white shadow-soft' : 'border-line bg-surface-raised text-ink-muted hover:text-accent-deep'"
                                    @click="active = '{{ $category->id }}'"
                                >
                                    {{ $category->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-10 space-y-14 sm:mt-12 sm:space-y-16">
                        @foreach ($menu->categories as $category)
                            <section x-show="active === 'all' || active === '{{ $category->id }}'">
                                <div class="flex items-center gap-4">
                                    <h2 class="shrink-0 font-display text-2xl font-bold text-ink sm:text-3xl">{{ $category->name }}</h2>
                                    <span class="h-px flex-1 bg-line"></span>
                                </div>

                                @if ($category->description)
                                    <p class="mt-2 text-sm text-ink-muted">{{ $category->description }}</p>
                                @endif

                                @if ($category->products->count())
                                    <div class="mt-6 grid gap-4 sm:mt-8 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                                        @foreach ($category->products as $product)
                                            <x-dish-card :product="$product" />
                                        @endforeach
                                    </div>
                                @else
                                    <p class="mt-6 text-sm text-ink-muted">لا توجد أصناف في هذه الفئة.</p>
                                @endif
                            </section>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
