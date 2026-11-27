<x-layouts.site :title="$initiative->title"
    :description="\Illuminate\Support\Str::limit(strip_tags($initiative->summary), 155)">
    <x-site.page-header :title="$initiative->title"
        :breadcrumbs="['Corporate social responsibility' => route('csr.index')]"
        :lead="$initiative->subtitle" />

    <section class="section pt-8 sm:pt-10" data-reveal>
        <div class="container-site max-w-3xl">
            @if ($initiative->theme)
                <p class="eyebrow">{{ $initiative->theme }}</p>
            @endif

            @if ($initiative->imageUrl())
                <img src="{{ $initiative->imageUrl() }}" alt="" width="1200" height="675" loading="eager" fetchpriority="high" decoding="async"
                    class="mt-6 aspect-[16/9] w-full rounded-3xl object-cover ring-1 ring-stone-200">
            @endif

            <p class="mt-8 text-lg leading-relaxed text-stone-700">{{ $initiative->summary }}</p>

            <div class="content-prose mt-8">
                {!! $initiative->body !!}
            </div>

            @if ($initiative->relatedNewsUrl())
                <a href="{{ $initiative->relatedNewsUrl() }}" class="btn btn-outline mt-10">
                    Read related news
                    <x-site.icon name="arrow-right" class="size-4" />
                </a>
            @endif

            <a href="{{ route('csr.index') }}" class="link-arrow mt-10 block text-sm">
                All CSR programmes
                <x-site.icon name="arrow-right" class="size-4" />
            </a>
        </div>
    </section>
</x-layouts.site>