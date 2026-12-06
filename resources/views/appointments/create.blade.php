@extends('layouts.app')
@section('title', 'Book Appointment')
@section('page_title', 'Book Appointment')
@section('content')

@include('appointments.styles')

@php
    $preferredShop = $preferredShop ?? null;

    $preferredShopId = (string) (
        $preferredShopId ?? request('shop_id', '')
    );

    $selectedServices = (array) old(
        'services',
        $selected ?? []
    );

    $selectedVehicle = (string) old(
        'vehicle_id',
        request('vehicle_id', '')
    );
@endphp

<div class="apt-page apt-booking-page">

    {{-- PAGE HEADER --}}

    <header class="booking-header">

        <div class="booking-heading">

            <div class="booking-heading-icon">
                <i data-lucide="calendar-days"></i>
            </div>

            <div>
                <span class="booking-kicker">
                    FIXMOTO / SCHEDULED SERVICES
                </span>

                <h1>Book Appointment</h1>

                <p>
                    Schedule a repair at your preferred mechanic shop.
                </p>
            </div>

        </div>

        <a
            href="{{ route('rider.appointments') }}"
            class="apt-btn secondary"
        >
            <i data-lucide="arrow-left"></i>
            Back to Shops
        </a>

    </header>


    {{-- VALIDATION ERRORS --}}

    @if($errors->any())

        <div class="apt-error" role="alert">

            <i data-lucide="alert-circle"></i>

            <div>

                <strong>
                    Please review your appointment information.
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        </div>

    @endif


    {{-- PREFERRED MECHANIC SHOP --}}

    @if($preferredShop)

        <section class="booking-selected-shop">

            <div class="booking-shop-icon">
                <i data-lucide="store"></i>
            </div>

            <div class="booking-shop-info">

                <small>Selected Mechanic Shop</small>

                <h2>{{ $preferredShop->shop_name }}</h2>

                <div class="booking-shop-address">

                    <i data-lucide="map-pin"></i>

                    {{ $preferredShop->service_address
                        ?: 'Address not available' }}

                </div>

            </div>

            <div class="booking-shop-status">

                <span class="booking-verified">
                    <i data-lucide="badge-check"></i>
                    Verified Shop
                </span>

                <span class="booking-online-status
                    {{ $preferredShop->is_online
                        ? 'online'
                        : 'offline' }}">

                    {{ $preferredShop->is_online
                        ? 'Online'
                        : 'Offline' }}

                </span>

            </div>

        </section>

    @endif


    {{-- APPOINTMENT FORM --}}

    <form
        method="POST"
        action="{{ route('rider.appointments.store') }}"
        id="apt-form"
    >

        @csrf


        {{-- ======================================
             STEP 1: SELECT VEHICLE
        ======================================= --}}

        <section class="apt-card">

            <div class="booking-section-header">

                <div class="booking-section-icon">
                    <i data-lucide="car-front"></i>
                </div>

                <div>

                    <h2>1. Select Vehicle</h2>

                    <p>
                        Choose the vehicle that needs servicing.
                    </p>

                </div>

            </div>


            @if($vehicles->isEmpty())

                <div class="booking-empty">

                    <i data-lucide="car-front"></i>

                    <h3>No registered vehicles</h3>

                    <p>
                        Register a vehicle before booking an appointment.
                    </p>

                    <a
                        href="{{ route('rider.vehicles.index') }}"
                        class="apt-btn"
                    >
                        <i data-lucide="plus"></i>
                        Add Vehicle
                    </a>

                </div>

            @else

                <div class="booking-vehicle-grid">

                    @foreach($vehicles as $vehicle)

                        <label class="booking-vehicle-card">

                            <input
                                type="radio"
                                name="vehicle_id"
                                value="{{ $vehicle->id }}"
                                data-vehicle-name="{{ trim(
                                    $vehicle->brand . ' ' .
                                    $vehicle->model . ' ' .
                                    $vehicle->year
                                ) }}"
                                @checked(
                                    $selectedVehicle ===
                                    (string) $vehicle->id
                                )
                                required
                            >

                            <div class="booking-vehicle-icon">

                                <i data-lucide="car-front"></i>

                            </div>

                            <div class="booking-vehicle-details">

                                <strong>

                                    {{ $vehicle->brand }}
                                    {{ $vehicle->model }}

                                </strong>

                                <small>

                                    {{ $vehicle->year
                                        ?: 'Year not specified' }}

                                    @if($vehicle->plate_number)

                                        &middot;
                                        {{ $vehicle->plate_number }}

                                    @endif

                                </small>

                            </div>

                            <span
                                class="booking-radio-indicator"
                                aria-hidden="true"
                            ></span>

                        </label>

                    @endforeach

                </div>

            @endif

        </section>


        {{-- ======================================
             STEP 2: SELECT SERVICES
        ======================================= --}}

        <section class="apt-card">

            <div class="booking-section-header">

                <div class="booking-section-icon">
                    <i data-lucide="wrench"></i>
                </div>

                <div class="booking-section-title">

                    <h2>2. Select Services</h2>

                    <p>
                        Choose the services your vehicle needs.
                    </p>

                </div>

                <span
                    id="selected-service-count"
                    class="booking-selected-count"
                    aria-live="polite"
                >
                    0 selected
                </span>

            </div>


            <div class="booking-service-information">

                <i data-lucide="info"></i>

                <span>

                    Your selected mechanic shop must have
                    a qualified mechanic for all requested services.
                    Select up to 10 services.

                </span>

            </div>


            <div class="booking-service-grid">

                @forelse($services as $service)

                    @php

                        $serviceLabel =
                            \App\Services\ShopServiceCatalog::label(
                                $service
                            );

                        $serviceIcon = match(true) {

                            str_contains(
                                strtolower($serviceLabel),
                                'battery'
                            ) => 'battery-charging',

                            str_contains(
                                strtolower($serviceLabel),
                                'brake'
                            ) => 'circle-dot',

                            str_contains(
                                strtolower($serviceLabel),
                                'chain'
                            ) => 'link',

                            str_contains(
                                strtolower($serviceLabel),
                                'electrical'
                            ) => 'zap',

                            str_contains(
                                strtolower($serviceLabel),
                                'tire'
                            ) => 'circle-dot',

                            str_contains(
                                strtolower($serviceLabel),
                                'fuel'
                            ) => 'fuel',

                            str_contains(
                                strtolower($serviceLabel),
                                'cooling'
                            ) => 'thermometer',

                            str_contains(
                                strtolower($serviceLabel),
                                'spark'
                            ) => 'plug',

                            str_contains(
                                strtolower($serviceLabel),
                                'diagnostic'
                            ) => 'scan-line',

                            str_contains(
                                strtolower($serviceLabel),
                                'transmission'
                            ) => 'settings-2',

                            str_contains(
                                strtolower($serviceLabel),
                                'clutch'
                            ) => 'settings',

                            default => 'wrench',

                        };

                    @endphp

                    <label class="booking-service-card">

                        <div class="apt-service-icon">

                            <i data-lucide="{{ $serviceIcon }}"></i>

                        </div>

                        <span class="booking-service-name">

                            {{ $serviceLabel }}

                        </span>

                        <input
                            type="checkbox"
                            name="services[]"
                            value="{{ $service }}"
                            data-service-label="{{ $serviceLabel }}"
                            @checked(
                                in_array(
                                    $service,
                                    $selectedServices,
                                    true
                                )
                            )
                        >

                    </label>

                @empty

                    <div class="booking-empty">

                        <i data-lucide="wrench"></i>

                        <h3>No available services</h3>

                        <p>
                            Choose another mechanic shop.
                        </p>

                    </div>

                @endforelse

            </div>


            {{-- SELECTED SERVICE TAGS --}}

            <div
                id="selected-services-panel"
                class="booking-selected-services"
                hidden
            >

                <strong>Selected Services</strong>

                <div
                    id="selected-services-list"
                    class="booking-service-tags"
                ></div>

            </div>

            <div
                id="service-limit-message"
                class="booking-inline-error"
                role="status"
                hidden
            >

                You can select a maximum of 10 services.

            </div>

        </section>


        {{-- ======================================
             STEP 3: APPOINTMENT SCHEDULE
        ======================================= --}}

        <section class="apt-card">

            <div class="booking-section-header">

                <div class="booking-section-icon">
                    <i data-lucide="calendar-clock"></i>
                </div>

                <div>

                    <h2>3. Appointment Schedule</h2>

                    <p>
                        Select your preferred date and available time.
                    </p>

                </div>

            </div>


            <div class="booking-schedule-grid">

                {{-- APPOINTMENT DATE --}}

                <div class="booking-field">

                    <label for="date">

                        Preferred Date

                        <span class="booking-required">*</span>

                    </label>

                    <input
                        id="date"
                        name="date"
                        type="date"
                        min="{{ now('Asia/Manila')->toDateString() }}"
                        max="{{ now('Asia/Manila')
                            ->addDays(60)
                            ->toDateString() }}"
                        value="{{ old(
                            'date',
                            now('Asia/Manila')->toDateString()
                        ) }}"
                        required
                    >

                </div>


                {{-- CHECK AVAILABILITY BUTTON --}}

                <div class="booking-field booking-check-field">

                    <button
                        type="button"
                        class="apt-btn"
                        id="find-shops"
                    >

                        <i data-lucide="calendar-check"></i>

                        Check Availability

                    </button>

                </div>

            </div>


            {{-- AVAILABILITY MESSAGE --}}

            <div
                id="shop-message"
                class="booking-availability-message"
                role="status"
                aria-live="polite"
            >

                Select your services and preferred date,
                then check availability.

            </div>


            {{-- MECHANIC SHOP SELECTION --}}

            <div class="booking-field">

                <label for="shop">

                    Mechanic Shop

                    <span class="booking-required">*</span>

                </label>

                <select
                    name="shop_id"
                    id="shop"
                    required
                    disabled
                >

                    <option value="">
                        Select mechanic shop
                    </option>

                </select>

                <div
                    id="shop-address"
                    class="booking-address-preview"
                    hidden
                >

                    <i data-lucide="map-pin"></i>

                    <span id="shop-address-text"></span>

                </div>

            </div>


            {{-- AVAILABLE TIME SLOTS --}}

            <div class="booking-time-section">

                <label>

                    Available Time Slots

                    <span class="booking-required">*</span>

                </label>

                <p class="booking-field-description">
                    All schedules use Philippine time (PHT).
                </p>

                <input
                    type="hidden"
                    name="time"
                    id="time"
                    value=""
                >

                <div
                    id="available-time-slots"
                    class="booking-time-grid"
                >

                    <div class="booking-time-placeholder">

                        <i data-lucide="clock"></i>

                        <span>
                            Check availability to see available time slots.
                        </span>

                    </div>

                </div>

            </div>

        </section>


        {{-- ======================================
             STEP 4: ADDITIONAL INFORMATION
        ======================================= --}}

        <section class="apt-card">

            <div class="booking-section-header">

                <div class="booking-section-icon">
                    <i data-lucide="clipboard-list"></i>
                </div>

                <div>

                    <h2>4. Additional Information</h2>

                    <p>
                        Provide more details about your vehicle problem.
                    </p>

                </div>

            </div>

            <div class="booking-field">

                <label for="notes">
                    Describe the problem (optional)
                </label>

                <textarea
                    name="notes"
                    id="notes"
                    rows="4"
                    maxlength="1000"
                    placeholder="Describe the issue, unusual sounds, or other concerns..."
                >{{ old('notes') }}</textarea>

                <div class="booking-character-count">

                    <span id="notes-count">0</span>/1000 characters

                </div>

            </div>

        </section>


        {{-- ======================================
             STEP 5: APPOINTMENT REVIEW
        ======================================= --}}

        <section class="apt-card booking-review-card">

            <div class="booking-section-header">

                <div class="booking-section-icon">
                    <i data-lucide="clipboard-check"></i>
                </div>

                <div>

                    <h2>5. Review Appointment</h2>

                    <p>
                        Review your booking details before submitting.
                    </p>

                </div>

            </div>


            <div class="booking-review-grid">

                {{-- VEHICLE SUMMARY --}}

                <div class="booking-review-item">

                    <i data-lucide="car-front"></i>

                    <div>

                        <small>Selected Vehicle</small>

                        <strong id="review-vehicle">
                            Not selected
                        </strong>

                    </div>

                </div>


                {{-- SHOP SUMMARY --}}

                <div class="booking-review-item">

                    <i data-lucide="store"></i>

                    <div>

                        <small>Mechanic Shop</small>

                        <strong id="review-shop">
                            Not selected
                        </strong>

                    </div>

                </div>


                {{-- DATE SUMMARY --}}

                <div class="booking-review-item">

                    <i data-lucide="calendar-days"></i>

                    <div>

                        <small>Appointment Date</small>

                        <strong id="review-date">
                            Not selected
                        </strong>

                    </div>

                </div>


                {{-- TIME SUMMARY --}}

                <div class="booking-review-item">

                    <i data-lucide="clock"></i>

                    <div>

                        <small>Appointment Time</small>

                        <strong id="review-time">
                            Not selected
                        </strong>

                    </div>

                </div>


                {{-- SERVICES SUMMARY --}}

                <div class="booking-review-item booking-review-full">

                    <i data-lucide="wrench"></i>

                    <div>

                        <small>Requested Services</small>

                        <strong id="review-services">
                            No services selected
                        </strong>

                    </div>

                </div>

            </div>


            {{-- APPOINTMENT REMINDER --}}

            <div class="booking-reminder">

                <i data-lucide="info"></i>

                <div>

                    <strong>Appointment Confirmation</strong>

                    <p>

                        Your appointment will remain pending
                        until your selected mechanic shop confirms it.
                        Wait for confirmation before visiting the shop.

                    </p>

                </div>

            </div>


            {{-- FORM ACTIONS --}}

            <div class="booking-form-actions">

                <a
                    href="{{ route('rider.appointments') }}"
                    class="apt-btn secondary"
                >

                    Cancel Booking

                </a>

                <button
                    type="submit"
                    class="apt-btn green"
                    id="submit-apt"
                    disabled
                >

                    <i data-lucide="calendar-check"></i>

                    Send Appointment Request

                </button>

            </div>

        </section>

    </form>

</div>


{{-- ======================================
     APPOINTMENT JAVASCRIPT
======================================= --}}

<script>

(function () {

    function initializeBooking() {

        const form =
            document.getElementById('apt-form');

        if (!form || form.dataset.initialized) {
            return;
        }

        form.dataset.initialized = 'true';

        const shop =
            document.getElementById('shop');

        const time =
            document.getElementById('time');

        const date =
            document.getElementById('date');

        const message =
            document.getElementById('shop-message');

        const submit =
            document.getElementById('submit-apt');

        const findButton =
            document.getElementById('find-shops');

        const timeSlots =
            document.getElementById('available-time-slots');

        const address =
            document.getElementById('shop-address');

        const addressText =
            document.getElementById('shop-address-text');

        const selectedCount =
            document.getElementById('selected-service-count');

        const selectedPanel =
            document.getElementById('selected-services-panel');

        const selectedList =
            document.getElementById('selected-services-list');

        const limitMessage =
            document.getElementById('service-limit-message');

        const notes =
            document.getElementById('notes');

        const notesCount =
            document.getElementById('notes-count');

        const reviewVehicle =
            document.getElementById('review-vehicle');

        const reviewShop =
            document.getElementById('review-shop');

        const reviewDate =
            document.getElementById('review-date');

        const reviewTime =
            document.getElementById('review-time');

        const reviewServices =
            document.getElementById('review-services');

        const preferredShop =
            @json($preferredShopId);

        const oldShop =
            @json((string) old('shop_id', ''));

        const oldTime =
            @json((string) old('time', ''));

        const optionsUrl =
            @json(route('rider.appointments.options'));

        let shops = [];

        let serial = 0;

        let restoreOldSelection = true;


        // GET SELECTED SERVICES

        function getSelectedServices() {

            return Array.from(

                form.querySelectorAll(
                    'input[name="services[]"]:checked'
                )

            );

        }


        // FORMAT TIME

        function formatTime(value) {

            if (!value) {
                return 'Not selected';
            }

            const parts = value.split(':');

            const hour = Number(parts[0]);

            const minute = parts[1] || '00';

            const period = hour >= 12 ? 'PM' : 'AM';

            return `${hour % 12 || 12}:${minute} ${period}`;

        }


        // FORMAT DATE

        function formatDate(value) {

            if (!value) {
                return 'Not selected';
            }

            const parsed = new Date(value + 'T00:00:00');

            return parsed.toLocaleDateString(
                'en-US',
                {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                }
            );

        }


        // DISPLAY STATUS MESSAGE

        function setMessage(text, type = 'default') {

            message.textContent = text;

            message.className =
                'booking-availability-message ' + type;

        }


        // UPDATE REVIEW

        function updateReview() {

            const vehicle = form.querySelector(
                'input[name="vehicle_id"]:checked'
            );

            const services = getSelectedServices();

            const selectedShop = shops.find(
                item => String(item.id) === shop.value
            );

            reviewVehicle.textContent = vehicle

                ? vehicle.dataset.vehicleName

                : 'Not selected';

            reviewShop.textContent = selectedShop

                ? selectedShop.name

                : 'Not selected';

            reviewDate.textContent =
                formatDate(date.value);

            reviewTime.textContent =
                formatTime(time.value);

            reviewServices.textContent = services.length

                ? services.map(
                    item => item.dataset.serviceLabel
                ).join(', ')

                : 'No services selected';

            const validSlot = selectedShop

                && selectedShop.slots.includes(time.value);

            submit.disabled = !(
                vehicle
                && services.length > 0
                && services.length <= 10
                && date.value
                && date.checkValidity()
                && selectedShop
                && validSlot
            );

        }


        // UPDATE SELECTED SERVICE COUNTER

        function updateServices() {

            const services = getSelectedServices();

            selectedCount.textContent =
                `${services.length} selected`;

            selectedPanel.hidden =
                services.length === 0;

            selectedList.replaceChildren();

            services.forEach(function (service) {

                const tag = document.createElement('button');

                tag.type = 'button';

                tag.className = 'booking-service-tag';

                tag.textContent =
                    service.dataset.serviceLabel + ' ×';

                tag.setAttribute(
                    'aria-label',
                    'Remove ' + service.dataset.serviceLabel
                );

                tag.addEventListener('click', function () {

                    service.checked = false;

                    service.dispatchEvent(
                        new Event('change', { bubbles: true })
                    );

                });

                selectedList.appendChild(tag);

            });

            updateReview();

        }


        // DISPLAY EMPTY TIME SLOT PLACEHOLDER

        function showTimePlaceholder(text) {

            timeSlots.replaceChildren();

            const placeholder = document.createElement('div');

            placeholder.className =
                'booking-time-placeholder';

            placeholder.textContent = text;

            timeSlots.appendChild(placeholder);

        }


        // RESET AVAILABILITY

        function resetAvailability() {

            serial++;

            shops = [];

            shop.replaceChildren(
                new Option('Select mechanic shop', '')
            );

            shop.disabled = true;

            time.value = '';

            address.hidden = true;

            addressText.textContent = '';

            findButton.disabled = false;

            showTimePlaceholder(
                'Check availability to see available time slots.'
            );

            updateReview();

        }


        // SELECT TIME SLOT

        function selectTime(value) {

            const selectedShop = shops.find(
                item => String(item.id) === shop.value
            );

            if (
                !selectedShop ||
                !selectedShop.slots.includes(value)
            ) {
                return;
            }

            time.value = value;

            timeSlots.querySelectorAll(
                '.booking-time-btn'
            ).forEach(function (button) {

                const active =
                    button.dataset.time === value;

                button.classList.toggle(
                    'active',
                    active
                );

                button.setAttribute(
                    'aria-pressed',
                    String(active)
                );

            });

            updateReview();

        }


        // RENDER AVAILABLE TIME SLOTS

        function renderTimeSlots(selectedShop) {

            time.value = '';

            timeSlots.replaceChildren();

            if (
                !selectedShop ||
                !selectedShop.slots.length
            ) {

                showTimePlaceholder(
                    'No available time slots.'
                );

                updateReview();

                return;

            }

            selectedShop.slots.forEach(function (slot) {

                const button = document.createElement('button');

                button.type = 'button';

                button.className = 'booking-time-btn';

                button.dataset.time = slot;

                button.textContent = formatTime(slot);

                button.setAttribute(
                    'aria-pressed',
                    'false'
                );

                button.addEventListener(
                    'click',
                    function () {

                        selectTime(slot);

                    }
                );

                timeSlots.appendChild(button);

            });

            updateReview();

        }


        // SERVICE CHECKBOX EVENTS

        form.querySelectorAll(
            'input[name="services[]"]'
        ).forEach(function (checkbox) {

            checkbox.addEventListener('change', function () {

                if (getSelectedServices().length > 10) {

                    checkbox.checked = false;

                    limitMessage.hidden = false;

                    updateServices();

                    return;

                }

                limitMessage.hidden = true;

                restoreOldSelection = false;

                resetAvailability();

                updateServices();

                setMessage(
                    'Services changed. Please check availability again.'
                );

            });

        });


        // VEHICLE SELECTION EVENTS

        form.querySelectorAll(
            'input[name="vehicle_id"]'
        ).forEach(function (radio) {

            radio.addEventListener(
                'change',
                updateReview
            );

        });


        // DATE CHANGE EVENT

        date.addEventListener('change', function () {

            restoreOldSelection = false;

            resetAvailability();

            setMessage(
                'Appointment date changed. Please check availability again.'
            );

            updateReview();

        });


        // FIND AVAILABLE SHOPS

        async function findAvailableShops() {

            resetAvailability();

            const currentRun = serial;

            const services = getSelectedServices();

            const vehicle = form.querySelector(
                'input[name="vehicle_id"]:checked'
            );

            if (!vehicle) {

                setMessage(
                    'Please select your registered vehicle first.',
                    'error'
                );

                return;

            }

            if (
                services.length === 0 ||
                services.length > 10
            ) {

                setMessage(
                    'Please select 1 to 10 services.',
                    'error'
                );

                return;

            }

            if (!date.value || !date.checkValidity()) {

                setMessage(
                    'Please select a valid appointment date.',
                    'error'
                );

                return;

            }

            const url = new URL(
                optionsUrl,
                window.location.href
            );

            url.searchParams.set(
                'date',
                date.value
            );

            services.forEach(function (service) {

                url.searchParams.append(
                    'services[]',
                    service.value
                );

            });

            // RETAIN THE PREFERRED SHOP

            if (preferredShop) {

                url.searchParams.set(
                    'shop_id',
                    preferredShop
                );

            }

            findButton.disabled = true;

            setMessage(
                'Checking available appointment schedules...',
                'loading'
            );

            try {

                const response = await fetch(url, {

                    headers: {
                        'Accept': 'application/json'
                    },

                    credentials: 'same-origin'

                });

                const result = await response.json();

                if (!response.ok) {

                    throw new Error(
                        result.message ||
                        'Unable to check availability.'
                    );

                }

                if (currentRun !== serial) {

                    return;

                }

                if (!Array.isArray(result)) {

                    throw new Error(
                        'Invalid availability response.'
                    );

                }

                shops = result;

                shops.forEach(function (item) {

                    const statusLabel =
                        typeof item.is_online === 'boolean'

                        ? (item.is_online
                            ? ' - Online'
                            : ' - Offline')

                        : '';

                    shop.add(

                        new Option(
                            item.name + statusLabel,
                            item.id
                        )

                    );

                });

                shop.disabled = shops.length === 0;

                if (!shops.length) {

                    setMessage(

                        preferredShop

                        ? 'Your selected shop has no available schedule for these services. Try another date or service.'

                        : 'No qualified mechanic shop is available. Try another date or service.',

                        'error'

                    );

                    return;

                }

                setMessage(
                    `${shops.length} eligible mechanic shop(s) found.`,
                    'success'
                );


                // SELECT PREFERRED SHOP AUTOMATICALLY

                const targetShop = preferredShop
                    || (restoreOldSelection ? oldShop : '');

                if (

                    targetShop

                    && shops.some(
                        item => String(item.id) === targetShop
                    )

                ) {

                    shop.value = targetShop;

                    shop.dispatchEvent(
                        new Event('change')
                    );

                } else if (shops.length === 1) {

                    shop.value = String(shops[0].id);

                    shop.dispatchEvent(
                        new Event('change')
                    );

                }


                // RESTORE OLD TIME AFTER VALIDATION ERROR

                if (restoreOldSelection && oldTime) {

                    selectTime(oldTime);

                }

                restoreOldSelection = false;

            } catch (error) {

                if (currentRun === serial) {

                    setMessage(
                        error.message ||
                        'Unable to load schedules. Please try again.',
                        'error'
                    );

                }

            } finally {

                if (currentRun === serial) {

                    findButton.disabled = false;

                    updateReview();

                }

            }

        }


        // CHECK AVAILABILITY BUTTON

        findButton.addEventListener(
            'click',
            findAvailableShops
        );


        // MECHANIC SHOP CHANGE

        shop.addEventListener('change', function () {

            const selectedShop = shops.find(
                item => String(item.id) === shop.value
            );

            addressText.textContent =
                selectedShop?.address || '';

            address.hidden =
                !selectedShop?.address;

            renderTimeSlots(selectedShop);

            updateReview();

        });


        // DESCRIPTION CHARACTER COUNTER

        function updateNotesCount() {

            notesCount.textContent = notes.value.length;

        }

        notes.addEventListener(
            'input',
            updateNotesCount
        );


        // FINAL FORM VALIDATION

        form.addEventListener('submit', function (event) {

            updateReview();

            if (submit.disabled || !form.checkValidity()) {

                event.preventDefault();

                setMessage(
                    'Please complete all required appointment information.',
                    'error'
                );

                form.reportValidity();

                return;

            }

            submit.disabled = true;

            submit.textContent =
                'Sending appointment request...';

        });


        // RESTORE SUBMIT BUTTON AFTER BROWSER BACK

        window.addEventListener('pageshow', function () {

            submit.innerHTML =
                '<i data-lucide="calendar-check"></i> Send Appointment Request';

            updateReview();

            if (
                typeof window.lucide?.createIcons === 'function'
            ) {

                window.lucide.createIcons();

            }

        });


        // INITIALIZE FORM

        updateNotesCount();

        updateServices();

        updateReview();

        if (
            typeof window.lucide?.createIcons === 'function'
        ) {

            window.lucide.createIcons();

        }

        // RESTORE BOOKING AFTER VALIDATION ERROR

        if (
            getSelectedServices().length > 0
            && date.value
            && form.querySelector(
                'input[name="vehicle_id"]:checked'
            )
        ) {

            findAvailableShops();

        }

    }


    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeBooking
        );

    } else {

        initializeBooking();

    }

})();

</script>

@endsection
