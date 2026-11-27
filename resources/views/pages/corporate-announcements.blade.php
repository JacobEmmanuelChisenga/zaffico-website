@php
    $categoryIntros = [
        'annual_report' => 'Shareholder reports, abridged statements and trading disclosures.',
        'policy' => 'Corporate policies and procedures published for stakeholders.',
        'brochure' => 'Strategic plans, corporate profiles and overview publications.',
        'other' => 'Notices, circulars and other official communications.',
    ];
@endphp

@php($pageTitle = config('zaffico.corporate_announcements_title'))
<x-layouts.site :title="$pageTitle"
    :description="'Official publications, strategic plans and shareholder notices from '.config('zaffico.legal_name').'.'">
    <x-site.page-header :title="$pageTitle"
        :lead="'Annual reports, policies, strategic plans and shareholder notices published by '.config('zaffico.legal_name').'.'" />

    @if ($categories->isEmpty())
        <section class="section">
            <div class="container-site max-w-2xl text-center">
                <div class="image-placeholder mx-auto size-24 rounded-full"></div>
                <h2 class="mt-6 text-2xl font-semibold">{{ $pageTitle }} are being prepared</h2>
                <p class="mt-3 text-stone-600">Published notices and filings will appear here as they are approved.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary mt-8">Contact us</a>
            </div>
        </section>
    @else
        <div class="border-b border-stone-200 bg-stone-50">
            <div class="container-site space-y-5 py-6 sm:space-y-6 sm:py-8">
                <p class="max-w-3xl text-base leading-relaxed text-stone-600">
                    <span class="font-semibold text-brand-green">{{ $totalDocuments }}</span>
                    Published {{ Str::plural('document', $totalDocuments) }} below.
                    Files are added as they are approved for publication.
                    <span>Missing something?</span>
                    <a href="{{ route('contact') }}" class="link-arrow ms-2 inline-flex whitespace-nowrap sm:ms-2.5">Contact corporate services</a>
                </p>

                <nav aria-label="Document categories" class="flex flex-wrap gap-2.5 sm:gap-3">
                    @foreach ($categories as $category)
                        <a href="#{{ $category->value }}" class="btn btn-outline px-4 py-2.5 text-xs font-semibold">
                            <span>{{ $category->getLabel() }}</span>
                            <span
                                class="ms-2 rounded-full bg-brand-green-50 px-2 py-0.5 text-[10px] font-bold text-brand-green tabular-nums">
                                {{ $grouped->get($category->value)->count() }}
                            </span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </div>

        @foreach ($categories as $category)
            @php($documents = $grouped->get($category->value))

            <section id="{{ $category->value }}" @class([
                'scroll-mt-28 border-t border-stone-200 py-12 sm:py-16 lg:py-20',
                'bg-stone-50' => $loop->odd,
            ])>
                <div class="container-site">
                    <header class="max-w-2xl">
                        <h2 class="text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">{{ $category->getLabel() }}</h2>
                        @if ($intro = $categoryIntros[$category->value] ?? null)
                            <p class="mt-4 text-lg leading-relaxed text-stone-600">{{ $intro }}</p>
                        @endif
                    </header>

                    <ul class="mt-10 grid items-stretch gap-6 sm:mt-12 md:grid-cols-2 md:gap-8">
                        @foreach ($documents as $document)
                            <li class="flex min-w-0">
                                <x-site.document-card :document="$document" />
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endforeach

        <section class="section border-t border-stone-200 bg-brand-gold-50">
            <div class="container-site max-w-3xl text-center">
                <h2 class="text-2xl font-semibold text-stone-900 sm:text-3xl">Looking for LuSE filings or investor packs?</h2>
                <p class="mx-auto mt-4 max-w-xl text-lg leading-relaxed text-stone-600">
                    Additional investor materials may be available through the Lusaka Securities Exchange or by request from ZAFFICO Corporate Services.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('news.index') }}" class="btn btn-outline">Latest news</a>
                    <a href="{{ route('contact') }}" class="btn btn-primary">Contact us</a>
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>