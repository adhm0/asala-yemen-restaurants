<section class="bg-surface-sunken py-14 sm:py-20 lg:py-28">
    <div class="mx-auto max-w-6xl px-4 lg:px-8">
        <div class="flex flex-col items-center justify-between gap-6 text-center md:flex-row md:text-start">
            <div>
                <p class="flex items-center justify-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-gold md:justify-start">
                    <span class="h-px w-8 bg-gold/50"></span>
                    <span>تقييمات ضيوفنا</span>
                </p>
                <h2 class="mt-3 font-display text-3xl font-bold text-ink sm:text-4xl lg:text-5xl">ماذا يقول زوارنا عنا</h2>
            </div>

            <div class="inline-flex items-center gap-4 rounded-md bg-surface-raised px-6 py-4 shadow-card ring-1 ring-line/60">
                <div class="text-start">
                    <p class="font-display text-3xl font-bold text-gold">4.9</p>
                    <p class="text-xs text-ink-muted">من أصل 5 نجوم</p>
                </div>
                <div class="h-10 w-px bg-line"></div>
                <div class="text-start">
                    <div class="flex items-center gap-1 text-gold" aria-label="5 من 5 نجوم">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="size-4 fill-current" viewBox="0 0 20 20" aria-hidden="true">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="mt-1 text-xs font-medium text-ink-muted">ثقة أكثر من 2,400 ضيف</p>
                </div>
            </div>
        </div>

        <div class="mt-10 grid gap-6 sm:mt-14 md:grid-cols-3">
            <article class="flex flex-col justify-between rounded-md bg-surface-raised p-6 shadow-card ring-1 ring-line/60 sm:p-7">
                <div>
                    <div class="flex items-center gap-1 text-gold" aria-hidden="true">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="size-4 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-ink-muted sm:text-base">
                        "تجربة استثنائية من لحظة الدخول حتى تقديم الضيافة. الأطباق تصل ساخنة والنكهات متوازنة جداً، والمكان مثالي لجمعات العائلة."
                    </p>
                </div>
                <div class="mt-6 border-t border-line/60 pt-4">
                    <p class="font-display text-base font-bold text-ink">عبدالله العتيبي</p>
                    <p class="text-xs text-ink-faint">زيارة عائلية — فرع العليا</p>
                </div>
            </article>

            <article class="flex flex-col justify-between rounded-md bg-surface-raised p-6 shadow-card ring-1 ring-line/60 sm:p-7">
                <div>
                    <div class="flex items-center gap-1 text-gold" aria-hidden="true">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="size-4 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-ink-muted sm:text-base">
                        "جودة المكونات واضحة في كل طبق، والخدمة سريعة وراقية بدون أي تكلف. أصبح خيارنا الأول في عطلة نهاية الأسبوع."
                    </p>
                </div>
                <div class="mt-6 border-t border-line/60 pt-4">
                    <p class="font-display text-base font-bold text-ink">سارة القحطاني</p>
                    <p class="text-xs text-ink-faint">زيارة غداء — فرع النخيل</p>
                </div>
            </article>

            <article class="flex flex-col justify-between rounded-md bg-surface-raised p-6 shadow-card ring-1 ring-line/60 sm:p-7">
                <div>
                    <div class="flex items-center gap-1 text-gold" aria-hidden="true">
                        @for ($i = 0; $i < 5; $i++)
                            <svg class="size-4 fill-current" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-ink-muted sm:text-base">
                        "الأجواء هادئة والتصميم يجمع بين الفخامة والدفء. الحلويات والمشروبات كانت مسك الختام بعد وجبة متكاملة."
                    </p>
                </div>
                <div class="mt-6 border-t border-line/60 pt-4">
                    <p class="font-display text-base font-bold text-ink">فيصل الدوسري</p>
                    <p class="text-xs text-ink-faint">عشاء عمل — فرع العليا</p>
                </div>
            </article>
        </div>
    </div>
</section>
