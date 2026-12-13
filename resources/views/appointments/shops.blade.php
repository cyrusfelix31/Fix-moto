@php

    // USE SHOP RECORDS FROM THE CONTROLLER

    $shops = $shops ?? \App\Models\MechanicProfile::query()
        ->where('is_verified', true)
        ->where('verification_status', 'fully_verified')
        ->with(['activeMembers', 'barangay'])
        ->orderByDesc('is_online')
        ->orderBy('shop_name')
        ->get();

    // ENSURE BARANGAY RELATIONSHIP IS LOADED

    $shops->loadMissing('barangay');

    // SHOP COUNTERS

    $totalShops = $shops->count();

    $onlineShops = $shops
        ->where('is_online', true)
        ->count();

    $offlineShops = $totalShops - $onlineShops;

@endphp

<style>

    /* ==========================================
       FIXMOTO SHOP DIRECTORY
    ========================================== */

    .shop-directory {
        --primary: #c90000;
        --primary-hover: #a90000;
        --border: #e5e7eb;
        --muted: #6b7280;
        --text: #171717;
        --green: #15803d;
        width: 100%;
        min-width: 0;
        color: var(--text);
    }

    .shop-directory,
    .shop-directory * {
        box-sizing: border-box;
    }

    .shop-directory [hidden] {
        display: none !important;
    }

    /* SUMMARY CARDS */

    .shop-overview-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .shop-overview-card {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-width: 0;
        padding: 20px;
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 15px;
        box-shadow: 0 2px 5px rgba(0,0,0,.025);
    }

    .shop-overview-content {
        min-width: 0;
    }

    .shop-overview-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--muted);
        margin-bottom: 8px;
    }

    .shop-overview-value {
        font-size: 31px;
        font-weight: 800;
        line-height: 1.2;
        color: var(--text);
    }

    .shop-overview-value.online {
        color: #15803d;
    }

    .shop-overview-value.offline {
        color: #737373;
    }

    .shop-overview-icon {
        width: 45px;
        height: 45px;
        flex: 0 0 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
    }

    .shop-overview-icon svg {
        width: 23px;
        height: 23px;
    }

    .shop-overview-icon.total {
        background: #fce8e8;
        color: #c90000;
    }

    .shop-overview-icon.online {
        background: #dcfce7;
        color: #15803d;
    }

    .shop-overview-icon.offline {
        background: #f3f4f6;
        color: #737373;
    }

    /* ==========================================
       SEARCH AND FILTER PANEL
    ========================================== */

    .shop-search-panel {
        padding: 20px;
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 15px;
        margin-bottom: 20px;
    }

    .shop-search-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin: 0 0 10px;
    }

    .shop-search-wrapper {
        position: relative;
        width: 100%;
    }

    .shop-search-wrapper > svg {
        position: absolute;
        top: 50%;
        left: 15px;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: var(--muted);
        pointer-events: none;
    }

    .shop-directory .shop-search-input {
        display: block;
        width: 100%;
        height: 46px;
        padding: 0 44px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        outline: none;
        background: #ffffff;
        color: var(--text);
        font-size: 14px;
        transition: border-color .2s, box-shadow .2s;
    }

    .shop-directory .shop-search-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(201,0,0,.08);
    }

    .shop-search-input::-webkit-search-cancel-button {
        display: none;
    }

    .shop-clear-search {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        width: 27px;
        height: 27px;
        background: #f3f4f6;
        color: #737373;
        border: 0;
        border-radius: 7px;
        cursor: pointer;
    }

    .shop-clear-search svg {
        width: 15px;
        height: 15px;
    }

    /* ==========================================
       STATUS FILTERS
    ========================================== */

    .shop-status-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 16px;
    }

    .shop-directory .shop-filter-option {
        position: relative;
        display: inline-flex !important;
        margin: 0 !important;
        padding: 0 !important;
        cursor: pointer;
    }

    .shop-filter-option input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
    }

    .shop-directory
    .shop-filter-option > .shop-filter-content {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 8px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #ffffff;
        color: #525252;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
        transition: .2s ease;
    }

    .shop-filter-option:hover > .shop-filter-content {
        background: #fafafa;
        border-color: #cccccc;
    }

    .shop-directory
    .shop-filter-option
    input:checked + .shop-filter-content {
        border-color: #c90000;
        background: #fff1f1;
        color: #c90000;
    }

    .shop-filter-option input:focus-visible
    + .shop-filter-content {
        outline: 2px solid #c90000;
        outline-offset: 3px;
    }

    .shop-directory .shop-filter-option .filter-dot {
        display: inline-block !important;
        width: 8px !important;
        height: 8px !important;
        min-width: 8px !important;
        min-height: 8px !important;
        max-width: 8px !important;
        max-height: 8px !important;
        flex: 0 0 8px !important;
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        border-radius: 50% !important;
    }

    .shop-directory .filter-dot.online {
        background: #16a34a !important;
    }

    .shop-directory .filter-dot.offline {
        background: #9ca3af !important;
    }

    .shop-filter-count {
        font-size: 11px;
        font-weight: 700;
        opacity: .8;
    }

    /* ==========================================
       RESULTS SUMMARY
    ========================================== */

    .shop-results-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin: 0 0 16px;
    }

    .shop-results-summary p {
        margin: 0;
        font-size: 13px;
        color: var(--muted);
    }

    .shop-results-summary strong {
        color: var(--text);
        font-weight: 750;
    }

    .shop-sort-info {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--muted);
        font-size: 12px;
    }

    .shop-sort-info svg {
        width: 15px;
        height: 15px;
    }

    /* ==========================================
       MECHANIC SHOP GRID
    ========================================== */

    .shop-directory-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        align-items: stretch;
    }

    .directory-shop-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 20px;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: #ffffff;
        box-shadow: 0 2px 6px rgba(0,0,0,.025);
        transition: border-color .2s, box-shadow .2s;
    }

    .directory-shop-card:hover {
        border-color: #d6b6b6;
        box-shadow: 0 5px 16px rgba(0,0,0,.055);
    }

    /* SHOP HEADER */

    .directory-shop-header {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .directory-shop-icon {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #fce8e8;
        color: var(--primary);
    }

    .directory-shop-icon svg {
        width: 24px;
        height: 24px;
    }

    .directory-shop-name {
        flex: 1;
        min-width: 0;
    }

    .directory-shop-name h2 {
        font-size: 17px;
        font-weight: 800;
        line-height: 1.4;
        color: var(--text);
        margin: 0 0 5px;
        overflow-wrap: anywhere;
    }

    .directory-verified {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 600;
        color: #15803d;
    }

    .directory-verified svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    /* ==========================================
       ONLINE AND OFFLINE STATUS
    ========================================== */

    .directory-status {
        display: inline-flex;
        align-items: center;
        flex-shrink: 0;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .directory-status::before {
        content: '';
        display: inline-block;
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        background: currentColor;
        border-radius: 50%;
    }

    .directory-status.online {
        color: #15803d;
        background: #dcfce7;
    }

    .directory-status.offline {
        color: #6b7280;
        background: #f3f4f6;
    }

    /* SHOP ADDRESS */

    .directory-address {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        min-height: 40px;
        margin: 17px 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .directory-address svg {
        width: 16px;
        height: 16px;
        flex: 0 0 16px;
        margin-top: 2px;
    }

    /* ==========================================
       AVAILABLE SERVICES
    ========================================== */

    .directory-services {
        padding-top: 16px;
        border-top: 1px solid #eeeeee;
        margin-bottom: 18px;
    }

    .directory-services-heading {
        margin-bottom: 11px;
        font-size: 12px;
        font-weight: 750;
        color: #525252;
    }

    .directory-service-list {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .directory-service-tag {
        display: inline-flex;
        align-items: center;
        padding: 6px 9px;
        background: #f6f6f6;
        border: 1px solid #ebebeb;
        border-radius: 6px;
        color: #404040;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .directory-no-services {
        font-size: 12px;
        color: #737373;
    }

    /* SHOW MORE SERVICES */

    .directory-extra-services {
        margin-top: 7px;
    }

    .directory-more-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 0;
        background: none;
        border: none;
        color: var(--primary);
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        text-align: left;
    }

    .directory-more-btn svg {
        width: 13px;
        height: 13px;
    }

    /* ==========================================
       BOOKING FOOTER
    ========================================== */

    .directory-footer {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid #eeeeee;
    }

    .directory-booking-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .directory-booking-status svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .directory-booking-status.enabled {
        color: #15803d;
    }

    .directory-booking-status.disabled {
        color: #737373;
    }

    /* BOOK APPOINTMENT BUTTON */

    .directory-book-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        min-height: 43px;
        padding: 11px 15px;
        border: 1px solid var(--primary);
        border-radius: 9px;
        background: var(--primary);
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 750;
        text-decoration: none !important;
        cursor: pointer;
        transition: background .2s;
    }

    .directory-book-btn:hover {
        background: var(--primary-hover);
        border-color: var(--primary-hover);
    }

    .directory-book-btn svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .directory-book-btn:disabled,
    .directory-book-btn:disabled:hover {
        background: #f3f4f6;
        border-color: #e5e7eb;
        color: #737373 !important;
        cursor: not-allowed;
        opacity: 1;
        box-shadow: none;
    }

    /* ==========================================
       EMPTY STATE
    ========================================== */

    .shop-empty-state {
        background: #ffffff;
        border: 1px dashed #d1d5db;
        border-radius: 15px;
        padding: 45px 20px;
        text-align: center;
    }

    .shop-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 62px;
        height: 62px;
        margin: 0 auto 16px;
        background: #fff1f1;
        color: var(--primary);
        border-radius: 50%;
    }

    .shop-empty-icon svg {
        width: 29px;
        height: 29px;
    }

    .shop-empty-state h3 {
        font-size: 18px;
        font-weight: 750;
        margin: 0 0 9px;
        color: var(--text);
    }

    .shop-empty-state p {
        color: var(--muted);
        font-size: 13px;
        margin: 0 0 20px;
        line-height: 1.6;
    }

    .shop-reset-btn {
        padding: 10px 16px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #ffffff;
        color: #404040;
        font-size: 12px;
        font-weight: 750;
        cursor: pointer;
    }

    .shop-reset-btn:hover {
        color: var(--primary);
        border-color: var(--primary);
    }

    /* ACCESSIBILITY */

    .shop-directory button:focus-visible,
    .shop-directory a:focus-visible {
        outline: 2px solid var(--primary);
        outline-offset: 3px;
    }

    /* ==========================================
       RESPONSIVE TABLET
    ========================================== */

    @@media (max-width: 1150px) {

        .shop-overview-card {
            padding: 16px;
        }

        .directory-shop-card {
            padding: 17px;
        }

        .directory-shop-header {
            flex-wrap: wrap;
        }

        .directory-shop-name h2 {
            font-size: 16px;
        }

    }

    @@media (max-width: 900px) {

        .shop-directory-list {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
        }

        .directory-shop-header {
            flex-wrap: nowrap;
        }

        .shop-overview-grid {
            gap: 10px;
        }

    }

    /* ==========================================
       RESPONSIVE MOBILE
    ========================================== */

    @@media (max-width: 600px) {

        .shop-overview-grid {
            gap: 8px;
            margin-bottom: 16px;
        }

        .shop-overview-card {
            padding: 12px;
        }

        .shop-overview-icon {
            display: none;
        }

        .shop-overview-label {
            font-size: 11px;
        }

        .shop-overview-value {
            font-size: 25px;
        }

        .shop-search-panel {
            padding: 15px;
        }

        .shop-status-filters {
            gap: 6px;
        }

        .shop-directory
        .shop-filter-option > .shop-filter-content {
            font-size: 11px;
            padding: 8px 10px;
        }

        .directory-shop-card {
            padding: 16px;
        }

        .directory-shop-icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .directory-shop-icon svg {
            width: 21px;
            height: 21px;
        }

        .directory-shop-name h2 {
            font-size: 15px;
        }

        .directory-address {
            min-height: auto;
        }

        .shop-results-summary {
            align-items: flex-start;
            flex-direction: column;
        }

    }

    @@media (max-width: 350px) {

        .directory-shop-header {
            flex-wrap: wrap;
        }

        .shop-overview-card {
            padding: 9px;
        }

    }

    @@media (prefers-reduced-motion: reduce) {

        .shop-directory * {
            transition: none !important;
        }

    }

</style>


{{-- ==========================================
     FIXMOTO SHOP DIRECTORY
========================================== --}}

<div class="shop-directory">

    {{-- SHOP SUMMARY CARDS --}}

    <div class="shop-overview-grid">

        {{-- VERIFIED SHOPS --}}

        <div class="shop-overview-card">

            <div class="shop-overview-content">

                <span class="shop-overview-label">
                    Verified Shops
                </span>

                <div class="shop-overview-value">
                    {{ $totalShops }}
                </div>

            </div>

            <div class="shop-overview-icon total">
                <i data-lucide="store"></i>
            </div>

        </div>


        {{-- ONLINE SHOPS --}}

        <div class="shop-overview-card">

            <div class="shop-overview-content">

                <span class="shop-overview-label">
                    Online Shops
                </span>

                <div class="shop-overview-value online">
                    {{ $onlineShops }}
                </div>

            </div>

            <div class="shop-overview-icon online">
                <i data-lucide="circle-check"></i>
            </div>

        </div>


        {{-- OFFLINE SHOPS --}}

        <div class="shop-overview-card">

            <div class="shop-overview-content">

                <span class="shop-overview-label">
                    Offline Shops
                </span>

                <div class="shop-overview-value offline">
                    {{ $offlineShops }}
                </div>

            </div>

            <div class="shop-overview-icon offline">
                <i data-lucide="circle-minus"></i>
            </div>

        </div>

    </div>


    {{-- ==========================================
         SEARCH AND FILTERING
    ========================================== --}}

    <section class="shop-search-panel">

        <label
            class="shop-search-label"
            for="shop-directory-search">

            Search mechanic shops

        </label>

        <div class="shop-search-wrapper">

            <i data-lucide="search"></i>

            <input
                type="search"
                id="shop-directory-search"
                class="shop-search-input"
                placeholder="Search shop name, barangay, street or service..."
                autocomplete="off">

            <button
                type="button"
                id="shop-clear-search"
                class="shop-clear-search"
                aria-label="Clear search"
                hidden>

                <i data-lucide="x"></i>

            </button>

        </div>


        {{-- ALL, ONLINE AND OFFLINE FILTERS --}}

        <div
            class="shop-status-filters"
            role="group"
            aria-label="Filter shops by status">

            <label class="shop-filter-option">

                <input
                    type="radio"
                    name="shop_status_filter"
                    value="all"
                    checked>

                <span class="shop-filter-content">

                    All Shops

                    <span class="shop-filter-count">
                        ({{ $totalShops }})
                    </span>

                </span>

            </label>


            <label class="shop-filter-option">

                <input
                    type="radio"
                    name="shop_status_filter"
                    value="online">

                <span class="shop-filter-content">

                    <span class="filter-dot online"></span>

                    Online

                    <span class="shop-filter-count">
                        ({{ $onlineShops }})
                    </span>

                </span>

            </label>


            <label class="shop-filter-option">

                <input
                    type="radio"
                    name="shop_status_filter"
                    value="offline">

                <span class="shop-filter-content">

                    <span class="filter-dot offline"></span>

                    Offline

                    <span class="shop-filter-count">
                        ({{ $offlineShops }})
                    </span>

                </span>

            </label>

        </div>

    </section>


    {{-- ==========================================
         RESULTS SUMMARY
    ========================================== --}}

    <div class="shop-results-summary">

        <p aria-live="polite">

            Showing

            <strong id="shop-result-count">
                {{ $totalShops }}
            </strong>

            of

            <strong>
                {{ $totalShops }}
            </strong>

            mechanic shops

        </p>

        <span class="shop-sort-info">

            <i data-lucide="arrow-down-wide-narrow"></i>

            Online shops first

        </span>

    </div>


    {{-- ==========================================
         MECHANIC SHOP CARDS
    ========================================== --}}

    <div class="shop-directory-list">

        @foreach($shops as $shop)

            @php

                $services =
                    \App\Services\ShopServiceCatalog::normalize(
                        $shop->services ?? []
                    );

                $serviceLabels = array_values(
                    array_unique(
                        array_map(
                            fn ($service) =>
                                \App\Services\ShopServiceCatalog::label(
                                    $service
                                ),
                            $services
                        )
                    )
                );

                $visibleServices = array_slice(
                    $serviceLabels,
                    0,
                    4
                );

                $extraServices = array_slice(
                    $serviceLabels,
                    4
                );


                /*
                |--------------------------------------------------------------------------
                | ONLINE AND OFFLINE BOOKING VALIDATION
                |--------------------------------------------------------------------------
                */

                $isOnline = (bool) $shop->is_online;

                $acceptsAppointments =
                    $isOnline
                    && (bool) $shop->appointments_enabled;


                /*
                |--------------------------------------------------------------------------
                | SEARCHABLE SHOP INFORMATION
                |--------------------------------------------------------------------------
                */

                $searchText = implode(' ', [
                    $shop->shop_name,
                    $shop->service_address,
                    implode(' ', $serviceLabels),
                ]);

            @endphp


            <article
                class="directory-shop-card"
                data-shop-id="{{ $shop->id }}"
                data-search="{{ $searchText }} {{ $shop->getRawOriginal('barangay') ?? '' }} {{ data_get($shop->getRelations(), 'barangay.name', '') }}"
                data-status="{{ $isOnline ? 'online' : 'offline' }}">

                {{-- SHOP HEADER --}}

                <div class="directory-shop-header">

                    <div class="directory-shop-icon">

                        <i data-lucide="store"></i>

                    </div>

                    <div class="directory-shop-name">

                        <h2>
                            {{ $shop->shop_name }}
                        </h2>

                        <div class="directory-verified">

                            <i data-lucide="badge-check"></i>

                            Verified mechanic shop

                        </div>

                    </div>


                    {{-- ONLINE OR OFFLINE STATUS --}}

                    <span class="directory-status {{ $isOnline ? 'online' : 'offline' }}">

                        {{ $isOnline ? 'Online' : 'Offline' }}

                    </span>

                </div>


                {{-- SHOP ADDRESS --}}

                <div class="directory-address">

                    <i data-lucide="map-pin"></i>

                    <span>

                        {{ $shop->service_address
                            ?: 'Address not available' }}

                    </span>

                </div>


                {{-- AVAILABLE SERVICES --}}

                <div class="directory-services">

                    <div class="directory-services-heading">

                        Available Services

                        @if(count($serviceLabels) > 0)

                            ({{ count($serviceLabels) }})

                        @endif

                    </div>


                    <div class="directory-service-list">

                        @forelse($visibleServices as $service)

                            <span class="directory-service-tag">

                                {{ $service }}

                            </span>

                        @empty

                            <span class="directory-no-services">

                                No services listed

                            </span>

                        @endforelse

                    </div>


                    {{-- ADDITIONAL SERVICES --}}

                    @if(count($extraServices) > 0)

                        <div
                            id="extra-services-{{ $shop->id }}"
                            class="directory-extra-services"
                            hidden>

                            <div class="directory-service-list">

                                @foreach($extraServices as $service)

                                    <span class="directory-service-tag">

                                        {{ $service }}

                                    </span>

                                @endforeach

                            </div>

                        </div>


                        <button
                            type="button"
                            class="directory-more-btn"
                            data-target="extra-services-{{ $shop->id }}"
                            data-count="{{ count($extraServices) }}"
                            aria-expanded="false"
                            aria-controls="extra-services-{{ $shop->id }}">

                            <span class="more-btn-text">

                                +{{ count($extraServices) }} more services

                            </span>

                            <i data-lucide="chevron-down"></i>

                        </button>

                    @endif

                </div>


                {{-- ==========================================
                     BOOK APPOINTMENT FOOTER
                ========================================== --}}

                <div class="directory-footer">

                    @if($acceptsAppointments)

                        {{-- ONLINE AND ACCEPTING APPOINTMENTS --}}

                        <span class="directory-booking-status enabled">

                            <i data-lucide="calendar-check"></i>

                            Accepting appointments

                        </span>


                        <a
                            href="{{ route(
                                'rider.appointments.create',
                                array_filter([
                                    'shop_id' => $shop->id,
                                    'vehicle_id' => request('vehicle_id'),
                                    'services' => request('services', []),
                                ])
                            ) }}"
                            class="directory-book-btn">

                            <i data-lucide="calendar-plus"></i>

                            Book Appointment

                        </a>

                    @else

                        {{-- OFFLINE OR DISABLED APPOINTMENTS --}}

                        <span class="directory-booking-status disabled">

                            <i data-lucide="calendar-x"></i>

                            @if(!$isOnline)

                                Shop is offline — not accepting appointments

                            @else

                                Not accepting appointments

                            @endif

                        </span>


                        <button
                            type="button"
                            class="directory-book-btn"
                            disabled
                            aria-disabled="true">

                            <i data-lucide="calendar-x"></i>

                            @if(!$isOnline)

                                Shop is Offline

                            @else

                                Booking Unavailable

                            @endif

                        </button>

                    @endif

                </div>

            </article>

        @endforeach

    </div>


    {{-- ==========================================
         EMPTY SEARCH RESULTS
    ========================================== --}}

    <div
        id="shop-directory-empty"
        class="shop-empty-state"
        @if($totalShops > 0)
            hidden
        @endif>

        <div class="shop-empty-icon">

            <i data-lucide="search"></i>

        </div>

        <h3>No mechanic shops found</h3>

        <p>

            Try a different shop name, location,
            service or availability status.

        </p>

        <button
            type="button"
            id="shop-reset-filter"
            class="shop-reset-btn">

            Reset Filters

        </button>

    </div>

</div>


{{-- ==========================================
     SEARCH, FILTER AND LIVE STATUS UPDATES
========================================== --}}

<script>

(function () {

    function initializeShopDirectory() {

        const directory = document.querySelector(
            '.shop-directory'
        );

        if (!directory || directory.dataset.initialized) {
            return;
        }


        /* ======================================
           DIRECTORY ELEMENTS
        ====================================== */

        const search = directory.querySelector(
            '#shop-directory-search'
        );

        const clear = directory.querySelector(
            '#shop-clear-search'
        );

        const reset = directory.querySelector(
            '#shop-reset-filter'
        );

        const count = directory.querySelector(
            '#shop-result-count'
        );

        const empty = directory.querySelector(
            '#shop-directory-empty'
        );

        const list = directory.querySelector(
            '.shop-directory-list'
        );

        const filters = [

            ...directory.querySelectorAll(
                'input[name="shop_status_filter"]'
            )

        ];


        if (
            !search ||
            !clear ||
            !reset ||
            !count ||
            !empty ||
            !list
        ) {
            return;
        }

        directory.dataset.initialized = 'true';


        /* ======================================
           SEARCH AND STATUS FILTERING
        ====================================== */

        function filterShops() {

            const keyword = search.value
                .trim()
                .toLowerCase()
                .replace(/^(barangay|brgy\.?)\s+/i, '')
                .trim();

            const status = filters.find(
                filter => filter.checked
            )?.value || 'all';

            let visible = 0;


            list.querySelectorAll(
                '.directory-shop-card'
            ).forEach(card => {

                const matches =

                    keyword.split(/\s+/)
                    .filter(Boolean)
                    .every(word =>
                        (card.dataset.search || '')
                        .toLowerCase().includes(word)
                    )

                    && (

                        status === 'all'

                        || card.dataset.status === status

                    );

                card.hidden = !matches;

                if (matches) {
                    visible++;
                }

            });


            count.textContent = visible;

            empty.hidden = visible !== 0;

            clear.hidden = !search.value.length;

        }


        /* ======================================
           SHOW MORE OR FEWER SERVICES
        ====================================== */

        function setExpanded(button, expanded) {

            const target = document.getElementById(
                button.dataset.target
            );

            const text = button.querySelector(
                '.more-btn-text'
            );

            if (
                !target ||
                !list.contains(target) ||
                !text
            ) {
                return;
            }

            target.hidden = !expanded;

            button.setAttribute(
                'aria-expanded',
                String(expanded)
            );

            text.textContent = expanded

                ? 'Show fewer services'

                : `+${button.dataset.count} more services`;


            const arrow = button.querySelector('svg');

            if (arrow) {

                arrow.style.transform = expanded

                    ? 'rotate(180deg)'

                    : 'rotate(0deg)';

            }

        }


        /* ======================================
           SEARCH INPUT EVENT
        ====================================== */

        search.addEventListener(
            'input',
            filterShops
        );


        /* ======================================
           ONLINE AND OFFLINE FILTER EVENTS
        ====================================== */

        filters.forEach(filter => {

            filter.addEventListener(
                'change',
                filterShops
            );

        });


        /* ======================================
           CLEAR SEARCH
        ====================================== */

        clear.addEventListener('click', () => {

            search.value = '';

            search.focus();

            filterShops();

        });


        /* ======================================
           RESET ALL FILTERS
        ====================================== */

        reset.addEventListener('click', () => {

            search.value = '';

            const all = filters.find(
                filter => filter.value === 'all'
            );

            if (all) {

                all.checked = true;

            }

            filterShops();

        });


        /* ======================================
           SHOW MORE SERVICES EVENT
           EVENT DELEGATION FOR UPDATED CARDS
        ====================================== */

        list.addEventListener('click', event => {

            const button = event.target.closest(
                '.directory-more-btn'
            );

            if (button && list.contains(button)) {

                setExpanded(

                    button,

                    button.getAttribute(
                        'aria-expanded'
                    ) !== 'true'

                );

            }

        });


        /* ======================================
           AUTOMATIC SHOP STATUS REFRESH
        ====================================== */

        let lastSnapshot = null;

        let refreshing = false;


        async function refreshShops() {

            /*
            |--------------------------------------------------------------------------
            | PREVENT DUPLICATE REQUESTS
            |--------------------------------------------------------------------------
            */

            if (
                refreshing ||
                document.hidden ||
                !directory.isConnected
            ) {
                return;
            }

            refreshing = true;

            try {

                /*
                |--------------------------------------------------------------------------
                | FETCH LATEST SHOP DATA FROM LARAVEL
                |--------------------------------------------------------------------------
                */

                const response = await fetch(

                    window.location.href,

                    {
                        method: 'GET',

                        credentials: 'same-origin',

                        cache: 'no-store',

                        headers: {

                            Accept: 'text/html'

                        }
                    }

                );


                /*
                |--------------------------------------------------------------------------
                | VALIDATE SERVER RESPONSE
                |--------------------------------------------------------------------------
                */

                if (
                    !response.ok ||
                    response.redirected
                ) {
                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | PARSE UPDATED DIRECTORY
                |--------------------------------------------------------------------------
                */

                const html = await response.text();

                const doc = new DOMParser()
                    .parseFromString(

                        html,

                        'text/html'

                    );

                const next = doc.querySelector(
                    '.shop-directory'
                );

                const nextList = next?.querySelector(
                    '.shop-directory-list'
                );

                if (
                    !nextList ||
                    !directory.isConnected
                ) {
                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | SKIP UNCHANGED RECORDS
                |--------------------------------------------------------------------------
                */

                const snapshot = nextList.innerHTML;

                if (snapshot === lastSnapshot) {

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | PRESERVE EXPANDED SERVICES
                |--------------------------------------------------------------------------
                */

                const expanded = new Set(

                    [

                        ...list.querySelectorAll(
                            '.directory-more-btn[aria-expanded="true"]'
                        )

                    ].map(
                        button => button.dataset.target
                    )

                );


                /*
                |--------------------------------------------------------------------------
                | PRESERVE KEYBOARD FOCUS
                |--------------------------------------------------------------------------
                */

                const focusedCard =
                    document.activeElement?.closest(
                        '.directory-shop-card'
                    );

                const focusedId =
                    focusedCard?.dataset.shopId;

                const focusedClass =
                    document.activeElement?.matches(
                        '.directory-more-btn'
                    )

                    ? '.directory-more-btn'

                    : '.directory-book-btn';


                /*
                |--------------------------------------------------------------------------
                | UPDATE ALL SHOP CARDS
                |--------------------------------------------------------------------------
                */

                list.replaceChildren(

                    ...Array.from(

                        nextList.children,

                        child => document.importNode(
                            child,
                            true
                        )

                    )

                );


                /*
                |--------------------------------------------------------------------------
                | CALCULATE CURRENT ONLINE AND OFFLINE COUNTS
                |--------------------------------------------------------------------------
                */

                const cards = [

                    ...list.querySelectorAll(
                        '.directory-shop-card'
                    )

                ];

                const online = cards.filter(

                    card => card.dataset.status === 'online'

                ).length;

                const counts = {

                    all: cards.length,

                    online: online,

                    offline: cards.length - online

                };


                /*
                |--------------------------------------------------------------------------
                | UPDATE OVERVIEW COUNTERS
                |--------------------------------------------------------------------------
                */

                const values = directory.querySelectorAll(
                    '.shop-overview-value'
                );

                if (values.length === 3) {

                    values[0].textContent =
                        counts.all;

                    values[1].textContent =
                        counts.online;

                    values[2].textContent =
                        counts.offline;

                }


                /*
                |--------------------------------------------------------------------------
                | UPDATE FILTER COUNTERS
                |--------------------------------------------------------------------------
                */

                filters.forEach(filter => {

                    const label = filter
                        .closest('label')
                        ?.querySelector(
                            '.shop-filter-count'
                        );

                    if (label) {

                        label.textContent =
                            `(${counts[filter.value]})`;

                    }

                });


                /*
                |--------------------------------------------------------------------------
                | UPDATE TOTAL RESULTS
                |--------------------------------------------------------------------------
                */

                const total = directory.querySelector(
                    '.shop-results-summary p strong:last-of-type'
                );

                if (total) {

                    total.textContent = counts.all;

                }


                /*
                |--------------------------------------------------------------------------
                | REINITIALIZE LUCIDE ICONS
                |--------------------------------------------------------------------------
                */

                window.lucide?.createIcons?.();


                /*
                |--------------------------------------------------------------------------
                | RESTORE EXPANDED SERVICES
                |--------------------------------------------------------------------------
                */

                list.querySelectorAll(
                    '.directory-more-btn'
                ).forEach(button => {

                    if (

                        expanded.has(
                            button.dataset.target
                        )

                    ) {

                        setExpanded(button, true);

                    }

                });


                /*
                |--------------------------------------------------------------------------
                | RETAIN EXISTING SEARCH AND FILTER
                |--------------------------------------------------------------------------
                */

                filterShops();


                /*
                |--------------------------------------------------------------------------
                | RESTORE KEYBOARD FOCUS
                |--------------------------------------------------------------------------
                */

                if (focusedId) {

                    const card = cards.find(

                        item =>

                            item.dataset.shopId === focusedId

                            && !item.hidden

                    );

                    const control =
                        card?.querySelector(focusedClass);

                    if (control && !control.disabled) {

                        control.focus({
                            preventScroll: true
                        });

                    }

                }


                /*
                |--------------------------------------------------------------------------
                | SAVE CURRENT SNAPSHOT
                |--------------------------------------------------------------------------
                */

                lastSnapshot = snapshot;

            } catch (error) {

                console.warn(
                    'FixMoto shop refresh failed:',
                    error
                );

            } finally {

                refreshing = false;

            }

        }


        /* ======================================
           INITIALIZE DIRECTORY
        ====================================== */

        window.lucide?.createIcons?.();

        filterShops();


        /* ======================================
           AUTO REFRESH EVERY 5 SECONDS
        ====================================== */

        const timer = window.setInterval(() => {

            if (!directory.isConnected) {

                window.clearInterval(timer);

                document.removeEventListener(
                    'visibilitychange',
                    refreshShops
                );

                window.removeEventListener(
                    'focus',
                    refreshShops
                );

                return;

            }

            refreshShops();

        }, 5000);


        /* ======================================
           REFRESH WHEN RIDER RETURNS TO THE TAB
        ====================================== */

        document.addEventListener(

            'visibilitychange',

            refreshShops

        );

        window.addEventListener(

            'focus',

            refreshShops

        );


        /* ======================================
           LOAD LATEST STATUS IMMEDIATELY
        ====================================== */

        refreshShops();

    }


    /* ==========================================
       INITIALIZE WHEN DOCUMENT IS READY
    ========================================== */

    if (document.readyState === 'loading') {

        document.addEventListener(

            'DOMContentLoaded',

            initializeShopDirectory,

            { once: true }

        );

    } else {

        initializeShopDirectory();

    }

})();

</script>
