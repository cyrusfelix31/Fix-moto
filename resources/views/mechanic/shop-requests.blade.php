@extends('layouts.app')
@section('title', 'Shop Requests')
@section('page_title', 'Shop requests')

@section('content')

<script src="{{ asset('js/mechanic-road-navigation.js') }}?v=1"></script>

<style>
    /* ROAD NAVIGATION MAP */

    .fm-request-map {
        width: 100%;
        height: 350px;
        border: 1px solid #e1e4e8;
        border-radius: 13px;
        overflow: hidden;
        background: #f4f5f7;
        isolation: isolate;
    }

    .fm-request-map.active-map {
        height: 400px;
    }

    .fm-route-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 24px 0 15px;
    }

    .fm-route-heading-icon {
        display: grid;
        place-items: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #fff0f1;
        color: #d60918;
    }

    .fm-route-heading-icon svg {
        width: 23px;
        height: 23px;
    }

    .fm-route-heading h3 {
        margin: 0 0 5px;
        font-size: 17px;
        font-weight: 750;
        color: #171717;
    }

    .fm-route-heading p {
        margin: 0;
        font-size: 12px;
        line-height: 1.6;
        color: #707580;
    }

    .fm-location-description {
        margin: 12px 0 16px;
        color: #707580;
        font-size: 12px;
        line-height: 1.7;
    }

    .fm-route-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 14px;
        margin: 14px 0;
        border: 1px solid #e2e5e9;
        border-radius: 10px;
        background: #f7f8fa;
        color: #62666d;
        font-size: 12px;
        line-height: 1.7;
    }

    .fm-route-notice svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    /* REPORTED PROBLEM */

    .reported-problem-card {
        margin: 16px 0;
        padding: 16px;
        border: 1px solid #e1e4e8;
        border-left: 3px solid #dc0000;
        border-radius: 9px;
        background: #f9fafb;
    }

    .reported-problem-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 10px;
    }

    .reported-problem-heading svg {
        width: 18px;
        height: 18px;
        color: #dc0000;
    }

    .reported-problem-heading strong {
        color: #17191f;
        font-size: 14px;
        font-weight: 700;
    }

    .reported-problem-card p {
        margin: 0;
        color: #374151;
        font-size: 13px;
        line-height: 1.7;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    /* EMPTY STATE */

    .fm-request-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 180px;
        padding: 35px 15px;
        text-align: center;
        color: #707580;
    }

    .fm-request-empty-icon {
        display: grid;
        place-items: center;
        width: 60px;
        height: 60px;
        border-radius: 15px;
        background: #f3f4f6;
        color: #8b919c;
    }

    .fm-request-empty-icon svg {
        width: 29px;
        height: 29px;
    }

    .fm-request-empty h3 {
        margin: 0;
        font-size: 16px;
        color: #30343b;
    }

    .fm-request-empty p {
        margin: 0;
        font-size: 13px;
    }

    /* REQUEST STATUS NOTICE */

    .fm-request-status-notice {
        padding: 16px;
        margin-top: 16px;
        background: #edf5f0;
        border: 1px solid #d4e5da;
        border-radius: 12px;
    }

    .fm-request-status-notice strong {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #145740;
    }

    .fm-request-status-notice p {
        margin: 8px 0 0;
    }

    /* RESPONSIVE DESIGN */

    @media (max-width: 580px) {
        .fm-request-map {
            height: 290px;
        }

        .fm-request-map.active-map {
            height: 340px;
        }

        .fm-route-heading h3 {
            font-size: 15px;
        }

        .fm-route-heading p {
            font-size: 11px;
        }
    }
</style>

<div class="page mechanic-page">

    {{-- ==========================================
         SHOP PAGE HEADER
    ========================================== --}}

    <header class="card-header" style="margin-bottom:16px">

        <div>

            <p class="muted">
                Mechanic shop
            </p>

            <h1>
                {{ $profile->shop_name ?: 'Your mechanic shop' }}
            </h1>

        </div>

        <a class="btn outline"
           href="{{ route('mechanic.shop-profile') }}">

            <i data-lucide="store"></i>

            Shop details

        </a>

    </header>

    {{-- VALIDATION ERRORS --}}

    @if($errors->any())

        <div class="alert error" role="alert">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif

    {{-- SUCCESS MESSAGE --}}

    @if(session('success'))

        <div class="alert success" role="status">

            {{ session('success') }}

        </div>

    @endif

    {{-- ==========================================
         SHOP AVAILABILITY
    ========================================== --}}

    <section class="card" id="shop-availability">

        <div class="card-header">

            <div>

                <h2>Shop availability</h2>

                <p class="muted">
                    Only verified online shops with qualified
                    mechanics can receive service requests.
                </p>

            </div>

            <span class="badge">
                {{ $profile->availabilityStatus() }}
            </span>

        </div>

        <p class="muted" data-availability-count>

            Available mechanics:

            {{ $profile->availableMechanicCount() }}

            /

            {{ $profile->active_members_count }}

        </p>

        @if($profile->availabilityStatus() === 'Busy')

            <p class="muted">

                All mechanics are currently busy.
                Your shop remains online.

            </p>

        @endif

        <form method="POST"
              action="{{ route('mechanic.availability') }}">

            @csrf

            <button
                type="submit"
                class="btn {{ $profile->is_online ? 'danger' : 'primary' }}"

                @disabled(
                    !$profile->is_verified ||
                    $profile->verification_status !== 'fully_verified' ||
                    (
                        !$profile->is_online &&
                        !$profile->active_members_count
                    )
                )
            >

                {{ $profile->is_online
                    ? 'Go offline'
                    : 'Go online' }}

            </button>

        </form>

    </section>

    {{-- ==========================================
         INCOMING RIDER REQUESTS
    ========================================== --}}

    <section class="card"
             id="incoming-requests"
             style="margin-top:18px">

        <div class="card-header">

            <div>

                <h2>Incoming Rider Requests</h2>

                <p class="muted">
                    Select a qualified mechanic before
                    accepting and deploying a request.
                </p>

            </div>

            <span class="badge amber">
                {{ $incomingOffers->count() }} incoming
            </span>

        </div>

        @forelse($incomingOffers as $offer)

            @php

                $incomingJob = $offer->serviceRequest;

                $qualifiedMembers =
                    $qualifiedMechanicsByOffer[$offer->id]
                    ?? collect();

            @endphp

            @if($incomingJob)

                <article
                    class="request-card incoming-offer"
                    data-offer-id="{{ $offer->id }}"
                >

                    {{-- REQUEST REFERENCE --}}

                    <div class="card-header">

                        <strong>
                            {{ $incomingJob->reference }}
                        </strong>

                        <span class="badge amber">
                            Awaiting response
                        </span>

                    </div>

                    {{-- REQUEST INFORMATION --}}

                    <div class="completed-request-details">

                        <p>

                            <strong>Rider:</strong>

                            {{ $incomingJob->rider?->name
                                ?? 'Unknown rider' }}

                        </p>

                        <p>

                            <strong>Vehicle:</strong>

                            {{ $incomingJob->vehicle?->brand }}

                            {{ $incomingJob->vehicle?->model }}

                        </p>

                        <p>

                            <strong>Plate number:</strong>

                            {{ $incomingJob->vehicle?->plate_number
                                ?? 'Not specified' }}

                        </p>

                        <p>

                            <strong>Requested services:</strong>

                            {{ implode(', ', array_map(
                                fn ($service) =>
                                    \App\Services\ShopServiceCatalog::label(
                                        $service
                                    ),
                                $incomingJob->services
                                    ?: [$incomingJob->issue_category]
                            )) }}

                        </p>

                        {{-- =================================
                             REPORTED PROBLEM

                             Only display this section when
                             an actual description exists.
                        ================================== --}}

                        @if(filled($incomingJob->problem_description))

                            <div class="reported-problem-card">

                                <div class="reported-problem-heading">

                                    <i data-lucide="message-square"></i>

                                    <strong>
                                        Reported Problem
                                    </strong>

                                </div>

                                <p>{{ $incomingJob->problem_description }}</p>

                            </div>

                        @endif

                        {{-- LANDMARK --}}

                        <p>

                            <strong>Landmark:</strong>

                            {{ $incomingJob->landmark
                                ?: 'Not specified' }}

                        </p>

                        {{-- DISTANCE --}}

                        <p>

                            <strong>Direct distance:</strong>

                            {{ number_format(
                                (float) $offer->distance_km,
                                2
                            ) }} km

                        </p>

                        {{-- COUNTDOWN TIMER --}}

                        <p>

                            <strong>Time remaining:</strong>

                            <span
                                class="offer-countdown"
                                data-expires="{{ $offer->expires_at->toIso8601String() }}"
                            >

                                Calculating...

                            </span>

                        </p>

                    </div>

                    {{-- =================================
                         INCOMING REQUEST NAVIGATION
                    ================================== --}}

                    @if(
                        $incomingJob->latitude !== null &&
                        $incomingJob->longitude !== null
                    )

                        <div class="fm-route-heading">

                            <span class="fm-route-heading-icon">
                                <i data-lucide="route"></i>
                            </span>

                            <div>

                                <h3>
                                    Rider service location
                                </h3>

                                <p>
                                    Road route from your shop
                                    to the rider.
                                </p>

                            </div>

                        </div>

                        {{-- ROAD ROUTING MAP --}}

                        <div
                            class="fm-request-map"
                            data-rider-map

                            data-latitude="{{ $incomingJob->latitude }}"

                            data-longitude="{{ $incomingJob->longitude }}"

                            data-shop-latitude="{{ $profile->latitude }}"

                            data-shop-longitude="{{ $profile->longitude }}"

                            data-active-request="0"

                            aria-label="Road route from mechanic shop to rider"
                        ></div>

                        <p class="fm-location-description">

                            The displayed route starts from
                            your registered mechanic shop
                            and follows the available roads
                            to the rider's pinned location.

                        </p>

                        <div class="fm-route-notice">

                            <i data-lucide="info"></i>

                            <span>

                                Road distance and estimated
                                travel time may differ from
                                the direct distance shown above.

                            </span>

                        </div>

                    @endif

                    {{-- =================================
                         SELECT QUALIFIED MECHANIC
                    ================================== --}}

                    <form
                        method="POST"

                        action="{{ route(
                            'mechanic.offers.accept',
                            $offer
                        ) }}"

                        class="fm-accept-offer-form"

                        onsubmit="return confirm('Accept this request and deploy the selected mechanic?');"
                    >

                        @csrf

                        @include('mechanic.qualified-mechanic-picker')

                        <button
                            type="submit"

                            class="btn primary offer-action"

                            data-deploy-button

                            data-server-disabled="{{ (
                                !$profile->is_online ||
                                $qualifiedMembers->isEmpty()
                            ) ? '1' : '0' }}"

                            disabled
                        >

                            <i data-lucide="check"></i>

                            Accept &amp; Deploy

                        </button>

                    </form>

                    {{-- =================================
                         DECLINE REQUEST
                    ================================== --}}

                    <form
                        method="POST"

                        action="{{ route(
                            'mechanic.offers.decline',
                            $offer
                        ) }}"

                        onsubmit="return confirm('Decline this request?');"

                        style="margin-top:10px"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="btn danger offer-action"
                        >

                            <i data-lucide="x"></i>

                            Decline request

                        </button>

                    </form>

                </article>

            @endif

        @empty

            <div class="fm-request-empty">

                <span class="fm-request-empty-icon">

                    <i data-lucide="inbox"></i>

                </span>

                <h3>No incoming requests</h3>

                <p>
                    New rider requests will appear
                    here automatically.
                </p>

            </div>

        @endforelse

    </section>

    {{-- AUTOMATIC REFRESH STATUS --}}

    <p
        id="incoming-poll-status"
        class="muted"
        role="status"
    ></p>

    {{-- ==========================================
         ACTIVE REQUESTS
    ========================================== --}}

    <section
        class="card"
        id="active-requests"
        style="margin-top:18px"
    >

        <div class="card-header">

            <h2>Active requests</h2>

            <span class="badge">
                {{ $activeJobs->count() }}
            </span>

        </div>

        @forelse($activeJobs as $activeJob)

            <article
                class="request-card"

                data-job-id="{{ $activeJob->id }}"

                data-job-status="{{ $activeJob->service_status }}"

                data-job-member="{{ $activeJob->mechanic_shop_member_id }}"

                data-progress-dispatch="{{ $activeJob->dispatch_status }}"
            >

                {{-- ACTIVE REQUEST HEADER --}}

                <div class="card-header">

                    <strong>
                        {{ $activeJob->reference }}
                    </strong>

                    <span class="badge">

                        {{ $activeJob->serviceStatusLabel() }}

                    </span>

                </div>

                {{-- RIDER AND VEHICLE INFORMATION --}}

                <p>

                    {{ $activeJob->rider?->name }}

                    &bull;

                    {{ $activeJob->vehicle?->brand }}

                    {{ $activeJob->vehicle?->model }}

                </p>

                {{-- REQUESTED SERVICES --}}

                <p class="muted">

                    {{ implode(', ', array_map(
                        fn ($service) =>
                            \App\Services\ShopServiceCatalog::label(
                                $service
                            ),
                        $activeJob->services
                            ?: [$activeJob->issue_category]
                    )) }}

                </p>

                {{-- LANDMARK --}}

                <p>

                    <strong>Landmark:</strong>

                    {{ $activeJob->landmark
                        ?: 'Not specified' }}

                </p>

                {{-- =================================
                     ACTIVE REQUEST ROAD NAVIGATION
                ================================== --}}

                @if(
                    $activeJob->latitude !== null &&
                    $activeJob->longitude !== null
                )

                    @php

                        $canUseLiveNavigation =

                            $activeJob->assignedMechanicMember

                            && in_array(
                                $activeJob->service_status,
                                ['accepted', 'on_the_way'],
                                true
                            );

                    @endphp

                    <div class="fm-route-heading">

                        <span class="fm-route-heading-icon">

                            <i data-lucide="navigation"></i>

                        </span>

                        <div>

                            <h3>
                                Route to rider
                            </h3>

                            <p>
                                Roadside assistance navigation
                            </p>

                        </div>

                    </div>

                    {{-- ACTIVE REQUEST MAP --}}

                    <div
                        class="fm-request-map active-map"

                        data-rider-map

                        data-latitude="{{ $activeJob->latitude }}"

                        data-longitude="{{ $activeJob->longitude }}"

                        data-shop-latitude="{{ $profile->latitude }}"

                        data-shop-longitude="{{ $profile->longitude }}"

                        data-active-request="{{ $canUseLiveNavigation ? '1' : '0' }}"

                        aria-label="Mechanic navigation route to rider"
                    ></div>

                    @if($canUseLiveNavigation)

                        <div class="fm-route-notice">

                            <i data-lucide="locate-fixed"></i>

                            <span>

                                Enable Live GPS on the assigned
                                mechanic's device to update the
                                road route using its current location.

                                Set up navigation before travelling.

                            </span>

                        </div>

                    @else

                        <p class="fm-location-description">

                            Road route from the registered
                            mechanic shop to the rider's
                            service location.

                        </p>

                    @endif

                    <p class="fm-location-description">

                        The rider remains responsible for
                        confirming the mechanic's arrival.

                    </p>

                @endif

                {{-- =================================
                     ASSIGNED MECHANIC INFORMATION
                ================================== --}}

                @if($activeJob->assignedMechanicMember)

                    <p style="margin-top:16px">

                        <strong>Assigned mechanic:</strong>

                        {{ $activeJob->assignedMechanicMember->name }}

                    </p>

                    <p class="muted">

                        <strong>Specialization:</strong>

                        {{ $activeJob->assignedMechanicMember->specialization }}

                    </p>

                @elseif($activeJob->service_status === 'accepted')

                    @php

                        $requiredServices =

                            \App\Services\ShopServiceMatcher::requestedServices(
                                $activeJob
                            );

                        $legacyQualified =

                            $availableMembers->filter(

                                fn ($member) =>

                                    \App\Services\ShopServiceMatcher::memberIsQualified(
                                        $member,
                                        $requiredServices
                                    )

                                    &&

                                    \App\Services\ShopServiceCatalog::supports(
                                        $profile->services ?? [],
                                        $requiredServices
                                    )

                            );

                    @endphp

                    {{-- ASSIGN QUALIFIED MECHANIC --}}

                    <form
                        method="POST"

                        action="{{ route(
                            'mechanic.requests.assign',
                            $activeJob
                        ) }}"

                        class="form-grid"

                        style="margin-top:15px"
                    >

                        @csrf

                        <label>

                            Assign qualified mechanic

                            <select
                                name="mechanic_shop_member_id"
                                required
                            >

                                <option value="">
                                    Select mechanic
                                </option>

                                @foreach($legacyQualified as $member)

                                    <option value="{{ $member->id }}">

                                        {{ $member->name }}

                                        &mdash;

                                        {{ $member->specialization }}

                                    </option>

                                @endforeach

                            </select>

                        </label>

                        <button
                            type="submit"
                            class="btn primary"

                            @disabled($legacyQualified->isEmpty())
                        >

                            Assign mechanic

                        </button>

                    </form>

                @endif

                {{-- =================================
                     ACCEPTED REQUEST
                ================================== --}}

                @if(
                    $activeJob->assignedMechanicMember &&
                    $activeJob->service_status === 'accepted'
                )

                    <form
                        method="POST"

                        action="{{ route(
                            'mechanic.requests.status',
                            $activeJob
                        ) }}"

                        style="margin-top:15px"
                    >

                        @csrf

                        <input
                            type="hidden"
                            name="status"
                            value="on_the_way"
                        >

                        <button
                            type="submit"
                            class="btn primary"
                        >

                            <i data-lucide="navigation"></i>

                            Mark On the Way

                        </button>

                    </form>

                {{-- =================================
                     MECHANIC ON THE WAY
                ================================== --}}

                @elseif($activeJob->service_status === 'on_the_way')

                    <div class="fm-request-status-notice">

                        <strong>

                            <i data-lucide="navigation"></i>

                            Mechanic is On the Way

                        </strong>

                        <p class="muted">

                            The rider will confirm when the
                            assigned mechanic arrives.

                        </p>

                    </div>

                    {{-- =================================
                         GPS ARRIVAL VERIFICATION
                    ================================== --}}

                    @if($activeJob->assignedMechanicMember)

                        <form
                            method="POST"

                            action="{{ route(
                                'mechanic.requests.status',
                                $activeJob
                            ) }}"

                            class="mechanic-arrival-form"

                            data-mechanic-arrival

                            data-target-latitude="{{ $activeJob->latitude }}"

                            data-target-longitude="{{ $activeJob->longitude }}"

                            data-radius="{{ config(
                                'fixmoto.gps_arrival_radius_meters',
                                50
                            ) }}"

                            data-max-accuracy="{{ config(
                                'fixmoto.gps_max_accuracy_meters',
                                35
                            ) }}"

                            data-max-age="{{ config(
                                'fixmoto.gps_max_age_seconds',
                                120
                            ) }}"

                            style="margin-top:16px"
                        >

                            @csrf

                            <input
                                type="hidden"
                                name="status"
                                value="arrived"
                            >

                            <input
                                type="hidden"
                                name="gps_latitude"
                                data-gps-latitude
                            >

                            <input
                                type="hidden"
                                name="gps_longitude"
                                data-gps-longitude
                            >

                            <input
                                type="hidden"
                                name="gps_accuracy"
                                data-gps-accuracy
                            >

                            <input
                                type="hidden"
                                name="gps_captured_at"
                                data-gps-captured-at
                            >

                            <strong>
                                Verify location with GPS
                            </strong>

                            <p
                                data-gps-message
                                role="status"
                                aria-live="polite"
                            >

                                Waiting for a fresh GPS reading...

                            </p>

                            <p>

                                Distance to rider:

                                <strong data-gps-distance>
                                    &mdash;
                                </strong>

                            </p>

                            <p>

                                GPS accuracy:

                                <span data-gps-accuracy-label>
                                    Not available
                                </span>

                            </p>

                            <div style="
                                display:flex;
                                flex-wrap:wrap;
                                gap:10px;
                            ">

                                <button
                                    type="button"
                                    class="btn outline"
                                    data-gps-retry
                                >

                                    <i data-lucide="crosshair"></i>

                                    Check my location again

                                </button>

                                <button
                                    type="submit"
                                    class="btn primary"
                                    data-arrival-submit
                                    disabled
                                >

                                    Verify GPS location

                                </button>

                            </div>

                            <small class="muted">

                                GPS verification does not replace
                                the rider's arrival confirmation.

                            </small>

                        </form>

                    @endif

                {{-- =================================
                     RIDER SERVICE PROGRESS
                ================================== --}}

                @elseif(in_array(
                    $activeJob->service_status,
                    ['arrived', 'diagnosing', 'repairing'],
                    true
                ))

                    <div class="fm-request-status-notice">

                        <strong>

                            <i data-lucide="clock"></i>

                            Waiting for rider confirmation

                        </strong>

                        <p class="muted">

                            The rider confirms the remaining
                            service progress steps.

                        </p>

                    </div>

                @endif

            </article>

        @empty

            <div class="fm-request-empty">

                <span class="fm-request-empty-icon">

                    <i data-lucide="briefcase"></i>

                </span>

                <h3>No active requests</h3>

                <p>
                    Accepted service requests will appear here.
                </p>

            </div>

        @endforelse

    </section>

    {{-- ==========================================
         RECENTLY COMPLETED REQUESTS
    ========================================== --}}

    <section
        class="card"
        id="completed-requests"
        style="margin-top:18px"
    >

        <div class="card-header">

            <h2>Recently completed</h2>

            <span class="badge">

                {{ $completedJobs->count() }}

            </span>

        </div>

        @forelse($completedJobs as $completedJob)

            <article
                class="request-card completed-request-card"

                data-completed-id="{{ $completedJob->id }}"
            >

                <div class="card-header">

                    <strong>

                        {{ $completedJob->reference }}

                    </strong>

                    <span class="badge">
                        Completed
                    </span>

                </div>

                <div class="completed-request-details">

                    <p>

                        <strong>Rider:</strong>

                        {{ $completedJob->rider?->name }}

                    </p>

                    <p>

                        <strong>Vehicle:</strong>

                        {{ $completedJob->vehicle?->brand }}

                        {{ $completedJob->vehicle?->model }}

                    </p>

                    <p>

                        <strong>Assigned mechanic:</strong>

                        {{ $completedJob->assignedMechanicMember?->name
                            ?? 'Not specified' }}

                    </p>

                    <p>

                        <strong>Services:</strong>

                        {{ implode(', ', array_map(
                            fn ($service) =>
                                \App\Services\ShopServiceCatalog::label(
                                    $service
                                ),
                            $completedJob->services
                                ?: [$completedJob->issue_category]
                        )) }}

                    </p>

                </div>

                <small class="muted">

                    Completed:

                    {{ $completedJob->statusHistory
                        ->where('status', 'completed')
                        ->sortByDesc('created_at')
                        ->first()?->created_at?->format(
                            'M d, Y h:i A'
                        )

                        ?? $completedJob->updated_at?->format(
                            'M d, Y h:i A'
                        ) }}

                </small>

            </article>

        @empty

            <div class="fm-request-empty">

                <span class="fm-request-empty-icon">

                    <i data-lucide="check-circle"></i>

                </span>

                <h3>No completed requests yet</h3>

                <p>
                    Completed service requests will appear here.
                </p>

            </div>

        @endforelse

    </section>

</div>

{{-- ==========================================
     SHOP REQUEST JAVASCRIPT
========================================== --}}

<script>

(() => {

    'use strict';

    let isChecking = false;
    let isSubmitting = false;

    const riderMaps = new Map();
    const mechanicSelections = new Map();

    const requestUrl = @json(
        route('mechanic.shop-requests')
    );

    /* ==========================================
       VALIDATE GPS COORDINATES
    ========================================== */

    function validCoordinates(latitude, longitude) {

        return (

            latitude !== null

            && latitude !== undefined

            && latitude !== ''

            && longitude !== null

            && longitude !== undefined

            && longitude !== ''

            && Number.isFinite(Number(latitude))

            && Number.isFinite(Number(longitude))

            && Math.abs(Number(latitude)) <= 90

            && Math.abs(Number(longitude)) <= 180

        );

    }

    /* ==========================================
       INITIALIZE ROAD NAVIGATION MAPS
    ========================================== */

    function initializeRiderMaps() {

        if (typeof L === 'undefined') {
            return;
        }

        document.querySelectorAll('[data-rider-map]')

            .forEach(element => {

                /* PREVENT DUPLICATE MAPS */

                if (riderMaps.has(element)) {
                    return;
                }

                /* GET RIDER COORDINATES */

                const rawLatitude =
                    element.dataset.latitude;

                const rawLongitude =
                    element.dataset.longitude;

                if (!validCoordinates(
                    rawLatitude,
                    rawLongitude
                )) {
                    return;
                }

                const latitude = Number(rawLatitude);

                const longitude = Number(rawLongitude);

                /* CREATE LEAFLET MAP */

                const map = L.map(element, {

                    zoomControl: true,

                    scrollWheelZoom: true,

                    dragging: true,

                    doubleClickZoom: true,

                    touchZoom: true

                }).setView(

                    [latitude, longitude],

                    15

                );

                /* OPENSTREETMAP TILE LAYER */

                L.tileLayer(

                    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',

                    {

                        attribution:
                            '&copy; OpenStreetMap contributors',

                        maxZoom: 19

                    }

                ).addTo(map);

                /* SAVE MAP INSTANCE */

                riderMaps.set(element, map);

                /* ATTACH ROAD NAVIGATION */

                if (

                    window.FixMotoRoadNavigation

                    && typeof window.FixMotoRoadNavigation.attach
                        === 'function'

                ) {

                    window.FixMotoRoadNavigation.attach(

                        map,

                        element,

                        {

                            shopLatitude:
                                element.dataset.shopLatitude,

                            shopLongitude:
                                element.dataset.shopLongitude,

                            activeRequest:
                                element.dataset.activeRequest === '1'

                        }

                    );

                } else {

                    /* FALLBACK MAP MARKER */

                    L.marker([latitude, longitude])

                        .addTo(map)

                        .bindPopup('Rider service location');

                    const fallback =
                        document.createElement('p');

                    fallback.className = 'muted';

                    fallback.textContent =

                        'Road navigation is unavailable. Please check the navigation JavaScript file.';

                    const directionsLink =
                        document.createElement('a');

                    directionsLink.className =
                        'btn outline';

                    directionsLink.textContent =
                        'Get directions';

                    const directionsUrl = new URL(

                        'https://www.google.com/maps/dir/'

                    );

                    directionsUrl.searchParams.set(

                        'api',

                        '1'

                    );

                    directionsUrl.searchParams.set(

                        'destination',

                        `${latitude},${longitude}`

                    );

                    directionsUrl.searchParams.set(

                        'travelmode',

                        'driving'

                    );

                    directionsLink.href =
                        directionsUrl.toString();

                    directionsLink.target = '_blank';

                    directionsLink.rel =
                        'noopener noreferrer';

                    fallback.appendChild(
                        document.createElement('br')
                    );

                    fallback.appendChild(directionsLink);

                    element.insertAdjacentElement(

                        'afterend',

                        fallback

                    );

                    map.once('unload', () => {

                        fallback.remove();

                    });

                }

                /* REFRESH MAP DIMENSIONS */

                setTimeout(() => {

                    if (element.isConnected) {

                        map.invalidateSize();

                    }

                }, 150);

            });

    }

    /* ==========================================
       REMOVE OLD MAPS BEFORE REFRESH
    ========================================== */

    function removeSectionMaps(section) {

        for (const [element, map] of riderMaps) {

            if (section.contains(element)) {

                map.remove();

                riderMaps.delete(element);

            }

        }

    }

    /* ==========================================
       CHECK EXPIRED REQUESTS
    ========================================== */

    function offerExpired(card) {

        const countdown = card.querySelector(
            '[data-expires]'
        );

        if (!countdown) {
            return true;
        }

        const expiration = new Date(
            countdown.dataset.expires
        ).getTime();

        return (

            !Number.isFinite(expiration)

            || expiration <= Date.now()

        );

    }

    /* ==========================================
       UPDATE ACCEPT AND DEPLOY BUTTON
    ========================================== */

    function updateDeployButton(card) {

        const button = card.querySelector(
            '[data-deploy-button]'
        );

        if (!button) {
            return;
        }

        const selected = card.querySelector(
            '[data-qualified-mechanic]:checked'
        );

        button.disabled =

            !selected

            || offerExpired(card)

            || button.dataset.serverDisabled === '1'

            || isSubmitting;

    }

    /* ==========================================
       SAVE SELECTED QUALIFIED MECHANIC
    ========================================== */

    document.addEventListener('change', event => {

        if (!event.target.matches(
            '[data-qualified-mechanic]'
        )) {
            return;
        }

        const card = event.target.closest(
            '[data-offer-id]'
        );

        if (!card) {
            return;
        }

        mechanicSelections.set(

            card.dataset.offerId,

            event.target.value

        );

        updateDeployButton(card);

    });

    /* ==========================================
       RESTORE SELECTED MECHANIC
    ========================================== */

    function restoreSelections() {

        const liveOfferIds = new Set();

        document.querySelectorAll(
            '[data-offer-id]'
        ).forEach(card => {

            const offerId =
                card.dataset.offerId;

            liveOfferIds.add(offerId);

            const selectedId =
                mechanicSelections.get(offerId);

            let found = false;

            card.querySelectorAll(
                '[data-qualified-mechanic]'
            ).forEach(input => {

                input.checked =
                    input.value === selectedId;

                if (input.checked) {

                    found = true;

                }

            });

            if (!found) {

                mechanicSelections.delete(offerId);

            }

            updateDeployButton(card);

        });

        for (const id of mechanicSelections.keys()) {

            if (!liveOfferIds.has(id)) {

                mechanicSelections.delete(id);

            }

        }

    }

    /* ==========================================
       OFFER COUNTDOWN TIMER
    ========================================== */

    function updateCountdowns() {

        document.querySelectorAll(
            '[data-offer-id]'
        ).forEach(card => {

            const countdown = card.querySelector(
                '[data-expires]'
            );

            if (!countdown) {
                return;
            }

            const end = new Date(
                countdown.dataset.expires
            ).getTime();

            const remaining = Math.max(

                0,

                Math.ceil(
                    (end - Date.now()) / 1000
                )

            );

            /* HANDLE EXPIRED REQUEST */

            if (

                !Number.isFinite(remaining)

                || remaining <= 0

            ) {

                countdown.textContent = 'Expired';

                card.querySelectorAll(
                    '.offer-action'
                ).forEach(button => {

                    button.disabled = true;

                });

                return;

            }

            /* DISPLAY MINUTES AND SECONDS */

            const minutes = Math.floor(
                remaining / 60
            );

            const seconds = remaining % 60;

            countdown.textContent =

                `${minutes}:${String(seconds).padStart(2, '0')}`;

            updateDeployButton(card);

        });

    }

    /* ==========================================
       PREVENT DOUBLE FORM SUBMISSION
    ========================================== */

    document.addEventListener('submit', event => {

        if (event.defaultPrevented) {
            return;
        }

        if (isSubmitting) {

            event.preventDefault();

            return;

        }

        const form = event.target;

        /* CHECK SELECTED MECHANIC */

        if (form.matches('.fm-accept-offer-form')) {

            const selected = form.querySelector(
                '[data-qualified-mechanic]:checked'
            );

            const card = form.closest(
                '[data-offer-id]'
            );

            if (

                !selected

                || !card

                || offerExpired(card)

            ) {

                event.preventDefault();

                return;

            }

        }

        isSubmitting = true;

    });

    /* ==========================================
       COMPARE CURRENT AND UPDATED REQUESTS
    ========================================== */

    function getSignature(section) {

        return JSON.stringify({

            /* SHOP AVAILABILITY */

            availability:

                section.id === 'shop-availability'

                    ? section.textContent.trim()

                    : '',

            /* INCOMING OFFERS */

            offers: [

                ...section.querySelectorAll(
                    '[data-offer-id]'
                )

            ].map(card => ({

                id:

                    card.dataset.offerId,

                expires:

                    card.querySelector('[data-expires]')

                        ?.dataset.expires,

                disabled:

                    card.querySelector('[data-deploy-button]')

                        ?.dataset.serverDisabled,

                mechanics: [

                    ...card.querySelectorAll(
                        '[data-qualified-mechanic]'
                    )

                ].map(input => ({

                    id:

                        input.value,

                    details:

                        input.closest('label')

                            ?.textContent.trim()

                }))

            })),

            /* ACTIVE REQUESTS */

            jobs: [

                ...section.querySelectorAll(
                    '[data-job-id]'
                )

            ].map(card => ({

                id:

                    card.dataset.jobId,

                status:

                    card.dataset.jobStatus,

                member:

                    card.dataset.jobMember,

                dispatch:

                    card.dataset.progressDispatch

            })),

            /* MAP COORDINATES */

            maps: [

                ...section.querySelectorAll(
                    '[data-rider-map]'
                )

            ].map(element => ({

                latitude:

                    element.dataset.latitude,

                longitude:

                    element.dataset.longitude,

                shopLatitude:

                    element.dataset.shopLatitude,

                shopLongitude:

                    element.dataset.shopLongitude,

                activeRequest:

                    element.dataset.activeRequest

            })),

            /* COMPLETED REQUESTS */

            completed: [

                ...section.querySelectorAll(
                    '[data-completed-id]'
                )

            ].map(card =>

                card.dataset.completedId

            ),

            /* MECHANIC SELECTION OPTIONS */

            selects: [

                ...section.querySelectorAll('select')

            ].map(select =>

                select.innerHTML

            )

        });

    }

    /* ==========================================
       DETECT ACTIVE FORM EDITING
    ========================================== */

    function isEditingActiveForm() {

        const activeElement =
            document.activeElement;

        if (activeElement?.matches(

            '#active-requests input:not([type="hidden"]), ' +

            '#active-requests textarea, ' +

            '#active-requests select'

        )) {

            return true;

        }

        return [

            ...document.querySelectorAll(

                '#active-requests select, ' +

                '#active-requests textarea'

            )

        ].some(element =>

            element.value.trim() !== ''

        );

    }

    /* ==========================================
       AUTOMATIC REQUEST REFRESH
    ========================================== */

    async function checkRequests() {

        /* PREVENT CONFLICTING REQUESTS */

        if (

            isChecking

            || isSubmitting

            || document.hidden

            || document.querySelector('dialog[open]')

        ) {

            return;

        }

        isChecking = true;

        try {

            /* FETCH UPDATED REQUESTS */

            const response = await fetch(

                requestUrl,

                {

                    method: 'GET',

                    credentials: 'same-origin',

                    cache: 'no-store'

                }

            );

            if (

                !response.ok

                || response.redirected

            ) {

                return;

            }

            const html =
                await response.text();

            const updatedDocument =
                new DOMParser().parseFromString(

                    html,

                    'text/html'

                );

            if (

                isSubmitting

                || document.querySelector('dialog[open]')

            ) {

                return;

            }

            /* SECTIONS TO UPDATE */

            const sectionIds = [

                'shop-availability',

                'incoming-requests',

                'active-requests',

                'completed-requests'

            ];

            for (const id of sectionIds) {

                const current =
                    document.getElementById(id);

                const updated =
                    updatedDocument.getElementById(id);

                if (!current || !updated) {

                    continue;

                }

                /* SKIP UNCHANGED SECTIONS */

                if (

                    getSignature(current)

                    ===

                    getSignature(updated)

                ) {

                    continue;

                }

                /* PRESERVE ACTIVE FORM EDITING */

                if (

                    id === 'active-requests'

                    && isEditingActiveForm()

                ) {

                    continue;

                }

                /* PRESERVE GPS ARRIVAL INITIALIZATION */

                if (

                    id === 'active-requests'

                    && (

                        current.querySelector(
                            '[data-mechanic-arrival]'
                        )

                        ||

                        updated.querySelector(
                            '[data-mechanic-arrival]'
                        )

                    )

                ) {

                    window.location.reload();

                    return;

                }

                /* REMOVE OLD MAPS */

                removeSectionMaps(current);

                /* REPLACE UPDATED CONTENT */

                current.innerHTML =
                    updated.innerHTML;

            }

            /* REINITIALIZE REQUEST FUNCTIONS */

            restoreSelections();

            initializeRiderMaps();

            updateCountdowns();

            if (window.lucide) {

                window.lucide.createIcons();

            }

        } catch (error) {

            console.error(

                'Unable to refresh shop requests:',

                error

            );

        } finally {

            isChecking = false;

        }

    }

    /* ==========================================
       INITIALIZE SHOP REQUEST PAGE
    ========================================== */

    function initializePage() {

        restoreSelections();

        initializeRiderMaps();

        updateCountdowns();

        if (window.lucide) {

            window.lucide.createIcons();

        }

        /* CHECK NEW REQUESTS */

        checkRequests();

        /* UPDATE COUNTDOWN EVERY SECOND */

        setInterval(

            updateCountdowns,

            1000

        );

        /* CHECK NEW REQUESTS EVERY FIVE SECONDS */

        setInterval(

            checkRequests,

            5000

        );

    }

    /* ==========================================
       RESTORE PAGE AFTER BROWSER BACK
    ========================================== */

    window.addEventListener('pageshow', event => {

        if (event.persisted) {

            isSubmitting = false;

            updateCountdowns();

            initializeRiderMaps();

            checkRequests();

        }

    });

    /* ==========================================
       INITIALIZE AFTER DOM LOADING
    ========================================== */

    if (document.readyState === 'loading') {

        document.addEventListener(

            'DOMContentLoaded',

            initializePage,

            {

                once: true

            }

        );

    } else {

        initializePage();

    }

    /* ==========================================
       FALLBACK MAP INITIALIZATION
    ========================================== */

    window.addEventListener('load', () => {

        initializeRiderMaps();

    }, {

        once: true

    });

})();

</script>

{{-- EXISTING GPS ARRIVAL VERIFICATION SCRIPT --}}

<script
    src="{{ asset('js/mechanic-arrival.js') }}?v=1"
    defer
></script>

@endsection
