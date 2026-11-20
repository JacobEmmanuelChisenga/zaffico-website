@php
    $contact = config('zaffico.contact');
    $social = array_filter(config('zaffico.social'));
@endphp

<footer class="bg-brand-green-900 text-white/75">
    <div class="container-site grid gap-12 py-16 sm:grid-cols-2 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <img src="{{ asset('images/brand/zaffico-icon-gold.png') }}" alt="" class="size-12">
                <span class="font-display text-2xl font-bold tracking-wide text-white">ZAFFICO</span>
            </a>
            <p class="mt-5 max-w-md text-sm leading-relaxed">{{ config('zaffico.summary') }}</p>

            @if ($social)
                <div class="mt-6 flex flex-wrap gap-3">
                    @foreach ($social as $network => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener"
                            class="rounded-full border border-white/20 px-4 py-1.5 text-xs font-medium capitalize hover:border-brand-gold hover:text-brand-gold">
                            {{ $network === 'x' ? 'X' : $network }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-3">
            <h2 class="font-display text-sm font-semibold tracking-widest text-brand-gold uppercase">Explore</h2>
            <ul class="mt-5 grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                <li><a href="{{ route('about') }}" class="hover:text-white">About us</a></li>
                <li><a href="{{ route('news.index') }}" class="hover:text-white">News</a></li>
                <li><a href="{{ route('gallery.index') }}" class="hover:text-white">Gallery</a></li>
                <li><a href="{{ route('team') }}" class="hover:text-white">Our team</a></li>
                <li><a href="{{ route('downloads') }}" class="hover:text-white">Downloads</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
            </ul>
        </div>

        <div class="sm:col-span-2 lg:col-span-4">
            <h2 class="font-display text-sm font-semibold tracking-widest text-brand-gold uppercase">Contact</h2>
            <ul class="mt-5 space-y-4 text-sm">
                <li class="flex gap-3">
                    <x-site.icon name="map-pin" class="mt-0.5 text-brand-gold" />
                    <span>{!! collect($contact['address'])->map(fn ($line) => e($line))->implode('<br>') !!}</span>
                </li>
                <li class="flex gap-3">
                    <x-site.icon name="phone" class="text-brand-gold" />
                    <a href="tel:{{ preg_replace('/\s+/', '', $contact['phone']) }}" class="hover:text-white">{{ $contact['phone'] }}</a>
                </li>
                <li class="flex gap-3">
                    <x-site.icon name="mail" class="text-brand-gold" />
                    <a href="mailto:{{ $contact['email'] }}" class="hover:text-white">{{ $contact['email'] }}</a>
                </li>
                <li class="flex gap-3">
                    <x-site.icon name="clock" class="text-brand-gold" />
                    <span>{{ $contact['hours'] }}</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-site flex flex-col gap-2 py-6 text-xs text-white/55 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ config('zaffico.legal_name') }}. All rights reserved.</p>
            <p>{{ config('zaffico.tagline') }}</p>
        </div>
    </div>
</footer>
