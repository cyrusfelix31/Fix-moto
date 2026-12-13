@extends('layouts.app')
@section('title', 'Service Request '.$serviceRequest->reference)
@section('page_title', 'Request '.$serviceRequest->reference)

@section('content')

@php
    $steps = [
        'accepted' => 'Request accepted',
        'on_the_way' => 'Mechanic on the way',
        'arrived' => 'Mechanic arrived',
        'repairing' => 'Repair in progress',
        'completed' => 'Service completed',
    ];

    $statusLabels = [
        'pending' => 'Waiting',
        'accepted' => 'Accepted',
        'on_the_way' => 'On the way',
        'arrived' => 'Arrived',
        'diagnosing' => 'Arrived',
        'repairing' => 'Repairing',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    $currentStatus = $serviceRequest->service_status;
    $dispatchStatus = $serviceRequest->dispatch_status;

    $displayStatus = $currentStatus === 'diagnosing'
        ? 'arrived'
        : $currentStatus;

    $currentIndex = array_search(
        $displayStatus,
        array_keys($steps),
        true
    );

    $nextStatus = [
        'on_the_way' => 'arrived',
        'arrived' => 'repairing',
        'diagnosing' => 'repairing',
        'repairing' => 'completed',
    ][$currentStatus] ?? null;

    $buttonLabels = [
        'arrived' => 'Confirm Mechanic Arrival',
        'repairing' => 'Confirm Repair Started',
        'completed' => 'Confirm Service Completed',
    ];

    $instructions = [
        'arrived' => 'Confirm only when the assigned mechanic has physically arrived.',
        'repairing' => 'Confirm when the mechanic starts repairing your vehicle.',
        'completed' => 'Confirm only when the requested repair has been completed.',
    ];

    $modalTitles = [
        'arrived' => 'Confirm Mechanic Arrival?',
        'repairing' => 'Confirm Repair Started?',
        'completed' => 'Confirm Service Completion?',
    ];

    $modalMessages = [
        'arrived' => 'Please confirm that the assigned mechanic has physically arrived at your location.',
        'repairing' => 'Please confirm that the mechanic has started repairing your vehicle.',
        'completed' => 'Please confirm that the requested repair has been successfully completed.',
    ];

    $canConfirm = $nextStatus
        && $serviceRequest->mechanic_shop_member_id
        && $dispatchStatus === 'assigned';

    $isWaiting = $currentStatus === 'pending'
        && in_array(
            $dispatchStatus,
            ['pending', 'offered', 'no_mechanics'],
            true
        );

    $isExpired = $isWaiting
        && (
            !$serviceRequest->expires_at
            || $serviceRequest->expires_at->lte(now())
        );

    $isSearching = $isWaiting
        && !$isExpired
        && in_array(
            $dispatchStatus,
            ['pending', 'no_mechanics'],
            true
        );

    $dispatchLabels = [
        'pending' => 'Searching',
        'offered' => 'Awaiting shop confirmation',
        'assigned' => 'Mechanic assigned',
        'cancelled' => 'Cancelled',
        'no_mechanics' => 'No mechanic available',
        'completed' => 'Completed',
    ];

    $requestedServices = array_map(
        fn ($service) =>
            \App\Services\ShopServiceCatalog::label($service),
        \App\Services\ShopServiceCatalog::normalize(
            $serviceRequest->services
                ?: [$serviceRequest->issue_category]
        )
    );

    $assignedShop = $serviceRequest->mechanic?->mechanicProfile;
    $assignedMember = $serviceRequest->assignedMechanicMember;

    $showShopLocation = $assignedShop
        && $serviceRequest->mechanic_id
        && in_array(
            $currentStatus,
            [
                'accepted',
                'on_the_way',
                'arrived',
                'diagnosing',
                'repairing',
                'completed',
            ],
            true
        );

    $initialShopData = null;

    if ($showShopLocation) {
        $initialShopData = [
            'shop_name' => $assignedShop->shop_name,
            'mechanic_name' => $assignedMember?->name,
            'shop_latitude' => $assignedShop->latitude,
            'shop_longitude' => $assignedShop->longitude,
            'latitude' => $assignedShop->latitude,
            'longitude' => $assignedShop->longitude,
            'source' => 'shop',
        ];
    }

    $trackingConfig = [
        'latitude' => $serviceRequest->latitude,
        'longitude' => $serviceRequest->longitude,
        'status' => $currentStatus,
        'shop' => $initialShopData,
        'progressUrl' => route(
            'service-requests.progress',
            $serviceRequest
        ),
        'requestUrl' => route(
            'rider.requests.show',
            $serviceRequest
        ),
    ];

    $specialization = $assignedMember?->specialization;

    if (is_array($specialization)) {
        $specialization = implode(', ', $specialization);
    }
@endphp

<style>
    .fm-search-card {
        display: grid;
        gap: 12px;
    }

    .fm-search-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .fm-search-heading h3 {
        margin: 0;
        color: #145740;
        font-size: 18px;
    }

    .fm-search-spinner {
        width: 24px;
        height: 24px;
        border: 3px solid #d7e8df;
        border-top-color: #145740;
        border-radius: 50%;
        animation: fmSearchSpin 1s linear infinite;
        flex-shrink: 0;
    }

    @keyframes fmSearchSpin {
        to {
            transform: rotate(360deg);
        }
    }

    .fm-waiting-timer {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        background: #fff;
        border: 1px solid #dce5df;
        border-radius: 9px;
        color: #145740;
        font-size: 13px;
    }

    .fm-waiting-timer svg {
        width: 16px;
        height: 16px;
    }

    .fm-waiting-note {
        font-size: 13px;
        color: #62666d;
        margin: 0;
        line-height: 1.7;
    }

    .fm-rider-service-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .fm-rider-service-tag {
        padding: 6px 10px;
        border: 1px solid #efcece;
        background: #fff1f1;
        color: #b91c1c;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 650;
    }

    .rider-confirmation-card {
        padding: 24px;
        border-radius: 16px;
    }

    .rider-confirmation-heading {
        margin-bottom: 18px;
    }

    .rider-confirmation-heading h3 {
        margin: 0 0 10px;
        color: #145740;
        font-size: 21px;
        font-weight: 750;
    }

    .rider-confirmation-heading p {
        margin: 0;
        line-height: 1.7;
    }

    #rider-confirmation-form {
        margin: 0;
        padding: 0;
    }

    #rider-confirmation-form .rider-confirm-btn {
        width: 100%;
        min-height: 54px;
        border-radius: 11px;
        font-size: 15px;
        font-weight: 700;
    }

    /* Dispatch map */

    #request-map {
        width: 100%;
        height: 380px;
        min-height: 300px;
        border: 1px solid #e5e7eb;
        border-radius: 13px;
        overflow: hidden;
        background: #f3f4f6;
        z-index: 1;
    }

    /* Shop tracking panel */

    .fm-shop-tracking {
        margin-top: 18px;
        padding: 16px;
        border: 1px solid #e5e7eb;
        background: #fff;
        border-radius: 13px;
    }

    .fm-shop-tracking[hidden],
    .fm-tracking-legend-item[hidden] {
        display: none !important;
    }

    .fm-shop-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 15px;
        border-bottom: 1px solid #ececec;
    }

    .fm-shop-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #fff0f0;
        color: #b91c1c;
    }

    .fm-shop-icon svg {
        width: 23px;
        height: 23px;
    }

    .fm-shop-info {
        min-width: 0;
    }

    .fm-shop-info h3 {
        margin: 0 0 5px;
        font-size: 16px;
        color: #171717;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .fm-shop-info p {
        font-size: 12px;
        color: #6b7280;
        margin: 0;
        line-height: 1.6;
    }

    .fm-tracking-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 15px;
    }

    .fm-tracking-stat {
        min-width: 0;
        padding: 14px;
        background: #f8f9fa;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
    }

    .fm-tracking-stat svg {
        width: 19px;
        height: 19px;
        margin-bottom: 8px;
        color: #6b7280;
    }

    .fm-tracking-stat small {
        display: block;
        color: #6b7280;
        font-size: 11px;
        line-height: 1.6;
    }

    .fm-tracking-stat strong {
        display: block;
        margin-top: 5px;
        color: #171717;
        font-size: 23px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    /* Map legend */

    .fm-tracking-legend {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 13px;
    }

    .fm-tracking-legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        color: #6b7280;
    }

    .fm-legend-dot {
        width: 11px;
        height: 11px;
        border-radius: 50%;
    }

    .fm-legend-shop {
        background: #171717;
    }

    .fm-legend-rider {
        background: #dc2626;
    }

    .fm-legend-live {
        background: #2563eb;
    }

    .fm-legend-route {
        width: 22px;
        height: 4px;
        border-radius: 4px;
        background: #2563eb;
    }

    /* GPS status */

    .fm-location-source {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-top: 14px;
        padding: 11px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        font-size: 12px;
        line-height: 1.6;
        color: #62666d;
    }

    .fm-location-source svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .fm-location-source[data-live="true"] {
        background: #f0fdf4;
        color: #166534;
        border-color: #bbf7d0;
    }

    /* Custom map markers */

    .fm-map-pin {
        width: 36px;
        height: 36px;
        border: 3px solid #fff;
        border-radius: 50%;
        display: grid;
        place-items: center;
        color: #fff;
        font-weight: 800;
        font-size: 13px;
        box-shadow: 0 3px 8px rgba(0,0,0,.25);
    }

    .fm-map-pin.shop {
        background: #171717;
    }

    .fm-map-pin.rider {
        background: #dc2626;
    }

    .fm-map-pin.live {
        background: #2563eb;
    }

    /* Confirmation modal */

    .fixmoto-confirmation-modal {
        width: min(500px, calc(100% - 30px));
        max-height: 90vh;
        overflow: auto;
        padding: 0;
        border: none;
        border-radius: 22px;
        background: #fff;
        color: #171717;
        box-shadow: 0 20px 60px rgba(0,0,0,.2);
    }

    .fixmoto-confirmation-modal::backdrop {
        background: rgba(20,30,25,.55);
        backdrop-filter: blur(4px);
    }

    .fixmoto-confirmation-modal[open] {
        animation: fmConfirmationEnter .2s ease;
    }

    @keyframes fmConfirmationEnter {
        from {
            opacity: 0;
            transform: translateY(10px) scale(.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .fixmoto-modal-content {
        position: relative;
        padding: 30px;
        text-align: center;
    }

    .fixmoto-modal-close {
        position: absolute;
        top: 16px;
        right: 18px;
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #737b77;
        font-size: 26px;
        cursor: pointer;
    }

    .fixmoto-modal-icon {
        display: grid;
        place-items: center;
        width: 76px;
        height: 76px;
        margin: 0 auto 20px;
        border-radius: 50%;
        background: #e5f1e8;
        color: #145740;
    }

    .fixmoto-modal-icon svg {
        width: 36px;
        height: 36px;
    }

    .fixmoto-modal-content h3 {
        font-size: 23px;
        margin: 0 0 12px;
        font-weight: 750;
    }

    .fixmoto-modal-content p {
        color: #62666d;
        font-size: 14px;
        line-height: 1.7;
        margin: 0;
    }

    .fixmoto-modal-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 25px;
    }

    .fixmoto-modal-btn {
        padding: 13px;
        min-height: 48px;
        border-radius: 10px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
    }

    .cancel-btn {
        background: #fff;
        border: 1px solid #dcdcdc;
        color: #37413c;
    }

    .confirm-btn {
        background: #145740;
        border: 1px solid #145740;
        color: #fff;
    }

    .fixmoto-modal-btn:disabled {
        opacity: .6;
        cursor: wait;
    }

    @media (max-width: 520px) {
        #request-map {
            height: 320px;
        }

        .fm-shop-tracking {
            padding: 12px;
        }

        .fm-tracking-stat {
            padding: 11px;
        }

        .fm-tracking-stat strong {
            font-size: 20px;
        }

        .rider-confirmation-card {
            padding: 18px;
        }

        .fixmoto-modal-content {
            padding: 24px 20px;
        }

        .fixmoto-modal-content h3 {
            font-size: 20px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .fm-search-spinner,
        .fixmoto-confirmation-modal[open] {
            animation: none;
        }
    }
</style>

<div class="page rider-tracking-page">

    {{-- Breadcrumb --}}

    <nav class="rider-breadcrumb" aria-label="Breadcrumb">
        <ol>
            <li>
                <a href="{{ route('rider.dashboard') }}">
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('rider.history') }}">
                    Service history
                </a>
            </li>
            <li aria-current="page">
                {{ $serviceRequest->reference }}
            </li>
        </ol>
    </nav>

    {{-- Messages --}}

    @if(session('success'))
        <div class="alert success" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="alert warning">
            {{ session('warning') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div
        id="server-service-status"
        data-status="{{ $currentStatus }}"
        data-dispatch="{{ $dispatchStatus }}"
        data-member="{{ $serviceRequest->mechanic_shop_member_id }}"
        data-expired="{{ $isExpired ? '1' : '0' }}"
        data-dispatch-revision="{{ hash('sha256', $serviceRequest->dispatchAttempts->sortBy('id')->map(fn ($attempt) => $attempt->id.':'.$attempt->status)->implode('|')) }}"
        hidden>
    </div>

    <div class="grid content-grid rider-tracking-grid">

        {{-- Service progress --}}

        <section class="card rider-progress-card">

            <div class="rider-progress-header">
                <div>
                    <h2>Service progress</h2>

                    <p class="muted">
                        Track your roadside assistance.
                    </p>
                </div>

                <span class="rider-status-badge
                    {{ $currentStatus === 'completed'
                        ? 'status-completed' : '' }}">

                    {{ $statusLabels[$currentStatus]
                        ?? $serviceRequest->serviceStatusLabel() }}

                </span>
            </div>

            {{-- Progress bar --}}

            <div class="rider-progress-bar">
                @foreach($steps as $status => $label)
                    @php
                        $index = array_search(
                            $status,
                            array_keys($steps),
                            true
                        );

                        $isDone = $currentIndex !== false
                            && $index <= $currentIndex;
                    @endphp

                    <span class="{{ $isDone ? 'done' : '' }}">
                    </span>
                @endforeach
            </div>

            {{-- Progress timeline --}}

            <div class="rider-service-timeline">
                @foreach($steps as $status => $label)
                    @php
                        $index = array_search(
                            $status,
                            array_keys($steps),
                            true
                        );

                        $isDone = $currentIndex !== false
                            && $index <= $currentIndex;

                        $isCurrent = $displayStatus === $status;
                    @endphp

                    <div class="rider-timeline-item
                        {{ $isDone ? 'is-done' : '' }}
                        {{ $isCurrent ? 'is-current' : '' }}">

                        <span class="rider-timeline-icon">
                            <i data-lucide="{{ $isDone
                                ? 'check' : 'clock' }}"></i>
                        </span>

                        <div class="rider-timeline-content">
                            <strong>{{ $label }}</strong>

                            @if($isCurrent)
                                <small class="muted">
                                    Current status
                                </small>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Service information --}}

            <div class="rider-service-details">

                <div class="rider-detail-row">
                    <span>Services</span>

                    <div class="fm-rider-service-tags">
                        @foreach($requestedServices as $service)
                            <span class="fm-rider-service-tag">
                                {{ $service }}
                            </span>
                        @endforeach
                    </div>
                </div>

                @if($serviceRequest->notes || $serviceRequest->problem_description)
                    <div class="rider-detail-row">
                        <span>Problem description</span>
                        <strong>
                            {{ $serviceRequest->notes
                                ?: $serviceRequest->problem_description }}
                        </strong>
                    </div>
                @endif

                <div class="rider-detail-row">
                    <span>Vehicle</span>
                    <strong>
                        {{ $serviceRequest->vehicle?->brand }}
                        {{ $serviceRequest->vehicle?->model }}
                    </strong>
                </div>

                <div class="rider-detail-row">
                    <span>Vehicle category</span>
                    <strong>
                        {{ config(
                            'fixmoto.vehicle_categories',
                            []
                        )[$serviceRequest->vehicle?->vehicle_category]
                            ?? 'Vehicle' }}
                    </strong>
                </div>

                <div class="rider-detail-row">
                    <span>Mechanic shop</span>
                    <strong>
                        {{ $assignedShop?->shop_name
                            ?? 'Waiting for a shop' }}
                    </strong>
                </div>

                <div class="rider-detail-row">
                    <span>Assigned mechanic</span>
                    <strong>
                        {{ $assignedMember?->name
                            ?? 'Waiting for shop assignment' }}
                    </strong>
                </div>

                @if($assignedMember)
                    <div class="rider-detail-row">
                        <span>Mechanic specialization</span>
                        <strong>
                            {{ $specialization ?: 'Not specified' }}
                        </strong>
                    </div>
                @endif

            </div>

            {{-- Rider confirmation --}}

            @include('rider.partials.dispatch-history')

            <section class="rider-confirmation-card">

                @if($currentStatus === 'completed')

                    <div class="rider-completion-message">
                        <span class="rider-completion-icon">
                            <i data-lucide="check"></i>
                        </span>

                        <h3>Service Completed</h3>

                        <p>
                            Your roadside assistance has been
                            successfully completed.
                        </p>

                        <a
                            href="{{ route('rider.history') }}"
                            class="btn primary rider-confirm-btn">

                            View Service History
                        </a>
                    </div>

                @elseif($dispatchStatus === 'cancelled' || $currentStatus === 'cancelled')

                    <h3>Request cancelled</h3>

                    <p class="muted">
                        This request is no longer active.
                    </p>

                @elseif($canConfirm)

                    <div class="rider-confirmation-heading">
                        <h3>Confirm Service Progress</h3>

                        <p class="muted">
                            {{ $instructions[$nextStatus] }}
                        </p>
                    </div>

                    <form
                        method="POST"
                        id="rider-confirmation-form"
                        action="{{ route('rider.requests.status', $serviceRequest) }}">

                        @csrf

                        <input
                            type="hidden"
                            name="status"
                            value="{{ $nextStatus }}">

                        <input
                            type="hidden"
                            name="confirmed"
                            value="1">

                        <button
                            type="button"
                            id="open-confirmation-modal"
                            class="btn primary rider-confirm-btn">

                            {{ $buttonLabels[$nextStatus] }}

                        </button>
                    </form>

                @elseif($isExpired)

                    <div role="alert" class="fm-dispatch-retry">
                        <h3>No Mechanic Available</h3>
                        <p class="muted">
                            @if($serviceRequest->dispatchAttempts->isNotEmpty() && $serviceRequest->dispatchAttempts->every(fn ($attempt) => $attempt->status === 'declined'))
                                All contacted shops declined and the search has ended.
                            @else
                                No shop accepted before the search ended.
                            @endif
                        </p>
                        <p>Would you like to request assistance again?</p>
                        <div class="fm-dispatch-actions">
                            <a href="{{ route('rider.request-help') }}" class="btn primary">Yes, Request Again</a>
                            <a href="{{ route('rider.history') }}" class="btn">No, Not Now</a>
                        </div>
                    </div>

                @elseif($isSearching || $dispatchStatus === 'offered')

                    <div class="fm-search-card">

                        <div class="fm-search-heading">
                            <span
                                class="fm-search-spinner"
                                aria-hidden="true">
                            </span>

                            <h3>
                                {{ $isSearching
                                    ? 'Searching for a qualified mechanic'
                                    : 'Waiting for shop confirmation' }}
                            </h3>
                        </div>

                        @if($isSearching)

                            <p class="fm-waiting-note">
                                Your request is still active.
                                FixMoto is searching for an
                                available mechanic who specializes
                                in all your requested services.
                            </p>

                            <p class="fm-waiting-note">
                                You do not need to submit
                                another request.
                            </p>

                        @else

                            <p class="fm-waiting-note">
                                A qualified mechanic shop has
                                received your request. The shop
                                owner is selecting an available
                                mechanic with the required
                                specializations.
                            </p>

                        @endif

                        @if($serviceRequest->expires_at)
                            <div class="fm-waiting-timer">
                                <i data-lucide="clock"></i>

                                <span>
                                    Request expires in:

                                    <strong
                                        data-waiting-countdown
                                        data-expires="{{ $serviceRequest->expires_at->toIso8601String() }}">

                                        Calculating...
                                    </strong>
                                </span>
                            </div>
                        @endif

                    </div>

                @elseif($dispatchStatus === 'no_mechanics')

                    <h3>No mechanic available</h3>

                    <p class="muted">
                        No eligible mechanic shop was found.
                    </p>

                @else

                    <h3>Waiting for Mechanic</h3>

                    <p class="muted">
                        The confirmation button will appear
                        when your assigned mechanic is on the way.
                    </p>

                @endif

            </section>

        </section>

        {{-- Dispatch status --}}

        <section class="card rider-dispatch-card">

            <div class="rider-progress-header">
                <h2>Dispatch status</h2>

                <span class="rider-status-badge">

                    @if($currentStatus === 'completed')
                        Completed
                    @elseif($isExpired)
                        Expired
                    @elseif($isSearching)
                        Searching
                    @else
                        {{ $dispatchLabels[$dispatchStatus]
                            ?? ucwords(str_replace('_', ' ', $dispatchStatus)) }}
                    @endif

                </span>
            </div>

            <p class="muted rider-coordinate-text">
                Coordinates:
                {{ $serviceRequest->latitude }},
                {{ $serviceRequest->longitude }}
            </p>

            {{-- Leaflet map --}}

            <div
                id="request-map"
                class="map rider-request-map"
                aria-label="Service and mechanic shop locations">
            </div>

            {{-- Map legend --}}

            <div class="fm-tracking-legend">

                <span class="fm-tracking-legend-item">
                    <span class="fm-legend-dot fm-legend-rider"></span>
                    Your location
                </span>

                <span
                    id="fm-shop-legend"
                    class="fm-tracking-legend-item"
                    hidden>

                    <span class="fm-legend-dot fm-legend-shop"></span>
                    Mechanic shop
                </span>

                <span
                    id="fm-route-legend"
                    class="fm-tracking-legend-item"
                    hidden>

                    <span class="fm-legend-route"></span>
                    Road route
                </span>

                <span
                    id="fm-live-legend"
                    class="fm-tracking-legend-item"
                    hidden>

                    <span class="fm-legend-dot fm-legend-live"></span>
                    Live GPS
                </span>

            </div>

            {{-- Assigned mechanic shop --}}

            <div
                id="fm-shop-tracking"
                class="fm-shop-tracking"
                @if(!$showShopLocation) hidden @endif>

                <div class="fm-shop-header">

                    <span class="fm-shop-icon">
                        <i data-lucide="store"></i>
                    </span>

                    <div class="fm-shop-info">
                        <h3 id="fm-shop-name">
                            {{ $assignedShop?->shop_name
                                ?? 'Assigned mechanic shop' }}
                        </h3>

                        <p id="fm-member-name">
                            Assigned mechanic:
                            {{ $assignedMember?->name
                                ?? 'Not assigned' }}
                        </p>
                    </div>

                </div>

                <div class="fm-tracking-stats">

                    <div class="fm-tracking-stat">
                        <i data-lucide="route"></i>

                        <small id="fm-distance-label">
                            Shop road distance
                        </small>

                        <strong id="fm-road-distance">
                            —
                        </strong>
                    </div>

                    <div class="fm-tracking-stat">
                        <i data-lucide="clock"></i>

                        <small id="fm-time-label">
                            Estimated shop drive
                        </small>

                        <strong id="fm-road-time">
                            —
                        </strong>
                    </div>

                </div>

                <div
                    id="fm-location-source-wrapper"
                    class="fm-location-source"
                    data-live="false"
                    role="status">

                    <i data-lucide="map-pin"></i>

                    <span id="fm-location-source">
                        Calculating registered shop distance.
                    </span>

                </div>

            </div>

            {{-- Landmark --}}

            <div class="rider-landmark">
                <strong>Landmark</strong>

                <p>
                    {{ $serviceRequest->landmark
                        ?: 'Not specified' }}
                </p>
            </div>

        </section>

    </div>

    {{-- Service activity history --}}

    <section class="card rider-activity-card">

        <div class="card-header">
            <h2>Service activity</h2>

            <span class="badge">
                {{ $serviceRequest->statusHistory->count() }}
            </span>
        </div>

        @forelse($serviceRequest->statusHistory->sortByDesc('created_at') as $history)

            <article class="request-card rider-activity-item">

                <div>
                    <strong>
                        {{ $statusLabels[$history->status]
                            ?? ucwords(str_replace('_', ' ', $history->status)) }}
                    </strong>

                    @if($history->note)
                        <p>{{ $history->note }}</p>
                    @endif
                </div>

                <small class="muted">
                    {{ $history->created_at?->format('M j, Y g:i A') }}
                </small>

            </article>

        @empty

            <p class="muted">
                No service progress updates yet.
            </p>

        @endforelse

    </section>

</div>

{{-- Confirmation modal --}}

@if($canConfirm)

    <dialog
        id="service-confirmation-modal"
        class="fixmoto-confirmation-modal"
        aria-labelledby="confirmation-modal-title"
        aria-describedby="confirmation-modal-description">

        <div class="fixmoto-modal-content">

            <button
                type="button"
                id="close-confirmation-modal"
                class="fixmoto-modal-close"
                aria-label="Close confirmation">

                &times;
            </button>

            <div class="fixmoto-modal-icon">
                <i data-lucide="clipboard-check"></i>
            </div>

            <h3 id="confirmation-modal-title">
                {{ $modalTitles[$nextStatus] }}
            </h3>

            <p id="confirmation-modal-description">
                {{ $modalMessages[$nextStatus] }}
            </p>

            <div class="fixmoto-modal-actions">

                <button
                    type="button"
                    id="cancel-confirmation"
                    class="fixmoto-modal-btn cancel-btn">

                    Cancel
                </button>

                <button
                    type="button"
                    id="confirm-service-action"
                    class="fixmoto-modal-btn confirm-btn">

                    Confirm
                </button>

            </div>

        </div>

    </dialog>

@endif

<script>
(() => {
    'use strict';

    /*
    |--------------------------------------------------------------------------
    | Tracking configuration
    |--------------------------------------------------------------------------
    */

    const config = {{ \Illuminate\Support\Js::from($trackingConfig) }};

    const initialShop = config.shop;

    let requestMap = null;
    let riderMarker = null;
    let shopMarker = null;
    let liveMarker = null;
    let roadLayer = null;

    let lastRouteKey = '';
    let routeController = null;
    let hasFittedMap = false;

    let isChecking = false;
    let isSubmitting = false;
    let trackingBusy = false;

    let trackingTimer = null;
    let statusTimer = null;
    let countdownTimer = null;

    let currentTracking = initialShop;
    let currentStatus = config.status;

    const element = id => document.getElementById(id);

    const statusMarker = element('server-service-status');
    const trackingPanel = element('fm-shop-tracking');
    const distanceText = element('fm-road-distance');
    const timeText = element('fm-road-time');

    /*
    |--------------------------------------------------------------------------
    | Validate coordinates
    |--------------------------------------------------------------------------
    */

    function validCoordinates(lat, lng) {
        return lat !== null
            && lat !== undefined
            && lat !== ''
            && lng !== null
            && lng !== undefined
            && lng !== ''
            && Number.isFinite(Number(lat))
            && Number.isFinite(Number(lng))
            && Math.abs(Number(lat)) <= 90
            && Math.abs(Number(lng)) <= 180;
    }

    /*
    |--------------------------------------------------------------------------
    | Custom map markers
    |--------------------------------------------------------------------------
    */

    function createMarkerIcon(type) {
        const labels = {
            shop: 'S',
            rider: 'R',
            live: 'M'
        };

        return L.divIcon({
            className: '',
            html: `<div class="fm-map-pin ${type}">${labels[type]}</div>`,
            iconSize: [36, 36],
            iconAnchor: [18, 18],
            popupAnchor: [0, -20]
        });
    }

    function setText(id, value) {
        const target = element(id);

        if (target) {
            target.textContent = value;
        }
    }

    function setLegend(id, visible) {
        const target = element(id);

        if (target) {
            target.hidden = !visible;
        }
    }

    function setLocationSource(message, live = false) {
        setText('fm-location-source', message);

        const wrapper = element(
            'fm-location-source-wrapper'
        );

        if (wrapper) {
            wrapper.dataset.live = String(live);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Remove markers and old road routes
    |--------------------------------------------------------------------------
    */

    function clearLiveMarker() {
        if (liveMarker && requestMap) {
            requestMap.removeLayer(liveMarker);
            liveMarker = null;
        }

        setLegend('fm-live-legend', false);
    }

    function clearShopMarker() {
        if (shopMarker && requestMap) {
            requestMap.removeLayer(shopMarker);
            shopMarker = null;
        }

        setLegend('fm-shop-legend', false);
    }

    function clearRoadRoute() {
        if (routeController) {
            routeController.abort();
            routeController = null;
        }

        if (roadLayer && requestMap) {
            requestMap.removeLayer(roadLayer);
            roadLayer = null;
        }

        lastRouteKey = '';

        if (distanceText) {
            distanceText.textContent = '—';
        }

        if (timeText) {
            timeText.textContent = '—';
        }

        setLegend('fm-route-legend', false);
    }

    /*
    |--------------------------------------------------------------------------
    | Format estimated travel time
    |--------------------------------------------------------------------------
    */

    function formatDuration(seconds) {
        const minutes = Math.max(
            0,
            Math.ceil(seconds / 60)
        );

        if (minutes < 1) {
            return '< 1 min';
        }

        if (minutes < 60) {
            return `${minutes} min`;
        }

        const hours = Math.floor(minutes / 60);
        const remaining = minutes % 60;

        return `${hours}h ${remaining}m`;
    }

    /*
    |--------------------------------------------------------------------------
    | Calculate road route using OSRM
    |--------------------------------------------------------------------------
    */

    async function calculateRoadRoute(
        origin,
        destination,
        isLive
    ) {
        if (!requestMap || !origin || !destination) {
            return;
        }

        const routeKey = [
            isLive,
            origin.lat.toFixed(5),
            origin.lng.toFixed(5),
            destination.lat.toFixed(5),
            destination.lng.toFixed(5)
        ].join(':');

        if (routeKey === lastRouteKey && roadLayer) {
            return;
        }

        clearRoadRoute();

        setText('fm-road-distance', 'Loading...');
        setText('fm-road-time', 'Loading...');

        const controller = new AbortController();

        routeController = controller;

        const timeout = setTimeout(() => {
            controller.abort();
        }, 12000);

        try {
            const url =
                'https://router.project-osrm.org/route/v1/driving/'
                + `${origin.lng},${origin.lat};`
                + `${destination.lng},${destination.lat}`
                + '?overview=full'
                + '&geometries=geojson'
                + '&steps=false'
                + '&alternatives=false';

            const response = await fetch(url, {
                credentials: 'omit',
                signal: controller.signal,
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Routing service unavailable.');
            }

            const data = await response.json();

            if (routeController !== controller) {
                return;
            }

            if (
                data.code !== 'Ok'
                || !Array.isArray(data.routes)
                || data.routes.length === 0
            ) {
                throw new Error('No road route available.');
            }

            const route = data.routes[0];

            if (
                !Array.isArray(route.geometry?.coordinates)
                || route.geometry.coordinates.length < 2
                || !Number.isFinite(route.distance)
                || !Number.isFinite(route.duration)
            ) {
                throw new Error('Invalid road route.');
            }

            const points = route.geometry.coordinates.map(
                point => [point[1], point[0]]
            );

            const outline = L.polyline(points, {
                color: '#ffffff',
                weight: 9,
                opacity: 0.95,
                lineJoin: 'round'
            });

            const roadLine = L.polyline(points, {
                color: '#2563eb',
                weight: 5,
                opacity: 0.95,
                lineJoin: 'round',
                lineCap: 'round'
            });

            roadLayer = L.layerGroup([
                outline,
                roadLine
            ]).addTo(requestMap);

            setText(
                'fm-road-distance',
                `${(route.distance / 1000).toFixed(2)} km`
            );

            setText(
                'fm-road-time',
                formatDuration(route.duration)
            );

            setLegend('fm-route-legend', true);

            lastRouteKey = routeKey;

            if (!hasFittedMap) {
                const bounds = L.latLngBounds(points);

                bounds.extend(origin);
                bounds.extend(destination);

                if (shopMarker) {
                    bounds.extend(shopMarker.getLatLng());
                }

                requestMap.fitBounds(bounds, {
                    padding: [35, 35],
                    maxZoom: 17
                });

                hasFittedMap = true;
            }

        } catch (error) {

            if (routeController !== controller) {
                return;
            }

            /*
             * Fallback is straight-line distance,
             * not an actual road distance.
             */

            const straightDistance = origin.distanceTo(
                destination
            );

            setText(
                'fm-distance-label',
                'Straight-line distance'
            );

            setText(
                'fm-road-distance',
                `${(straightDistance / 1000).toFixed(2)} km`
            );

            setText('fm-road-time', 'Unavailable');

            setLocationSource(
                'Road route is unavailable. Showing straight-line distance instead.',
                isLive
            );

            console.warn(
                'Unable to calculate road route:',
                error
            );

        } finally {

            clearTimeout(timeout);

            if (routeController === controller) {
                routeController = null;
            }

        }
    }

    /*
    |--------------------------------------------------------------------------
    | Display registered mechanic shop and Live GPS
    |--------------------------------------------------------------------------
    */

    async function renderTracking(tracking, serviceStatus) {

        if (!requestMap || !trackingPanel) {
            return;
        }

        if (!tracking) {
            clearLiveMarker();
            clearShopMarker();
            clearRoadRoute();

            trackingPanel.hidden = true;
            hasFittedMap = false;

            return;
        }

        trackingPanel.hidden = false;

        setText(
            'fm-shop-name',
            tracking.shop_name || 'Assigned mechanic shop'
        );

        setText(
            'fm-member-name',
            'Assigned mechanic: '
                + (tracking.mechanic_name || 'Not specified')
        );

        const shopLat = tracking.shop_latitude
            ?? (
                tracking.source === 'shop'
                    ? tracking.latitude
                    : null
            );

        const shopLng = tracking.shop_longitude
            ?? (
                tracking.source === 'shop'
                    ? tracking.longitude
                    : null
            );

        const shopLocation = validCoordinates(
            shopLat,
            shopLng
        )
            ? L.latLng(Number(shopLat), Number(shopLng))
            : null;

        const destination = L.latLng(
            Number(config.latitude),
            Number(config.longitude)
        );

        /*
         * Registered shop marker remains visible
         * after arrival and service completion.
         */

        if (shopLocation) {

            if (!shopMarker) {
                shopMarker = L.marker(shopLocation, {
                    icon: createMarkerIcon('shop')
                }).addTo(requestMap);

                hasFittedMap = false;
            } else {
                shopMarker.setLatLng(shopLocation);
            }

            const popup = document.createElement('div');
            const name = document.createElement('strong');
            const description = document.createElement('div');

            name.textContent =
                tracking.shop_name || 'Mechanic shop';

            description.textContent =
                'Registered mechanic shop location';

            popup.appendChild(name);
            popup.appendChild(description);

            shopMarker.bindPopup(popup);

            setLegend('fm-shop-legend', true);

        } else {
            clearShopMarker();
        }

        /*
         * Live GPS is only displayed while
         * the mechanic is travelling.
         */

        const isTravelling = [
            'accepted',
            'on_the_way'
        ].includes(serviceStatus);

        const isLive = isTravelling
            && tracking.source === 'live'
            && validCoordinates(
                tracking.latitude,
                tracking.longitude
            );

        let origin = shopLocation;

        if (isLive) {

            origin = L.latLng(
                Number(tracking.latitude),
                Number(tracking.longitude)
            );

            if (!liveMarker) {

                liveMarker = L.marker(origin, {
                    icon: createMarkerIcon('live')
                }).addTo(requestMap);

                liveMarker.bindPopup(
                    'Shared mechanic GPS location'
                );

                hasFittedMap = false;

            } else {
                liveMarker.setLatLng(origin);
            }

            setLegend('fm-live-legend', true);

            setText(
                'fm-distance-label',
                'Remaining road distance'
            );

            setText(
                'fm-time-label',
                'Estimated arrival'
            );

            setLocationSource(
                'Live GPS location shared by the mechanic.',
                true
            );

        } else {

            clearLiveMarker();

            setText(
                'fm-distance-label',
                'Shop road distance'
            );

            setText(
                'fm-time-label',
                'Estimated shop drive'
            );

            if (isTravelling) {

                setLocationSource(
                    'Showing registered shop location. Live GPS is not currently available.'
                );

            } else {

                setLocationSource(
                    'Registered shop location. This is the distance from the shop to your service location, not the mechanic’s current position.'
                );

            }
        }

        if (!origin) {

            clearRoadRoute();

            setLocationSource(
                'The assigned mechanic shop has no valid registered coordinates.'
            );

            return;
        }

        /*
         * Immediately show both markers.
         */

        if (!hasFittedMap) {

            const bounds = L.latLngBounds([
                destination,
                origin
            ]);

            if (shopLocation) {
                bounds.extend(shopLocation);
            }

            requestMap.fitBounds(bounds, {
                padding: [35, 35],
                maxZoom: 17
            });
        }

        await calculateRoadRoute(
            origin,
            destination,
            isLive
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Initialize Leaflet map
    |--------------------------------------------------------------------------
    */

    function initializeMap() {

        const mapElement = element('request-map');

        if (!mapElement || requestMap) {
            return;
        }

        if (
            typeof L === 'undefined'
            || !validCoordinates(
                config.latitude,
                config.longitude
            )
        ) {
            mapElement.textContent =
                'Map or service location is unavailable.';

            return;
        }

        const latitude = Number(config.latitude);
        const longitude = Number(config.longitude);

        requestMap = L.map('request-map').setView(
            [latitude, longitude],
            14
        );

        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
            {
                attribution:
                    '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }
        ).addTo(requestMap);

        riderMarker = L.marker(
            [latitude, longitude],
            {
                icon: createMarkerIcon('rider')
            }
        ).addTo(requestMap);

        riderMarker.bindPopup(
            'Your service location'
        );

        if (initialShop) {
            renderTracking(
                initialShop,
                config.status
            );
        }

        setTimeout(() => {
            requestMap?.invalidateSize();
        }, 150);
    }

    /*
    |--------------------------------------------------------------------------
    | Fetch mechanic location from Laravel
    |--------------------------------------------------------------------------
    */

    async function refreshMechanicLocation() {

        if (
            trackingBusy
            || document.hidden
            || !requestMap
        ) {
            return;
        }

        trackingBusy = true;

        const controller = new AbortController();

        const timeout = setTimeout(() => {
            controller.abort();
        }, 10000);

        try {

            const response = await fetch(
                config.progressUrl,
                {
                    method: 'GET',
                    credentials: 'same-origin',
                    cache: 'no-store',
                    signal: controller.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!response.ok || response.redirected) {
                throw new Error(
                    'Unable to retrieve tracking information.'
                );
            }

            const data = await response.json();

            currentStatus = data.service_status;
            currentTracking = data.tracking;

            await renderTracking(
                currentTracking,
                currentStatus
            );

            if (
                ['completed', 'cancelled']
                    .includes(currentStatus)
            ) {
                clearInterval(trackingTimer);
                trackingTimer = null;
            }

        } catch (error) {

            /*
             * Never keep showing stale live GPS
             * when the location update fails.
             */

            clearLiveMarker();

            if (currentTracking) {

                const fallbackShop = {
                    ...currentTracking,
                    source: 'shop',
                    latitude: currentTracking.shop_latitude,
                    longitude: currentTracking.shop_longitude
                };

                await renderTracking(
                    fallbackShop,
                    currentStatus
                );

                setLocationSource(
                    'Live location update unavailable. Showing registered shop location.'
                );

            } else if (initialShop) {

                await renderTracking(
                    initialShop,
                    config.status
                );

            } else {

                clearRoadRoute();

            }

            console.warn(
                'Mechanic location update failed:',
                error
            );

        } finally {

            clearTimeout(timeout);

            trackingBusy = false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Rider confirmation modal
    |--------------------------------------------------------------------------
    */

    const confirmationForm = element(
        'rider-confirmation-form'
    );

    const confirmationModal = element(
        'service-confirmation-modal'
    );

    const openModalButton = element(
        'open-confirmation-modal'
    );

    const closeModalButton = element(
        'close-confirmation-modal'
    );

    const cancelButton = element(
        'cancel-confirmation'
    );

    const confirmButton = element(
        'confirm-service-action'
    );

    function closeConfirmationModal() {
        if (confirmationModal?.open && !isSubmitting) {
            confirmationModal.close();
        }
    }

    openModalButton?.addEventListener(
        'click',
        () => {
            if (
                !isSubmitting
                && confirmationModal
                && !confirmationModal.open
            ) {
                confirmationModal.showModal();
            }
        }
    );

    closeModalButton?.addEventListener(
        'click',
        closeConfirmationModal
    );

    cancelButton?.addEventListener(
        'click',
        closeConfirmationModal
    );

    confirmationModal?.addEventListener(
        'click',
        event => {
            if (event.target === confirmationModal) {
                closeConfirmationModal();
            }
        }
    );

    confirmationModal?.addEventListener(
        'cancel',
        event => {
            if (isSubmitting) {
                event.preventDefault();
            }
        }
    );

    confirmButton?.addEventListener(
        'click',
        () => {
            if (!isSubmitting && confirmationForm) {
                confirmationForm.requestSubmit();
            }
        }
    );

    confirmationForm?.addEventListener(
        'submit',
        event => {

            if (isSubmitting) {
                event.preventDefault();
                return;
            }

            isSubmitting = true;

            if (confirmButton) {
                confirmButton.disabled = true;
                confirmButton.textContent = 'Confirming...';
            }

            if (cancelButton) {
                cancelButton.disabled = true;
            }

            if (closeModalButton) {
                closeModalButton.disabled = true;
            }

            if (openModalButton) {
                openModalButton.disabled = true;
            }
        }
    );

    /*
    |--------------------------------------------------------------------------
    | Waiting request countdown
    |--------------------------------------------------------------------------
    */

    function updateWaitingCountdown() {

        document.querySelectorAll(
            '[data-waiting-countdown]'
        ).forEach(target => {

            const expiresAt = new Date(
                target.dataset.expires
            ).getTime();

            if (!Number.isFinite(expiresAt)) {
                target.textContent = 'Unavailable';
                return;
            }

            const remaining = Math.max(
                0,
                Math.ceil(
                    (expiresAt - Date.now()) / 1000
                )
            );

            if (remaining <= 0) {

                target.textContent = 'Expired';

                return;
            }

            const hours = Math.floor(
                remaining / 3600
            );

            const minutes = Math.floor(
                (remaining % 3600) / 60
            );

            const seconds = remaining % 60;

            target.textContent = hours > 0
                ? `${hours}h ${minutes}m ${seconds}s`
                : `${minutes}m ${seconds}s`;

        });
    }

    /*
    |--------------------------------------------------------------------------
    | Refresh service progress automatically
    |--------------------------------------------------------------------------
    */

    async function checkServiceStatus() {

        if (
            isChecking
            || isSubmitting
            || document.hidden
            || confirmationModal?.open
            || !statusMarker
            || statusMarker.dataset.status === 'completed'
            || statusMarker.dataset.status === 'cancelled'
            || statusMarker.dataset.dispatch === 'cancelled'
            || statusMarker.dataset.expired === '1'
        ) {
            return;
        }

        isChecking = true;

        const controller = new AbortController();

        const timeout = setTimeout(() => {
            controller.abort();
        }, 10000);

        try {

            const response = await fetch(
                config.requestUrl,
                {
                    credentials: 'same-origin',
                    cache: 'no-store',
                    signal: controller.signal
                }
            );

            if (!response.ok || response.redirected) {
                return;
            }

            const html = await response.text();

            const updatedDocument = new DOMParser()
                .parseFromString(html, 'text/html');

            const updatedMarker =
                updatedDocument.getElementById(
                    'server-service-status'
                );

            if (
                !updatedMarker
                || isSubmitting
                || confirmationModal?.open
            ) {
                return;
            }

            const changed = [
                'status',
                'dispatch',
                'member',
                'expired',
                'dispatchRevision'
            ].some(key =>
                updatedMarker.dataset[key]
                    !== statusMarker.dataset[key]
            );

            if (changed) {
                window.location.reload();
            }

        } catch (error) {

            console.warn(
                'Service status refresh failed:',
                error
            );

        } finally {

            clearTimeout(timeout);

            isChecking = false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Start and stop automatic updates
    |--------------------------------------------------------------------------
    */

    function startTimers() {

        if (!countdownTimer) {
            countdownTimer = setInterval(
                updateWaitingCountdown,
                1000
            );
        }

        if (!statusTimer) {
            statusTimer = setInterval(
                checkServiceStatus,
                5000
            );
        }

        if (
            !trackingTimer
            && !['completed', 'cancelled']
                .includes(currentStatus)
        ) {
            trackingTimer = setInterval(
                refreshMechanicLocation,
                15000
            );
        }
    }

    function stopTimers() {

        clearInterval(countdownTimer);
        clearInterval(statusTimer);
        clearInterval(trackingTimer);

        countdownTimer = null;
        statusTimer = null;
        trackingTimer = null;
    }

    /*
    |--------------------------------------------------------------------------
    | Initialize page
    |--------------------------------------------------------------------------
    */

    function initializePage() {

        if (window.lucide) {
            window.lucide.createIcons();
        }

        initializeMap();

        updateWaitingCountdown();

        startTimers();

        checkServiceStatus();

        if (
            !['completed', 'cancelled']
                .includes(currentStatus)
        ) {
            refreshMechanicLocation();
        }
    }

    if (document.readyState === 'complete') {
        initializePage();
    } else {
        window.addEventListener(
            'load',
            initializePage,
            { once: true }
        );
    }

    document.addEventListener(
        'visibilitychange',
        () => {
            if (!document.hidden) {

                updateWaitingCountdown();

                checkServiceStatus();

                if (
                    !['completed', 'cancelled']
                        .includes(currentStatus)
                ) {
                    refreshMechanicLocation();
                }

                requestMap?.invalidateSize();
            }
        }
    );

    window.addEventListener(
        'pagehide',
        () => {
            stopTimers();
            routeController?.abort();
        }
    );

    window.addEventListener(
        'pageshow',
        event => {

            if (!event.persisted) {
                return;
            }

            isSubmitting = false;

            [
                confirmButton,
                cancelButton,
                closeModalButton,
                openModalButton
            ].forEach(button => {
                if (button) {
                    button.disabled = false;
                }
            });

            if (confirmButton) {
                confirmButton.textContent = 'Confirm';
            }

            startTimers();

            requestMap?.invalidateSize();

            checkServiceStatus();

            refreshMechanicLocation();

        }
    );

})();
</script>

@endsection