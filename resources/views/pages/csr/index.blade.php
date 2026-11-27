@php
    $intro = config('about.csr');
@endphp

<x-layouts.site title="Corporate social responsibility"
    :description="'CSR programmes from '.config('zaffico.legal_name').': community sport, health, and partnerships across Zambia.'">
    <x-site.page-header title="Corporate social responsibility"
        :lead="'How '.config('zaffico.legal_name').' invests in communities where we operate — through sport, health, and partnerships.'"
        :breadcrumbs="['About us' => route('about'), 'CSR' => route('csr.index')]">
    </x-site.page-header>

    <section class="section" data-reveal>
        <div class="container-site">
            <div class="max-w-3xl space-y-4 text-lg leading-relaxed text-stone-700">
                @foreach ($intro['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            @if ($initiatives->isEmpty())
                <p class="mt-10 text-stone-600">Programmes will be published here soon.</p>
            @else
                <ul class="mt-12 grid gap-6 sm:grid-cols-2" data-reveal-stagger>
                    @foreach ($initiatives as $initiative)
                        <li data-reveal="fade">
                            <x-site.csr-initiative-card :initiative="$initiative" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</x-layouts.site>