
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
        'arrived' =>
            'Confirm only when the assigned mechanic has physically arrived.',

        'repairing' =>
            'Confirm when the mechanic starts repairing your vehicle.',

        'completed' =>
            'Confirm only when the requested repair has been completed.',
    ];

    $modalTitles = [
        'arrived' => 'Confirm Mechanic Arrival?',
        'repairing' => 'Confirm Repair Started?',
        'completed' => 'Confirm Service Completion?',
    ];

    $modalMessages = [
        'arrived' =>
            'Please confirm that the assigned mechanic has physically arrived at your location.',

        'repairing' =>
            'Please confirm that the mechanic has started repairing your vehicle.',

        'completed' =>
            'Please confirm that the requested repair has been successfully completed.',
    ];

    $canConfirm =
        $nextStatus &&
        $serviceRequest->mechanic_shop_member_id &&
        $dispatchStatus === 'assigned';

    $isWaiting =
        $currentStatus === 'pending' &&
        in_array(
            $dispatchStatus,
            ['pending', 'offered', 'no_mechanics'],
            true
        );

    $isExpired =
        $isWaiting &&
        (
            !$serviceRequest->expires_at ||
            $serviceRequest->expires_at->lte(now())
        );

    $isSearching =
        $isWaiting &&
        !$isExpired &&
        in_array(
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

@endphp

<style>

    /* SEARCHING STATUS */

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

    /* WAITING REQUEST COUNTDOWN */

    .fm-waiting-timer {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        background: #ffffff;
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

    /* REQUESTED SERVICE TAGS */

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

    /* SERVICE CONFIRMATION */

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
        display: block;
        margin: 0;
        padding: 0;
    }

    #rider-confirmation-form .rider-confirm-btn {
        width: 100%;
        min-height: 54px;
        margin: 0;
        padding: 14px 18px;
        border-radius: 11px;
        font-size: 15px;
        font-weight: 700;
    }

    /* CUSTOM CONFIRMATION MODAL */

    .fixmoto-confirmation-modal {
        width: min(500px, calc(100% - 30px));
        max-height: 90vh;
        overflow: auto;
        padding: 0;
        border: none;
        border-radius: 22px;
        background: #ffffff;
        color: #171717;
        box-shadow: 0 20px 60px rgba(0,0,0,.2);
    }

    .fixmoto-confirmation-modal::backdrop {
        background: rgba(20,30,25,.55);
        backdrop-filter: blur(4px);
    }

    .fixmoto-confirmation-modal[open] {
        animation: fmConfirmationEnter .20s ease;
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
        padding: 0;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #737b77;
        font-size: 26px;
        cursor: pointer;
    }

    .fixmoto-modal-close:hover {
        background: #f0f2f1;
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
        background: #ffffff;
        border: 1px solid #dcdcdc;
        color: #37413c;
    }

    .cancel-btn:hover {
        background: #f4f5f4;
    }

    .confirm-btn {
        background: #145740;
        border: 1px solid #145740;
        color: #ffffff;
    }

    .confirm-btn:hover {
        background: #104734;
    }

    .fixmoto-modal-btn:disabled {
        opacity: .6;
        cursor: wait;
    }

    /* MOBILE RESPONSIVE */

    @media (max-width: 520px) {

        .rider-confirmation-card {
            padding: 18px;
        }

        .rider-confirmation-heading h3 {
            font-size: 18px;
        }

        .fixmoto-modal-content {
            padding: 24px 20px;
        }

        .fixmoto-modal-content h3 {
            font-size: 20px;
        }

        .fixmoto-modal-icon {
            width: 65px;
            height: 65px;
        }

    }

    /* ACCESSIBILITY */

    @media (prefers-reduced-motion: reduce) {

        .fm-search-spinner,
        .fixmoto-confirmation-modal[open] {
            animation: none;
        }

    }

</style>


<div class="page rider-tracking-page">

    {{-- BREADCRUMB --}}

    <nav class="rider-breadcrumb"
         aria-label="Breadcrumb">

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


    {{-- SUCCESS MESSAGE --}}

    @if(session('success'))

        <div class="alert success" role="status">

            {{ session('success') }}

        </div>

    @endif


    {{-- WARNING MESSAGE --}}

    @if(session('warning'))

        <div class="alert warning">

            {{ session('warning') }}

        </div>

    @endif


    {{-- VALIDATION ERRORS --}}

    @if($errors->any())

        <div class="alert error" role="alert">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif


    {{-- SERVER STATUS FOR AUTOMATIC REFRESH --}}

    <div
        id="server-service-status"
        data-status="{{ $currentStatus }}"
        data-dispatch="{{ $dispatchStatus }}"
        data-member="{{ $serviceRequest->mechanic_shop_member_id }}"
        data-expired="{{ $isExpired ? '1' : '0' }}"
        hidden>

    </div>


    <div class="grid content-grid rider-tracking-grid">

        {{-- SERVICE PROGRESS --}}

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
                        ? 'status-completed'
                        : '' }}">

                    {{ $statusLabels[$currentStatus]
                        ?? $serviceRequest->serviceStatusLabel() }}

                </span>

            </div>


            {{-- PROGRESS BAR --}}

            <div class="rider-progress-bar">

                @foreach($steps as $status => $label)

                    @php

                        $index = array_search(
                            $status,
                            array_keys($steps),
                            true
                        );

                        $isDone =
                            $currentIndex !== false
                            && $index <= $currentIndex;

                    @endphp

                    <span class="{{ $isDone ? 'done' : '' }}">

                    </span>

                @endforeach

            </div>


            {{-- SERVICE TIMELINE --}}

            <div class="rider-service-timeline">

                @foreach($steps as $status => $label)

                    @php

                        $index = array_search(
                            $status,
                            array_keys($steps),
                            true
                        );

                        $isDone =
                            $currentIndex !== false &&
                            $index <= $currentIndex;

                        $isCurrent =
                            $displayStatus === $status;

                    @endphp

                    <div class="rider-timeline-item
                        {{ $isDone ? 'is-done' : '' }}
                        {{ $isCurrent ? 'is-current' : '' }}">

                        <span class="rider-timeline-icon">

                            <i data-lucide="{{ $isDone
                                ? 'check'
                                : 'clock' }}"></i>

                        </span>

                        <div class="rider-timeline-content">

                            <strong>

                                {{ $label }}

                            </strong>

                            @if($isCurrent)

                                <small class="muted">

                                    Current status

                                </small>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- SERVICE REQUEST INFORMATION --}}

            <div class="rider-service-details">

                {{-- REQUESTED SERVICES --}}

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


                {{-- EXISTING REQUEST DESCRIPTION --}}

                @if(
                    $serviceRequest->notes ||
                    $serviceRequest->problem_description
                )

                    <div class="rider-detail-row">

                        <span>Problem description</span>

                        <strong>

                            {{ $serviceRequest->notes
                                ?: $serviceRequest->problem_description }}

                        </strong>

                    </div>

                @endif


                {{-- VEHICLE INFORMATION --}}

                <div class="rider-detail-row">

                    <span>Vehicle</span>

                    <strong>

                        {{ $serviceRequest->vehicle?->brand }}

                        {{ $serviceRequest->vehicle?->model }}

                    </strong>

                </div>


                {{-- VEHICLE CATEGORY --}}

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


                {{-- MECHANIC SHOP --}}

                <div class="rider-detail-row">

                    <span>Mechanic shop</span>

                    <strong>

                        {{ $serviceRequest->mechanic?->mechanicProfile?->shop_name
                            ?? 'Waiting for a shop' }}

                    </strong>

                </div>


                {{-- ASSIGNED MECHANIC --}}

                <div class="rider-detail-row">

                    <span>Assigned mechanic</span>

                    <strong>

                        {{ $serviceRequest->assignedMechanicMember?->name
                            ?? 'Waiting for shop assignment' }}

                    </strong>

                </div>


                {{-- MECHANIC SPECIALIZATION --}}

                @if($serviceRequest->assignedMechanicMember)

                    <div class="rider-detail-row">

                        <span>Mechanic specialization</span>

                        <strong>

                            {{ $serviceRequest->assignedMechanicMember->specialization
                                ?: 'Not specified' }}

                        </strong>

                    </div>

                @endif

            </div>


            {{-- RIDER CONFIRMATION AND WAITING STATUS --}}

            <section class="rider-confirmation-card">

                {{-- SERVICE COMPLETED --}}

                @if($currentStatus === 'completed')

                    <div class="rider-completion-message">

                        <span class="rider-completion-icon">

                            <i data-lucide="check"></i>

                        </span>

                        <h3>Service Completed</h3>

                        <p>

                            Your roadside assistance has
                            been successfully completed.

                        </p>

                        <a
                            href="{{ route('rider.history') }}"
                            class="btn primary rider-confirm-btn">

                            View Service History

                        </a>

                    </div>


                {{-- CANCELLED REQUEST --}}

                @elseif(
                    $dispatchStatus === 'cancelled' ||
                    $currentStatus === 'cancelled'
                )

                    <h3>Request cancelled</h3>

                    <p class="muted">

                        This request is no longer active.

                    </p>


                {{-- CONFIRM SERVICE PROGRESS --}}
                {{-- PROGRESS NOTE REMOVED --}}

                @elseif($canConfirm)

                    <div class="rider-confirmation-heading">

                        <h3>

                            Confirm Service Progress

                        </h3>

                        <p class="muted">

                            {{ $instructions[$nextStatus] }}

                        </p>

                    </div>

                    <form
                        method="POST"
                        id="rider-confirmation-form"
                        action="{{ route(
                            'rider.requests.status',
                            $serviceRequest
                        ) }}">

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


                {{-- REQUEST EXPIRED --}}

                @elseif($isExpired)

                    <h3>No mechanic available</h3>

                    <p class="muted">

                        Your request has expired without
                        an available qualified mechanic.

                        Please submit a new request if
                        you still need assistance.

                    </p>


                {{-- SEARCHING FOR QUALIFIED MECHANIC --}}

                @elseif($isSearching)

                    <div class="fm-search-card">

                        <div class="fm-search-heading">

                            <span
                                class="fm-search-spinner"
                                aria-hidden="true">

                            </span>

                            <h3>

                                Searching for a qualified mechanic

                            </h3>

                        </div>

                        <p class="fm-waiting-note">

                            Your request is still active.
                            FixMoto is searching for an
                            available mechanic who specializes
                            in all your requested services.

                        </p>

                        <p class="fm-waiting-note">

                            You do not need to submit another
                            request.

                            When a qualified mechanic becomes
                            available, your request will be
                            automatically offered to the shop.

                        </p>

                        <div class="fm-waiting-timer">

                            <i data-lucide="clock"></i>

                            <span>

                                Request expires in:

                                <strong
                                    data-waiting-countdown
                                    data-expires="{{ $serviceRequest->expires_at?->toIso8601String() }}">

                                    Calculating...

                                </strong>

                            </span>

                        </div>

                    </div>


                {{-- WAITING FOR SHOP CONFIRMATION --}}

                @elseif($dispatchStatus === 'offered')

                    <div class="fm-search-card">

                        <div class="fm-search-heading">

                            <span
                                class="fm-search-spinner"
                                aria-hidden="true">

                            </span>

                            <h3>

                                Waiting for shop confirmation

                            </h3>

                        </div>

                        <p class="fm-waiting-note">

                            A qualified mechanic shop has
                            received your request.

                            The shop owner is selecting
                            an available mechanic with the
                            required specializations.

                        </p>

                        <div class="fm-waiting-timer">

                            <i data-lucide="clock"></i>

                            <span>

                                Request expires in:

                                <strong
                                    data-waiting-countdown
                                    data-expires="{{ $serviceRequest->expires_at?->toIso8601String() }}">

                                    Calculating...

                                </strong>

                            </span>

                        </div>

                    </div>


                {{-- NO QUALIFIED MECHANIC --}}

                @elseif($dispatchStatus === 'no_mechanics')

                    <h3>No mechanic available</h3>

                    <p class="muted">

                        No eligible mechanic shop was found.

                    </p>


                {{-- WAITING FOR MECHANIC --}}

                @else

                    <h3>Waiting for Mechanic</h3>

                    <p class="muted">

                        The confirmation button will appear
                        when your assigned mechanic is on the way.

                    </p>

                @endif

            </section>

        </section>


        {{-- DISPATCH STATUS AND GPS MAP --}}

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
                            ?? ucwords(
                                str_replace(
                                    '_',
                                    ' ',
                                    $dispatchStatus
                                )
                            ) }}

                    @endif

                </span>

            </div>


            {{-- GPS COORDINATES --}}

            <p class="muted rider-coordinate-text">

                Coordinates:

                {{ $serviceRequest->latitude }},

                {{ $serviceRequest->longitude }}

            </p>


            {{-- LEAFLET MAP --}}

            <div
                id="request-map"
                class="map rider-request-map">

            </div>


            {{-- LANDMARK --}}

            <div class="rider-landmark">

                <strong>Landmark</strong>

                <p>

                    {{ $serviceRequest->landmark
                        ?? 'Not specified' }}

                </p>

            </div>

        </section>

    </div>


    {{-- SERVICE ACTIVITY HISTORY --}}

    <section class="card rider-activity-card">

        <div class="card-header">

            <h2>Service activity</h2>

            <span class="badge">

                {{ $serviceRequest->statusHistory->count() }}

            </span>

        </div>

        @forelse(
            $serviceRequest->statusHistory
                ->sortByDesc('created_at')
            as $history
        )

            <article class="request-card rider-activity-item">

                <div>

                    <strong>

                        {{ $statusLabels[$history->status]
                            ?? ucwords(
                                str_replace(
                                    '_',
                                    ' ',
                                    $history->status
                                )
                            ) }}

                    </strong>

                    @if($history->note)

                        <p>

                            {{ $history->note }}

                        </p>

                    @endif

                </div>

                <small class="muted">

                    {{ $history->created_at
                        ?->format('M j, Y g:i A') }}

                </small>

            </article>

        @empty

            <p class="muted">

                No service progress updates yet.

            </p>

        @endforelse

    </section>

</div>


{{-- CUSTOM SERVICE CONFIRMATION MODAL --}}

@if($canConfirm)

    <dialog
        id="service-confirmation-modal"
        class="fixmoto-confirmation-modal"
        aria-labelledby="confirmation-modal-title"
        aria-describedby="confirmation-modal-description">

        <div class="fixmoto-modal-content">

            {{-- CLOSE BUTTON --}}

            <button
                type="button"
                id="close-confirmation-modal"
                class="fixmoto-modal-close"
                aria-label="Close confirmation">

                &times;

            </button>


            {{-- CONFIRMATION ICON --}}

            <div class="fixmoto-modal-icon">

                <i data-lucide="clipboard-check"></i>

            </div>


            {{-- CONFIRMATION TITLE --}}

            <h3 id="confirmation-modal-title">

                {{ $modalTitles[$nextStatus] }}

            </h3>


            {{-- CONFIRMATION MESSAGE --}}

            <p id="confirmation-modal-description">

                {{ $modalMessages[$nextStatus] }}

            </p>


            {{-- CONFIRMATION BUTTONS --}}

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

    let isChecking = false;

    let isSubmitting = false;


    /* ==========================================
       INITIALIZE GPS MAP
       ========================================== */

    const rawLatitude = @json($serviceRequest->latitude);

    const rawLongitude = @json($serviceRequest->longitude);

    const latitude = Number(rawLatitude);

    const longitude = Number(rawLongitude);

    if (
        typeof L !== 'undefined' &&
        rawLatitude !== null &&
        rawLongitude !== null &&
        Number.isFinite(latitude) &&
        Number.isFinite(longitude)
    ) {

        const requestMap = L.map('request-map')

            .setView(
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


        L.marker(

            [latitude, longitude]

        )

        .addTo(requestMap)

        .bindPopup('Service location');


        setTimeout(() => {

            requestMap.invalidateSize();

        }, 100);

    }


    /* ==========================================
       GET STATUS AND MODAL ELEMENTS
       ========================================== */

    const statusMarker =
        document.getElementById(
            'server-service-status'
        );

    const confirmationForm =
        document.getElementById(
            'rider-confirmation-form'
        );

    const confirmationModal =
        document.getElementById(
            'service-confirmation-modal'
        );

    const openModalButton =
        document.getElementById(
            'open-confirmation-modal'
        );

    const closeModalButton =
        document.getElementById(
            'close-confirmation-modal'
        );

    const cancelButton =
        document.getElementById(
            'cancel-confirmation'
        );

    const confirmButton =
        document.getElementById(
            'confirm-service-action'
        );


    /* ==========================================
       OPEN CUSTOM CONFIRMATION MODAL
       ========================================== */

    openModalButton?.addEventListener(

        'click',

        () => {

            if (

                !isSubmitting &&

                confirmationModal &&

                !confirmationModal.open

            ) {

                confirmationModal.showModal();

            }

        }

    );


    /* ==========================================
       CLOSE CONFIRMATION MODAL
       ========================================== */

    function closeConfirmationModal() {

        if (

            confirmationModal?.open &&

            !isSubmitting

        ) {

            confirmationModal.close();

        }

    }


    closeModalButton?.addEventListener(

        'click',

        closeConfirmationModal

    );


    cancelButton?.addEventListener(

        'click',

        closeConfirmationModal

    );


    /* ==========================================
       CLOSE MODAL WHEN CLICKING OUTSIDE
       ========================================== */

    confirmationModal?.addEventListener(

        'click',

        event => {

            if (
                event.target === confirmationModal
            ) {

                closeConfirmationModal();

            }

        }

    );


    /* ==========================================
       PREVENT CLOSING WHILE SUBMITTING
       ========================================== */

    confirmationModal?.addEventListener(

        'cancel',

        event => {

            if (isSubmitting) {

                event.preventDefault();

            }

        }

    );


    /* ==========================================
       CONFIRM SERVICE STATUS
       ========================================== */

    confirmButton?.addEventListener(

        'click',

        () => {

            if (

                !isSubmitting &&

                confirmationForm

            ) {

                confirmationForm.requestSubmit();

            }

        }

    );


    /* ==========================================
       PREVENT DUPLICATE SUBMISSION
       ========================================== */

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

                confirmButton.textContent =
                    'Confirming...';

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


    /* ==========================================
       REQUEST EXPIRATION COUNTDOWN
       ========================================== */

    function updateWaitingCountdown() {

        document.querySelectorAll(

            '[data-waiting-countdown]'

        ).forEach(element => {

            const expiresAt = new Date(

                element.dataset.expires

            ).getTime();


            if (!Number.isFinite(expiresAt)) {

                element.textContent = 'Unavailable';

                return;

            }


            const remaining = Math.max(

                0,

                Math.ceil(

                    (expiresAt - Date.now()) / 1000

                )

            );


            if (remaining <= 0) {

                element.textContent = 'Expired';

                if (

                    !document.hidden &&

                    statusMarker?.dataset.expired !== '1'

                ) {

                    checkServiceStatus();

                }

                return;

            }


            const hours = Math.floor(

                remaining / 3600

            );

            const minutes = Math.floor(

                (remaining % 3600) / 60

            );

            const seconds = remaining % 60;


            element.textContent =

                hours > 0

                    ? `${hours}h ${minutes}m ${seconds}s`

                    : `${minutes}m ${seconds}s`;

        });

    }


    /* ==========================================
       AUTOMATIC RIDER STATUS REFRESH
       ========================================== */

    const requestUrl = @json(

        route(

            'rider.requests.show',

            $serviceRequest

        )

    );


    async function checkServiceStatus() {

        if (

            isChecking ||

            isSubmitting ||

            document.hidden ||

            confirmationModal?.open ||

            !statusMarker ||

            statusMarker.dataset.status === 'completed' ||

            statusMarker.dataset.status === 'cancelled' ||

            statusMarker.dataset.dispatch === 'cancelled' ||

            statusMarker.dataset.expired === '1'

        ) {

            return;

        }


        isChecking = true;


        try {

            const response = await fetch(

                requestUrl,

                {

                    method: 'GET',

                    credentials: 'same-origin',

                    cache: 'no-store'

                }

            );


            if (

                !response.ok ||

                response.redirected

            ) {

                return;

            }


            const html = await response.text();


            const updatedDocument =

                new DOMParser().parseFromString(

                    html,

                    'text/html'

                );


            const updatedMarker =

                updatedDocument.getElementById(

                    'server-service-status'

                );


            if (

                !updatedMarker ||

                isSubmitting ||

                confirmationModal?.open

            ) {

                return;

            }


            const changed = [

                'status',

                'dispatch',

                'member',

                'expired'

            ].some(key =>

                updatedMarker.dataset[key]

                    !== statusMarker.dataset[key]

            );


            if (changed) {

                window.location.reload();

            }

        } catch (error) {

            console.error(

                'Unable to refresh rider status:',

                error

            );

        } finally {

            isChecking = false;

        }

    }


    /* ==========================================
       RESTORE BUTTONS AFTER BACK NAVIGATION
       ========================================== */

    window.addEventListener(

        'pageshow',

        event => {

            if (!event.persisted) {

                return;

            }

            isSubmitting = false;


            if (confirmButton) {

                confirmButton.disabled = false;

                confirmButton.textContent = 'Confirm';

            }


            if (cancelButton) {

                cancelButton.disabled = false;

            }


            if (closeModalButton) {

                closeModalButton.disabled = false;

            }


            if (openModalButton) {

                openModalButton.disabled = false;

            }


            checkServiceStatus();

        }

    );


    /* ==========================================
       INITIALIZE PAGE
       ========================================== */

    window.lucide?.createIcons();


    updateWaitingCountdown();


    checkServiceStatus();


    setInterval(

        updateWaitingCountdown,

        1000

    );


    setInterval(

        checkServiceStatus,

        5000

    );


    document.addEventListener(

        'visibilitychange',

        () => {

            if (!document.hidden) {

                updateWaitingCountdown();

                checkServiceStatus();

            }

        }

    );

})();

</script>

@endsection
