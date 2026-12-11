@extends('admin.layouts.app')
@section('title', 'Admin Dashboard - FIX-MOTO')
@section('page_title', 'Dashboard')

@section('content')

<style>
    #admin-dashboard {
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
    }

    #admin-dashboard .admin-stats {
        min-width: 0;
    }

    #admin-dashboard .admin-stats > * {
        min-width: 0;
    }

    #admin-dashboard .distribution-card {
        min-width: 0;
        width: 100%;
        box-sizing: border-box;
    }

    #admin-dashboard .barangay-distribution-card {
        height: auto;
    }

    #admin-dashboard .coverage-chart-scroll {
        width: 100%;
        min-width: 0;
        max-height: 380px;
        overflow-x: hidden;
        overflow-y: auto;
    }

    #admin-dashboard .coverage-chart-canvas {
        position: relative;
        width: 100%;
        min-width: 0;
    }

    #admin-dashboard .coverage-chart-canvas canvas {
        max-width: 100%;
        min-width: 0;
    }

    #admin-dashboard .admin-bottom-grid {
        min-width: 0;
    }

    #admin-dashboard .admin-bottom-grid > * {
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    #adminDispatchMap {
        position: relative;
        isolation: isolate;
        z-index: 0;
        width: 100%;
        min-width: 0;
        height: 420px;
        border-radius: 10px;
    }

    #admin-dashboard .map-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    #admin-dashboard .panel-header {
        flex-wrap: wrap;
        gap: 12px;
    }

    #admin-dashboard .barangay-picker {
        min-width: 0;
        max-width: 100%;
    }

    #admin-dashboard .barangay-picker-trigger {
        width: 100%;
        min-width: 0;
    }

    #admin-dashboard .barangay-picker-name {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #admin-dashboard [hidden] {
        display: none !important;
    }

    @media (max-width: 900px) {

        #admin-dashboard {
            padding: 18px 14px 24px;
        }

        #admin-dashboard .admin-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        #admin-dashboard .admin-bottom-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
        }

        #admin-dashboard .distribution-card {
            padding: 14px;
        }

        #admin-dashboard .map-card {
            padding: 14px;
        }

        #admin-dashboard .attention-card {
            padding: 14px;
        }

        #adminDispatchMap {
            height: 360px;
        }

        #admin-dashboard .coverage-chart-scroll {
            max-height: 320px;
        }

        #admin-dashboard .map-data-attribution {
            display: block;
            font-size: 10px;
            line-height: 1.5;
            margin-top: 8px;
        }
    }

    @media (max-width: 520px) {

        #admin-dashboard {
            padding: 14px 12px 20px;
        }

        #admin-dashboard .admin-stats {
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }

        #admin-dashboard .admin-page-header h1 {
            font-size: 23px;
        }

        #admin-dashboard .admin-page-header p {
            font-size: 12px;
        }

        #admin-dashboard .distribution-card,
        #admin-dashboard .map-card,
        #admin-dashboard .attention-card {
            padding: 12px;
        }

        #admin-dashboard .panel-header h2 {
            font-size: 16px;
        }

        #admin-dashboard .distribution-header h2 {
            font-size: 17px;
        }

        #admin-dashboard .map-legend {
            font-size: 10px;
            gap: 8px;
        }

        #adminDispatchMap {
            height: 320px;
        }

        #admin-dashboard .coverage-chart-scroll {
            max-height: 300px;
        }

        #admin-dashboard .attention-item {
            flex-wrap: wrap;
        }

        #admin-dashboard .barangay-picker-menu {
            max-width: 100%;
        }

        #admin-dashboard .barangay-map-label {
            font-size: 9px;
        }
    }
</style>

<div
    class="admin-page"
    id="admin-dashboard"
    data-geography-url="{{ route('admin.dashboard.geography') }}">

    {{-- =====================================
         DASHBOARD HEADER
         ===================================== --}}

    <div class="admin-page-header">

        <div>

            <p class="live-kicker">
                LIVE OPERATIONS · CALAPAN CITY
            </p>

            <h1>Admin dashboard</h1>

            <p>
                Monitor mechanic shop availability
                and coverage across Calapan City.
            </p>

        </div>

    </div>

    {{-- =====================================
         DASHBOARD STATISTICS
         ===================================== --}}

    

    
{{-- FIXMOTO OPS CENTER V1 --}}

@php

    $fmOpsTotal = max(0, (int) $shopCount);

    $fmOpsOnline = min(
        $fmOpsTotal,
        max(0, (int) $onlineShopCount)
    );

    $fmOpsOffline = max(
        0,
        $fmOpsTotal - $fmOpsOnline
    );

    $fmOpsOnlinePercent = $fmOpsTotal > 0
        ? round(($fmOpsOnline / $fmOpsTotal) * 100)
        : 0;

    $fmOpsUncovered = max(
        0,
        (int) $totalBarangays - (int) $coveredBarangays
    );

@endphp


{{-- ==========================================
     QUICK ACTIONS AND NETWORK STATUS
========================================== --}}

<div class="fm-ops-row" id="fm-ops-row">

    <section class="fm-ops-panel fm-ops-quick">

        <div class="fm-ops-heading">

            <div>
                <h2>Quick Actions</h2>
                <p>Access important administrative tools.</p>
            </div>

            <span class="fm-ops-icon">
                <i data-lucide="layout-grid"></i>
            </span>

        </div>

        <div class="fm-ops-actions">

            {{-- LIVE DISPATCH --}}

            <a href="{{ route('admin.live-dispatch') }}"
               class="fm-ops-action">

                <span class="fm-ops-action-top">

                    <span class="fm-ops-icon">
                        <i data-lucide="map-pinned"></i>
                    </span>

                    <i data-lucide="arrow-up-right"></i>

                </span>

                <strong>Live Dispatch</strong>

                <small>
                    Monitor and reassign service requests.
                </small>

                <span class="fm-ops-action-link">
                    Open dispatch
                    <i data-lucide="arrow-right"></i>
                </span>

            </a>


            {{-- SHOP VERIFICATION --}}

            <a href="{{ route('admin.verification') }}"
               class="fm-ops-action">

                <span class="fm-ops-action-top">

                    <span class="fm-ops-icon">
                        <i data-lucide="shield-check"></i>
                    </span>

                    <i data-lucide="arrow-up-right"></i>

                </span>

                <strong>Shop Verification</strong>

                <small>
                    Review mechanic shop applications.
                </small>

                <span class="fm-ops-action-link">
                    Review applications
                    <i data-lucide="arrow-right"></i>
                </span>

            </a>


            {{-- REPORTS --}}

            @if(\Illuminate\Support\Facades\Route::has('admin.reports'))

                <a href="{{ route('admin.reports') }}"
                   class="fm-ops-action">

                    <span class="fm-ops-action-top">

                        <span class="fm-ops-icon">
                            <i data-lucide="chart-no-axes-combined"></i>
                        </span>

                        <i data-lucide="arrow-up-right"></i>

                    </span>

                    <strong>Reports</strong>

                    <small>
                        Analyze service and appointment records.
                    </small>

                    <span class="fm-ops-action-link">
                        View reports
                        <i data-lucide="arrow-right"></i>
                    </span>

                </a>

            @endif


            {{-- COVERAGE ANALYSIS --}}

            <a href="#fm-ops-coverage"
               class="fm-ops-action">

                <span class="fm-ops-action-top">

                    <span class="fm-ops-icon">
                        <i data-lucide="map"></i>
                    </span>

                    <i data-lucide="arrow-up-right"></i>

                </span>

                <strong>Coverage Analysis</strong>

                <small>
                    Identify barangays with limited shop coverage.
                </small>

                <span class="fm-ops-action-link">
                    Explore coverage
                    <i data-lucide="arrow-right"></i>
                </span>

            </a>

        </div>

    </section>


    {{-- ======================================
         SHOP NETWORK STATUS
    ====================================== --}}

    <section class="fm-ops-panel fm-network-panel">

        <div class="fm-ops-heading">

            <div>
                <h2>Shop Network Status</h2>
                <p>Registered mechanic shop availability.</p>
            </div>

            <span class="fm-ops-icon green">
                <i data-lucide="radio"></i>
            </span>

        </div>

        <div class="fm-network-chart">

            <div
                class="fm-network-donut"
                style="
                    --online: {{ $fmOpsOnlinePercent }}%;
                    --offline-color: {{ $fmOpsTotal > 0 ? '#d1d5db' : '#f3f4f6' }};
                "
                role="img"
                aria-label="{{ $fmOpsOnlinePercent }} percent of registered shops online"
            >

                <div class="fm-network-center">

                    <strong>
                        {{ $fmOpsOnlinePercent }}%
                    </strong>

                    <small>Online shops</small>

                </div>

            </div>

        </div>

        <div class="fm-network-legend">

            <div class="fm-network-item">

                <span class="fm-network-dot online"></span>

                <span>Online shops</span>

                <strong>{{ $fmOpsOnline }}</strong>

            </div>

            <div class="fm-network-item">

                <span class="fm-network-dot offline"></span>

                <span>Offline shops</span>

                <strong>{{ $fmOpsOffline }}</strong>

            </div>

            <div class="fm-network-total">

                <span>Total registered shops</span>

                <strong>{{ $fmOpsTotal }}</strong>

            </div>

        </div>

    </section>

</div>


{{-- ==========================================
     BARANGAY FILTER
========================================== --}}

<section class="fm-ops-panel fm-ops-filter"
         id="fm-ops-filter"
         hidden>

    <div class="fm-ops-heading">

        <div>
            <h2>Coverage Filter</h2>
            <p>Filter the map and distribution chart by barangay.</p>
        </div>

        <span class="fm-ops-icon">
            <i data-lucide="sliders-horizontal"></i>
        </span>

    </div>

    <div id="fm-ops-picker-slot"></div>

    <label class="fm-ops-label-toggle"
           id="fm-ops-label-control">

        <input type="checkbox"
               id="fm-ops-label-toggle">

        <span>Show barangay labels on map</span>

    </label>

</section>


{{-- ==========================================
     COVERAGE GAP ANALYTICS
========================================== --}}

<div class="fm-ops-coverage"
     id="fm-ops-coverage">

    <div class="fm-coverage-metrics">

        <div class="fm-coverage-metric covered">

            <span>Covered barangays</span>

            <strong id="fm-covered-value">
                {{ $coveredBarangays }}
            </strong>

            <small>With registered mechanic shops</small>

        </div>

        <div class="fm-coverage-metric uncovered">

            <span>Uncovered barangays</span>

            <strong id="fm-uncovered-value">
                {{ $fmOpsUncovered }}
            </strong>

            <small>Potential areas for expansion</small>

        </div>

        <div class="fm-coverage-metric">

            <span>Total barangays</span>

            <strong id="fm-total-value">
                {{ $totalBarangays }}
            </strong>

            <small>Calapan City service area</small>

        </div>

    </div>

</div>

<section class="admin-stats">

        {{-- REGISTERED SHOPS --}}

        <article class="admin-stat">

            <div class="stat-copy">

                <span>Registered shops</span>

                <strong>
                    {{ $shopCount }}
                </strong>

                <small>
                    {{ $verifiedShopCount }} verified
                    · Across {{ $coveredBarangays }} barangays
                </small>

            </div>

            <div class="admin-stat-icon green">
                <i data-lucide="building-2"></i>
            </div>

        </article>

        {{-- ONLINE SHOPS --}}

        <article class="admin-stat">

            <div class="stat-copy">

                <span>Shops online</span>

                <strong>

                    {{ $onlineShopCount }}

                    <em>/{{ $shopCount }}</em>

                </strong>

                <small>
                    {{ $coveragePercent }}% currently online
                </small>

            </div>

            <div class="admin-stat-icon amber">
                <i data-lucide="wrench"></i>
            </div>

        </article>

        {{-- AVERAGE DISPATCH TIME --}}

        <article class="admin-stat">

            <div class="stat-copy">

                <span>Avg. dispatch time</span>

                <strong>
                    {{ $avgDispatch }}
                </strong>

                <small>

                    {{ $avgDispatch === 'No data'
                        ? 'Awaiting response records'
                        : 'Average accepted response time' }}

                </small>

            </div>

            <div class="admin-stat-icon blue">
                <i data-lucide="clock-3"></i>
            </div>

        </article>

        {{-- BARANGAY COVERAGE --}}

        <article class="admin-stat barangay-coverage-stat">

            <div class="stat-copy barangay-coverage-copy">

                <span>Barangays Covered</span>

                <strong>

                    <b id="covered-barangay-count">
                        {{ $coveredBarangays }}
                    </b>

                    <em>

                        /

                        <span id="total-barangay-count">
                            {{ $totalBarangays }}
                        </span>

                    </em>

                </strong>

                <small>

                    <b id="coverage-percentage">
                        {{ $barangayCoveragePercent }}
                    </b>% coverage

                    ·

                    <span id="selected-shop-summary">

                        {{ $shopCount }}
                        registered shops in All Barangays

                    </span>

                </small>

                {{-- COVERAGE PROGRESS BAR --}}

                <div
                    class="coverage-progress"
                    role="progressbar"
                    aria-label="Barangay coverage"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-valuenow="{{ $barangayCoveragePercent }}">

                    <span
                        id="coverage-progress-fill"
                        style="width: {{ $barangayCoveragePercent }}%">
                    </span>

                </div>

            </div>

            <div class="admin-stat-icon neutral">
                <i data-lucide="map-pin"></i>
            </div>

            {{-- BARANGAY FILTER --}}

            <div class="barangay-picker"
                 id="barangay-picker">

                <button
                    type="button"
                    class="barangay-picker-trigger"
                    id="barangay-picker-trigger"
                    role="combobox"
                    aria-label="Filter by barangay"
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    aria-controls="barangay-picker-menu"
                    disabled>

                    <i data-lucide="map-pin"></i>

                    <span
                        class="barangay-picker-name"
                        id="selected-barangay-name">

                        All Barangays

                    </span>

                    <span
                        class="barangay-picker-count"
                        id="selected-barangay-count">

                        {{ $shopCount }}

                    </span>

                    <i data-lucide="chevron-down"></i>

                </button>

                {{-- BARANGAY DROPDOWN --}}

                <div
                    class="barangay-picker-menu"
                    id="barangay-picker-menu"
                    aria-hidden="true">

                    <label class="barangay-picker-search">

                        <i data-lucide="search"></i>

                        <input
                            type="search"
                            id="barangay-picker-search"
                            placeholder="Search barangays"
                            autocomplete="off"
                            aria-label="Search barangays">

                    </label>

                    <div
                        class="barangay-picker-options"
                        id="barangay-picker-options"
                        role="listbox"
                        aria-label="Calapan barangays">

                    </div>

                </div>

            </div>

            <small
                class="barangay-picker-status"
                id="barangay-picker-status"
                role="status">

                Loading official barangay boundaries...

            </small>

        </article>

    </section>

    {{-- =====================================
         MECHANIC SHOP DISTRIBUTION CHART
         ===================================== --}}

    <section class="distribution-card barangay-distribution-card">

        <div class="distribution-header">

            <div>

                <p>
                    MECHANIC SHOP DISTRIBUTION
                </p>

                <h2 id="distribution-title">
                    Shops per Barangay
                </h2>

            </div>

        </div>

        <div
            class="coverage-chart-scroll"
            id="coverage-chart-scroll">

            <div class="coverage-chart-canvas">

                <canvas
                    id="mechanicDistribution"
                    aria-label="Registered mechanic shops by barangay">
                </canvas>

            </div>

        </div>

        {{-- EMPTY CHART STATE --}}

        <div
            class="admin-empty barangay-chart-empty"
            id="barangay-chart-empty"
            hidden>

            No registered mechanic shops in this barangay.

        </div>

        <p
            class="barangay-picker-status"
            id="geography-load-status"
            role="status"
            aria-live="polite">
        </p>

    </section>

    {{-- =====================================
         MAP AND NEEDS ATTENTION
         ===================================== --}}

    <section class="admin-bottom-grid">

        {{-- LIVE DISPATCH MAP --}}

        <article class="map-card">

            <div class="panel-header">

                <div>

                    <h2>
                        Barangay coverage &amp; live dispatch map
                    </h2>

                    <p>

                        <span class="live-dot"></span>

                        GPS last updated
                        {{ now()->diffForHumans() }}

                    </p>

                </div>

                <div class="map-legend">

                    <span>

                        <i class="legend-dot green"></i>

                        Online shop

                    </span>

                    <span>

                        <i class="legend-dot amber"></i>

                        Offline shop

                    </span>

                    <span>

                        <i class="legend-dot red"></i>

                        Needs review / request

                    </span>

                </div>

            </div>

            <div
                id="adminDispatchMap"
                aria-label="Calapan City barangay boundaries and live shop locations">
            </div>

            <small class="map-data-attribution">

                Barangay boundaries: PSA PSGC 3Q 2026 /
                NAMRIA source shapes, via
                faeldon/philippines-json-maps.

            </small>

        </article>

        {{-- NEEDS ATTENTION CARD --}}

        <article class="attention-card">

            <div class="panel-header">

                <div>
                    <h2>Needs attention</h2>
                </div>

                <span
                    class="attention-count"
                    id="attention-count">

                    {{ $unassignedRequests->count()
                        + $pendingVerifications->count()
                        + $needsGeographyReview }}

                </span>

            </div>

            {{-- UNASSIGNED REQUESTS --}}

            @if($unassignedRequests->count())

                <div class="attention-item">

                    <span class="attention-icon amber">
                        <i data-lucide="siren"></i>
                    </span>

                    <div>

                        <strong>
                            Unassigned requests
                        </strong>

                        <p>

                            {{ $unassignedRequests->count() }}
                            service request(s) are waiting.

                        </p>

                        <small>

                            {{ $unassignedRequests
                                ->first()
                                ?->created_at
                                ?->diffForHumans() }}

                        </small>

                    </div>

                    <a href="{{ route('admin.live-dispatch') }}">
                        Reassign
                    </a>

                </div>

            @endif

            {{-- PENDING VERIFICATIONS --}}

            @if($pendingVerifications->count())

                <div class="attention-item">

                    <span class="attention-icon green">
                        <i data-lucide="badge-check"></i>
                    </span>

                    <div>

                        <strong>
                            Pending shop verifications
                        </strong>

                        <p>

                            {{ $pendingVerifications->count() }}
                            mechanic shop application(s)
                            require review.

                        </p>

                        <small>

                            {{ $pendingVerifications
                                ->first()
                                ?->created_at
                                ?->diffForHumans() }}

                        </small>

                    </div>

                    <a href="{{ route('admin.verification') }}">
                        Review
                    </a>

                </div>

            @endif

            {{-- GEOGRAPHY REVIEW --}}

            <div
                class="attention-item geography-review-item"
                id="geography-review-item"
                @if($needsGeographyReview === 0) hidden @endif>

                <span class="attention-icon amber">
                    <i data-lucide="map-pin"></i>
                </span>

                <div>

                    <strong>
                        Shop locations need review
                    </strong>

                    <p>

                        <span
                            id="geography-review-count"
                            data-previous="{{ $needsGeographyReview }}">

                            {{ $needsGeographyReview }}

                        </span>

                        location(s) are unmatched or ambiguous.

                    </p>

                    <small>
                        Check GPS pins against barangay boundaries.
                    </small>

                </div>

            </div>

            {{-- EMPTY ATTENTION STATE --}}

            <div
                class="admin-empty compact"
                id="admin-empty-attention"
                @if(
                    $unassignedRequests->count()
                    || $pendingVerifications->count()
                    || $needsGeographyReview > 0
                )
                    hidden
                @endif>

                No unresolved items.

            </div>

        </article>

    </section>

</div>

{{-- =====================================
     DASHBOARD JAVASCRIPT
     ===================================== --}}

<script>

document.addEventListener('DOMContentLoaded', () => {

    const dashboardElement = document.getElementById(
        'admin-dashboard'
    );

    const geographyUrl = dashboardElement.dataset.geographyUrl;

    const picker = document.getElementById(
        'barangay-picker'
    );

    const pickerTrigger = document.getElementById(
        'barangay-picker-trigger'
    );

    const pickerMenu = document.getElementById(
        'barangay-picker-menu'
    );

    const pickerSearch = document.getElementById(
        'barangay-picker-search'
    );

    const pickerOptions = document.getElementById(
        'barangay-picker-options'
    );

    const pickerStatus = document.getElementById(
        'barangay-picker-status'
    );

    const chartStatus = document.getElementById(
        'geography-load-status'
    );

    const chartEmpty = document.getElementById(
        'barangay-chart-empty'
    );

    const chartCanvas = document.getElementById(
        'mechanicDistribution'
    );

    const mapElement = document.getElementById(
        'adminDispatchMap'
    );

    let barangayData = [];

    let totalRegisteredShopCount = 0;

    let selectedBarangayId = null;

    let chart = null;

    let chartBarangayIds = [];

    let chartBarangayRows = [];

    let boundaryLayer = null;

    let cityBoundaryLayer = null;

    let markerLayer = null;

    let selectedRequestNumber = 0;

    const barangayLayers = new Map();


    // =====================================
    // INITIALIZE LEAFLET MAP
    // =====================================

    const adminMap = L.map('adminDispatchMap')
        .setView([13.4112, 121.1803], 13);

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '&copy; OpenStreetMap'
        }
    ).addTo(adminMap);


    // =====================================
    // RESPONSIVE MAP
    // =====================================

    if (typeof ResizeObserver !== 'undefined') {

        new ResizeObserver(() => {

            adminMap.invalidateSize({
                pan: false
            });

        }).observe(mapElement);

    }

    window.addEventListener('orientationchange', () => {

        setTimeout(() => {

            adminMap.invalidateSize({
                pan: false
            });

            if (chart) {
                chart.resize();
            }

        }, 250);

    });


    // =====================================
    // BARANGAY BOUNDARY STYLING
    // =====================================

    function setBoundaryStyle(layer) {

        const isSelected =
            selectedBarangayId !== null
            && Number(
                layer.feature.properties.barangay_id
            ) === Number(selectedBarangayId);

        layer.setStyle({

            color: isSelected
                ? '#EDB33F'
                : '#145740',

            weight: isSelected ? 3 : 1,

            fillColor: isSelected
                ? '#EDB33F'
                : '#145740',

            fillOpacity: isSelected
                ? 0.3
                : 0.06,

        });

    }


    // =====================================
    // INITIALIZE BARANGAY MAP BOUNDARIES
    // =====================================

    function initializeMap(data) {

        cityBoundaryLayer = L.geoJSON(
            data.city_boundary,
            {
                style: {
                    color: '#0D2F24',
                    weight: 2,
                    fillOpacity: 0
                },
                interactive: false
            }
        ).addTo(adminMap);

        boundaryLayer = L.geoJSON(
            data.features,
            {

                style: feature => ({

                    color: '#145740',

                    weight: 1,

                    fillColor: '#145740',

                    fillOpacity: 0.06,

                }),

                onEachFeature: (feature, layer) => {

                    const barangayId = Number(
                        feature.properties.barangay_id
                    );

                    barangayLayers.set(
                        barangayId,
                        layer
                    );

                    layer.bindTooltip(
                        feature.properties.name,
                        {
                            permanent: true,
                            direction: 'center',
                            className: 'barangay-map-label',
                            opacity: 0.92
                        }
                    );

                    layer.on('mouseover', () => {

                        layer.setStyle({
                            weight: 2,
                            fillOpacity: 0.2
                        });

                    });

                    layer.on('mouseout', () => {

                        setBoundaryStyle(layer);

                    });

                    layer.on('click', () => {

                        selectBarangay(barangayId);

                    });

                }

            }
        ).addTo(adminMap);

        markerLayer = L.layerGroup().addTo(adminMap);

        const cityBounds = cityBoundaryLayer.getBounds();

        if (cityBounds.isValid()) {

            adminMap.fitBounds(cityBounds);

            adminMap.setMaxBounds(
                cityBounds.pad(0.12)
            );

        }

    }


    // =====================================
    // CHART COUNT LABELS
    // =====================================

    const countLabels = {

        id: 'shopCountLabels',

        afterDatasetsDraw(chartInstance) {

            const context = chartInstance.ctx;

            const dataset =
                chartInstance.data.datasets[0];

            const meta =
                chartInstance.getDatasetMeta(0);

            context.save();

            context.font =
                '600 11px Inter, Segoe UI, sans-serif';

            context.fillStyle = '#FF0000';

            context.textBaseline = 'middle';

            meta.data.forEach((bar, index) => {

                const position = bar.getProps(
                    ['x', 'y'],
                    true
                );

                context.fillText(

                    String(dataset.data[index]),

                    position.x + 8,

                    position.y

                );

            });

            context.restore();

        }

    };


    // =====================================
    // RESPONSIVE BAR CHART
    // =====================================

    function renderChart(rows, title) {

        document.getElementById(
            'distribution-title'
        ).textContent = title;

        chartBarangayRows = [...rows].sort(
            (first, second) =>

                second.shop_count - first.shop_count

                || first.name.localeCompare(second.name)
        );

        const showEmptyState =
            rows.length === 0
            || (
                selectedBarangayId !== null
                && rows[0]?.shop_count === 0
            );

        chartEmpty.hidden = !showEmptyState;

        document.getElementById(
            'coverage-chart-scroll'
        ).hidden = showEmptyState;

        if (showEmptyState) {
            return;
        }

        const canvasHeight = Math.max(

            280,

            chartBarangayRows.length * 34

        );

        chartCanvas.parentElement.style.height =
            `${canvasHeight}px`;

        const isMobile = window.matchMedia(
            '(max-width: 520px)'
        ).matches;

        if (!chart) {

            chart = new Chart(chartCanvas, {

                type: 'bar',

                data: {

                    labels: [],

                    datasets: [{

                        data: [],

                        backgroundColor: '#FF0000',

                        hoverBackgroundColor: '#C90000',

                        borderRadius: 6,

                        borderSkipped: false,

                        barThickness: 18

                    }]

                },

                options: {

                    indexAxis: 'y',

                    responsive: true,

                    maintainAspectRatio: false,

                    layout: {

                        padding: {
                            right: 22
                        }

                    },

                    animation: {

                        duration: 380,

                        easing: 'easeOutQuart'

                    },

                    onClick(event, elements) {

                        if (elements.length) {

                            selectBarangay(

                                chartBarangayIds[
                                    elements[0].index
                                ]

                            );

                        }

                    },

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {

                            callbacks: {

                                label: context =>
                                    `${context.raw} registered shop(s)`,

                                afterLabel: context => {

                                    const row =
                                        chartBarangayRows[
                                            context.dataIndex
                                        ];

                                    return [

                                        `${row.online_count} online`,

                                        `${row.offline_count} offline`

                                    ];

                                }

                            }

                        }

                    },

                    scales: {

                        x: {

                            beginAtZero: true,

                            suggestedMax:

                                Math.max(

                                    1,

                                    ...chartBarangayRows.map(
                                        row => row.shop_count
                                    )

                                ) + 1,

                            grid: {
                                color: '#EEF0ED'
                            },

                            border: {
                                display: false
                            },

                            ticks: {

                                precision: 0,

                                stepSize: 1,

                                color: '#74827B',

                                font: {
                                    size: isMobile ? 10 : 11
                                }

                            }

                        },

                        y: {

                            grid: {
                                display: false
                            },

                            border: {
                                display: false
                            },

                            ticks: {

                                autoSkip: false,

                                color: '#43544B',

                                font: {
                                    size: isMobile ? 9 : 11
                                }

                            }

                        }

                    }

                },

                plugins: [countLabels]

            });

        }

        chartBarangayIds = chartBarangayRows.map(
            row => row.id
        );

        chart.data.labels = chartBarangayRows.map(
            row => row.name
        );

        chart.data.datasets[0].data =
            chartBarangayRows.map(
                row => row.shop_count
            );

        chart.options.scales.x.suggestedMax =
            Math.max(

                1,

                ...chartBarangayRows.map(
                    row => row.shop_count
                )

            ) + 1;

        chart.options.scales.y.ticks.font.size =
            isMobile ? 9 : 11;

        chart.update();

    }


    // =====================================
    // RENDER GPS MARKERS
    // =====================================

    function renderMarkers(data) {

        if (!markerLayer) {
            return;
        }

        markerLayer.clearLayers();

        data.shops.forEach(shop => {

            if (

                shop.latitude === null

                || shop.longitude === null

                || !Number.isFinite(Number(shop.latitude))

                || !Number.isFinite(Number(shop.longitude))

            ) {

                return;

            }

            const latitude = Number(shop.latitude);

            const longitude = Number(shop.longitude);


            // MATCHED MECHANIC SHOPS

            if (

                shop.match_status === 'matched'

                && (

                    selectedBarangayId === null

                    || Number(shop.barangay_id)
                        === Number(selectedBarangayId)

                )

            ) {

                const marker = L.circleMarker(

                    [latitude, longitude],

                    {

                        radius: 8,

                        color: '#FFFFFF',

                        weight: 2,

                        fillColor: shop.is_online
                            ? '#145740'
                            : '#EDB33F',

                        fillOpacity: 1

                    }

                );

                const details =
                    document.createElement('div');

                const title =
                    document.createElement('strong');

                title.textContent = shop.name;

                details.append(

                    title,

                    document.createElement('br')

                );

                details.append(

                    document.createTextNode(

                        `${shop.is_online ? 'Online' : 'Offline'}`

                        + ` · ${shop.active_mechanics} active mechanic(s)`

                    )

                );

                details.append(
                    document.createElement('br')
                );

                details.append(

                    document.createTextNode(
                        shop.service_address ?? ''
                    )

                );

                marker.bindPopup(details)
                    .addTo(markerLayer);

            }


            // SHOP LOCATIONS THAT NEED REVIEW

            else if (

                selectedBarangayId === null

                && shop.match_status !== 'matched'

                && window.FixMotoGeography.isInside(

                    data.city_boundary.geometry,

                    latitude,

                    longitude

                )

            ) {

                const marker = L.circleMarker(

                    [latitude, longitude],

                    {

                        radius: 8,

                        color: '#FFFFFF',

                        weight: 2,

                        fillColor: '#D75A4A',

                        fillOpacity: 1

                    }

                );

                const details =
                    document.createElement('div');

                const title =
                    document.createElement('strong');

                title.textContent = shop.name;

                details.append(

                    title,

                    document.createElement('br')

                );

                details.append(

                    document.createTextNode(

                        `Location needs review: ${shop.match_status}`

                    )

                );

                marker.bindPopup(details)
                    .addTo(markerLayer);

            }

        });


        // SERVICE REQUEST MARKERS

        data.requests.forEach(serviceRequest => {

            if (

                serviceRequest.latitude === null

                || serviceRequest.longitude === null

                || !Number.isFinite(
                    Number(serviceRequest.latitude)
                )

                || !Number.isFinite(
                    Number(serviceRequest.longitude)
                )

            ) {

                return;

            }

            const marker = L.circleMarker(

                [

                    Number(serviceRequest.latitude),

                    Number(serviceRequest.longitude)

                ],

                {

                    radius: 6,

                    color: '#FFFFFF',

                    weight: 2,

                    fillColor: '#D75A4A',

                    fillOpacity: 1

                }

            );

            const details =
                document.createElement('div');

            details.textContent =

                `${serviceRequest.reference}`

                + ` · ${serviceRequest.issue}`;

            marker.bindPopup(details)
                .addTo(markerLayer);

        });

    }


    // =====================================
    // UPDATE BARANGAY COVERAGE
    // =====================================

    function updateCoverage(data) {

        document.getElementById(
            'covered-barangay-count'
        ).textContent =
            data.summary.covered_barangays;

        document.getElementById(
            'total-barangay-count'
        ).textContent =
            data.summary.total_barangays;

        document.getElementById(
            'coverage-percentage'
        ).textContent =
            data.summary.coverage_percent;

        document.querySelector(
            '.coverage-progress'
        ).setAttribute(

            'aria-valuenow',

            data.summary.coverage_percent

        );

        document.getElementById(
            'coverage-progress-fill'
        ).style.width =
            `${data.summary.coverage_percent}%`;

        const selectedShopCount =
            data.selected?.shop_count
            ?? data.summary.registered_shops;

        totalRegisteredShopCount =
            data.summary.registered_shops;

        const selectedName =
            data.selected?.name
            ?? 'All Barangays';

        document.getElementById(
            'selected-barangay-name'
        ).textContent = selectedName;

        document.getElementById(
            'selected-barangay-count'
        ).textContent = selectedShopCount;

        document.getElementById(
            'selected-shop-summary'
        ).textContent =

            `${selectedShopCount} registered shop(s)`

            + ` in ${selectedName}`;

        pickerTrigger.setAttribute(

            'aria-label',

            `Filter by barangay. Selected: ${selectedName},`

            + ` ${selectedShopCount} registered shops.`

        );


        // UPDATE NEEDS ATTENTION

        const needsReview = Number(
            data.summary.needs_review
        );

        const reviewCount = document.getElementById(
            'geography-review-count'
        );

        const attentionCount = document.getElementById(
            'attention-count'
        );

        const previousReview = Number(
            reviewCount.dataset.previous ?? needsReview
        );

        const updatedAttention = Math.max(

            0,

            Number(attentionCount.textContent)

            + needsReview

            - previousReview

        );

        reviewCount.textContent = needsReview;

        reviewCount.dataset.previous = needsReview;

        attentionCount.textContent = updatedAttention;

        document.getElementById(
            'geography-review-item'
        ).hidden = needsReview === 0;

        document.getElementById(
            'admin-empty-attention'
        ).hidden = updatedAttention !== 0;

        const selected = data.selected;

        renderChart(

            data.chart,

            selected

                ? `Shops in ${selected.name}`

                : 'Shops per Barangay'

        );

    }


    // =====================================
    // RENDER BARANGAY DROPDOWN OPTIONS
    // =====================================

    function renderPickerOptions(search = '') {

        const normalizedSearch =
            search.trim().toLocaleLowerCase();

        pickerOptions.replaceChildren();


        // ALL BARANGAYS OPTION

        const allOption =
            document.createElement('button');

        allOption.type = 'button';

        allOption.className =

            'barangay-picker-option'

            + (

                selectedBarangayId === null

                    ? ' is-selected'

                    : ''

            );

        allOption.setAttribute('role', 'option');

        allOption.setAttribute(

            'aria-selected',

            String(selectedBarangayId === null)

        );

        allOption.dataset.barangayId = '';

        const allName =
            document.createElement('span');

        allName.className = 'barangay-option-name';

        allName.textContent = 'All Barangays';

        const allCount =
            document.createElement('span');

        allCount.className = 'barangay-option-count';

        allCount.textContent =
            String(totalRegisteredShopCount);

        allOption.append(allName, allCount);

        allOption.addEventListener('click', () => {

            selectBarangay(null);

        });

        if (

            !normalizedSearch

            || 'all barangays'.includes(normalizedSearch)

        ) {

            pickerOptions.append(allOption);

        }


        // INDIVIDUAL BARANGAY OPTIONS

        barangayData.filter(barangay =>

            barangay.name

                .toLocaleLowerCase()

                .includes(normalizedSearch)

        ).forEach(barangay => {

            const option =
                document.createElement('button');

            const isSelected =

                selectedBarangayId !== null

                && Number(selectedBarangayId)
                    === Number(barangay.id);

            option.type = 'button';

            option.className =

                'barangay-picker-option'

                + (isSelected ? ' is-selected' : '');

            option.setAttribute('role', 'option');

            option.setAttribute(

                'aria-selected',

                String(isSelected)

            );

            option.dataset.barangayId =
                String(barangay.id);

            const name =
                document.createElement('span');

            name.className = 'barangay-option-name';

            name.textContent = barangay.name;

            const count =
                document.createElement('span');

            count.className = 'barangay-option-count';

            count.textContent =
                String(barangay.shop_count);

            option.append(name, count);

            option.addEventListener('click', () => {

                selectBarangay(barangay.id);

            });

            pickerOptions.append(option);

        });


        // NO SEARCH RESULTS

        if (!pickerOptions.childElementCount) {

            const empty =
                document.createElement('p');

            empty.className =
                'barangay-picker-no-results';

            empty.textContent =
                'No barangays match your search.';

            pickerOptions.append(empty);

        }

    }


    // =====================================
    // OPEN BARANGAY PICKER
    // =====================================

    function openPicker() {

        picker.classList.add('is-open');

        pickerTrigger.setAttribute(
            'aria-expanded',
            'true'
        );

        pickerMenu.setAttribute(
            'aria-hidden',
            'false'
        );

        pickerSearch.value = '';

        renderPickerOptions();

        pickerSearch.focus();

    }


    // =====================================
    // CLOSE BARANGAY PICKER
    // =====================================

    function closePicker(returnFocus = false) {

        picker.classList.remove('is-open');

        pickerTrigger.setAttribute(
            'aria-expanded',
            'false'
        );

        pickerMenu.setAttribute(
            'aria-hidden',
            'true'
        );

        if (returnFocus) {

            pickerTrigger.focus();

        }

    }


    // =====================================
    // FETCH BARANGAY COVERAGE DATA
    // =====================================

    async function selectBarangay(

        barangayId,

        closeAfterUpdate = true,

        updateMapView = true

    ) {

        const requestNumber =
            ++selectedRequestNumber;

        pickerTrigger.disabled = true;

        pickerStatus.textContent =
            'Updating barangay coverage...';

        chartStatus.textContent = '';

        try {

            const url = new URL(

                geographyUrl,

                window.location.origin

            );

            if (barangayId !== null) {

                url.searchParams.set(

                    'barangay_id',

                    String(barangayId)

                );

            }

            const response = await fetch(url, {

                credentials: 'same-origin',

                cache: 'no-store',

                headers: {

                    Accept: 'application/json'

                }

            });

            if (!response.ok) {

                throw new Error(
                    'The barangay coverage request failed.'
                );

            }

            const data = await response.json();

            if (
                requestNumber !== selectedRequestNumber
            ) {

                return;

            }

            selectedBarangayId = barangayId;

            barangayData = data.barangays;

            if (!boundaryLayer) {

                initializeMap(data);

            }

            updateCoverage(data);

            renderPickerOptions(pickerSearch.value);

            renderMarkers(data);

            barangayLayers.forEach(setBoundaryStyle);

            const selectedLayer =

                selectedBarangayId === null

                    ? null

                    : barangayLayers.get(
                        Number(selectedBarangayId)
                    );

            if (updateMapView) {

                if (selectedLayer) {

                    adminMap.fitBounds(

                        selectedLayer.getBounds(),

                        {

                            padding: [24, 24],

                            maxZoom: 15

                        }

                    );

                } else {

                    const bounds =
                        cityBoundaryLayer.getBounds();

                    if (bounds.isValid()) {

                        adminMap.fitBounds(bounds);

                    }

                }

            }

            pickerStatus.textContent =
                'Official Calapan barangay data loaded.';

            if (closeAfterUpdate) {

                closePicker();

            }

        } catch (error) {

            console.error(
                'Dashboard geography error:',
                error
            );

            if (
                requestNumber === selectedRequestNumber
            ) {

                pickerStatus.textContent =

                    'Barangay data could not be loaded. '

                    + 'Please try again.';

                chartStatus.textContent =

                    'The coverage chart and map are unavailable '

                    + 'until the data can be loaded.';

            }

        } finally {

            if (
                requestNumber === selectedRequestNumber
            ) {

                pickerTrigger.disabled = false;

            }

        }

    }


    // =====================================
    // BARANGAY FILTER EVENTS
    // =====================================

    pickerTrigger.addEventListener('click', () => {

        if (picker.classList.contains('is-open')) {

            closePicker();

        } else {

            openPicker();

        }

    });

    pickerTrigger.addEventListener(
        'keydown',
        event => {

            if (

                event.key === 'ArrowDown'

                || event.key === 'Enter'

                || event.key === ' '

            ) {

                event.preventDefault();

                openPicker();

            }

        }
    );


    // SEARCH BARANGAYS

    pickerSearch.addEventListener('input', () => {

        renderPickerOptions(pickerSearch.value);

    });


    // SEARCH KEYBOARD NAVIGATION

    pickerSearch.addEventListener(
        'keydown',
        event => {

            if (event.key === 'Escape') {

                event.preventDefault();

                closePicker(true);

            }

            if (event.key === 'ArrowDown') {

                event.preventDefault();

                pickerOptions.querySelector(
                    '[role="option"]'
                )?.focus();

            }

        }
    );


    // DROPDOWN KEYBOARD NAVIGATION

    pickerOptions.addEventListener(
        'keydown',
        event => {

            const options = [

                ...pickerOptions.querySelectorAll(
                    '[role="option"]'
                )

            ];

            const currentIndex = options.indexOf(
                document.activeElement
            );

            if (event.key === 'Escape') {

                event.preventDefault();

                closePicker(true);

            }

            else if (

                event.key === 'ArrowDown'

                || event.key === 'ArrowUp'

            ) {

                event.preventDefault();

                if (!options.length) {
                    return;
                }

                const direction =

                    event.key === 'ArrowDown'

                        ? 1

                        : -1;

                const nextIndex =

                    (

                        currentIndex

                        + direction

                        + options.length

                    ) % options.length;

                options[nextIndex]?.focus();

            }

            else if (event.key === 'Home') {

                event.preventDefault();

                options[0]?.focus();

            }

            else if (event.key === 'End') {

                event.preventDefault();

                options.at(-1)?.focus();

            }

            else if (event.key === 'Tab') {

                closePicker();

            }

        }
    );


    // CLOSE FILTER WHEN CLICKING OUTSIDE

    document.addEventListener('click', event => {

        if (

            !picker.contains(event.target)

            && picker.classList.contains('is-open')

        ) {

            closePicker();

        }

    });


    // =====================================
    // RESPONSIVE CHART UPDATE
    // =====================================

    const mobileScreen = window.matchMedia(
        '(max-width: 520px)'
    );

    mobileScreen.addEventListener('change', () => {

        if (chart) {

            chart.options.scales.y.ticks.font.size =

                mobileScreen.matches ? 9 : 11;

            chart.options.scales.x.ticks.font.size =

                mobileScreen.matches ? 10 : 11;

            chart.resize();

            chart.update('none');

        }

        adminMap.invalidateSize({

            pan: false

        });

    });


    // =====================================
    // INITIAL DASHBOARD DATA
    // =====================================

    selectBarangay(null);


    // =====================================
    // AUTO REFRESH EVERY 60 SECONDS
    // =====================================

    window.setInterval(() => {

        if (

            document.visibilityState === 'visible'

            && !picker.classList.contains('is-open')

        ) {

            selectBarangay(

                selectedBarangayId,

                false,

                false

            );

        }

    }, 60000);

});

</script>


<style>

    /* ==========================================
       FIXMOTO OPERATIONS CENTER
    ========================================== */

    #admin-dashboard {
        --ops-red: #c90000;
        --ops-dark: #171717;
        --ops-muted: #6b7280;
        --ops-border: #e5e7eb;
        --ops-green: #15803d;

        display: flex;
        flex-direction: column;
        gap: 20px;

        width: 100%;
        min-width: 0;
        max-width: 1600px;
        margin: 0 auto;
        padding: 24px 28px 36px;
        color: var(--ops-dark);
    }

    #admin-dashboard *,
    #admin-dashboard *::before,
    #admin-dashboard *::after {
        box-sizing: border-box;
    }

    #admin-dashboard [hidden] {
        display: none !important;
    }

    #admin-dashboard a:focus-visible,
    #admin-dashboard button:focus-visible,
    #admin-dashboard input:focus-visible {
        outline: 3px solid #dc2626;
        outline-offset: 3px;
    }


    /* ==========================================
       ADMIN HERO HEADER
    ========================================== */

    #admin-dashboard .admin-page-header {
        position: relative;
        isolation: isolate;
        overflow: hidden;

        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;

        gap: 16px;
        margin: 0;
        padding: 28px;

        background: linear-gradient(
            125deg,
            #171717,
            #272727 75%,
            #3c0909
        );

        border: 1px solid #303030;
        border-radius: 18px;
    }

    #admin-dashboard .admin-page-header::after {
        content: '';
        position: absolute;
        right: -80px;
        top: -120px;
        width: 340px;
        height: 340px;
        border: 45px solid rgba(255,255,255,.035);
        border-radius: 50%;
        z-index: -1;
        pointer-events: none;
    }

    #admin-dashboard .admin-page-header h1 {
        margin: 8px 0 10px;
        color: #ffffff;
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 800;
        line-height: 1.2;
    }

    #admin-dashboard .admin-page-header p {
        margin: 0;
        color: #d4d4d4;
        font-size: 13px;
        line-height: 1.7;
    }

    #admin-dashboard .admin-page-header .live-kicker {
        color: #fca5a5;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.4px;
    }


    /* ==========================================
       COMPACT KPI CARDS
    ========================================== */

    #admin-dashboard .admin-stats {
        display: grid;
        grid-template-columns: repeat(
            4,
            minmax(0, 1fr)
        );
        align-items: stretch;
        gap: 14px;
        margin: 0;
    }

    #admin-dashboard .admin-stat {
        position: relative;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;

        min-width: 0;
        min-height: 135px;
        height: auto;

        gap: 10px;
        padding: 18px;
        margin: 0;

        background: #ffffff;
        border: 1px solid var(--ops-border);
        border-radius: 15px;

        box-shadow:
            0 3px 10px rgba(0,0,0,.025);
    }

    #admin-dashboard .admin-stat:hover {
        border-color: #fecaca;
    }

    #admin-dashboard .stat-copy {
        flex: 1;
        min-width: 0;
    }

    #admin-dashboard .stat-copy > span {
        display: block;
        color: var(--ops-muted);
        font-size: 12px;
        font-weight: 650;
        line-height: 1.5;
    }

    #admin-dashboard .stat-copy > strong {
        display: block;
        margin: 9px 0 6px;
        color: #171717;
        font-size: clamp(22px, 2.3vw, 30px);
        line-height: 1.25;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    #admin-dashboard .stat-copy > strong b {
        font-size: inherit;
    }

    #admin-dashboard .stat-copy em,
    #admin-dashboard .stat-copy em span {
        font-size: 13px;
        font-style: normal;
        color: var(--ops-muted);
    }

    #admin-dashboard .stat-copy > small {
        display: block;
        font-size: 11px;
        line-height: 1.5;
        color: var(--ops-muted);
    }

    #admin-dashboard .admin-stat-icon {
        display: grid;
        place-items: center;

        width: 40px;
        height: 40px;
        flex: 0 0 40px;

        border-radius: 11px;
        background: #fee2e2;
        color: #c90000;
    }

    #admin-dashboard .admin-stat-icon svg {
        width: 21px;
        height: 21px;
    }

    #admin-dashboard
    .admin-stat:nth-child(2)
    .admin-stat-icon {
        background: #dcfce7;
        color: #15803d;
    }

    #admin-dashboard .barangay-coverage-stat {
        display: grid;
        grid-template-columns:
            minmax(0, 1fr) 40px;
        align-content: start;
        overflow: visible;
    }

    #admin-dashboard .coverage-progress {
        width: 100%;
        height: 7px;
        margin-top: 10px;
        background: #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
    }

    #admin-dashboard #coverage-progress-fill {
        height: 100%;
        background: #c90000;
        border-radius: 20px;
    }


    /* ==========================================
       GENERAL DASHBOARD PANELS
    ========================================== */

    #admin-dashboard .fm-ops-panel,
    #admin-dashboard .attention-card,
    #admin-dashboard .map-card,
    #admin-dashboard .distribution-card,
    #admin-dashboard .fm-admin-filter-panel {
        min-width: 0;
        height: auto;
        margin: 0;
        padding: 22px;

        background: #ffffff;
        border: 1px solid var(--ops-border);
        border-radius: 16px;

        box-shadow:
            0 3px 12px rgba(0,0,0,.025);
    }

    #admin-dashboard .fm-ops-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;

        gap: 12px;
        margin-bottom: 18px;
    }

    #admin-dashboard .fm-ops-heading h2 {
        margin: 0 0 5px;
        font-size: 18px;
        font-weight: 750;
        color: #171717;
    }

    #admin-dashboard .fm-ops-heading p {
        margin: 0;
        color: var(--ops-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    #admin-dashboard .fm-ops-icon {
        display: grid;
        place-items: center;

        width: 40px;
        height: 40px;
        flex: 0 0 40px;

        border-radius: 10px;
        background: #fff0f0;
        color: #c90000;
    }

    #admin-dashboard .fm-ops-icon svg {
        width: 21px;
        height: 21px;
    }

    #admin-dashboard .fm-ops-icon.green {
        background: #dcfce7;
        color: #15803d;
    }


    /* ==========================================
       PRIORITY ALERTS
    ========================================== */

    #admin-dashboard .attention-card {
        min-height: 0;
        height: auto;
        align-self: stretch;
    }

    #admin-dashboard .attention-card .panel-header {
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eeeeee;
    }

    #admin-dashboard .attention-card .panel-header h2 {
        font-size: 18px;
        font-weight: 750;
    }

    #admin-dashboard .attention-count {
        background: #fee2e2;
        color: #b91c1c;
        font-weight: 750;
        border-radius: 20px;
    }

    #admin-dashboard .attention-item {
        display: grid;
        grid-template-columns:
            44px minmax(0, 1fr) auto;

        align-items: center;
        gap: 14px;
        padding: 14px 0;
    }

    #admin-dashboard .attention-item strong {
        font-size: 14px;
        font-weight: 750;
    }

    #admin-dashboard .attention-item p {
        font-size: 12px;
        line-height: 1.6;
    }

    #admin-dashboard .attention-item a {
        display: inline-flex;
        justify-content: center;
        align-items: center;

        min-height: 40px;
        padding: 9px 14px;

        border-radius: 8px;
        background: #fff1f1;
        border: 1px solid #fecaca;
        color: #c90000;

        font-size: 12px;
        font-weight: 750;
        text-decoration: none;
    }

    #admin-dashboard .attention-item a:hover {
        background: #fee2e2;
    }


    /* ==========================================
       QUICK ACTIONS AND NETWORK GRID
    ========================================== */

    #admin-dashboard .fm-ops-row {
        display: grid;
        grid-template-columns:
            minmax(0, 1.65fr)
            minmax(0, 1fr);

        gap: 18px;
        align-items: stretch;
    }

    #admin-dashboard .fm-ops-actions {
        display: grid;
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    #admin-dashboard .fm-ops-action {
        display: flex;
        flex-direction: column;
        align-items: flex-start;

        gap: 10px;
        min-width: 0;
        min-height: 155px;
        padding: 15px;

        border: 1px solid #e5e7eb;
        border-radius: 12px;

        color: #171717;
        background: #ffffff;
        text-decoration: none !important;

        transition:
            background .2s,
            border-color .2s,
            transform .2s;
    }

    #admin-dashboard .fm-ops-action:hover {
        background: #fffafa;
        border-color: #fecaca;
        transform: translateY(-2px);
    }

    #admin-dashboard .fm-ops-action-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    #admin-dashboard .fm-ops-action-top > svg {
        width: 17px;
        height: 17px;
        color: #a3a3a3;
    }

    #admin-dashboard .fm-ops-action strong {
        font-size: 14px;
        font-weight: 750;
        line-height: 1.4;
    }

    #admin-dashboard .fm-ops-action small {
        font-size: 12px;
        line-height: 1.6;
        color: var(--ops-muted);
    }

    #admin-dashboard .fm-ops-action-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        margin-top: auto;
        font-size: 11px;
        font-weight: 750;
        color: #c90000;
    }

    #admin-dashboard .fm-ops-action-link svg {
        width: 15px;
        height: 15px;
    }


    /* ==========================================
       SHOP NETWORK DONUT CHART
    ========================================== */

    #admin-dashboard .fm-network-chart {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px 0 22px;
    }

    #admin-dashboard .fm-network-donut {
        position: relative;
        display: grid;
        place-items: center;

        width: 175px;
        height: 175px;
        max-width: 100%;
        aspect-ratio: 1;

        border-radius: 50%;

        background: conic-gradient(
            #15803d 0% var(--online),
            var(--offline-color)
            var(--online) 100%
        );
    }

    #admin-dashboard .fm-network-center {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;

        width: 76%;
        height: 76%;
        border-radius: 50%;
        background: #ffffff;
    }

    #admin-dashboard .fm-network-center strong {
        color: #171717;
        font-size: 32px;
        font-weight: 800;
    }

    #admin-dashboard .fm-network-center small {
        color: #6b7280;
        font-size: 11px;
    }

    #admin-dashboard .fm-network-legend {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    #admin-dashboard .fm-network-item {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 13px;
        color: #525252;
    }

    #admin-dashboard .fm-network-item strong {
        margin-left: auto;
        color: #171717;
        font-weight: 750;
    }

    #admin-dashboard .fm-network-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        flex: 0 0 10px;
        border-radius: 50%;
    }

    #admin-dashboard .fm-network-dot.online {
        background: #15803d;
    }

    #admin-dashboard .fm-network-dot.offline {
        background: #9ca3af;
    }

    #admin-dashboard .fm-network-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;

        border-top: 1px solid #eeeeee;
        padding-top: 14px;
        font-size: 12px;
        color: #6b7280;
    }

    #admin-dashboard .fm-network-total strong {
        color: #171717;
        font-size: 17px;
    }


    /* ==========================================
       BARANGAY FILTER
    ========================================== */

    #admin-dashboard .fm-ops-filter {
        position: relative;
        overflow: visible;
    }

    #admin-dashboard #fm-ops-picker-slot {
        width: 100%;
        max-width: 500px;
    }

    #admin-dashboard .barangay-picker {
        position: relative;
        min-width: 0;
        margin-top: 0;
    }

    #admin-dashboard .barangay-picker-trigger {
        width: 100%;
        min-height: 45px;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        padding: 10px 12px;
        color: #171717;
    }

    #admin-dashboard .barangay-picker-name {
        min-width: 0;
        white-space: normal;
        overflow-wrap: anywhere;
        text-overflow: initial;
    }

    #admin-dashboard .barangay-picker-trigger svg {
        color: #c90000;
    }

    #admin-dashboard .barangay-picker-menu {
        z-index: 1100;
    }

    #admin-dashboard .fm-ops-label-toggle {
        display: flex;
        align-items: center;
        gap: 9px;

        margin: 15px 0 0;
        font-size: 13px;
        color: #525252;
        cursor: pointer;
    }

    #admin-dashboard .fm-ops-label-toggle input {
        width: 17px;
        height: 17px;
        accent-color: #c90000;
    }


    /* ==========================================
       LIVE DISPATCH MAP
    ========================================== */

    #admin-dashboard .admin-bottom-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
        margin: 0;
        min-width: 0;
    }

    #admin-dashboard .map-card {
        width: 100%;
        overflow: hidden;
    }

    #admin-dashboard .map-card .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 14px;
    }

    #admin-dashboard .map-card .panel-header h2 {
        font-size: 18px;
        line-height: 1.4;
    }

    #admin-dashboard #adminDispatchMap {
        width: 100%;
        height: clamp(350px, 54vh, 580px);
        min-height: 320px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        z-index: 0;
    }

    #admin-dashboard .map-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 11px;
    }

    #admin-dashboard[data-fm-labels="off"]
    .barangay-map-label {
        display: none !important;
    }

    #admin-dashboard .barangay-map-label {
        font-size: 10px;
        font-weight: 650;
    }

    #admin-dashboard .map-data-attribution {
        display: block;
        margin-top: 12px;
        font-size: 10px;
        line-height: 1.5;
        color: #737373;
    }


    /* ==========================================
       COVERAGE ANALYTICS
    ========================================== */

    #admin-dashboard .fm-ops-coverage {
        margin: 12px 0 20px;
        scroll-margin-top: 20px;
    }

    #admin-dashboard .fm-coverage-metrics {
        display: grid;
        grid-template-columns:
            repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    #admin-dashboard .fm-coverage-metric {
        display: flex;
        flex-direction: column;
        gap: 6px;

        padding: 16px;
        min-width: 0;

        background: #f9fafb;
        border: 1px solid #eeeeee;
        border-radius: 11px;
    }

    #admin-dashboard .fm-coverage-metric span {
        font-size: 12px;
        font-weight: 650;
        color: #525252;
    }

    #admin-dashboard .fm-coverage-metric strong {
        font-size: 28px;
        line-height: 1.25;
        font-weight: 800;
        color: #171717;
    }

    #admin-dashboard .fm-coverage-metric small {
        font-size: 11px;
        line-height: 1.6;
        color: #6b7280;
    }

    #admin-dashboard .fm-coverage-metric.covered {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }

    #admin-dashboard .fm-coverage-metric.covered strong {
        color: #15803d;
    }

    #admin-dashboard .fm-coverage-metric.uncovered {
        background: #fff7ed;
        border-color: #fed7aa;
    }

    #admin-dashboard .fm-coverage-metric.uncovered strong {
        color: #b45309;
    }

    #admin-dashboard .coverage-chart-scroll {
        max-height: 350px;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
    }


    /* ==========================================
       RESPONSIVE TABLET
    ========================================== */

    @@media (max-width: 1250px) {

        #admin-dashboard .admin-stats {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

        #admin-dashboard .fm-ops-row {
            grid-template-columns:
                minmax(0, 1fr);
        }

    }

    @@media (max-width: 900px) {

        #admin-dashboard {
            padding: 20px 18px 30px;
            gap: 16px;
        }

    }


    /* ==========================================
       RESPONSIVE MOBILE
    ========================================== */

    @@media (max-width: 600px) {

        #admin-dashboard {
            padding: 15px 12px 25px;
            gap: 14px;
        }

        #admin-dashboard .admin-page-header {
            padding: 20px;
            border-radius: 14px;
        }

        #admin-dashboard .admin-page-header h1 {
            font-size: 26px;
        }

        #admin-dashboard .admin-stats {
            gap: 9px;
        }

        #admin-dashboard .admin-stat {
            min-height: 125px;
            padding: 13px;
        }

        #admin-dashboard .stat-copy > strong {
            font-size: 23px;
        }

        #admin-dashboard .stat-copy > span {
            font-size: 11px;
        }

        #admin-dashboard .admin-stat-icon {
            width: 32px;
            height: 32px;
            flex-basis: 32px;
        }

        #admin-dashboard .admin-stat-icon svg {
            width: 17px;
            height: 17px;
        }

        #admin-dashboard .barangay-coverage-stat {
            grid-template-columns:
                minmax(0, 1fr) 32px;
        }

        #admin-dashboard .fm-ops-panel,
        #admin-dashboard .attention-card,
        #admin-dashboard .map-card,
        #admin-dashboard .distribution-card,
        #admin-dashboard .fm-admin-filter-panel {
            padding: 16px;
            border-radius: 14px;
        }

        #admin-dashboard .fm-ops-actions {
            gap: 9px;
        }

        #admin-dashboard .fm-ops-action {
            min-height: 145px;
            padding: 12px;
        }

        #admin-dashboard .fm-ops-action strong {
            font-size: 13px;
        }

        #admin-dashboard .fm-ops-action small {
            font-size: 11px;
        }

        #admin-dashboard .attention-item {
            grid-template-columns:
                36px minmax(0, 1fr);
        }

        #admin-dashboard .attention-item a {
            grid-column: 2;
            justify-self: start;
        }

        #admin-dashboard .fm-coverage-metrics {
            grid-template-columns:
                minmax(0, 1fr);
        }

        #admin-dashboard #adminDispatchMap {
            height: 350px;
            min-height: 280px;
        }

    }

    @@media (max-width: 360px) {

        #admin-dashboard .admin-stats,
        #admin-dashboard .fm-ops-actions {
            grid-template-columns:
                minmax(0, 1fr);
        }

    }

    @@media (prefers-reduced-motion: reduce) {

        #admin-dashboard *,
        #admin-dashboard *::before,
        #admin-dashboard *::after {
            transition: none !important;
            animation: none !important;
        }

    }

</style>


<script>

(function () {

    function initializeOperationsCenter() {

        const root = document.getElementById(
            'admin-dashboard'
        );

        if (!root || root.dataset.opsInitialized) {
            return;
        }

        root.dataset.opsInitialized = 'true';

        const stats = root.querySelector(
            '.admin-stats'
        );

        const attention = root.querySelector(
            '.attention-card'
        );

        const operations = document.getElementById(
            'fm-ops-row'
        );

        const mapPanel = root.querySelector(
            '.admin-bottom-grid'
        );

        const chartPanel = root.querySelector(
            '.barangay-distribution-card'
        );

        const coverage = document.getElementById(
            'fm-ops-coverage'
        );

        const newFilter = document.getElementById(
            'fm-ops-filter'
        );

        const picker = document.getElementById(
            'barangay-picker'
        );

        const pickerStatus = document.getElementById(
            'barangay-picker-status'
        );

        const previousFilter = root.querySelector(
            '.fm-admin-filter-panel'
        );


        /* ======================================
           UPDATE PAGE HEADING
        ====================================== */

        const kicker = root.querySelector(
            '.admin-page-header .live-kicker'
        );

        if (kicker) {
            kicker.textContent =
                'FIXMOTO - OPERATIONS CENTER';
        }


        /* ======================================
           MOVE EXISTING PRIORITY ALERTS
        ====================================== */

        if (attention) {

            const title = attention.querySelector(
                '.panel-header h2'
            );

            if (title) {
                title.textContent = 'Priority Alerts';
            }

        }


        /* ======================================
           REUSE EXISTING BARANGAY FILTER
        ====================================== */

        let activeFilter = previousFilter || newFilter;

        if (!previousFilter && newFilter && picker) {

            const slot = document.getElementById(
                'fm-ops-picker-slot'
            );

            if (slot) {

                slot.appendChild(picker);

                if (pickerStatus) {
                    slot.appendChild(pickerStatus);
                }

                newFilter.hidden = false;

            }

        }


        /* ======================================
           REARRANGE DASHBOARD COMPONENTS
        ====================================== */

        if (stats && stats.parentElement === root) {

            let anchor = stats;

            [
                attention,
                operations,
                activeFilter,
                mapPanel,
                chartPanel

            ].filter(Boolean).forEach(element => {

                anchor.after(element);

                anchor = element;

            });

        }


        /* ======================================
           ADD COVERAGE ANALYTICS TO CHART
        ====================================== */

        if (chartPanel && coverage) {

            const chartScroll = chartPanel.querySelector(
                '.coverage-chart-scroll'
            );

            if (
                chartScroll &&
                chartScroll.parentElement === chartPanel
            ) {

                chartPanel.insertBefore(
                    coverage,
                    chartScroll
                );

            } else {

                chartPanel.prepend(coverage);

            }

        }


        /* ======================================
           BARANGAY LABEL VISIBILITY
        ====================================== */

        let labelToggle = document.getElementById(
            'fm-admin-label-toggle'
        );

        if (!labelToggle) {

            labelToggle = document.getElementById(
                'fm-ops-label-toggle'
            );

            const labelControl = document.getElementById(
                'fm-ops-label-control'
            );

            if (previousFilter && labelControl) {

                previousFilter.appendChild(
                    labelControl
                );

            }

        }

        function updateLabels() {

            root.dataset.fmLabels =
                labelToggle && labelToggle.checked
                    ? 'on'
                    : 'off';

        }

        if (labelToggle) {

            labelToggle.addEventListener(
                'change',
                updateLabels
            );

        }

        updateLabels();


        /* ======================================
           SYNCHRONIZE COVERAGE COUNTS
        ====================================== */

        const existingCovered = document.getElementById(
            'covered-barangay-count'
        );

        const existingTotal = document.getElementById(
            'total-barangay-count'
        );

        function syncCoverage() {

            if (!existingCovered || !existingTotal) {
                return;
            }

            const covered = parseInt(
                existingCovered.textContent.trim(),
                10
            );

            const total = parseInt(
                existingTotal.textContent.trim(),
                10
            );

            if (
                !Number.isFinite(covered) ||
                !Number.isFinite(total)
            ) {
                return;
            }

            const uncovered = Math.max(
                0,
                total - covered
            );

            const values = {

                'fm-covered-value': covered,

                'fm-uncovered-value': uncovered,

                'fm-total-value': total

            };

            Object.entries(values).forEach(
                ([id, value]) => {

                    const element =
                        document.getElementById(id);

                    if (element) {
                        element.textContent = value;
                    }

                }
            );

        }

        syncCoverage();

        if (
            typeof MutationObserver !== 'undefined' &&
            existingCovered &&
            existingTotal
        ) {

            const observer = new MutationObserver(
                syncCoverage
            );

            [existingCovered, existingTotal].forEach(
                element => {

                    observer.observe(element, {

                        childList: true,

                        characterData: true,

                        subtree: true

                    });

                }
            );

        }


        /* ======================================
           RESIZE EXISTING LEAFLET MAP
        ====================================== */

        const mapElement = document.getElementById(
            'adminDispatchMap'
        );

        function refreshMapSize() {

            if (
                typeof adminMap !== 'undefined' &&
                typeof adminMap.invalidateSize === 'function'
            ) {

                adminMap.invalidateSize({
                    pan: false
                });

            }

        }

        requestAnimationFrame(refreshMapSize);

        if (
            mapElement &&
            typeof ResizeObserver !== 'undefined'
        ) {

            const mapObserver = new ResizeObserver(
                refreshMapSize
            );

            mapObserver.observe(mapElement);

        }


        /* ======================================
           INITIALIZE ICONS
        ====================================== */

        window.lucide?.createIcons?.();

    }

    if (document.readyState === 'loading') {

        document.addEventListener(

            'DOMContentLoaded',

            initializeOperationsCenter,

            { once: true }

        );

    } else {

        initializeOperationsCenter();

    }

})();

</script>

@endsection
