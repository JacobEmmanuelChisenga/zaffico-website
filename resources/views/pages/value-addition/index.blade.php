<x-layouts.site title="Value addition"
    :description="config('zaffico.value_addition.summary')">
    <x-site.page-header title="Value addition"
        :lead="config('zaffico.value_addition.lead')" />

    <section class="section" data-reveal>
        <div class="container-site">
            @if ($facilities->isEmpty())
                <p class="max-w-2xl text-lg text-stone-600">
                    Value addition content is being prepared. Please check back soon.
                </p>
            @else
                <p class="max-w-3xl text-lg text-stone-600">
                    {{ config('zaffico.value_addition.intro') }}
                </p>

                <ul class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-reveal-stagger>
                    @foreach ($facilities as $item)
                        <li class="flex">
                            <x-site.facility-spotlight :facility="$item" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</x-layouts.site>