@php
    $pageTitle = $facility['title'];
    $description = $facility['excerpt'] ?? config('zaffico.value_addition.summary');
    $headerLead = collect([
        $facility['excerpt'] ?? null,
        $facility['location_detail'] ?? null,
    ])->filter()->implode(' · ');
@endphp

<x-layouts.site :title="$pageTitle" :description="$description">
    <x-site.page-header :title="$pageTitle"
        :breadcrumbs="['Value addition' => route('value-addition.index')]"
        :lead="$headerLead ?: null" />

    <x-site.value-addition-facility-stats :facility="$facility" />

    <section class="section pt-8 sm:pt-10">
        <div class="container-site">
            <div class="mb-10 lg:hidden">
                <label for="value-addition-jump" class="text-sm font-semibold text-stone-900">Jump to facility</label>
                <select id="value-addition-jump"
                    class="mt-2 w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-800 shadow-sm focus:border-brand-green focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                    onchange="if (this.value) window.location = this.value">
                    <option value="">Select a facility</option>
                    @foreach ($facilities as $item)
                        <option value="{{ route('value-addition.show', $item['slug']) }}" @selected($item['slug'] === $facility['slug'])>
                            {{ $item['nav_label'] ?? $item['title'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid gap-12 lg:grid-cols-12 lg:gap-10 xl:gap-14">
                <article class="min-w-0 lg:col-span-8 lg:order-1">
                    @if (! empty($facility['location']))
                        <p class="flex items-center gap-2 text-sm font-medium text-stone-500">
                            <x-site.icon name="map-pin" class="size-4 shrink-0 text-brand-green" />
                            {{ $facility['location'] }}
                        </p>
                    @endif

                    @if ($sections->isEmpty())
                        <p class="mt-8 text-lg text-stone-600">
                            Detailed content for this facility is being prepared. Please check back soon.
                        </p>
                    @else
                        <div class="mt-8 space-y-14 sm:space-y-16">
                            @foreach ($sections as $section)
                                <section id="{{ $section->slug }}" class="scroll-mt-28">
                                    <h2 class="font-display text-2xl font-semibold text-stone-900">
                                        {{ $section->title }}
                                    </h2>

                                    @if (filled($section->excerpt))
                                        <p class="mt-4 rounded-2xl border border-brand-green/15 bg-brand-green-50/80 px-6 py-5 text-lg leading-relaxed text-stone-800">
                                            {{ $section->excerpt }}
                                        </p>
                                    @endif

                                    @if ($section->imageUrl())
                                        <figure @class(['overflow-hidden rounded-2xl bg-stone-100 ring-1 ring-stone-200/80', 'mt-8' => filled($section->excerpt), 'mt-6' => ! filled($section->excerpt)])>
                                            <img src="{{ $section->imageUrl() }}" alt=""
                                                class="aspect-[16/10] w-full object-cover" loading="lazy" decoding="async">
                                        </figure>
                                    @endif

                                    <div @class([
                                        'content-prose',
                                        'mt-8' => filled($section->excerpt) || $section->imageUrl(),
                                        'mt-6' => ! filled($section->excerpt) && ! $section->imageUrl(),
                                    ])>
                                        {!! $section->body !!}
                                    </div>
                                </section>
                            @endforeach
                        </div>
                    @endif
                </article>

                <aside class="lg:col-span-4 lg:order-2">
                    <x-site.value-addition-nav :facilities="$facilities" :current="$facility" />
                </aside>
            </div>
        </div>
    </section>
</x-layouts.site>