@props([
    'section',
])

@php
    use Illuminate\Support\Str;

    $imageUrl = $section->imageUrl() ?? asset('images/brand/zaffico-icon-gold.png');

    preg_match_all('/<p[^>]*>(.*?)<\/p>/is', $section->body ?? '', $paragraphMatches);
    $paragraphs = collect($paragraphMatches[1] ?? [])
        ->map(fn (string $paragraph) => trim(strip_tags($paragraph)))
        ->filter();

    $lead = filled($section->excerpt)
        ? $section->excerpt
        : ($paragraphs->first() ?? '');

    $detailSource = filled($section->excerpt)
        ? $paragraphs->implode(' ')
        : $paragraphs->skip(1)->implode(' ');

    $teaserLimit = 180;
    $detailText = $detailSource !== ''
        ? Str::limit($detailSource, $teaserLimit)
        : '';

    $hasMore = filled($section->body)
        && (
            Str::length($detailSource) > $teaserLimit
            || $paragraphs->count() > (filled($section->excerpt) ? 1 : 2)
        );
@endphp

<article id="{{ $section->slug }}"
    class="group card scroll-mt-28 flex h-full flex-col overflow-hidden transition-shadow duration-200 hover:shadow-lg"
    data-reveal="scale">
    <figure class="relative aspect-[16/10] overflow-hidden bg-stone-100">
        <img src="{{ $imageUrl }}" alt="" width="640" height="400" loading="lazy" decoding="async"
            class="size-full object-cover transition duration-500 group-hover:scale-[1.02]">
        <span
            class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-brand-gold via-brand-green to-brand-gold"
            aria-hidden="true"></span>
    </figure>

    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <h2 class="text-lg font-semibold tracking-tight text-stone-900">
            {{ $section->title }}
        </h2>

        @if ($lead)
            <p class="mt-2 text-sm font-semibold leading-snug text-brand-green">
                {{ $lead }}
            </p>
        @endif

        @if ($detailText)
            <p class="mt-3 text-sm leading-relaxed text-stone-600">
                {{ $detailText }}
            </p>
        @endif

        @if ($hasMore)
            <details class="group/details mt-auto border-t border-stone-100 pt-4">
                <summary
                    class="link-arrow cursor-pointer list-none marker:content-none [&::-webkit-details-marker]:hidden">
                    <span>Read more</span>
                    <x-site.icon name="arrow-right"
                        class="size-4 transition-transform group-open/details:translate-x-1" />
                </summary>
                <div class="content-prose mt-4 max-w-none text-sm text-stone-600">
                    {!! $section->body !!}
                </div>
            </details>
        @endif
    </div>
</article>