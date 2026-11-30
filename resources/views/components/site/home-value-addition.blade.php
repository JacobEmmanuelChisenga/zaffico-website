@php
    $block = config('zaffico.home_value_addition');
@endphp

<section class="section border-t border-stone-200 bg-stone-50" aria-labelledby="home-value-addition-title" data-reveal>
    <div class="container-site">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="max-w-2xl">
                <h2 id="home-value-addition-title" class="section-title font-bold text-stone-900">{{ $block['title'] }}</h2>
                <p class="mt-2 text-lg font-medium text-stone-700 sm:text-xl">{{ $block['subtitle'] }}</p>
                <p class="mt-4 text-lg leading-relaxed text-stone-600">{{ $block['lead'] }}</p>
            </div>
            <a href="{{ route('value-addition.index') }}" class="btn btn-outline shrink-0">
                All Value Addition
                <x-site.icon name="arrow-right" class="size-4" />
            </a>
        </div>

        <ul class="mt-10 grid items-stretch gap-6 sm:mt-12 lg:grid-cols-3" data-reveal-stagger>
            @foreach (config('zaffico.value_addition_menu') as $facility)
                <li class="flex">
                    <x-site.facility-spotlight :facility="$facility" />
                </li>
            @endforeach
        </ul>
    </div>
</section>