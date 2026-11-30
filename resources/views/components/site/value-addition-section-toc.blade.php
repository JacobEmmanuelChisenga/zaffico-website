@props(['sections'])

@if ($sections->count() > 1)
    @php
        $tocId = 'value-addition-toc-heading';
    @endphp

    <nav aria-labelledby="{{ $tocId }}" class="mt-4 hidden lg:block">
        <div class="rounded-2xl border border-stone-200 bg-stone-50/80 p-4 ring-1 ring-stone-100">
            <p id="{{ $tocId }}" class="text-xs font-semibold tracking-wide text-stone-500 uppercase">
                On this page
            </p>
            <ul class="mt-3 space-y-1">
                @foreach ($sections as $section)
                    <li>
                        <a href="#{{ $section->slug }}"
                            class="group flex items-center gap-2 rounded-lg px-2 py-1.5 text-sm text-stone-600 transition-colors hover:bg-white hover:text-brand-green">
                            <span class="size-1.5 shrink-0 rounded-full bg-brand-gold opacity-70 transition-opacity group-hover:opacity-100" aria-hidden="true"></span>
                            <span class="leading-snug">{{ $section->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
@endif