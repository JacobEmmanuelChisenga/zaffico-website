@php
    $contact = config('zaffico.contact');
    $phoneHref = preg_replace('/\s+/', '', $contact['phone']);
    $addressHtml = collect($contact['address'])->map(fn ($line) => e($line))->implode('<br>');
    $mapUrl = $contact['map_embed_url'] ?? '';
@endphp

<x-layouts.site title="Contact us"
    :description="'Phone, email, office hours and head office location for '.config('zaffico.legal_name').'.'">
    <x-site.page-header title="Contact us"
        :lead="'Reach '.config('zaffico.legal_name').' at our Ndola head office for product, partnership and corporate enquiries.'" />

    <section class="section pt-8 sm:pt-10">
        <div class="container-site">
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                <li class="flex h-full flex-col rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                    <div class="flex size-11 items-center justify-center rounded-xl bg-brand-green-50 text-brand-green">
                        <x-site.icon name="map-pin" class="size-5" />
                    </div>
                    <h2 class="mt-5 text-lg font-semibold text-stone-900">Visit us</h2>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-stone-600">{!! $addressHtml !!}</p>
                    @if (filled($contact['map_link'] ?? null))
                        <a href="{{ $contact['map_link'] }}" target="_blank" rel="noopener"
                            class="link-arrow mt-4 text-sm">
                            Open in Google Maps
                        </a>
                    @endif
                </li>

                <li class="flex h-full flex-col rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                    <div class="flex size-11 items-center justify-center rounded-xl bg-brand-green-50 text-brand-green">
                        <x-site.icon name="phone" class="size-5" />
                    </div>
                    <h2 class="mt-5 text-lg font-semibold text-stone-900">Call us</h2>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-stone-600">
                        Speak to our switchboard during office hours.
                    </p>
                    <a href="tel:{{ $phoneHref }}" class="mt-4 text-base font-semibold text-brand-green hover:underline">
                        {{ $contact['phone'] }}
                    </a>
                </li>

                <li class="flex h-full flex-col rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                    <div class="flex size-11 items-center justify-center rounded-xl bg-brand-green-50 text-brand-green">
                        <x-site.icon name="mail" class="size-5" />
                    </div>
                    <h2 class="mt-5 text-lg font-semibold text-stone-900">Email us</h2>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-stone-600">
                        General enquiries and requests for corporate information.
                    </p>
                    <a href="mailto:{{ $contact['email'] }}" class="mt-4 break-all text-base font-semibold text-brand-green hover:underline">
                        {{ $contact['email'] }}
                    </a>
                </li>

                <li class="flex h-full flex-col rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
                    <div class="flex size-11 items-center justify-center rounded-xl bg-brand-green-50 text-brand-green">
                        <x-site.icon name="clock" class="size-5" />
                    </div>
                    <h2 class="mt-5 text-lg font-semibold text-stone-900">Office hours</h2>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-stone-600">
                        {{ $contact['hours'] }}
                    </p>
                    <p class="mt-4 text-xs text-stone-500">Public holidays observed.</p>
                </li>
            </ul>
        </div>
    </section>

    @if (filled($mapUrl))
        <section class="border-t border-stone-200 bg-stone-50" aria-labelledby="contact-map-heading">
            <div class="container-site py-12 sm:py-16">
                <h2 id="contact-map-heading" class="sr-only">Head office map</h2>
                <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
                    <iframe title="Map showing {{ config('zaffico.legal_name') }} head office near Dola Hill, Ndola"
                        src="{{ $mapUrl }}"
                        class="aspect-[16/10] w-full border-0 sm:aspect-[21/9]"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
                </div>
            </div>
        </section>
    @endif

    <section class="section border-t border-stone-200 bg-brand-gold-50">
        <div class="container-site max-w-3xl text-center">
            <p class="eyebrow">More ways to connect</p>
            <h2 class="mt-2 text-2xl font-semibold text-stone-900 sm:text-3xl">Follow us and shop online</h2>
            <p class="mx-auto mt-4 max-w-xl text-lg leading-relaxed text-stone-600">
                Product orders and account services are handled on our dedicated e-commerce site.
                For shareholder documents, see
                <a href="{{ route('corporate-announcements') }}" class="font-semibold text-brand-green hover:underline">{{ config('zaffico.corporate_announcements_title') }}</a>.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <x-site.social-links class="justify-center gap-4 text-brand-green" />
            </div>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ config('zaffico.buy_online_url') }}" target="_blank" rel="noopener" class="btn btn-primary">
                    Buy online
                    <x-site.icon name="arrow-right" class="size-4" />
                </a>
                <a href="{{ route('news.index') }}" class="btn btn-outline">Latest news</a>
            </div>
        </div>
    </section>
</x-layouts.site>