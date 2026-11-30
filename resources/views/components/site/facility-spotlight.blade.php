@props(['facility'])

@php
    if (! empty($facility['slug'])) {
        $href = route('value-addition.show', $facility['slug']);
    } elseif (! empty($facility['route'])) {
        $href = route($facility['route'], $facility['route_params'] ?? []);
        if (! empty($facility['anchor'])) {
            $href .= '#'.$facility['anchor'];
        }
    } else {
        $href = route('value-addition.index');
    }
    $statusClass = match ($facility['status_tone'] ?? 'operating') {
        'construction' => 'bg-brand-gold-50 text-brand-gold-700 ring-brand-gold-100',
        default => 'bg-brand-green-50 text-brand-green-800 ring-brand-green-100',
    };
@endphp

<article class="card group relative flex h-full flex-col overflow-hidden" data-reveal="scale">
    <div class="relative aspect-[16/10] overflow-hidden bg-stone-100">
        <img src="{{ asset($facility['image']) }}" alt="{{ $facility['image_alt'] ?? $facility['title'] }}" loading="lazy" decoding="async"
            class="size-full object-cover transition duration-500 group-hover:scale-[1.03]">
        <span @class([
            'absolute top-4 left-4 inline-flex items-center justify-center rounded-full px-3 py-1.5 text-xs font-semibold leading-none tracking-wide whitespace-nowrap ring-1',
            $statusClass,
        ])>
            {{ $facility['status'] }}
        </span>
    </div>

    <div class="flex flex-1 flex-col p-6">
        <h3 class="text-lg font-semibold text-stone-900">{{ $facility['title'] }}</h3>
        <p class="mt-2 flex-1 text-sm leading-relaxed text-stone-600">{{ $facility['text'] }}</p>
        <span class="link-arrow relative z-20 mt-5">
            Read more
            <x-site.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
        </span>
    </div>

    <a href="{{ $href }}" class="absolute inset-0 z-10 rounded-2xl" aria-label="Learn about {{ $facility['title'] }}"></a>
</article>