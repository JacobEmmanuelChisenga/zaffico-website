@props([
    /** @var list<array{short_name: string, name: string, percent: int, detail?: string, color: string}> */
    'holdings',
])

@php
    use App\Support\ShareholdingChartGradient;

    $gradient = ShareholdingChartGradient::conic($holdings);
    $chartId = 'shareholding-chart-'.substr(md5(json_encode($holdings)), 0, 8);
@endphp

<div
    {{ $attributes->class('grid gap-10 lg:grid-cols-[minmax(0,280px)_1fr] lg:items-center lg:gap-14') }}
    data-shareholding-chart
>
    <script type="application/json" data-shareholding-data>@json(collect($holdings)->map(fn ($h) => ['color' => $h['color'], 'percent' => (int) $h['percent']])->values())</script>

    <figure class="mx-auto w-full max-w-xs" aria-labelledby="{{ $chartId }}-caption">
        <div class="relative mx-auto aspect-square w-full max-w-[280px]">
            <div
                data-shareholding-donut
                class="shareholding-donut absolute inset-0 origin-center rounded-full shadow-inner will-change-transform"
                style="background: {{ $gradient }}"
                role="img"
                aria-label="Shareholding pie chart"
            ></div>
            <div
                class="absolute inset-[18%] flex flex-col items-center justify-center rounded-full bg-white text-center ring-1 ring-stone-100"
                data-shareholding-center
            >
                <span class="text-xs font-semibold tracking-wide text-stone-500 uppercase">Total</span>
                <p class="font-display text-4xl font-semibold text-brand-green tabular-nums" data-count-up data-count-target="100" data-count-suffix="%">
                    <span data-count-display>0%</span>
                </p>
                <span class="mt-1 px-4 text-xs leading-snug text-stone-600">Issued share capital</span>
            </div>
        </div>
        <figcaption id="{{ $chartId }}-caption" class="sr-only">
            Shareholding:
            @foreach ($holdings as $holding)
                {{ $holding['name'] }} {{ $holding['percent'] }} per cent.@if (! $loop->last) @endif
            @endforeach
        </figcaption>
    </figure>

    <ol class="space-y-4" data-reveal-stagger>
        @foreach ($holdings as $holding)
            <li class="rounded-2xl bg-white p-5 ring-1 ring-stone-200" data-reveal="fade">
                <div class="flex items-start gap-4">
                    @if (! empty($holding['logo_url']))
                        <img
                            src="{{ $holding['logo_url'] }}"
                            alt=""
                            width="48"
                            height="48"
                            loading="lazy"
                            decoding="async"
                            class="size-12 shrink-0 object-contain"
                        />
                    @else
                        <span
                            data-shareholding-legend-dot
                            class="mt-1 size-3 shrink-0 rounded-full ring-2 ring-white"
                            style="background-color: {{ $holding['color'] }}; --shareholding-dot-delay: {{ $loop->index * 80 }}ms"
                            aria-hidden="true"
                        ></span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                            <p class="font-semibold text-stone-900">{{ $holding['name'] }}</p>
                            <p
                                class="font-display text-2xl font-semibold text-brand-green tabular-nums"
                                data-count-up
                                data-count-target="{{ $holding['percent'] }}"
                                data-count-suffix="%"
                                data-count-delay="{{ $loop->index + 1 }}"
                            >
                                <span data-count-display>0%</span>
                            </p>
                        </div>
                        @if (! empty($holding['detail']))
                            <p class="mt-1 text-sm leading-relaxed text-stone-600">{{ $holding['detail'] }}</p>
                        @endif
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-stone-100" aria-hidden="true">
                            <div
                                data-shareholding-bar
                                data-percent="{{ $holding['percent'] }}"
                                class="h-full rounded-full"
                                style="width: {{ $holding['percent'] }}%; background-color: {{ $holding['color'] }}"
                            ></div>
                        </div>
                    </div>
                </div>
            </li>
        @endforeach
    </ol>
</div>