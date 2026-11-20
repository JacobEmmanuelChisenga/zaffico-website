@php
    $links = [
        ['label' => 'Home', 'route' => 'home', 'active' => 'home'],
        ['label' => 'About', 'route' => 'about', 'active' => 'about'],
        ['label' => 'News', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Gallery', 'route' => 'gallery.index', 'active' => 'gallery.*'],
        ['label' => 'Team', 'route' => 'team', 'active' => 'team'],
        ['label' => 'Downloads', 'route' => 'downloads', 'active' => 'downloads'],
    ];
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
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                    @class([
                        'rounded-full px-4 py-2 text-sm font-medium transition-colors',
                        'bg-brand-green-50 text-brand-green' => request()->routeIs($link['active']),
                        'text-stone-600 hover:text-brand-green' => ! request()->routeIs($link['active']),
                    ])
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

    <nav id="mobile-menu" class="hidden border-t border-stone-200 bg-white lg:hidden" aria-label="Mobile">
        <div class="container-site flex flex-col gap-1 py-4">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                    @class([
                        'rounded-xl px-4 py-3 text-base font-medium',
                        'bg-brand-green-50 text-brand-green' => request()->routeIs($link['active']),
                        'text-stone-700 hover:bg-stone-50' => ! request()->routeIs($link['active']),
                    ])>
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ route('contact') }}" class="btn btn-primary mt-2">Contact us</a>
        </div>
    </nav>
</header>
