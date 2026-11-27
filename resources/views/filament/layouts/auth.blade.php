@php
    use Filament\Support\Enums\Width;
    use Filament\Support\Facades\FilamentView;
    use Filament\View\PanelsRenderHook;

    $renderHookScopes = (isset($livewire) && is_object($livewire) && method_exists($livewire, 'getRenderHookScopes'))
        ? $livewire->getRenderHookScopes()
        : [];
    $maxContentWidth ??= (filament()->getSimplePageMaxContentWidth() ?? Width::Large);

    if (is_string($maxContentWidth)) {
        $maxContentWidth = Width::tryFrom($maxContentWidth) ?? $maxContentWidth;
    }
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    <div class="fi-simple-layout zaffico-auth-layout">
        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, scopes: $renderHookScopes) }}

        <div class="zaffico-auth-shell">
            <aside class="zaffico-auth-hero" aria-hidden="true">
                <div class="zaffico-auth-hero-bg" aria-hidden="true">
                    <img
                        src="{{ asset('images/background/acreage.jpg') }}"
                        alt=""
                        class="zaffico-auth-hero-bg-photo"
                        width="1600"
                        height="900"
                    >
                </div>
                @include('filament.components.auth-hero')
            </aside>

            <div class="zaffico-auth-form-ctn">
                <header class="zaffico-auth-mobile-head lg:hidden">
                    <a href="{{ url('/') }}" class="zaffico-auth-mobile-brand">
                        <img
                            src="{{ asset('images/brand/zaffico-icon-gold.png') }}"
                            alt=""
                            width="40"
                            height="40"
                            class="size-10 shrink-0"
                        >
                        <span class="zaffico-auth-mobile-brand-text">
                            <span class="font-semibold text-white">{{ config('zaffico.name') }}</span>
                            <span class="text-brand-gold"> Admin</span>
                        </span>
                    </a>
                </header>

                <main
                    id="fi-main-content"
                    tabindex="-1"
                    @class([
                        'fi-simple-main zaffico-auth-main',
                        ($maxContentWidth instanceof Width) ? "fi-width-{$maxContentWidth->value}" : $maxContentWidth,
                    ])
                >
                    {{ $slot }}
                </main>

                <footer class="zaffico-auth-footer">
                    <a href="{{ url('/') }}" class="zaffico-auth-back-link">
                        ← Back to public website
                    </a>
                </footer>
            </div>
        </div>

        {{ FilamentView::renderHook(PanelsRenderHook::FOOTER, scopes: $renderHookScopes) }}
        {{ FilamentView::renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, scopes: $renderHookScopes) }}
    </div>
</x-filament-panels::layout.base>