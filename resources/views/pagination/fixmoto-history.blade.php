{{-- FM_CUSTOM_HISTORY_PAGINATION --}}

@if($paginator->hasPages())

    @once

        <style>

            /* PAGINATION CONTAINER */

            .fm-history-pager {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                width: 100%;
                padding: 18px 20px;
                margin: 20px 0;
                border: 1px solid #e5e7eb;
                border-radius: 14px;
                background: #ffffff;
                box-sizing: border-box;
            }

            .fm-history-pager * {
                box-sizing: border-box;
            }

            /* RECORD COUNTER */

            .fm-history-pager .fm-pager-info {
                margin: 0;
                color: #64748b;
                font-size: 13px;
                font-weight: 400;
                line-height: 1.7;
            }

            .fm-history-pager .fm-pager-info strong {
                color: #171717;
                font-weight: 700;
            }

            /* PAGINATION BUTTONS */

            .fm-history-pager .fm-pager-controls {
                display: flex !important;
                flex-wrap: wrap;
                align-items: center;
                justify-content: center;
                gap: 6px;
                margin: 0;
                padding: 0;
            }

            .fm-history-pager .fm-pager-button {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                gap: 6px;
                min-width: 38px;
                height: 38px;
                padding: 0 11px;
                margin: 0 !important;
                background: #ffffff;
                color: #475569;
                border: 1px solid #e2e5e9;
                border-radius: 8px;
                font-size: 13px;
                font-weight: 600;
                line-height: 1;
                text-decoration: none !important;
                white-space: nowrap;
                box-shadow: none;
                transition: background .15s ease,
                            border-color .15s ease;
            }

            .fm-history-pager a.fm-pager-button:hover {
                color: #c50912;
                border-color: #c50912;
                background: #fff1f2;
            }

            /* CURRENT PAGE */

            .fm-history-pager .fm-pager-button.is-current {
                color: #ffffff !important;
                background: #c50912 !important;
                border-color: #c50912 !important;
                font-weight: 750;
            }

            /* DISABLED BUTTON */

            .fm-history-pager .fm-pager-button.is-disabled {
                color: #a1a1aa !important;
                background: #f8fafc !important;
                border-color: #e5e7eb !important;
                cursor: not-allowed;
            }

            /* PREVIOUS AND NEXT ARROWS */

            .fm-history-pager .fm-pager-arrow {
                display: inline-block !important;
                width: auto !important;
                height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                font-size: 21px;
                font-weight: 500;
                line-height: 1;
                color: inherit;
                border: 0 !important;
                background: transparent !important;
            }

            /* PAGE SEPARATOR */

            .fm-history-pager .fm-pager-gap {
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                min-width: 24px;
                color: #94a3b8;
                border: 0 !important;
                background: transparent !important;
                font-size: 13px;
            }

            /* KEYBOARD ACCESSIBILITY */

            .fm-history-pager a:focus-visible {
                outline: 2px solid #c50912;
                outline-offset: 3px;
            }

            /* PAGE INFORMATION */

            .fm-history-pager .fm-page-indicator {
                width: 100%;
                margin: 0;
                text-align: center;
                color: #94a3b8;
                font-size: 11px;
                line-height: 1.5;
            }

            /* MOBILE RESPONSIVE */

            @media (max-width: 760px) {

                .fm-history-pager {
                    flex-direction: column;
                    justify-content: center;
                    padding: 15px 12px;
                    gap: 12px;
                }

                .fm-history-pager .fm-pager-info {
                    text-align: center;
                    font-size: 12px;
                }

                .fm-history-pager .fm-pager-controls {
                    width: 100%;
                    gap: 5px;
                }

                .fm-history-pager .fm-pager-button {
                    min-width: 34px;
                    height: 36px;
                    padding: 0 9px;
                    font-size: 12px;
                }

            }

        </style>

    @endonce

    @php

        $currentPage = $paginator->currentPage();

        $lastPage = $paginator->lastPage();

        // Show the first page, last page, and nearby pages.

        $visiblePages = collect([1, $lastPage])
            ->merge(
                range(
                    max(1, $currentPage - 1),
                    min($lastPage, $currentPage + 1)
                )
            )
            ->unique()
            ->sort()
            ->values();

        $previousPageNumber = 0;

    @endphp

    <div
        class="fm-history-pager"
        role="navigation"
        aria-label="History pagination"
    >

        {{-- RECORD INFORMATION --}}

        <p class="fm-pager-info">

            Showing

            <strong>{{ $paginator->firstItem() }}</strong>

            to

            <strong>{{ $paginator->lastItem() }}</strong>

            of

            <strong>{{ $paginator->total() }}</strong>

            records

        </p>

        <div class="fm-pager-controls">

            {{-- PREVIOUS PAGE --}}

            @if($paginator->onFirstPage())

                <span
                    class="fm-pager-button is-disabled"
                    aria-disabled="true"
                >

                    <span
                        class="fm-pager-arrow"
                        aria-hidden="true"
                    >&lsaquo;</span>

                    Previous

                </span>

            @else

                <a
                    class="fm-pager-button"
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    aria-label="Previous page"
                >

                    <span
                        class="fm-pager-arrow"
                        aria-hidden="true"
                    >&lsaquo;</span>

                    Previous

                </a>

            @endif

            {{-- PAGE NUMBERS --}}

            @foreach($visiblePages as $page)

                @if($previousPageNumber > 0 && $page > $previousPageNumber + 1)

                    <span
                        class="fm-pager-gap"
                        aria-hidden="true"
                    >

                        &hellip;

                    </span>

                @endif

                @if($page === $currentPage)

                    <span
                        class="fm-pager-button is-current"
                        aria-current="page"
                        aria-label="Current page, page {{ $page }}"
                    >

                        {{ $page }}

                    </span>

                @else

                    <a
                        class="fm-pager-button"
                        href="{{ $paginator->url($page) }}"
                        aria-label="Go to page {{ $page }}"
                    >

                        {{ $page }}

                    </a>

                @endif

                @php
                    $previousPageNumber = $page;
                @endphp

            @endforeach

            {{-- NEXT PAGE --}}

            @if($paginator->hasMorePages())

                <a
                    class="fm-pager-button"
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    aria-label="Next page"
                >

                    Next

                    <span
                        class="fm-pager-arrow"
                        aria-hidden="true"
                    >&rsaquo;</span>

                </a>

            @else

                <span
                    class="fm-pager-button is-disabled"
                    aria-disabled="true"
                >

                    Next

                    <span
                        class="fm-pager-arrow"
                        aria-hidden="true"
                    >&rsaquo;</span>

                </span>

            @endif

        </div>

        <p class="fm-page-indicator">

            Page {{ $currentPage }} of {{ $lastPage }}

        </p>

    </div>

@endif