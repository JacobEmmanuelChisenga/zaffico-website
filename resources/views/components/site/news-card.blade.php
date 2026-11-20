@props(['post'])

<article class="card group relative flex flex-col">
    <div class="aspect-[16/10] overflow-hidden">
        @if ($post->cover_image)
            <img src="{{ Storage::url($post->cover_image) }}" alt="" loading="lazy"
                class="size-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="image-placeholder size-full"></div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-6">
        <p class="flex items-center gap-2 text-xs font-medium text-stone-500">
            <x-site.icon name="calendar" class="size-4 text-brand-gold-600" />
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>
        </p>

        <h3 class="mt-3 text-lg leading-snug font-semibold">
            <a href="{{ route('news.show', $post->slug) }}" class="after:absolute after:inset-0 hover:text-brand-green">
                {{ $post->title }}
            </a>
        </h3>

        @if ($post->excerpt)
            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-stone-600">{{ $post->excerpt }}</p>
        @endif

        <span class="link-arrow mt-auto pt-5">
            Read more <x-site.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
        </span>
    </div>
</article>
