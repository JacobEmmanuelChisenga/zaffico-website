@php
    $pageTitle = config('zaffico.investor.title');
@endphp

<x-layouts.site :title="$pageTitle"
    :description="'Investor relations for '.config('zaffico.legal_name').' — downloads and reports for shareholders.'">
    <x-site.page-header :title="$pageTitle"
        :lead="config('zaffico.investor.lead')" />

    <section class="border-b border-stone-200 bg-white">
        <div class="container-site py-8 sm:py-10">
            <ul class="grid gap-px overflow-hidden rounded-2xl bg-stone-200 ring-1 ring-stone-200 sm:grid-cols-3">
                <li class="bg-white p-5 sm:p-6">
                    <p class="text-xs font-semibold tracking-wide text-stone-500 uppercase">Listing</p>
                    <p class="mt-2 font-medium text-stone-900">{{ $investor['exchange'] }}</p>
                    <p class="mt-1 text-sm text-stone-600">Since {{ $investor['listed_since'] }}</p>
                </li>
                <li class="bg-white p-5 sm:p-6">
                    <p class="text-xs font-semibold tracking-wide text-stone-500 uppercase">Downloads</p>
                    <p class="mt-2 font-display text-3xl font-semibold tracking-tight text-brand-green">{{ $totalDocuments }}</p>
                    <p class="mt-1 text-sm text-stone-600">Reports and statements</p>
                </li>
                <li class="bg-white p-5 sm:p-6">
                    <p class="text-xs font-semibold tracking-wide text-stone-500 uppercase">Investor enquiries</p>
                    <a href="mailto:{{ $investor['investor_contact_email'] }}" class="mt-2 block text-sm font-semibold text-brand-green hover:underline">
                        {{ $investor['investor_contact_email'] }}
                    </a>
                </li>
            </ul>
        </div>
    </section>

    @if ($totalDocuments === 0)
        <section class="section">
            <div class="container-site max-w-2xl text-center">
                <div class="image-placeholder mx-auto size-24 rounded-full"></div>
                <h2 class="mt-6 text-2xl font-semibold">Downloads and reports are being prepared</h2>
                <p class="mt-3 text-stone-600">Annual reports and financial statements will appear here as they are approved for publication.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary mt-8">Contact corporate services</a>
            </div>
        </section>
    @else
        <nav class="sticky top-[4.5rem] z-30 border-b border-stone-200 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/90"
            aria-label="Investor document sections">
            <div class="container-site flex flex-col gap-3 py-3 sm:py-4">
                @foreach ($sections as $section)
                    @if ($section['documents']->isEmpty())
                        @continue
                    @endif

                    @if (! empty($section['subsections']))
                        <div class="flex min-w-0 flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">
                            <a href="#{{ $section['id'] }}"
                                class="inline-flex shrink-0 items-center gap-2 self-start rounded-full border border-brand-green/20 bg-brand-green-50 px-4 py-2 text-xs font-semibold text-brand-green transition hover:bg-brand-green-100">
                                {{ $section['title'] }}
                                <span class="rounded-full bg-white/80 px-2 py-0.5 text-[10px] font-bold tabular-nums">
                                    {{ $section['documents']->count() }}
                                </span>
                            </a>
                            <div class="flex gap-2 overflow-x-auto pb-0.5 sm:flex-wrap">
                                @foreach ($section['subsections'] as $subsection)
                                    @if ($subsection['documents']->isNotEmpty())
                                        <a href="#{{ $subsection['id'] }}"
                                            class="inline-flex shrink-0 items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2 text-xs font-semibold text-stone-700 transition hover:border-brand-green/30 hover:bg-brand-green-50 hover:text-brand-green">
                                            {{ $subsection['title'] }}
                                            <span class="rounded-full bg-brand-green/10 px-2 py-0.5 text-[10px] font-bold text-brand-green tabular-nums">
                                                {{ $subsection['documents']->count() }}
                                            </span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="#{{ $section['id'] }}"
                            class="inline-flex shrink-0 items-center gap-2 self-start rounded-full border border-stone-200 bg-white px-4 py-2 text-xs font-semibold text-stone-700 transition hover:border-brand-green/30 hover:bg-brand-green-50 hover:text-brand-green">
                            {{ $section['title'] }}
                            <span class="rounded-full bg-brand-green/10 px-2 py-0.5 text-[10px] font-bold text-brand-green tabular-nums">
                                {{ $section['documents']->count() }}
                            </span>
                        </a>
                    @endif
                @endforeach
            </div>
        </nav>

        @foreach ($sections as $section)
            @if ($section['documents']->isNotEmpty())
                <section id="{{ $section['id'] }}" @class([
                    'scroll-mt-36 border-t border-stone-200 py-12 sm:py-14 lg:py-16',
                    $loop->odd ? 'bg-stone-50' : 'bg-white',
                ])>
                    <div class="container-site">
                        <header class="max-w-2xl">
                            <p class="eyebrow">Investor information</p>
                            <span class="mt-3 block h-0.5 w-12 bg-brand-gold" aria-hidden="true"></span>
                            <h2 class="section-title text-stone-900">{{ $section['title'] }}</h2>
                            @if (! empty($section['lead']))
                                <p class="mt-3 text-base leading-relaxed text-stone-600">{{ $section['lead'] }}</p>
                            @endif
                        </header>

                        @if (! empty($section['subsections']))
                            <div class="mt-10 space-y-14 sm:mt-12">
                                @foreach ($section['subsections'] as $subsection)
                                    @if ($subsection['documents']->isNotEmpty())
                                        <div id="{{ $subsection['id'] }}" class="scroll-mt-36 max-w-4xl">
                                            <h3 class="text-xl font-semibold text-stone-900 sm:text-2xl">{{ $subsection['title'] }}</h3>
                                            @if (! empty($subsection['lead']))
                                                <p class="mt-2 text-sm leading-relaxed text-stone-600 sm:text-base">{{ $subsection['lead'] }}</p>
                                            @endif
                                            <ul class="mt-6 space-y-3">
                                                @foreach ($subsection['documents'] as $document)
                                                    <li>
                                                        <x-site.document-card :document="$document" layout="list" />
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <ul class="mt-8 max-w-4xl space-y-3 sm:mt-10">
                                @foreach ($section['documents'] as $document)
                                    <li>
                                        <x-site.document-card :document="$document" layout="list" />
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </section>
            @endif
        @endforeach

        <section class="section border-t border-stone-200 bg-brand-gold-50">
            <div class="container-site max-w-3xl text-center">
                <h2 class="text-2xl font-semibold text-stone-900 sm:text-3xl">AGM notices and corporate publications</h2>
                <p class="mx-auto mt-4 max-w-xl text-lg leading-relaxed text-stone-600">
                    Meeting notices and circulars are published on {{ config('zaffico.corporate_announcements_title') }}.
                    Policies and strategic plans are there too.
                </p>
                <a href="{{ route('corporate-announcements') }}" class="btn btn-primary mt-8">
                    {{ config('zaffico.corporate_announcements_title') }}
                </a>
            </div>
        </section>
    @endif
</x-layouts.site>