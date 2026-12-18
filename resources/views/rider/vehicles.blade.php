@extends('layouts.app')

@section('title', 'My Vehicles')

@section('page_title', 'My Vehicles')

@section('content')

{{-- FM_VEHICLE_HISTORY_UPDATE --}}

@php
    $fmVehicleAdding =
        request()->boolean('add') ||
        $errors->any() ||
        session()->hasOldInput('vehicle_category');
@endphp

<style>

.fm-vehicle-page-heading {
    flex-wrap: wrap;
}

.fm-vh-top-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
}

.fm-vh-top-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 44px;
    padding: 11px 18px;
    border-radius: 9px;
    background: #d60918;
    color: #ffffff !important;
    text-decoration: none !important;
    font-size: 13px;
    font-weight: 700;
}

.fm-vh-top-btn:hover {
    background: #ae0710;
}

.fm-vh-top-btn.back {
    background: #ffffff;
    color: #334155 !important;
    border: 1px solid #e5e7eb;
}

.fm-vh-top-btn svg {
    width: 18px;
    height: 18px;
}

.fm-vehicles-page .fm-vh-link {
    text-decoration: none !important;
    color: inherit;
    cursor: pointer;
    flex-wrap: wrap;
}

.fm-vehicles-page .fm-vh-link:hover {
    border-color: #d60918;
    box-shadow: 0 4px 14px rgba(197,9,18,.07);
}

.fm-vehicles-page .fm-vh-link:focus-visible {
    outline: 2px solid #d60918;
    outline-offset: 3px;
}

.fm-vh-hint {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #c50912;
    font-size: 12px;
    font-weight: 700;
}

.fm-vh-hint svg {
    width: 16px;
    height: 16px;
}

@media (max-width: 650px) {

    .fm-vh-top-actions {
        width: 100%;
    }

    .fm-vh-top-btn {
        flex: 1;
    }

    .fm-vh-hint {
        width: 100%;
    }
}

</style>


<style>

    /* ==========================================
       FIXMOTO VEHICLE MANAGEMENT
       ========================================== */

    .fm-vehicles-page {
        --fm-red: #d60918;
        --fm-red-dark: #b50814;
        --fm-red-light: #fff0f1;
        --fm-text: #171717;
        --fm-muted: #707580;
        --fm-border: #e1e4e8;
        --fm-background: #f4f5f7;

        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 34px 45px;
        color: var(--fm-text);
        font-family: Inter, Segoe UI, Arial, sans-serif;
    }

    .fm-vehicles-page [hidden] {
        display: none !important;
    }

    /* BREADCRUMB */

    .fm-vehicle-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 22px;
        color: var(--fm-muted);
        font-size: 12px;
        font-weight: 500;
    }

    .fm-vehicle-breadcrumb a:hover {
        color: var(--fm-red);
    }

    .fm-vehicle-breadcrumb svg {
        width: 14px;
        height: 14px;
    }

    .fm-vehicle-breadcrumb strong {
        color: var(--fm-text);
    }

    /* PAGE HEADING */

    .fm-vehicle-page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .fm-vehicle-page-heading h2 {
        margin: 0 0 7px;
        font-size: 27px;
        font-weight: 800;
        letter-spacing: -.6px;
    }

    .fm-vehicle-page-heading p {
        margin: 0;
        color: var(--fm-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .fm-vehicle-total {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 15px;
        border: 1px solid var(--fm-border);
        border-radius: 10px;
        background: #ffffff;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    .fm-vehicle-total svg {
        width: 18px;
        height: 18px;
        color: var(--fm-red);
    }

    /* MAIN CARD */

    .fm-vehicle-card {
        width: 100%;
        border: 1px solid var(--fm-border);
        border-radius: 19px;
        background: #ffffff;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .035);
        overflow: hidden;
    }

    .fm-vehicle-card-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 25px 28px;
        border-bottom: 1px solid #eceef1;
    }

    .fm-vehicle-header-icon {
        width: 49px;
        height: 49px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: var(--fm-red-light);
        color: var(--fm-red);
    }

    .fm-vehicle-header-icon svg {
        width: 25px;
        height: 25px;
        stroke-width: 1.8;
    }

    .fm-vehicle-card-header h3 {
        margin: 0 0 6px;
        font-size: 19px;
        font-weight: 750;
        letter-spacing: -.3px;
    }

    .fm-vehicle-card-header p {
        margin: 0;
        color: var(--fm-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .fm-vehicle-form {
        padding: 26px 28px 30px;
    }

    /* VALIDATION ERRORS */

    .fm-vehicle-errors {
        margin: 20px 28px 0;
        padding: 15px 18px;
        border: 1px solid #fecaca;
        border-radius: 11px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
        line-height: 1.8;
    }

    /* SECTION TITLES */

    .fm-form-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 15px;
        color: var(--fm-text);
        font-size: 14px;
        font-weight: 750;
    }

    .fm-form-section-title svg {
        width: 19px;
        height: 19px;
        color: #666d78;
    }

    .fm-required {
        color: var(--fm-red);
    }

    /* VEHICLE CATEGORY CARDS */

    .fm-category-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .fm-category-option {
        position: relative;
        display: flex !important;
        flex-direction: column;
        gap: 10px;
        min-height: 125px;
        padding: 20px;
        border: 1px solid var(--fm-border);
        border-radius: 13px;
        background: #ffffff;
        cursor: pointer;
        transition:
            border-color .18s ease,
            background .18s ease,
            box-shadow .18s ease;
    }

    .fm-category-option:hover {
        border-color: #e7a5ab;
        background: #fffafa;
    }

    .fm-category-option:has(input:checked) {
        background: #fff4f4;
        border-color: var(--fm-red);
        box-shadow: 0 0 0 1px var(--fm-red);
    }

    .fm-category-option input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
        margin: 0;
        padding: 0;
    }

    .fm-category-option:has(input:focus-visible) {
        outline: 3px solid #f5b7bd;
        outline-offset: 4px;
    }

    .fm-category-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .fm-category-icon {
        color: #62666d;
    }

    .fm-category-icon svg {
        width: 33px;
        height: 33px;
        stroke-width: 1.7;
    }

    .fm-category-option:has(input:checked)
    .fm-category-icon {
        color: var(--fm-red);
    }

    .fm-category-check {
        width: 21px;
        height: 21px;
        display: grid;
        place-items: center;
        border: 1px solid #cfd3d9;
        border-radius: 50%;
        background: #ffffff;
        color: transparent;
    }

    .fm-category-check svg {
        width: 13px;
        height: 13px;
        stroke-width: 3;
    }

    .fm-category-option:has(input:checked)
    .fm-category-check {
        background: var(--fm-red);
        border-color: var(--fm-red);
        color: #ffffff;
    }

    .fm-category-name {
        display: block;
        color: var(--fm-text);
        font-size: 14px;
        font-weight: 750;
    }

    .fm-category-description {
        display: block;
        color: var(--fm-muted);
        font-size: 12px;
        font-weight: 400;
        line-height: 1.5;
    }

    /* FORM SECTION DIVIDER */

    .fm-vehicle-divider {
        height: 1px;
        margin: 25px 0;
        background: #e9ebef;
    }

    /* VEHICLE INPUT GRID */

    .fm-vehicle-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 18px;
    }

    .fm-vehicle-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .fm-vehicle-field.full-width {
        grid-column: 1 / -1;
    }

    .fm-vehicle-field label {
        display: block;
        color: #30343b;
        font-size: 13px;
        font-weight: 650;
    }

    .fm-vehicle-field input,
    .fm-vehicle-field select {
        width: 100%;
        min-height: 48px;
        padding: 12px 14px;
        border: 1px solid #dce0e5;
        border-radius: 10px;
        background: #ffffff;
        color: #24262b;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition:
            border-color .18s ease,
            box-shadow .18s ease;
    }

    .fm-vehicle-field select {
        appearance: none;
        padding-right: 40px;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23707580' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
    }

    .fm-vehicle-field select:focus,
    .fm-vehicle-field input:focus {
        border-color: var(--fm-red);
        box-shadow: 0 0 0 3px rgba(214, 9, 24, .08);
    }

    .fm-vehicle-field input::placeholder {
        color: #9a9fa9;
    }

    .fm-vehicle-field select:disabled {
        background-color: #f3f4f6;
        color: #9ca3af;
        cursor: not-allowed;
    }

    .fm-vehicle-field small {
        color: var(--fm-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .fm-field-error {
        color: #b91c1c !important;
        font-size: 11px !important;
    }

    /* OTHER BRAND AND MODEL */

    .fm-custom-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 3px;
        padding: 12px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #f8f9fa;
    }

    /* PLATE NUMBER */

    #fm-plate-number {
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .fm-optional {
        color: #8a9099;
        font-size: 11px;
        font-weight: 400;
    }

    /* INFORMATION NOTICE */

    .fm-vehicle-information {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px 17px;
        margin-top: 24px;
        border: 1px solid #e6e9ee;
        border-radius: 11px;
        background: #f7f8fa;
    }

    .fm-vehicle-information svg {
        width: 19px;
        height: 19px;
        flex-shrink: 0;
        color: #707580;
    }

    .fm-vehicle-information p {
        margin: 0;
        color: #676d77;
        font-size: 12px;
        line-height: 1.7;
    }

    /* CENTERED ADD VEHICLE BUTTON */

    .fm-vehicle-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        padding-top: 24px;
        margin-top: 24px;
        border-top: 1px solid #e9ebef;
    }

    .fm-add-vehicle-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 65%;
        max-width: 480px;
        min-height: 52px;
        padding: 14px 25px;
        border: 1px solid var(--fm-red);
        border-radius: 11px;
        background: var(--fm-red);
        color: #ffffff;
        font-family: inherit;
        font-size: 14px;
        font-weight: 750;
        cursor: pointer;
        box-shadow: 0 5px 14px rgba(214, 9, 24, .12);
        transition:
            background .18s ease,
            box-shadow .18s ease,
            transform .18s ease;
    }

    .fm-add-vehicle-button svg {
        width: 20px;
        height: 20px;
    }

    .fm-add-vehicle-button:hover {
        background: var(--fm-red-dark);
        border-color: var(--fm-red-dark);
        box-shadow: 0 7px 18px rgba(214, 9, 24, .18);
    }

    .fm-add-vehicle-button:active {
        transform: translateY(1px);
    }

    .fm-add-vehicle-button:focus-visible {
        outline: 3px solid #f2b6bb;
        outline-offset: 4px;
    }

    .fm-add-vehicle-button:disabled {
        opacity: .65;
        cursor: wait;
    }

    /* REGISTERED VEHICLES */

    .fm-registered-vehicles {
        margin-top: 25px;
    }

    .fm-registered-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 24px 28px;
        border-bottom: 1px solid #eceef1;
    }

    .fm-registered-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .fm-registered-heading h3 {
        margin: 0 0 5px;
        font-size: 18px;
        font-weight: 750;
    }

    .fm-registered-heading p {
        margin: 0;
        color: var(--fm-muted);
        font-size: 12px;
    }

    .fm-registered-count {
        padding: 7px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 30px;
        background: #f7f8fa;
        color: #62666d;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .fm-registered-list {
        display: grid;
        gap: 13px;
        padding: 23px 28px;
    }

    /* INDIVIDUAL VEHICLE CARD */

    .fm-registered-item {
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
        padding: 18px;
        border: 1px solid var(--fm-border);
        border-radius: 13px;
        background: #ffffff;
        transition: border-color .18s ease;
    }

    .fm-registered-item:hover {
        border-color: #e6a5ab;
    }

    .fm-registered-icon {
        width: 53px;
        height: 53px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: #fff0f1;
        color: var(--fm-red);
    }

    .fm-registered-icon svg {
        width: 27px;
        height: 27px;
        stroke-width: 1.8;
    }

    .fm-registered-details {
        flex: 1;
        min-width: 0;
    }

    .fm-registered-details strong {
        display: block;
        margin-bottom: 7px;
        color: var(--fm-text);
        font-size: 16px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .fm-registered-details p {
        margin: 0;
        color: var(--fm-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .fm-vehicle-plate {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 13px;
        border: 1px solid #e1e4e8;
        border-radius: 8px;
        background: #f6f7f9;
        color: #42464f;
        font-size: 12px;
        font-weight: 750;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .fm-vehicle-plate svg {
        width: 15px;
        height: 15px;
        color: #777e89;
    }

    /* EMPTY VEHICLE STATE */

    .fm-vehicle-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 210px;
        padding: 25px;
        text-align: center;
    }

    .fm-empty-icon {
        width: 68px;
        height: 68px;
        display: grid;
        place-items: center;
        border-radius: 18px;
        background: #f1f2f4;
        color: #9ca3af;
    }

    .fm-empty-icon svg {
        width: 32px;
        height: 32px;
        stroke-width: 1.7;
    }

    .fm-vehicle-empty strong {
        color: #30343b;
        font-size: 15px;
    }

    .fm-vehicle-empty p {
        max-width: 290px;
        margin: 0;
        color: var(--fm-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    /* RESPONSIVE DESIGN */

    @media (max-width: 900px) {

        .fm-vehicles-page {
            padding: 22px 18px 35px;
        }

        .fm-vehicle-form {
            padding: 23px;
        }

        .fm-vehicle-card-header,
        .fm-registered-header {
            padding: 22px 23px;
        }

        .fm-registered-list {
            padding: 20px 23px;
        }

    }

    @media (max-width: 580px) {

        .fm-vehicles-page {
            padding: 18px 14px 30px;
        }

        .fm-vehicle-page-heading {
            flex-wrap: wrap;
        }

        .fm-vehicle-page-heading h2 {
            font-size: 23px;
        }

        .fm-vehicle-card {
            border-radius: 15px;
        }

        .fm-vehicle-card-header {
            padding: 20px 17px;
        }

        .fm-vehicle-card-header h3 {
            font-size: 17px;
        }

        .fm-vehicle-header-icon {
            width: 43px;
            height: 43px;
        }

        .fm-vehicle-form {
            padding: 20px 17px;
        }

        .fm-category-grid {
            gap: 11px;
        }

        .fm-category-option {
            min-height: 120px;
            padding: 15px;
        }

        .fm-category-name {
            font-size: 12px;
        }

        .fm-category-description {
            font-size: 10px;
        }

        .fm-vehicle-fields {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .fm-add-vehicle-button {
            width: 100%;
            max-width: none;
        }

        .fm-registered-header {
            padding: 20px 17px;
        }

        .fm-registered-list {
            padding: 17px;
        }

        .fm-registered-item {
            flex-wrap: wrap;
            padding: 15px;
            gap: 12px;
        }

        .fm-registered-details {
            min-width: 130px;
        }

        .fm-registered-details strong {
            font-size: 14px;
        }

        .fm-vehicle-plate {
            margin-left: 65px;
            font-size: 11px;
        }

        .fm-vehicle-errors {
            margin: 15px 17px 0;
        }

    }

    @media (prefers-reduced-motion: reduce) {

        .fm-vehicles-page * {
            transition: none !important;
        }

    }

</style>


<div class="fm-vehicles-page">


    {{-- BREADCRUMB --}}

    <nav class="fm-vehicle-breadcrumb"
         aria-label="Breadcrumb">

        <a href="{{ route('rider.dashboard') }}">

            Dashboard

        </a>

        <i data-lucide="chevron-right"></i>

        <strong aria-current="page">

            Vehicles

        </strong>

    </nav>


    {{-- PAGE HEADING --}}

    <div class="fm-vehicle-page-heading">

        <div>

            <h2>My Vehicles</h2>

            <p>

                Manage your registered vehicles
                for roadside assistance.

            </p>

        </div>

        <div class="fm-vh-top-actions">
<span class="fm-vehicle-total">

            <i data-lucide="car-front"></i>

            {{ $vehicles->count() }}

            {{ $vehicles->count() === 1
                ? 'vehicle'
                : 'vehicles' }}

        </span>

@if(!$fmVehicleAdding)

    <a
        href="{{ route('rider.vehicles.index', ['add' => 1]) }}"
        class="fm-vh-top-btn"
    >

        <i data-lucide="plus"></i>

        Add Vehicle

    </a>

@else

    <a
        href="{{ route('rider.vehicles.index') }}"
        class="fm-vh-top-btn back"
    >

        <i data-lucide="arrow-left"></i>

        Back to Vehicles

    </a>

@endif

</div>

    </div>


    {{-- ======================================
         ADD VEHICLE CARD
         ====================================== --}}

    <section class="fm-vehicle-card"
    @if(!$fmVehicleAdding) hidden @endif>


        {{-- CARD HEADER --}}

        <div class="fm-vehicle-card-header">

            <span class="fm-vehicle-header-icon">

                <i data-lucide="car-front"></i>

            </span>

            <div>

                <h3>Add Vehicle</h3>

                <p>

                    Complete the vehicle registration form below.

                </p>

            </div>

        </div>


        {{-- VALIDATION ERRORS --}}

        @if($errors->any())

            <div class="fm-vehicle-errors"
                 role="alert">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif


        {{-- VEHICLE REGISTRATION FORM --}}

        <form method="POST"
              action="{{ route('rider.vehicles.store') }}"
              id="fm-vehicle-form"
              class="fm-vehicle-form">

            @csrf


            {{-- VEHICLE CATEGORY --}}

            <h4 class="fm-form-section-title">

                Vehicle Category

                <span class="fm-required">*</span>

            </h4>


            <div class="fm-category-grid">

                @foreach($vehicleCategories as $value => $label)

                    <label class="fm-category-option">

                        <input type="radio"
                               name="vehicle_category"
                               value="{{ $value }}"
                               @checked(
                                   old(
                                       'vehicle_category',
                                       'two_wheeled'
                                   ) === $value
                               )
                               required>

                        <span class="fm-category-top">

                            <span class="fm-category-icon">

                                <i data-lucide="{{ $value === 'four_wheeled' ? 'car-front' : 'bike' }}"></i>

                            </span>

                            <span class="fm-category-check">

                                <i data-lucide="check"></i>

                            </span>

                        </span>

                        <span class="fm-category-name">

                            {{ $value === 'four_wheeled'
    ? 'Four-Wheels'
    : 'Two-Wheels' }}

                        </span>

                        <small class="fm-category-description">

                            {{ $value === 'four_wheeled'
                                ? 'Sedan, hatchback, SUV, crossover, MPV, van, or pickup truck'
                                : 'Motorcycle or scooter' }}

                        </small>

                    </label>

                @endforeach

            </div>


            <div class="fm-vehicle-divider"></div>


            {{-- VEHICLE DETAILS --}}

            <h4 class="fm-form-section-title">

                <i data-lucide="clipboard-list"></i>

                Vehicle Details

            </h4>


            <div class="fm-vehicle-fields">


                
                {{-- FM_TRANSMISSION_FIRST_FIELD --}}

                <div class="fm-vehicle-field full-width">

                    <label for="vehicle-transmission">

                        Transmission Type

                        <span class="fm-required">*</span>

                    </label>

                    <select
                        id="vehicle-transmission"
                        name="transmission"
                        required
                    >

                        <option value="">
                            Select a transmission type
                        </option>

                        <option value="automatic"
                            @selected(old('transmission') === 'automatic')>
                            Automatic
                        </option>

                        <option value="manual"
                            @selected(old('transmission') === 'manual')>
                            Manual
                        </option>

                        <option value="semi_automatic"
                            @selected(old('transmission') === 'semi_automatic')>
                            Semi-Manual
                        </option>

                    </select>

                    <small id="fm-transmission-hint">

                        Select the transmission type first
                        to display compatible vehicles.

                    </small>

                    @error('transmission')

                        <small class="fm-field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

                {{-- VEHICLE TYPE --}}

                <div class="fm-vehicle-field">

                    <label for="vehicle-type">

                        Vehicle Type

                        <span class="fm-required">*</span>

                    </label>

                    <select id="vehicle-type"
                            name="vehicle_type"
                            required>

                        <option value="">

                            Select a vehicle type

                        </option>

                    </select>

                    @error('vehicle_type')

                        <small class="fm-field-error">

                            {{ $message }}

                        </small>

                    @enderror

                </div>


                {{-- VEHICLE BRAND --}}

                <div class="fm-vehicle-field">

                    <label for="vehicle-brand">

                        Brand

                        <span class="fm-required">*</span>

                    </label>

                    <select id="vehicle-brand"
                            name="brand"
                            required
                            disabled>

                        <option value="">

                            Select a brand

                        </option>

                    </select>


                    {{-- OTHER BRAND --}}

                    <div id="fm-other-brand-wrapper"
                         class="fm-custom-field"
                         hidden>

                        <label for="fm-other-brand">

                            Enter the vehicle brand

                        </label>

                        <input type="text"
                               id="fm-other-brand"
                               maxlength="100"
                               placeholder="Enter brand name"
                               disabled>

                    </div>

                    @error('brand')

                        <small class="fm-field-error">

                            {{ $message }}

                        </small>

                    @enderror

                </div>


                {{-- VEHICLE MODEL --}}

                <div class="fm-vehicle-field">

                    <label for="vehicle-model">

                        Model

                        <span class="fm-required">*</span>

                    </label>

                    <select id="vehicle-model"
                            name="model"
                            required
                            disabled>

                        <option value="">

                            Select a vehicle model

                        </option>

                    </select>


                    {{-- OTHER MODEL --}}

                    <div id="fm-other-model-wrapper"
                         class="fm-custom-field"
                         hidden>

                        <label for="fm-other-model">

                            Enter the vehicle model

                        </label>

                        <input type="text"
                               id="fm-other-model"
                               maxlength="100"
                               placeholder="Enter model name"
                               disabled>

                    </div>

                    @error('model')

                        <small class="fm-field-error">

                            {{ $message }}

                        </small>

                    @enderror

                </div>


                
                {{-- MANUFACTURING YEAR --}}

                <div class="fm-vehicle-field">

                    <label for="vehicle-year">

                        Manufacturing Year

                        <span class="fm-required">*</span>

                    </label>

                    <select id="vehicle-year"
                            name="year"
                            required>

                        <option value="">

                            Select the manufacturing year

                        </option>

                        @for($year = date('Y'); $year >= 1950; $year--)

                            <option value="{{ $year }}"
                                    @selected(
                                        (string) old('year', '')
                                        === (string) $year
                                    )>

                                {{ $year }}

                            </option>

                        @endfor

                    </select>

                    @error('year')

                        <small class="fm-field-error">

                            {{ $message }}

                        </small>

                    @enderror

                </div>


                {{-- PLATE NUMBER --}}

                <div class="fm-vehicle-field full-width">

                    <label for="fm-plate-number">
    Plate Number
    <span class="fm-required" style="color:#c50912;">*</span>
</label>

                    <input required type="text"
                           id="fm-plate-number"
                           name="plate_number"
                           value="{{ old('plate_number') }}"
                           maxlength="30"
                           autocomplete="off"
                           placeholder="e.g., ABC 1234">

                    <small>

                        Enter your vehicle's registered
                        plate number, if available.

                    </small>

                    @error('plate_number')

                        <small class="fm-field-error">

                            {{ $message }}

                        </small>

                    @enderror

                </div>


                {{-- NOTES FIELD REMOVED --}}

            </div>


            {{-- INFORMATION NOTICE --}}

            <div class="fm-vehicle-information">

                <i data-lucide="info"></i>

                <p>

                    Accurate vehicle information helps
                    mechanic shops prepare for your
                    roadside assistance request.

                </p>

            </div>


            {{-- CENTERED ADD VEHICLE BUTTON --}}

            <div class="fm-vehicle-actions">

                <button type="submit"
                        id="fm-add-vehicle-button"
                        class="fm-add-vehicle-button">

                    <i data-lucide="plus"></i>

                    <span id="fm-add-vehicle-text">

                        Add Vehicle

                    </span>

                </button>

            </div>

        </form>

    </section>


    {{-- ======================================
         REGISTERED VEHICLES
         ====================================== --}}

    <section class="fm-vehicle-card fm-registered-vehicles"
    @if($fmVehicleAdding) hidden @endif>

        <div class="fm-registered-header">

            <div class="fm-registered-heading">

                <span class="fm-vehicle-header-icon">

                    <i data-lucide="garage"></i>

                </span>

                <div>

                    <h3>Registered Vehicles</h3>

                    <p>

                        View your registered vehicle information.

                    </p>

                </div>

            </div>

            <span class="fm-registered-count">

                {{ $vehicles->count() }}

                {{ $vehicles->count() === 1
                    ? 'vehicle'
                    : 'vehicles' }}

            </span>

        </div>


        
        {{-- FM_ARCHIVE_VEHICLE_TABS --}}

        <style>

            .fm-archive-tabs {
                display:flex;
                align-items:center;
                flex-wrap:wrap;
                gap:8px;
                padding:8px;
                margin:20px 24px 0;
                background:#f8fafc;
                border:1px solid #e5e7eb;
                border-radius:10px;
                width:fit-content;
                max-width:100%;
            }

            .fm-archive-tab {
                padding:10px 15px;
                border-radius:7px;
                text-decoration:none !important;
                color:#475569;
                font-size:13px;
                font-weight:700;
            }

            .fm-archive-tab.active {
                color:white;
                background:#c50912;
            }

            .fm-archive-actions {
                display:flex;
                flex-wrap:wrap;
                align-items:center;
                gap:12px;
            }

            .fm-archive-button {
                display:inline-flex;
                align-items:center;
                justify-content:center;
                gap:6px;
                padding:9px 12px;
                border:1px solid #e5e7eb;
                border-radius:8px;
                color:#475569;
                background:#ffffff;
                font-size:12px;
                font-weight:700;
                cursor:pointer;
            }

            .fm-archive-button:hover {
                background:#fff1f2;
                border-color:#fca5a5;
                color:#b91c1c;
            }

            .fm-archive-button svg {
                width:16px;
                height:16px;
            }

            .fm-archive-error {
                margin:18px 24px 0;
                padding:14px;
                background:#fef2f2;
                color:#b91c1c;
                border:1px solid #fecaca;
                border-radius:9px;
                font-size:13px;
            }

            @media(max-width:650px) {

                .fm-archive-tabs {
                    margin:14px;
                }

                .fm-archive-actions {
                    width:100%;
                    justify-content:space-between;
                }
            }

        </style>

        <nav class="fm-archive-tabs">

            <a
                href="{{ route('rider.vehicles.index') }}"
                class="fm-archive-tab active"
            >

                Active ({{ $vehicles->count() }})

            </a>

            <a
                href="{{ route('rider.vehicles.archived') }}"
                class="fm-archive-tab"
            >

                Archived ({{ auth()->user()->vehicles()->where('is_active', false)->count() }})

            </a>

        </nav>

        @if(session('vehicle_archive_error'))

            <div class="fm-archive-error" role="alert">

                {{ session('vehicle_archive_error') }}

            </div>

        @endif

        <div class="fm-registered-list">

            @forelse($vehicles as $vehicle)

                <article class="fm-registered-item">

                    <span class="fm-registered-icon">

                        <i data-lucide="{{ $vehicle->vehicle_category === 'four_wheeled' ? 'car-front' : 'bike' }}"></i>

                    </span>

                    <div class="fm-registered-details">

                        <strong>

                            {{ $vehicle->brand }}

                            {{ $vehicle->model }}

                        </strong>

                        <p>

                            {{ $vehicleCategories[
                                $vehicle->vehicle_category
                            ] ?? 'Vehicle' }}

                            ·

                            {{ $vehicle->vehicle_type }}

                            ·

                            {{ $vehicle->year }}

                            {{-- FM_REGISTERED_TRANSMISSION --}}

                            &bull;

                            {{ match ($vehicle->transmission) {
                                'automatic' => 'Automatic',
                                'manual' => 'Manual',
                                'semi_automatic' => 'Semi-Manual',
                                default => 'Transmission not specified'
                            } }}

                        </p>

                    </div>

                    <span class="fm-vehicle-plate">

                        <i data-lucide="hash"></i>

                        {{ $vehicle->plate_number
                            ?: 'No plate number' }}

                    </span>

                
    


                    {{-- FM_VEHICLE_ARCHIVE_ACTIONS --}}

                    <div class="fm-archive-actions">

                        <a
                            class="fm-vh-hint"
                            href="{{ route('rider.vehicles.history', $vehicle->id) }}"
                        >

                            View Service History

                            <i data-lucide="chevron-right"></i>

                        </a>

                        <form
                            method="POST"
                            action="{{ route('rider.vehicles.archive.update', $vehicle->id) }}"
                            data-fm-vehicle-confirm="archive"
                            data-fm-vehicle-name="{{ trim($vehicle->brand . ' ' . $vehicle->model . ' ' . $vehicle->year) }}"
                            data-fm-vehicle-plate="{{ $vehicle->plate_number ?: 'No plate number' }}"
                        >

                            @csrf
                            @method('PATCH')

                            <input
                                type="hidden"
                                name="action"
                                value="archive"
                            >

                            <button
                                type="submit"
                                class="fm-archive-button"
                            >

                                <i data-lucide="archive"></i>

                                Archive

                            </button>

                        </form>

                    </div>

                </article>


            @empty

                <div class="fm-vehicle-empty">

                    <span class="fm-empty-icon">

                        <i data-lucide="car-front"></i>

                    </span>

                    <strong>

                        No Vehicles Registered

                    </strong>

                    <p>

                        Click Add Vehicle to register your first vehicle.

                    </p>

                </div>

            @endforelse

        </div>

    </section>

</div>


{{-- ==========================================
     VEHICLE DROPDOWN JAVASCRIPT
     ========================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    // FM_TRANSMISSION_FIRST_AUTOMATION

    const catalog = @json(
        config('vehicle_registration_catalog', [])
    );

    const form = document.getElementById('fm-vehicle-form');

    if (!form) {
        return;
    }

    const categoryInputs = Array.from(
        form.querySelectorAll(
            'input[name="vehicle_category"]'
        )
    );

    const transmissionSelect = document.getElementById(
        'vehicle-transmission'
    );

    const typeSelect = document.getElementById(
        'vehicle-type'
    );

    const brandSelect = document.getElementById(
        'vehicle-brand'
    );

    const modelSelect = document.getElementById(
        'vehicle-model'
    );

    const yearSelect = document.getElementById(
        'vehicle-year'
    );

    const plateInput = document.getElementById(
        'fm-plate-number'
    );

    const submitButton = document.getElementById(
        'fm-add-vehicle-button'
    );

    const submitText = document.getElementById(
        'fm-add-vehicle-text'
    );

    const hint = document.getElementById(
        'fm-transmission-hint'
    );

    const saved = {
        transmission: @json(old('transmission', '')),
        type: @json(old('vehicle_type', '')),
        brand: @json(old('brand', '')),
        model: @json(old('model', '')),
    };

    const transmissionLabels = {
        automatic: 'Automatic',
        manual: 'Manual',
        semi_automatic: 'Semi-Manual'
    };

    const typeLabels = {
        'Sport': 'Sport Motorcycle',
        'Naked': 'Naked Motorcycle',
        'Dual sport': 'Dual-Sport Motorcycle',
        'Classic': 'Classic / Cruiser Motorcycle',
        'Standard': 'Standard Motorcycle',
        'Pickup truck': 'Pickup Truck',
        'MPV': 'MPV (Multi-Purpose Vehicle)'
    };

    // ======================================
    // DISABLE OLD MANUAL ENTRY FIELDS
    // ======================================

    ['brand', 'model'].forEach(field => {

        const wrapper = document.getElementById(
            'fm-other-' + field + '-wrapper'
        );

        const input = document.getElementById(
            'fm-other-' + field
        );

        if (wrapper) {
            wrapper.hidden = true;
        }

        if (input) {
            input.disabled = true;
            input.required = false;
            input.removeAttribute('name');
            input.value = '';
        }

    });

    brandSelect.name = 'brand';
    modelSelect.name = 'model';

    // ======================================
    // GET SELECTED CATEGORY
    // ======================================

    function selectedCategory() {

        return categoryInputs.find(
            input => input.checked
        )?.value || '';

    }

    function sortValues(values) {

        return [...new Set(values)].sort(
            (a, b) => a.localeCompare(
                b,
                undefined,
                {
                    numeric: true,
                    sensitivity: 'base'
                }
            )
        );

    }

    // ======================================
    // REBUILD DROPDOWN
    // ======================================

    function fillSelect(
        select,
        values,
        placeholder,
        selected = '',
        labels = {}
    ) {

        select.replaceChildren();

        const empty = new Option(
            placeholder,
            ''
        );

        empty.disabled = true;
        empty.selected = true;

        select.add(empty);

        values.forEach(value => {

            select.add(
                new Option(
                    labels[value] || value,
                    value
                )
            );

        });

        select.disabled = values.length === 0;

        if (values.includes(selected)) {
            select.value = selected;
        }

    }

    // ======================================
    // CATEGORY TO TRANSMISSION
    // ======================================

    function updateTransmissions(restore = false) {

        const category = selectedCategory();

        const options = Object.keys(
            catalog[category] || {}
        );

        fillSelect(
            transmissionSelect,
            options,
            'Select a transmission type',
            restore ? saved.transmission : '',
            transmissionLabels
        );

        updateTypes(restore);

    }

    // ======================================
    // TRANSMISSION TO VEHICLE TYPES
    // ======================================

    function compatibleTypes() {

        return catalog[selectedCategory()]
            ?.[transmissionSelect.value] || {};

    }

    function updateTypes(restore = false) {

        const options = Object.keys(
            compatibleTypes()
        );

        fillSelect(
            typeSelect,
            sortValues(options),
            transmissionSelect.value
                ? 'Select a vehicle type'
                : 'Select transmission first',
            restore ? saved.type : '',
            typeLabels
        );

        updateBrands(restore);

    }

    // ======================================
    // VEHICLE TYPE TO BRAND
    // ======================================

    function compatibleBrands() {

        return compatibleTypes()[
            typeSelect.value
        ] || {};

    }

    function updateBrands(restore = false) {

        const options = Object.keys(
            compatibleBrands()
        );

        fillSelect(
            brandSelect,
            sortValues(options),
            typeSelect.value
                ? 'Select a brand'
                : 'Select a vehicle type first',
            restore ? saved.brand : ''
        );

        updateModels(restore);

    }

    // ======================================
    // BRAND TO COMPATIBLE MODELS
    // ======================================

    function compatibleModels() {

        return compatibleBrands()[
            brandSelect.value
        ] || [];

    }

    function updateModels(restore = false) {

        fillSelect(
            modelSelect,
            sortValues(compatibleModels()),
            brandSelect.value
                ? 'Select a vehicle model'
                : 'Select brand first',
            restore ? saved.model : ''
        );

        updateFormState();

    }

    // ======================================
    // VALIDATE COMPLETE SELECTION
    // ======================================

    function validCombination() {

        return Boolean(
            transmissionSelect.value &&
            typeSelect.value &&
            brandSelect.value &&
            compatibleModels().includes(
                modelSelect.value
            )
        );

    }

    function updateFormState() {

        const complete = validCombination();

        if (yearSelect) {
            yearSelect.disabled = !complete;
        }

        if (plateInput) {
            plateInput.disabled = !complete;
        }

        if (submitButton) {

            submitButton.disabled =
                !complete || !yearSelect.value;

        }

        if (hint) {

            hint.textContent =
                transmissionSelect.value

                    ? 'Only compatible vehicle types, brands, and models are displayed.'

                    : 'Select the transmission type first.';

        }

    }

    // ======================================
    // AUTOMATIC RESET OF DEPENDENT FIELDS
    // ======================================

    function resetYear() {

        if (yearSelect) {
            yearSelect.value = '';
        }

    }

    categoryInputs.forEach(input => {

        input.addEventListener('change', function () {

            resetYear();
            updateTransmissions();

        });

    });

    transmissionSelect.addEventListener(
        'change',
        function () {

            resetYear();
            updateTypes();

        }
    );

    typeSelect.addEventListener(
        'change',
        function () {

            resetYear();
            updateBrands();

        }
    );

    brandSelect.addEventListener(
        'change',
        function () {

            resetYear();
            updateModels();

        }
    );

    modelSelect.addEventListener(
        'change',
        function () {

            resetYear();
            updateFormState();

        }
    );

    yearSelect.addEventListener(
        'change',
        updateFormState
    );

    // ======================================
    // PLATE NUMBER FORMATTING
    // ======================================

    if (plateInput) {

        plateInput.addEventListener(
            'input',
            function () {

                const start = this.selectionStart;
                const end = this.selectionEnd;

                this.value =
                    this.value.toUpperCase();

                this.setSelectionRange(start, end);

            }
        );

    }

    // ======================================
    // FORM SUBMISSION
    // ======================================

    let submitting = false;

    form.addEventListener('submit', function (event) {

        if (
            submitting ||
            !validCombination() ||
            !form.checkValidity()
        ) {

            event.preventDefault();
            form.reportValidity();
            return;

        }

        if (plateInput) {

            plateInput.value =
                plateInput.value.trim().toUpperCase();

        }

        submitting = true;

        if (submitButton) {
            submitButton.disabled = true;
        }

        if (submitText) {
            submitText.textContent =
                'Registering vehicle...';
        }

    });

    // ======================================
    // BROWSER BACK NAVIGATION
    // ======================================

    window.addEventListener('pageshow', function () {

        submitting = false;

        if (submitText) {
            submitText.textContent = 'Add Vehicle';
        }

        updateFormState();

    });

    // ======================================
    // INITIALIZE AND RESTORE VALID INPUT
    // ======================================

    updateTransmissions(true);

    if (window.lucide) {
        window.lucide.createIcons();
    }

});

</script>

@include('rider.partials.vehicle-confirmation')

@endsection