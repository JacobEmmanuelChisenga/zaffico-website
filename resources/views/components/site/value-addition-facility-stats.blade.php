@props(['facility'])

@php
    $stats = $facility['stats'] ?? [];
@endphp

@if ($stats !== [])
    <section class="border-b border-stone-200 bg-white py-8 sm:py-10" aria-label="Key figures">
        <div class="container-site">
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                @foreach ($stats as $stat)
                    <li class="border-l-2 border-brand-gold pl-4">
                        <p class="font-display text-xl font-semibold tracking-tight text-brand-green sm:text-2xl">
                            {{ $stat['value'] }}
                        </p>
                        <p class="mt-1 text-sm leading-snug text-stone-600">{{ $stat['label'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif