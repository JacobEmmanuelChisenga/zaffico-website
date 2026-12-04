@props([
    'overlay' => false,
])

@php
    $navPlantations = \App\Models\Plantation::published()->ordered()->get(['title', 'slug']);
    $plantationsActive = request()->routeIs('plantations.*');

    $resourceItems = collect(config('zaffico.resource_menu'));
    $resourceActive = request()->routeIs($resourceItems->pluck('active')->all());
    $aboutItems = collect(config('zaffico.about_menu'))->map(fn ($item) => $item + [
        'url' => route($item['route']).($item['anchor'] ? '#'.$item['anchor'] : ''),
    ]);
    $aboutActive = request()->routeIs('about', 'about.*', 'csr.*', 'governance.index');
    $navValueAddition = collect(config('zaffico.value_addition_menu'));
    $valueAdditionActive = request()->routeIs('value-addition.*');
    $investorItems = collect(config('zaffico.investor_menu'))->map(function (array $item) {
        if (! empty($item['url'])) {
            return $item + ['href' => $item['url']];
        }

        $href = route($item['route']);
        if (! empty($item['anchor'])) {
            $href .= '#'.$item['anchor'];
        }

        return $item + ['href' => $href];
    });
    $investorsActive = request()->routeIs('investors.*');
    $buyOnlineUrl = config('zaffico.buy_online_url');

    if ($overlay) {
        $desktopLink = fn (bool $active) => 'rounded-full px-4 py-2 text-sm font-medium uppercase tracking-wide transition-colors '
            .($active ? 'text-brand-gold' : 'text-white/90 hover:text-white');
        $mobileLink = fn (bool $active) => 'rounded-xl px-4 py-3 text-base font-medium '
            .($active ? 'bg-white/15 text-brand-gold' : 'text-white hover:bg-white/10');
    } else {
        $desktopLink = fn (bool $active) => 'rounded-full px-4 py-2 text-sm font-medium transition-colors '
            .($active ? 'bg-brand-green-50 text-brand-green' : 'text-stone-600 hover:text-brand-green');
        $mobileLink = fn (bool $active) => 'rounded-xl px-4 py-3 text-base font-medium '
            .($active ? 'bg-brand-green-50 text-brand-green' : 'text-stone-700 hover:bg-stone-50');
    }
@endphp

<header @class([
    'z-40 border-b',
    'sticky top-0 border-stone-200/80 bg-white/95 backdrop-blur' => ! $overlay,
    'fixed inset-x-0 top-10 border-white/20 bg-brand-green-900/55 backdrop-blur-sm' => $overlay,
])>
    <div class="container-site flex h-18 items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ config('zaffico.name') }} home">
            <img src="{{ asset('images/brand/zaffico-icon-gold.png') }}" alt="" width="44" height="44" loading="eager" fetchpriority="high" decoding="async" class="size-11">
            <span @class([
                'font-display text-2xl font-bold tracking-wide',
                'text-brand-green' => ! $overlay,
                'text-white' => $overlay,
            ])>{{ config('zaffico.name') }}</span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="Main">
            <a href="{{ route('home') }}" class="{{ $desktopLink(request()->routeIs('home')) }}"
                @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>

            <div class="group relative" data-dropdown>
                <button type="button" class="{{ $desktopLink($aboutActive) }} inline-flex items-center gap-1"
                    aria-expanded="false" aria-controls="about-menu" data-dropdown-toggle>
                    About
                    <x-site.icon name="chevron-down" class="size-4 transition-transform duration-200 group-hover:rotate-180 group-data-open:rotate-180" />
                </button>

                <div id="about-menu"
                    class="invisible absolute top-full left-1/2 w-[38rem] -translate-x-1/2 translate-y-2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-data-open:visible group-data-open:translate-y-0 group-data-open:opacity-100">
                    <div class="overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-stone-200">
                        <ul class="grid grid-cols-2 gap-1 p-3">
                            @foreach ($aboutItems as $item)
                                <li>
                                    <a href="{{ $item['url'] }}" class="group/item flex gap-4 rounded-xl p-3 transition-colors hover:bg-brand-green-50">
                                        <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-brand-green-50 text-brand-green transition-colors group-hover/item:bg-brand-green group-hover/item:text-brand-gold">
                                            <x-site.icon :name="$item['icon']" class="size-5" />
                                        </span>
                                        <span>
                                            <span class="block text-sm font-semibold text-stone-900">{{ $item['title'] }}</span>
                                            <span class="mt-0.5 block text-xs leading-relaxed text-stone-500">{{ $item['text'] }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="flex items-center justify-between bg-stone-50 px-6 py-3 text-xs text-stone-600">
                            <span>{{ config('zaffico.legal_name') }}</span>
                            <a href="{{ route('about') }}" class="link-arrow text-xs">
                                About {{ config('zaffico.name') }} <x-site.icon name="arrow-right" class="size-3.5" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group relative" data-dropdown>
                <button type="button" class="{{ $desktopLink($plantationsActive) }} inline-flex items-center gap-1"
                    aria-expanded="false" aria-controls="plantations-menu" data-dropdown-toggle>
                    Plantations
                    <x-site.icon name="chevron-down" class="size-4 transition-transform duration-200 group-hover:rotate-180 group-data-open:rotate-180" />
                </button>

                <div id="plantations-menu"
                    class="invisible absolute top-full left-1/2 w-72 -translate-x-1/2 translate-y-2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-data-open:visible group-data-open:translate-y-0 group-data-open:opacity-100">
                    <div class="overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-stone-200">
                        <ul class="max-h-[min(70vh,24rem)] space-y-0.5 overflow-y-auto p-2">
                            @forelse ($navPlantations as $plantation)
                                @php
                                    $label = str($plantation->title)->replace(' Plantations', '')->replace(' Plantation', '');
                                    $active = request()->routeIs('plantations.show') && request()->route('slug') === $plantation->slug;
                                @endphp
                                <li>
                                    <a href="{{ route('plantations.show', $plantation->slug) }}"
                                        @class([
                                            'group/item flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                                            'bg-brand-green-50 text-brand-green' => $active,
                                            'text-stone-700 hover:bg-brand-green-50 hover:text-brand-green-900' => ! $active,
                                        ])
                                        @if ($active) aria-current="page" @endif>
                                        <x-site.icon name="tree" class="size-4 shrink-0 text-brand-green" />
                                        <span class="min-w-0 flex-1 leading-snug">{{ $label }}</span>
                                    </a>
                                </li>
                            @empty
                                <li class="px-3 py-4 text-center text-sm text-stone-500">Plantation pages coming soon</li>
                            @endforelse
                        </ul>
                        <div class="border-t border-stone-100 bg-stone-50 px-4 py-3">
                            <a href="{{ route('plantations.index') }}" class="link-arrow text-xs font-medium">
                                All plantations <x-site.icon name="arrow-right" class="size-3.5" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group relative" data-dropdown>
                <button type="button" class="{{ $desktopLink($valueAdditionActive) }} inline-flex items-center gap-1"
                    aria-expanded="false" aria-controls="value-addition-menu" data-dropdown-toggle>
                    Value addition
                    <x-site.icon name="chevron-down" class="size-4 transition-transform duration-200 group-hover:rotate-180 group-data-open:rotate-180" />
                </button>

                <div id="value-addition-menu"
                    class="invisible absolute top-full left-1/2 w-72 -translate-x-1/2 translate-y-2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-data-open:visible group-data-open:translate-y-0 group-data-open:opacity-100">
                    <div class="overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-stone-200">
                        <ul class="space-y-0.5 p-2">
                            @foreach ($navValueAddition as $item)
                                @php
                                    $active = request()->routeIs('value-addition.show') && request()->route('slug') === $item['slug'];
                                @endphp
                                <li>
                                    <a href="{{ route('value-addition.show', $item['slug']) }}"
                                        @class([
                                            'group/item flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                                            'bg-brand-green-50 text-brand-green' => $active,
                                            'text-stone-700 hover:bg-brand-green-50 hover:text-brand-green-900' => ! $active,
                                        ])
                                        @if ($active) aria-current="page" @endif>
                                        <x-site.icon :name="$item['icon']" class="size-4 shrink-0 text-brand-green" />
                                        <span class="min-w-0 flex-1 leading-snug">{{ $item['nav_label'] ?? $item['title'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="border-t border-stone-100 bg-stone-50 px-4 py-3">
                            <a href="{{ route('value-addition.index') }}" class="link-arrow text-xs font-medium">
                                All value addition <x-site.icon name="arrow-right" class="size-3.5" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group relative" data-dropdown>
                <button type="button" class="{{ $desktopLink($investorsActive) }} inline-flex items-center gap-1"
                    aria-expanded="false" aria-controls="investors-menu" data-dropdown-toggle>
                    Investors
                    <x-site.icon name="chevron-down" class="size-4 transition-transform duration-200 group-hover:rotate-180 group-data-open:rotate-180" />
                </button>

                <div id="investors-menu"
                    class="invisible absolute top-full left-1/2 w-72 -translate-x-1/2 translate-y-2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-data-open:visible group-data-open:translate-y-0 group-data-open:opacity-100">
                    <div class="overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-stone-200">
                        <ul class="space-y-0.5 p-2">
                            @foreach ($investorItems as $item)
                                @php
                                    $active = isset($item['active']) && $item['active'] && request()->routeIs($item['active']);
                                @endphp
                                <li>
                                    <a href="{{ $item['href'] }}"
                                        @class([
                                            'group/item flex items-center gap-3 rounded-xl py-2.5 text-sm font-medium transition-colors',
                                            'px-3' => empty($item['nested']),
                                            'ms-3 px-3 text-[0.8125rem]' => ! empty($item['nested']),
                                            'bg-brand-green-50 text-brand-green' => $active,
                                            'text-stone-700 hover:bg-brand-green-50 hover:text-brand-green-900' => ! $active,
                                        ])
                                        @if (! empty($item['external'])) target="_blank" rel="noopener noreferrer" @endif
                                        @if ($active) aria-current="page" @endif>
                                        <x-site.icon :name="$item['icon']" class="size-4 shrink-0 text-brand-green" />
                                        <span class="min-w-0 flex-1 leading-snug">{{ $item['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="border-t border-stone-100 bg-stone-50 px-4 py-3">
                            <a href="{{ route('investors.index') }}" class="link-arrow text-xs font-medium">
                                Investor relations home <x-site.icon name="arrow-right" class="size-3.5" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group relative" data-dropdown>
                <button type="button" class="{{ $desktopLink($resourceActive) }} inline-flex items-center gap-1"
                    aria-expanded="false" aria-controls="resources-menu" data-dropdown-toggle>
                    Resources
                    <x-site.icon name="chevron-down" class="size-4 transition-transform duration-200 group-hover:rotate-180 group-data-open:rotate-180" />
                </button>

                <div id="resources-menu"
                    class="invisible absolute top-full right-0 translate-y-2 pt-3 opacity-0 transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-data-open:visible group-data-open:translate-y-0 group-data-open:opacity-100">
                    <div class="w-56 overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-stone-200">
                        <ul class="space-y-0.5 p-2">
                            @foreach ($resourceItems as $item)
                                @php
                                    $active = request()->routeIs($item['active']);
                                @endphp
                                <li>
                                    <a href="{{ route($item['route']) }}"
                                        @class([
                                            'group/item flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                                            'bg-brand-green-50 text-brand-green' => $active,
                                            'text-stone-700 hover:bg-brand-green-50 hover:text-brand-green-900' => ! $active,
                                        ])
                                        @if ($active) aria-current="page" @endif>
                                        <x-site.icon :name="$item['icon']" class="size-4 shrink-0 text-brand-green" />
                                        {{ $item['label'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <a href="{{ $buyOnlineUrl }}" class="{{ $desktopLink(false) }}" target="_blank" rel="noopener noreferrer">
                Buy Online
            </a>

            <a href="{{ route('contact') }}" @class([
                'btn ml-3 px-5 py-2.5',
                'btn-primary' => ! $overlay,
                'btn-gold' => $overlay,
            ])>Contact us</a>
        </nav>

        <button type="button" @class([
            '-mr-2 rounded-full p-2 lg:hidden',
            'text-stone-700 hover:bg-stone-100' => ! $overlay,
            'text-white hover:bg-white/10' => $overlay,
        ])
            data-menu-toggle aria-controls="mobile-menu" aria-expanded="false">
            <span class="sr-only">Open menu</span>
            <x-site.icon name="menu" class="size-6" data-menu-icon="open" />
            <x-site.icon name="close" class="hidden size-6" data-menu-icon="close" />
        </button>
    </div>

    <nav id="mobile-menu" @class([
        'hidden max-h-[calc(100vh-4.5rem)] overflow-y-auto border-t lg:hidden',
        'border-stone-200 bg-white' => ! $overlay,
        'border-white/10 bg-brand-green-900/95 backdrop-blur-md' => $overlay,
    ]) aria-label="Mobile">
        <div class="container-site flex flex-col gap-1 py-4">
            <a href="{{ route('home') }}" class="{{ $mobileLink(request()->routeIs('home')) }}">Home</a>

            <details class="group" @if ($aboutActive) open @endif>
                <summary class="{{ $mobileLink($aboutActive) }} flex cursor-pointer list-none items-center justify-between [&::-webkit-details-marker]:hidden">
                    About
                    <x-site.icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180" />
                </summary>
                <ul class="mt-1 mb-2 ml-4 border-l border-brand-green-100 pl-3">
                    @foreach ($aboutItems as $item)
                        <li>
                            <a href="{{ $item['url'] }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                                <x-site.icon :name="$item['icon']" class="size-4 text-brand-green" />
                                {{ $item['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>

            <details class="group" @if ($plantationsActive) open @endif>
                <summary class="{{ $mobileLink($plantationsActive) }} flex cursor-pointer list-none items-center justify-between [&::-webkit-details-marker]:hidden">
                    Plantations
                    <x-site.icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180" />
                </summary>
                <ul class="mt-1 mb-2 ml-4 max-h-64 overflow-y-auto border-l border-brand-green-100 pl-3">
                    <li>
                        <a href="{{ route('plantations.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-stone-700 hover:bg-stone-50">
                            <x-site.icon name="tree" class="size-4 text-brand-green" />
                            Overview
                        </a>
                    </li>
                    @foreach ($navPlantations as $plantation)
                        @php
                            $label = str($plantation->title)->replace(' Plantations', '')->replace(' Plantation', '');
                        @endphp
                        <li>
                            <a href="{{ route('plantations.show', $plantation->slug) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                                <x-site.icon name="tree" class="size-4 text-brand-green" />
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>

            <details class="group" @if ($valueAdditionActive) open @endif>
                <summary class="{{ $mobileLink($valueAdditionActive) }} flex cursor-pointer list-none items-center justify-between [&::-webkit-details-marker]:hidden">
                    Value addition
                    <x-site.icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180" />
                </summary>
                <ul class="mt-1 mb-2 ml-4 border-l border-brand-green-100 pl-3">
                    <li>
                        <a href="{{ route('value-addition.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-stone-700 hover:bg-stone-50">
                            <x-site.icon name="info" class="size-4 text-brand-green" />
                            Overview
                        </a>
                    </li>
                    @foreach ($navValueAddition as $item)
                        <li>
                            <a href="{{ route('value-addition.show', $item['slug']) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                                <x-site.icon :name="$item['icon']" class="size-4 text-brand-green" />
                                {{ $item['nav_label'] ?? $item['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>

            <details class="group" @if ($investorsActive) open @endif>
                <summary class="{{ $mobileLink($investorsActive) }} flex cursor-pointer list-none items-center justify-between [&::-webkit-details-marker]:hidden">
                    Investors
                    <x-site.icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180" />
                </summary>
                <ul class="mt-1 mb-2 ml-4 border-l border-brand-green-100 pl-3">
                    @foreach ($investorItems as $item)
                        <li @class(['ms-2' => ! empty($item['nested'])])>
                            <a href="{{ $item['href'] }}"
                                @class([
                                    'flex items-center gap-3 rounded-lg py-2.5 text-sm text-stone-700 hover:bg-stone-50',
                                    'px-3' => empty($item['nested']),
                                    'px-3 text-[0.8125rem]' => ! empty($item['nested']),
                                ])
                                @if (! empty($item['external'])) target="_blank" rel="noopener noreferrer" @endif>
                                <x-site.icon :name="$item['icon']" @class(['size-4 text-brand-green', 'size-3.5' => ! empty($item['nested'])]) />
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>

            <details class="group" @if ($resourceActive) open @endif>
                <summary class="{{ $mobileLink($resourceActive) }} flex cursor-pointer list-none items-center justify-between [&::-webkit-details-marker]:hidden">
                    Resources
                    <x-site.icon name="chevron-down" class="size-5 transition-transform group-open:rotate-180" />
                </summary>
                <ul class="mt-1 mb-2 ml-4 border-l border-brand-green-100 pl-3">
                    @foreach ($resourceItems as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-stone-700 hover:bg-stone-50">
                                <x-site.icon :name="$item['icon']" class="size-4 text-brand-green" />
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>

            <a href="{{ $buyOnlineUrl }}" class="{{ $mobileLink(false) }}" target="_blank" rel="noopener noreferrer">
                Buy Online
            </a>

            <a href="{{ route('contact') }}" class="btn btn-primary mt-2">Contact us</a>
        </div>
    </nav>
</header>
