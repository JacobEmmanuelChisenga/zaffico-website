@props([
    'section',
    'index' => 0,
])

@php
    $hasImage = (bool) $section->imageUrl();
    $imageRight = $index % 2 === 1;
    $number = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
@endphp

<article id="{{ $section->slug }}"
    class="scroll-mt-28 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200/90 transition-shadow duration-300 hover:shadow-md lg:rounded-3xl"
    data-reveal>
    @if ($hasImage)
        <div class="grid items-stretch lg:grid-cols-2">
            <figure @class([
                'relative aspect-[16/10] overflow-hidden bg-stone-100 lg:aspect-auto lg:min-h-[18rem]',
                'lg:order-2' => $imageRight,
            ])>
                <img src="{{ $section->imageUrl() }}" alt=""
                    class="size-full object-cover transition duration-700 hover:scale-[1.02]" loading="lazy" decoding="async">
                <span class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-brand-gold via-brand-green to-brand-gold" aria-hidden="true"></span>
            </figure>

            <div @class([
                'flex flex-col justify-center p-6 sm:p-8 lg:p-10',
                'lg:order-1' => $imageRight,
            ])>
                <p class="text-xs font-semibold tracking-[0.2em] text-brand-gold uppercase">{{ $number }}</p>
                <h2 class="mt-2 font-display text-2xl font-semibold tracking-tight text-stone-900 sm:text-[1.65rem]">
                    {{ $section->title }}
                </h2>
                @if (filled($section->excerpt))
                    <p class="mt-3 text-base font-medium leading-relaxed text-brand-green-800">{{ $section->excerpt }}</p>
                @endif
                <div @class(['content-prose', 'mt-5' => filled($section->excerpt), 'mt-4' => ! filled($section->excerpt)])>
                    {!! $section->body !!}
                </div>
            </div>
        </div>
    @else
        <div class="p-6 sm:p-8 lg:p-10">
            <p class="text-xs font-semibold tracking-[0.2em] text-brand-gold uppercase">{{ $number }}</p>
            <h2 class="mt-2 font-display text-2xl font-semibold tracking-tight text-stone-900 sm:text-[1.65rem]">
                {{ $section->title }}
            </h2>
            @if (filled($section->excerpt))
                <p class="mt-3 text-base font-medium leading-relaxed text-brand-green-800">{{ $section->excerpt }}</p>
            @endif
            <div @class(['content-prose', 'mt-5' => filled($section->excerpt), 'mt-4' => ! filled($section->excerpt)])>
                {!! $section->body !!}
            </div>
        </div>
    @endif
</article>