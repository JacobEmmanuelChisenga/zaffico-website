<x-layouts.site title="Gallery"
    :description="'Photo albums from '.config('zaffico.legal_name').' plantations, processing plants, products and corporate activities.'">
    <x-site.page-header title="Gallery"
        lead="Industrial forestry, value addition and community work across Zambia." />

    <section class="section" data-reveal>
        <div class="container-site">
            @if ($albums->isEmpty())
                <div class="mx-auto max-w-2xl text-center">
                    <div class="image-placeholder mx-auto size-24 rounded-full"></div>
                    <h2 class="mt-6 text-2xl font-semibold">Photo albums are being prepared</h2>
                    <p class="mt-3 text-stone-600">Gallery collections will appear here once they are published.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary mt-8">Back to home</a>
                </div>
            @else
                <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
                    @foreach ($albums as $album)
                        <li>
                            <x-site.gallery-album-card :album="$album" />
                        </li>
                    @endforeach
                </ul>

                @if ($albums->hasPages())
                    <div class="mt-16 border-t border-stone-200 pt-10">
                        {{ $albums->links('vendor.pagination.zaffico') }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-layouts.site>