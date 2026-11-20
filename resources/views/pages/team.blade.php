@php
    $sections = collect([
        [
            'id' => 'board',
            'eyebrow' => 'Board',
            'title' => 'Board of Directors',
            'lead' => 'The Board provides strategic direction and oversight for ZAFFICO PLC.',
            'members' => $board,
        ],
        [
            'id' => 'management',
            'eyebrow' => 'Management',
            'title' => 'Management Team',
            'lead' => 'The team leading day-to-day operations across our plantations and businesses.',
            'members' => $management,
        ],
    ])->filter(fn ($section) => $section['members']->isNotEmpty());
@endphp

<x-layouts.site title="Our team"
    description="Meet the Board of Directors and Management Team of Zambia Forestry and Forest Industries Corporation PLC.">
    <x-site.page-header title="Our team" :breadcrumbs="['About us' => route('about')]"
        lead="The people providing leadership and oversight at ZAFFICO." />

    @if ($sections->isNotEmpty())
        <div class="border-b border-stone-200 bg-white">
            <div class="container-site flex flex-wrap gap-2 py-4">
                @foreach ($sections as $section)
                    <a href="#{{ $section['id'] }}" class="btn btn-outline px-4 py-2 text-xs">{{ $section['title'] }}</a>
                @endforeach
            </div>
        </div>

        @foreach ($sections as $section)
            <section id="{{ $section['id'] }}" @class(['section', 'bg-stone-50' => $loop->odd])>
                <div class="container-site">
                    <div class="max-w-2xl">
                        <p class="eyebrow">{{ $section['eyebrow'] }}</p>
                        <h2 class="section-title">{{ $section['title'] }}</h2>
                        <p class="mt-4 text-lg text-stone-600">{{ $section['lead'] }}</p>
                    </div>

                    <ul class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        @foreach ($section['members'] as $member)
                            <li>
                                <x-site.team-member-card :member="$member" />
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endforeach
    @else
        <section class="section">
            <div class="container-site max-w-2xl text-center">
                <div class="image-placeholder mx-auto size-24 rounded-full"></div>
                <h2 class="mt-6 text-2xl font-semibold">Team profiles are being prepared</h2>
                <p class="mt-3 text-stone-600">Board and management profiles will appear here once they are published.</p>
                <a href="{{ route('home') }}" class="btn btn-primary mt-8">Back to home</a>
            </div>
        </section>
    @endif

    <dialog id="member-dialog" class="m-auto w-[calc(100%-2rem)] max-w-2xl rounded-3xl bg-white p-0 text-stone-700 shadow-2xl backdrop:bg-brand-green-900/60 open:flex"
        aria-labelledby="member-dialog-name">
        <div class="grid max-h-[85vh] overflow-hidden md:grid-cols-[14rem_1fr]">
            <div id="member-dialog-photo" class="aspect-square bg-brand-green-50 md:aspect-auto md:min-h-full"></div>
            <div class="relative overflow-y-auto p-6 sm:p-8">
                <button type="button" class="absolute top-4 right-4 rounded-full p-2 text-stone-500 hover:bg-stone-100 hover:text-stone-800"
                    data-member-close aria-label="Close biography">
                    <x-site.icon name="close" class="size-5" />
                </button>
                <div id="member-dialog-name"></div>
                <div id="member-dialog-position"></div>
                <div id="member-dialog-text"></div>
            </div>
        </div>
    </dialog>
</x-layouts.site>
