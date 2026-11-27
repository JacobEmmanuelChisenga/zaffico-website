@php
    use App\Enums\GalleryItemType;

    $imageItems = $album->items->filter(fn ($item) => $item->type === GalleryItemType::Image && $item->imageUrl());
    $description = $album->description ?: 'Photos from '.$album->title;
@endphp

<x-layouts.site :title="$album->title" :description="$description">
    <x-site.page-header :title="$album->title" :breadcrumbs="['Gallery' => route('gallery.index')]"
        :lead="$album->description" />

    <section class="section">
        <div class="container-site">
            @if ($album->items->isEmpty())
                <p class="text-lg text-stone-600">This album does not have any items yet.</p>
            @else
                <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($album->items as $item)
                        <li>
                            @if ($item->type === GalleryItemType::Image && $item->imageUrl())
                                @php
                                    $imageIndex = $imageItems->values()->search(fn ($i) => $i->id === $item->id);
                                @endphp
                                <button type="button"
                                    class="group relative block aspect-square w-full overflow-hidden rounded-2xl ring-1 ring-stone-200"
                                    data-gallery-open
                                    data-gallery-index="{{ $imageIndex }}">
                                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->caption ?? $album->title }}" loading="lazy" decoding="async"
                                        class="size-full object-cover transition duration-300 group-hover:scale-105">
                                </button>
                            @elseif ($item->type === GalleryItemType::Video && $item->video_url)
                                <a href="{{ $item->video_url }}" target="_blank" rel="noopener noreferrer"
                                    class="group relative flex aspect-square w-full flex-col items-center justify-center gap-3 overflow-hidden rounded-2xl bg-stone-900 p-6 text-center ring-1 ring-stone-200">
                                    <span class="flex size-16 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/20">
                                        <x-site.icon name="play" class="size-8" />
                                    </span>
                                    <span class="text-sm font-semibold text-white">{{ $item->caption ?: 'Watch video' }}</span>
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-12 border-t border-stone-200 pt-8">
                <a href="{{ route('gallery.index') }}" class="link-arrow">
                    <x-site.icon name="arrow-left" class="size-4" />
                    Back to gallery
                </a>
            </div>
        </div>
    </section>

    @if ($imageItems->isNotEmpty())
        <script type="application/json" id="gallery-lightbox-data">
            @json($imageItems->map(fn ($item) => ['url' => $item->imageUrl(), 'caption' => $item->caption ?? ''])->values())
        </script>

        <dialog id="gallery-lightbox"
            class="fixed inset-0 z-50 m-0 max-h-none max-w-none border-0 bg-transparent p-0 backdrop:bg-black/85 open:flex open:items-center open:justify-center">
            <div class="relative flex w-full max-w-5xl flex-col px-4 py-8" data-gallery-panel>
                <button type="button" data-gallery-close
                    class="absolute top-2 right-2 z-10 flex size-11 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/20 transition hover:bg-white/20"
                    aria-label="Close">
                    <x-site.icon name="close" class="size-5" />
                </button>

                <button type="button" data-gallery-prev
                    class="absolute top-1/2 left-2 z-10 hidden size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/20 transition hover:bg-white/20 sm:flex"
                    aria-label="Previous image">
                    <x-site.icon name="arrow-left" class="size-5" />
                </button>

                <button type="button" data-gallery-next
                    class="absolute top-1/2 right-2 z-10 hidden size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/20 transition hover:bg-white/20 sm:flex"
                    aria-label="Next image">
                    <x-site.icon name="arrow-right" class="size-5" />
                </button>

                <figure class="overflow-hidden rounded-2xl bg-black/40 ring-1 ring-white/10">
                    <img data-gallery-image src="" alt="" class="mx-auto max-h-[75vh] w-auto object-contain">
                    <figcaption data-gallery-caption class="bg-black/50 px-6 py-4 text-center text-sm text-white/90 empty:hidden"></figcaption>
                </figure>
            </div>
        </dialog>
    @endif
</x-layouts.site>