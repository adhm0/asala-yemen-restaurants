@props([
    'hero' => null,
])

@php
    $tiles = collect($hero?->galleryColumns ?? [])->flatten(1)->values();
    $spaces = [
        [
            'title' => 'صالة الطعام الرئيسية',
            'caption' => 'إضاءة دافئة وتفاصيل معمارية مستوحاة من التراث المحلي',
            'image' => $tiles->get(0)['imageUrl'] ?? asset('media/defaults/hero.svg'),
        ],
        [
            'title' => 'مطبخ التحضير الحي',
            'caption' => 'أطباق تُعدّ أمامكم لحظة بلحظة على نار هادئة',
            'image' => $tiles->get(1)['imageUrl'] ?? asset('media/defaults/hero.svg'),
        ],
        [
            'title' => 'جلسات العائلات والمساء',
            'caption' => 'خصوصية تامة وأجواء هادئة تناسب لقاءاتكم الخاصة',
            'image' => $tiles->get(2)['imageUrl'] ?? asset('media/defaults/hero.svg'),
        ],
    ];
@endphp

<section class="py-14 sm:py-20 lg:py-28">
    <div class="mx-auto max-w-6xl px-4 lg:px-8">
        <x-section-heading
            eyebrow="الأجواء والضيافة"
            title="مساحات صُممت لراحتكم"
            lede="من لحظة استقبالكم وحتى آخر رشفة قهوة، كل زاوية تحكي تفاصيل الضيافة الأصيلة"
        />

        <div class="mt-10 grid gap-6 sm:mt-14 md:grid-cols-3">
            @foreach ($spaces as $index => $space)
                <figure @class([
                    'group relative overflow-hidden rounded-md bg-surface-raised shadow-card ring-1 ring-line/60',
                    'md:translate-y-4' => $index === 1,
                ])>
                    <div class="aspect-[4/5] overflow-hidden">
                        <img
                            src="{{ $space['image'] }}"
                            alt="{{ $space['title'] }}"
                            loading="lazy"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                        >
                    </div>
                    <figcaption class="p-5 sm:p-6">
                        <h3 class="font-display text-xl font-bold text-ink">{{ $space['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $space['caption'] }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
