
@extends($role === 'admin' ? 'admin.layouts.admin' : 'layouts.app')

@section('title', 'Service Reports')
@section('page_title', 'Service Reports')

@push('styles')

<style>
    /* ========================================
       FIXMOTO SERVICE REPORTS
    ======================================== */

    .report-page {
        width: 100%;
        min-width: 0;
        padding: 20px 24px;
        box-sizing: border-box;
        color: #171717;
    }

    /* PAGE HEADER */

    .report-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .report-kicker {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        color: #c90000;
        margin-bottom: 5px;
    }

    .report-header h1 {
        font-size: 26px;
        font-weight: 800;
        margin: 0 0 5px;
        line-height: 1.3;
    }

    .report-header p {
        color: #737373;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    /* BUTTONS */

    .report-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 16px;
        border: 1px solid transparent;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-sizing: border-box;
        transition: background .2s ease;
        white-space: nowrap;
    }

    .report-button svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .report-button-primary {
        background: #c90000;
        color: #ffffff;
        border-color: #c90000;
    }

    .report-button-primary:hover {
        background: #a50000;
        color: #ffffff;
        border-color: #a50000;
    }

    .report-button-secondary {
        background: #ffffff;
        color: #404040;
        border-color: #dddddd;
    }

    .report-button-secondary:hover {
        background: #f5f5f5;
        border-color: #bdbdbd;
    }

    .report-button:focus-visible {
        outline: 3px solid #737373;
        outline-offset: 2px;
    }

    /* SUMMARY CARDS */

    .report-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 10px;
    }

    .report-stat {
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        padding: 14px;
        min-width: 0;
        position: relative;
        overflow: hidden;
        transition: border-color .2s ease;
    }

    .report-stat:hover {
        border-color: #bdbdbd;
    }

    .report-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 12px;
    }

    .report-stat-label {
        color: #737373;
        font-size: 12px;
        font-weight: 650;
        line-height: 1.4;
    }

    .report-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        color: #525252;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 8px;
    }

    .report-stat-icon svg {
        width: 16px;
        height: 16px;
    }

    .report-stat-value {
        font-size: 25px;
        font-weight: 800;
        line-height: 1.25;
        overflow-wrap: anywhere;
        font-variant-numeric: tabular-nums;
    }

    .report-stat.completed {
        border-bottom: 3px solid #16a34a;
    }

    .report-stat.completed .report-stat-value {
        color: #15803d;
    }

    .report-stat.completed .report-stat-icon {
        background: #dcfce7;
        color: #15803d;
    }

    .report-stat.pending {
        border-bottom: 3px solid #d97706;
    }

    .report-stat.pending .report-stat-value {
        color: #b45309;
    }

    .report-stat.pending .report-stat-icon {
        background: #fef3c7;
        color: #b45309;
    }

    .report-stat.cancelled {
        border-bottom: 3px solid #dc2626;
    }

    .report-stat.cancelled .report-stat-value {
        color: #dc2626;
    }

    .report-stat.cancelled .report-stat-icon {
        background: #fee2e2;
        color: #dc2626;
    }

    .report-stat.expired {
        border-bottom: 3px solid #64748b;
    }

    .report-stat.expired .report-stat-value {
        color: #475569;
    }

    .report-stat.expired .report-stat-icon {
        color: #475569;
        background: #f1f5f9;
    }

    .report-stat.average-arrival-wait .report-stat-value {
        font-size: 19px;
    }

    .report-summary-note {
        color: #737373;
        font-size: 12px;
        line-height: 1.6;
        margin: 0 0 18px;
    }

    /* CONTENT PANELS */

    .report-panel {
        padding: 18px;
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 14px;
        margin-bottom: 18px;
        min-width: 0;
    }

    .report-panel-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }

    .report-panel-icon {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 9px;
        color: #c90000;
        background: #fff0f0;
    }

    .report-panel-icon svg {
        width: 19px;
        height: 19px;
    }

    .report-panel-title h2 {
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 4px;
    }

    .report-panel-title p {
        color: #737373;
        font-size: 12px;
        margin: 0;
        line-height: 1.5;
    }

    /* FILTERING */

    .report-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .report-field {
        display: flex;
        flex-direction: column;
        min-width: 0;
        gap: 6px;
    }

    .report-field label {
        font-size: 12px;
        font-weight: 650;
        color: #404040;
    }

    .report-field input,
    .report-field select {
        width: 100%;
        min-width: 0;
        height: 42px;
        padding: 0 11px;
        border: 1px solid #d4d4d4;
        border-radius: 8px;
        background: #ffffff;
        color: #171717;
        font-size: 13px;
        box-sizing: border-box;
        outline: none;
        transition: border-color .2s ease;
    }

    .report-field input:hover,
    .report-field select:hover {
        border-color: #a3a3a3;
    }

    .report-field input:focus,
    .report-field select:focus {
        border-color: #c90000;
        box-shadow: 0 0 0 3px rgba(201, 0, 0, .08);
    }

    .report-field select {
        cursor: pointer;
    }

    .report-filter-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 14px;
        margin-top: 14px;
        border-top: 1px solid #eeeeee;
    }

    /* RECORD COUNT */

    .report-record-count {
        display: inline-flex;
        align-items: center;
        background: #f5f5f5;
        color: #525252;
        font-size: 12px;
        font-weight: 650;
        padding: 7px 11px;
        border-radius: 20px;
        white-space: nowrap;
        margin-left: auto;
    }

    /* TABLES */

    .report-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #e5e5e5;
        border-radius: 10px;
        scrollbar-width: thin;
        scrollbar-color: #c4c4c4 #f5f5f5;
    }

    .report-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
        font-size: 12px;
    }

    .report-performance-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .report-table th,
    .report-performance-table th {
        background: #f7f7f7;
        color: #525252;
        padding: 12px;
        text-align: left;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .2px;
        border-bottom: 1px solid #e5e5e5;
        white-space: nowrap;
    }

    .report-table td,
    .report-performance-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #eeeeee;
        vertical-align: middle;
        line-height: 1.6;
        color: #404040;
    }

    .report-table tbody tr:last-child td,
    .report-performance-table tbody tr:last-child td {
        border-bottom: none;
    }

    .report-table tbody tr:hover,
    .report-performance-table tbody tr:hover {
        background: #fafafa;
    }

    .report-reference {
        font-weight: 750;
        white-space: nowrap;
    }

    .report-reference a {
        color: #c90000;
        text-decoration: none;
    }

    .report-reference a:hover {
        text-decoration: underline;
    }

    .report-muted {
        display: block;
        color: #737373;
        font-size: 11px;
        margin-top: 4px;
        line-height: 1.5;
    }

    /* STATUS BADGES */

    .report-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-status::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .report-status.completed {
        color: #15803d;
        background: #dcfce7;
    }

    .report-status.pending {
        color: #a16207;
        background: #fef3c7;
    }

    .report-status.cancelled {
        color: #b91c1c;
        background: #fee2e2;
    }

    .report-status.expired {
        color: #475569;
        background: #f1f5f9;
    }

    /* SERVICE BREAKDOWN */

    .report-service-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 24px;
    }

    .report-service-item {
        min-width: 0;
        padding: 12px;
        border: 1px solid #eeeeee;
        border-radius: 10px;
    }

    .report-service-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 9px;
    }

    .report-service-count {
        font-size: 12px;
        font-weight: 750;
        background: #fff0f0;
        color: #c90000;
        padding: 4px 8px;
        border-radius: 6px;
    }

    .report-service-track {
        width: 100%;
        height: 7px;
        background: #eeeeee;
        border-radius: 20px;
        overflow: hidden;
    }

    .report-service-progress {
        height: 100%;
        background: linear-gradient(
            90deg,
            #b90000,
            #ef4444
        );
        border-radius: 20px;
    }

    /* EMPTY STATE */

    .report-empty {
        text-align: center;
        color: #737373;
        padding: 40px 20px !important;
    }

    .report-empty-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        background: #f5f5f5;
        color: #737373;
        border-radius: 12px;
    }

    .report-empty-icon svg {
        width: 24px;
        height: 24px;
    }

    .report-empty h3 {
        margin: 0 0 6px;
        color: #404040;
        font-size: 15px;
        font-weight: 700;
    }

    .report-empty p {
        font-size: 12px;
        margin: 0 0 14px;
    }

    /* PAGINATION */

    .report-pagination {
        margin-top: 16px;
    }

    /* VALIDATION */

    .report-error {
        padding: 12px 16px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        color: #b91c1c;
        font-size: 13px;
        margin-bottom: 18px;
    }

    /* RESPONSIVE DESIGN */

    @@media (max-width: 1450px) {

        .report-stats {
            grid-template-columns: repeat(
                3,
                minmax(0, 1fr)
            );
        }

    }

    @@media (max-width: 1200px) {

        .report-filter-grid {
            grid-template-columns: repeat(
                3,
                minmax(0, 1fr)
            );
        }

    }

    @@media (max-width: 900px) {

        .report-page {
            padding: 16px;
        }

        .report-filter-grid,
        .report-stats {
            grid-template-columns: repeat(
                2,
                minmax(0, 1fr)
            );
        }

        .report-service-grid {
            grid-template-columns: 1fr;
        }

    }

    @@media (max-width: 560px) {

        .report-page {
            padding: 12px;
        }

        .report-header {
            gap: 14px;
        }

        .report-header h1 {
            font-size: 22px;
        }

        .report-header > a {
            width: 100%;
        }

        .report-panel {
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 14px;
        }

        .report-filter-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .report-stats {
            grid-template-columns: repeat(
                2,
                minmax(0, 1fr)
            );
            gap: 8px;
        }

        .report-stat {
            padding: 12px;
        }

        .report-stat-value {
            font-size: 21px;
        }

        .report-stat-label {
            font-size: 11px;
        }

        .report-stat-icon {
            width: 26px;
            height: 26px;
        }

        .report-stat-icon svg {
            width: 14px;
            height: 14px;
        }

        .report-filter-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .report-filter-actions .report-button {
            width: 100%;
            font-size: 12px;
            padding: 10px 8px;
        }

        .report-record-count {
            display: none;
        }

    }

    @@media (prefers-reduced-motion: reduce) {

        .report-page *,
        .report-page *::before,
        .report-page *::after {
            transition: none !important;
        }

    }

    /* REPORT SEARCH BAR */

    .report-search-section {
        margin-bottom: 18px;
    }

    .report-search-label {
        display: block;
        font-size: 13px;
        font-weight: 650;
        color: #404040;
        margin-bottom: 8px;
    }

    .report-search-box {
        display: flex;
        align-items: center;
        position: relative;
        width: 100%;
        border: 1px solid #d4d4d4;
        border-radius: 10px;
        background: #ffffff;
        transition: .2s ease;
    }

    .report-search-box:hover {
        border-color: #a3a3a3;
    }

    .report-search-box:focus-within {
        border-color: #c90000;
        box-shadow: 0 0 0 3px rgba(201,0,0,.08);
    }

    .report-search-icon {
        position: absolute;
        left: 14px;
        display: flex;
        align-items: center;
        color: #737373;
        pointer-events: none;
    }

    .report-search-icon svg {
        width: 19px;
        height: 19px;
    }

    .report-search-input {
        width: 100%;
        min-width: 0;
        height: 46px;
        padding: 0 45px 0 44px;
        background: transparent;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        border-radius: 10px;
        box-sizing: border-box;
        font-size: 13px;
        color: #171717;
    }

    .report-search-input::placeholder {
        color: #737373;
    }

    .report-search-input::-webkit-search-cancel-button {
        display: none;
    }

    .report-search-clear {
        position: absolute;
        right: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border: none;
        border-radius: 7px;
        background: #f5f5f5;
        color: #737373;
        cursor: pointer;
    }

    .report-search-clear:hover {
        background: #fee2e2;
        color: #c90000;
    }

    .report-search-clear svg {
        width: 16px;
        height: 16px;
    }

    .report-search-clear[hidden] {
        display: none !important;
    }

    .report-search-clear:focus-visible {
        outline: 2px solid #c90000;
        outline-offset: 2px;
    }

    .report-search-result {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        padding: 10px 12px;
        margin-top: 10px;
        background: #f8f8f8;
        border: 1px solid #eeeeee;
        border-radius: 8px;
        color: #525252;
        font-size: 12px;
    }

    .report-search-result strong {
        color: #171717;
    }

    @@media (max-width: 560px) {

        .report-search-input {
            font-size: 16px;
            height: 44px;
        }

        .report-search-section {
            margin-bottom: 14px;
        }

    }

</style>

@endpush

@push('styles')
<style>

    .fm-report-schedule {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
        min-width: 155px;
        padding: 5px 0;
        line-height: 1.5;
    }

    .fm-report-schedule-label {
        display: block;
        color: #737373;
        font-size: 11px;
        font-weight: 600;
    }

    .fm-report-schedule-date {
        display: block;
        color: #171717;
        font-size: 13px;
        font-weight: 750;
        white-space: nowrap;
    }

    .fm-report-schedule-time {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        background: #e8f5ed;
        border: 1px solid #c7e7d3;
        border-radius: 7px;
        color: #15803d;
        font-size: 13px;
        font-weight: 750;
        white-space: nowrap;
    }

    .fm-report-schedule-zone {
        font-size: 10px;
        color: #737373;
    }

    .fm-report-booked-date {
        width: 100%;
        margin-top: 7px;
        padding-top: 8px;
        border-top: 1px solid #eeeeee;
        color: #737373;
        font-size: 11px;
        line-height: 1.5;
    }

    .fm-report-roadside-date {
        min-width: 120px;
        font-size: 13px;
        line-height: 1.6;
        color: #262626;
    }

    @@media (max-width: 768px) {

        .fm-report-schedule {
            min-width: 140px;
        }

        .fm-report-schedule-date,
        .fm-report-schedule-time {
            font-size: 12px;
        }

    }

</style>

@endpush
@section('content')

@php

    $routeName = request()->route()->getName();

    $selectedStatus = $filters['status'] ?? 'all';

    $appliedFilters = \Illuminate\Support\Arr::except(
        $filters,
        [
            'print',
            'export',
            'page'
        ]
    );

    $printFilters = array_merge(
        $appliedFilters,
        ['print' => 1]
    );

    $csvFilters = array_merge(
        $appliedFilters,
        ['export' => 'csv']
    );

    $performanceTitle = $role === 'admin'
        ? 'Mechanic Shop Performance'
        : 'Mechanic Performance';

    $performanceName = $role === 'admin'
        ? 'Mechanic Shop'
        : 'Mechanic Name';

    $selectedEntity = match($role) {

        'admin' => !empty($filters['shop'])
            ? ($shops[$filters['shop']] ?? 'Unavailable shop')
            : 'All mechanic shops',

        'mechanic' => !empty($filters['mechanic'])
            ? ($mechanics[$filters['mechanic']] ?? 'Unavailable mechanic')
            : 'All mechanics',

        default => 'Your service records',

    };

    $maxServiceCount = empty($serviceBreakdown)
        ? 1
        : max(1, max($serviceBreakdown));

    $durationLabel = function ($seconds) {

        if ($seconds === null) {
            return 'Not recorded';
        }

        $seconds = max(0, (int) $seconds);

        $hours = intdiv($seconds, 3600);

        $minutes = intdiv($seconds % 3600, 60);

        $remaining = $seconds % 60;

        if ($hours > 0) {

            return $hours . ' hr '
                . $minutes . ' min';

        }

        if ($minutes > 0) {

            return $minutes . ' min '
                . $remaining . ' sec';

        }

        return $remaining . ' sec';

    };

    $statIcons = [

        'total-records' => 'clipboard-list',

        'completed' => 'check-circle',

        'pending' => 'clock',

        'cancelled' => 'x-circle',

        'expired' => 'timer-off',

        'average-arrival-wait' => 'timer',

    ];

@endphp

<div class="report-page">

    {{-- ======================================
         PAGE HEADER
    ======================================= --}}

    <div class="report-header">

        <div>

            <div class="report-kicker">

                RECORDS AND MONITORING

            </div>

            <h1>

                Service Reports

            </h1>

            <p>

                @if($role === 'admin')

                    Monitor mechanic shop performance
                    and service transactions.

                @elseif($role === 'mechanic')

                    Monitor your mechanics and their services.

                @else

                    Review and print your service transactions.

                @endif

            </p>

        </div>

        <div
    class="fm-report-export-actions"
    style="
        display:flex;
        flex-wrap:wrap;
        align-items:center;
        gap:10px;
        max-width:100%;
    "
>

    <a
        href="{{ route($routeName, $csvFilters) }}"
        class="report-button report-button-secondary"
        style="
            color:#166534;
            border-color:#bbd7c0;
            background:#ffffff;
        "
        title="Export all filtered records to CSV"
    >

        <i data-lucide="file-spreadsheet"></i>

        Export CSV

    </a>

<a
            href="{{ route($routeName, $printFilters) }}"
            target="_blank"
            rel="noopener"
            class="report-button report-button-primary"
        >

            <i data-lucide="printer"></i>

            Print Report

        </a>

</div>


    </div>

    {{-- ======================================
         VALIDATION ERRORS
    ======================================= --}}

    @if($errors->any())

        <div class="report-error" role="alert">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif

    {{-- ======================================
         REPORT SUMMARY CARDS
    ======================================= --}}

    <div class="report-stats">

        @foreach($stats as $label => $value)

            @continue(
                in_array(
                    strtolower(trim($label)),
                    [
                        'average arrival wait',
                        'average waiting time',
                        'average wait',
                    ],
                    true
                )
            )

            @php

                $statClass =
                    \Illuminate\Support\Str::slug($label);

                $statIcon =
                    $statIcons[$statClass]
                    ?? 'bar-chart-3';

            @endphp

            <div class="report-stat {{ $statClass }}">

                <div class="report-stat-top">

                    <div class="report-stat-label">

                        {{ $label }}

                    </div>

                    <div class="report-stat-icon">

                        <i
                            data-lucide="{{ $statIcon }}"
                            aria-hidden="true"
                        ></i>

                    </div>

                </div>

                <div class="report-stat-value">

                    {{ $value }}

                </div>

            </div>

        @endforeach

    </div>

    <p class="report-summary-note">

        Overall status summary for {{ $selectedEntity }}.
        Summary cards include all report statuses within
        the other applied filters.

    </p>

    {{-- ======================================
         FILTER SERVICE RECORDS
    ======================================= --}}

    <section class="report-panel">

        <div class="report-panel-title">

            <div class="report-panel-icon">

                <i data-lucide="sliders-horizontal"></i>

            </div>

            <div>

                <h2>

                    Filter Service Records

                </h2>

                <p>

                    Calapan City &middot; Refine records by
                    location, service or date.

                </p>

            </div>

        </div>

        <form
            method="GET"
            action="{{ route($routeName) }}"
        >

            
            {{-- GLOBAL REPORT SEARCH --}}

            <div class="report-search-section">

                <label
                    for="report-search"
                    class="report-search-label"
                >
                    Search Service Records
                </label>

                <div class="report-search-box">

                    <span class="report-search-icon">

                        <svg
                            width="19"
                            height="19"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >

                            <circle
                                cx="11"
                                cy="11"
                                r="8"
                            />

                            <path d="m21 21-4.35-4.35"/>

                        </svg>

                    </span>

                    <input

                        type="search"

                        id="report-search"

                        name="search"

                        class="report-search-input"

                        value="{{ $filters['search'] ?? '' }}"

                        placeholder="{{ match($role) {

                            'admin' =>
                                'Search reference, rider, mechanic shop, service...',

                            'mechanic' =>
                                'Search reference, rider, mechanic, service...',

                            default =>
                                'Search reference, mechanic, vehicle, service...',

                        } }}"

                        maxlength="150"

                        autocomplete="off"

                    >

                    <button

                        type="button"

                        id="report-search-clear"

                        class="report-search-clear"

                        aria-label="Clear search"

                        @if(empty($filters['search']))
                            hidden
                        @endif

                    >

                        <svg
                            width="16"
                            height="16"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >

                            <path d="M18 6 6 18"/>

                            <path d="m6 6 12 12"/>

                        </svg>

                    </button>

                </div>

                @if(!empty($filters['search']))

                    <div class="report-search-result">

                        Showing

                        <strong>

                            {{ $records->total() }}

                        </strong>

                        matching records for

                        <strong>

                            "{{ $filters['search'] }}"

                        </strong>

                    </div>

                @endif

            </div>

<div class="report-filter-grid">

    {{-- SERVICE TYPE FILTER --}}

    <div class="report-field">

        <label for="report-service-type">

            Service Type

        </label>

        <select
            name="service_type"
            id="report-service-type"
        >

            <option
                value="all"
                @selected(
                    ($filters['service_type'] ?? 'all')
                    === 'all'
                )
            >

                All Services

            </option>

            <option
                value="roadside"
                @selected(
                    ($filters['service_type'] ?? 'all')
                    === 'roadside'
                )
            >

                Request Help

            </option>

            <option
                value="appointment"
                @selected(
                    ($filters['service_type'] ?? 'all')
                    === 'appointment'
                )
            >

                Appointments

            </option>

        </select>

    </div>


                {{-- BARANGAY FILTER --}}

                <div class="report-field">

                    <label for="report-barangay">

                        Barangay

                    </label>

                    <select
                        name="barangay"
                        id="report-barangay"
                    >

                        <option value="">

                            All barangays

                        </option>

                        @foreach($barangays as $barangay)

                            <option

                                value="{{ $barangay->id }}"

                                @selected(
                                    (string) ($filters['barangay'] ?? '')
                                    === (string) $barangay->id
                                )

                            >

                                {{ $barangay->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- VEHICLE TYPE FILTER --}}

                <div class="report-field">

                    <label for="report-vehicle">

                        Vehicle Type

                    </label>

                    <select
                        name="vehicle"
                        id="report-vehicle"
                    >

                        <option value="">

                            All vehicles

                        </option>

                        @if(
                            !empty($filters['vehicle'])
                            && !isset(
                                $vehicles[$filters['vehicle']]
                            )
                        )

                            <option
                                value="{{ $filters['vehicle'] }}"
                                selected
                            >

                                {{ $filters['vehicle'] }}

                            </option>

                        @endif

                        @foreach($vehicles as $value => $label)

                            <option

                                value="{{ $value }}"

                                @selected(
                                    (string) ($filters['vehicle'] ?? '')
                                    === (string) $value
                                )

                            >

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- ADMIN: MECHANIC SHOP FILTER --}}

                @if($role === 'admin')

                    <div class="report-field">

                        <label for="report-shop">

                            Mechanic Shop

                        </label>

                        <select
                            name="shop"
                            id="report-shop"
                        >

                            <option value="">

                                All mechanic shops

                            </option>

                            @foreach(
                                $shops as $shopId => $shopName
                            )

                                <option

                                    value="{{ $shopId }}"

                                    @selected(
                                        (string) ($filters['shop'] ?? '')
                                        === (string) $shopId
                                    )

                                >

                                    {{ $shopName }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                {{-- MECHANIC SHOP: MECHANIC NAME FILTER --}}

                @elseif($role === 'mechanic')

                    <div class="report-field">

                        <label for="report-mechanic">

                            Mechanic Name

                        </label>

                        <select
                            name="mechanic"
                            id="report-mechanic"
                        >

                            <option value="">

                                All mechanics

                            </option>

                            @foreach(
                                $mechanics as $memberId => $memberName
                            )

                                <option

                                    value="{{ $memberId }}"

                                    @selected(
                                        (string) ($filters['mechanic'] ?? '')
                                        === (string) $memberId
                                    )

                                >

                                    {{ $memberName }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                @endif

                {{-- SERVICE REQUESTED FILTER --}}

                <div class="report-field">

                    <label for="report-service">

                        Service Requested

                    </label>

                    <select
                        name="service"
                        id="report-service"
                    >

                        <option value="">

                            All services

                        </option>

                        @if(
                            !empty($filters['service'])
                            && !isset(
                                $services[$filters['service']]
                            )
                        )

                            <option
                                value="{{ $filters['service'] }}"
                                selected
                            >

                                {{ $filters['service'] }}

                            </option>

                        @endif

                        @foreach($services as $value => $label)

                            <option

                                value="{{ $value }}"

                                @selected(
                                    (string) ($filters['service'] ?? '')
                                    === (string) $value
                                )

                            >

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- MECHANIC SPECIALIZATION FILTER --}}

                <div class="report-field">

                    <label for="report-specialization">

                        Mechanic Specialization

                    </label>

                    <select
                        name="specialization"
                        id="report-specialization"
                    >

                        <option value="">

                            All specializations

                        </option>

                        @if(
                            !empty($filters['specialization'])
                            && !isset(
                                $specializationOptions[
                                    $filters['specialization']
                                ]
                            )
                        )

                            <option

                                value="{{ $filters['specialization'] }}"

                                selected

                            >

                                {{ $filters['specialization'] }}

                            </option>

                        @endif

                        @foreach(
                            $specializationOptions as $value => $label
                        )

                            <option

                                value="{{ $value }}"

                                @selected(
                                    (string) ($filters['specialization'] ?? '')
                                    === (string) $value
                                )

                            >

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- SERVICE STATUS FILTER --}}

                <div class="report-field">

                    <label for="report-status">

                        Service Status

                    </label>

                    <select
                        name="status"
                        id="report-status"
                    >

                        @foreach([

                            'all' => 'All Statuses',

                            'completed' => 'Completed',

                            'pending' => 'Pending',

                            'cancelled' => 'Cancelled',

                            'expired' => 'Expired',

                        ] as $value => $label)

                            <option

                                value="{{ $value }}"

                                @selected(
                                    $selectedStatus === $value
                                )

                            >

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- DATE FROM --}}

                <div class="report-field">

                    <label for="report-from">

                        Date From

                    </label>

                    <input
                        type="date"
                        name="from"
                        id="report-from"
                        value="{{ $filters['from'] ?? '' }}"
                    >

                </div>

                {{-- DATE TO --}}

                <div class="report-field">

                    <label for="report-to">

                        Date To

                    </label>

                    <input
                        type="date"
                        name="to"
                        id="report-to"
                        value="{{ $filters['to'] ?? '' }}"
                    >

                </div>

            </div>

            {{-- FILTER ACTIONS --}}

            <div class="report-filter-actions">

                <a

                    href="{{ route($routeName) }}"

                    class="report-button report-button-secondary"

                >

                    <i data-lucide="rotate-ccw"></i>

                    Reset Filters

                </a>

                <button

                    type="submit"

                    class="report-button report-button-primary"

                >

                    <i data-lucide="filter"></i>

                    Apply Filters

                </button>

            </div>

        </form>

    </section>

    {{-- ======================================
         SERVICE RECORDS TABLE
    ======================================= --}}

    <section class="report-panel">

        <div class="report-panel-title">

            <div class="report-panel-icon">

                <i data-lucide="clipboard-list"></i>

            </div>

            <div>

                <h2>

                    {{ ucfirst($selectedStatus) }}
                    Service Records

                </h2>

                <p>

                    View detailed roadside assistance and appointment
                    transactions.

                </p>

            </div>

            <div class="report-record-count">

                {{ $records->total() }} records

            </div>

        </div>

        <div class="report-table-wrap">

            <table class="report-table">

                <thead>

                    <tr>

                        <th>Reference</th>

                        <th>
    @if(($filters['service_type'] ?? 'all') === 'appointment')

        Appointment Date &amp; Time

    @elseif(($filters['service_type'] ?? 'all') === 'roadside')

        Request Date &amp; Time

    @else

        Service Date &amp; Time

    @endif
</th>

                        <th>Rider</th>

                        <th>Mechanic Shop</th>

                        @if($role !== 'admin')

                            <th>Mechanic Name</th>

                        @endif

                        <th>Requested Service</th>

                        <th>Specialization</th>

                        <th>Barangay / City</th>

                        <th>Vehicle</th>

                        

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($records as $record)

                        <tr>

                            {{-- REFERENCE NUMBER --}}

                            <td class="report-reference">

                                @if(
                                    ($record['service_type'] ?? 'roadside')
                                        === 'roadside'
                                    && $role === 'rider'
                                    && \Illuminate\Support\Facades\Route::has(
                                        'rider.requests.show'
                                    )
                                )

                                    <a href="{{ route(
                                        'rider.requests.show',
                                        $record['id']
                                    ) }}">

                                        {{ $record['reference'] }}

                                    </a>

                                @else

                                    {{ $record['reference'] }}

                                @endif

                                <span class="report-muted">

                                    {{ $record['type_label']
                                        ?? 'Request Help' }}

                                </span>

                                

                            </td>

                            {{-- DATE AND TIME --}}

                            <td>

                                {{-- FM_REPORT_SCHEDULE_DISPLAY --}}

@if(($record['service_type'] ?? 'roadside') === 'appointment')

    @php

        $reportScheduleText = trim(
            preg_replace(
                '/\s+PHT$/i',
                '',
                $record['scheduled_at'] ?? ''
            )
        );

        $reportSchedule = null;

        if ($reportScheduleText !== '') {

            try {

                $reportSchedule =
                    \Carbon\CarbonImmutable::parse(
                        $reportScheduleText,
                        'Asia/Manila'
                    );

            } catch (\Throwable $exception) {

                $reportSchedule = null;

            }

        }

    @endphp

    <div class="fm-report-schedule">

        @if($reportSchedule)

            <span class="fm-report-schedule-label">

                Appointment Date

            </span>

            <strong class="fm-report-schedule-date">

                {{ $reportSchedule->format('M d, Y') }}

            </strong>

            <span class="fm-report-schedule-label">

                Appointment Time

            </span>

            <strong class="fm-report-schedule-time">

                {{ $reportSchedule->format('h:i A') }}

            </strong>

            <small class="fm-report-schedule-zone">

                Philippine Time

            </small>

        @else

            <span>

                Schedule not recorded

            </span>

        @endif

        <div class="fm-report-booked-date">

            <small>

                Booked on:

                {{ $record['date'] }}

            </small>

        </div>

    </div>

@else

    <div class="fm-report-roadside-date">

        {{ $record['date'] }}

    </div>

@endif

                            </td>

                            {{-- RIDER NAME --}}

                            <td>

                                {{ $record['rider'] }}

                            </td>

                            {{-- MECHANIC SHOP --}}

                            <td>

                                <strong>

                                    {{ $record['shop'] }}

                                </strong>

                            </td>

                            {{-- ASSIGNED MECHANIC --}}

                            @if($role !== 'admin')

                                <td>

                                    {{ $record['member'] }}

                                </td>

                            @endif

                            {{-- REQUESTED SERVICE --}}

                            <td>

                                {{ $record['services'] }}

                            </td>

                            {{-- MECHANIC SPECIALIZATION --}}

                            <td>

                                {{ $record['specialization'] }}

                            </td>

                            {{-- LOCATION --}}

                            <td>

                                {{ $record['barangay'] }}

                                <span class="report-muted">

                                    {{ $record['city'] }}

                                </span>

                            </td>

                            {{-- VEHICLE --}}

                            <td>

                                {{ $record['vehicle'] }}

                            </td>

                            

                            

                            {{-- SERVICE STATUS --}}

                            <td>

                                <span class="report-status {{ $record['report_status'] }}">

                                    {{ ucfirst(
                                        $record['report_status']
                                    ) }}

                                </span>

                                @if(
                                    $record['report_status']
                                        === 'pending'
                                    || ($record['service_type'] ?? '')
                                        === 'appointment'
                                )

                                    <span class="report-muted">

                                        {{ $record['status'] }}

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="{{ $role === 'admin' ? 9 : 10 }}"
                                class="report-empty"
                            >

                                <div class="report-empty-icon">

                                    <i data-lucide="search-x"></i>

                                </div>

                                <h3>

                                    No matching service records

                                </h3>

                                <p>

                                    Try changing or resetting
                                    your selected filters.

                                </p>

                                <a

                                    href="{{ route($routeName) }}"

                                    class="report-button report-button-secondary"

                                >

                                    Reset Filters

                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}

        @if($records->hasPages())

            <div class="report-pagination">

                {{ $records->onEachSide(1)->links('reports.pagination') }}

            </div>

        @endif

    </section>

    {{-- ======================================
         ADMIN AND MECHANIC PERFORMANCE
    ======================================= --}}

    @if(in_array($role, ['admin', 'mechanic'], true))

        <section class="report-panel">

            <div class="report-panel-title">

                <div class="report-panel-icon">

                    <i data-lucide="{{ $role === 'admin'
                        ? 'store'
                        : 'users' }}"></i>

                </div>

                <div>

                    <h2>

                        {{ $performanceTitle }}

                    </h2>

                    <p>

                        Review service performance and completed transactions.

                    </p>

                </div>

            </div>

            <div class="report-table-wrap">

                <table class="report-performance-table">

                    <thead>

                        <tr>

                            <th>{{ $performanceName }}</th>

                            <th>Total Records</th>

                            <th>Completed</th>

                            <th>Pending</th>

                            <th>Cancelled</th>

                            

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($performanceBreakdown as $item)

                            <tr>

                                {{-- SHOP OR MECHANIC NAME --}}

                                <td>

                                    <strong>

                                        {{ $item['name'] }}

                                    </strong>

                                </td>

                                {{-- TOTAL RECORDS --}}

                                <td>

                                    {{ $item['total'] }}

                                </td>

                                {{-- COMPLETED --}}

                                <td>

                                    <span class="report-status completed">

                                        {{ $item['completed'] }}

                                    </span>

                                </td>

                                {{-- PENDING --}}

                                <td>

                                    <span class="report-status pending">

                                        {{ $item['pending'] }}

                                    </span>

                                </td>

                                {{-- CANCELLED --}}

                                <td>

                                    <span class="report-status cancelled">

                                        {{ $item['cancelled'] }}

                                    </span>

                                </td>

                                

                                

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="5"
                                    class="report-empty"
                                >

                                    <div class="report-empty-icon">

                                        <i data-lucide="bar-chart-3"></i>

                                    </div>

                                    <h3>

                                        No performance records

                                    </h3>

                                    <p>

                                        No performance data matches
                                        your current filters.

                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    @endif

    {{-- ======================================
         SERVICE BREAKDOWN
    ======================================= --}}

    <section class="report-panel">

        <div class="report-panel-title">

            <div class="report-panel-icon">

                <i data-lucide="wrench"></i>

            </div>

            <div>

                <h2>

                    Service Breakdown

                </h2>

                <p>

                    {{ ucfirst($selectedStatus) }}
                    requests for {{ $selectedEntity }}

                </p>

            </div>

        </div>

        @if(count($serviceBreakdown) > 0)

            <div class="report-service-grid">

                @foreach($serviceBreakdown as $serviceName => $count)

                    <div class="report-service-item">

                        <div class="report-service-label">

                            <span>

                                {{ $serviceName }}

                            </span>

                            <span class="report-service-count">

                                {{ $count }}

                            </span>

                        </div>

                        <div class="report-service-track">

                            <div

                                class="report-service-progress"

                                style="width: {{ min(
                                    100,
                                    ($count / $maxServiceCount) * 100
                                ) }}%"

                            ></div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="report-empty">

                <div class="report-empty-icon">

                    <i data-lucide="wrench"></i>

                </div>

                <h3>

                    No service breakdown available

                </h3>

                <p>

                    No service records match
                    your selected filters.

                </p>

            </div>

        @endif

        <p
            class="report-muted"
            style="margin-top: 14px;"
        >

            Requests with multiple services may be counted
            under multiple service categories.

        </p>

    </section>

</div>

@endsection

@push('scripts')

<script>

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            /*
            |--------------------------------------------------------------------------
            | DATE RANGE VALIDATION
            |--------------------------------------------------------------------------
            */

            const from =
                document.getElementById('report-from');

            const to =
                document.getElementById('report-to');

            if (from && to) {

                function updateDateRange() {

                    to.min = from.value || '';

                    from.max = to.value || '';

                }

                from.addEventListener(
                    'change',
                    updateDateRange
                );

                to.addEventListener(
                    'change',
                    updateDateRange
                );

                updateDateRange();

            }

            /*
            |--------------------------------------------------------------------------
            | INITIALIZE LUCIDE ICONS
            |--------------------------------------------------------------------------
            */

            if (window.lucide) {

                window.lucide.createIcons();

            }

        }
    );

</script>

@endpush


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput =
        document.getElementById('report-search');

    const clearButton =
        document.getElementById('report-search-clear');

    if (!searchInput || !clearButton) {

        return;

    }

    const form = searchInput.closest('form');

    function updateClearButton() {

        clearButton.hidden =
            searchInput.value.trim().length === 0;

    }

    searchInput.addEventListener(
        'input',
        updateClearButton
    );

    clearButton.addEventListener('click', function () {

        searchInput.value = '';

        updateClearButton();

        if (form) {

            form.requestSubmit();

        }

    });

    updateClearButton();

});

</script>

@endpush
