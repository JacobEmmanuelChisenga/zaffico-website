<x-layouts.site title="Careers"
    :description="'Current job opportunities at '.config('zaffico.legal_name').'.'">
    <x-site.page-header title="Careers" :lead="$page->lead" />

    <section class="section" data-reveal>
        <div class="container-site">
            @if (filled($page->intro))
                <div class="content-prose max-w-3xl">
                    {!! $page->intro !!}
                </div>
            @endif

            @if ($openings->isEmpty())
                <div class="mt-10 max-w-2xl rounded-2xl bg-stone-50 px-6 py-8 ring-1 ring-stone-200">
                    <h2 class="text-xl font-semibold text-stone-900">No open positions right now</h2>
                    <p class="mt-2 text-stone-600">Check back soon or send a speculative application using the details below.</p>
                </div>
            @else
                <h2 class="section-title mt-12">Current openings</h2>
                <ul class="mt-8 grid gap-6 md:grid-cols-2" data-reveal-stagger>
                    @foreach ($openings as $opening)
                        <li data-reveal="fade">
                            <x-site.career-opening-card :opening="$opening" />
                        </li>
                    @endforeach
                </ul>
            @endif

            @if (filled($page->how_to_apply) || filled($page->contact_email))
                <div class="mt-14 max-w-3xl rounded-2xl bg-brand-green-50 px-6 py-8 ring-1 ring-brand-green-100">
                    <h2 class="text-xl font-semibold text-brand-green-900">How to apply</h2>
                    @if (filled($page->how_to_apply))
                        <div class="content-prose mt-4">
                            {!! $page->how_to_apply !!}
                        </div>
                    @endif
                    @php
                        $email = $page->contact_email ?: config('zaffico.contact.email');
                    @endphp
                    <p class="mt-4 text-sm text-stone-700">
                        Email applications to
                        <a href="mailto:{{ $email }}" class="font-semibold text-brand-green hover:underline">{{ $email }}</a>.
                    </p>
                </div>
            @endif
        </div>
    </section>
</x-layouts.site>