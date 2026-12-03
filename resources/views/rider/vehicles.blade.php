@extends('layouts.app')

@section('title', 'My Vehicles')

@section('page_title', 'My vehicles')

@section('content')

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

            <h2>My vehicles</h2>

            <p>

                Manage your registered vehicles
                for roadside assistance.

            </p>

        </div>

        <span class="fm-vehicle-total">

            <i data-lucide="car-front"></i>

            {{ $vehicles->count() }}

            {{ $vehicles->count() === 1
                ? 'vehicle'
                : 'vehicles' }}

        </span>

    </div>


    {{-- ======================================
         ADD VEHICLE CARD
         ====================================== --}}

    <section class="fm-vehicle-card">


        {{-- CARD HEADER --}}

        <div class="fm-vehicle-card-header">

            <span class="fm-vehicle-header-icon">

                <i data-lucide="car-front"></i>

            </span>

            <div>

                <h3>Add a vehicle</h3>

                <p>

                    Enter your vehicle information below.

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

                Vehicle category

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

                            {{ $label }}

                        </span>

                        <small class="fm-category-description">

                            {{ $value === 'four_wheeled'
                                ? 'Car, SUV, van or pickup'
                                : 'Motorcycle or scooter' }}

                        </small>

                    </label>

                @endforeach

            </div>


            <div class="fm-vehicle-divider"></div>


            {{-- VEHICLE DETAILS --}}

            <h4 class="fm-form-section-title">

                <i data-lucide="clipboard-list"></i>

                Vehicle details

            </h4>


            <div class="fm-vehicle-fields">


                {{-- VEHICLE TYPE --}}

                <div class="fm-vehicle-field">

                    <label for="vehicle-type">

                        Vehicle type

                        <span class="fm-required">*</span>

                    </label>

                    <select id="vehicle-type"
                            name="vehicle_type"
                            required>

                        <option value="">

                            Select vehicle type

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

                        Make / Brand

                        <span class="fm-required">*</span>

                    </label>

                    <select id="vehicle-brand"
                            name="brand"
                            required
                            disabled>

                        <option value="">

                            Select brand

                        </option>

                    </select>


                    {{-- OTHER BRAND --}}

                    <div id="fm-other-brand-wrapper"
                         class="fm-custom-field"
                         hidden>

                        <label for="fm-other-brand">

                            Enter vehicle brand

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

                            Select model

                        </option>

                    </select>


                    {{-- OTHER MODEL --}}

                    <div id="fm-other-model-wrapper"
                         class="fm-custom-field"
                         hidden>

                        <label for="fm-other-model">

                            Enter vehicle model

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

                        Manufacturing year

                        <span class="fm-required">*</span>

                    </label>

                    <select id="vehicle-year"
                            name="year"
                            required>

                        <option value="">

                            Select year

                        </option>

                        @for($year = date('Y') + 1; $year >= 1950; $year--)

                            <option value="{{ $year }}"
                                    @selected(
                                        (string) old('year', date('Y'))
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

                        Plate number

                        <span class="fm-optional">

                            (Optional)

                        </span>

                    </label>

                    <input type="text"
                           id="fm-plate-number"
                           name="plate_number"
                           value="{{ old('plate_number') }}"
                           maxlength="30"
                           autocomplete="off"
                           placeholder="e.g. ABC 1234">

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

    <section class="fm-vehicle-card fm-registered-vehicles">

        <div class="fm-registered-header">

            <div class="fm-registered-heading">

                <span class="fm-vehicle-header-icon">

                    <i data-lucide="garage"></i>

                </span>

                <div>

                    <h3>Registered vehicles</h3>

                    <p>

                        Your saved vehicle information.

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

                        </p>

                    </div>

                    <span class="fm-vehicle-plate">

                        <i data-lucide="hash"></i>

                        {{ $vehicle->plate_number
                            ?: 'No plate number' }}

                    </span>

                </article>

            @empty

                <div class="fm-vehicle-empty">

                    <span class="fm-empty-icon">

                        <i data-lucide="car-front"></i>

                    </span>

                    <strong>

                        No registered vehicles

                    </strong>

                    <p>

                        Add your first vehicle using the
                        form above to request roadside assistance.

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

    /*
    |--------------------------------------------------------------------------
    | COMMON VEHICLE CATALOG
    |--------------------------------------------------------------------------
    |
    | Category values and vehicle types follow the existing FixMoto form.
    |
    */

    const vehicleCatalog = {

        two_wheeled: {

            'Scooter': {

                'Honda': [
                    'Click 125',
                    'Click 150i',
                    'Click 160',
                    'BeAT',
                    'ADV 150',
                    'ADV 160',
                    'PCX 150',
                    'PCX 160',
                    'Genio',
                    'Giorno+',
                    'Dio'
                ],

                'Yamaha': [
                    'Mio Sporty',
                    'Mio i 125',
                    'Mio Soul i 125',
                    'Mio Gear',
                    'Mio Gravis',
                    'Mio Fazzio',
                    'Mio Aerox',
                    'Aerox 155',
                    'NMAX',
                    'XMAX'
                ],

                'Suzuki': [
                    'Burgman Street',
                    'Burgman Street EX',
                    'Avenis',
                    'Skydrive Sport',
                    'Skydrive Crossover',
                    'Address'
                ],

                'Kymco': [
                    'Like 125',
                    'Like 150i',
                    'KRV 180',
                    'Dink R 150',
                    'AK 550'
                ],

                'SYM': [
                    'Jet X 150',
                    'Cruisym 150',
                    'Jet 14'
                ],

                'Vespa': [
                    'Primavera',
                    'Sprint',
                    'GTS'
                ],

                'CFMoto': [
                    '150SC'
                ]

            },


            'Underbone': {

                'Honda': [
                    'Wave 100',
                    'Wave 110',
                    'Wave 125',
                    'Wave RSX',
                    'XRM 110',
                    'XRM 125',
                    'RS 125',
                    'Supra GTR 150'
                ],

                'Yamaha': [
                    'Crypton',
                    'Sight',
                    'Sniper 135',
                    'Sniper 150',
                    'Sniper 155',
                    'Vega Force'
                ],

                'Suzuki': [
                    'Raider J 115',
                    'Raider R150',
                    'Raider R150 FI',
                    'Smash 115',
                    'Shogun'
                ],

                'Kawasaki': [
                    'Fury 125',
                    'Rouser 125'
                ]

            },


            'Sport': {

                'Honda': [
                    'CBR150R',
                    'CBR250RR',
                    'CBR500R',
                    'CBR650R',
                    'CB150R',
                    'CB650R'
                ],

                'Yamaha': [
                    'R15',
                    'R3',
                    'R7',
                    'MT-15',
                    'MT-03',
                    'MT-07',
                    'FZ16',
                    'FZi'
                ],

                'Kawasaki': [
                    'Ninja 250',
                    'Ninja 400',
                    'Ninja 500',
                    'Ninja 650',
                    'ZX-25R',
                    'Z400',
                    'Z650',
                    'Rouser NS160',
                    'Rouser NS200'
                ],

                'Suzuki': [
                    'Gixxer 150',
                    'Gixxer 250',
                    'GSX-R150',
                    'GSX-S150',
                    'GSX-S750'
                ],

                'CFMoto': [
                    '300SR',
                    '450SR',
                    '450NK',
                    '650NK'
                ],

                'KTM': [
                    'Duke 200',
                    'Duke 390',
                    'RC 200',
                    'RC 390'
                ],

                'Bajaj': [
                    'Dominar 400',
                    'Pulsar NS200'
                ]

            },


            'Dual sport': {

                'Honda': [
                    'XR150L',
                    'CRF150L',
                    'CRF250L',
                    'CRF300L',
                    'CB150X'
                ],

                'Yamaha': [
                    'XTZ 125',
                    'WR155R',
                    'Tenere 700'
                ],

                'Kawasaki': [
                    'KLX 150',
                    'KLX 230',
                    'Versys-X 300'
                ],

                'Suzuki': [
                    'DR-Z400',
                    'V-Strom 250',
                    'V-Strom 650'
                ],

                'CFMoto': [
                    '450MT',
                    '650MT',
                    '800MT'
                ],

                'KTM': [
                    '390 Adventure'
                ]

            },


            'Classic': {

                'Honda': [
                    'TMX 125 Alpha',
                    'TMX 155',
                    'TMX Supremo',
                    'Rebel 500'
                ],

                'Yamaha': [
                    'YTX 125',
                    'XSR155',
                    'XSR700'
                ],

                'Kawasaki': [
                    'Barako 175',
                    'Barako II',
                    'W175',
                    'W800'
                ],

                'Suzuki': [
                    'GD 110',
                    'Thunder 125'
                ],

                'MotorStar': [
                    'Cafe 150',
                    'Cafe 400',
                    'Star-X 125'
                ],

                'Skygo': [
                    'Wizard 125',
                    'Earl 150',
                    'King 150'
                ],

                'Royal Enfield': [
                    'Classic 350',
                    'Bullet 350',
                    'Hunter 350',
                    'Meteor 350',
                    'Interceptor 650'
                ],

                'Bajaj': [
                    'CT 100',
                    'CT 125',
                    'Avenger 220'
                ]

            }

        },


        /*
        |--------------------------------------------------------------------------
        | FOUR-WHEELED VEHICLES
        |--------------------------------------------------------------------------
        */

        four_wheeled: {

            'Car': {

                'Toyota': [
                    'Vios',
                    'Wigo',
                    'Corolla Altis',
                    'Camry',
                    'Yaris',
                    'Prius',
                    'Raize'
                ],

                'Honda': [
                    'City',
                    'Civic',
                    'Accord',
                    'Brio',
                    'Jazz'
                ],

                'Mitsubishi': [
                    'Mirage',
                    'Mirage G4',
                    'Lancer'
                ],

                'Nissan': [
                    'Almera',
                    'Sentra',
                    'Sylphy',
                    'Teana',
                    'Leaf'
                ],

                'Hyundai': [
                    'Accent',
                    'Elantra',
                    'Reina',
                    'i10',
                    'Eon'
                ],

                'Suzuki': [
                    'Swift',
                    'Celerio',
                    'Dzire',
                    'Alto',
                    'S-Presso',
                    'Ciaz'
                ],

                'Kia': [
                    'Picanto',
                    'Soluto',
                    'Rio',
                    'Forte'
                ],

                'Mazda': [
                    'Mazda2',
                    'Mazda3',
                    'Mazda6'
                ],

                'Ford': [
                    'Fiesta',
                    'Focus',
                    'Mustang'
                ],

                'MG': [
                    'MG3',
                    'MG4',
                    'MG5',
                    'MG GT'
                ],

                'BYD': [
                    'Dolphin',
                    'Seal',
                    'Seagull'
                ],

                'Chevrolet': [
                    'Spark',
                    'Sail',
                    'Cruze',
                    'Aveo'
                ]

            },


            'SUV': {

                'Toyota': [
                    'Fortuner',
                    'Rush',
                    'RAV4',
                    'Corolla Cross',
                    'Yaris Cross',
                    'Raize',
                    'Land Cruiser',
                    'Land Cruiser Prado',
                    'FJ Cruiser'
                ],

                'Mitsubishi': [
                    'Montero Sport',
                    'Pajero',
                    'ASX',
                    'Outlander',
                    'Xpander Cross'
                ],

                'Ford': [
                    'Everest',
                    'Territory',
                    'Explorer',
                    'EcoSport',
                    'Escape',
                    'Bronco'
                ],

                'Nissan': [
                    'Terra',
                    'X-Trail',
                    'Juke',
                    'Patrol',
                    'Kicks'
                ],

                'Honda': [
                    'CR-V',
                    'HR-V',
                    'BR-V',
                    'WR-V'
                ],

                'Isuzu': [
                    'mu-X',
                    'Alterra'
                ],

                'Hyundai': [
                    'Tucson',
                    'Santa Fe',
                    'Creta',
                    'Palisade',
                    'Kona'
                ],

                'Kia': [
                    'Seltos',
                    'Sportage',
                    'Sorento',
                    'Stonic',
                    'Sonet'
                ],

                'Suzuki': [
                    'Jimny',
                    'Vitara',
                    'XL7'
                ],

                'Mazda': [
                    'CX-3',
                    'CX-5',
                    'CX-8',
                    'CX-9',
                    'CX-30',
                    'CX-60',
                    'CX-90'
                ],

                'Geely': [
                    'Coolray',
                    'Azkarra',
                    'Okavango'
                ],

                'Chery': [
                    'Tiggo 2',
                    'Tiggo 5X',
                    'Tiggo 7 Pro',
                    'Tiggo 8 Pro'
                ],

                'MG': [
                    'ZS',
                    'HS',
                    'RX5',
                    'One'
                ],

                'GAC': [
                    'Emzoom',
                    'Emkoo',
                    'GS3',
                    'GS4',
                    'GS8'
                ],

                'BYD': [
                    'Atto 3',
                    'Seal U',
                    'Sealion 6'
                ],

                'Chevrolet': [
                    'Trailblazer',
                    'Captiva',
                    'Tracker'
                ],

                'Subaru': [
                    'Forester',
                    'XV',
                    'Crosstrek',
                    'Outback'
                ]

            },


            'Van': {

                'Toyota': [
                    'Hiace',
                    'Grandia',
                    'Super Grandia',
                    'Commuter',
                    'Alphard',
                    'Innova',
                    'Avanza',
                    'Veloz',
                    'Lite Ace'
                ],

                'Nissan': [
                    'Urvan',
                    'NV350 Urvan',
                    'Grand Livina'
                ],

                'Hyundai': [
                    'Starex',
                    'Grand Starex',
                    'Staria',
                    'Stargazer',
                    'H-100'
                ],

                'Mitsubishi': [
                    'L300',
                    'Adventure',
                    'Xpander',
                    'Space Gear'
                ],

                'Suzuki': [
                    'APV',
                    'Ertiga',
                    'Every',
                    'Carry'
                ],

                'Kia': [
                    'Carnival',
                    'Carens'
                ],

                'Foton': [
                    'View Transvan',
                    'View Traveller'
                ],

                'Maxus': [
                    'G10',
                    'G50',
                    'V80'
                ],

                'Honda': [
                    'Mobilio',
                    'Odyssey'
                ],

                'GAC': [
                    'M6 Pro',
                    'M8',
                    'GN6',
                    'GN8'
                ],

                'Isuzu': [
                    'Crosswind'
                ]

            },


            'Pickup truck': {

                'Toyota': [
                    'Hilux',
                    'Tamaraw'
                ],

                'Ford': [
                    'Ranger',
                    'Ranger Raptor',
                    'F-150'
                ],

                'Mitsubishi': [
                    'Strada',
                    'Triton'
                ],

                'Nissan': [
                    'Navara',
                    'Frontier'
                ],

                'Isuzu': [
                    'D-Max'
                ],

                'Mazda': [
                    'BT-50'
                ],

                'Chevrolet': [
                    'Colorado',
                    'Silverado'
                ],

                'GWM': [
                    'Cannon'
                ],

                'JAC': [
                    'T8',
                    'T9'
                ],

                'Foton': [
                    'Thunder',
                    'Tunland'
                ],

                'Maxus': [
                    'T60',
                    'T90'
                ],

                'Suzuki': [
                    'Carry'
                ],

                'BYD': [
                    'Shark 6'
                ]

            }

        }

    };


    /*
    |--------------------------------------------------------------------------
    | DOM ELEMENTS
    |--------------------------------------------------------------------------
    */

    const form = document.getElementById(
        'fm-vehicle-form'
    );

    if (!form) {
        return;
    }

    const categoryInputs = Array.from(
        form.querySelectorAll(
            'input[name="vehicle_category"]'
        )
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

    const otherBrandWrapper = document.getElementById(
        'fm-other-brand-wrapper'
    );

    const otherBrandInput = document.getElementById(
        'fm-other-brand'
    );

    const otherModelWrapper = document.getElementById(
        'fm-other-model-wrapper'
    );

    const otherModelInput = document.getElementById(
        'fm-other-model'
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

    const OTHER_VALUE = '__other__';


    /*
    |--------------------------------------------------------------------------
    | RESTORE OLD VALUES AFTER VALIDATION ERROR
    |--------------------------------------------------------------------------
    */

    const savedType = @json(old('vehicle_type', ''));

    const savedBrand = @json(old('brand', ''));

    const savedModel = @json(old('model', ''));


    /*
    |--------------------------------------------------------------------------
    | GET SELECTED CATEGORY
    |--------------------------------------------------------------------------
    */

    function selectedCategory() {

        return categoryInputs.find(
            input => input.checked
        )?.value || '';

    }


    /*
    |--------------------------------------------------------------------------
    | SORT DROPDOWN OPTIONS
    |--------------------------------------------------------------------------
    */

    function sortOptions(values) {

        return [...new Set(values)].sort(

            (first, second) =>

                first.localeCompare(
                    second,
                    undefined,
                    {
                        numeric: true,
                        sensitivity: 'base'
                    }
                )

        );

    }


    /*
    |--------------------------------------------------------------------------
    | CREATE DROPDOWN OPTIONS
    |--------------------------------------------------------------------------
    */

    function setOptions(
        select,
        values,
        placeholder,
        includeOther = false,
        otherLabel = 'Other'
    ) {

        select.replaceChildren();

        const defaultOption = new Option(
            placeholder,
            ''
        );

        defaultOption.disabled = true;

        defaultOption.selected = true;

        select.appendChild(defaultOption);


        values.forEach(value => {

            select.appendChild(
                new Option(value, value)
            );

        });


        if (includeOther) {

            select.appendChild(

                new Option(
                    otherLabel,
                    OTHER_VALUE
                )

            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | HANDLE CUSTOM BRAND
    |--------------------------------------------------------------------------
    */

    function toggleCustomBrand(clear = true) {

        const isOther =
            brandSelect.value === OTHER_VALUE;

        otherBrandWrapper.hidden = !isOther;

        otherBrandInput.disabled = !isOther;

        otherBrandInput.required = isOther;

        if (isOther) {

            brandSelect.removeAttribute('name');

            otherBrandInput.name = 'brand';

        } else {

            brandSelect.name = 'brand';

            otherBrandInput.removeAttribute('name');

            if (clear) {

                otherBrandInput.value = '';

            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | HANDLE CUSTOM MODEL
    |--------------------------------------------------------------------------
    */

    function toggleCustomModel(clear = true) {

        const isOther =
            modelSelect.value === OTHER_VALUE;

        otherModelWrapper.hidden = !isOther;

        otherModelInput.disabled = !isOther;

        otherModelInput.required = isOther;

        if (isOther) {

            modelSelect.removeAttribute('name');

            otherModelInput.name = 'model';

        } else {

            modelSelect.name = 'model';

            otherModelInput.removeAttribute('name');

            if (clear) {

                otherModelInput.value = '';

            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE VEHICLE TYPES
    |--------------------------------------------------------------------------
    */

    function updateVehicleTypes(restore = false) {

        const category = selectedCategory();

        const types = Object.keys(
            vehicleCatalog[category] || {}
        );

        setOptions(

            typeSelect,

            types,

            'Select vehicle type'

        );

        typeSelect.disabled = types.length === 0;


        if (restore && types.includes(savedType)) {

            typeSelect.value = savedType;

        }


        updateBrands(restore);

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE VEHICLE BRANDS
    |--------------------------------------------------------------------------
    */

    function updateBrands(restore = false) {

        const category = selectedCategory();

        const type = typeSelect.value;

        const brands = sortOptions(

            Object.keys(

                vehicleCatalog[category]?.[type] || {}

            )

        );


        setOptions(

            brandSelect,

            brands,

            'Select brand',

            Boolean(type),

            'Other Brand'

        );


        brandSelect.disabled = !type;


        if (restore && savedBrand && type) {

            const matchingBrand = brands.find(

                brand =>

                    brand.toLowerCase() ===
                    String(savedBrand).toLowerCase()

            );


            if (matchingBrand) {

                brandSelect.value = matchingBrand;

            } else {

                brandSelect.value = OTHER_VALUE;

                otherBrandInput.value = savedBrand;

            }

        }


        toggleCustomBrand(!restore);

        updateModels(restore);

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE VEHICLE MODELS
    |--------------------------------------------------------------------------
    */

    function updateModels(restore = false) {

        const category = selectedCategory();

        const type = typeSelect.value;

        const brand = brandSelect.value;


        const models = sortOptions(

            vehicleCatalog[category]?.[type]?.[brand]
                || []

        );


        setOptions(

            modelSelect,

            models,

            'Select model',

            Boolean(brand),

            'Other Model'

        );


        modelSelect.disabled = !brand;


        /*
        |--------------------------------------------------------------------------
        | AUTOMATICALLY SELECT OTHER MODEL
        |--------------------------------------------------------------------------
        */

        if (brand === OTHER_VALUE) {

            modelSelect.value = OTHER_VALUE;

        }


        /*
        |--------------------------------------------------------------------------
        | RESTORE PREVIOUS MODEL
        |--------------------------------------------------------------------------
        */

        if (restore && savedModel && brand) {

            const matchingModel = models.find(

                model =>

                    model.toLowerCase() ===
                    String(savedModel).toLowerCase()

            );


            if (matchingModel) {

                modelSelect.value = matchingModel;

            } else {

                modelSelect.value = OTHER_VALUE;

                otherModelInput.value = savedModel;

            }

        }


        toggleCustomModel(!restore);

    }


    /*
    |--------------------------------------------------------------------------
    | CATEGORY CHANGE
    |--------------------------------------------------------------------------
    */

    categoryInputs.forEach(input => {

        input.addEventListener('change', function () {

            otherBrandInput.value = '';

            otherModelInput.value = '';

            updateVehicleTypes();

        });

    });


    /*
    |--------------------------------------------------------------------------
    | VEHICLE TYPE CHANGE
    |--------------------------------------------------------------------------
    */

    typeSelect.addEventListener('change', function () {

        otherBrandInput.value = '';

        otherModelInput.value = '';

        updateBrands();

    });


    /*
    |--------------------------------------------------------------------------
    | BRAND CHANGE
    |--------------------------------------------------------------------------
    */

    brandSelect.addEventListener('change', function () {

        otherBrandInput.value = '';

        otherModelInput.value = '';

        toggleCustomBrand();

        updateModels();

        if (brandSelect.value === OTHER_VALUE) {

            otherBrandInput.focus();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | MODEL CHANGE
    |--------------------------------------------------------------------------
    */

    modelSelect.addEventListener('change', function () {

        toggleCustomModel();

        if (modelSelect.value === OTHER_VALUE) {

            otherModelInput.focus();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | PLATE NUMBER FORMATTING
    |--------------------------------------------------------------------------
    */

    plateInput.addEventListener('input', function () {

        const start = this.selectionStart;

        const end = this.selectionEnd;

        this.value = this.value.toUpperCase();

        this.setSelectionRange(start, end);

    });


    /*
    |--------------------------------------------------------------------------
    | FORM SUBMISSION
    |--------------------------------------------------------------------------
    */

    form.addEventListener('submit', function (event) {

        if (submitButton.disabled) {

            event.preventDefault();

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | VALIDATE CUSTOM BRAND
        |--------------------------------------------------------------------------
        */

        if (brandSelect.value === OTHER_VALUE) {

            otherBrandInput.value =
                otherBrandInput.value.trim();

            if (!otherBrandInput.value) {

                event.preventDefault();

                otherBrandInput.reportValidity();

                return;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | VALIDATE CUSTOM MODEL
        |--------------------------------------------------------------------------
        */

        if (modelSelect.value === OTHER_VALUE) {

            otherModelInput.value =
                otherModelInput.value.trim();

            if (!otherModelInput.value) {

                event.preventDefault();

                otherModelInput.reportValidity();

                return;

            }

        }


        plateInput.value =
            plateInput.value.trim().toUpperCase();


        if (!form.checkValidity()) {

            event.preventDefault();

            form.reportValidity();

            return;

        }


        /*
        |--------------------------------------------------------------------------
        | PREVENT DOUBLE SUBMISSION
        |--------------------------------------------------------------------------
        */

        submitButton.disabled = true;

        submitText.textContent = 'Adding vehicle...';

    });


    /*
    |--------------------------------------------------------------------------
    | RESTORE BUTTON AFTER BROWSER BACK NAVIGATION
    |--------------------------------------------------------------------------
    */

    window.addEventListener('pageshow', function (event) {

        if (event.persisted) {

            submitButton.disabled = false;

            submitText.textContent = 'Add Vehicle';

        }

    });


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE DROPDOWNS
    |--------------------------------------------------------------------------
    */

    updateVehicleTypes(true);


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE LUCIDE ICONS
    |--------------------------------------------------------------------------
    */

    if (window.lucide) {

        window.lucide.createIcons();

    }

});

</script>

@endsection