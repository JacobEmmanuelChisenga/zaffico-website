@php
    $related = collect(config('zaffico.about_menu'))
        ->reject(fn ($item) => $item['route'] === 'about.shareholding')
        ->map(fn ($item) => $item + ['url' => route($item['route']).($item['anchor'] ? '#'.$item['anchor'] : '')]);
@endphp

<x-layouts.site title="Shareholding structure"
    :description="'Who holds shares in '.config('zaffico.legal_name').': IDC, NAPSA, Workers’ Compensation Fund Control Board and public investors.'">
    <x-site.page-header title="Shareholding structure" :breadcrumbs="['About us' => route('about')]"
        :lead="$structure['lead']" />

    <section class="section">
        <div class="container-site">
            <div class="mx-auto max-w-3xl" data-reveal>
                <p class="eyebrow">Ownership</p>
                <h2 class="section-title">How our shares are held</h2>
                <div class="mt-6 space-y-4 text-lg leading-relaxed text-stone-700">
                    @foreach ($structure['intro'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>

            <div class="mt-14 rounded-3xl bg-brand-green-50 p-8 ring-1 ring-brand-green-100 sm:p-12" data-reveal>
                <x-site.shareholding-chart :holdings="$holdings" />
            </div>
        </div>
    </section>

    <section class="section border-t border-stone-100 bg-stone-50">
        <div class="container-site grid items-start gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <p class="eyebrow">Investors</p>
                <h2 class="section-title">Listed on LuSE</h2>
                <p class="mt-6 leading-relaxed text-stone-700">
                    Zaffico Plc has been listed on the Lusaka Securities Exchange since February 2020. For annual reports,
                    financial statements and other investor downloads, visit Investor relations.
                </p>
                <a href="{{ route('investors.index') }}" class="link-arrow mt-8">
                    Investor relations <x-site.icon name="arrow-right" class="size-4" />
                </a>
            </div>
            <div>
                <p class="eyebrow">History</p>
                <h2 class="section-title">From parastatal to PLC</h2>
                <p class="mt-6 leading-relaxed text-stone-700">
                    Before listing, the majority of share capital was held by the Industrial Development Corporation on behalf
                    of Government. The current structure reflects the offer and placement undertaken at listing.
                </p>
                <a href="{{ route('about.background') }}" class="link-arrow mt-8">
                    Read our background <x-site.icon name="arrow-right" class="size-4" />
                </a>
            </div>
        </div>
    </section>

    <section class="section bg-brand-green-50">
        <div class="container-site">
            <p class="eyebrow">More about us</p>
            <h2 class="section-title">Continue exploring</h2>

            <ul class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related->take(6) as $item)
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