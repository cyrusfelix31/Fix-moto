@extends('layouts.app')
@section('title', 'Appointment Requests')
@section('page_title', 'Appointment Requests')

@section('content')

@php
    $enabled = (bool) $profile->appointments_enabled;

    $verified = $profile->is_verified
        && $profile->verification_status === 'fully_verified';

    $days = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];

    $slots = [
        '08:00',
        '09:00',
        '10:00',
        '11:00',
        '13:00',
        '14:00',
        '15:00',
        '16:00',
    ];

    $defaultDays = $profile->appointment_days ?? array_keys($days);
    $defaultSlots = $profile->appointment_slots ?? $slots;
    $scheduleMembers = $profile->activeMembers()->orderBy('name')->get();
    $editingSchedule = (string) old('schedule_form') === '1';
    $allHours = array_map(fn ($hour) => sprintf('%02d:00', $hour), range(0, 23));

    $counts = \App\Models\Appointment::query()
        ->where('mechanic_profile_id', $profile->id)
        ->selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');

    $groups = [
        [
            'title' => 'Incoming Appointment Requests',
            'description' => 'Requested mechanics are assigned automatically. Confirm or decline the appointment.',
            'icon' => 'calendar-plus',
            'statuses' => ['pending'],
            'empty' => 'No incoming appointments yet',
            'empty_description' => 'New appointment bookings from riders will appear here.',
        ],

        [
            'title' => 'Confirmed Appointments',
            'description' => 'Manage upcoming scheduled vehicle repairs.',
            'icon' => 'calendar-check',
            'statuses' => ['confirmed'],
            'empty' => 'No confirmed appointments yet',
            'empty_description' => 'Accepted appointments will appear here.',
        ],

        [
            'title' => 'Active Appointments',
            'description' => 'Monitor ongoing scheduled vehicle repairs.',
            'icon' => 'wrench',
            'statuses' => [
                'checked_in',
                'repairing',
                'awaiting_completion',
            ],
            'empty' => 'No active appointments',
            'empty_description' => 'Ongoing appointment repairs will appear here.',
        ],

        [
            'title' => 'Previous Appointments',
            'description' => 'Review previous appointment transactions.',
            'icon' => 'history',
            'statuses' => [
                'completed',
                'declined',
                'cancelled',
                'expired',
                'no_show',
            ],
            'empty' => 'No previous appointments',
            'empty_description' => 'Completed and closed appointments will appear here.',
        ],
    ];
@endphp

<style>

    /* ==========================================
       FIXMOTO APPOINTMENT REQUESTS
    ========================================== */

    .fm-appointment-page {
        --red: #dc0000;
        --green: #15803d;
        --dark: #17212b;
        --muted: #667085;
        --border: #e1e5eb;

        display: flex;
        flex-direction: column;
        gap: 22px;
        width: 100%;
        min-width: 0;
        color: var(--dark);
    }

    .fm-appointment-page,
    .fm-appointment-page * {
        box-sizing: border-box;
    }

    .fm-appointment-page [hidden] {
        display: none !important;
    }

    /* ==========================================
       MAIN SECTION CARDS
    ========================================== */

    .fma-section,
    .fma-shop-summary {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 4px 15px rgba(25,35,50,.045);
        min-width: 0;
    }

    /* ==========================================
       SHOP HEADER
    ========================================== */

    .fma-shop-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
    }

    .fma-shop-identity {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        min-width: 0;
    }

    .fma-shop-identity h1 {
        margin: 4px 0 0;
        font-size: 26px;
        font-weight: 750;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .fma-label {
        display: block;
        color: var(--muted);
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
    }

    .fma-shop-separator {
        width: 1px;
        height: 42px;
        background: var(--border);
    }

    /* ==========================================
       ICONS
    ========================================== */

    .fma-icon {
        display: grid;
        place-items: center;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        border-radius: 14px;
        background: #feecee;
        color: var(--red);
    }

    .fma-icon svg {
        width: 27px;
        height: 27px;
        stroke-width: 2;
    }

    .fma-icon.green {
        background: #e5f5ec;
        color: var(--green);
    }

    .fma-icon.gray {
        background: #f0f2f5;
        color: #737b85;
    }

    /* ==========================================
       SHOP VERIFICATION
    ========================================== */

    .fma-verified {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 30px;
        background: #e5f5ec;
        color: #166534;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    .fma-verified.unverified {
        background: #fff7df;
        color: #a16207;
    }

    .fma-verified svg {
        width: 16px;
        height: 16px;
    }

    /* ==========================================
       BUTTONS
    ========================================== */

    .fm-appointment-page .fma-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 10px 18px;
        border: 1px solid var(--red);
        border-radius: 10px;
        background: var(--red);
        color: #ffffff !important;
        font-size: 13px;
        font-weight: 700;
        font-family: inherit;
        line-height: 1.5;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
    }

    .fma-btn:hover {
        filter: brightness(.95);
    }

    .fma-btn svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .fm-appointment-page .fma-btn.green {
        background: #15803d;
        border-color: #15803d;
    }

    .fm-appointment-page .fma-btn.outline {
        background: #ffffff;
        border-color: #f0c6c6;
        color: var(--red) !important;
    }

    .fm-appointment-page .fma-btn.neutral {
        background: #ffffff;
        border-color: #d5d9df;
        color: #404040 !important;
    }

    .fm-appointment-page .fma-btn:disabled {
        background: #e5e7eb;
        border-color: #e5e7eb;
        color: #737373 !important;
        cursor: not-allowed;
    }

    /* ==========================================
       SECTION HEADINGS
    ========================================== */

    .fma-section-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .fma-section-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        flex: 1;
        min-width: 0;
    }

    .fma-section-heading h2 {
        margin: 0 0 5px;
        font-size: 21px;
        font-weight: 750;
        line-height: 1.3;
    }

    .fma-section-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
        line-height: 1.6;
    }

    /* ==========================================
       APPOINTMENT AVAILABILITY
    ========================================== */

    .fma-availability[data-enabled="1"] {
        border-color: #b7dfc8;
        background: linear-gradient(
            125deg,
            #ffffff 60%,
            #edf8f1 100%
        );
    }

    .fma-metrics {
        display: grid;
        grid-template-columns:
            minmax(0, 1fr)
            minmax(0, 1fr)
            auto;
        align-items: center;
        gap: 22px;
    }

    .fma-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 83px;
        padding: 15px 20px;
        background: #f3f5f7;
        border-radius: 13px;
    }

    .fma-availability[data-enabled="1"] .fma-stat {
        background: #e6f5ed;
    }

    .fma-stat > svg {
        width: 29px;
        height: 29px;
        color: var(--green);
        flex-shrink: 0;
    }

    .fma-stat-value {
        display: block;
        margin-top: 5px;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.2;
    }

    .fma-stat-value small {
        color: var(--muted);
        font-size: 18px;
        font-weight: 500;
    }

    .fma-availability-status {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-left: 20px;
        border-left: 1px solid var(--border);
    }

    .fma-status-symbol {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        background: #e5f5ec;
        border-radius: 12px;
    }

    .fma-status-dot {
        display: block !important;
        width: 16px !important;
        height: 16px !important;
        min-width: 16px !important;
        max-width: 16px !important;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 50% !important;
        background: #16a34a;
    }

    .fma-availability[data-enabled="0"]
    .fma-status-symbol {
        background: #f3f4f6;
    }

    .fma-availability[data-enabled="0"]
    .fma-status-dot {
        background: #9ca3af;
    }

    .fma-availability-status strong {
        display: block;
        margin-top: 5px;
        color: #15803d;
        font-size: 17px;
        line-height: 1.4;
    }

    .fma-availability[data-enabled="0"]
    .fma-availability-status strong {
        color: #737373;
    }

    /* ==========================================
       MANAGE APPOINTMENT SCHEDULE
    ========================================== */

    .fma-schedule {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid var(--border);
    }

    .fma-schedule summary {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--dark);
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        list-style: none;
    }

    .fma-schedule summary::-webkit-details-marker {
        display: none;
    }

    .fma-schedule summary svg {
        width: 19px;
        height: 19px;
    }

    .fma-schedule summary .fma-chevron {
        margin-left: auto;
    }

    .fma-schedule[open] .fma-chevron {
        transform: rotate(180deg);
    }

    .fma-schedule-form {
        margin-top: 20px;
    }

    .fma-schedule-form h3 {
        font-size: 14px;
        font-weight: 700;
        margin: 20px 0 12px;
    }

    .fma-choice-grid {
        display: grid;
        grid-template-columns:
            repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .fm-appointment-page label.fma-choice {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 9px;
        padding: 12px !important;
        margin: 0 !important;
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .fma-choice:has(input:checked) {
        border-color: #dc0000 !important;
        background: #fff1f1 !important;
    }

    .fm-appointment-page
    .fma-choice
    input[type="checkbox"] {
        position: static !important;
        appearance: auto !important;
        width: 17px !important;
        height: 17px !important;
        min-width: 17px !important;
        max-width: 17px !important;
        flex: 0 0 17px !important;
        padding: 0 !important;
        margin: 0 !important;
        accent-color: var(--red);
    }

    .fma-schedule-note {
        font-size: 12px;
        line-height: 1.6;
        color: var(--muted);
        margin: 17px 0;
    }

    /* ==========================================
       FORM FIELDS
    ========================================== */

    .fma-field {
        min-width: 0;
    }

    .fm-appointment-page .fma-field label {
        display: block;
        margin: 0 0 8px;
        color: var(--dark);
        font-size: 13px;
        font-weight: 700;
    }

    .fm-appointment-page .fma-field input,
    .fm-appointment-page .fma-field select,
    .fm-appointment-page .fma-field textarea {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 43px;
        padding: 10px 12px;
        background: #ffffff;
        border: 1px solid #d5d9df;
        border-radius: 9px;
        color: var(--dark);
        font-size: 13px;
        font-family: inherit;
    }

    .fm-appointment-page .fma-field input:focus,
    .fm-appointment-page .fma-field select:focus,
    .fm-appointment-page .fma-field textarea:focus {
        outline: none;
        border-color: var(--red);
        box-shadow: 0 0 0 3px rgba(220,0,0,.07);
    }

    /* ==========================================
       APPOINTMENT COUNTERS
    ========================================== */

    .fma-request-count {
        display: inline-flex;
        align-items: center;
        padding: 8px 13px;
        background: #f0f2f5;
        color: #667085;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .fma-request-count.has-requests {
        background: #feecee;
        color: var(--red);
    }

    /* ==========================================
       APPOINTMENT CARDS
    ========================================== */

    .fma-request-card {
        padding: 20px;
        border: 1px solid var(--border);
        border-radius: 14px;
        background: #ffffff;
    }

    .fma-request-card + .fma-request-card {
        margin-top: 15px;
    }

    .fma-request-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eeeeee;
    }

    .fma-request-title {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .fma-request-title .fma-icon {
        width: 44px;
        height: 44px;
        flex-basis: 44px;
        border-radius: 11px;
    }

    .fma-request-title .fma-icon svg {
        width: 22px;
        height: 22px;
    }

    .fma-request-title h3 {
        margin: 0 0 5px;
        font-size: 17px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .fma-reference {
        font-size: 12px;
        color: var(--muted);
    }

    /* ==========================================
       APPOINTMENT STATUS BADGES
    ========================================== */

    .fma-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 25px;
        background: #f3f4f6;
        color: #525252;
        font-size: 12px;
        font-weight: 700;
    }

    .fma-status.pending,
    .fma-status.awaiting_completion {
        background: #fef3c7;
        color: #92400e;
    }

    .fma-status.confirmed,
    .fma-status.completed {
        background: #dcfce7;
        color: #166534;
    }

    .fma-status.checked_in {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .fma-status.repairing {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .fma-status.declined,
    .fma-status.cancelled,
    .fma-status.no_show {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* ==========================================
       APPOINTMENT INFORMATION
    ========================================== */

    .fma-info-grid {
        display: grid;
        grid-template-columns:
            repeat(3, minmax(0, 1fr));
        gap: 20px;
        padding: 20px 0;
    }

    .fma-info-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        min-width: 0;
    }

    .fma-info-item > svg {
        flex: 0 0 18px;
        width: 18px;
        height: 18px;
        color: var(--muted);
        margin-top: 2px;
    }

    .fma-info-item > div {
        min-width: 0;
    }

    .fma-info-item small {
        display: block;
        margin-bottom: 6px;
        color: var(--muted);
        font-size: 12px;
    }

    .fma-info-item strong {
        display: block;
        color: var(--dark);
        font-size: 13px;
        font-weight: 700;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .fma-notes {
        padding: 13px;
        margin-bottom: 16px;
        background: #f8f9fa;
        border: 1px solid #eeeeee;
        border-radius: 9px;
        font-size: 13px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .fma-notes strong {
        display: block;
        margin-bottom: 5px;
    }

    /* ==========================================
       APPOINTMENT ACTIONS
    ========================================== */

    .fma-actions {
        padding-top: 17px;
        border-top: 1px solid #eeeeee;
    }

    .fma-action-grid {
        display: grid;
        grid-template-columns:
            repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .fma-action-grid form {
        min-width: 0;
    }

    .fma-action-grid .fma-btn {
        width: 100%;
        margin-top: 10px;
    }

    .fma-action-footer {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }

    .fma-cancel-details {
        margin-top: 17px;
    }

    .fma-cancel-details summary {
        color: #b91c1c;
        font-size: 13px;
        font-weight: 650;
        cursor: pointer;
    }

    .fma-cancel-details form {
        margin-top: 12px;
    }

    /* ==========================================
       EMPTY STATES
    ========================================== */

    .fma-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 190px;
        padding: 30px 20px;
        border: 1px dashed #d5d9df;
        border-radius: 15px;
        background: #f8f9fa;
        text-align: center;
    }

    .fma-empty-icon {
        display: grid;
        place-items: center;
        width: 68px;
        height: 68px;
        border-radius: 50%;
        background: #feecee;
        color: #9ca3af;
        margin-bottom: 16px;
    }

    .fma-empty-icon svg {
        width: 32px;
        height: 32px;
    }

    .fma-empty h3 {
        margin: 0 0 8px;
        font-size: 17px;
        font-weight: 750;
        color: var(--dark);
    }

    .fma-empty p {
        margin: 0;
        color: var(--muted);
        font-size: 13px;
        line-height: 1.6;
    }

    /* ==========================================
       NOTIFICATIONS
    ========================================== */

    .fma-notice {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 13px 15px;
        border: 1px solid #fed7aa;
        border-radius: 10px;
        background: #fff7ed;
        color: #92400e;
        font-size: 13px;
        line-height: 1.6;
    }

    .fma-notice svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .fma-error {
        padding: 15px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    .fma-error p {
        margin: 4px 0;
    }

    .fma-pagination {
        padding: 10px 0;
    }

    /* ==========================================
       ACCESSIBILITY
    ========================================== */

    .fm-appointment-page
    :is(button, a, summary, input, select):focus-visible {
        outline: 2px solid #dc0000;
        outline-offset: 3px;
    }

    /* ==========================================
       TABLET RESPONSIVENESS
    ========================================== */

    @@media (max-width: 1100px) {

        .fma-metrics {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

        .fma-metrics > form {
            grid-column: 1 / -1;
        }

        .fma-info-grid {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

        .fma-choice-grid {
            grid-template-columns:
                repeat(3, minmax(0, 1fr));
        }
    }

    /* ==========================================
       MOBILE RESPONSIVENESS
    ========================================== */

    @@media (max-width: 768px) {

        .fm-appointment-page {
            gap: 14px;
        }

        .fma-section,
        .fma-shop-summary {
            padding: 17px;
            border-radius: 13px;
        }

        .fma-shop-identity h1 {
            font-size: 21px;
        }

        .fma-shop-separator {
            display: none;
        }

        .fma-section-header {
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 17px;
        }

        .fma-section-heading h2 {
            font-size: 17px;
        }

        .fma-section-heading p {
            font-size: 12px;
        }

        .fma-icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .fma-icon svg {
            width: 22px;
            height: 22px;
        }

        .fma-metrics,
        .fma-action-grid {
            grid-template-columns:
                minmax(0, 1fr);
        }

        .fma-availability-status {
            padding: 10px 0;
            border-left: 0;
        }

        .fma-metrics > form {
            grid-column: auto;
        }

        .fma-metrics > form .fma-btn {
            width: 100%;
        }

        .fma-choice-grid {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

        .fma-request-card {
            padding: 15px;
        }
    }

    @@media (max-width: 480px) {

        .fma-info-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .fma-action-footer {
            flex-direction: column;
        }

        .fma-action-footer .fma-btn {
            width: 100%;
        }

        .fma-shop-summary > .fma-btn {
            width: 100%;
        }
    }

    @@media (prefers-reduced-motion: reduce) {

        .fm-appointment-page * {
            transition: none !important;
        }
    }

</style>


<div class="page mechanic-page fm-appointment-page">

    {{-- ======================================
         MECHANIC SHOP INFORMATION
    ======================================= --}}

    <header class="fma-shop-summary">

        <div class="fma-shop-identity">

            <div class="fma-icon">

                <i data-lucide="store"></i>

            </div>

            <div>

                <span class="fma-label">
                    Mechanic shop
                </span>

                <h1>
                    {{ $profile->shop_name }}
                </h1>

            </div>

            <div class="fma-shop-separator"></div>

            <span class="fma-verified {{ $verified ? '' : 'unverified' }}">

                <i data-lucide="{{ $verified
                    ? 'badge-check'
                    : 'shield-alert' }}"></i>

                {{ $verified
                    ? 'Verified shop'
                    : 'Verification required' }}

            </span>

        </div>

        <a
            href="{{ route('mechanic.shop-profile') }}"
            class="fma-btn outline"
        >

            <i data-lucide="store"></i>

            Shop details

        </a>

    </header>


    {{-- VALIDATION ERRORS --}}

    @if($errors->any())

        <div class="fma-error" role="alert">

            @foreach($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif


    {{-- ======================================
         APPOINTMENT AVAILABILITY
    ======================================= --}}

    <section
        class="fma-section fma-availability"
        data-enabled="{{ $enabled ? '1' : '0' }}"
    >

        <div class="fma-section-header">

            <div class="fma-section-heading">

                <div class="fma-icon {{ $enabled
                    ? 'green'
                    : 'gray' }}">

                    <i data-lucide="calendar-check"></i>

                </div>

                <div>

                    <h2>Appointment availability</h2>

                    <p>
                        Manage your shop's availability
                        for scheduled vehicle repairs.
                    </p>

                </div>

            </div>

        </div>


        <div class="fma-metrics">

            {{-- AVAILABLE MECHANICS --}}

            <div class="fma-stat">

                <i data-lucide="users"></i>

                <div>

                    <span class="fma-label">
                        Available mechanics now
                    </span>

                    <strong class="fma-stat-value">

                        {{ $profile->availableMechanicCount() }}

                        <small>

                            / {{ $profile->activeMembers()->count() }}

                        </small>

                    </strong>

                </div>

            </div>


            {{-- APPOINTMENT AVAILABILITY STATUS --}}

            <div class="fma-availability-status">

                <div class="fma-status-symbol">

                    <span class="fma-status-dot"></span>

                </div>

                <div>

                    <span class="fma-label">
                        Appointment status
                    </span>

                    <strong>

                        {{ $enabled
                            ? 'Accepting appointments'
                            : 'Not accepting appointments' }}

                    </strong>

                </div>

            </div>


            {{-- ENABLE / DISABLE APPOINTMENTS --}}

            <form
                method="POST"
                action="{{ route('mechanic.appointments.settings') }}"
            >

                @csrf

                <input
                    type="hidden"
                    name="enabled"
                    value="{{ $enabled ? 0 : 1 }}"
                >

                <button
                    type="submit"
                    class="fma-btn {{ $enabled ? '' : 'green' }}"
                    @disabled(!$enabled && !$verified)
                >

                    <i data-lucide="power"></i>

                    {{ $enabled
                        ? 'Disable Appointments'
                        : 'Enable Appointments' }}

                </button>

            </form>

        </div>


        {{-- ======================================
             MANAGE APPOINTMENT SCHEDULE
        ======================================= --}}

        <details class="fma-schedule" @if($editingSchedule) open @endif>
            <summary>
                <i data-lucide="settings"></i>
                Manage Mechanic Availability
                <i data-lucide="chevron-down" class="fma-chevron"></i>
            </summary>

            <p class="fma-schedule-note">
                Set the available booking days and hours of each mechanic separately.
                Changes apply to new bookings only. Existing appointments remain unchanged.
            </p>

            @forelse($scheduleMembers as $scheduleMember)
                @php
                    $editingMember = $editingSchedule && (string) old('member_id') === (string) $scheduleMember->id;
                    $memberDays = array_map('intval', (array) ($editingMember
                        ? old('days', []) : ($scheduleMember->appointment_days ?? $defaultDays)));
                    $memberSlots = (array) ($editingMember
                        ? old('slots', []) : ($scheduleMember->appointment_slots ?? $defaultSlots));
                    $shownSlots = array_values(array_unique(array_merge($slots, array_intersect($allHours, $memberSlots))));
                    sort($shownSlots, SORT_STRING);
                    $extraSlots = array_values(array_diff($allHours, $shownSlots));
                @endphp
                <details style="border:1px solid var(--border);border-radius:12px;padding:16px;margin-top:12px;background:#fff" @if($editingMember) open @endif>
                    <summary style="cursor:pointer;font-weight:700">
                        <i data-lucide="user-round"></i>
                        <span>{{ $scheduleMember->name }}</span>
                        <span style="margin-left:auto;font-size:12px;color:{{ count($memberDays) && count($memberSlots) ? '#15803d' : '#b91c1c' }}">
                            {{ count($memberDays) && count($memberSlots) ? count($memberDays).' days / '.count($memberSlots).' hours' : 'Unavailable for booking' }}
                        </span>
                    </summary>
                    <p class="fma-schedule-note">Specialization: {{ $scheduleMember->specialization ?? 'Not specified' }}</p>
                    <form method="POST" action="{{ route('mechanic.appointments.settings') }}" class="fma-schedule-form">
                        @csrf
                        <input type="hidden" name="schedule_form" value="1">
                        <input type="hidden" name="member_id" value="{{ $scheduleMember->id }}">

                        <h3>Available Booking Days</h3>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px">
                            <button type="button" class="fma-btn secondary" data-schedule-target="days" data-schedule-value="1">Select all days</button>
                            <button type="button" class="fma-btn secondary" data-schedule-target="days" data-schedule-value="0">Clear days</button>
                        </div>
                        <div class="fma-choice-grid">
                            @foreach($days as $number => $day)
                                <label class="fma-choice">
                                    <input type="checkbox" name="days[]" value="{{ $number }}" @checked(in_array($number, $memberDays, true))>
                                    {{ $day }}
                                </label>
                            @endforeach
                        </div>

                        <h3>Available Time Slots (PHT)</h3>
                        <button type="button" class="fma-btn secondary" data-schedule-target="slots" data-schedule-value="0" style="margin-bottom:10px">Clear time slots</button>
                        <div class="fma-choice-grid">
                            @foreach($shownSlots as $slot)
                                <label class="fma-choice">
                                    <input type="checkbox" name="slots[]" value="{{ $slot }}" @checked(in_array($slot, $memberSlots, true))>
                                    {{ \Carbon\Carbon::createFromFormat('H:i', $slot)->format('h:i A') }}
                                </label>
                            @endforeach
                        </div>
                        @if(count($extraSlots))
                            <details style="margin-top:14px">
                                <summary style="cursor:pointer;font-weight:700">Add more hours</summary>
                                <div class="fma-choice-grid" style="margin-top:12px">
                                    @foreach($extraSlots as $slot)
                                        <label class="fma-choice">
                                            <input type="checkbox" name="slots[]" value="{{ $slot }}" @checked(in_array($slot, $memberSlots, true))>
                                            {{ \Carbon\Carbon::createFromFormat('H:i', $slot)->format('h:i A') }}
                                        </label>
                                    @endforeach
                                </div>
                            </details>
                        @endif
                        <p class="fma-schedule-note">Uncheck days or hours to remove availability. Clear all days or hours to pause this mechanic's new bookings. One appointment per mechanic per time slot.</p>
                        <button type="submit" class="fma-btn green"><i data-lucide="check"></i> Save {{ $scheduleMember->name }}'s Schedule</button>
                    </form>
                </details>
            @empty
                <p class="fma-schedule-note">No active mechanics. Add or activate a mechanic in Mechanic Team first.</p>
            @endforelse
        </details>

    </section>


    {{-- ======================================
         APPOINTMENT REQUEST GROUPS

         No search panel.
         No status filter dropdown.
         No Apply or Reset buttons.
         No matching results text.
         No Refresh button.
    ======================================= --}}

    @foreach($groups as $group)

        @php

            $groupRecords = $records
                ->getCollection()
                ->whereIn('status', $group['statuses']);

            $groupTotal = collect($group['statuses'])
                ->sum(
                    fn ($status) =>
                        (int) ($counts[$status] ?? 0)
                );

        @endphp

        <section class="fma-section">

            <div class="fma-section-header">

                <div class="fma-section-heading">

                    <div class="fma-icon">

                        <i data-lucide="{{ $group['icon'] }}"></i>

                    </div>

                    <div>

                        <h2>{{ $group['title'] }}</h2>

                        <p>{{ $group['description'] }}</p>

                    </div>

                </div>

                <span class="fma-request-count {{ $groupTotal > 0
                    ? 'has-requests'
                    : '' }}">

                    {{ $groupTotal }} total

                </span>

            </div>


            {{-- APPOINTMENT RECORDS ONLY --}}

            @forelse($groupRecords as $appointment)

                @php

                    $serviceLabels = array_map(
                        fn ($service) =>
                            \App\Services\ShopServiceCatalog::label(
                                $service
                            ),
                        $appointment->services ?? []
                    );

                    $serviceTitle = implode(
                        ', ',
                        $serviceLabels
                    ) ?: 'Scheduled Repair';

                    $qualifiedMembers = collect();

                    if ($appointment->status === 'pending') {

                        $qualifiedMembers = $profile
                            ->activeMembers
                            ->filter(
                                fn ($member) =>
                                    \App\Services\ShopServiceMatcher::memberIsQualified(
                                        $member,
                                        $appointment->services ?? []
                                    )
                            );
                    }

                    $automaticMemberId = $appointment->requested_mechanic_id
                        ?? $appointment->mechanic_shop_member_id;
                    $automaticMember = $qualifiedMembers->firstWhere('id', (int) $automaticMemberId);

                    $appointmentDate =
                        \Carbon\CarbonImmutable::parse(
                            $appointment->getRawOriginal(
                                'scheduled_at'
                            ),
                            'Asia/Manila'
                        );

                @endphp

                <article class="fma-request-card">

                    {{-- REQUEST HEADER --}}

                    <div class="fma-request-header">

                        <div class="fma-request-title">

                            <div class="fma-icon">

                                <i data-lucide="calendar-days"></i>

                            </div>

                            <div>

                                <h3>

                                    {{ $serviceTitle }}

                                </h3>

                                <span class="fma-reference">

                                    {{ $appointment->reference }}

                                </span>

                            </div>

                        </div>

                        <span class="fma-status {{ $appointment->status }}">

                            {{ $appointment->statusLabel() }}

                        </span>

                    </div>


                    {{-- ==================================
                         APPOINTMENT INFORMATION
                    =================================== --}}

                    <div class="fma-info-grid">

                        {{-- RIDER NAME --}}

                        <div class="fma-info-item">

                            <i data-lucide="user"></i>

                            <div>

                                <small>Rider Name</small>

                                <strong>

                                    {{ $appointment->rider?->name
                                        ?? 'Rider unavailable' }}

                                </strong>

                            </div>

                        </div>


                        {{-- VEHICLE --}}

                        <div class="fma-info-item">

                            <i data-lucide="car-front"></i>

                            <div>

                                <small>Vehicle</small>

                                <strong>

                                    {{ $appointment->vehicle
                                        ? trim(
                                            $appointment->vehicle->brand
                                            . ' '
                                            . $appointment->vehicle->model
                                            . ' '
                                            . $appointment->vehicle->year
                                        )
                                        : 'Vehicle unavailable' }}

                                </strong>

                            </div>

                        </div>


                        {{-- APPOINTMENT DATE --}}

                        <div class="fma-info-item">

                            <i data-lucide="calendar-days"></i>

                            <div>

                                <small>Appointment Date</small>

                                <strong>

                                    {{ $appointmentDate->format(
                                        'M d, Y'
                                    ) }}

                                </strong>

                            </div>

                        </div>


                        {{-- APPOINTMENT TIME --}}

                        <div class="fma-info-item">

                            <i data-lucide="clock"></i>

                            <div>

                                <small>Appointment Time</small>

                                <strong>

                                    {{ $appointmentDate->format(
                                        'h:i A'
                                    ) }}

                                    PHT

                                </strong>

                            </div>

                        </div>


                        {{-- SERVICE LOCATION --}}

                        <div class="fma-info-item">

                            <i data-lucide="store"></i>

                            <div>

                                <small>Service Location</small>

                                <strong>

                                    {{ $profile->shop_name }}

                                </strong>

                            </div>

                        </div>


                        {{-- ASSIGNED MECHANIC --}}

                        <div class="fma-info-item">

                            <i data-lucide="users"></i>

                            <div>

                                <small>Assigned Mechanic</small>

                                <strong>

                                    {{ $appointment->member?->name
                                        ?? 'Not assigned' }}

                                </strong>

                            </div>

                        </div>

                    </div>


                    @if($appointment->requested_mechanic_id)
                        <div class="fma-notes">
                            <strong>Rider's Requested Mechanic</strong>
                            {{ $appointment->requestedMechanic?->name ?? 'Mechanic unavailable' }}
                            @if($appointment->status === 'pending')
                                <p>{{ $appointment->mechanic_shop_member_id ? 'Automatically assigned. Awaiting shop confirmation.' : 'Requested mechanic will be assigned when the shop accepts.' }}</p>
                            @endif
                        </div>
                    @endif

                    {{-- PROBLEM DESCRIPTION --}}

                    @if($appointment->notes)

                        <div class="fma-notes">

                            <strong>Problem Description</strong>

                            {{ $appointment->notes }}

                        </div>

                    @endif


                    {{-- DECLINE / CANCELLATION REASON --}}

                    @if($appointment->reason)

                        <div class="fma-notes">

                            <strong>Reason</strong>

                            {{ $appointment->reason }}

                        </div>

                    @endif


                    {{-- ==================================
                         PENDING APPOINTMENT
                    =================================== --}}

                    @if($appointment->status === 'pending')

                        <div class="fma-actions">

                            @if($qualifiedMembers->isEmpty())

                                <div
                                    class="fma-notice"
                                    style="margin-bottom:15px"
                                >

                                    <i data-lucide="alert-circle"></i>

                                    No active mechanic is qualified
                                    for all selected services.

                                </div>

                            @endif

                            <div class="fma-action-grid">

                                {{-- ACCEPT APPOINTMENT --}}

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'mechanic.appointments.update',
                                        $appointment
                                    ) }}"
                                >

                                    @csrf

                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="confirm"
                                    >

                                    <div class="fma-field">

                                        <label for="mechanic-{{ $appointment->id }}">

                                            {{ $automaticMemberId ? 'Requested Mechanic (Automatic Assignment)' : 'Assign Qualified Mechanic' }}

                                        </label>

                                        @if($automaticMemberId)
                                            <input type="text"
                                                id="mechanic-{{ $appointment->id }}"
                                                value="{{ $appointment->requestedMechanic?->name ?? $appointment->member?->name ?? 'Mechanic unavailable' }}"
                                                readonly>
                                            @if(!$automaticMember)
                                                <p style="color:#b91c1c">Requested mechanic is no longer active or qualified. Decline this request.</p>
                                            @endif
                                        @else
                                        <select
                                            id="mechanic-{{ $appointment->id }}"
                                            name="member_id"
                                            required
                                            @disabled(
                                                $qualifiedMembers->isEmpty()
                                            )
                                        >

                                            <option value="">

                                                Select mechanic

                                            </option>

                                            @foreach($qualifiedMembers as $member)

                                                <option value="{{ $member->id }}"
                                                    @selected((int) $appointment->requested_mechanic_id === (int) $member->id)>

                                                    {{ $member->name }}
                                                    @if((int) $appointment->requested_mechanic_id === (int) $member->id)
                                                        (Requested by rider)
                                                    @endif

                                                </option>

                                            @endforeach

                                        </select>
                                        @endif

                                    </div>

                                    <button
                                        type="submit"
                                        class="fma-btn green"
                                        @disabled(
                                            !$verified ||
                                            ($automaticMemberId ? !$automaticMember : $qualifiedMembers->isEmpty())
                                        )
                                    >

                                        <i data-lucide="check"></i>

                                        Accept Appointment

                                    </button>

                                </form>


                                {{-- DECLINE APPOINTMENT --}}

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'mechanic.appointments.update',
                                        $appointment
                                    ) }}"
                                >

                                    @csrf

                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="decline"
                                    >

                                    <div class="fma-field">

                                        <label for="reason-{{ $appointment->id }}">

                                            Decline Reason

                                        </label>

                                        <input
                                            type="text"
                                            id="reason-{{ $appointment->id }}"
                                            name="reason"
                                            maxlength="500"
                                            placeholder="Enter decline reason"
                                            required
                                        >

                                    </div>

                                    <button
                                        type="submit"
                                        class="fma-btn"
                                    >

                                        <i data-lucide="x"></i>

                                        Decline Appointment

                                    </button>

                                </form>

                            </div>

                        </div>


                    {{-- ==================================
                         CONFIRMED AND ACTIVE APPOINTMENTS
                    =================================== --}}

                    @elseif(in_array(
                        $appointment->status,
                        [
                            'confirmed',
                            'checked_in',
                            'repairing'
                        ],
                        true
                    ))

                        @php

                            $action = match(
                                $appointment->status
                            ) {

                                'confirmed' => 'check_in',

                                'checked_in' => 'start',

                                'repairing' => 'finish',

                            };

                            $actionLabel = match($action) {

                                'check_in' => 'Confirm Arrival',

                                'start' => 'Start Repair',

                                'finish' => 'Mark Repair Finished',

                            };

                        @endphp

                        <div class="fma-actions">

                            <form
                                method="POST"
                                action="{{ route(
                                    'mechanic.appointments.update',
                                    $appointment
                                ) }}"
                            >

                                @csrf

                                @method('PATCH')

                                <input
                                    type="hidden"
                                    name="action"
                                    value="{{ $action }}"
                                >

                                <div class="fma-action-footer">

                                    <button
                                        type="submit"
                                        class="fma-btn green"
                                    >

                                        <i data-lucide="check"></i>

                                        {{ $actionLabel }}

                                    </button>

                                </div>

                            </form>


                            {{-- CANCEL CONFIRMED APPOINTMENT --}}

                            @if($appointment->status === 'confirmed')

                                <details class="fma-cancel-details">

                                    <summary>

                                        Cancel Appointment

                                    </summary>

                                    <form
                                        method="POST"
                                        action="{{ route(
                                            'mechanic.appointments.update',
                                            $appointment
                                        ) }}"
                                    >

                                        @csrf

                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="action"
                                            value="cancel"
                                        >

                                        <div class="fma-field">

                                            <label for="cancel-{{ $appointment->id }}">

                                                Cancellation Reason

                                            </label>

                                            <input
                                                id="cancel-{{ $appointment->id }}"
                                                type="text"
                                                name="reason"
                                                maxlength="500"
                                                placeholder="Enter cancellation reason"
                                                required
                                            >

                                        </div>

                                        <div class="fma-action-footer">

                                            <button
                                                type="submit"
                                                class="fma-btn"
                                            >

                                                Confirm Cancellation

                                            </button>

                                        </div>

                                    </form>

                                </details>

                            @endif

                        </div>


                    {{-- ==================================
                         WAITING FOR RIDER CONFIRMATION
                    =================================== --}}

                    @elseif(
                        $appointment->status === 'awaiting_completion'
                    )

                        <div class="fma-notice">

                            <i data-lucide="clock"></i>

                            Waiting for the rider to confirm
                            that the scheduled repair is completed.

                        </div>

                    @endif

                </article>

            @empty

                {{-- ==================================
                     EMPTY APPOINTMENT STATE
                =================================== --}}

                <div class="fma-empty">

                    <div class="fma-empty-icon">

                        <i data-lucide="{{ $group['icon'] }}"></i>

                    </div>

                    @if($groupTotal > 0)

                        <h3>
                            No appointments on this page
                        </h3>

                        <p>
                            Check the remaining pages
                            to view other appointments.
                        </p>

                    @else

                        <h3>

                            {{ $group['empty'] }}

                        </h3>

                        <p>

                            {{ $group['empty_description'] }}

                        </p>

                    @endif

                </div>

            @endforelse

        </section>

    @endforeach


    {{-- ======================================
         PAGINATION
    ======================================= --}}

    @if($records->hasPages())

        <div class="fma-pagination">

            {{ $records->links() }}

        </div>

    @endif

</div>


{{-- INITIALIZE LUCIDE ICONS --}}

<script>

document.addEventListener('click', function (event) {
    const button = event.target.closest('[data-schedule-target]');
    if (!button) return;
    const form = button.closest('.fma-schedule-form');
    if (!form) return;
    const name = button.dataset.scheduleTarget === 'days' ? 'days[]' : 'slots[]';
    form.querySelectorAll('input[type="checkbox"]').forEach(function (input) {
        if (input.name === name) input.checked = button.dataset.scheduleValue === '1';
    });
});

document.addEventListener(
    'DOMContentLoaded',
    function () {

        if (
            typeof window.lucide?.createIcons
                === 'function'
        ) {

            window.lucide.createIcons();

        }

    }
);

</script>

@endsection
