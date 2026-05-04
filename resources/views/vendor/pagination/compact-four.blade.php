@if ($paginator->hasPages())
    <nav aria-label="Pagination Navigation">
        <ul class="pagination mb-0 mb-pagination-theme">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <span class="page-link" aria-hidden="true">&lsaquo;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a>
                </li>
            @endif

            @php
                $lastPage = $paginator->lastPage();
                $current = $paginator->currentPage();
                $window = 2;
                $start = max(1, $current - $window);
                $end = min($lastPage, $current + $window);

                $pages = collect([1])
                    ->merge(range($start, $end))
                    ->merge([$lastPage])
                    ->filter(fn ($page) => $page >= 1 && $page <= $lastPage)
                    ->unique()
                    ->sort()
                    ->values();

                $previousPage = null;
            @endphp

            {{-- Dynamic compact page numbers: 1 ... current-2..current+2 ... n --}}
            @foreach ($pages as $page)
                @if (!is_null($previousPage) && $page - $previousPage > 1)
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">...</span>
                    </li>
                @endif

                @if ($page == $paginator->currentPage())
                    <li class="page-item active" aria-current="page"><span class="page-link bg-theme-primary border-theme-primary">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link text-theme-primary" href="{{ $paginator->url($page) }}">{{ $page }}</a></li>
                @endif

                @php $previousPage = $page; @endphp
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <span class="page-link" aria-hidden="true">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
