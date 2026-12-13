<style>

.fm-report-pagination,
.fm-report-pagination * {
    box-sizing: border-box;
}

.fm-report-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;

    width: 100%;
    min-width: 0;

    padding: 18px 0 4px;
    margin-top: 10px;

    border-top: 1px solid #e5e7eb;
}

.report-pagination {
    width: 100%;
    min-width: 0;
}

.fm-pagination-summary {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.fm-pagination-results {
    font-size: 13px;
    color: #64748b;
    line-height: 1.5;
}

.fm-pagination-results strong {
    color: #171717;
    font-weight: 750;
}

.fm-pagination-page-info {
    font-size: 11px;
    color: #6b7280;
}

.fm-pagination-controls {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 6px;
}

.fm-page-link {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    gap: 6px;

    width: auto !important;
    min-width: 38px;
    min-height: 38px;

    padding: 8px 11px;

    border: 1px solid #e5e7eb;
    border-radius: 8px;

    background: #ffffff;
    color: #374151;

    font-size: 13px;
    font-weight: 650;
    line-height: 1.3;

    text-decoration: none !important;
    white-space: nowrap;

    transition:
        background .15s ease,
        border-color .15s ease,
        color .15s ease;
}

.fm-page-link:hover {
    background: #fff1f2;
    color: #b90000;
    border-color: #fca5a5;
}

.fm-page-link:focus-visible {
    outline: 2px solid #dc0000;
    outline-offset: 3px;
}

.fm-page-link.active {
    background: #dc0000 !important;
    color: #ffffff !important;
    border-color: #dc0000 !important;
    font-weight: 750;
}

.fm-page-link.disabled {
    background: #f8f9fa;
    color: #9ca3af;
    border-color: #e5e7eb;
    cursor: not-allowed;
    pointer-events: none;
}

.fm-page-direction {
    padding: 8px 13px;
}

.fm-page-arrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;

    flex-shrink: 0;

    font-size: 20px;
    font-weight: 500;
    line-height: 1;
}

.fm-page-dots {
    padding: 6px;
    font-size: 13px;
    color: #64748b;
}

.fm-report-pagination svg {
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
}

@@media (max-width: 768px) {

    .fm-report-pagination {
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 14px;
    }

    .fm-pagination-summary {
        text-align: center;
    }

    .fm-pagination-controls {
        width: 100%;
        justify-content: center;
    }

    .fm-page-link {
        min-width: 40px;
        min-height: 40px;
    }

}

@@media (max-width: 380px) {

    .fm-pagination-controls {
        gap: 4px;
    }

    .fm-page-link {
        min-width: 34px;
        min-height: 38px;
        padding: 7px 9px;
        font-size: 12px;
    }

}

@@media print {

    .fm-report-pagination {
        display: none !important;
    }

}

</style>

@if($paginator->hasPages())

    <nav
        class="fm-report-pagination"
        aria-label="Report pagination"
    >

        {{-- RESULTS SUMMARY --}}

        <div class="fm-pagination-summary">

            <div class="fm-pagination-results">

                Showing

                <strong>
                    {{ $paginator->firstItem() ?? 0 }}
                </strong>

                to

                <strong>
                    {{ $paginator->lastItem() ?? 0 }}
                </strong>

                of

                <strong>
                    {{ number_format($paginator->total()) }}
                </strong>

                records

            </div>

            <span class="fm-pagination-page-info">

                Page {{ $paginator->currentPage() }}
                of {{ $paginator->lastPage() }}

            </span>

        </div>

        {{-- PAGINATION BUTTONS --}}

        <div class="fm-pagination-controls">

            {{-- PREVIOUS PAGE --}}

            @if($paginator->onFirstPage())

                <span
                    class="fm-page-link fm-page-direction disabled"
                    aria-disabled="true"
                >

                    <span
                        class="fm-page-arrow"
                        aria-hidden="true"
                    >
                        &lsaquo;
                    </span>

                    Previous

                </span>

            @else

                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    class="fm-page-link fm-page-direction"
                    rel="prev"
                    aria-label="Previous page"
                >

                    <span
                        class="fm-page-arrow"
                        aria-hidden="true"
                    >
                        &lsaquo;
                    </span>

                    Previous

                </a>

            @endif

            {{-- PAGE NUMBERS --}}

            @foreach($elements as $element)

                @if(is_string($element))

                    <span class="fm-page-dots">
                        {{ $element }}
                    </span>

                @endif

                @if(is_array($element))

                    @foreach($element as $page => $url)

                        @if($page == $paginator->currentPage())

                            <span
                                class="fm-page-link active"
                                aria-current="page"
                                aria-label="Current page, page {{ $page }}"
                            >

                                {{ $page }}

                            </span>

                        @else

                            <a
                                href="{{ $url }}"
                                class="fm-page-link"
                                aria-label="Go to page {{ $page }}"
                            >

                                {{ $page }}

                            </a>

                        @endif

                    @endforeach

                @endif

            @endforeach

            {{-- NEXT PAGE --}}

            @if($paginator->hasMorePages())

                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    class="fm-page-link fm-page-direction"
                    rel="next"
                    aria-label="Next page"
                >

                    Next

                    <span
                        class="fm-page-arrow"
                        aria-hidden="true"
                    >
                        &rsaquo;
                    </span>

                </a>

            @else

                <span
                    class="fm-page-link fm-page-direction disabled"
                    aria-disabled="true"
                >

                    Next

                    <span
                        class="fm-page-arrow"
                        aria-hidden="true"
                    >
                        &rsaquo;
                    </span>

                </span>

            @endif

        </div>

    </nav>

@endif