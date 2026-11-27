@props([
    'plantations',
    'current' => null,
])

@php
    $headingId = 'plantation-nav-heading';
@endphp

<nav aria-labelledby="{{ $headingId }}" {{ $attributes->class(['plantation-nav']) }}>
    <div class="rounded-2xl border border-stone-200 bg-white p-2 shadow-sm lg:sticky lg:top-24">
        <div class="border-b border-stone-100 px-4 py-3">
            <p id="{{ $headingId }}" class="font-display text-sm font-semibold tracking-wide text-stone-900 uppercase">
                Plantation groups
            </p>
            <a href="{{ route('plantations.index') }}" class="mt-1 inline-flex text-xs font-medium text-brand-green hover:text-brand-green-700">
                View all overview
            </a>
        </div>

        <ul class="max-h-[min(70vh,32rem)] space-y-0.5 overflow-y-auto p-2">
            @foreach ($plantations as $item)
                @php
                    $active = $current && $current->is($item);
                    $label = str($item->title)->replace(' Plantations', '')->replace(' Plantation', '');
                @endphp
                <li>
                    <a href="{{ route('plantations.show', $item->slug) }}"
                        @class([
                            'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                            'bg-brand-green text-white shadow-sm' => $active,
                            'text-stone-700 hover:bg-brand-green-50 hover:text-brand-green-900' => ! $active,
                        ])
                        @if ($active) aria-current="page" @endif>
                        <x-site.icon name="tree"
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