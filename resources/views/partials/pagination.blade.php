@if ($paginator->hasPages())
    <nav class="pager" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="pager-disabled">{{ __('site.courses.previous') }}</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">{{ __('site.courses.previous') }}</a>
        @endif
        <span>{{ __('site.courses.page', ['current' => $paginator->currentPage(), 'last' => $paginator->lastPage()]) }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}">{{ __('site.courses.next') }}</a>
        @else
            <span class="pager-disabled">{{ __('site.courses.next') }}</span>
        @endif
    </nav>
@endif
