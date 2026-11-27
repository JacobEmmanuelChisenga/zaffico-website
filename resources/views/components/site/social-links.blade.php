@props(['circled' => false])

@php
    $labels = ['facebook' => 'Facebook', 'x' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'youtube' => 'YouTube'];
    $social = array_filter(config('zaffico.social'));
@endphp

@if ($social)
    <ul {{ $attributes->merge(['class' => 'flex items-center']) }}>
        @foreach ($social as $network => $url)
            <li>
                <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ config('zaffico.name') }} on {{ $labels[$network] ?? $network }}"
                    @class([
                        'grid place-items-center transition-colors',
                        'size-9 rounded-full border border-white/25 hover:border-brand-gold hover:text-brand-gold' => $circled,
                        'hover:text-brand-gold' => ! $circled,
                    ])>
                    <x-site.icon :name="$network" class="size-4" />
                </a>
            </li>
        @endforeach
    </ul>
@endif
