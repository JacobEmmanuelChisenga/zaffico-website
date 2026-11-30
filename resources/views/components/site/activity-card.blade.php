@props(['activity'])

@php
    $href = null;
    if (isset($activity['route'])) {
        $href = route($activity['route'], $activity['slug'] ?? []);
        if (! empty($activity['anchor'])) {
            $href .= '#'.$activity['anchor'];
        }
    }
@endphp

<article class="group relative flex h-full w-full flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand-green-100 transition hover:-translate-y-0.5 hover:shadow-md"
    data-reveal="scale">
    <div class="aspect-[4/3] overflow-hidden">
        @if (! empty($activity['image']))
            <img src="{{ asset($activity['image']) }}" alt="" loading="lazy" decoding="async"
                class="size-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="image-placeholder size-full"></div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-lg font-semibold text-stone-900">{{ $activity['title'] }}</h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-stone-600">{{ $activity['text'] }}</p>

        @if ($href)
            <span class="link-arrow relative z-20 mt-6 pt-2">
                Explore <x-site.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
            </span>
        @endif
    </div>

    @if ($href)
        <a href="{{ $href }}" class="absolute inset-0 z-10 rounded-2xl" aria-label="Explore {{ $activity['title'] }}"></a>
    @endif
</article>