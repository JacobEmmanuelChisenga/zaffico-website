<x-layouts.site>
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-linear-to-br from-brand-green-900 via-brand-green-800 to-brand-green text-white">
        <div class="container-site relative grid items-center gap-12 py-20 sm:py-28 lg:grid-cols-12 lg:py-32">
            <div class="lg:col-span-7">
                <p class="text-sm font-semibold tracking-widest text-brand-gold uppercase">{{ config('zaffico.legal_name') }}</p>
                <h1 class="mt-5 text-4xl leading-tight font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    {{ config('zaffico.tagline') }}
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-white/80">{{ config('zaffico.intro') }}</p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('about') }}" class="btn btn-gold">
                        About ZAFFICO <x-site.icon name="arrow-right" class="size-4" />
                    </a>
                    <a href="{{ route('news.index') }}" class="btn btn-outline-light">Latest news</a>
                </div>
            </div>

            <div class="relative hidden lg:col-span-5 lg:block" aria-hidden="true">
                <div class="mx-auto aspect-square max-w-md rounded-full border border-white/10 p-10">
                    <div class="grid size-full place-items-center rounded-full border border-brand-gold/30 bg-white/5">
                        <img src="{{ asset('images/brand/zaffico-icon-gold.png') }}" alt="" class="w-3/4">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- About summary --}}
    <section class="section">
        <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
            <div class="relative">
                @if ($aboutImage = $albums->first()?->cover_image)
                    <img src="{{ Storage::url($aboutImage) }}" alt="" class="aspect-[4/3] w-full rounded-3xl object-cover">
                @else
                    <div class="image-placeholder aspect-[4/3] w-full rounded-3xl"></div>
                @endif
                <div class="absolute -bottom-6 -left-6 -z-10 hidden size-40 rounded-3xl bg-brand-gold-100 sm:block"></div>
            </div>

            <div>
                <p class="eyebrow">About us</p>
                <h2 class="section-title">Sustainable forestry at the heart of Zambia's timber industry</h2>
                <p class="mt-6 text-lg leading-relaxed">{{ config('zaffico.about') }}</p>
                <a href="{{ route('about') }}" class="link-arrow mt-8">
                    Learn more about us <x-site.icon name="arrow-right" class="size-4" />
                </a>
            </div>
        </div>
    </section>

    {{-- What we do --}}
    <section class="section bg-brand-green-50">
        <div class="container-site">
            <div class="max-w-2xl">
                <p class="eyebrow">What we do</p>
                <h2 class="section-title">From seedling to finished product</h2>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (config('zaffico.activities') as $activity)
                    <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-brand-green-100">
                        <div class="grid size-14 place-items-center rounded-2xl bg-brand-green text-brand-gold">
                            <x-site.icon :name="$activity['icon']" class="size-7" />
                        </div>
                        <h3 class="mt-6 text-lg font-semibold">{{ $activity['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-stone-600">{{ $activity['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Latest news --}}
    <section class="section">
        <div class="container-site">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">News</p>
                    <h2 class="section-title">Latest from ZAFFICO</h2>
                </div>
                <a href="{{ route('news.index') }}" class="btn btn-outline">All news</a>
            </div>

            @if ($latestNews->isNotEmpty())
                <div class="mt-12 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestNews as $post)
                        <x-site.news-card :post="$post" />
                    @endforeach
                </div>
            @else
                <p class="mt-12 rounded-2xl border border-dashed border-stone-300 p-10 text-center text-stone-500">
                    News articles will appear here soon.
                </p>
            @endif
        </div>
    </section>

    {{-- Gallery teaser --}}
    @if ($albums->isNotEmpty())
        <section class="section bg-stone-50">
            <div class="container-site">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">Gallery</p>
                        <h2 class="section-title">Our work in pictures</h2>
                    </div>
                    <a href="{{ route('gallery.index') }}" class="btn btn-outline">View gallery</a>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($albums as $album)
                        <a href="{{ route('gallery.show', $album->slug) }}" class="group relative block aspect-[4/3] overflow-hidden rounded-2xl">
                            <img src="{{ Storage::url($album->cover_image) }}" alt="" loading="lazy"
                                class="size-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-linear-to-t from-brand-green-900/90 via-brand-green-900/20 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-6">
                                <h3 class="text-lg font-semibold text-white">{{ $album->title }}</h3>
                                <p class="mt-1 flex items-center gap-1.5 text-sm text-white/75">
                                    <x-site.icon name="photo" class="size-4" />
                                    {{ $album->items_count }} {{ Str::plural('item', $album->items_count) }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Contact call to action --}}
    <section class="bg-brand-gold-50">
        <div class="container-site flex flex-col gap-8 py-16 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-semibold tracking-tight">Have a question or want to work with us?</h2>
                <p class="mt-3 text-lg text-stone-600">Our team is happy to help with enquiries about our products, services and partnerships.</p>
            </div>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('contact') }}" class="btn btn-primary">Contact us <x-site.icon name="arrow-right" class="size-4" /></a>
                <a href="tel:{{ preg_replace('/\s+/', '', config('zaffico.contact.phone')) }}" class="btn btn-outline">
                    <x-site.icon name="phone" class="size-4" /> {{ config('zaffico.contact.phone') }}
                </a>
            </div>
        </div>
    </section>
</x-layouts.site>
