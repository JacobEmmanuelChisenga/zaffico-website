@php
    $heroImages = config('zaffico.hero_images', []);
@endphp

<section class="home-hero relative isolate overflow-hidden bg-brand-green-900" data-hero-slideshow>
    <div class="absolute inset-0" aria-hidden="true">
        @foreach ($heroImages as $index => $slide)
            <img src="{{ asset($slide['src']) }}" alt=""
                @class([
                    'absolute inset-0 size-full object-cover transition-opacity duration-[1.4s] ease-in-out',
                    'opacity-100 z-[1]' => $index === 0,
                    'opacity-0 z-0' => $index !== 0,
                ])
                style="object-position: {{ $slide['object_position'] ?? 'center' }}"
                data-caption-title="{{ $slide['caption_title'] ?? '' }}"
                data-caption="{{ $slide['caption'] ?? $slide['alt'] }}"
                width="1920" height="1080" decoding="async" data-hero-slide aria-hidden="true"
                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                @if ($index === 0) fetchpriority="high" @endif>
        @endforeach
    </div>

    {{-- Scrim keeps text readable; right side stays open so photography stays visible. --}}
    <div class="absolute inset-0 z-[2] bg-linear-to-r from-brand-green-900/88 from-0% via-brand-green-900/35 via-38% to-transparent to-72%"
        aria-hidden="true"></div>
    <div class="absolute inset-0 z-[2] bg-linear-to-t from-brand-green-900/55 via-transparent to-transparent lg:from-45%"
        aria-hidden="true"></div>

    <div class="container-site relative z-[3]">
        <div
            class="flex min-h-[64vh] flex-col justify-center py-14 sm:min-h-[70vh] sm:py-16 lg:min-h-[min(82vh,46rem)] lg:py-20">
            <div class="home-hero__content max-w-xl border-l-4 border-brand-gold pl-6 sm:max-w-2xl sm:pl-8 sm:pr-6 sm:py-6 lg:bg-brand-green-900/55 lg:backdrop-blur-[2px] lg:pr-10"
                data-reveal="fade" data-hero-caption aria-live="polite">
                @if (! empty($heroImages[0]['caption_title']))
                    <h1 data-hero-caption-title
                        class="text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl lg:leading-tight">
                        {{ $heroImages[0]['caption_title'] }}
                    </h1>
                @endif
                <p data-hero-caption-text
                    @class([
                        'max-w-xl text-base leading-relaxed text-white/92 sm:text-lg',
                        'mt-4' => ! empty($heroImages[0]['caption_title']),
                    ])>
                    {{ $heroImages[0]['caption'] ?? $heroImages[0]['alt'] ?? '' }}
                </p>
            </div>

            @if (count($heroImages) > 1)
                <div class="mt-8 flex items-center gap-3 lg:mt-10" role="group" aria-label="Hero slideshow">
                    @foreach ($heroImages as $index => $slide)
                        <button type="button" data-hero-dot
                            class="group flex items-center gap-2 rounded-full py-1 pr-3 pl-1 text-left transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold"
                            aria-label="Show slide {{ $index + 1 }}: {{ $slide['alt'] }}"
                            @if ($index === 0) aria-current="true" @endif>
                            <span data-hero-dot-marker
                                @class([
                                    'block size-2 rounded-full transition-colors group-hover:bg-white',
                                    'bg-white' => $index === 0,
                                    'bg-white/35' => $index !== 0,
                                ])></span>
                            <span class="sr-only">{{ $slide['alt'] }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</section>

<section class="border-b border-stone-200 bg-white shadow-sm">
    <div class="container-site">
        <ul class="grid grid-cols-2 gap-px bg-stone-200 sm:grid-cols-3 lg:grid-cols-5">
            @foreach (config('zaffico.hero_highlights') as $item)
                @php
                    $url = route($item['route']).($item['anchor'] ? '#'.$item['anchor'] : '');
                @endphp
                <li class="bg-white">
                    <a href="{{ $url }}"
                        class="group flex h-full min-h-[6.5rem] flex-col items-center justify-center gap-2 px-3 py-5 text-center transition-colors hover:bg-brand-green-50">
                        <x-site.icon :name="$item['icon']" class="size-6 text-brand-green transition-colors group-hover:text-brand-gold" />
                        <span class="text-[0.7rem] leading-snug font-semibold tracking-wide text-stone-700 uppercase group-hover:text-brand-green sm:text-xs">
                            {{ $item['label'] }}
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>