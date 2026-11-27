@php
    $about = config('zaffico.home_about');
    $profileUrl = route($about['profile_route']);
@endphp

<section class="border-t border-stone-200 bg-white" aria-labelledby="home-about-title" data-reveal>
    <div class="container-site py-14 sm:py-16 lg:py-20">
        <div class="grid items-center gap-8 lg:grid-cols-2 lg:gap-12 xl:gap-14">
            <figure class="overflow-hidden rounded-2xl shadow-sm ring-1 ring-stone-200/90 lg:rounded-3xl"
                data-reveal="fade-left">
                <img src="{{ asset($about['image']) }}" alt="{{ $about['image_alt'] }}"
                    width="960" height="720" loading="lazy" decoding="async"
                    class="aspect-[4/3] w-full object-cover object-[50%_40%] sm:aspect-[5/4]">
            </figure>

            <div class="lg:py-2" data-reveal="fade-right">
                <span class="mb-4 block h-0.5 w-12 bg-brand-gold" aria-hidden="true"></span>
                <h2 id="home-about-title" class="text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">
                    About Zaffico Plc
                </h2>
                <p class="mt-5 max-w-lg text-base leading-relaxed text-stone-700 sm:text-lg">
                    {{ $about['paragraph'] }}
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:mt-9 sm:flex-row sm:flex-wrap sm:items-center sm:gap-4">
                    <a href="{{ $profileUrl }}" class="btn btn-primary w-full sm:w-auto">
                        {{ $about['profile_label'] }}
                        <x-site.icon name="arrow-right" class="size-4" />
                    </a>
                    <a href="{{ route('about.background') }}" class="btn btn-outline w-full sm:w-auto">
                        Our background
                        <x-site.icon name="arrow-right" class="size-4" />
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-10 rounded-2xl bg-brand-green-50 p-6 ring-1 ring-brand-green-100 sm:mt-12 sm:p-8 lg:mt-14 lg:rounded-3xl lg:p-10"
            aria-labelledby="home-about-stats" data-reveal="scale">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between sm:gap-6">
                <h3 id="home-about-stats" class="eyebrow mb-0">{{ $about['stats_heading'] }}</h3>
                @if ($about['stats_lead'] ?? null)
                    <p class="max-w-md text-sm leading-relaxed text-stone-600 sm:text-right sm:text-base">
                        {{ $about['stats_lead'] }}
                    </p>
                @endif
            </div>

            <ul class="mt-6 grid gap-4 sm:mt-8 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
                @foreach ($about['stats'] as $stat)
                    @php
                        $countTarget = (int) preg_replace('/\D/', '', $stat['value']);
                        $countSuffix = str_contains($stat['value'], '%')
                            ? '%'
                            : (str_contains($stat['value'], '+') ? '+' : '');
                    @endphp
                    <li class="flex h-full flex-col rounded-xl bg-white p-5 ring-1 ring-stone-200/80 sm:p-6" data-reveal="fade">
                        <div class="flex items-start gap-3">
                            <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-green-50 text-brand-green">
                                <x-site.icon :name="$stat['icon']" class="size-4" />
                            </span>
                            <p class="pt-1 text-sm font-semibold leading-snug text-stone-900">{{ $stat['title'] }}</p>
                        </div>
                        <p class="stat-count mt-4 font-display text-3xl font-semibold tracking-tight text-brand-green tabular-nums"
                            data-count-up
                            data-count-target="{{ $countTarget }}"
                            @if ($countSuffix !== '') data-count-suffix="{{ $countSuffix }}" @endif
                            data-count-delay="{{ $loop->index }}">
                            <span data-count-display>0{{ $countSuffix }}</span>
                            <span class="count-up-fallback">{{ $stat['value'] }}</span>
                        </p>
                        @if ($stat['description'] ?? null)
                            <p class="mt-2 flex-1 text-sm leading-relaxed text-stone-600">
                                {{ $stat['description'] }}
                            </p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>