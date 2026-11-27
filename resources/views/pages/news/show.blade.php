@php
    $description = $post->excerpt ?: Str::limit(strip_tags($post->body), 160);
@endphp

<x-layouts.site :title="$post->title" :description="$description">
    <x-slot:meta>
        <meta property="og:type" content="article">
        @if ($url = $post->coverImageUrl())
            <meta property="og:image" content="{{ $url }}">
        @endif
        <meta property="article:published_time" content="{{ $post->published_at->toAtomString() }}">
    </x-slot:meta>

    <x-site.page-header :title="$post->title" :breadcrumbs="['News' => route('news.index')]" />

    <article class="section">
        <div class="container-site">
            <div class="mx-auto max-w-3xl">
                <p class="flex items-center gap-2 text-sm font-medium text-stone-500">
                    <x-site.icon name="calendar" class="size-4 text-brand-gold-600" />
                    <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('j F Y') }}</time>
                </p>

                @if ($post->coverImageUrl())
                    <figure class="mt-8 overflow-hidden rounded-2xl ring-1 ring-stone-200">
                        <img src="{{ $post->coverImageUrl() }}" alt="" loading="eager" fetchpriority="high" decoding="async"
                            class="aspect-[16/10] size-full object-cover">
                    </figure>
                @elseif ($post->isDocumentCover())
                    <div class="mt-8 flex aspect-[16/10] flex-col items-center justify-center gap-3 overflow-hidden rounded-2xl bg-linear-to-br from-brand-green-50 to-stone-100 ring-1 ring-stone-200">
                        <span class="flex size-20 items-center justify-center rounded-2xl bg-white text-brand-green shadow-sm ring-1 ring-stone-200">
                            <x-site.icon name="document" class="size-11 text-brand-gold-600" />
                        </span>
                        <span class="text-sm font-semibold tracking-widest text-brand-green uppercase">Notice &amp; documents</span>
                    </div>
                @endif

                <div @class([
                    'content-prose',
                    'mt-10' => $post->coverImageUrl() || $post->isDocumentCover(),
                    'mt-8' => ! $post->coverImageUrl() && ! $post->isDocumentCover(),
                ])>
                    {!! $post->body !!}
                </div>

                <div class="mt-12 border-t border-stone-200 pt-8">
                    <a href="{{ route('news.index') }}" class="link-arrow">
                        <x-site.icon name="arrow-left" class="size-4" />
                        Back to news
                    </a>
                </div>
            </div>
        </div>
    </article>

    @if ($moreNews->isNotEmpty())
        <section class="section bg-stone-50">
            <div class="container-site">
                <p class="eyebrow">More news</p>
                <h2 class="section-title">Recent articles</h2>

                <ul class="mt-12 grid items-stretch gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($moreNews as $related)
                        <li class="flex">
                            <x-site.news-card :post="$related" />
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
</x-layouts.site>