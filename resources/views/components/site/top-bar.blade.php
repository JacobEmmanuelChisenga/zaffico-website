@php
    $contact = config('zaffico.contact');
    $social = array_filter(config('zaffico.social'));
@endphp

<div class="bg-brand-green-900 text-xs text-white/80">
    <div class="container-site flex h-10 items-center justify-between gap-6">
        <ul class="flex items-center gap-5 sm:gap-7">
            <li>
                <a href="tel:{{ preg_replace('/\s+/', '', $contact['phone']) }}" class="flex items-center gap-2 hover:text-white">
                    <x-site.icon name="phone" class="size-4 text-brand-gold" />
                    {{ $contact['phone'] }}
                </a>
            </li>
            <li>
                <a href="mailto:{{ $contact['email'] }}" class="flex items-center gap-2 hover:text-white">
                    <x-site.icon name="mail" class="size-4 text-brand-gold" />
                    <span class="hidden min-[420px]:inline">{{ $contact['email'] }}</span>
                    <span class="min-[420px]:hidden">Email us</span>
                </a>
            </li>
            <li class="hidden items-center gap-2 md:flex">
                <x-site.icon name="map-pin" class="size-4 text-brand-gold" />
                {{ collect($contact['address'])->take(2)->implode(', ') }}
            </li>
        </ul>

        @if ($social)
            <ul class="hidden items-center gap-4 sm:flex">
                @foreach ($social as $network => $url)
                    <li>
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="capitalize hover:text-brand-gold">
                            {{ $network === 'x' ? 'X' : $network }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
