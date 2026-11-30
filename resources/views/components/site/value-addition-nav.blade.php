@props([
    'facilities',
    'current' => null,
])

@php
    $headingId = 'value-addition-nav-heading';
    $currentSlug = is_array($current) ? ($current['slug'] ?? null) : null;
@endphp

<nav aria-labelledby="{{ $headingId }}" {{ $attributes->class(['value-addition-nav']) }}>
    <div class="rounded-2xl border border-stone-200 bg-white p-2 shadow-sm lg:sticky lg:top-24">
        <div class="border-b border-stone-100 px-4 py-3">
            <p id="{{ $headingId }}" class="font-display text-sm font-semibold tracking-wide text-stone-900 uppercase">
                Facilities
            </p>
            <a href="{{ route('value-addition.index') }}" class="mt-1 inline-flex text-xs font-medium text-brand-green hover:text-brand-green-700">
                All value addition
            </a>
        </div>

        <ul class="space-y-0.5 p-2">
            @foreach ($facilities as $item)
                @php
                    $active = $currentSlug !== null && $item['slug'] === $currentSlug;
                    $label = $item['nav_label'] ?? $item['title'];
                    $icon = $item['icon'] ?? 'briefcase';
                @endphp
                <li>
                    <a href="{{ route('value-addition.show', $item['slug']) }}"
                        @class([
                            'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                            'bg-brand-green text-white shadow-sm' => $active,
                            'text-stone-700 hover:bg-brand-green-50 hover:text-brand-green-900' => ! $active,
                        ])
                        @if ($active) aria-current="page" @endif>
                        <x-site.icon :name="$icon"
                            @class([
                                'size-4 shrink-0',
                                'text-brand-gold' => $active,
                                'text-brand-green' => ! $active,
                            ]) />
                        <span class="min-w-0 flex-1 leading-snug">{{ $label }}</span>
                        @unless ($active)
                            <x-site.icon name="arrow-right"
                                class="size-3.5 shrink-0 text-brand-green opacity-0 transition-opacity group-hover:opacity-100" />
                        @endunless
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</nav>