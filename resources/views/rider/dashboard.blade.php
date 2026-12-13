@extends('layouts.app')
@section('title', 'Rider Dashboard')
@section('page_title', 'Rider dashboard')

@section('content')

@php

    $firstName = \Illuminate\Support\Str::before(
        trim(auth()->user()->name ?? 'Rider'),
        ' '
    );

    $dashboardStats = [

        [
            'label' => 'My Vehicles',
            'value' => $vehicleCount,
            'description' => 'Registered vehicles',
            'icon' => 'car',
            'route' => route('rider.vehicles.index'),
        ],

        [
            'label' => 'Available Shops',
            'value' => $availableShopCount,
            'description' => 'Ready to assist',
            'icon' => 'building-2',
            'route' => route('rider.appointments'),
        ],

        [
            'label' => 'Active Requests',
            'value' => $activeRequestCount,
            'description' => 'Roadside assistance',
            'icon' => 'radio',
            'route' => route('rider.history'),
        ],

        [
            'label' => 'Completed Requests',
            'value' => $completedRequestCount,
            'description' => 'Completed roadside services',
            'icon' => 'circle-check',
            'route' => route('rider.history'),
        ],

    ];

@endphp


<style>

    /* ==========================================
       FIXMOTO RIDER DASHBOARD
    ========================================== */

    .fm-rider-dashboard {

        --primary: #c90000;
        --primary-hover: #a90000;
        --text: #171717;
        --muted: #6b7280;
        --border: #e5e7eb;
        --green: #15803d;

        display: flex;
        flex-direction: column;
        gap: 22px;
        width: 100%;
        min-width: 0;

    }

    .fm-rider-dashboard *,
    .fm-rider-dashboard *::before,
    .fm-rider-dashboard *::after {

        box-sizing: border-box;

    }

    .fm-rider-dashboard a {

        text-decoration: none !important;

    }

    .fm-rider-dashboard a:focus-visible,
    .fm-rider-dashboard button:focus-visible {

        outline: 2px solid #c90000;
        outline-offset: 4px;

    }


    /* ==========================================
       BREADCRUMB
    ========================================== */

    .fm-rider-dashboard .rider-breadcrumb {

        margin: 0;

    }


    /* ==========================================
       WELCOME SECTION
    ========================================== */

    .fm-rider-welcome {

        position: relative;
        overflow: hidden;

        display: grid;

        grid-template-columns:
            minmax(0, 1fr)
            minmax(0, 1fr);

        align-items: center;

        gap: 25px;

        padding: 28px;

        background: #ffffff;

        border: 1px solid var(--border);

        border-radius: 18px;

        box-shadow:
            0 4px 15px rgba(0, 0, 0, .025);

    }

    .fm-welcome-content {

        min-width: 0;

    }

    .fm-welcome-eyebrow {

        display: block;

        margin-bottom: 10px;

        font-size: 11px;

        font-weight: 800;

        letter-spacing: 1.5px;

        color: var(--primary);

    }

    .fm-welcome-content h2 {

        margin: 0 0 10px;

        font-size: clamp(24px, 3vw, 32px);

        font-weight: 800;

        line-height: 1.2;

        color: var(--text);

        overflow-wrap: anywhere;

    }

    .fm-welcome-content p {

        margin: 0;

        font-size: 14px;

        line-height: 1.7;

        color: var(--muted);

        max-width: 430px;

    }


    /* ==========================================
       PRIMARY ACTION BUTTONS
    ========================================== */

    .fm-rider-primary-actions {

        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 12px;

    }

    .fm-primary-action {

        display: flex;

        flex-direction: column;

        align-items: flex-start;

        justify-content: center;

        gap: 10px;

        min-width: 0;

        min-height: 140px;

        padding: 18px;

        border-radius: 13px;

        transition:

            background .2s,

            transform .2s,

            box-shadow .2s;

    }

    .fm-primary-action:hover {

        transform: translateY(-3px);

        box-shadow:
            0 6px 16px rgba(0, 0, 0, .06);

    }

    .fm-primary-action.help {

        color: #ffffff !important;

        background: #c90000;

        border: 1px solid #c90000;

    }

    .fm-primary-action.help:hover {

        background: #a90000;

    }

    .fm-primary-action.appointment {

        color: #c90000 !important;

        background: #fff1f1;

        border: 1px solid #fecaca;

    }

    .fm-primary-action.appointment:hover {

        background: #fee2e2;

    }

    .fm-action-icon-row {

        display: flex;

        align-items: center;

        justify-content: space-between;

        width: 100%;

        margin-bottom: 4px;

    }

    .fm-action-icon-row svg {

        width: 25px;

        height: 25px;

    }

    .fm-action-icon-row svg:last-child {

        width: 16px;

        height: 16px;

    }

    .fm-primary-action strong {

        font-size: 15px;

        font-weight: 750;

        line-height: 1.4;

    }

    .fm-primary-action small {

        font-size: 12px;

        line-height: 1.5;

        opacity: .9;

    }


    /* ==========================================
       DASHBOARD STATISTICS
    ========================================== */

    .fm-rider-stats {

        display: grid;

        grid-template-columns:
            repeat(4, minmax(0, 1fr));

        gap: 15px;

    }

    .fm-rider-stat-card {

        display: flex;

        align-items: flex-start;

        justify-content: space-between;

        gap: 12px;

        min-width: 0;

        min-height: 125px;

        padding: 20px;

        background: #ffffff;

        color: var(--text) !important;

        border: 1px solid var(--border);

        border-radius: 15px;

        transition:

            border-color .2s,

            box-shadow .2s,

            transform .2s;

    }

    .fm-rider-stat-card:hover {

        border-color: #fecaca;

        transform: translateY(-2px);

        box-shadow:
            0 5px 15px rgba(0, 0, 0, .04);

    }

    .fm-rider-stat-content {

        display: flex;

        flex-direction: column;

        gap: 6px;

        min-width: 0;

    }

    .fm-rider-stat-label {

        font-size: 13px;

        font-weight: 600;

        line-height: 1.5;

        color: var(--muted);

    }

    .fm-rider-stat-value {

        font-size: 30px;

        font-weight: 800;

        line-height: 1.2;

        color: var(--text);

    }

    .fm-rider-stat-description {

        font-size: 11px;

        line-height: 1.5;

        color: var(--muted);

    }

    .fm-rider-icon {

        display: grid;

        place-items: center;

        width: 43px;

        height: 43px;

        flex: 0 0 43px;

        background: #fff0f0;

        border-radius: 11px;

        color: var(--primary);

    }

    .fm-rider-icon svg {

        width: 22px;

        height: 22px;

    }


    /* ==========================================
       APPOINTMENT OVERVIEW
    ========================================== */

    .fm-rider-appointment-section {

        width: 100%;

        min-width: 0;

    }

    .fm-rider-appointment-section > section,

    .fm-rider-appointment-section > div {

        margin-top: 0 !important;

        margin-bottom: 0 !important;

    }


    /* ==========================================
       DASHBOARD CONTENT GRID
    ========================================== */

    .fm-rider-content-grid {

        display: grid;

        grid-template-columns:

            minmax(0, 1.7fr)

            minmax(0, 1fr);

        gap: 20px;

        align-items: start;

    }

    .fm-rider-panel {

        min-width: 0;

        padding: 24px;

        background: #ffffff;

        border: 1px solid var(--border);

        border-radius: 16px;

    }

    .fm-rider-panel-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        flex-wrap: wrap;

        gap: 12px;

        margin-bottom: 20px;

    }

    .fm-rider-panel-header h2 {

        margin: 0 0 6px;

        font-size: 19px;

        font-weight: 750;

        color: var(--text);

    }

    .fm-rider-panel-header p {

        margin: 0;

        font-size: 13px;

        line-height: 1.5;

        color: var(--muted);

    }


    /* ==========================================
       MECHANIC DISCOVERY MAP
    ========================================== */

    .fm-verified-shop-count {

        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding: 7px 11px;

        border-radius: 20px;

        background: #dcfce7;

        color: #15803d;

        font-size: 11px;

        font-weight: 700;

    }

    .fm-verified-shop-count svg {

        width: 15px;

        height: 15px;

    }

    .fm-rider-dashboard #rider-map {

        width: 100%;

        height: 350px;

        min-height: 280px;

        overflow: hidden;

        border: 1px solid var(--border);

        border-radius: 12px;

        background: #f3f4f6;

        z-index: 0;

    }

    .fm-map-legend {

        display: flex;

        align-items: center;

        flex-wrap: wrap;

        gap: 15px;

        margin-top: 15px;

        font-size: 12px;

        color: var(--muted);

    }

    .fm-map-legend-item {

        display: inline-flex;

        align-items: center;

        gap: 7px;

    }

    .fm-map-dot {

        display: inline-block;

        width: 10px;

        height: 10px;

        flex: 0 0 10px;

        border-radius: 50%;

    }

    .fm-map-dot.online {

        background: #15803d;

    }

    .fm-map-dot.offline {

        background: #737373;

    }

    .fm-map-helper {

        display: flex;

        align-items: flex-start;

        gap: 8px;

        margin: 15px 0 0;

        font-size: 12px;

        line-height: 1.6;

        color: var(--muted);

    }

    .fm-map-helper svg {

        width: 16px;

        height: 16px;

        flex-shrink: 0;

    }

    .fm-map-popup {

        min-width: 160px;

        line-height: 1.6;

    }

    .fm-map-popup strong {

        display: block;

        font-size: 14px;

        color: #171717;

        margin-bottom: 5px;

    }

    .fm-map-popup p {

        margin: 4px 0;

        font-size: 12px;

    }

    .fm-map-popup-status {

        font-weight: 750;

    }


    /* ==========================================
       QUICK ACCESS
    ========================================== */

    .fm-quick-access {

        display: flex;

        flex-direction: column;

        gap: 11px;

    }

    .fm-quick-access-link {

        display: flex;

        align-items: center;

        gap: 12px;

        min-width: 0;

        padding: 14px;

        background: #ffffff;

        border: 1px solid var(--border);

        border-radius: 11px;

        color: var(--text) !important;

        transition:

            background .2s,

            border-color .2s;

    }

    .fm-quick-access-link:hover {

        background: #fffafa;

        border-color: #fecaca;

    }

    .fm-quick-access-text {

        display: flex;

        flex-direction: column;

        gap: 5px;

        min-width: 0;

        flex: 1;

    }

    .fm-quick-access-text strong {

        font-size: 14px;

        font-weight: 750;

        line-height: 1.4;

    }

    .fm-quick-access-text small {

        font-size: 11px;

        line-height: 1.5;

        color: var(--muted);

    }

    .fm-quick-arrow {

        flex-shrink: 0;

        color: var(--primary);

    }

    .fm-quick-arrow svg {

        width: 17px;

        height: 17px;

    }


    /* ==========================================
       DASHBOARD FOOTER
    ========================================== */

    .fm-rider-footer {

        display: flex;

        align-items: center;

        justify-content: space-between;

        flex-wrap: wrap;

        gap: 10px;

        padding: 5px 2px;

        font-size: 11px;

        color: var(--muted);

    }

    .fm-rider-footer-brand {

        display: flex;

        align-items: center;

        gap: 7px;

    }

    .fm-rider-footer-brand svg {

        width: 15px;

        height: 15px;

    }


    /* ==========================================
       RESPONSIVE TABLET
    ========================================== */

    @@media (max-width: 1250px) {

        .fm-rider-welcome {

            grid-template-columns:
                minmax(0, 1fr);

            padding: 24px;

        }

        .fm-rider-stats {

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

        }

        .fm-rider-content-grid {

            grid-template-columns:
                minmax(0, 1fr);

        }

    }


    /* ==========================================
       RESPONSIVE MOBILE
    ========================================== */

    @@media (max-width: 600px) {

        .fm-rider-dashboard {

            gap: 16px;

        }

        .fm-rider-welcome {

            padding: 18px;

            gap: 20px;

            border-radius: 14px;

        }

        .fm-welcome-content h2 {

            font-size: 25px;

        }

        .fm-welcome-content p {

            font-size: 12px;

        }

        .fm-rider-primary-actions {

            gap: 9px;

        }

        .fm-primary-action {

            min-height: 125px;

            padding: 13px;

        }

        .fm-primary-action strong {

            font-size: 13px;

        }

        .fm-primary-action small {

            font-size: 11px;

        }

        .fm-rider-stats {

            gap: 10px;

        }

        .fm-rider-stat-card {

            padding: 14px;

            min-height: 120px;

            flex-direction: column-reverse;

        }

        .fm-rider-stat-label {

            font-size: 12px;

        }

        .fm-rider-stat-value {

            font-size: 26px;

        }

        .fm-rider-stat-description {

            font-size: 10px;

        }

        .fm-rider-icon {

            width: 36px;

            height: 36px;

            flex-basis: 36px;

        }

        .fm-rider-icon svg {

            width: 19px;

            height: 19px;

        }

        .fm-rider-panel {

            padding: 17px;

            border-radius: 14px;

        }

        .fm-rider-panel-header h2 {

            font-size: 17px;

        }

        .fm-rider-content-grid {

            gap: 16px;

        }

        .fm-rider-dashboard #rider-map {

            height: 280px;

        }

        .fm-rider-footer {

            flex-direction: column;

            align-items: flex-start;

        }

    }

    @@media (max-width: 350px) {

        .fm-rider-primary-actions {

            grid-template-columns:
                minmax(0, 1fr);

        }

        .fm-rider-stats {

            grid-template-columns:
                minmax(0, 1fr);

        }

    }

    @@media (prefers-reduced-motion: reduce) {

        .fm-rider-dashboard * {

            transition: none !important;

        }

        .fm-primary-action:hover,

        .fm-rider-stat-card:hover {

            transform: none;

        }

    }

</style>


<div class="page">

    <div class="fm-rider-dashboard">
        @if(isset($latestRoadsideRequest)
            && $latestRoadsideRequest->service_status === 'pending'
            && in_array($latestRoadsideRequest->dispatch_status, ['pending', 'offered', 'no_mechanics'], true)
            && !$latestRoadsideRequest->mechanic_id
            && (!$latestRoadsideRequest->expires_at || $latestRoadsideRequest->expires_at->lte(now())))
            <section role="status" style="padding:18px;margin:0 0 18px;border:1px solid #fecaca;border-radius:14px;background:#fffafa">
                <strong>Roadside Assistance Update</strong>
                <p>No mechanic shop accepted request {{ $latestRoadsideRequest->reference }}. Would you like to request again?</p>
                <a class="btn primary" href="{{ route('rider.request-help') }}">Request Again</a>
                <a class="btn" href="{{ route('rider.requests.show', $latestRoadsideRequest) }}">View Dispatch History</a>
            </section>
        @endif


        {{-- =====================================
             BREADCRUMB
        ====================================== --}}

        <nav
            class="rider-breadcrumb"
            aria-label="Breadcrumb"
        >

            <ol>

                <li>

                    <a href="{{ route('rider.dashboard') }}">

                        Rider

                    </a>

                </li>

                <li aria-current="page">

                    Dashboard

                </li>

            </ol>

        </nav>


        {{-- =====================================
             WELCOME SECTION
        ====================================== --}}

        <section class="fm-rider-welcome">

            <div class="fm-welcome-content">

                <span class="fm-welcome-eyebrow">

                    FIXMOTO · RIDER DASHBOARD

                </span>

                <h2>

                    Welcome back, {{ $firstName }}!

                </h2>

                <p>

                    How can we help you today?
                    Get roadside assistance or schedule
                    your vehicle repair with a verified
                    mechanic shop.

                </p>

            </div>


            <div class="fm-rider-primary-actions">


                {{-- REQUEST HELP --}}

                <a
                    href="{{ route('rider.request-help') }}"
                    class="fm-primary-action help"
                >

                    <span class="fm-action-icon-row">

                        <i data-lucide="siren"></i>

                        <i data-lucide="arrow-up-right"></i>

                    </span>

                    <strong>

                        Request Help

                    </strong>

                    <small>

                        Get roadside assistance

                    </small>

                </a>


                {{-- BOOK APPOINTMENT --}}

                <a
                    href="{{ route('rider.appointments') }}"
                    class="fm-primary-action appointment"
                >

                    <span class="fm-action-icon-row">

                        <i data-lucide="calendar-plus"></i>

                        <i data-lucide="arrow-up-right"></i>

                    </span>

                    <strong>

                        Book Appointment

                    </strong>

                    <small>

                        Schedule a vehicle repair

                    </small>

                </a>

            </div>

        </section>


        {{-- =====================================
             RIDER STATISTICS
        ====================================== --}}

        <section
            class="fm-rider-stats"
            aria-label="Rider statistics"
        >

            @foreach($dashboardStats as $stat)

                <a
                    href="{{ $stat['route'] }}"
                    class="fm-rider-stat-card"
                >

                    <div class="fm-rider-stat-content">

                        <span class="fm-rider-stat-label">

                            {{ $stat['label'] }}

                        </span>

                        <strong class="fm-rider-stat-value">

                            {{ number_format($stat['value']) }}

                        </strong>

                        <small class="fm-rider-stat-description">

                            {{ $stat['description'] }}

                        </small>

                    </div>

                    <span class="fm-rider-icon">

                        <i data-lucide="{{ $stat['icon'] }}"></i>

                    </span>

                </a>

            @endforeach

        </section>


        {{-- =====================================
             MY APPOINTMENT OVERVIEW
             RETAIN EXISTING FILTERED DATA
        ====================================== --}}

        <div class="fm-rider-appointment-section">

            @include('appointments.dashboard-overview', [

                'appointmentRoute' => 'rider.appointments',

                'appointmentOverview' => $appointmentOverview,

            ])

        </div>


        {{-- =====================================
             MECHANIC DISCOVERY AND QUICK ACCESS
        ====================================== --}}

        <div class="fm-rider-content-grid">


            {{-- MECHANIC DISCOVERY --}}

            <section class="fm-rider-panel">

                <div class="fm-rider-panel-header">

                    <div>

                        <h2>

                            Mechanic Discovery

                        </h2>

                        <p>

                            Find verified mechanic shops
                            in Calapan City.

                        </p>

                    </div>

                    <span class="fm-verified-shop-count">

                        <i data-lucide="badge-check"></i>

                        {{ $mechanicShops->count() }}

                        verified shops

                    </span>

                </div>


                {{-- LEAFLET MAP --}}

                <div
                    id="rider-map"
                    class="map"
                    aria-label="Map of verified mechanic shops"
                ></div>


                {{-- MAP LEGEND --}}

                <div class="fm-map-legend">

                    <span class="fm-map-legend-item">

                        <span class="fm-map-dot online"></span>

                        Online shops

                    </span>

                    <span class="fm-map-legend-item">

                        <span class="fm-map-dot offline"></span>

                        Offline shops

                    </span>

                </div>


                <p class="fm-map-helper">

                    <i data-lucide="info"></i>

                    Select a map marker to view the mechanic
                    shop's information and status.

                </p>

            </section>


            {{-- =================================
                 QUICK ACCESS
            ================================== --}}

            <section class="fm-rider-panel">

                <div class="fm-rider-panel-header">

                    <div>

                        <h2>

                            Quick Access

                        </h2>

                        <p>

                            Manage your vehicles and services.

                        </p>

                    </div>

                </div>


                <nav
                    class="fm-quick-access"
                    aria-label="Rider pages"
                >


                    {{-- MY VEHICLES --}}

                    <a
                        class="fm-quick-access-link"
                        href="{{ route('rider.vehicles.index') }}"
                    >

                        <span class="fm-rider-icon">

                            <i data-lucide="car"></i>

                        </span>

                        <span class="fm-quick-access-text">

                            <strong>

                                My Vehicles

                            </strong>

                            <small>

                                Manage registered vehicles

                            </small>

                        </span>

                        <span class="fm-quick-arrow">

                            <i data-lucide="arrow-right"></i>

                        </span>

                    </a>


                    {{-- SERVICE HISTORY --}}

                    <a
                        class="fm-quick-access-link"
                        href="{{ route('rider.history') }}"
                    >

                        <span class="fm-rider-icon">

                            <i data-lucide="history"></i>

                        </span>

                        <span class="fm-quick-access-text">

                            <strong>

                                Service History

                            </strong>

                            <small>

                                Review your past requests

                            </small>

                        </span>

                        <span class="fm-quick-arrow">

                            <i data-lucide="arrow-right"></i>

                        </span>

                    </a>


                    {{-- MY APPOINTMENTS --}}

                    <a
                        class="fm-quick-access-link"
                        href="{{ route('rider.appointments', [
                            'tab' => 'appointments'
                        ]) }}"
                    >

                        <span class="fm-rider-icon">

                            <i data-lucide="calendar-days"></i>

                        </span>

                        <span class="fm-quick-access-text">

                            <strong>

                                My Appointments

                            </strong>

                            <small>

                                View your scheduled repairs

                            </small>

                        </span>

                        <span class="fm-quick-arrow">

                            <i data-lucide="arrow-right"></i>

                        </span>

                    </a>


                    {{-- MY REPORTS --}}

                    @if(\Illuminate\Support\Facades\Route::has('rider.reports'))

                        <a
                            class="fm-quick-access-link"
                            href="{{ route('rider.reports') }}"
                        >

                            <span class="fm-rider-icon">

                                <i data-lucide="file-text"></i>

                            </span>

                            <span class="fm-quick-access-text">

                                <strong>

                                    My Reports

                                </strong>

                                <small>

                                    View your service records

                                </small>

                            </span>

                            <span class="fm-quick-arrow">

                                <i data-lucide="arrow-right"></i>

                            </span>

                        </a>

                    @endif

                </nav>

            </section>

        </div>


        {{-- =====================================
             FOOTER
        ====================================== --}}

        <footer class="fm-rider-footer">

            <div class="fm-rider-footer-brand">

                <i data-lucide="wrench"></i>

                FixMoto Rider Management System

            </div>

            <span>

                Calapan City, Oriental Mindoro

            </span>

        </footer>

    </div>

</div>


{{-- ==========================================
     LEAFLET MAP JAVASCRIPT
========================================== --}}

<script>

(function () {

    function initializeRiderDashboard() {

        window.lucide?.createIcons?.();

        const mapElement =
            document.getElementById('rider-map');

        if (!mapElement) {

            return;

        }

        if (mapElement.dataset.initialized === 'true') {

            return;

        }

        if (typeof L === 'undefined') {

            const message =
                document.createElement('p');

            message.textContent =
                'Mechanic discovery map is currently unavailable.';

            message.style.padding = '20px';

            mapElement.replaceChildren(message);

            return;

        }

        mapElement.dataset.initialized = 'true';


        /* =====================================
           INITIALIZE LEAFLET MAP
        ===================================== */

        const riderMap = L.map('rider-map', {

            scrollWheelZoom: false

        }).setView(

            [13.4112, 121.1803],

            13

        );


        L.tileLayer(

            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',

            {

                attribution:
                    '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',

                maxZoom: 19

            }

        ).addTo(riderMap);


        /* =====================================
           MECHANIC SHOP MARKERS
        ===================================== */

        @foreach($mechanicShops as $profile)

            @php

                $shopName = $profile->shop_name
                    ?: (
                        $profile->mechanic?->name
                        ?? 'Mechanic shop'
                    );

                $isOnline = (bool) $profile->is_online;

                $shopStatus = !$isOnline

                    ? 'Offline'

                    : (
                        $profile->active_members_count > 0

                        ? 'Online'

                        : 'Online - no active mechanics'
                    );

                $markerColor = $isOnline

                    ? '#15803d'

                    : '#737373';

            @endphp

            {

                const rawLatitude =
                    {{ Js::from($profile->latitude) }};

                const rawLongitude =
                    {{ Js::from($profile->longitude) }};

                const latitude = Number(rawLatitude);

                const longitude = Number(rawLongitude);

                const markerColor =
                    {{ Js::from($markerColor) }};


                if (

                    rawLatitude !== null

                    && rawLongitude !== null

                    && String(rawLatitude).trim() !== ''

                    && String(rawLongitude).trim() !== ''

                    && Number.isFinite(latitude)

                    && Number.isFinite(longitude)

                    && Math.abs(latitude) <= 90

                    && Math.abs(longitude) <= 180

                ) {


                    /* CREATE SAFE POPUP CONTENT */

                    const popup =
                        document.createElement('div');

                    popup.className = 'fm-map-popup';


                    const shopTitle =
                        document.createElement('strong');

                    shopTitle.textContent =
                        {{ Js::from($shopName) }};


                    const shopStatus =
                        document.createElement('p');

                    shopStatus.className =
                        'fm-map-popup-status';

                    shopStatus.style.color = markerColor;

                    shopStatus.textContent =
                        {{ Js::from($shopStatus) }};


                    const mechanicCount =
                        document.createElement('p');

                    mechanicCount.textContent =
                        {{ Js::from(
                            $profile->active_members_count
                            . ' active mechanic(s)'
                        ) }};


                    const address =
                        document.createElement('p');

                    address.textContent =
                        {{ Js::from(
                            $profile->service_address
                            ?? 'Address not available'
                        ) }};


                    popup.append(

                        shopTitle,

                        shopStatus,

                        mechanicCount,

                        address

                    );


                    /* =================================
                       COLORED SHOP MARKERS
                    ================================= */

                    const marker = L.circleMarker(

                        [latitude, longitude],

                        {

                            radius: 9,

                            color: '#ffffff',

                            weight: 3,

                            fillColor: markerColor,

                            fillOpacity: 1

                        }

                    ).addTo(riderMap);


                    marker.bindPopup(popup);

                }

            }

        @endforeach


        /* =====================================
           RESPONSIVE MAP SIZE
        ===================================== */

        if (typeof ResizeObserver !== 'undefined') {

            const observer = new ResizeObserver(() => {

                riderMap.invalidateSize({

                    pan: false

                });

            });

            observer.observe(mapElement);

        }

        riderMap.invalidateSize();

    }


    /* =========================================
       INITIALIZE DASHBOARD
    ========================================= */

    if (document.readyState === 'loading') {

        document.addEventListener(

            'DOMContentLoaded',

            initializeRiderDashboard,

            { once: true }

        );

    } else {

        initializeRiderDashboard();

    }

})();

</script>

@endsection
