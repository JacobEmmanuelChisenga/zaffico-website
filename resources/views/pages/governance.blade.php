@php
    $about = config('about');
@endphp

<x-layouts.site title="Corporate governance"
    :description="'Governance, board and management of '.config('zaffico.legal_name').', a LuSE-listed forestry company.'">
    <x-site.page-header title="Corporate governance"
        :lead="$page['lead']"
        :breadcrumbs="['About us' => route('about')]" />

    <x-site.about-section-nav :sections="$page['nav']" />

    <section id="overview" class="section scroll-mt-28" data-reveal>
        <div class="container-site max-w-3xl">
            <p class="eyebrow">Governance overview</p>
            <h2 class="section-title">{{ $page['overview']['title'] }}</h2>
            <div class="mt-6 space-y-5 text-lg leading-relaxed text-stone-700">
                @foreach ($page['overview']['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>

    @if (! empty($page['policies']))
        <section class="section scroll-mt-28 border-t border-stone-200 bg-stone-50" data-reveal>
            <div class="container-site max-w-3xl">
                <p class="eyebrow">Policies</p>
                <h2 class="section-title">The Board and governance policies</h2>
                <ul class="mt-8 space-y-6">
                    @foreach ($page['policies'] as $policy)
                        <li class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                            <h3 class="text-lg font-semibold text-stone-900">{{ $policy['title'] }}</h3>
                            <p class="mt-3 leading-relaxed text-stone-600">{{ $policy['text'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <section id="board" class="section scroll-mt-28 border-t border-stone-200" data-reveal>
        <div class="container-site">
            <div class="max-w-2xl">
                <p class="eyebrow">Board</p>
                <h2 class="section-title">{{ $page['board']['title'] }}</h2>
                <p class="mt-4 text-lg text-stone-600">{{ $page['board']['lead'] }}</p>
            </div>

            @if ($board->isNotEmpty())
                <ul class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($board as $member)
                        <li>
                            <x-site.team-member-card :member="$member" />
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-8 text-stone-600">Board profiles will be published here soon.</p>
            @endif
        </div>
    </section>

    <section id="management" class="section scroll-mt-28 border-t border-stone-200 bg-stone-50" data-reveal>
        <div class="container-site">
            <div class="max-w-2xl">
                <p class="eyebrow">Management</p>
                <h2 class="section-title">{{ $page['management']['title'] }}</h2>
                <p class="mt-4 text-lg text-stone-600">{{ $page['management']['lead'] }}</p>
            </div>

            @if ($management->isNotEmpty())
                <ul class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($management as $member)
                        <li>
                            <x-site.team-member-card :member="$member" />
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="mt-8 text-stone-600">Management profiles will be published here soon.</p>
            @endif
        </div>
    </section>

    <x-site.team-member-dialog />
</x-layouts.site>