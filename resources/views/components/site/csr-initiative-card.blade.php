@props(['initiative'])

@php
    $detailUrl = $initiative->hasDetailPage()
        ? route('csr.show', $initiative->slug)
        : null;
    $newsUrl = $initiative->relatedNewsUrl();
@endphp

<article {{ $attributes->class(['flex h-full flex-col overflow-hidden rounded-2xl bg-white ring-1 ring-stone-200']) }}>
    @if ($initiative->imageUrl())
        <img
            src="{{ $initiative->imageUrl() }}"
            alt=""
            width="640"
            height="360"
            loading="lazy"
            decoding="async"
            class="aspect-[16/9] w-full object-cover"
        >
    @else
        <div class="grid aspect-[16/9] place-items-center bg-brand-green-50 text-brand-green">
            <x-site.icon name="users" class="size-12 opacity-80" />
        </div>
    @endif

    <div class="flex flex-1 flex-col p-6">
        @if ($initiative->theme)
            <p class="eyebrow mb-0 text-xs">{{ $initiative->theme }}</p>
        @endif
        <h2 class="mt-2 text-lg font-semibold text-stone-900">{{ $initiative->title }}</h2>
        @if ($initiative->subtitle)
            <p class="mt-1 text-sm font-medium text-brand-green">{{ $initiative->subtitle }}</p>
        @endif
        <p class="mt-3 flex-1 text-sm leading-relaxed text-stone-600">{{ $initiative->summary }}</p>

        <div class="mt-5 flex flex-wrap gap-4">
            @if ($detailUrl)
                <a href="{{ $detailUrl }}" class="link-arrow text-sm font-semibold">
                    Programme profile
                    <x-site.icon name="arrow-right" class="size-4" />
                </a>
            @endif
            @if ($newsUrl)
                <a href="{{ $newsUrl }}" class="link-arrow text-sm font-semibold text-stone-700">
                    Related news
                    <x-site.icon name="arrow-right" class="size-4" />
                </a>
            @endif
        </div>
    </div>
</article>