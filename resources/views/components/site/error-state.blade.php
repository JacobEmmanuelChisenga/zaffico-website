@props([
    'code',
    'title',
    'message',
])

<section class="section">
    <div class="container-site max-w-2xl text-center">
        <div class="image-placeholder mx-auto size-24 rounded-full"></div>
        <p class="mt-6 text-sm font-semibold uppercase tracking-wider text-brand-green">Error {{ $code }}</p>
        <h1 class="mt-3 text-3xl font-semibold text-stone-900 sm:text-4xl">{{ $title }}</h1>
        <p class="mt-4 text-lg leading-relaxed text-stone-600">
            {{ $message }}
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="btn btn-primary">Back to home</a>
            <a href="{{ route('news.index') }}" class="btn btn-outline">News</a>
        </div>
    </div>
</section>