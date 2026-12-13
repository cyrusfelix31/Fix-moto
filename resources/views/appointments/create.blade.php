@extends('layouts.app')
@section('title', 'Book Appointment')
@section('page_title', 'Book Appointment')
@section('content')

@include('appointments.styles')

{{-- BEGIN APPOINTMENT SERVICE DESCRIPTION CSS --}}

<style>

.apt-page label.booking-service-card {

    height: auto !important;
    min-height: 126px !important;

    display: flex !important;
    align-items: center !important;

    gap: 13px !important;
    padding: 16px !important;

}

.apt-page .booking-service-name {

    display: flex !important;
    flex-direction: column;

    flex: 1 !important;
    min-width: 0 !important;

    gap: 7px;
    text-align: left !important;

}

.fm-booking-service-title {

    display: block;

    font-size: 14px;
    font-weight: 750;
    line-height: 1.45;

    color: #171717;

    overflow-wrap: anywhere;

}

.fm-booking-service-symptoms {

    display: flex;
    flex-direction: column;

    gap: 4px;

    margin: 0;
    padding: 0;

    font-size: 12px;
    font-weight: 400;
    line-height: 1.5;

    color: #64748b;

    text-transform: none;
    letter-spacing: normal;

}

.fm-booking-service-symptom {

    display: block;
    position: relative;

    padding-left: 13px;

    font-size: inherit;
    font-weight: 400;
    line-height: inherit;

    white-space: normal;
    overflow-wrap: anywhere;

}

.fm-booking-service-symptom::before {

    content: "";

    position: absolute;

    left: 2px;
    top: 7px;

    width: 4px;
    height: 4px;

    border-radius: 50%;
    background: #64748b;

}

.booking-service-card .apt-service-icon {

    flex-shrink: 0;

}

.booking-service-card input[type="checkbox"] {

    flex-shrink: 0 !important;

}

.booking-service-card:has(input:checked)
.fm-booking-service-title {

    color: #b90000;

}

.booking-service-card:has(input:checked)
.fm-booking-service-symptoms {

    color: #475569;

}

.booking-service-card:has(input:checked)
.fm-booking-service-symptom::before {

    background: #dc0000;

}

@@media (max-width: 768px) {

    .apt-page label.booking-service-card {

        min-height: 118px !important;
        padding: 13px !important;
        gap: 10px !important;

    }

    .fm-booking-service-title {

        font-size: 14px;

    }

    .fm-booking-service-symptoms {

        font-size: 12px;

    }

}

</style>

{{-- END APPOINTMENT SERVICE DESCRIPTION CSS --}}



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

        <input type="hidden" name="shop_id" id="shop" value="{{ $preferredShopId }}">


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

                        
{{-- BEGIN APPOINTMENT SERVICE DESCRIPTIONS --}}

@php

    $serviceSymptoms = match(
        mb_strtolower(trim($serviceLabel))
    ) {

        'battery repair' => [
            'Weak battery',
            'Vehicle is slow to start',
            'Loose battery connection',
        ],

        'brake repair' => [
            'Brakes feel weak',
            'Brakes make strange noises',
            'Vehicle is hard to stop',
        ],

        'chain repair and adjustment' => [
            'Loose motorcycle chain',
            'Chain makes strange noises',
            'Chain keeps falling off',
        ],

        'electrical repair' => [
            'Lights are not working',
            'Horn is not working',
            'Dashboard has no power',
        ],

        'engine repair' => [
            'Engine keeps stopping',
            'Engine makes strange noises',
            'Vehicle loses power',
        ],

        'flat tire repair' => [
            'Flat tire',
            'Tire keeps losing air',
            'Nail or hole in the tire',
        ],

        'battery replacement' => [
            'Battery no longer holds a charge',
            'Old or damaged battery',
        ],

        'tire replacement' => [
            'Tire is badly worn',
            'Tire has cracks or damage',
            'Tire cannot be repaired',
        ],

        'fuel system repair' => [
            'Engine is hard to start',
            'Engine keeps stopping',
            'Vehicle loses power',
        ],

        'cooling system repair' => [
            'Engine gets too hot',
            'Coolant is leaking',
            'Temperature warning light is on',
        ],

        'clutch repair' => [
            'Hard to change gears',
            'Clutch feels loose or stiff',
            'Vehicle struggles to speed up',
        ],

        'transmission repair' => [
            'Hard to change gears',
            'Gears keep slipping',
            'Noise when changing gears',
        ],

        'spark plug replacement' => [
            'Engine is hard to start',
            'Vehicle jerks while running',
            'Engine runs unevenly',
        ],

        'vehicle diagnostics' => [
            'Not sure what is wrong',
            'Strange noises or shaking',
            'Warning light is on',
        ],

        'change oil',
        'oil change',
        'engine oil change' => [
            'Regular oil change is due',
            'Oil change reminder is on',
            'Scheduled vehicle maintenance',
        ],

        'general mechanical repair' => [
            'Vehicle makes unusual noises',
            'Some vehicle parts are not working',
            'Other mechanical problems',
        ],

        default => [
            'Ask the mechanic shop about this service.',
        ],

    };

@endphp

<span class="booking-service-name">

    <span class="fm-booking-service-title">

        {{ $serviceLabel }}

    </span>

    <span
        class="fm-booking-service-symptoms"
        role="list"
    >

        @foreach($serviceSymptoms as $symptom)

            <span
                class="fm-booking-service-symptom"
                role="listitem"
            >

                {{ $symptom }}

            </span>

        @endforeach

    </span>

</span>

{{-- END APPOINTMENT SERVICE DESCRIPTIONS --}}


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


        {{-- STEP 3: PREFERRED MECHANIC --}}
        <section class="apt-card">
            <div class="booking-section-header">
                <div class="booking-section-icon"><i data-lucide="user-round"></i></div>
                <div>
                    <h2>3. Select Mechanic</h2>
                    <p>Choose a mechanic qualified for all selected services. Your selected mechanic is assigned automatically when you book.</p>
                </div>
            </div>
            <div class="booking-field">
                <label for="requested-mechanic">Preferred Mechanic <span class="booking-required">*</span></label>
                <select id="requested-mechanic" name="requested_mechanic_id" required disabled>
                    <option value="">Select a qualified mechanic</option>
                </select>
                <p id="mechanic-message" class="booking-field-description" aria-live="polite">Select your required services first.</p>
            </div>
        </section>

        {{-- ======================================
             STEP 4: APPOINTMENT SCHEDULE
        ======================================= --}}

        <section class="apt-card">

            <div class="booking-section-header">

                <div class="booking-section-icon">
                    <i data-lucide="calendar-clock"></i>
                </div>

                <div>

                    <h2>4. Appointment Schedule</h2>

                    <p>
                        Select a date and an available time for your chosen mechanic.
                    </p>

                </div>

            </div>


            <div class="booking-schedule-grid" style="grid-template-columns: minmax(0, 1fr);">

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
                        required disabled
                    >

                </div>
            </div>


            {{-- AVAILABILITY MESSAGE --}}

            <div
                id="shop-message"
                class="booking-availability-message"
                role="status"
                aria-live="polite"
            >

                Select a qualified mechanic first.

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
                            Select a mechanic and date to see available time slots.
                        </span>

                    </div>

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


                <div class="booking-review-item">
                    <i data-lucide="user-round"></i>
                    <div><small>Requested Mechanic</small><strong id="review-mechanic">Not selected</strong></div>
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

        const mechanic = document.getElementById('requested-mechanic');
        const mechanicMessage = document.getElementById('mechanic-message');
        const reviewMechanic = document.getElementById('review-mechanic');
        const oldMechanic = @json((string) old('requested_mechanic_id', ''));

        const timeSlots =
            document.getElementById('available-time-slots');


        const selectedCount =
            document.getElementById('selected-service-count');

        const selectedPanel =
            document.getElementById('selected-services-panel');

        const selectedList =
            document.getElementById('selected-services-list');

        const limitMessage =
            document.getElementById('service-limit-message');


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


        const oldTime =
            @json((string) old('time', ''));

        const optionsUrl =
            @json(route('rider.appointments.options'));

        let shops = [];

        let serial = 0;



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

            const eligible = selectedShop?.mechanics_by_slot?.[time.value] || [];
            const validMechanic = !!mechanic.value && eligible.some(m => String(m.id) === mechanic.value);
            reviewMechanic.textContent = mechanic.value ? mechanic.selectedOptions[0]?.textContent : 'Not selected';

            submit.disabled = !(
                validMechanic
                && eligible.length > 0
                && vehicle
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


        function currentShop() {
            return shops.find(item => String(item.id) === shop.value);
        }

        function renderTimeSlots(selectedShop) {
            time.value = '';
            timeSlots.replaceChildren();
            const slots = (selectedShop?.slots || []).filter(slot =>
                (selectedShop.mechanics_by_slot?.[slot] || []).some(member =>
                    String(member.id) === mechanic.value));

            if (!slots.length) {
                showTimePlaceholder('No available time slots for this mechanic on this date.');
                setMessage('No available schedule. Choose another date or mechanic.', 'error');
            } else {
                slots.forEach(slot => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'booking-time-btn';
                    button.dataset.time = slot;
                    button.textContent = formatTime(slot);
                    button.setAttribute('aria-pressed', 'false');
                    button.addEventListener('click', () => selectTime(slot));
                    timeSlots.appendChild(button);
                });
                setMessage(`${slots.length} available time slot(s) for your selected mechanic.`, 'success');
            }
            updateReview();
        }

        function selectTime(value) {
            const eligible = currentShop()?.mechanics_by_slot?.[value] || [];
            if (!mechanic.value || !eligible.some(m => String(m.id) === mechanic.value)) return;
            time.value = value;
            timeSlots.querySelectorAll('.booking-time-btn').forEach(button => {
                const active = button.dataset.time === value;
                button.classList.toggle('active', active);
                button.setAttribute('aria-pressed', String(active));
            });
            updateReview();
        }

        async function findAvailableShops({ preserveMechanic = false, restore = false } = {}) {
            const wanted = restore ? oldMechanic : (preserveMechanic ? mechanic.value : '');
            const currentRun = ++serial;
            const services = getSelectedServices();
            shops = [];
            time.value = '';
            date.disabled = true;
            mechanic.disabled = true;
            mechanic.replaceChildren(new Option('Select a qualified mechanic', ''));
            showTimePlaceholder('Select a mechanic and date to see available time slots.');
            updateReview();

            if (!services.length || services.length > 10) {
                mechanicMessage.textContent = 'Select 1 to 10 required services first.';
                setMessage('Select your services and a qualified mechanic first.');
                return;
            }

            mechanicMessage.textContent = 'Loading qualified mechanics...';
            setMessage('Checking qualified mechanics and available schedules...', 'loading');
            const url = new URL(optionsUrl, window.location.href);
            url.searchParams.set('shop_id', preferredShop);
            if (date.value && date.value >= date.min && date.value <= date.max) url.searchParams.set('date', date.value);
            services.forEach(service => url.searchParams.append('services[]', service.value));

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                    cache: 'no-store'
                });
                const result = await response.json();
                if (currentRun !== serial) return;
                if (!response.ok || !Array.isArray(result)) throw new Error(result.message || 'Unable to load availability.');
                shops = result.filter(item => String(item.id) === String(preferredShop));
                const selectedShop = currentShop();
                const members = selectedShop?.mechanics || [];
                members.forEach(member => mechanic.add(new Option(
                    member.name + (member.specialization ? ' — ' + member.specialization : ''), member.id)));
                mechanic.disabled = !members.length;
                mechanicMessage.textContent = members.length
                    ? `${members.length} qualified mechanic(s) found. Choose your mechanic.`
                    : 'No qualified mechanic is available at this shop.';
                if (wanted && members.some(m => String(m.id) === wanted)) mechanic.value = wanted;
                date.disabled = !mechanic.value;
                if (mechanic.value && date.value && date.checkValidity()) {
                    renderTimeSlots(selectedShop);
                    if (restore && oldTime) selectTime(oldTime);
                } else {
                    setMessage(members.length ? 'Select a qualified mechanic first.' : 'No qualified mechanic found or the shop is offline.', members.length ? 'default' : 'error');
                }
            } catch (error) {
                if (currentRun !== serial) return;
                mechanicMessage.textContent = 'Unable to load qualified mechanics.';
                setMessage(error.message || 'Unable to load availability.', 'error');
            } finally {
                if (currentRun === serial) updateReview();
            }
        }

        form.querySelectorAll('input[name="services[]"]').forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                if (getSelectedServices().length > 10) {
                    checkbox.checked = false;
                    limitMessage.hidden = false;
                    updateServices();
                    return;
                }
                limitMessage.hidden = true;
                updateServices();
                findAvailableShops();
            });
        });
        form.querySelectorAll('input[name="vehicle_id"]').forEach(radio => radio.addEventListener('change', updateReview));
        mechanic.addEventListener('change', () => {
            time.value = '';
            date.disabled = !mechanic.value;
            if (mechanic.value) {
                findAvailableShops({ preserveMechanic: true });
            } else {
                showTimePlaceholder('Select a mechanic first.');
                setMessage('Select a qualified mechanic first.');
                updateReview();
            }
        });
        date.addEventListener('change', () => findAvailableShops({ preserveMechanic: true }));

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

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) findAvailableShops({ preserveMechanic: true });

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
        ) {

            findAvailableShops({ restore: true });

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
