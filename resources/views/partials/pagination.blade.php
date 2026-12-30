@if ($paginator->hasPages())
    <nav class="pager" role="navigation" aria-label="Pagination">
        <p class="pager-info">
            Showing <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong> of <strong>{{ $paginator->total() }}</strong>
        </p>

        <div class="pager-links">
            @if ($paginator->onFirstPage())
                <span class="pager-btn" aria-disabled="true" aria-label="Previous page"><x-icon name="back" class="i" /></span>
            @else
                <a class="pager-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page"><x-icon name="back" class="i" /></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="pager-btn pager-gap" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="pager-btn pager-page active" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="pager-btn pager-page" href="{{ $url }}" aria-label="Page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="pager-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page"><x-icon name="back" class="i pager-next" /></a>
            @else
                <span class="pager-btn" aria-disabled="true" aria-label="Next page"><x-icon name="back" class="i pager-next" /></span>
            @endif
        </div>
    </nav>
@endif
