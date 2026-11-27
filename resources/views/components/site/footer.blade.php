@php
    $contact = config('zaffico.contact');
    $footerPlantations = \App\Models\Plantation::published()->ordered()->get(['title', 'slug']);
    $aboutLinks = [
        'Careers' => route('careers.index'),
        'Background' => route('about.background'),
        'Corporate Governance' => route('governance.index'),
        'Corporate Values' => route('about').'#philosophy',
        'CSR' => route('csr.index'),
        'Health and Safety' => route('about').'#health-and-safety',
    ];
@endphp

<footer class="bg-brand-green-900 text-sm text-white/75">
    <div class="container-site grid gap-12 py-16 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8">
        <div class="sm:col-span-2 lg:col-span-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-4">
                <img src="{{ asset('images/brand/zaffico-icon-gold.png') }}" alt="" loading="lazy" decoding="async" class="size-16 shrink-0">
                <span>
                    <span class="block max-w-56 font-display text-base leading-snug font-bold tracking-wide text-white">
                        {{ config('zaffico.legal_name') }}
                    </span>
                    <span class="mt-1 block font-display text-sm text-brand-gold italic">{{ config('zaffico.tagline') }}</span>
                </span>
            </a>

            <dl class="mt-8 space-y-4 leading-relaxed">
                <div>
                    <dt class="font-semibold text-white">Vision</dt>
                    <dd class="mt-1">&ldquo;{{ config('zaffico.vision') }}&rdquo;</dd>
                </div>
                <div>
                    <dt class="font-semibold text-white">Mission</dt>
                    <dd class="mt-1">&ldquo;{{ config('zaffico.mission') }}&rdquo;</dd>
                </div>
            </dl>

            <x-site.social-links circled class="mt-8 gap-3" />
        </div>

        <div class="lg:col-span-2">
            <h2 class="font-display text-base font-semibold text-white">About us</h2>
            <ul class="mt-5 space-y-3">
                @foreach ($aboutLinks as $label => $url)
                    <li><a href="{{ $url }}" class="hover:text-brand-gold">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h2 class="font-display text-base font-semibold text-white">
                <a href="{{ route('plantations.index') }}" class="hover:text-white">Plantations</a>
            </h2>
            <ul class="mt-5 columns-2 gap-x-6">
                @forelse ($footerPlantations as $plantation)
                    <li class="mb-3 break-inside-avoid">
                        <a href="{{ route('plantations.show', $plantation->slug) }}" class="hover:text-white">
                            {{ $plantation->title }}
                        </a>
                    </li>
                @empty
                    <li class="mb-3 text-white/50">Pages coming soon</li>
                @endforelse
            </ul>
        </div>

        <div class="sm:col-span-2 lg:col-span-3">
            <h2 class="font-display text-base font-semibold text-white">Contact</h2>
            <ul class="mt-5 space-y-4">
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

    <div class="bg-black/20">
        <div class="container-site py-6 text-xs text-white/60">
            <p>&copy; {{ now()->year }} {{ config('zaffico.legal_name') }}. All Rights Reserved.</p>
        </div>
    </div>
</footer>
