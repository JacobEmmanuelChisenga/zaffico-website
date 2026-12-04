@php
    $categoryIntros = [
        'policy' => 'Corporate policies and procedures published for stakeholders.',
        'brochure' => 'Strategic plans, corporate profiles and overview publications.',
        'other' => 'AGM and EGM notices, circulars and other shareholder communications.',
    ];
@endphp

@php($pageTitle = config('zaffico.corporate_announcements_title'))
<x-layouts.site :title="$pageTitle"
    :description="'Corporate policies, strategic plans and official publications from '.config('zaffico.legal_name').'.'">
    <x-site.page-header :title="$pageTitle"
        :lead="'Policies, strategic plans and meeting notices. Annual reports and financial statements are on Investor relations.'" />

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
        <section class="border-b border-stone-200 bg-stone-50">
            <div class="container-site max-w-3xl py-8 sm:py-10">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm text-stone-600">
                            <span class="font-semibold tabular-nums text-brand-green">{{ $totalDocuments }}</span>
                            published {{ Str::plural('document', $totalDocuments) }}.
                            Files appear here after approval.
                        </p>
                        <a href="{{ route('contact') }}" class="link-arrow mt-3 text-sm">Contact corporate services</a>
                    </div>
                    <a href="{{ route('investors.index') }}" class="link-arrow shrink-0 text-sm font-semibold">
                        Investor relations
                        <x-site.icon name="arrow-right" class="size-4" />
                    </a>
                </div>

                <nav aria-label="Document categories" class="mt-8 flex flex-wrap gap-2">
                    @foreach ($categories as $category)
                        <a
                            href="#{{ $category->value }}"
                            class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-stone-700 ring-1 ring-stone-200 transition hover:bg-brand-green-50 hover:text-brand-green hover:ring-brand-green/30"
                        >
                            {{ $category->getLabel() }}
                            <span class="rounded-full bg-brand-green-50 px-1.5 py-px text-[10px] font-bold text-brand-green tabular-nums">
                                {{ $grouped->get($category->value)->count() }}
                            </span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </section>

        <section class="section !py-10 sm:!py-12">
            <div class="container-site max-w-3xl space-y-12 sm:space-y-14">
                @foreach ($categories as $category)
                    @php($documents = $grouped->get($category->value))

                    <div id="{{ $category->value }}" class="scroll-mt-28">
                        <header>
                            <p class="eyebrow">{{ $category->getLabel() }}</p>
                            @if ($intro = $categoryIntros[$category->value] ?? null)
                                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-stone-600">{{ $intro }}</p>
                            @endif
                        </header>

                        <ul class="mt-5 space-y-2.5 sm:mt-6">
                            @foreach ($documents as $document)
                                <li>
                                    <x-site.document-card :document="$document" layout="list" :compact="true" />
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="border-t border-stone-200 bg-brand-green-50/60 py-10 sm:py-12">
            <div class="container-site max-w-2xl text-center">
                <p class="text-sm text-stone-600">
                    Annual reports, financial statements and trading updates are published under
                    <a href="{{ route('investors.index') }}" class="font-semibold text-brand-green hover:underline">Investor relations</a>.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('investors.index') }}" class="btn btn-primary text-sm">Investor relations</a>
                    <a href="{{ route('news.index') }}" class="btn btn-outline text-sm">Latest news</a>
                </div>
            </div>
        </section>
    @endif
</x-layouts.site>