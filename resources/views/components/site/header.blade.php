@php
    $links = [
        ['label' => 'News', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Gallery', 'route' => 'gallery.index', 'active' => 'gallery.*'],
        ['label' => 'Downloads', 'route' => 'downloads', 'active' => 'downloads'],
    ];
    $aboutItems = collect(config('zaffico.about_menu'))->map(fn ($item) => $item + [
        'url' => route($item['route']).($item['anchor'] ? '#'.$item['anchor'] : ''),
    ]);
    $aboutActive = request()->routeIs('about', 'about.*', 'team');

    $desktopLink = fn (bool $active) => 'rounded-full px-4 py-2 text-sm font-medium transition-colors '
        .($active ? 'bg-brand-green-50 text-brand-green' : 'text-stone-600 hover:text-brand-green');
    $mobileLink = fn (bool $active) => 'rounded-xl px-4 py-3 text-base font-medium '
        .($active ? 'bg-brand-green-50 text-brand-green' : 'text-stone-700 hover:bg-stone-50');
@endphp

<header class="sticky top-0 z-40 border-b border-stone-200/80 bg-white/95 backdrop-blur">
    <div class="container-site flex h-18 items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ config('zaffico.name') }} home">
            <img src="{{ asset('images/brand/zaffico-icon-gold.png') }}" alt="" class="size-11">
            <span class="leading-tight">
                <span class="block font-display text-2xl font-bold tracking-wide text-brand-green">ZAFFICO</span>
                <span class="hidden text-[11px] font-medium tracking-wide text-stone-500 sm:block">Forestry and Forest Industries</span>
            </span>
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
                                About ZAFFICO <x-site.icon name="arrow-right" class="size-3.5" />
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" class="{{ $desktopLink(request()->routeIs($link['active'])) }}"
                    @if (request()->routeIs($link['active'])) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ route('contact') }}" class="btn btn-primary ml-3 px-5 py-2.5">Contact us</a>
        </nav>

        <button type="button" class="-mr-2 rounded-full p-2 text-stone-700 hover:bg-stone-100 lg:hidden"
            data-menu-toggle aria-controls="mobile-menu" aria-expanded="false">
            <span class="sr-only">Open menu</span>
            <x-site.icon name="menu" class="size-6" data-menu-icon="open" />
            <x-site.icon name="close" class="hidden size-6" data-menu-icon="close" />
        </button>
    </div>

    <nav id="mobile-menu" class="hidden max-h-[calc(100vh-4.5rem)] overflow-y-auto border-t border-stone-200 bg-white lg:hidden" aria-label="Mobile">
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

            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" class="{{ $mobileLink(request()->routeIs($link['active'])) }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ route('contact') }}" class="btn btn-primary mt-2">Contact us</a>
        </div>
    </nav>
</header>
