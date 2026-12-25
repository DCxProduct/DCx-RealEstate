@if($paginator->lastPage() > 1)
@php
    $current = $paginator->currentPage();
    $last = $paginator->lastPage();
    if ($last <= 5) {
        $pages = collect(range(1, $last));
    } elseif ($current <= 3) {
        $pages = collect([1, 2, 3, $last]);
    } elseif ($current >= ($last - 2)) {
        $pages = collect([1, $last - 2, $last - 1, $last]);
    } else {
        $pages = collect([1, $current - 1, $current, $current + 1, $last]);
    }

    $pages = $pages
        ->filter(fn ($page) => $page >= 1 && $page <= $last)
        ->unique()
        ->sort()
        ->values();
@endphp
<div class="property-rental-pagination">
    <a href="{{ $paginator->previousPageUrl() ?: '#' }}" class="property-rental-pagination-link {{ $paginator->onFirstPage() ? 'is-disabled' : '' }}" aria-label="{{ __('Previous page') }}">
        <i class="bi bi-chevron-left"></i>
    </a>
    @foreach($pages as $page)
        @if($loop->index > 0 && $page - $pages[$loop->index - 1] > 1)
            <span class="property-rental-pagination-link is-disabled">...</span>
        @endif
        <a href="{{ $paginator->url($page) }}" class="property-rental-pagination-link {{ $page === $current ? 'is-active' : '' }}">{{ $page }}</a>
    @endforeach
    <a href="{{ $paginator->nextPageUrl() ?: '#' }}" class="property-rental-pagination-link {{ $paginator->hasMorePages() ? '' : 'is-disabled' }}" aria-label="{{ __('Next page') }}">
        <i class="bi bi-chevron-right"></i>
    </a>
</div>
@endif
