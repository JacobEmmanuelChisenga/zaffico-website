@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}"
        class="pagination-nav flex flex-col items-center gap-8 sm:flex-row sm:items-center sm:justify-between">
        <p class="w-full text-center text-sm text-stone-600 sm:w-auto sm:text-left">
            @if ($paginator->firstItem())
                Showing <span class="font-semibold text-stone-900">{{ $paginator->firstItem() }}</span>
                to <span class="font-semibold text-stone-900">{{ $paginator->lastItem() }}</span>
                of <span class="font-semibold text-stone-900">{{ $paginator->total() }}</span> articles
            @else
                {{ $paginator->count() }} articles
            @endif
        </p>

        <div class="flex items-center gap-3">
            @if ($paginator->onFirstPage())
                <span class="pagination-nav__arrow pagination-nav__arrow--disabled" aria-hidden="true">
                    <span class="sr-only">{{ __('pagination.previous') }}</span>
                    <svg class="size-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="pagination-nav__arrow"
                    aria-label="{{ __('pagination.previous') }}">
                    <svg class="size-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @endif

            <div class="pagination-nav__pages" aria-label="{{ __('Pagination pages') }}">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="pagination-nav__page text-stone-400">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="pagination-nav__page pagination-nav__page--current">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="pagination-nav__page pagination-nav__page--link"
                                    aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="pagination-nav__arrow"
                    aria-label="{{ __('pagination.next') }}">
                    <svg class="size-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
            @else
                <span class="pagination-nav__arrow pagination-nav__arrow--disabled" aria-hidden="true">
                    <span class="sr-only">{{ __('pagination.next') }}</span>
                    <svg class="size-5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif