@extends('layouts.app')
@section('title', 'Appointments')
@section('page_title', 'Appointments')
@section('content')





<style>

    .appointment-directory-page {
        width: 100%;
        max-width: 1500px;
        min-width: 0;
        padding: 26px 30px;
        margin: 0 auto;
        box-sizing: border-box;
    }

    .appointment-directory-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 23px;
    }

    .appointment-directory-kicker {
        display: block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.4px;
        color: #c90000;
        margin-bottom: 7px;
    }

    .appointment-directory-heading h1 {
        font-size: 29px;
        font-weight: 800;
        line-height: 1.3;
        color: #171717;
        margin: 0 0 8px;
    }

    .appointment-directory-heading p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .appointment-directory-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 53px;
        height: 53px;
        flex: 0 0 53px;
        background: #fce8e8;
        color: #c90000;
        border-radius: 13px;
    }

    .appointment-directory-heading-icon svg {
        width: 26px;
        height: 26px;
    }

    .directory-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
        border-radius: 9px;
        font-size: 13px;
    }

    .directory-alert svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    @@media (max-width: 768px) {

        .appointment-directory-page {
            padding: 18px 15px;
        }

        .appointment-directory-heading h1 {
            font-size: 24px;
        }

        .appointment-directory-heading p {
            font-size: 13px;
        }

    }

    @@media (max-width: 480px) {

        .appointment-directory-heading-icon {
            display: none;
        }

        .appointment-directory-heading {
            margin-bottom: 18px;
        }

    }

</style>

<div class="appointment-directory-page">

    {{-- PAGE HEADING --}}

    <header class="appointment-directory-heading">

        <div>

            <span class="appointment-directory-kicker">
                FIXMOTO / SCHEDULED SERVICES
            </span>

            <h1>Book an Appointment</h1>

            <p>
                Select your required services and find a qualified mechanic shop.
            </p>

        </div>

        <div class="appointment-directory-heading-icon">

            <i data-lucide="calendar-days"></i>

        </div>

    </header>

    {{-- VALIDATION ERROR --}}

    @if($errors->any())

        <div class="directory-alert" role="alert">

            <i data-lucide="alert-circle"></i>

            <span>
                {{ $errors->first() }}
            </span>

        </div>

    @endif

    {{-- MECHANIC SHOP DIRECTORY --}}

    
{{-- BEGIN FM_SERVICE_FIRST_APPOINTMENTS --}}

<style>

    .fm-appointment-flow {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 22px;
    }

    .fm-appointment-step {
        padding: 13px 10px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-align: center;
    }

    .fm-appointment-step.current {
        color: #c50912;
        border-color: #c50912;
        background: #fff5f5;
    }

    .fm-appointment-step.completed {
        color: #15803d;
        border-color: #bbf7d0;
        background: #f0fdf4;
    }

    .fm-service-panel {
        padding: 24px;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        background: #ffffff;
        margin-bottom: 20px;
    }

    .fm-service-panel h2 {
        margin: 0 0 7px;
        font-size: 20px;
        font-weight: 800;
        color: #171717;
    }

    .fm-service-panel p {
        margin: 0;
        color: #64748b;
        line-height: 1.6;
        font-size: 13px;
    }

    .fm-service-search {
        position: relative;
        margin: 20px 0;
    }

    .fm-service-search input {
        width: 100%;
        height: 47px;
        padding: 0 15px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        color: #171717;
        font-size: 14px;
        outline: none;
        background: #ffffff;
    }

    .fm-service-search input:focus {
        border-color: #c50912;
        box-shadow: 0 0 0 3px #fff1f2;
    }

    .fm-service-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        max-height: 540px;
        overflow-y: auto;
        padding: 2px;
    }

    .fm-appointment-service {
        position: relative;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px;
        min-width: 0;
        min-height: 65px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #ffffff;
        cursor: pointer;
        transition: background .15s ease,
                    border-color .15s ease;
    }

    .fm-appointment-service:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .fm-appointment-service:has(input:checked) {
        background: #fff5f5;
        border-color: #c50912;
    }

    .fm-appointment-service[hidden] {
        display: none !important;
    }

    .fm-service-icon {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        background: #f3f4f6;
        color: #64748b;
        border-radius: 8px;
    }

    .fm-service-icon svg {
        width: 19px;
        height: 19px;
    }

    .fm-appointment-service:has(input:checked)
    .fm-service-icon {
        color: #c50912;
        background: #fee2e2;
    }

    .fm-service-name {
        flex: 1;
        min-width: 0;
        font-size: 13px;
        font-weight: 650;
        color: #171717;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .fm-appointment-service input {
        width: 19px;
        height: 19px;
        flex-shrink: 0;
        accent-color: #c50912;
        cursor: pointer;
    }

    .fm-selected-preview {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin: 15px 0;
    }

    .fm-service-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border: 1px solid #fecdd3;
        border-radius: 7px;
        background: #fff1f2;
        color: #991b1b;
        font-size: 12px;
        font-weight: 600;
    }

    .fm-service-chip svg {
        width: 15px;
        height: 15px;
    }

    .fm-appointment-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        padding-top: 20px;
        margin-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .fm-service-counter {
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }

    .fm-find-shop-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 20px;
        border: 0;
        border-radius: 9px;
        background: #c50912;
        color: #ffffff;
        font-size: 13px;
        font-weight: 750;
        cursor: pointer;
    }

    .fm-find-shop-btn:hover {
        background: #a50710;
    }

    .fm-find-shop-btn:disabled {
        background: #d1d5db;
        color: #ffffff;
        cursor: not-allowed;
    }

    .fm-find-shop-btn svg {
        width: 18px;
        height: 18px;
    }

    .fm-service-summary-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .fm-change-service-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border: 1px solid #d1d5db;
        padding: 10px 13px;
        background: #ffffff;
        color: #c50912;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .fm-change-service-btn svg {
        width: 16px;
        height: 16px;
    }

    .fm-match-info {
        color: #15803d !important;
        font-weight: 650;
    }

    .fm-no-matching-shops {
        padding: 36px 22px;
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        background: #ffffff;
        text-align: center;
    }

    .fm-no-matching-shops > svg {
        width: 35px;
        height: 35px;
        color: #94a3b8;
        margin: 0 auto 14px;
    }

    .fm-no-matching-shops h3 {
        font-size: 17px;
        font-weight: 750;
        margin: 0 0 8px;
        color: #171717;
    }

    .fm-no-matching-shops p {
        font-size: 13px;
        color: #64748b;
        line-height: 1.7;
    }

    .fm-service-search-empty {
        padding: 22px;
        text-align: center;
        font-size: 13px;
        color: #64748b;
    }

    .fm-service-search-empty[hidden] {
        display: none !important;
    }

    @@media (max-width: 760px) {

        .fm-service-panel {
            padding: 16px;
        }

        .fm-service-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .fm-appointment-flow {
            gap: 6px;
        }

        .fm-appointment-step {
            padding: 10px 5px;
            font-size: 11px;
        }

        .fm-find-shop-btn {
            width: 100%;
        }

        .fm-appointment-footer {
            justify-content: center;
        }
    }

</style>

{{-- APPOINTMENT PROGRESS --}}

<div class="fm-appointment-flow">

    <div class="fm-appointment-step {{ $showMatchingShops ? 'completed' : 'current' }}">
        1. Select Services
    </div>

    <div class="fm-appointment-step {{ $showMatchingShops ? 'current' : '' }}">
        2. Mechanic Shop
    </div>

    <div class="fm-appointment-step">
        3. Book Appointment
    </div>

</div>

@if(!$showMatchingShops)

    {{-- STEP 1: SELECT SERVICES FIRST --}}

    <section class="fm-service-panel">

        <h2>Select Required Services</h2>

        <p>
            Choose the repair or maintenance services
            your vehicle needs.
        </p>

        <form
            method="GET"
            action="{{ route('rider.appointments') }}"
            id="fm-appointment-service-form"
        >

            @if(request('vehicle_id'))

                <input
                    type="hidden"
                    name="vehicle_id"
                    value="{{ request('vehicle_id') }}"
                >

            @endif

            <div class="fm-service-search">

                <input
                    type="search"
                    id="fm-appointment-service-search"
                    placeholder="Search services, e.g. oil change, brakes..."
                    aria-label="Search appointment services"
                    autocomplete="off"
                >

            </div>

            <div class="fm-service-grid">

                @foreach($appointmentOptions as $service)

                    @php

                        $label =
                            \App\Services\ShopServiceCatalog::label(
                                $service
                            );

                        $icon =
                            \App\Services\ShopServiceCatalog::icon(
                                $service
                            );

                    @endphp

                    <label
                        class="fm-appointment-service"
                        data-search="{{ strtolower($label) }}"
                    >

                        <span class="fm-service-icon">

                            <i data-lucide="{{ $icon }}"></i>

                        </span>

                        <span class="fm-service-name">

                            {{ $label }}

                        </span>

                        <input
                            type="checkbox"
                            name="services[]"
                            value="{{ $service }}"
                            data-label="{{ $label }}"
                            @checked(in_array(
                                $service,
                                $selectedAppointmentServices,
                                true
                            ))
                        >

                    </label>

                @endforeach

            </div>

            <div
                id="fm-service-search-empty"
                class="fm-service-search-empty"
                role="status"
                hidden
            >

                No services match your search.

            </div>

            <div
                id="fm-selected-service-preview"
                class="fm-selected-preview"
            ></div>

            <div class="fm-appointment-footer">

                <span
                    id="fm-appointment-service-count"
                    class="fm-service-counter"
                    aria-live="polite"
                >

                    0 of 10 services selected

                </span>

                <button
                    type="submit"
                    id="fm-find-shop-button"
                    class="fm-find-shop-btn"
                    disabled
                >

                    Find Matching Mechanic Shops

                    <i data-lucide="arrow-right"></i>

                </button>

            </div>

        </form>

    </section>

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const form = document.getElementById(
                'fm-appointment-service-form'
            );

            if (!form) return;

            const search = document.getElementById(
                'fm-appointment-service-search'
            );

            const count = document.getElementById(
                'fm-appointment-service-count'
            );

            const button = document.getElementById(
                'fm-find-shop-button'
            );

            const preview = document.getElementById(
                'fm-selected-service-preview'
            );

            const empty = document.getElementById(
                'fm-service-search-empty'
            );

            const checkboxes = Array.from(
                form.querySelectorAll(
                    'input[name="services[]"]'
                )
            );

            const cards = Array.from(
                form.querySelectorAll(
                    '.fm-appointment-service'
                )
            );

            function updateSelection() {

                const selected = checkboxes.filter(
                    input => input.checked
                );

                count.textContent =
                    `${selected.length} of 10 services selected`;

                button.disabled =
                    selected.length === 0 ||
                    selected.length > 10;

                checkboxes.forEach(input => {

                    input.disabled =
                        !input.checked &&
                        selected.length >= 10;

                });

                preview.replaceChildren();

                selected.forEach(input => {

                    const chip = document.createElement('span');

                    chip.className = 'fm-service-chip';

                    chip.textContent =
                        input.dataset.label || input.value;

                    preview.appendChild(chip);

                });

            }

            search.addEventListener('input', function () {

                const query = this.value
                    .trim()
                    .toLowerCase();

                let visible = 0;

                cards.forEach(card => {

                    const matches =
                        card.dataset.search.includes(query);

                    card.hidden = !matches;

                    if (matches) visible++;

                });

                empty.hidden = visible !== 0;

            });

            checkboxes.forEach(input => {

                input.addEventListener(
                    'change',
                    updateSelection
                );

            });

            form.addEventListener('submit', function (event) {

                const total = checkboxes.filter(
                    input => input.checked
                ).length;

                if (total < 1 || total > 10) {

                    event.preventDefault();

                    updateSelection();

                }

            });

            updateSelection();

        });

    </script>

@else

    {{-- STEP 2: SHOW MATCHING SHOPS ONLY --}}

    <section class="fm-service-panel">

        <div class="fm-service-summary-heading">

            <div>

                <h2>Matching Mechanic Shops</h2>

                <p>
                    Shops must offer all your selected services.
                </p>

            </div>

            <a
                class="fm-change-service-btn"
                href="{{ route('rider.appointments', array_filter([
                    'services' => $selectedAppointmentServices,
                    'vehicle_id' => request('vehicle_id'),
                    'edit_services' => 1,
                ])) }}"
            >

                <i data-lucide="pencil"></i>

                Change Services

            </a>

        </div>

        <div class="fm-selected-preview">

            @foreach($selectedAppointmentServices as $service)

                <span class="fm-service-chip">

                    <i data-lucide="check"></i>

                    {{ \App\Services\ShopServiceCatalog::label($service) }}

                </span>

            @endforeach

        </div>

        @if($totalShops > 0)

            <p class="fm-match-info">

                {{ $totalShops }}
                {{ $totalShops === 1 ? 'shop matches' : 'shops match' }}
                all selected services.

            </p>

        @endif

    </section>

    @if($totalShops > 0)

        {{-- RETAIN EXISTING SHOP DIRECTORY AND FILTERS --}}

        @include('appointments.shops')

    @else

        <div class="fm-no-matching-shops">

            <i data-lucide="search-x"></i>

            <h3>No Matching Mechanic Shops</h3>

            <p>
                No verified mechanic shop currently has
                all your selected services and a qualified mechanic.
                Try changing your service selection.
            </p>

            <a
                class="fm-change-service-btn"
                style="margin-top:14px;"
                href="{{ route('rider.appointments', array_filter([
                    'services' => $selectedAppointmentServices,
                    'vehicle_id' => request('vehicle_id'),
                    'edit_services' => 1,
                ])) }}"
            >

                Change Selected Services

            </a>

        </div>

    @endif

@endif

{{-- END FM_SERVICE_FIRST_APPOINTMENTS --}}


</div>

@endsection
