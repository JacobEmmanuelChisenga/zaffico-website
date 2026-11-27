@php
    $facts = [
        ['value' => '1982', 'label' => 'Year of incorporation'],
        ['value' => '50,000 ha', 'label' => 'Land acquired for new plantations'],
        ['value' => '140,000', 'label' => 'Treated poles a year, plant capacity'],
        ['value' => 'LuSE', 'label' => 'Listed on the Lusaka Securities Exchange in 2020'],
    ];

    $milestones = [
        [
            'year' => '2026',
            'date' => '19 October 2026',
            'title' => 'New name and logo',
            'image' => 'rebranding.png',
            'alt' => 'Zaffico Plc unveils its new name and logo at a ceremony in Lusaka',
            'paragraphs' => [
                'On <strong>19 October 2026</strong>, Zaffico Plc unveiled its <strong>new name and logo</strong> in Lusaka—a milestone in the company\'s transformation and its commitment to creating lasting value for Zambia. The ceremony marked a new chapter as the forestry and timber company strengthens its contribution to national development, sustainable forestry, value addition and local economic growth.',
                'The company, formerly <strong>Zambia Forestry and Forest Industries Corporation Limited</strong>, now trades as <strong>Zaffico Plc</strong>, keeping the heritage and recognition built over decades while presenting a modern, forward-looking brand. Managing Director Mundia Mundia said the identity reflects Zaffico\'s broader purpose and the value it delivers to customers, communities, employees and shareholders.',
                'The new logo expresses roots in Zambia\'s forests and ambition to grow: a tree-inspired symbol for forestry at the heart of the business, with an upward form for progress, sustainability and long-term value. The identity is anchored on the promise <strong>&ldquo;Rooted in Zambia, Growing Lasting Value&rdquo;</strong>—quality products and dependable service, responsible forestry and improved livelihoods, and a wood-processing enterprise supporting industrialisation, local manufacturing and employment.',
            ],
        ],
        [
            'year' => '2025',
            'date' => '2025',
            'title' => 'Kalulushi industrial wet mill',
            'image' => 'sawmill.png',
            'alt' => 'Zaffico industrial wet mill at Kalulushi processing plantation timber',
            'paragraphs' => [
                'As part of its 2024–2028 value-addition and industrialisation plan, Zaffico commissioned an <strong>industrial wet mill in Kalulushi</strong> (US$7&nbsp;million) on the Copperbelt, close to the pole treatment plant on Kalulushi–Sabina Road.',
                'The mill is <strong>operational</strong>, processing plantation-grown roundwood into sawn timber and supporting the shift from raw log sales toward processed wood products for construction, joinery and furniture manufacturing.',
            ],
        ],
        [
            'year' => '2020',
            'date' => '12 February 2020',
            'title' => 'Listed on the Lusaka Securities Exchange',
            'image' => 'luse-listing.jpg',
            'alt' => 'ZAFFICO\'s listing ceremony at the Lusaka Securities Exchange',
            'paragraphs' => [
                'On 12th February 2020, the Corporation was listed on the Lusaka Securities Exchange (LuSE) and is now operating as a <strong>Public Limited Company (PLC)</strong>.',
                'Prior to the listing, the Government of the Republic of Zambia through the Industrial Development Corporation (IDC) held 99% of the share capital, with the remaining 1% held by the Secretary to the Treasury.',
                'The Corporation\'s main business focus is to establish and manage industrial exotic forest plantations and supply quality forest and agroforestry products.',
            ],
        ],
        [
            'year' => '2017',
            'date' => '2017',
            'title' => 'Diversification',
            'image' => 'diversification.jpg',
            'alt' => 'A log loader moving timber poles at a ZAFFICO yard',
            'paragraphs' => [
                'In line with the Corporation\'s quest to diversify in accordance with its strategic focus, ZAFFICO set up a <strong>Pole Treatment Plant</strong> to add value to Eucalyptus logs and meet the country\'s demand for treated poles such as power transmission, fencing and construction poles.',
                'The plant, located in Kalulushi on the Copperbelt Province, has the capacity to produce <strong>140,000 treated poles per year</strong>.',
            ],
        ],
        [
            'year' => '2017',
            'date' => '2014 to 2017',
            'title' => 'Establishing New Plantations',
            'image' => 'new-plantations.jpg',
            'alt' => 'ZAFFICO workers planting seedlings at a new plantation',
            'paragraphs' => [
                'As at the end of 2017, about <strong>50,000 hectares</strong> of land had been acquired in Luapula, Muchinga and Northern Provinces for the establishment of new plantations.',
                'New plantations have been established in Kawambwa District of Luapula Province and Shiwang\'andu District of Muchinga Province. A total of 1,378 hectares of pine and eucalyptus trees were planted in Kawambwa District and 1,105 hectares in Shiwang\'andu District between 2014 and 2017.',
                'In the same period, the Corporation replanted a total area of <strong>11,528 hectares</strong> on the Copperbelt Province in clear-felled and fire-damaged areas.',
            ],
        ],
        [
            'year' => '2014',
            'date' => '2014',
            'title' => 'Acreage',
            'image' => 'acreage.jpg',
            'alt' => 'Aerial view of ZAFFICO pine plantations on the Copperbelt',
            'paragraphs' => [
                'Prior to 2014, ZAFFICO had a total of <strong>48,908 hectares</strong> of pine and eucalyptus forest plantations on the Copperbelt Province.',
                'In line with the aspirations of the Seventh National Development Plan (7NDP), the Corporation then commenced an expansion programme.',
            ],
        ],
        [
            'year' => '1982',
            'date' => 'September 1982',
            'title' => 'Incorporated',
            'image' => 'zafficoworkers.png',
            'alt' => 'Zaffico plantation workers demonstrating felling techniques with personal protective equipment',
            'paragraphs' => [
                'Zaffico was incorporated in September 1982 as a limited company under the then Companies Act Cap 388, following the commercialisation of the <strong>Industrial Plantations Division (IPD)</strong> of the Forestry Department—with support from a World Bank loan. The parastatal was established to meet Zambia\'s growing timber demand through industrial pine and eucalyptus plantations, complementing overstretched indigenous forests.',
                'In the late 1980s, studies of working conditions under an <strong>International Labour Organisation (ILO)</strong> technical assistance project led to action on worker safety and productivity—including demonstration of appropriate felling techniques and personal protective equipment, and a system for accident recording. Zaffico today draws its mandate from the Companies Act No.&nbsp;10 of 2017.',
            ],
        ],
    ];

    $related = collect(config('zaffico.about_menu'))
        ->reject(fn ($item) => $item['route'] === 'about.background')
        ->map(fn ($item) => $item + ['url' => route($item['route']).($item['anchor'] ? '#'.$item['anchor'] : '')]);
@endphp

<x-layouts.site title="Our Background"
    description="ZAFFICO PLC is Zambia's largest forestry company, incorporated in 1982 and listed on the Lusaka Securities Exchange in 2020.">
    <x-site.page-header title="Our Background" :breadcrumbs="['About us' => route('about')]"
        lead="From the Forestry Department's Industrial Plantations Division to a listed public company." />

    {{-- Introduction and key facts --}}
    <section class="section">
        <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
            <div>
                <p class="eyebrow">Who we are</p>
                <h2 class="section-title">Zambia's largest forestry company</h2>
                <p class="mt-6 text-lg leading-relaxed">
                    ZAFFICO PLC is the country's largest forestry company.
                    The Corporation was incorporated in September 1982 as a Limited Company under the then Companies Act Cap 388 of the Laws of Zambia.
                </p>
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

    {{-- Timeline --}}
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
                    @foreach ($milestones as $milestone)
                        <li class="relative pl-20 lg:grid lg:grid-cols-2 lg:items-center lg:gap-24 lg:pl-0"
                            data-timeline-item>
                            <span data-timeline-year
                                class="absolute top-0 left-7 z-10 rounded-full bg-brand-green px-3 py-1.5 font-display text-sm font-semibold text-white ring-8 ring-white lg:top-1/2 lg:left-1/2">
                                {{ $milestone['year'] }}
                            </span>

                            <div @class(['lg:order-2' => $loop->odd]) data-timeline-panel="media">
                                @if ($milestone['contain'] ?? false)
                                    <div class="grid aspect-[3/2] place-items-center rounded-3xl bg-white p-10 ring-1 ring-stone-200">
                                        <img src="{{ asset('images/background/'.$milestone['image']) }}" alt="{{ $milestone['alt'] }}" loading="lazy" decoding="async" class="max-h-full w-auto">
                                    </div>
                                @else
                                    <img src="{{ asset('images/background/'.$milestone['image']) }}" alt="{{ $milestone['alt'] }}" loading="lazy" decoding="async"
                                        class="aspect-[3/2] w-full rounded-3xl object-cover shadow-sm">
                                @endif
                            </div>

                            <div @class(['mt-8 lg:mt-0', 'lg:order-1' => $loop->odd]) data-timeline-panel="content">
                                <p class="eyebrow">{{ $milestone['date'] }}</p>
                                <h3 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl">{{ $milestone['title'] }}</h3>
                                <div class="mt-5 space-y-4 leading-relaxed [&_strong]:font-semibold [&_strong]:text-stone-900">
                                    @foreach ($milestone['paragraphs'] as $paragraph)
                                        <p>{!! $paragraph !!}</p>
                                    @endforeach
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- More about ZAFFICO --}}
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
