@props(['album'])

<a href="{{ route('gallery.show', $album->slug) }}"
    class="card group relative block aspect-[4/3] overflow-hidden" data-reveal="scale">
    @if ($album->coverImageUrl())
        <img src="{{ $album->coverImageUrl() }}" alt="" loading="lazy" decoding="async"
            class="size-full object-cover transition-transform duration-500 group-hover:scale-105">
    @else
        <div class="image-placeholder size-full"></div>
    @endif

    <div class="absolute inset-0 bg-linear-to-t from-brand-green-900/90 via-brand-green-900/20 to-transparent"></div>

    <div class="absolute inset-x-0 bottom-0 p-6">
        <h2 class="text-lg font-semibold text-white">{{ $album->title }}</h2>
        <p class="mt-1 flex items-center gap-1.5 text-sm text-white/75">
            <x-site.icon name="photo" class="size-4" />
            {{ $album->items_count }} {{ Str::plural('item', $album->items_count) }}
        </p>
    </div>
</a>