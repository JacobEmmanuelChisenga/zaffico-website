@props(['name'])

@php
    $paths = [
        'arrow-right' => 'M5 12h14M13 6l6 6-6 6',
        'menu' => 'M4 6h16M4 12h16M4 18h16',
        'close' => 'M6 6l12 12M18 6L6 18',
        'phone' => 'M3 5a2 2 0 0 1 2-2h3.28a1 1 0 0 1 .95.68l1.5 4.5a1 1 0 0 1-.5 1.21l-2.26 1.13a11 11 0 0 0 5.52 5.52l1.13-2.26a1 1 0 0 1 1.21-.5l4.5 1.5a1 1 0 0 1 .68.95V19a2 2 0 0 1-2 2h-1C9.72 21 3 14.28 3 6V5z',
        'mail' => 'M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zM3 7l9 6 9-6',
        'map-pin' => 'M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11zM12 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',
        'clock' => 'M12 7v5l3 2M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z',
        'calendar' => 'M8 3v3M16 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1z',
        'photo' => 'M4 5h16v14H4zM4 15l4-4 4 4 3-3 5 5M15 9.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z',
        'tree' => 'M12 3 6 11h3l-4 6h14l-4-6h3l-6-8zM12 17v4',
        'pole' => 'M12 3v18M6 6h12M8 9.5h8M9 21h6',
        'timber' => 'M3 6h18v4H3zM3 14h18v4H3zM7 6v4M12 14v4M16 6v4',
        'facebook' => 'M15 3h-2.5A3.5 3.5 0 0 0 9 6.5V10H6v4h3v7h4v-7h3l1-4h-4V7.5a1 1 0 0 1 1-1h2z',
        'x' => 'M4 4h4.5L20 20h-4.5zM19.5 4l-6.3 7M4.5 20l6.3-7',
        'linkedin' => 'M4 9h3.5v11H4zM5.75 3.5a1.75 1.75 0 1 0 0 3.5 1.75 1.75 0 0 0 0-3.5zM10.5 20V9H14v1.6c.7-1.1 1.9-1.9 3.4-1.9 2.3 0 3.6 1.5 3.6 4.3v7h-3.5v-6.3c0-1.3-.6-2-1.7-2s-1.8.8-1.8 2V20z',
        'instagram' => 'M7.5 3h9A4.5 4.5 0 0 1 21 7.5v9a4.5 4.5 0 0 1-4.5 4.5h-9A4.5 4.5 0 0 1 3 16.5v-9A4.5 4.5 0 0 1 7.5 3zM12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM17.25 6.75h.01',
        'youtube' => 'M3 8.5A3.5 3.5 0 0 1 6.5 5h11A3.5 3.5 0 0 1 21 8.5v7a3.5 3.5 0 0 1-3.5 3.5h-11A3.5 3.5 0 0 1 3 15.5zM10 9v6l5-3z',
        'seedling' => 'M12 21v-8M12 13c0-4 3-6.5 7.5-6.5 0 4-3 6.5-7.5 6.5zM12 15.5c0-3.2-2.4-5.5-6.5-5.5 0 3.2 2.4 5.5 6.5 5.5z',
    ];
@endphp

<svg {{ $attributes->merge(['class' => str_contains($attributes->get('class', ''), 'size-') ? 'shrink-0' : 'size-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="{{ $paths[$name] ?? '' }}" />
</svg>
