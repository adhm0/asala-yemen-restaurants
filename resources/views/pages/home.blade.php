@php
    $defaultBranchHours = $landing->defaultBranch
        ? ($landing->branchTodayHours[$landing->defaultBranch->id] ?? null)
        : null;
    $about = $landing->sections->firstWhere('section_key', 'about_us');
    $chefNote = $landing->sections->firstWhere('section_key', 'chef_note');
@endphp

<x-layouts.app
    :restaurant="$restaurant"
    :meta-description="$restaurant?->meta_description"
    :working-hours="$defaultBranchHours"
>
    @if ($landing->hero)
        <x-hero :hero="$landing->hero" />
    @endif

    <x-culinary-pillars />

    {{-- About --}}
    @if ($about)
        <section class="py-14 sm:py-20 lg:py-28">
            <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:gap-12 lg:grid-cols-2 lg:px-8">
                <div class="relative">
                    <div class="absolute -inset-3 rounded-lg border-2 border-gold/40"></div>
                    <img
                        src="{{ $about->image_url }}"
                        alt="{{ $about->title }}"
                        loading="lazy"
                        class="relative aspect-[4/3] w-full rounded-md object-cover shadow-raised"
                    >
                </div>
                <div>
                    <p class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-gold">
                        <span class="h-px w-8 bg-gold/50"></span>
                        عنّا
                    </p>
                    <h2 class="mt-4 font-display text-3xl font-bold text-ink sm:text-4xl lg:text-5xl">{{ $about->title }}</h2>
                    <div class="prose prose-stone mt-5 max-w-none leading-relaxed text-ink-muted sm:mt-6">
                        {!! Illuminate\Support\Str::markdown($about->content ?? '') !!}
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Menu categories teaser --}}
    @if ($landing->categories?->count())
        <section class="bg-surface-sunken py-14 sm:py-20 lg:py-24">
            <div class="mx-auto max-w-6xl px-4 lg:px-8">
                <x-section-heading
                    eyebrow="أقسام القائمة"
                    title="تصفح حسب الذوق"
                    lede="تشكيلة متكاملة من المقبلات والأطباق الرئيسية والحلويات"
                />

                <div class="mt-10 grid gap-4 sm:mt-14 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
                    @foreach ($landing->categories as $category)
                        <a
                            href="{{ route('menu', ['category' => $category->slug]) }}"
                            class="group relative flex aspect-[4/5] flex-col justify-end overflow-hidden rounded-md bg-dark-surface shadow-card ring-1 ring-line/60"
                        >
                            <img
                                src="{{ $category->imagePath }}"
                                alt="{{ $category->name }}"
                                loading="lazy"
                                class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-dark-surface via-dark-surface/45 to-transparent"></div>
                            <div class="relative p-5 text-white">
                                <h3 class="font-display text-xl font-bold">{{ $category->name }}</h3>
                                @if ($category->description)
                                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-white/75">{{ $category->description }}</p>
                                @endif
                                <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-gold transition group-hover:gap-2.5">
                                    <span>استعراض القسم</span>
                                    <span aria-hidden="true">&larr;</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Featured specialties --}}
    @if ($landing->featured->count())
        <section class="py-14 sm:py-20 lg:py-28">
            <div class="mx-auto max-w-6xl px-4 lg:px-8">
                <x-section-heading
                    eyebrow="توقيعنا"
                    title="أطباق مميزة"
                    lede="اخترنا لكم أطباقنا المفضلة التي يعشقها زوارنا"
                />

                <div class="mt-10 grid gap-4 sm:mt-14 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    @foreach ($landing->featured as $product)
                        <x-dish-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Chef's note --}}
    @if ($chefNote)
        <section class="bg-surface-sunken py-14 sm:py-20 lg:py-24">
            <div class="mx-auto max-w-4xl px-4 text-center lg:px-8">
                <p class="flex items-center justify-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-gold">
                    <span class="h-px w-8 bg-gold/50"></span>
                    <span>{{ $chefNote->title }}</span>
                    <span class="h-px w-8 bg-gold/50"></span>
                </p>
                <div class="mt-6 font-display text-2xl font-bold leading-relaxed text-ink sm:text-3xl lg:text-4xl">
                    {!! Illuminate\Support\Str::markdown($chefNote->content ?? '') !!}
                </div>
                <div class="mx-auto mt-6 h-1 w-16 rounded-full bg-gold/60"></div>
            </div>
        </section>
    @endif

    <x-ambiance-showcase :hero="$landing->hero" />

    <x-guest-reviews />

    {{-- Menu CTA band --}}
    @if ($landing->defaultBranch)
        <section class="relative overflow-hidden bg-dark-surface py-16 sm:py-20 lg:py-24">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 20%, var(--color-gold) 1px, transparent 1px); background-size: 32px 32px;"></div>
            <div class="relative mx-auto max-w-6xl px-4 text-center lg:px-8">
                <x-section-heading
                    eyebrow="القائمة"
                    title="اكتشف قائمتنا الكاملة"
                    lede="تشكيلة واسعة من الأطباق الشهية بانتظارك"
                    light
                />
                <a href="{{ route('menu') }}" class="mt-8 inline-flex min-h-12 items-center justify-center rounded-full bg-gold px-10 py-3.5 text-sm font-semibold text-ink shadow-raised transition hover:bg-gold-soft sm:mt-10">
                    عرض القائمة
                </a>
            </div>
        </section>
    @endif

    {{-- Contact + branches --}}
    <section id="contact" class="py-14 sm:py-20 lg:py-28">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:gap-12 lg:grid-cols-2 lg:px-8">
            <div>
                <p class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-gold">
                    <span class="h-px w-8 bg-gold/50"></span>
                    تواصل معنا
                </p>
                <h2 class="mt-4 font-display text-3xl font-bold text-ink sm:text-4xl lg:text-5xl">زورونا أو تواصلوا معنا</h2>
                <p class="mt-4 text-base leading-relaxed text-ink-muted">نسعد بخدمتكم في فروعنا، وتواصلوا معنا لأي استفسار أو تنسيق للولائم والمناسبات.</p>

                <div class="mt-10 space-y-5">
                    @forelse ($landing->branches as $branch)
                        <div class="flex items-start gap-4 rounded-md bg-surface-raised p-5 shadow-card ring-1 ring-line/60">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-accent-soft text-accent-deep">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="font-display text-lg font-bold text-ink">{{ $branch->name }}</p>
                                    <span @class([
                                        'rounded-full px-3 py-1 text-xs font-semibold',
                                        'bg-success/15 text-success' => $landing->branchOpenStatus[$branch->id] ?? false,
                                        'bg-danger/15 text-danger' => ! ($landing->branchOpenStatus[$branch->id] ?? false),
                                    ])>
                                        {{ ($landing->branchOpenStatus[$branch->id] ?? false) ? 'مفتوح الآن' : 'مغلق' }}
                                    </span>
                                </div>
                                <p class="mt-1 text-sm text-ink-muted">{{ $branch->address_text }}</p>
                                @if (! empty($landing->branchTodayHours[$branch->id]))
                                    <p class="mt-1.5 text-xs font-medium text-ink-faint">
                                        ساعات اليوم: {{ $landing->branchTodayHours[$branch->id] }}
                                    </p>
                                @endif
                                <div class="mt-3 flex flex-wrap gap-3">
                                    @foreach ($branch->phones->take(2) as $phone)
                                        <a href="tel:{{ $phone->phone_number }}" class="text-sm font-semibold text-accent-deep hover:underline">
                                            {{ $phone->phone_number }}
                                        </a>
                                    @endforeach
                                    @if ($branch->google_maps_url)
                                        <a href="{{ $branch->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-gold hover:underline">الاتجاهات</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-ink-muted">لا توجد فروع حالياً.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-md bg-surface-raised p-6 shadow-card ring-1 ring-line/60 sm:p-8 lg:p-10">
                <h3 class="font-display text-2xl font-bold text-ink">أرسل رسالة</h3>
                <p class="mt-2 text-sm text-ink-muted">املأ النموذج وسنعاود التواصل معك.</p>

                @if (session('status') === 'message-sent')
                    <div class="mt-5 rounded-md bg-success/15 p-4 text-sm font-medium text-success">
                        تم إرسال رسالتك بنجاح، سنتواصل معك قريباً.
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="mt-7 grid gap-5">
                    @csrf

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-medium text-ink">الاسم</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required placeholder="اسمك الكامل"
                                class="w-full rounded-md border border-line bg-surface px-4 py-3 text-sm text-ink placeholder:text-ink-faint outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/20">
                            @error('name')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-ink">البريد الإلكتروني</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="name@example.com"
                                class="w-full rounded-md border border-line bg-surface px-4 py-3 text-sm text-ink placeholder:text-ink-faint outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/20">
                            @error('email')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-ink">رقم الهاتف</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="+966 ..."
                            class="w-full rounded-md border border-line bg-surface px-4 py-3 text-sm text-ink placeholder:text-ink-faint outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/20">
                    </div>

                    <div>
                        <label for="subject" class="mb-1.5 block text-sm font-medium text-ink">الموضوع</label>
                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="موضوع الرسالة"
                            class="w-full rounded-md border border-line bg-surface px-4 py-3 text-sm text-ink placeholder:text-ink-faint outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/20">
                    </div>

                    <div>
                        <label for="message" class="mb-1.5 block text-sm font-medium text-ink">الرسالة</label>
                        <textarea id="message" name="message" rows="5" required placeholder="اكتب رسالتك هنا..."
                            class="w-full resize-none rounded-md border border-line bg-surface px-4 py-3 text-sm text-ink placeholder:text-ink-faint outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/20">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-1 text-xs text-danger">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-full bg-accent px-8 py-3.5 text-sm font-semibold text-white shadow-soft transition hover:bg-accent-deep hover:shadow-raised sm:w-auto">
                        إرسال الرسالة
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
