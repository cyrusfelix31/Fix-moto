@extends('layouts.app')
@section('title', 'Shop Requests')
@section('page_title', 'Shop requests')

@section('content')

<div class="page mechanic-page">

    <header class="card-header" style="margin-bottom:16px">

        <div>
            <p class="muted">Mechanic shop</p>
            <h1>{{ $profile->shop_name ?: 'Your mechanic shop' }}</h1>
        </div>

        <a class="btn outline"
           href="{{ route('mechanic.shop-profile') }}">
            Shop details
        </a>

    </header>

    @if($errors->any())

        <div class="alert error" role="alert">

            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    @if(session('success'))

        <div class="alert success" role="status">
            {{ session('success') }}
        </div>

    @endif

    {{-- SHOP AVAILABILITY --}}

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
                )>

                {{ $profile->is_online
                    ? 'Go offline'
                    : 'Go online' }}

            </button>

        </form>

    </section>

    {{-- INCOMING RIDER REQUESTS --}}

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
                    data-offer-id="{{ $offer->id }}">

                    <div class="card-header">

                        <strong>
                            {{ $incomingJob->reference }}
                        </strong>

                        <span class="badge amber">
                            Awaiting response
                        </span>

                    </div>

                    <div class="completed-request-details">

                        <p>
                            <strong>Rider:</strong>
                            {{ $incomingJob->rider?->name ?? 'Unknown rider' }}
                        </p>

                        <p>
                            <strong>Vehicle:</strong>
                            {{ $incomingJob->vehicle?->brand }}
                            {{ $incomingJob->vehicle?->model }}
                        </p>

                        <p>
                            <strong>Plate number:</strong>
                            {{ $incomingJob->vehicle?->plate_number ?? 'Not specified' }}
                        </p>

                        <p>

                            <strong>Requested services:</strong>

                            {{ implode(', ', array_map(
                                fn ($service) =>
                                    \App\Services\ShopServiceCatalog::label($service),
                                $incomingJob->services
                                    ?: [$incomingJob->issue_category]
                            )) }}

                        </p>

                        <p>

                            <strong>Problem:</strong>

                            {{ $incomingJob->problem_description
                                ?: 'No description provided' }}

                        </p>

                        <p>

                            <strong>Landmark:</strong>

                            {{ $incomingJob->landmark
                                ?: 'Not specified' }}

                        </p>

                        <p>

                            <strong>Distance:</strong>

                            {{ number_format(
                                (float) $offer->distance_km,
                                2
                            ) }} km

                        </p>

                        <p>

                            <strong>Time remaining:</strong>

                            <span
                                class="offer-countdown"
                                data-expires="{{ $offer->expires_at->toIso8601String() }}">

                                Calculating...

                            </span>

                        </p>

                    </div>

                    {{-- RIDER LOCATION --}}

                    @if(
                        $incomingJob->latitude !== null &&
                        $incomingJob->longitude !== null
                    )

                        <h3>Rider service location</h3>

                        <div
                            data-rider-map
                            data-latitude="{{ $incomingJob->latitude }}"
                            data-longitude="{{ $incomingJob->longitude }}"
                            style="height:260px;border-radius:12px">

                        </div>

                        <p class="muted">
                            Pinned location submitted by the rider.
                        </p>

                        <a
                            class="btn outline"
                            href="https://www.google.com/maps?q={{ $incomingJob->latitude }},{{ $incomingJob->longitude }}"
                            target="_blank"
                            rel="noopener noreferrer">

                            <i data-lucide="map-pin"></i>
                            View rider location

                        </a>

                    @endif

                    {{-- MANUAL MECHANIC SELECTION --}}

                    <form
                        method="POST"
                        action="{{ route('mechanic.offers.accept', $offer) }}"
                        class="fm-accept-offer-form"
                        onsubmit="return confirm('Accept this request and deploy the selected mechanic?');">

                        @csrf

                        @include('mechanic.qualified-mechanic-picker')

                        <button
                            type="submit"
                            class="btn primary offer-action"
                            data-deploy-button
                            data-server-disabled="{{ (!$profile->is_online || $qualifiedMembers->isEmpty()) ? '1' : '0' }}"
                            disabled>

                            <i data-lucide="check"></i>

                            Accept &amp; Deploy

                        </button>

                    </form>

                    {{-- DECLINE OFFER --}}

                    <form
                        method="POST"
                        action="{{ route('mechanic.offers.decline', $offer) }}"
                        onsubmit="return confirm('Decline this request?');"
                        style="margin-top:10px">

                        @csrf

                        <button
                            type="submit"
                            class="btn danger offer-action">

                            <i data-lucide="x"></i>

                            Decline request

                        </button>

                    </form>

                </article>

            @endif

        @empty

            <div style="
                text-align:center;
                padding:40px 15px;
                color:#62666d;
            ">

                <i data-lucide="inbox"></i>

                <h3>No incoming requests</h3>

                <p>
                    New rider requests will appear here automatically.
                </p>

            </div>

        @endforelse

    </section>

    <p id="incoming-poll-status"
       class="muted"
       role="status"></p>

    {{-- ACTIVE REQUESTS --}}

    <section class="card"
             id="active-requests"
             style="margin-top:18px">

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
                data-progress-dispatch="{{ $activeJob->dispatch_status }}">

                <div class="card-header">

                    <strong>
                        {{ $activeJob->reference }}
                    </strong>

                    <span class="badge">
                        {{ $activeJob->serviceStatusLabel() }}
                    </span>

                </div>

                <p>

                    {{ $activeJob->rider?->name }}

                    ·

                    {{ $activeJob->vehicle?->brand }}

                    {{ $activeJob->vehicle?->model }}

                </p>

                <p class="muted">

                    {{ implode(', ', array_map(
                        fn ($service) =>
                            \App\Services\ShopServiceCatalog::label($service),
                        $activeJob->services
                            ?: [$activeJob->issue_category]
                    )) }}

                </p>

                <p>

                    <strong>Landmark:</strong>

                    {{ $activeJob->landmark ?: 'Not specified' }}

                </p>

                {{-- ACTIVE REQUEST MAP --}}

                @if(
                    $activeJob->latitude !== null &&
                    $activeJob->longitude !== null
                )

                    <h3>Rider service location</h3>

                    <div
                        data-rider-map
                        data-latitude="{{ $activeJob->latitude }}"
                        data-longitude="{{ $activeJob->longitude }}"
                        style="height:300px;border-radius:12px">

                    </div>

                    <p class="muted">
                        Pinned location submitted by the rider.
                    </p>

                    <div style="
                        display:flex;
                        flex-wrap:wrap;
                        gap:10px;
                    ">

                        <a
                            class="btn outline"
                            href="https://www.google.com/maps?q={{ $activeJob->latitude }},{{ $activeJob->longitude }}"
                            target="_blank"
                            rel="noopener noreferrer">

                            <i data-lucide="map-pin"></i>
                            View rider location

                        </a>

                        <a
                            class="btn outline"
                            href="https://www.google.com/maps/dir/?api=1&destination={{ $activeJob->latitude }},{{ $activeJob->longitude }}"
                            target="_blank"
                            rel="noopener noreferrer">

                            <i data-lucide="navigation"></i>
                            Get directions

                        </a>

                    </div>

                @endif

                {{-- ASSIGNED MECHANIC --}}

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

                        $legacyQualified = $availableMembers->filter(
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

                    <form
                        method="POST"
                        action="{{ route(
                            'mechanic.requests.assign',
                            $activeJob
                        ) }}"
                        class="form-grid"
                        style="margin-top:15px">

                        @csrf

                        <label>

                            Assign qualified mechanic

                            <select
                                name="mechanic_shop_member_id"
                                required>

                                <option value="">
                                    Select mechanic
                                </option>

                                @foreach($legacyQualified as $member)

                                    <option value="{{ $member->id }}">

                                        {{ $member->name }}

                                        — {{ $member->specialization }}

                                    </option>

                                @endforeach

                            </select>

                        </label>

                        <button
                            type="submit"
                            class="btn primary"
                            @disabled($legacyQualified->isEmpty())>

                            Assign mechanic

                        </button>

                    </form>

                @endif

                {{-- ACCEPTED REQUESTS --}}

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
                        style="margin-top:15px">

                        @csrf

                        <input
                            type="hidden"
                            name="status"
                            value="on_the_way">

                        <button type="submit"
                                class="btn primary">

                            <i data-lucide="navigation"></i>
                            Mark On the Way

                        </button>

                    </form>

                @elseif($activeJob->service_status === 'on_the_way')

                    <div style="
                        margin-top:16px;
                        padding:16px;
                        background:#edf5f0;
                        border:1px solid #d4e5da;
                        border-radius:12px;
                    ">

                        <strong style="color:#145740">

                            <i data-lucide="navigation"></i>

                            Mechanic is On the Way

                        </strong>

                        <p class="muted">

                            The rider will confirm when the
                            assigned mechanic arrives.

                        </p>

                    </div>

                    {{-- GPS LOCATION VERIFICATION --}}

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
                            data-radius="{{ config('fixmoto.gps_arrival_radius_meters', 50) }}"
                            data-max-accuracy="{{ config('fixmoto.gps_max_accuracy_meters', 35) }}"
                            data-max-age="{{ config('fixmoto.gps_max_age_seconds', 120) }}"
                            style="margin-top:16px">

                            @csrf

                            <input type="hidden"
                                   name="status"
                                   value="arrived">

                            <input type="hidden"
                                   name="gps_latitude"
                                   data-gps-latitude>

                            <input type="hidden"
                                   name="gps_longitude"
                                   data-gps-longitude>

                            <input type="hidden"
                                   name="gps_accuracy"
                                   data-gps-accuracy>

                            <input type="hidden"
                                   name="gps_captured_at"
                                   data-gps-captured-at>

                            <strong>
                                Verify location with GPS
                            </strong>

                            <p data-gps-message
                               role="status"
                               aria-live="polite">

                                Waiting for a fresh GPS reading...

                            </p>

                            <p>
                                Distance to rider:
                                <strong data-gps-distance>—</strong>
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

                                <button type="button"
                                        class="btn outline"
                                        data-gps-retry>

                                    <i data-lucide="crosshair"></i>

                                    Check my location again

                                </button>

                                <button
                                    type="submit"
                                    class="btn primary"
                                    data-arrival-submit
                                    disabled>

                                    Verify GPS location

                                </button>

                            </div>

                            <small class="muted">

                                GPS verification does not replace
                                the rider's arrival confirmation.

                            </small>

                        </form>

                    @endif

                @elseif(in_array(
                    $activeJob->service_status,
                    ['arrived', 'diagnosing', 'repairing'],
                    true
                ))

                    <div style="
                        padding:16px;
                        margin-top:15px;
                        background:#edf5f0;
                        border:1px solid #d4e5da;
                        border-radius:12px;
                    ">

                        <strong style="color:#145740">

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

            <div style="text-align:center;padding:40px 15px">

                <i data-lucide="briefcase"></i>

                <p class="muted">
                    No active requests.
                </p>

            </div>

        @endforelse

    </section>

    {{-- RECENTLY COMPLETED REQUESTS --}}

    <section
        class="card"
        id="completed-requests"
        style="margin-top:18px">

        <div class="card-header">

            <h2>Recently completed</h2>

            <span class="badge">
                {{ $completedJobs->count() }}
            </span>

        </div>

        @forelse($completedJobs as $completedJob)

            <article
                class="request-card completed-request-card"
                data-completed-id="{{ $completedJob->id }}">

                <div class="card-header">

                    <strong>
                        {{ $completedJob->reference }}
                    </strong>

                    <span class="badge">Completed</span>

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
                        {{ $completedJob->assignedMechanicMember?->name ?? 'Not specified' }}
                    </p>

                    <p>

                        <strong>Services:</strong>

                        {{ implode(', ', array_map(
                            fn ($service) =>
                                \App\Services\ShopServiceCatalog::label($service),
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
                        ->first()?->created_at?->format('M d, Y h:i A')
                        ?? $completedJob->updated_at?->format('M d, Y h:i A') }}

                </small>

            </article>

        @empty

            <div style="text-align:center;padding:35px">

                <i data-lucide="check-circle"></i>

                <p class="muted">
                    No completed requests yet.
                </p>

            </div>

        @endforelse

    </section>

</div>

<script>
(() => {

    let isChecking = false;
    let isSubmitting = false;

    const riderMaps = new Map();
    const mechanicSelections = new Map();

    const requestUrl = @json(
        route('mechanic.shop-requests')
    );

    // INITIALIZE RIDER MAPS

    function initializeRiderMaps() {

        if (typeof L === 'undefined') {
            return;
        }

        document.querySelectorAll('[data-rider-map]')
            .forEach(element => {

                if (riderMaps.has(element)) {
                    return;
                }

                const latitude = Number(
                    element.dataset.latitude
                );

                const longitude = Number(
                    element.dataset.longitude
                );

                if (
                    !Number.isFinite(latitude) ||
                    !Number.isFinite(longitude)
                ) {
                    return;
                }

                const map = L.map(element)
                    .setView([latitude, longitude], 15);

                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                    {
                        attribution:
                            '&copy; OpenStreetMap contributors',
                        maxZoom: 19
                    }
                ).addTo(map);

                L.marker([latitude, longitude])
                    .addTo(map)
                    .bindPopup('Rider service location');

                riderMaps.set(element, map);

                setTimeout(() => {
                    if (element.isConnected) {
                        map.invalidateSize();
                    }
                }, 100);

            });
    }

    // REMOVE MAPS BEFORE UPDATING HTML

    function removeSectionMaps(section) {

        for (const [element, map] of riderMaps) {

            if (section.contains(element)) {

                map.remove();

                riderMaps.delete(element);

            }
        }
    }

    // CHECK IF OFFER HAS EXPIRED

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

        return !Number.isFinite(expiration)
            || expiration <= Date.now();
    }

    // UPDATE DEPLOY BUTTON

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
            !selected ||
            offerExpired(card) ||
            button.dataset.serverDisabled === '1' ||
            isSubmitting;
    }

    // SAVE THE SHOP OWNER'S SELECTION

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

    // RESTORE SELECTION AFTER AUTOMATIC REFRESH

    function restoreSelections() {

        const liveOfferIds = new Set();

        document.querySelectorAll(
            '[data-offer-id]'
        ).forEach(card => {

            liveOfferIds.add(card.dataset.offerId);

            const selectedId = mechanicSelections.get(
                card.dataset.offerId
            );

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
                mechanicSelections.delete(
                    card.dataset.offerId
                );
            }

            updateDeployButton(card);

        });

        for (const id of mechanicSelections.keys()) {

            if (!liveOfferIds.has(id)) {

                mechanicSelections.delete(id);

            }
        }
    }

    // COUNTDOWN TIMER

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
                Math.ceil((end - Date.now()) / 1000)
            );

            if (!Number.isFinite(remaining) || remaining <= 0) {

                countdown.textContent = 'Expired';

                card.querySelectorAll(
                    '.offer-action'
                ).forEach(button => {
                    button.disabled = true;
                });

                return;
            }

            const minutes = Math.floor(
                remaining / 60
            );

            const seconds = remaining % 60;

            countdown.textContent =
                `${minutes}:${String(seconds).padStart(2, '0')}`;

            updateDeployButton(card);

        });
    }

    // PREVENT DOUBLE SUBMISSION

    document.addEventListener('submit', event => {

        if (event.defaultPrevented) {
            return;
        }

        if (isSubmitting) {

            event.preventDefault();
            return;

        }

        const form = event.target;

        if (form.matches('.fm-accept-offer-form')) {

            const selected = form.querySelector(
                '[data-qualified-mechanic]:checked'
            );

            const card = form.closest(
                '[data-offer-id]'
            );

            if (
                !selected ||
                !card ||
                offerExpired(card)
            ) {

                event.preventDefault();

                return;
            }
        }

        isSubmitting = true;

    });

    // COMPARE INCOMING REQUESTS AND QUALIFIED MECHANICS

    function getSignature(section) {

        return JSON.stringify({

            availability:
                section.id === 'shop-availability'
                    ? section.textContent.trim()
                    : '',

            offers: [
                ...section.querySelectorAll('[data-offer-id]')
            ].map(card => ({

                id: card.dataset.offerId,

                expires: card.querySelector('[data-expires]')
                    ?.dataset.expires,

                disabled: card.querySelector('[data-deploy-button]')
                    ?.dataset.serverDisabled,

                mechanics: [
                    ...card.querySelectorAll('[data-qualified-mechanic]')
                ].map(input => ({
                    id: input.value,
                    details: input.closest('label')
                        ?.textContent.trim()
                }))

            })),

            jobs: [
                ...section.querySelectorAll('[data-job-id]')
            ].map(card => ({

                id: card.dataset.jobId,
                status: card.dataset.jobStatus,
                member: card.dataset.jobMember,
                dispatch: card.dataset.progressDispatch

            })),

            completed: [
                ...section.querySelectorAll('[data-completed-id]')
            ].map(card => card.dataset.completedId),

            selects: [
                ...section.querySelectorAll('select')
            ].map(select => select.innerHTML)

        });
    }

    // DETECT ACTIVE FORM EDITING

    function isEditingActiveForm() {

        const activeElement = document.activeElement;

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

    // AUTOMATIC REQUEST REFRESH

    async function checkRequests() {

        if (
            isChecking ||
            isSubmitting ||
            document.hidden ||
            document.querySelector('dialog[open]')
        ) {

            return;
        }

        isChecking = true;

        try {

            const response = await fetch(requestUrl, {

                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store'

            });

            if (!response.ok || response.redirected) {
                return;
            }

            const html = await response.text();

            const updatedDocument = new DOMParser()
                .parseFromString(html, 'text/html');

            if (
                isSubmitting ||
                document.querySelector('dialog[open]')
            ) {

                return;
            }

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

                if (
                    getSignature(current) ===
                    getSignature(updated)
                ) {
                    continue;
                }

                if (
                    id === 'active-requests' &&
                    isEditingActiveForm()
                ) {
                    continue;
                }

                // RELOAD TO REINITIALIZE EXISTING GPS FORMS

                if (
                    id === 'active-requests' &&
                    (
                        current.querySelector('[data-mechanic-arrival]') ||
                        updated.querySelector('[data-mechanic-arrival]')
                    )
                ) {

                    window.location.reload();

                    return;
                }

                removeSectionMaps(current);

                current.innerHTML = updated.innerHTML;

            }

            restoreSelections();
            initializeRiderMaps();
            updateCountdowns();

            window.lucide?.createIcons();

        } catch (error) {

            console.error(
                'Unable to refresh shop requests:',
                error
            );

        } finally {

            isChecking = false;

        }
    }

    // INITIALIZE PAGE

    function initializePage() {

        restoreSelections();
        initializeRiderMaps();
        updateCountdowns();

        window.lucide?.createIcons();

        checkRequests();

        setInterval(updateCountdowns, 1000);

        setInterval(checkRequests, 5000);
    }

    window.addEventListener('pageshow', event => {

        if (event.persisted) {

            isSubmitting = false;

            updateCountdowns();

            checkRequests();

        }
    });

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializePage,
            { once: true }
        );

    } else {

        initializePage();

    }

})();
</script>

<script
    src="{{ asset('js/mechanic-arrival.js') }}?v=1"
    defer>
</script>

@endsection
