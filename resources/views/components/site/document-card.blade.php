@props(['document'])

@php
    $url = $document->fileUrl();
    $external = $document->isExternalFile();
@endphp

<article class="card group flex h-full w-full flex-col p-6 sm:p-7 transition hover:-translate-y-0.5">
    <div class="flex items-start justify-between gap-4">
        <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-brand-green text-xs font-bold tracking-wide text-brand-gold uppercase ring-1 ring-brand-green-700/20">
            {{ $document->fileTypeLabel() }}
        </span>
        <x-site.icon name="document" class="size-6 text-stone-300 transition group-hover:text-brand-green-400" />
    </div>

    <h3 class="mt-6 text-lg font-semibold leading-snug text-stone-900">{{ $document->title }}</h3>

    <ul class="mt-4 flex flex-wrap items-center gap-2 text-xs font-medium text-stone-500">
        @if ($document->published_at)
            <li class="inline-flex items-center gap-1.5 rounded-full bg-stone-100 px-2.5 py-1">
                <x-site.icon name="calendar" class="size-3.5 text-brand-gold-600" />
                <time datetime="{{ $document->published_at->toDateString() }}">{{ $document->published_at->format('j M Y') }}</time>
            </li>
        @endif
        @if ($size = $document->formattedFileSize())
            <li class="rounded-full bg-stone-100 px-2.5 py-1">{{ $size }}</li>
        @endif
        @if ($external)
            <li class="rounded-full bg-brand-gold-50 px-2.5 py-1 text-brand-gold-700">External host</li>
        @endif
    </ul>

    @if ($url)
        <div class="mt-6 mt-auto w-full pt-1">
            <a href="{{ $url }}"
                @class([
                    'btn w-full gap-2.5',
                    'btn-primary' => ! $external,
                    'btn-outline' => $external,
                ])
                @if ($external) target="_blank" rel="noopener noreferrer" @endif
                @if (! $external) download @endif>
                <span>{{ $external ? 'Open document' : 'Download' }}</span>
                <x-site.icon name="arrow-right" class="ms-1 size-4 shrink-0 sm:ms-1.5" />
            </a>
        </div>
    @endif
</article>