@props([
    'section' => null,
])

@php
    $config = config('zaffico.value_addition');
    $growth = $config['growth_plans'];

    $highlights = collect();
    if ($section?->body) {
        preg_match_all('/<li[^>]*>(.*?)<\/li>/is', $section->body, $listMatches);
        $highlights = collect($listMatches[1] ?? [])
            ->map(fn (string $item) => trim(strip_tags($item)))
            ->filter()
            ->take(3);
    }
@endphp

<section class="border-t border-stone-200/80 bg-stone-50 py-14 sm:py-16 lg:py-20" aria-labelledby="value-strategic-heading"
    data-reveal>
    <div class="container-site">
        <div class="mx-auto max-w-3xl text-center">
            <p class="eyebrow">Looking ahead</p>
            <span class="mx-auto mt-3 block h-0.5 w-12 bg-brand-gold" aria-hidden="true"></span>
            <h2 class="section-title mt-3 text-stone-900">
                Investments &amp; growth plans
            </h2>
            <p class="mt-3 text-base leading-relaxed text-stone-600">
                Capital projects and plantation expansion that deepen value addition across Zambia.
            </p>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-2 lg:gap-8 xl:mt-12" data-va-strategic-grid data-reveal-stagger>
            <article id="strategic-investments"
                class="scroll-mt-28 flex flex-col rounded-3xl bg-brand-green-900 p-8 text-white shadow-lg sm:p-10"
                data-va-strategic-card data-reveal="fade-left">
                <p id="value-strategic-heading"
                    class="flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-white underline underline-offset-4 decoration-white/90">
                    <x-site.icon name="chart" class="size-5 text-brand-gold" />
                    {{ $section?->title ?? 'Strategic investments' }}
                </p>
                @if ($section?->excerpt)
                    <p class="mt-4 text-sm leading-relaxed text-white/85 sm:text-base">{{ $section->excerpt }}</p>
                @endif

                @if ($highlights->isNotEmpty())
                    <ul class="mt-8 space-y-5 border-t border-white/15 pt-8">
                        @foreach ($highlights as $item)
                            <li class="flex gap-4">
                                <span
                                    class="mt-0.5 grid size-8 shrink-0 place-items-center rounded-full bg-brand-gold/20 text-brand-gold">
                                    <x-site.icon name="check" class="size-4" />
                                </span>
                                <p class="min-w-0 text-sm leading-relaxed text-white/90 sm:text-base">{{ $item }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if (filled($section?->body) && strlen(strip_tags($section->body)) > 400)
                    <details class="group mt-8 border-t border-white/15 pt-6">
                        <summary
                            class="link-arrow cursor-pointer list-none text-brand-gold marker:content-none [&::-webkit-details-marker]:hidden">
                            <span class="text-white/90">Read more</span>
                            <x-site.icon name="arrow-right"
                                class="size-4 transition-transform group-open:translate-x-1" />
                        </summary>
                        <div class="content-prose mt-4 max-w-none text-sm text-white/85 [&_h3]:text-white [&_strong]:text-white">
                            {!! $section->body !!}
                        </div>
                    </details>
                @endif
            </article>

            <article class="flex flex-col overflow-hidden rounded-3xl bg-white shadow-md ring-1 ring-stone-200/90"
                data-va-growth-card data-reveal="fade-right">
                <figure class="relative aspect-[21/9] overflow-hidden bg-stone-100 sm:aspect-[2/1]">
                    <img src="{{ asset($growth['image']) }}" alt="Nursery seedlings for plantation expansion"
                        width="960" height="480" loading="lazy" decoding="async" class="size-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-green-900/50 to-transparent"
                        aria-hidden="true"></div>
                </figure>

                <div class="flex flex-1 flex-col p-8 sm:p-10">
                    <p class="flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-brand-green">
                        <x-site.icon name="seedling" class="size-5" />
                        {{ $growth['title'] }}
                    </p>

                    <ul class="mt-6 space-y-4">
                        @foreach ($growth['items'] as $item)
                            <li class="flex gap-4 rounded-2xl bg-brand-green-50/80 px-4 py-4 ring-1 ring-brand-green-100">
                                <x-site.icon name="check" class="mt-0.5 size-5 shrink-0 text-brand-gold" />
                                <span class="text-sm leading-relaxed text-stone-700 sm:text-base">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </article>
        </div>
    </div>
</section>