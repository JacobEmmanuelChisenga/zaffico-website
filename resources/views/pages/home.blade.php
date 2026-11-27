<x-layouts.site>
    <x-site.home-hero />

    <x-site.home-about />

    <x-site.home-value-addition />

    {{-- What we do --}}
    <section class="section border-t border-stone-200 bg-linear-to-b from-brand-green-50 to-white" data-reveal>
        <div class="container-site">
            <div class="mx-auto max-w-3xl text-center lg:mx-0 lg:max-w-2xl lg:text-left">
                <p class="eyebrow">{{ config('zaffico.home_activities.eyebrow') }}</p>
                <h2 class="section-title">{{ config('zaffico.home_activities.title') }}</h2>
                <p class="mt-4 text-lg leading-relaxed text-stone-600">{{ config('zaffico.home_activities.lead') }}</p>
            </div>

            <ul class="mt-10 grid items-stretch gap-6 sm:mt-12 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
                @foreach (config('zaffico.activities') as $activity)
                    <li class="flex">
                        <x-site.activity-card :activity="$activity" />
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Latest news --}}
    <section class="section" data-reveal>
        <div class="container-site">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">News</p>
                    <h2 class="section-title">Latest from {{ config('zaffico.name') }}</h2>
                </div>
                <a href="{{ route('news.index') }}" class="btn btn-outline">All news</a>
            </div>

            @if ($latestNews->isNotEmpty())
                <ul class="mt-10 grid items-stretch gap-8 sm:mt-12 md:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
                    @foreach ($latestNews as $post)
                        <li class="flex">
                            <x-site.news-card :post="$post" />
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-10 rounded-2xl border border-dashed border-stone-300 p-10 text-center text-stone-500 sm:mt-12">
                    News articles will appear here soon.
                </p>
            @endif
        </div>
    </section>

    {{-- Gallery teaser --}}
    @if ($albums->isNotEmpty())
        <section class="section border-t border-stone-200 bg-stone-50" data-reveal>
            <div class="container-site">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">Gallery</p>
                        <h2 class="section-title">Our work in pictures</h2>
                    </div>
                    <a href="{{ route('gallery.index') }}" class="btn btn-outline">View gallery</a>
                </div>

                <ul class="mt-10 grid gap-6 sm:mt-12 sm:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
                    @foreach ($albums as $album)
                        <li>
                            <x-site.gallery-album-card :album="$album" />
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Contact call to action --}}
    <section class="border-t border-stone-200 bg-brand-gold-50" data-reveal="fade">
        <div class="container-site flex flex-col gap-8 py-14 sm:py-16 lg:flex-row lg:items-center lg:justify-between lg:py-20">
            <div class="max-w-2xl">
                <p class="eyebrow">Get in touch</p>
                <h2 class="mt-2 text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">Have a question or want to work with us?</h2>
                <p class="mt-4 text-lg leading-relaxed text-stone-600">Our team is happy to help with enquiries about our products, services and partnerships.</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="btn btn-primary">
                    Contact us
                    <x-site.icon name="arrow-right" class="size-4" />
                </a>
                <a href="tel:{{ preg_replace('/\s+/', '', config('zaffico.contact.phone')) }}" class="btn btn-outline">
                    <x-site.icon name="phone" class="size-4" />
                    {{ config('zaffico.contact.phone') }}
                </a>
            </div>
        </div>
    </section>
</x-layouts.site>