@props(['opening'])

<article {{ $attributes->class(['flex h-full flex-col rounded-2xl bg-white p-6 ring-1 ring-stone-200']) }}>
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold tracking-wide text-stone-500 uppercase">
        @if ($opening->department)
            <span>{{ $opening->department }}</span>
        @endif
        @if ($opening->location)
            <span @class(['before:mx-2 before:text-stone-300 before:content-["·"]' => $opening->department])>{{ $opening->location }}</span>
        @endif
        @if ($opening->employment_type)
            <span class="before:mx-2 before:text-stone-300 before:content-['·']">{{ $opening->employment_type }}</span>
        @endif
    </div>

    <h2 class="mt-3 text-xl font-semibold text-stone-900">
        <a href="{{ route('careers.show', $opening->slug) }}" class="hover:text-brand-green">
            {{ $opening->title }}
        </a>
    </h2>

    <p class="mt-3 flex-1 text-sm leading-relaxed text-stone-600">{{ $opening->summary }}</p>

    @if ($opening->closes_at)
        <p class="mt-4 flex items-center gap-2 text-sm text-stone-500">
            <x-site.icon name="calendar" class="size-4 text-brand-gold-600" />
            Closes {{ $opening->closes_at->format('j F Y') }}
        </p>
    @endif

    <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('careers.show', $opening->slug) }}" class="link-arrow text-sm font-semibold">
            View role
            <x-site.icon name="arrow-right" class="size-4" />
        </a>
    </div>
</article>