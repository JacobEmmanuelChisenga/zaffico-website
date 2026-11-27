@props([
    'overlay' => false,
])

@php
    $contact = config('zaffico.contact');
@endphp

<div @class([
    'text-xs text-white/80',
    'relative z-50 bg-brand-green-900' => ! $overlay,
    'fixed inset-x-0 top-0 z-50 bg-brand-green-900/75 backdrop-blur-sm' => $overlay,
])>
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

        <div class="hidden sm:block">
            <x-site.social-links class="gap-4" />
        </div>
    </div>
</div>
