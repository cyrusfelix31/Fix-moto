@php
    $appointments = \App\Models\Appointment::query()
        ->with(['vehicle', 'shop', 'member', 'requestedMechanic'])
        ->where('rider_id', auth()->id())
        ->latest('id')
        ->paginate(10, ['*'], 'appointment_page')
        ->withQueryString();

    $appointmentStatuses = [
        'pending' => 'Pending Confirmation',
        'confirmed' => 'Confirmed',
        'declined' => 'Declined',
        'checked_in' => 'Checked In',
        'repairing' => 'Repair in Progress',
        'awaiting_completion' => 'Awaiting Completion',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'expired' => 'Expired',
        'no_show' => 'No Show',
    ];
@endphp

<style>

    /* ========================================
       APPOINTMENT HISTORY
    ======================================== */

    .fm-appointment-history {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin-bottom: 24px;
    }

    .fm-appointment-history .fmah-card {
        padding: 24px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
        min-width: 0;
    }

    .fmah-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eeeeee;
    }

    .fmah-title {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .fmah-icon {
        display: grid;
        place-items: center;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        border-radius: 12px;
        background: #fff0f0;
        color: #c90000;
    }

    .fmah-icon svg {
        width: 24px;
        height: 24px;
    }

    .fmah-title h2 {
        margin: 0 0 6px;
        font-size: 18px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .fmah-reference {
        font-size: 12px;
        color: #737373;
    }

    .fmah-type {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        margin-top: 8px;
        background: #fff1f1;
        color: #c90000;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }

    .fmah-type svg {
        width: 13px;
        height: 13px;
    }

    /* ========================================
       APPOINTMENT STATUS
    ======================================== */

    .fmah-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 13px;
        background: #f3f4f6;
        color: #525252;
        border-radius: 25px;
        font-size: 12px;
        font-weight: 700;
    }

    .fmah-status svg {
        width: 15px;
        height: 15px;
    }

    .fmah-status.pending,
    .fmah-status.awaiting_completion {
        background: #fef3c7;
        color: #92400e;
    }

    .fmah-status.confirmed,
    .fmah-status.completed {
        background: #dcfce7;
        color: #166534;
    }

    .fmah-status.checked_in {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .fmah-status.repairing {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .fmah-status.declined,
    .fmah-status.cancelled,
    .fmah-status.no_show {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* ========================================
       APPOINTMENT INFORMATION
    ======================================== */

    .fmah-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
        padding: 22px 0;
    }

    .fmah-info-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        min-width: 0;
    }

    .fmah-info-item > svg {
        width: 18px;
        height: 18px;
        flex: 0 0 18px;
        color: #737373;
    }

    .fmah-info-item > div {
        min-width: 0;
    }

    .fmah-info-item small {
        display: block;
        margin-bottom: 6px;
        font-size: 12px;
        color: #737373;
    }

    .fmah-info-item strong {
        display: block;
        color: #171717;
        font-size: 13px;
        line-height: 1.6;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    /* ========================================
       APPOINTMENT NOTICES
    ======================================== */

    .fmah-notice {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 14px;
        margin-bottom: 15px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 9px;
        color: #92400e;
        font-size: 13px;
        line-height: 1.6;
    }

    .fmah-notice svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .fmah-notice.green {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }

    /* ========================================
       APPOINTMENT DETAILS
    ======================================== */

    .fmah-details {
        padding-top: 15px;
        margin-top: 14px;
        border-top: 1px solid #eeeeee;
    }

    .fmah-details summary {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #404040;
        cursor: pointer;
        list-style: none;
    }

    .fmah-details summary::-webkit-details-marker {
        display: none;
    }

    .fmah-details summary svg {
        width: 16px;
        height: 16px;
    }

    .fmah-details summary .chevron {
        margin-left: auto;
    }

    .fmah-details[open] .chevron {
        transform: rotate(180deg);
    }

    .fmah-note {
        padding: 13px;
        margin-top: 12px;
        background: #f8f9fa;
        border-radius: 9px;
        border: 1px solid #eeeeee;
        font-size: 13px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .fmah-note strong {
        display: block;
        margin-bottom: 6px;
    }

    /* ========================================
       CANCELLATION FORM
    ======================================== */

    .fmah-cancel-form {
        padding: 15px;
        margin-top: 14px;
        background: #fffafa;
        border: 1px solid #fecaca;
        border-radius: 10px;
    }

    .fmah-cancel-form label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .fmah-cancel-form textarea {
        display: block;
        width: 100%;
        min-height: 90px;
        padding: 12px;
        margin-bottom: 12px;
        background: #ffffff;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        resize: vertical;
        box-sizing: border-box;
    }

    /* ========================================
       ACTION BUTTONS
    ======================================== */

    .fmah-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        min-height: 42px;
        background: #c90000;
        color: #ffffff !important;
        border: 1px solid #c90000;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none !important;
    }

    .fmah-btn.green {
        background: #15803d;
        border-color: #15803d;
    }

    .fmah-btn svg {
        width: 16px;
        height: 16px;
    }

    .fmah-footer {
        display: flex;
        justify-content: flex-end;
        padding-top: 17px;
        margin-top: 16px;
        border-top: 1px solid #eeeeee;
    }

    /* ========================================
       EMPTY APPOINTMENT HISTORY
    ======================================== */

    .fmah-empty {
        padding: 40px 20px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        text-align: center;
    }

    .fmah-empty .fmah-icon {
        margin: 0 auto 15px;
    }

    .fmah-empty h2 {
        font-size: 18px;
        margin-bottom: 9px;
    }

    .fmah-empty p {
        color: #737373;
        font-size: 13px;
        margin-bottom: 18px;
    }

    /* ========================================
       CUSTOM CONFIRMATION MODAL
    ======================================== */

    #fm-appointment-confirm {
        position: fixed;
        inset: 0;
        margin: auto;
        width: min(440px, calc(100% - 32px));
        max-height: calc(100% - 32px);
        overflow: auto;
        box-sizing: border-box;
        padding: 28px;
        border: none;
        border-radius: 18px;
        background: #ffffff;
        color: #171717;
        box-shadow: 0 24px 70px rgba(0,0,0,.25);
        text-align: center;
    }

    #fm-appointment-confirm:not([open]) {
        display: none;
    }

    #fm-appointment-confirm::backdrop {
        background: rgba(0,0,0,.55);
        backdrop-filter: blur(3px);
    }

    /* MODAL ICON */

    #fm-appointment-confirm .fm-ac-icon {
        display: grid;
        place-items: center;
        width: 64px;
        height: 64px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #fee2e2;
        color: #c90000;
    }

    #fm-appointment-confirm[data-mode="complete"]
    .fm-ac-icon {
        background: #dcfce7;
        color: #15803d;
    }

    #fm-appointment-confirm .fm-ac-icon svg {
        width: 30px;
        height: 30px;
    }

    #fm-appointment-confirm [hidden] {
        display: none !important;
    }

    /* MODAL TITLE AND DESCRIPTION */

    #fm-ac-title {
        margin: 0 0 10px;
        color: #171717;
        font-size: 23px;
        font-weight: 800;
    }

    #fm-ac-description {
        margin: 0 0 24px;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    /* MODAL ACTIONS */

    #fm-appointment-confirm .fm-ac-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        padding-top: 18px;
        border-top: 1px solid #e5e7eb;
    }

    #fm-appointment-confirm button {
        min-height: 46px;
        padding: 12px 10px;
        border: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        color: #ffffff;
        transition: background .2s ease;
    }

    /* GREEN KEEP APPOINTMENT BUTTON */

    #fm-ac-back {
        background: #15803d;
    }

    #fm-ac-back:hover {
        background: #166534;
    }

    /* RED CANCEL APPOINTMENT BUTTON */

    #fm-ac-yes {
        background: #c90000;
    }

    #fm-ac-yes:hover {
        background: #a90000;
    }

    /* REPAIR COMPLETION MODE */

    #fm-appointment-confirm[data-mode="complete"]
    #fm-ac-back {
        background: #f3f4f6;
        color: #374151;
    }

    #fm-appointment-confirm[data-mode="complete"]
    #fm-ac-back:hover {
        background: #e5e7eb;
    }

    #fm-appointment-confirm[data-mode="complete"]
    #fm-ac-yes {
        background: #15803d;
    }

    #fm-appointment-confirm[data-mode="complete"]
    #fm-ac-yes:hover {
        background: #166534;
    }

    #fm-appointment-confirm button:focus-visible {
        outline: 2px solid #171717;
        outline-offset: 3px;
    }

    /* ========================================
       RESPONSIVE DESIGN
    ======================================== */

    @@media (max-width: 1000px) {

        .fmah-info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

    }

    @@media (max-width: 600px) {

        .fm-appointment-history .fmah-card {
            padding: 16px;
        }

        .fmah-info-grid {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .fmah-title h2 {
            font-size: 16px;
        }

        .fmah-footer form,
        .fmah-footer .fmah-btn,
        .fmah-cancel-form .fmah-btn {
            width: 100%;
        }

    }

    @@media (max-width: 420px) {

        #fm-appointment-confirm {
            padding: 22px;
        }

        #fm-ac-title {
            font-size: 20px;
        }

        #fm-appointment-confirm .fm-ac-actions {
            grid-template-columns: 1fr;
        }

    }

</style>


{{-- ========================================
     APPOINTMENT HISTORY RECORDS
======================================== --}}

<div class="fm-appointment-history">

    @forelse($appointments as $appointment)

        @php

            $services =
                \App\Services\ShopServiceCatalog::normalize(
                    $appointment->services ?? []
                );

            $serviceTitle = implode(', ', array_map(
                fn ($service) =>
                    \App\Services\ShopServiceCatalog::label(
                        $service
                    ),
                $services
            )) ?: 'Scheduled Repair';

            $scheduledAt = \Carbon\CarbonImmutable::parse(
                $appointment->getRawOriginal('scheduled_at'),
                'Asia/Manila'
            );

            $vehicleName = $appointment->vehicle
                ? trim(
                    $appointment->vehicle->brand . ' ' .
                    $appointment->vehicle->model . ' ' .
                    $appointment->vehicle->year
                )
                : 'Vehicle unavailable';

            $statusLabel =
                $appointmentStatuses[$appointment->status]
                ?? ucfirst(
                    str_replace(
                        '_',
                        ' ',
                        $appointment->status
                    )
                );

            $appointmentDetails = [

                [
                    'icon' => 'calendar-days',
                    'label' => 'Appointment Date',
                    'value' => $scheduledAt->format('M d, Y'),
                ],

                [
                    'icon' => 'clock',
                    'label' => 'Appointment Time',
                    'value' => $scheduledAt->format('h:i A')
                        . ' PHT',
                ],

                [
                    'icon' => 'car-front',
                    'label' => 'Vehicle',
                    'value' => $vehicleName,
                ],

                [
                    'icon' => 'store',
                    'label' => 'Mechanic Shop',
                    'value' => $appointment->shop?->shop_name
                        ?? 'Shop unavailable',
                ],

                [
                    'icon' => 'user-round',
                    'label' => 'Assigned Mechanic',
                    'value' => $appointment->member?->name
                        ?? 'Not assigned',
                ],

                [
                    'icon' => 'map-pin',
                    'label' => 'Service Location',
                    'value' =>
                        $appointment->shop?->service_address
                        ?? 'Address not recorded',
                ],

            ];
            if ($appointment->requested_mechanic_id) {
                $appointmentDetails[] = [
                    'icon' => 'user-round',
                    'label' => 'Requested Mechanic',
                    'value' => $appointment->requestedMechanic?->name ?? 'Mechanic unavailable',
                ];
            }

        @endphp


        <article class="fmah-card">

            {{-- APPOINTMENT HEADER --}}

            <div class="fmah-header">

                <div class="fmah-title">

                    <div class="fmah-icon">

                        <i data-lucide="calendar-days"></i>

                    </div>

                    <div>

                        <h2>
                            {{ $serviceTitle }}
                        </h2>

                        <div class="fmah-reference">

                            {{ $appointment->reference }}

                        </div>

                        <span class="fmah-type">

                            <i data-lucide="calendar-check"></i>

                            Scheduled Appointment

                        </span>

                    </div>

                </div>


                {{-- APPOINTMENT STATUS --}}

                <span class="fmah-status {{ $appointment->status }}">

                    <i data-lucide="{{ in_array(
                        $appointment->status,
                        ['confirmed', 'completed'],
                        true
                    ) ? 'circle-check' : 'clock' }}"></i>

                    {{ $statusLabel }}

                </span>

            </div>


            {{-- APPOINTMENT INFORMATION --}}

            <div class="fmah-info-grid">

                @foreach($appointmentDetails as $detail)

                    <div class="fmah-info-item">

                        <i data-lucide="{{ $detail['icon'] }}"></i>

                        <div>

                            <small>

                                {{ $detail['label'] }}

                            </small>

                            <strong>

                                {{ $detail['value'] }}

                            </strong>

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- APPOINTMENT STATUS NOTICES --}}

            @if($appointment->status === 'pending')

                <div class="fmah-notice">

                    <i data-lucide="clock"></i>

                    Your appointment request has been sent.
                    Please wait for the mechanic shop to confirm
                    your booking before visiting.

                </div>

            @elseif($appointment->status === 'confirmed')

                <div class="fmah-notice green">

                    <i data-lucide="circle-check"></i>

                    Your appointment is confirmed.
                    Please visit the mechanic shop at your
                    scheduled date and time.

                </div>

            @elseif($appointment->status === 'checked_in')

                <div class="fmah-notice green">

                    <i data-lucide="map-pin"></i>

                    Your check-in has been confirmed.

                </div>

            @elseif($appointment->status === 'repairing')

                <div class="fmah-notice">

                    <i data-lucide="wrench"></i>

                    Your scheduled repair is in progress.

                </div>

            @endif


            {{-- VIEW APPOINTMENT DETAILS --}}

            <details class="fmah-details">

                <summary>

                    <i data-lucide="clipboard-list"></i>

                    View Appointment Details

                    <i
                        data-lucide="chevron-down"
                        class="chevron">
                    </i>

                </summary>


                <div class="fmah-note">

                    <strong>
                        Requested Services
                    </strong>

                    {{ $serviceTitle }}

                </div>


                @if($appointment->notes)

                    <div class="fmah-note">

                        <strong>
                            Problem Description
                        </strong>

                        {{ $appointment->notes }}

                    </div>

                @endif


                @if($appointment->reason)

                    <div class="fmah-note">

                        <strong>
                            Reason
                        </strong>

                        {{ $appointment->reason }}

                    </div>

                @endif


                <div class="fmah-note">

                    <strong>
                        Appointment Requested At
                    </strong>

                    {{ $appointment->created_at
                        ?->timezone('Asia/Manila')
                        ->format('M d, Y h:i A')
                        ?? 'Not recorded' }}

                </div>

            </details>


            {{-- ========================================
                 CANCEL APPOINTMENT
            ======================================== --}}

            {{-- FM_RIDER_HISTORY_CANCEL_PENDING_ONLY --}}

            @if($appointment->status === 'pending')

                <details class="fmah-details">

                    <summary style="color:#c90000">

                        <i data-lucide="x-circle"></i>

                        Cancel Appointment

                        <i
                            data-lucide="chevron-down"
                            class="chevron">
                        </i>

                    </summary>


                    <form
                        method="POST"
                        action="{{ route(
                            'rider.appointments.update',
                            $appointment
                        ) }}"
                        class="fmah-cancel-form"
                        data-fm-appointment-confirm="cancel">

                        @csrf
                        @method('PATCH')


                        <input
                            type="hidden"
                            name="action"
                            value="cancel">


                        <label
                            for="cancel-apt-{{ $appointment->id }}">

                            Cancellation Reason

                        </label>


                        <textarea
                            id="cancel-apt-{{ $appointment->id }}"
                            name="reason"
                            maxlength="500"
                            placeholder="Enter cancellation reason..."
                            required></textarea>


                        <button
                            type="submit"
                            class="fmah-btn">

                            <i data-lucide="x"></i>

                            Confirm Cancellation

                        </button>

                    </form>

                </details>

            @endif


            {{-- ========================================
                 CONFIRM REPAIR COMPLETION
            ======================================== --}}

            @if($appointment->status === 'awaiting_completion')

                <div
                    class="fmah-notice"
                    style="margin-top:15px">

                    <i data-lucide="clipboard-check"></i>

                    The mechanic has marked your repair as finished.
                    Please confirm completion if the service
                    has been completed.

                </div>


                <div class="fmah-footer">

                    <form
                        method="POST"
                        action="{{ route(
                            'rider.appointments.update',
                            $appointment
                        ) }}"
                        data-fm-appointment-confirm="complete">

                        @csrf
                        @method('PATCH')


                        <input
                            type="hidden"
                            name="action"
                            value="complete">


                        <button
                            type="submit"
                            class="fmah-btn green">

                            <i data-lucide="check"></i>

                            Confirm Completion

                        </button>

                    </form>

                </div>

            @endif

        </article>


    @empty


        {{-- NO APPOINTMENTS FOUND --}}

        <div class="fmah-empty">

            <div class="fmah-icon">

                <i data-lucide="calendar-days"></i>

            </div>

            <h2>No appointments yet</h2>

            <p>

                Your scheduled appointments will appear here.

            </p>

            <a
                href="{{ route('rider.appointments') }}"
                class="fmah-btn">

                <i data-lucide="calendar-plus"></i>

                Book Appointment

            </a>

        </div>

    @endforelse


    {{-- APPOINTMENT PAGINATION --}}

    @if($appointments->hasPages())

        <div class="history-pagination">

            {{ $appointments->withQueryString()->links('pagination.fixmoto-history') }}

        </div>

    @endif

</div>


{{-- ========================================
     CUSTOM FIXMOTO CONFIRMATION MODAL
======================================== --}}

<dialog
    id="fm-appointment-confirm"
    data-mode="cancel"
    aria-labelledby="fm-ac-title"
    aria-describedby="fm-ac-description">


    {{-- MODAL ICON --}}

    <div class="fm-ac-icon" aria-hidden="true">

        {{-- CANCEL APPOINTMENT ICON --}}

        <svg
            id="fm-ac-cancel-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round">

            <rect
                x="3"
                y="5"
                width="18"
                height="16"
                rx="2"/>

            <path d="M16 3v4M8 3v4M3 10h18"/>

            <path d="m10 13 4 5m0-5-4 5"/>

        </svg>


        {{-- REPAIR COMPLETION ICON --}}

        <svg
            id="fm-ac-complete-icon"
            hidden
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round">

            <circle cx="12" cy="12" r="9"/>

            <path d="m8 12 3 3 5-6"/>

        </svg>

    </div>


    {{-- MODAL TITLE --}}

    <h2 id="fm-ac-title">

        Cancel Appointment?

    </h2>


    {{-- MODAL DESCRIPTION --}}

    <p id="fm-ac-description">

        Are you sure you want to cancel this appointment?
        This action cannot be undone.

    </p>


    {{-- MODAL BUTTONS --}}

    <div class="fm-ac-actions">

        <button
            type="button"
            id="fm-ac-back"
            autofocus>

            Keep Appointment

        </button>


        <button
            type="button"
            id="fm-ac-yes">

            Yes, Cancel

        </button>

    </div>

</dialog>


{{-- ========================================
     CUSTOM CONFIRMATION JAVASCRIPT
======================================== --}}

<script>

(function () {

    const modal = document.getElementById(
        'fm-appointment-confirm'
    );

    if (!modal || modal.dataset.initialized) {
        return;
    }

    modal.dataset.initialized = 'true';


    const title = document.getElementById(
        'fm-ac-title'
    );

    const description = document.getElementById(
        'fm-ac-description'
    );

    const back = document.getElementById(
        'fm-ac-back'
    );

    const yes = document.getElementById(
        'fm-ac-yes'
    );

    const cancelIcon = document.getElementById(
        'fm-ac-cancel-icon'
    );

    const completeIcon = document.getElementById(
        'fm-ac-complete-icon'
    );


    /*
    |--------------------------------------------------------------------------
    | STORE APPROVED FORMS
    |--------------------------------------------------------------------------
    */

    const approved = new WeakSet();

    let pending = null;


    /*
    |--------------------------------------------------------------------------
    | INTERCEPT APPOINTMENT FORM SUBMISSION
    |--------------------------------------------------------------------------
    */

    document.addEventListener('submit', function (event) {

        const form = event.target;

        if (
            !(form instanceof HTMLFormElement)
            || !form.matches(
                'form[data-fm-appointment-confirm]'
            )
        ) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | ALLOW CONFIRMED FORM SUBMISSION
        |--------------------------------------------------------------------------
        */

        if (approved.has(form)) {
            return;
        }

        if (event.defaultPrevented) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | PREVENT IMMEDIATE FORM SUBMISSION
        |--------------------------------------------------------------------------
        */

        event.preventDefault();

        if (modal.open) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | GET CONFIRMATION ACTION
        |--------------------------------------------------------------------------
        */

        const mode = form.dataset.fmAppointmentConfirm;

        if (
            mode !== 'cancel'
            && mode !== 'complete'
        ) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | VALIDATE CANCELLATION REASON
        |--------------------------------------------------------------------------
        */

        if (mode === 'cancel') {

            const reason = form.querySelector(
                '[name="reason"]'
            );

            if (reason && !reason.value.trim()) {

                reason.setCustomValidity(
                    'Please enter a cancellation reason.'
                );

                reason.addEventListener(
                    'input',
                    function () {

                        reason.setCustomValidity('');

                    },
                    { once: true }
                );

                reason.reportValidity();

                return;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | CONFIGURE MODAL DESIGN
        |--------------------------------------------------------------------------
        */

        const complete = mode === 'complete';

        modal.dataset.mode = mode;


        /*
        |--------------------------------------------------------------------------
        | CHANGE MODAL ICON
        |--------------------------------------------------------------------------
        */

        cancelIcon.toggleAttribute(
            'hidden',
            complete
        );

        completeIcon.toggleAttribute(
            'hidden',
            !complete
        );


        /*
        |--------------------------------------------------------------------------
        | CHANGE MODAL TITLE
        |--------------------------------------------------------------------------
        */

        title.textContent = complete

            ? 'Confirm Repair Completion?'

            : 'Cancel Appointment?';


        /*
        |--------------------------------------------------------------------------
        | CHANGE MODAL DESCRIPTION
        |--------------------------------------------------------------------------
        */

        description.textContent = complete

            ? 'Please confirm only if the requested repair has been completed.'

            : 'Are you sure you want to cancel this appointment? This action cannot be undone.';


        /*
        |--------------------------------------------------------------------------
        | CHANGE BUTTON LABELS
        |--------------------------------------------------------------------------
        */

        back.textContent = complete

            ? 'Go Back'

            : 'Keep Appointment';


        yes.textContent = complete

            ? 'Yes, Complete'

            : 'Yes, Cancel';


        /*
        |--------------------------------------------------------------------------
        | STORE THE SELECTED APPOINTMENT FORM
        |--------------------------------------------------------------------------
        */

        pending = {

            form: form,

            submitter: event.submitter || null

        };


        /*
        |--------------------------------------------------------------------------
        | OPEN CUSTOM CONFIRMATION MODAL
        |--------------------------------------------------------------------------
        */

        modal.showModal();

        back.focus();

    });


    /*
    |--------------------------------------------------------------------------
    | KEEP APPOINTMENT / GO BACK
    |--------------------------------------------------------------------------
    */

    back.addEventListener('click', function () {

        pending = null;

        modal.close();

    });


    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL USING ESCAPE KEY
    |--------------------------------------------------------------------------
    */

    modal.addEventListener('cancel', function () {

        pending = null;

    });


    /*
    |--------------------------------------------------------------------------
    | RESET MODAL STATE WHEN CLOSED
    |--------------------------------------------------------------------------
    */

    modal.addEventListener('close', function () {

        if (!modal.open) {

            pending = null;

        }

    });


    /*
    |--------------------------------------------------------------------------
    | CONFIRM CANCELLATION OR REPAIR COMPLETION
    |--------------------------------------------------------------------------
    */

    yes.addEventListener('click', function () {

        if (!pending) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | GET SELECTED APPOINTMENT FORM
        |--------------------------------------------------------------------------
        */

        const { form, submitter } = pending;

        pending = null;

        modal.close();


        if (!form.isConnected) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | APPROVE FORM SUBMISSION
        |--------------------------------------------------------------------------
        */

        approved.add(form);

        try {

            if (
                submitter
                && submitter.form === form
            ) {

                form.requestSubmit(submitter);

            } else {

                form.requestSubmit();

            }

        } finally {

            approved.delete(form);

        }

    });

})();

</script>
