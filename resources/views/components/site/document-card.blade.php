@props([
    'document',
    'layout' => 'card',
    'compact' => false,
])

@php
    $url = $document->fileUrl();
    $external = $document->isExternalFile();
    $typeLabel = $document->fileTypeLabel();
    $size = $document->formattedFileSize();
    $actionLabel = $external ? 'Open' : 'Download';
@endphp

@if ($layout === 'list')
    <article @class([
        'group relative overflow-hidden rounded-xl bg-white ring-1 ring-stone-200/90 transition duration-200 hover:ring-brand-green/25 hover:shadow-sm',
        'rounded-2xl shadow-sm hover:shadow-md' => ! $compact,
    ])>
        <div @class([
            'flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-5',
            'p-4 sm:p-5' => $compact,
            'gap-4 p-5 sm:gap-6 sm:p-6' => ! $compact,
        ])>
            <div class="flex min-w-0 flex-1 items-start gap-3 sm:gap-4">
                <span @class([
                    'grid shrink-0 place-items-center rounded-lg bg-brand-green font-bold tracking-wider text-brand-gold uppercase',
                    'size-9 text-[0.6rem]' => $compact,
                    'size-11 rounded-xl text-[0.65rem]' => ! $compact,
                ])>
                    {{ $typeLabel }}
                </span>
                <div class="min-w-0 flex-1">
                    <h3 @class([
                        'font-semibold leading-snug text-stone-900',
                        'text-sm sm:text-base' => $compact,
                        'text-base sm:text-lg' => ! $compact,
                    ])>{{ $document->title }}</h3>
                    <p @class([
                        'flex flex-wrap items-center gap-x-2 gap-y-1 text-stone-500',
                        'mt-1 text-xs' => $compact,
                        'mt-2 text-sm' => ! $compact,
                    ])>
                        @if ($document->published_at)
                            <time datetime="{{ $document->published_at->toDateString() }}">{{ $document->published_at->format('j M Y') }}</time>
                        @endif
                        @if ($document->published_at && ($size || $external))
                            <span class="text-stone-300" aria-hidden="true">·</span>
                        @endif
                        @if ($size)
                            <span>{{ $size }}</span>
                        @endif
                        @if ($size && $external)
                            <span class="text-stone-300" aria-hidden="true">·</span>
                        @endif
                        @if ($external)
                            <span class="text-stone-500">Hosted externally</span>
                        @endif
                    </p>
                </div>
            </div>

            @if ($url)
                <a href="{{ $url }}"
                    @class([
                        'inline-flex shrink-0 items-center justify-center gap-1.5 font-semibold transition-colors',
                        'rounded-full px-4 py-2 text-xs' => $compact,
                        'gap-2 rounded-full px-5 py-2.5 text-sm' => ! $compact,
                        'bg-brand-green text-white hover:bg-brand-green-700' => ! $external,
                        'bg-white text-brand-green ring-1 ring-stone-200 hover:bg-brand-green-50' => $external,
                    ])
                    @if ($external) target="_blank" rel="noopener noreferrer" @endif
                    @if (! $external) download @endif>
                    {{ $actionLabel }}
                    <x-site.icon name="arrow-right" class="size-4 transition-transform group-hover:translate-x-0.5" />
                </a>
            @endif
        </div>
        @if ($url)
            <a href="{{ $url }}" class="absolute inset-0 z-0 rounded-2xl sm:hidden" @if ($external) target="_blank" rel="noopener noreferrer" @endif>
                <span class="sr-only">{{ $actionLabel }} {{ $document->title }}</span>
            </a>
        @endif
    </article>
@else
    <article class="group flex h-full w-full flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200/90 transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:ring-brand-green/20">
        <div class="border-b border-stone-100 bg-linear-to-br from-brand-green-50/80 to-white px-6 py-5">
            <div class="flex items-center justify-between gap-3">
                <span class="inline-flex items-center rounded-lg bg-brand-green px-2.5 py-1 text-[0.65rem] font-bold tracking-wider text-brand-gold uppercase">
                    {{ $typeLabel }}
                </span>
                <x-site.icon name="document" class="size-5 text-brand-green/40 transition group-hover:text-brand-green" />
            </div>
        </div>

        <div class="flex flex-1 flex-col p-6">
            <h3 class="text-lg font-semibold leading-snug text-stone-900">{{ $document->title }}</h3>

            <p class="mt-3 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-stone-500">
                @if ($document->published_at)
                    <time datetime="{{ $document->published_at->toDateString() }}">{{ $document->published_at->format('j M Y') }}</time>
                @endif
                @if ($document->published_at && $size)
                    <span class="text-stone-300" aria-hidden="true">·</span>
                @endif
                @if ($size)
                    <span>{{ $size }}</span>
                @endif
            </p>

            @if ($url)
                <div class="mt-auto pt-6">
                    <a href="{{ $url }}"
                        @class([
                            'btn w-full gap-2',
                            'btn-primary' => ! $external,
                            'btn-outline' => $external,
                        ])
                        @if ($external) target="_blank" rel="noopener noreferrer" @endif
                        @if (! $external) download @endif>
                        <span>{{ $actionLabel }}</span>
                        <x-site.icon name="arrow-right" class="size-4" />
                    </a>
                </div>
            @endif
        </div>
    </article>
@endif