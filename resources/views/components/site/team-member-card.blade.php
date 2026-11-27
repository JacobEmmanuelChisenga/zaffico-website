@props(['member'])

@php
    $hasBio = filled($member->bio);
@endphp

<article @class(['group relative flex flex-col', 'cursor-pointer' => $hasBio])
    @if ($hasBio)
        data-member-open
        tabindex="0"
        role="button"
        aria-haspopup="dialog"
        aria-label="Read biography of {{ $member->name }}"
    @endif>
    <div class="aspect-square overflow-hidden rounded-2xl bg-brand-green-50">
        @if ($member->photo)
            <img src="{{ Storage::url($member->photo) }}" alt="" loading="lazy" decoding="async"
                class="size-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="image-placeholder size-full"></div>
        @endif
    </div>

    <div class="mt-4">
        <h3 class="text-lg font-semibold tracking-tight text-stone-900">{{ $member->name }}</h3>
        <p class="mt-1 text-sm text-brand-green">{{ $member->position }}</p>

        @if ($hasBio)
            <span class="link-arrow mt-3 text-xs">
                Read biography <x-site.icon name="arrow-right" class="size-3.5 transition-transform group-hover:translate-x-1" />
            </span>

            <template data-member-bio>
                <div data-member-photo class="size-full">
                    @if ($member->photo)
                        <img src="{{ Storage::url($member->photo) }}" alt="" loading="lazy" decoding="async" class="size-full object-cover">
                    @else
                        <div class="image-placeholder size-full"></div>
                    @endif
                </div>
                <h2 data-member-name class="font-display text-2xl font-semibold tracking-tight text-stone-900">{{ $member->name }}</h2>
                <p data-member-position class="mt-1 text-sm font-medium text-brand-green">{{ $member->position }}</p>
                <div data-member-text class="mt-5 space-y-4 text-sm leading-relaxed text-stone-600">
                    @foreach (preg_split("/\n\s*\n/", trim($member->bio)) as $paragraph)
                        @if (filled(trim($paragraph)))
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>
            </template>
        @endif
    </div>
</article>
