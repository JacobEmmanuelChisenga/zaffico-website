@props([
    'title' => null,
    'description' => config('zaffico.summary'),
    'noindex' => false,
])

@php
    $pageTitle = $title ? $title.' | '.config('zaffico.name') : config('zaffico.name');
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $pageTitle }}</title>
        <meta name="description" content="{{ Str::limit(strip_tags($description), 160) }}">
        <link rel="canonical" href="{{ url()->current() }}">

        @if (filled(config('zaffico.google_site_verification')))
            <meta name="google-site-verification" content="{{ config('zaffico.google_site_verification') }}">
        @endif

        <meta property="og:site_name" content="{{ config('zaffico.name') }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ Str::limit(strip_tags($description), 200) }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="website">
        @if ($noindex)
            <meta name="robots" content="noindex, nofollow">
        @endif
        {{ $meta ?? '' }}

        <link rel="icon" type="image/png" href="{{ asset('images/brand/zaffico-icon.png') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col">
        <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:z-50 focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:text-brand-green focus:shadow">
            Skip to content
        </a>

        <x-site.top-bar />
        <x-site.header />

        <main id="main" class="flex-1">
            {{ $slot }}
        </main>

        <x-site.footer />
    </body>
</html>
