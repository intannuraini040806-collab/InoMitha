@if ($paginator->hasPages())
    <nav class="im-pager" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <div class="im-pager-info">
            @if ($paginator->firstItem())
                Menampilkan <strong>{{ $paginator->firstItem() }}</strong>&ndash;<strong>{{ $paginator->lastItem() }}</strong>
                dari <strong>{{ $paginator->total() }}</strong> data
            @else
                Total <strong>{{ $paginator->total() }}</strong> data
            @endif
        </div>

        <div class="im-pager-links">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="im-page-btn is-disabled" aria-disabled="true" aria-label="Sebelumnya">
                    <x-icon name="chevron-left" size="17" />
                    <span>Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="im-page-btn" aria-label="Sebelumnya">
                    <x-icon name="chevron-left" size="17" />
                    <span>Sebelumnya</span>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="im-page-dots" aria-disabled="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="im-page-num is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="im-page-num">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="im-page-btn" aria-label="Berikutnya">
                    <span>Berikutnya</span>
                    <x-icon name="chevron-right" size="17" />
                </a>
            @else
                <span class="im-page-btn is-disabled" aria-disabled="true" aria-label="Berikutnya">
                    <span>Berikutnya</span>
                    <x-icon name="chevron-right" size="17" />
                </span>
            @endif
        </div>
    </nav>
@endif
