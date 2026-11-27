<x-layouts.site title="Our plantations"
    :description="'Explore '.config('zaffico.legal_name').' industrial forest plantations across Zambia.'">
    <x-site.page-header title="Our plantations"
        :lead="'Industrial forest plantations managed by '.config('zaffico.legal_name').'.'" />

    <section class="section" data-reveal>
        <div class="container-site">
            @if ($plantations->isEmpty())
                <p class="max-w-2xl text-lg text-stone-600">
                    Plantation pages are being prepared. Please check back soon.
                </p>
            @else
                <p class="max-w-3xl text-lg text-stone-600">
                    ZAFFICO manages plantation groups across Zambia. Select a location to read about its area,
                    species mix, nurseries, and operations.
                </p>

                <ul class="mt-12 grid gap-6 sm:grid-cols-2 xl:grid-cols-3" data-reveal-stagger>
                    @foreach ($plantations as $plantation)
                        <li>
                            <a href="{{ route('plantations.show', $plantation->slug) }}"
                                class="card group flex h-full flex-col p-6 transition-transform duration-200 hover:-translate-y-0.5"
                                data-reveal="scale">
                                <div class="flex size-12 items-center justify-center rounded-2xl bg-brand-green-50 text-brand-green ring-1 ring-brand-green/10 transition-colors group-hover:bg-brand-green group-hover:text-white">
                                    <x-site.icon name="tree" class="size-6" />
                                </div>

                                @if ($plantation->location)
                                    <p class="mt-5 text-xs font-semibold tracking-widest text-brand-gold-700 uppercase">
                                        {{ $plantation->location }}
                                    </p>
                                @endif

                                <h2 class="mt-2 font-display text-xl font-semibold text-stone-900 group-hover:text-brand-green">
                                    {{ $plantation->title }}
                                </h2>

                                @if ($plantation->excerpt)
                                    <p class="mt-3 flex-1 text-sm leading-relaxed text-stone-600 line-clamp-4">
                                        {{ $plantation->excerpt }}
                                    </p>
                                @endif

                                <span class="link-arrow mt-6">Read plantation profile</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</x-layouts.site>