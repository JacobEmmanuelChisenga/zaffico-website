<x-layouts.site :title="$plantation->title"
    :description="$plantation->excerpt ?: 'Details about '.$plantation->title.' managed by '.config('zaffico.legal_name').'.'">
    <x-site.page-header :title="$plantation->title"
        :breadcrumbs="['Plantations' => route('plantations.index')]"
        :lead="$plantation->location" />

    <section class="section pt-8 sm:pt-10">
        <div class="container-site">
            <div class="mb-10 lg:hidden">
                <label for="plantation-jump" class="text-sm font-semibold text-stone-900">Jump to plantation</label>
                <select id="plantation-jump"
                    class="mt-2 w-full rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm text-stone-800 shadow-sm focus:border-brand-green focus:outline-none focus:ring-2 focus:ring-brand-green/20"
                    onchange="if (this.value) window.location = this.value">
                    <option value="">Select a plantation group</option>
                    @foreach ($plantations as $item)
                        <option value="{{ route('plantations.show', $item->slug) }}" @selected($item->is($plantation))>
                            {{ $item->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid gap-12 lg:grid-cols-12 lg:gap-10 xl:gap-14">
                <article class="min-w-0 lg:col-span-8 xl:col-span-8 lg:order-1">
                    @if ($plantation->excerpt)
                        <p class="rounded-2xl border border-brand-green/15 bg-brand-green-50/80 px-6 py-5 text-lg leading-relaxed text-stone-800">
                            {{ $plantation->excerpt }}
                        </p>
                    @endif

                    <div @class(['content-prose', 'mt-10' => filled($plantation->excerpt)])>
                        {!! $plantation->body !!}
                    </div>
                </article>

                <aside class="lg:col-span-4 xl:col-span-4 lg:order-2">
                    <x-site.plantation-nav :plantations="$plantations" :current="$plantation" />
                </aside>
            </div>
        </div>
    </section>
</x-layouts.site>