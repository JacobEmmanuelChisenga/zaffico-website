@props([
    'sections',
])

<nav aria-label="About us sections" class="border-b border-stone-200 bg-white">
    <div class="container-site flex gap-2 overflow-x-auto py-4 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        @foreach ($sections as $section)
            <a href="{{ isset($section['route']) ? route($section['route']) : '#'.$section['id'] }}"
                class="btn btn-outline shrink-0 px-4 py-2 text-xs whitespace-nowrap">
                {{ $section['label'] }}
            </a>
        @endforeach
    </div>
</nav>