@php
    $description = Str::limit(strip_tags($opening->body ?: $opening->summary), 160);
    $mailto = $opening->applicationEmail();
    $subject = rawurlencode('Application: '.$opening->title);
@endphp

<x-layouts.site :title="$opening->title" :description="$description">
    <x-site.page-header :title="$opening->title"
        :breadcrumbs="['Careers' => route('careers.index')]" />

    <article class="section">
        <div class="container-site">
            <div class="mx-auto max-w-3xl">
                <dl class="flex flex-wrap gap-x-6 gap-y-2 text-sm text-stone-600">
                    @if ($opening->department)
                        <div>
                            <dt class="font-semibold text-stone-900">Department</dt>
                            <dd>{{ $opening->department }}</dd>
                        </div>
                    @endif
                    @if ($opening->location)
                        <div>
                            <dt class="font-semibold text-stone-900">Location</dt>
                            <dd>{{ $opening->location }}</dd>
                        </div>
                    @endif
                    @if ($opening->employment_type)
                        <div>
                            <dt class="font-semibold text-stone-900">Type</dt>
                            <dd>{{ $opening->employment_type }}</dd>
                        </div>
                    @endif
                    @if ($opening->closes_at)
                        <div>
                            <dt class="font-semibold text-stone-900">Closes</dt>
                            <dd><time datetime="{{ $opening->closes_at->toDateString() }}">{{ $opening->closes_at->format('j F Y') }}</time></dd>
                        </div>
                    @endif
                </dl>

                <p class="mt-6 text-lg leading-relaxed text-stone-700">{{ $opening->summary }}</p>

                @if (filled(strip_tags((string) $opening->body)))
                    <div class="content-prose mt-8">
                        {!! $opening->body !!}
                    </div>
                @endif

                <div class="mt-10 flex flex-wrap gap-3">
                    @if (filled($opening->application_url))
                        <a href="{{ $opening->application_url }}" target="_blank" rel="noopener" class="btn btn-primary">
                            Apply online
                        </a>
                    @else
                        <a href="mailto:{{ $mailto }}?subject={{ $subject }}" class="btn btn-primary">
                            Apply by email
                        </a>
                    @endif
                    <a href="{{ route('careers.index') }}" class="btn btn-outline">
                        All careers
                    </a>
                </div>
            </div>
        </div>
    </article>
</x-layouts.site>