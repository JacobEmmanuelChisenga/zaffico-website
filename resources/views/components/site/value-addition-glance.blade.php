@php
    $config = config('zaffico.value_addition');
    $facts = $config['facts'];
@endphp

<section class="section !pt-10 !pb-12 sm:!pt-12 sm:!pb-14" aria-labelledby="value-addition-glance-title" data-reveal>
    <div class="container-site">
        <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-12 xl:gap-14">
            <figure
                class="relative overflow-hidden rounded-2xl shadow-md ring-1 ring-stone-200/90 lg:col-span-5 lg:rounded-3xl xl:col-span-5">
                <img src="{{ asset($config['glance_image']) }}" alt="{{ $config['glance_image_alt'] ?? '' }}"
                    width="960" height="720" loading="lazy" decoding="async"
                    class="aspect-[4/3] w-full object-cover object-center">
                <div
                    class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-brand-green-900/80 to-transparent p-5 sm:p-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-gold">Kalulushi plant</p>
                    <p class="mt-1 text-sm text-white/90">Sabina Road · Commissioned 9 Feb 2018</p>
                </div>
            </figure>

            <div class="min-w-0 lg:col-span-7 xl:col-span-7">
                <p class="eyebrow">At a glance</p>
                <span class="mt-3 block h-0.5 w-12 bg-brand-gold" aria-hidden="true"></span>
                <h2 id="value-addition-glance-title" class="section-title text-stone-900">
                    Pole treatment capacity
                </h2>
                <p class="mt-3 max-w-xl text-base leading-relaxed text-stone-600">
                    Kalulushi–Sabina Road plant — Tanalith and Creosote treatment for poles from
                    <span class="font-medium text-stone-800">1.5&nbsp;m to 20&nbsp;m</span>, certified to ZABS standards.
                </p>

                <div class="mt-8 rounded-2xl bg-brand-green-50 p-5 ring-1 ring-brand-green-100 sm:mt-10 sm:p-6 lg:rounded-3xl lg:p-8"
                    data-va-glance-panel>
                    <ul class="grid gap-4 sm:grid-cols-2" data-reveal-stagger>
                        @foreach ($facts as $index => $fact)
                            <li data-va-glance-stat data-stat-index="{{ $index }}" data-reveal="scale"
                                class="flex h-full flex-col rounded-xl bg-white p-5 shadow-sm ring-1 ring-stone-200/80 transition-shadow duration-200 hover:shadow-md sm:p-6">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-green text-white shadow-sm">
                                        <x-site.icon :name="$fact['icon']" class="size-5" />
                                    </span>
                                    <p class="text-sm font-semibold leading-snug text-stone-800">{{ $fact['label'] }}</p>
                                </div>
                                <p class="mt-4 font-display text-2xl font-semibold tracking-tight text-brand-green sm:text-3xl">
                                    {{ $fact['value'] }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <p class="mt-6 text-sm text-stone-500">
                    <a href="#pole-treatment" class="link-arrow font-semibold text-brand-green">
                        Pole treatment
                        <x-site.icon name="arrow-right" class="size-4" />
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>