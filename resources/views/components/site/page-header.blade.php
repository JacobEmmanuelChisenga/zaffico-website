@props([
    'title',
    'lead' => null,
    'breadcrumbs' => [],
])

<section class="relative overflow-hidden bg-brand-green text-white" data-reveal="fade">
    <img src="{{ asset('images/brand/zaffico-icon-white.png') }}" alt="" loading="lazy" decoding="async"
        class="pointer-events-none absolute -right-16 -bottom-24 w-96 opacity-10 select-none">

    <div class="container-site relative py-14 sm:py-20">
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-sm text-white/70">
                <li><a href="{{ route('home') }}" class="hover:text-white">Home</a></li>
                @foreach ($breadcrumbs as $label => $url)
                    <li class="px-0.5 text-white/40 select-none" aria-hidden="true">/</li>
                    <li><a href="{{ $url }}" class="hover:text-white">{{ $label }}</a></li>
                @endforeach
                <li class="px-0.5 text-white/40 select-none" aria-hidden="true">/</li>
                <li class="text-white" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <h1 class="mt-4 max-w-3xl text-4xl font-semibold tracking-tight text-white sm:text-5xl">{{ $title }}</h1>

        @if ($lead)
            <p class="mt-4 max-w-2xl text-lg text-white/80">{{ $lead }}</p>
        @endif
    </div>
</section>
