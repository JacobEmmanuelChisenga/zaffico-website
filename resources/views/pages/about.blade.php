@php
    $about = config('about');
    $sections = $about['nav'];
@endphp

<x-layouts.site title="About us"
    :description="'Learn about '.config('zaffico.legal_name').': vision, mission, corporate values, CSR, and leadership.'">
    <x-site.page-header title="Our Company Profile"
        :lead="config('zaffico.legal_name').' — '.config('zaffico.tagline')" />

    <x-site.about-section-nav :sections="$sections" />

    <section id="overview" class="section scroll-mt-28" data-reveal>
        <div class="container-site grid items-start gap-12 lg:grid-cols-2 lg:gap-16">
            <div>
                <p class="eyebrow">Overview</p>
                <h2 class="section-title">Who we are</h2>
                <p class="mt-4 text-lg text-stone-600">{{ $about['overview']['lead'] }}</p>
                <div class="mt-6 space-y-4 leading-relaxed text-stone-700">
                    @foreach ($about['overview']['paragraphs'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
                <a href="{{ route('about.background') }}" class="link-arrow mt-8">
                    Read our full background <x-site.icon name="arrow-right" class="size-4" />
                </a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-brand-green-50 p-6 ring-1 ring-brand-green-100 sm:col-span-2">
                    <p class="text-sm font-semibold text-brand-green-800">Vision</p>
                    <p class="mt-2 text-lg leading-relaxed text-stone-800">{{ config('zaffico.vision') }}</p>
                </div>
                <div class="rounded-2xl bg-brand-gold-50 p-6 ring-1 ring-brand-gold-100 sm:col-span-2">
                    <p class="text-sm font-semibold text-brand-gold-700">Mission</p>
                    <p class="mt-2 text-lg leading-relaxed text-stone-800">{{ config('zaffico.mission') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section id="philosophy" class="section scroll-mt-28 border-t border-stone-200 bg-stone-50" data-reveal>
        <div class="container-site">
            <p class="eyebrow">Corporate philosophy</p>
            <h2 class="section-title">Our TIMBER values</h2>
            <p class="mt-6 max-w-3xl text-lg leading-relaxed text-stone-700">
                {!! $about['philosophy']['intro'] !!}
            </p>

            <ul class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($about['philosophy']['values'] as $value)
                    <li class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                        <span class="font-display text-3xl font-bold text-brand-gold">{{ $value['letter'] }}</span>
                        <h3 class="mt-2 text-lg font-semibold text-stone-900">{{ $value['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-stone-600">{{ $value['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section id="directors-message" class="section scroll-mt-28" data-reveal>
        <div class="container-site">
            <p class="eyebrow">Leadership</p>
            <h2 class="section-title">Director's message</h2>

            <div class="mt-12 grid items-start gap-10 lg:grid-cols-12 lg:gap-14">
                <img src="{{ asset($about['directors_message']['photo']) }}" alt=""
                    width="400" height="400" loading="lazy" decoding="async"
                    class="mx-auto w-full max-w-xs rounded-2xl object-cover ring-1 ring-stone-200 lg:col-span-4 lg:mx-0">
                <div class="lg:col-span-8">
                    <div class="space-y-4 text-lg leading-relaxed text-stone-700">
                        @foreach ($about['directors_message']['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                    <p class="mt-8 font-display text-lg font-semibold text-stone-900">
                        {{ $about['directors_message']['name'] }}
                    </p>
                    <p class="text-brand-green">{{ $about['directors_message']['title'] }}</p>
                </div>
            </div>
        </div>
    </section>

    @foreach ([
        ['id' => 'csr', 'eyebrow' => 'Communities', 'title' => 'Corporate social responsibility', 'key' => 'csr'],
        ['id' => 'environment', 'eyebrow' => 'Stewardship', 'title' => 'Environmental friendliness', 'key' => 'environment'],
        ['id' => 'health-and-safety', 'eyebrow' => 'Workplace', 'title' => 'Health and safety', 'key' => 'health_and_safety'],
    ] as $block)
        <section id="{{ $block['id'] }}" @class([
            'section scroll-mt-28 border-t border-stone-200',
            'bg-stone-50' => $loop->odd,
        ]) data-reveal>
            <div @class([
                'container-site',
                'max-w-5xl' => $block['id'] === 'csr' && $csrPreview->isNotEmpty(),
                'max-w-3xl' => $block['id'] !== 'csr' || $csrPreview->isEmpty(),
            ])>
                <p class="eyebrow">{{ $block['eyebrow'] }}</p>
                <h2 class="section-title">{{ $block['title'] }}</h2>
                @if ($block['id'] === 'csr')
                    <p class="mt-6 text-lg leading-relaxed text-stone-700">{{ $about['csr']['teaser'] }}</p>
                @else
                    <div class="mt-6 space-y-4 leading-relaxed text-stone-700">
                        @foreach ($about[$block['key']]['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endif

                @if ($block['id'] === 'csr')
                    <a href="{{ route('csr.index') }}" class="link-arrow mt-8">
                        View all CSR programmes
                        <x-site.icon name="arrow-right" class="size-4" />
                    </a>

                    @if ($csrPreview->isNotEmpty())
                        <ul class="mt-10 grid gap-6 sm:grid-cols-2" data-reveal-stagger>
                            @foreach ($csrPreview as $initiative)
                                <li data-reveal="fade">
                                    <x-site.csr-initiative-card :initiative="$initiative" />
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endif
            </div>
        </section>
    @endforeach

    <section class="section border-t border-stone-200 bg-brand-green-50">
        <div class="container-site">
            <p class="eyebrow">People and history</p>
            <h2 class="section-title">Governance and background</h2>
            <p class="mt-4 max-w-2xl text-lg text-stone-600">
                Board and management profiles, plus a timeline of how Zaffico Plc grew from the Industrial Plantations Division to a listed forestry company.
            </p>

            <ul class="mt-10 grid gap-4 sm:grid-cols-2">
                <li>
                    <a href="{{ route('governance.index') }}" class="card group flex h-full gap-4 p-6">
                        <span class="grid size-12 place-items-center rounded-xl bg-brand-green text-brand-gold">
                            <x-site.icon name="users" class="size-6" />
                        </span>
                        <span>
                            <span class="font-semibold text-stone-900 group-hover:text-brand-green">Corporate governance</span>
                            <span class="mt-1 block text-sm text-stone-600">Board, management and governance overview.</span>
                        </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('about.background') }}" class="card group flex h-full gap-4 p-6">
                        <span class="grid size-12 place-items-center rounded-xl bg-brand-green text-brand-gold">
                            <x-site.icon name="clock" class="size-6" />
                        </span>
                        <span>
                            <span class="font-semibold text-stone-900 group-hover:text-brand-green">Our Background</span>
                            <span class="mt-1 block text-sm text-stone-600">Milestones from incorporation to LuSE listing.</span>
                        </span>
                    </a>
                </li>
            </ul>
        </div>
    </section>
</x-layouts.site>