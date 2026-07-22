@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination Navigation">
    <ul class="pagination">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
        <li class="page-item disabled" aria-disabled="true">
            <span class="page-link" style="font-size: 16px !important; font-weight: bold !important;">‹</span>
        </li>
        @else
        <li class="page-item">
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" style="font-size: 16px !important; font-weight: bold !important;">
                ‹
            </a>
        </li>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
        <li class="page-item">
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" style="font-size: 16px !important; font-weight: bold !important;">›</a>
        </li>
        @else
        <li class="page-item disabled" aria-disabled="true">
            <span class="page-link" style="font-size: 16px !important; font-weight: bold !important;">›</span>
        </li>
        @endif
    </ul>
</nav>
@endif