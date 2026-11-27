<x-layouts.site title="Value addition"
    :description="config('zaffico.value_addition.summary')">

    @if ($sections->isEmpty())
        <x-site.page-header title="Value addition"
            lead="{{ config('zaffico.value_addition.lead') }}" />
        <section class="section">
            <div class="container-site max-w-2xl">
                <p class="text-lg text-stone-600">Value addition content is being prepared. Please check back soon.</p>
            </div>
        </section>
    @else
        @php
            $topics = $sections->where('slug', '!=', 'strategic-investments');
            $strategic = $sections->firstWhere('slug', 'strategic-investments');
        @endphp

        <x-site.page-header title="Value addition"
            :lead="config('zaffico.value_addition.lead')" />

        <div class="overflow-x-hidden bg-stone-50">
            <x-site.value-addition-glance />

            <section class="border-t border-stone-200/80 bg-white py-14 sm:py-16 lg:py-20"
                aria-labelledby="value-addition-topics-title" data-reveal>
                <div class="container-site">
                    <div class="max-w-2xl">
                        <p class="eyebrow">What we produce</p>
                        <span class="mt-3 block h-0.5 w-12 bg-brand-gold" aria-hidden="true"></span>
                        <h2 id="value-addition-topics-title" class="section-title text-stone-900">
                            Products &amp; services
                        </h2>
                        <p class="mt-3 text-base leading-relaxed text-stone-600">
                            Treated poles, preserved timber and milling—from fencing and construction through
                            transmission lines and industrial processing.
                        </p>
                    </div>

                    <div class="mt-8 lg:hidden">
                        <label for="value-addition-jump" class="text-sm font-semibold text-stone-900">Jump to topic</label>
                        <select id="value-addition-jump"
                            class="mt-2 w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-800 shadow-sm focus:border-brand-green focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                            onchange="if (this.value) window.location = this.value">
                            <option value="">Select a topic</option>
                            @foreach ($sections as $section)
                                <option value="#{{ $section->slug }}">{{ $section->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-10 grid gap-6 sm:grid-cols-2 sm:gap-8 xl:grid-cols-3" data-reveal-stagger>
                        @foreach ($topics as $section)
                            <x-site.value-addition-topic-cell :section="$section" />
                        @endforeach
                    </div>
                </div>
            </section>

            <x-site.value-addition-strategic :section="$strategic" />
            <x-site.value-addition-closing />
        </div>
    @endif
</x-layouts.site>