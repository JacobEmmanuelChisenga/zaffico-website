<x-layouts.site title="News"
    :description="'News and announcements from '.config('zaffico.legal_name').'.'">
    <x-site.page-header title="News"
        lead="Updates on plantations, processing, corporate announcements, and community initiatives." />

    <section class="section" data-reveal>
        <div class="container-site">
            @if ($posts->isEmpty())
                <div class="mx-auto max-w-2xl text-center">
                    <div class="image-placeholder mx-auto size-24 rounded-full"></div>
                    <h2 class="mt-6 text-2xl font-semibold">News articles will appear here soon.</h2>
                    <p class="mt-3 text-stone-600">Check back for company announcements and stories from our operations.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary mt-8">Back to home</a>
                </div>
            @else
                <ul class="grid items-stretch gap-8 md:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
                    @foreach ($posts as $post)
                        <li class="flex">
                            <x-site.news-card :post="$post" />
                        </li>
                    @endforeach
                </ul>

                @if ($posts->hasPages())
                    <div class="mt-16 border-t border-stone-200 pt-10">
                        {{ $posts->links('vendor.pagination.zaffico') }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-layouts.site>