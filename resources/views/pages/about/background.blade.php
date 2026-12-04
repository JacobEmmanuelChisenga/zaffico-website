@php
    $related = collect(config('zaffico.about_menu'))
        ->reject(fn ($item) => $item['route'] === 'about.background')
        ->map(fn ($item) => $item + ['url' => route($item['route']).($item['anchor'] ? '#'.$item['anchor'] : '')]);
@endphp

<x-layouts.site title="Our Background"
    description="ZAFFICO PLC is Zambia's largest forestry company, incorporated in 1982 and listed on the Lusaka Securities Exchange in 2020.">
    <x-site.page-header title="Our Background" :breadcrumbs="['About us' => route('about')]"
        lead="From the Forestry Department's Industrial Plantations Division to a listed public company." />

    <section class="section">
        <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
            <div>
                <p class="eyebrow">{{ $intro_eyebrow }}</p>
                <h2 class="section-title">{{ $intro_title }}</h2>
                <p class="mt-6 text-lg leading-relaxed">{{ $intro_body }}</p>
            </div>

            <dl class="grid grid-cols-2 gap-4">
                @foreach ($facts as $fact)
                    <div class="flex flex-col gap-1 rounded-2xl bg-brand-green-50 p-6 ring-1 ring-brand-green-100">
                        <dt class="text-sm leading-snug text-stone-600">{{ $fact['label'] }}</dt>
                        <dd class="order-first font-display text-3xl font-semibold text-brand-green">{{ $fact['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="section border-t border-stone-100">
        <div class="container-site">
            <div class="mx-auto max-w-2xl text-center" data-reveal="fade">
                <p class="eyebrow">Our journey</p>
                <h2 class="section-title">Key milestones</h2>
            </div>

            <div class="relative mt-16" data-timeline>
                <div class="absolute top-0 bottom-0 left-7 w-px bg-brand-green-100 lg:left-1/2 lg:-translate-x-px" aria-hidden="true"
                    data-timeline-track></div>
                <div class="absolute top-0 bottom-0 left-7 z-[1] w-px origin-top bg-brand-green will-change-transform lg:left-1/2 lg:-translate-x-px"
                    aria-hidden="true" data-timeline-progress style="transform: scaleY(0)"></div>

                <ol class="relative space-y-16 lg:space-y-24">
                    @foreach ($milestone_rows as $milestone)
                        <li class="relative pl-20 lg:grid lg:grid-cols-2 lg:items-center lg:gap-24 lg:pl-0"
                            data-timeline-item>
                            <span data-timeline-year
                                class="absolute top-0 left-7 z-10 rounded-full bg-brand-green px-3 py-1.5 font-display text-sm font-semibold text-white ring-8 ring-white lg:top-1/2 lg:left-1/2">
                                {{ $milestone['year'] }}
                            </span>

                            <div @class(['lg:order-2' => $loop->odd]) data-timeline-panel="media">
                                @if ($milestone['contain'] ?? false)
                                    <div class="grid aspect-[3/2] place-items-center rounded-3xl bg-white p-10 ring-1 ring-stone-200">
                                        <img src="{{ $milestone['image_url'] }}" alt="{{ $milestone['alt'] }}" loading="lazy" decoding="async" class="max-h-full w-auto">
                                    </div>
                                @else
                                    <img src="{{ $milestone['image_url'] }}" alt="{{ $milestone['alt'] }}" loading="lazy" decoding="async"
                                        class="aspect-[3/2] w-full rounded-3xl object-cover shadow-sm">
                                @endif
                            </div>

                            <div @class(['mt-8 lg:mt-0', 'lg:order-1' => $loop->odd]) data-timeline-panel="content">
                                <p class="eyebrow">{{ $milestone['date'] }}</p>
                                <h3 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">{{ $milestone['title'] }}</h3>
                                <div class="mt-5 space-y-4 leading-relaxed [&_strong]:font-semibold [&_strong]:text-stone-900">
                                    {!! $milestone['body'] !!}
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    <section class="section bg-brand-green-50">
        <div class="container-site">
            <p class="eyebrow">More about us</p>
            <h2 class="section-title">Continue exploring</h2>

            <ul class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $item)
                    <li>
                        <a href="{{ $item['url'] }}" class="group flex h-full gap-4 rounded-2xl bg-white p-6 ring-1 ring-brand-green-100 transition-shadow hover:shadow-lg">
                            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-brand-green text-brand-gold">
                                <x-site.icon :name="$item['icon']" class="size-5" />
                            </span>
                            <span>
                                <span class="flex items-center gap-1.5 font-semibold text-stone-900 group-hover:text-brand-green">
                                    {{ $item['title'] }}
                                    <x-site.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
                                </span>
                                <span class="mt-1 block text-sm text-stone-600">{{ $item['text'] }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
</x-layouts.site>