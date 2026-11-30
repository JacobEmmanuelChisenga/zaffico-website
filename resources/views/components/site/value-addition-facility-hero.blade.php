@props(['facility'])

@php
    $statusClass = match ($facility['status_tone'] ?? 'operating') {
        'construction' => 'bg-brand-gold-50 text-brand-gold-800 ring-brand-gold-200',
        default => 'bg-white/15 text-white ring-white/25',
    };
    $heroImage = $facility['hero_image'] ?? $facility['image'] ?? null;
    $stats = $facility['stats'] ?? [];
@endphp

<section class="relative border-b border-stone-200 bg-stone-50" aria-label="Facility highlights" data-reveal>
    <div class="container-site py-10 sm:py-12 lg:py-14">
        <div class="overflow-hidden rounded-3xl bg-brand-green shadow-xl ring-1 ring-brand-green-900/10">
            <div class="grid lg:grid-cols-12">
                @if ($heroImage)
                    <figure class="relative min-h-[14rem] lg:col-span-5 lg:min-h-[22rem]">
                        <img src="{{ asset($heroImage) }}" alt="{{ $facility['image_alt'] ?? $facility['title'] }}"
                            class="absolute inset-0 size-full object-cover" loading="eager" decoding="async">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-brand-green-950/90 via-brand-green-900/40 to-brand-green-900/20 lg:bg-gradient-to-r lg:from-transparent lg:via-brand-green-900/30 lg:to-brand-green"></div>
                    </figure>
                @endif

                <div @class([
                    'flex flex-col justify-center px-6 py-8 sm:px-8 sm:py-10',
                    'lg:col-span-7 lg:px-10 lg:py-12' => $heroImage,
                    'lg:col-span-12 lg:px-10 lg:py-12' => ! $heroImage,
                ])>
                    <div class="flex flex-wrap items-center gap-3">
                        <span @class([
                            'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold tracking-wide uppercase ring-1',
                            $statusClass,
                        ])>
                            {{ $facility['status'] }}
                        </span>
                        @if (! empty($facility['location']))
                            <span class="inline-flex items-center gap-1.5 text-sm text-white/80">
                                <x-site.icon name="map-pin" class="size-4 text-brand-gold" />
                                {{ $facility['location'] }}
                            </span>
                        @endif
                    </div>

                    @if (! empty($facility['excerpt']))
                        <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/90 sm:text-lg">
                            {{ $facility['excerpt'] }}
                        </p>
                    @endif

                    @if (! empty($facility['location_detail']))
                        <p class="mt-3 text-sm text-brand-gold-200/90">{{ $facility['location_detail'] }}</p>
                    @endif
                </div>
            </div>

            @if ($stats !== [])
                <div class="border-t border-white/10 bg-brand-green-900/50 px-6 py-6 sm:px-8 lg:px-10">
                    <ul class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
                        @foreach ($stats as $stat)
                            <li class="flex items-start gap-3 rounded-2xl bg-white/10 p-4 ring-1 ring-white/10 backdrop-blur-sm" data-reveal="scale">
                                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-gold text-brand-green-900 shadow-sm">
                                    <x-site.icon :name="$stat['icon']" class="size-5" />
                                </span>
                                <div class="min-w-0">
                                    <p class="font-display text-lg font-semibold tracking-tight text-white sm:text-xl">
                                        {{ $stat['value'] }}
                                    </p>
                                    <p class="mt-0.5 text-xs leading-snug text-white/75">{{ $stat['label'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</section>