@if ($paginator->hasPages())
    <nav class="pagination-wrapper d-none d-sm-flex w-100 align-items-center justify-content-between">
        {{-- Vorheriger Button --}}
        <div>
            <ul class="pagination mb-0">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link" aria-hidden="true">@lang('pagination.previous')</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                           aria-label="@lang('pagination.previous')">@lang('pagination.previous')</a>
                    </li>
                @endif
            </ul>
        </div>

        {{-- Mittig: Ergebnisse --}}
        <div class="text-center small text-muted">
            Zeige
            <span class="fw-semibold">{{ $paginator->firstItem() }}</span>
            von
            <span class="fw-semibold">{{ $paginator->lastItem() }}</span>
            bis
            <span class="fw-semibold">{{ $paginator->total() }}</span>
            Ergebnisse
        </div>

        {{-- Nächster Button & Seitenzahlen --}}
        <div>
            <ul class="pagination mb-0">
                {{-- Seitenzahlen --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page === $paginator->currentPage())
                                <li class="page-item active" aria-current="page"><span
                                        class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                           aria-label="@lang('pagination.next')">@lang('pagination.next')</a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link" aria-hidden="true">@lang('pagination.next')</span>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
@endif
