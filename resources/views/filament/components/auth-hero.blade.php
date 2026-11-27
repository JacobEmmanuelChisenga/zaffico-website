@php
    $siteName = config('zaffico.name');
    $tagline = config('zaffico.tagline');
@endphp

<div class="zaffico-auth-hero-inner">
    <div class="zaffico-auth-hero-brand">
        <img
            src="{{ asset('images/brand/zaffico-icon-gold.png') }}"
            alt=""
            class="zaffico-auth-hero-icon"
            width="56"
            height="56"
        >
        <div>
            <p class="zaffico-auth-hero-kicker">Staff portal</p>
            <p class="zaffico-auth-hero-site-name">{{ $siteName }} <span class="text-white/70">Admin</span></p>
        </div>
    </div>

    <h2 class="zaffico-auth-hero-title">Manage the public website</h2>
    <p class="zaffico-auth-hero-lead">
        Publish news, update galleries and documents, maintain plantations and team profiles—changes go live when you publish.
    </p>

    <ul class="zaffico-auth-hero-points">
        <li>Invite-only accounts for authorised staff</li>
        <li>No public registration</li>
        <li>Built for {{ $siteName }}’s content workflow</li>
    </ul>

    @if (filled($tagline))
        <p class="zaffico-auth-hero-tagline">{{ $tagline }}</p>
    @endif
</div>