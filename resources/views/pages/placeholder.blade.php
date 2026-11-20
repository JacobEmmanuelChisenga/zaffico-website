<x-layouts.site :title="$title">
    <x-site.page-header :title="$title" :breadcrumbs="$breadcrumbs ?? []" />

    <section class="section">
        <div class="container-site max-w-2xl text-center">
            <div class="image-placeholder mx-auto size-24 rounded-full"></div>
            <h2 class="mt-6 text-2xl font-semibold">This page is being built</h2>
            <p class="mt-3 text-stone-600">The full page will be available soon.</p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-8">Back to home</a>
        </div>
    </section>
</x-layouts.site>
