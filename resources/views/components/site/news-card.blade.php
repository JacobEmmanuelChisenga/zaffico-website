@props(['post'])

<article class="card group relative flex h-full flex-col" data-reveal="scale">
    <div class="aspect-[16/10] shrink-0 overflow-hidden">
        @if ($post->isDocumentCover())
            <div class="flex size-full flex-col items-center justify-center gap-2 bg-linear-to-br from-brand-green-50 to-stone-100 px-6 text-center ring-1 ring-stone-200/80 ring-inset">
                <span class="flex size-16 items-center justify-center rounded-2xl bg-white text-brand-green shadow-sm ring-1 ring-stone-200">
                    <x-site.icon name="document" class="size-9 text-brand-gold-600" />
                </span>
                <span class="text-xs font-semibold tracking-widest text-brand-green uppercase">Notice &amp; documents</span>
            </div>
        @elseif ($post->cover_image)
            <img src="{{ $post->coverImageUrl() }}" alt="" loading="lazy" decoding="async"
                class="size-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="image-placeholder size-full"></div>
        @endif
    </div>

    <div class="flex min-h-0 flex-1 flex-col p-6">
        <p class="flex items-center gap-2 text-xs font-medium text-stone-500">
            <x-site.icon name="calendar" class="size-4 text-brand-gold-600" />
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>
        </p>

        <h3 class="mt-3 line-clamp-3 min-h-[4.5rem] text-lg leading-snug font-semibold">
            <a href="{{ route('news.show', $post->slug) }}" class="after:absolute after:inset-0 hover:text-brand-green">
                {{ $post->title }}
            </a>
        </h3>

        <p class="mt-2 line-clamp-3 min-h-[4.5rem] text-sm leading-relaxed text-stone-600">
            {{ $post->excerpt ?: 'Read the full announcement on '.config('zaffico.legal_name').'.' }}
        </p>

        <span class="link-arrow mt-auto pt-5">
            Read more <x-site.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-1" />
        </span>
    </div>
</article>