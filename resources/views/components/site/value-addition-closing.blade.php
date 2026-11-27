@php
    $config = config('zaffico.value_addition');
@endphp

<section class="border-t border-brand-green-800 bg-brand-green-900 py-16 sm:py-20" aria-label="Value addition closing"
    data-reveal="fade">
    <div class="container-site text-center">
        <span class="mx-auto block h-0.5 w-16 bg-brand-gold" aria-hidden="true"></span>
        <p class="mx-auto mt-6 max-w-3xl font-display text-xl font-semibold leading-snug text-white sm:text-2xl lg:text-3xl">
            {{ $config['closing_line'] }}
            <span class="text-brand-gold">tomorrow.</span>
        </p>
    </div>
</section>