
@extends('layouts.app')

@section('title', 'Shop Profile')
@section('page_title', 'Shop Profile')

@section('content')

@php

    $selectedServices = \App\Services\ShopServiceCatalog::normalize(
        old('services', $profile->services ?? [])
    );

@endphp


<style>

    /* ==========================================
       VIEW MECHANIC PROFILE MODAL
       ========================================== */

    .fm-member-view {
        width: min(500px, calc(100% - 30px));
        max-height: 90vh;
        border: none;
        border-radius: 22px;
        padding: 0;
        background: #ffffff;
        color: #202925;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .20);
        overflow-y: auto;
    }

    .fm-member-view::backdrop {
        background: rgba(25, 40, 34, .58);
        backdrop-filter: blur(4px);
    }

    .fm-member-view[open] {
        animation: fmViewEnter .22s ease;
    }

    @keyframes fmViewEnter {

        from {
            opacity: 0;
            transform: translateY(10px) scale(.97);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

    }


    /* PROFILE HEADER */

    .fm-view-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 22px 26px;
        border-bottom: 1px solid #e5e7eb;
    }

    .fm-view-header h2 {
        margin: 0;
        font-size: 20px;
        font-weight: 750;
    }


    /* PROFILE BODY */

    .fm-view-body {
        padding: 26px;
    }

    .fm-view-person {
        display: grid;
        justify-items: center;
        text-align: center;
        gap: 12px;
        padding-bottom: 24px;
    }


    /* MECHANIC PROFILE PICTURE */

    .fm-view-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #f0f1f2;
        display: grid;
        place-items: center;
        overflow: hidden;
        border: 3px solid #ffffff;
        box-shadow: 0 3px 15px rgba(0, 0, 0, .08);
    }

    .fm-view-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .fm-view-avatar svg {
        width: 44px;
        height: 44px;
        color: #737b77;
    }

    .fm-view-person h3 {
        margin: 0;
        font-size: 23px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }


    /* PROFILE DETAILS */

    .fm-view-details {
        display: grid;
        gap: 18px;
        padding: 22px 0;
        border-top: 1px solid #e5e7eb;
    }

    .fm-view-detail {
        display: grid;
        gap: 7px;
    }

    .fm-view-detail > span {
        font-size: 13px;
        color: #737b77;
    }

    .fm-view-detail strong {
        font-size: 15px;
        color: #202925;
        overflow-wrap: anywhere;
    }


    /* SPECIALIZATION DISPLAY */

    .fm-specialization-display {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 5px;
    }

    .fm-specialization-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border: 1px solid #f5caca;
        border-radius: 8px;
        background: #fff1f1;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;
        overflow-wrap: anywhere;
        max-width: 100%;
    }

    .fm-specialization-tag svg {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
    }

    .fm-view-specializations {
        display: grid;
        gap: 8px;
        margin-top: 4px;
    }

    .fm-view-specialization-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 13px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: #f8faf9;
        font-size: 14px;
        font-weight: 500;
        color: #202925;
        overflow-wrap: anywhere;
    }

    .fm-view-specialization-item svg {
        width: 18px;
        height: 18px;
        color: #15803d;
        flex-shrink: 0;
    }


    /* SUCCESS MESSAGE */

    .fm-view-success {
        padding: 13px;
        border-radius: 10px;
        background: #e7f3eb;
        color: #145740;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 18px;
        line-height: 1.6;
    }

    .fm-view-success svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }


    /* VIEW PROFILE BUTTONS */

    .fm-view-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .fm-view-actions button {
        min-height: 48px;
    }

    .fm-member-card-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        flex-shrink: 0;
    }

    .fm-member-form button:disabled {
        opacity: .55;
        cursor: not-allowed;
    }


    /* PHOTO PREVIEW */

    .fm-photo-preview {
        width: 85px;
        height: 85px;
        border-radius: 50%;
        object-fit: cover;
        margin: 8px auto;
    }

    .fm-photo-preview[hidden] {
        display: none;
    }


    /* LOADING ANIMATION */

    .fm-save-spinner {
        display: inline-block;
        width: 17px;
        height: 17px;
        border: 2px solid rgba(255, 255, 255, .4);
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: fmSaveSpin .7s linear infinite;
        flex-shrink: 0;
    }

    @keyframes fmSaveSpin {
        to {
            transform: rotate(360deg);
        }
    }


    /* MOBILE RESPONSIVE */

    @media (max-width: 520px) {

        .fm-view-header {
            padding: 18px 20px;
        }

        .fm-view-body {
            padding: 20px;
        }

        .fm-view-person h3 {
            font-size: 20px;
        }

        .fm-view-avatar {
            width: 85px;
            height: 85px;
        }

        .fm-view-actions {
            gap: 8px;
        }

        .fm-specialization-tag {
            font-size: 11px;
            padding: 6px 9px;
        }

    }


    /* ACCESSIBILITY */

    @media (prefers-reduced-motion: reduce) {

        .fm-member-view[open] {
            animation: none;
        }

    }

</style>


<div class="page mechanic-page sp-page">

    {{-- ==========================================
         VALIDATION ERRORS
         ========================================== --}}

    @if($errors->any())

        <div class="sp-error" role="alert">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif


    {{-- ==========================================
         SHOP PROFILE HEADER
         ========================================== --}}

    <section class="sp-card sp-shop-header">

        <div class="sp-shop-icon">

            <i data-lucide="store"></i>

        </div>

        <div class="sp-shop-title">

            <h2>{{ $profile->shop_name }}</h2>

            <p>{{ $profile->service_address }}</p>

            @if(
                $profile->is_verified &&
                in_array(
                    $profile->verification_status,
                    ['fully_verified', 'approved'],
                    true
                )
            )

                <span class="sp-verified">

                    <i data-lucide="badge-check"></i>

                    Verified

                </span>

            @else

                <span class="sp-inactive">

                    {{ ucfirst(
                        str_replace(
                            '_',
                            ' ',
                            $profile->verification_status
                                ?? 'pending_verification'
                        )
                    ) }}

                </span>

            @endif

        </div>

    </section>


    {{-- ==========================================
         OWNER'S INFORMATION
         ========================================== --}}

    <section class="sp-card">

        <div class="sp-heading">

            <h2>Owner's Information</h2>

            <button type="button"
                    class="sp-icon-button"
                    data-open="sp-owner-dialog"
                    aria-label="Edit owner information"
                    title="Edit owner information">

                <i data-lucide="pencil"></i>

            </button>

        </div>

        <div class="sp-owner-profile">

            <div class="sp-avatar sp-avatar-large">

                @if($owner->profile_picture)

                    <img
                        src="{{ route(
                            'mechanic.shop-profile.owner.photo'
                        ) }}"
                        alt="Owner profile picture">

                @else

                    <i data-lucide="user-round"></i>

                @endif

            </div>

            <div>

                <h3>{{ $owner->name }}</h3>

                <p>Shop Owner</p>

                <button type="button"
                        class="sp-text-button"
                        data-open="sp-owner-dialog">

                    Change photo

                </button>

            </div>

        </div>

        <div class="sp-information-grid">

            <div>

                <span>Full name</span>

                <strong>{{ $owner->name }}</strong>

            </div>

            <div>

                <span>Contact number</span>

                <strong>

                    {{ $owner->phone ?? 'Not provided' }}

                </strong>

            </div>

            <div>

                <span>Email</span>

                <strong>{{ $owner->email }}</strong>

            </div>

            <div>

                <span>Role</span>

                <strong>Shop owner</strong>

            </div>

            <div>

                <span>Member since</span>

                <strong>

                    {{ $owner->created_at?->format('M d, Y') }}

                </strong>

            </div>

        </div>

    </section>


    {{-- ==========================================
         MECHANIC INFORMATION
         ========================================== --}}

    <section class="sp-card"
             id="mechanic-information">

        <div class="sp-heading">

            <h2>Mechanic Information</h2>

            <span class="sp-muted">

                {{ $teamMembers->count() }}

                {{ $teamMembers->count() === 1
                    ? 'mechanic'
                    : 'mechanics' }}

            </span>

        </div>

        <div class="sp-member-list">

            @forelse($teamMembers as $member)

                @php

                    $memberSpecializations =
                        $member->specializationList();

                @endphp

                <article class="sp-member-card"
                         id="member-{{ $member->id }}">

                    {{-- MECHANIC PHOTO --}}

                    <div class="sp-avatar">

                        @if($member->profile_picture)

                            <img
                                src="{{ route(
                                    'mechanic.shop-profile.members.photo',
                                    $member
                                ) }}"
                                alt="{{ $member->name }} profile picture">

                        @else

                            <i data-lucide="user-round"></i>

                        @endif

                    </div>


                    {{-- MECHANIC DETAILS --}}

                    <div class="sp-member-info">

                        <h3>{{ $member->name }}</h3>


                        {{-- MULTIPLE SPECIALIZATIONS --}}

                        @if(count($memberSpecializations) > 0)

                            <div class="fm-specialization-display">

                                @foreach($memberSpecializations as $service)

                                    <span class="fm-specialization-tag">

                                        <i data-lucide="wrench"></i>

                                        {{ \App\Services\ShopServiceCatalog::label(
                                            $service
                                        ) }}

                                    </span>

                                @endforeach

                            </div>

                        @else

                            <p>No specialization assigned</p>

                        @endif


                        {{-- CONTACT NUMBER --}}

                        <div class="sp-member-contact"
                             style="margin-top:8px">

                            <i data-lucide="phone"></i>

                            {{ $member->phone
                                ?: 'Contact number not provided' }}

                        </div>


                        {{-- YEARS OF EXPERIENCE --}}

                        @if($member->years_of_experience !== null)

                            <small class="sp-muted">

                                {{ $member->years_of_experience }}

                                {{ $member->years_of_experience === 1
                                    ? 'year'
                                    : 'years' }}

                                of experience

                            </small>

                        @endif


                        {{-- MECHANIC STATUS --}}

                        <div class="sp-member-status">

                            @if(!$member->is_active)

                                <span class="sp-status inactive">

                                    Inactive

                                </span>

                            @elseif($member->active_request_count > 0)

                                <span class="sp-status busy">

                                    On service

                                </span>

                            @else

                                <span class="sp-status active">

                                    Available

                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- VIEW AND EDIT BUTTONS --}}

                    <div class="fm-member-card-actions">

                        <button type="button"
                                class="sp-icon-button"
                                data-open="fm-view-member-{{ $member->id }}"
                                title="View mechanic"
                                aria-label="View {{ $member->name }}">

                            <i data-lucide="eye"></i>

                        </button>

                        <button type="button"
                                class="sp-icon-button"
                                data-open="sp-member-dialog-{{ $member->id }}"
                                title="Edit mechanic"
                                aria-label="Edit {{ $member->name }}">

                            <i data-lucide="pencil"></i>

                        </button>

                    </div>

                </article>

            @empty

                <div class="sp-empty">

                    <i data-lucide="users"></i>

                    <p>No mechanics registered yet.</p>

                </div>

            @endforelse

        </div>


        {{-- ADD MECHANIC BUTTON --}}

        <button type="button"
                class="sp-button sp-primary sp-full"
                data-open="sp-member-dialog-new"
                @disabled($teamMembers->count() >= 50)>

            <i data-lucide="plus"></i>

            Add Mechanic

        </button>


        {{-- MAXIMUM MECHANICS NOTICE --}}

        @if($teamMembers->count() >= 50)

            <p class="sp-muted"
               style="margin-top:10px">

                Maximum of 50 mechanics per shop has been reached.

            </p>

        @endif


        {{-- MANAGE MECHANIC AVAILABILITY --}}

        <a href="{{ route('mechanic.team') }}"
           class="sp-manage-link">

            Manage mechanic availability

            <i data-lucide="arrow-right"></i>

        </a>

    </section>


    {{-- ==========================================
         SHOP SERVICES AND LOCATION FORM
         ========================================== --}}

    <form method="POST"
          action="{{ route(
              'mechanic.shop-profile.details.update'
          ) }}"
          id="sp-main-form"
          class="sp-main-form">

        @csrf


        {{-- SHOP SERVICES --}}

        <section class="sp-card">

            <div class="sp-section-title">

                <h2>Shop Services</h2>

                <p>
                    Manage available repair services.
                </p>

            </div>

            <div id="sp-service-list"
                 class="sp-service-list">

                @foreach($selectedServices as $service)

                    <div class="sp-service-row"
                         data-service="{{ $service }}">

                        <i data-lucide="wrench"></i>

                        <span>

                            {{ \App\Services\ShopServiceCatalog::label(
                                $service
                            ) }}

                        </span>

                        <input type="hidden"
                               name="services[]"
                               value="{{ $service }}">

                        <i data-lucide="circle-check"
                           class="sp-service-check"></i>

                        <button type="button"
                                class="sp-service-remove"
                                data-remove-service
                                aria-label="Remove {{ $service }}"
                                title="Remove service">

                            <i data-lucide="x"></i>

                        </button>

                    </div>

                @endforeach

            </div>


            {{-- EMPTY SERVICES STATE --}}

            <p class="sp-empty-services"
               id="sp-empty-services"
               @if(count($selectedServices) > 0)
                   hidden
               @endif>

                No services selected. Add the repairs
                your shop can provide.

            </p>


            {{-- ADD SERVICE BUTTON --}}

            <button type="button"
                    class="sp-button sp-dashed sp-full"
                    data-open="sp-service-dialog">

                <i data-lucide="plus"></i>

                Add Service

            </button>

            <small class="sp-muted">

                Removing a service disables that service
                for future matching after saving your changes.

            </small>

            <p class="sp-muted"
               style="font-size:12px;margin-top:10px">

                <i data-lucide="info"
                   style="width:14px;height:14px;vertical-align:middle"></i>

                Newly added services will appear in the mechanic
                specialization checklist after saving your shop changes.

            </p>

        </section>


        {{-- ==========================================
             SHOP LOCATION
             ========================================== --}}

        <section class="sp-card">

            <div class="sp-section-title">

                <h2>Shop Location</h2>

            </div>

            <div class="sp-location-address">

                <i data-lucide="map-pin"></i>

                <span id="sp-address-display">

                    {{ old(
                        'service_address',
                        $profile->service_address
                    ) }}

                </span>

            </div>


            {{-- SAVED ADDRESS --}}

            <input type="hidden"
                   id="sp-address"
                   name="service_address"
                   value="{{ old(
                       'service_address',
                       $profile->service_address
                   ) }}">


            {{-- GPS LATITUDE --}}

            <input type="hidden"
                   id="sp-latitude"
                   name="latitude"
                   value="{{ old(
                       'latitude',
                       $profile->latitude
                   ) }}">


            {{-- GPS LONGITUDE --}}

            <input type="hidden"
                   id="sp-longitude"
                   name="longitude"
                   value="{{ old(
                       'longitude',
                       $profile->longitude
                   ) }}">


            {{-- SHOP CONTACT NUMBER --}}

            <label class="sp-field">

                Shop contact number

                <input type="tel"
                       name="shop_phone"
                       maxlength="32"
                       placeholder="Enter shop contact number"
                       value="{{ old(
                           'shop_phone',
                           $profile->shop_phone
                       ) }}">

            </label>


            {{-- UPDATE GPS LOCATION --}}

            <button type="button"
                    id="sp-open-map"
                    class="sp-button sp-soft sp-full">

                <i data-lucide="map-pin"></i>

                Update GPS Location

            </button>

            <p id="sp-location-status"
               class="sp-muted"
               role="status">

                @if(
                    $profile->latitude !== null &&
                    $profile->longitude !== null
                )

                    Shop location is pinned.

                @else

                    No location selected.

                @endif

            </p>

        </section>


        {{-- SAVE SHOP CHANGES --}}

        <button type="submit"
                id="sp-save-button"
                class="sp-button sp-primary sp-full sp-save-button">

            <i data-lucide="save"></i>

            Save Changes

        </button>

    </form>

</div>


{{-- ==========================================
     EDIT OWNER INFORMATION MODAL
     ========================================== --}}

<dialog class="sp-dialog"
        id="sp-owner-dialog"
        aria-labelledby="sp-owner-title">

    <div class="sp-dialog-header">

        <div>

            <h2 id="sp-owner-title">

                Edit Owner Information

            </h2>

            <p>
                Update your account details and photo.
            </p>

        </div>

        <button type="button"
                class="sp-icon-button"
                data-close
                aria-label="Close">

            <i data-lucide="x"></i>

        </button>

    </div>


    <form method="POST"
          action="{{ route(
              'mechanic.shop-profile.owner.details.update'
          ) }}"
          enctype="multipart/form-data"
          class="sp-dialog-form">

        @csrf


        {{-- OWNER FULL NAME --}}

        <label class="sp-field">

            Full name

            <input value="{{ $owner->name }}"
                   readonly>

            <small>

                Registered owner name is protected
                by shop verification.

            </small>

        </label>


        {{-- OWNER EMAIL ADDRESS --}}

        <label class="sp-field">

            Email address

            <input type="email"
                   name="email"
                   value="{{ old(
                       'email',
                       $owner->email
                   ) }}"
                   required
                   maxlength="255">

        </label>


        {{-- OWNER CONTACT NUMBER --}}

        <label class="sp-field">

            Contact number

            <input type="tel"
                   name="phone"
                   value="{{ $owner->phone }}"
                   required
                   maxlength="32">

        </label>


        {{-- OWNER PROFILE PICTURE --}}

        <label class="sp-upload">

            <i data-lucide="upload-cloud"></i>

            <strong>Upload Profile Picture</strong>

            <small>

                JPG, JPEG, PNG or WEBP — Max 5 MB

            </small>

            <input type="file"
                   name="profile_picture"
                   accept=".jpg,.jpeg,.png,.webp">

        </label>


        {{-- OWNER MODAL BUTTONS --}}

        <div class="sp-dialog-actions">

            <button type="button"
                    class="sp-button sp-outline"
                    data-close>

                Cancel

            </button>

            <button type="submit"
                    class="sp-button sp-primary">

                Save Changes

            </button>

        </div>

    </form>

</dialog>


{{-- ==========================================
     ADD AND EDIT MECHANIC MODALS

     This included file contains:
     - Contact number validation
     - Exactly 11 digits
     - Numbers only
     - Specialization checklist
     - Multiple specialization selection
     - Profile picture upload
     - Add and Edit Mechanic forms
     ========================================== --}}

@include('mechanic.mechanic-member-form')


{{-- ==========================================
     VIEW MECHANIC PROFILE MODALS
     ========================================== --}}

@foreach($teamMembers as $member)

    @php

        $memberSpecializations =
            $member->specializationList();

    @endphp

    <dialog class="fm-member-view"
            id="fm-view-member-{{ $member->id }}"
            aria-labelledby="fm-view-title-{{ $member->id }}">

        <div class="fm-view-header">

            <h2 id="fm-view-title-{{ $member->id }}">

                Mechanic Profile

            </h2>

            <button type="button"
                    class="sp-icon-button"
                    data-view-close
                    aria-label="Close mechanic profile">

                <i data-lucide="x"></i>

            </button>

        </div>


        <div class="fm-view-body">

            {{-- MECHANIC PROFILE PICTURE --}}

            <div class="fm-view-person">

                <div class="fm-view-avatar">

                    @if($member->profile_picture)

                        <img
                            src="{{ route(
                                'mechanic.shop-profile.members.photo',
                                $member
                            ) }}"
                            alt="{{ $member->name }} profile picture">

                    @else

                        <i data-lucide="user-round"></i>

                    @endif

                </div>

                <h3>{{ $member->name }}</h3>


                {{-- STATUS --}}

                @if(!$member->is_active)

                    <span class="sp-status inactive">

                        Inactive

                    </span>

                @elseif($member->active_request_count > 0)

                    <span class="sp-status busy">

                        On service

                    </span>

                @else

                    <span class="sp-status active">

                        Available

                    </span>

                @endif

            </div>


            {{-- PROFILE INFORMATION --}}

            <div class="fm-view-details">

                {{-- FULL NAME --}}

                <div class="fm-view-detail">

                    <span>Full name</span>

                    <strong>

                        {{ $member->name }}

                    </strong>

                </div>


                {{-- CONTACT NUMBER --}}

                <div class="fm-view-detail">

                    <span>Contact number</span>

                    <strong>

                        {{ $member->phone
                            ?: 'Not provided' }}

                    </strong>

                </div>


                {{-- MULTIPLE SPECIALIZATIONS --}}

                <div class="fm-view-detail">

                    <span>

                        Specializations

                        ({{ count($memberSpecializations) }})

                    </span>

                    @if(count($memberSpecializations) > 0)

                        <div class="fm-view-specializations">

                            @foreach($memberSpecializations as $service)

                                <div class="fm-view-specialization-item">

                                    <i data-lucide="circle-check"></i>

                                    <span>

                                        {{ \App\Services\ShopServiceCatalog::label(
                                            $service
                                        ) }}

                                    </span>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <strong>

                            No specialization assigned

                        </strong>

                    @endif

                </div>


                {{-- YEARS OF EXPERIENCE --}}

                <div class="fm-view-detail">

                    <span>Years of experience</span>

                    <strong>

                        @if($member->years_of_experience !== null)

                            {{ $member->years_of_experience }}

                            {{ $member->years_of_experience === 1
                                ? 'year'
                                : 'years' }}

                        @else

                            Not provided

                        @endif

                    </strong>

                </div>


                {{-- ACTIVE REQUESTS --}}

                <div class="fm-view-detail">

                    <span>Active requests</span>

                    <strong>

                        {{ $member->active_request_count }}

                    </strong>

                </div>

            </div>


            {{-- SUCCESS MESSAGE AFTER SAVING --}}

            @if(
                session('success') &&
                (string) request('view_member')
                    === (string) $member->id
            )

                <div class="fm-view-success"
                     role="status">

                    <i data-lucide="circle-check"></i>

                    <span>

                        {{ session('success') }}

                    </span>

                </div>

            @endif


            {{-- VIEW PROFILE ACTIONS --}}

            <div class="fm-view-actions">

                <button type="button"
                        class="sp-button sp-outline"
                        data-view-edit="sp-member-dialog-{{ $member->id }}">

                    <i data-lucide="pencil"></i>

                    Edit Profile

                </button>

                <button type="button"
                        class="sp-button sp-primary"
                        data-view-close>

                    Done

                </button>

            </div>

        </div>

    </dialog>

@endforeach


{{-- ==========================================
     ADD SHOP SERVICE MODAL
     ========================================== --}}

<dialog class="sp-dialog"
        id="sp-service-dialog"
        aria-labelledby="sp-service-title">

    <div class="sp-dialog-header">

        <div>

            <h2 id="sp-service-title">

                Add Shop Service

            </h2>

            <p>

                Select an existing service or add
                a custom service.

            </p>

        </div>

        <button type="button"
                class="sp-icon-button"
                data-close
                aria-label="Close">

            <i data-lucide="x"></i>

        </button>

    </div>

    <div class="sp-dialog-form">

        {{-- EXISTING SERVICES --}}

        <label class="sp-field">

            Available services

            <select id="sp-service-select">

                <option value="">

                    Select a service

                </option>

                @foreach($defaultServices as $service)

                    <option value="{{ $service }}">

                        {{ \App\Services\ShopServiceCatalog::label(
                            $service
                        ) }}

                    </option>

                @endforeach

            </select>

        </label>


        {{-- CUSTOM SERVICES --}}

        <label class="sp-field">

            Custom service

            <input type="text"
                   id="sp-custom-service"
                   maxlength="100"
                   placeholder="Example: Change Oil">

        </label>


        {{-- SERVICE VALIDATION ERROR --}}

        <p id="sp-service-error"
           class="sp-form-error"
           role="status">

        </p>


        {{-- ADD SERVICE BUTTONS --}}

        <div class="sp-dialog-actions">

            <button type="button"
                    class="sp-button sp-outline"
                    data-close>

                Cancel

            </button>

            <button type="button"
                    id="sp-add-service"
                    class="sp-button sp-primary">

                Add Service

            </button>

        </div>

    </div>

</dialog>


{{-- ==========================================
     GPS LOCATION MODAL
     ========================================== --}}

<dialog class="sp-dialog sp-map-dialog"
        id="sp-location-dialog"
        aria-labelledby="sp-map-title">

    <div class="sp-dialog-header">

        <div>

            <h2 id="sp-map-title">

                Update GPS Location

            </h2>

            <p>

                Select your shop's location
                within Calapan City.

            </p>

        </div>

        <button type="button"
                class="sp-icon-button"
                data-close
                aria-label="Close">

            <i data-lucide="x"></i>

        </button>

    </div>

    <div class="sp-map-content">

        {{-- ADDRESS SEARCH --}}

        <div class="sp-search-wrapper">

            <input type="search"
                   id="sp-map-search"
                   placeholder="Search barangay, street or landmark"
                   autocomplete="off"
                   aria-label="Search shop address">

            <div id="sp-map-results"
                 class="sp-map-results"
                 hidden>

            </div>

        </div>


        {{-- LEAFLET MAP --}}

        <div id="sp-map"
             class="sp-map"
             aria-label="Calapan City map">

        </div>


        {{-- SELECTED LOCATION --}}

        <div class="sp-map-selection">

            <small>Selected location</small>

            <strong id="sp-selected-address">

                No location selected.

            </strong>

            <div class="sp-map-coordinates">

                <div>

                    <small>Latitude</small>

                    <strong id="sp-selected-latitude">

                        —

                    </strong>

                </div>

                <div>

                    <small>Longitude</small>

                    <strong id="sp-selected-longitude">

                        —

                    </strong>

                </div>

            </div>

        </div>


        {{-- MAP STATUS --}}

        <p id="sp-map-message"
           class="sp-muted"
           role="status">

            Click the map to pin your shop.

        </p>


        {{-- GPS CONFIRMATION BUTTONS --}}

        <div class="sp-dialog-actions">

            <button type="button"
                    class="sp-button sp-outline"
                    data-close>

                Cancel

            </button>

            <button type="button"
                    id="sp-confirm-location"
                    class="sp-button sp-primary"
                    disabled>

                Confirm Location

            </button>

        </div>

    </div>

</dialog>


{{-- ==========================================
     EXISTING SHOP PROFILE CONFIGURATION
     ========================================== --}}

<script type="application/json"
        id="sp-shop-profile-config">

{!! Js::encode([

    'cityBoundary' => $cityBoundary ?? null,

    'serviceLabels' => $serviceLabels,

    'searchUrl' => route(
        'locations.search',
        [],
        false
    ),

    'reverseUrl' => route(
        'locations.reverse',
        [],
        false
    ),

]) !!}

</script>


{{-- EXISTING SHOP PROFILE JAVASCRIPT --}}

<script src="{{ asset('js/shop-profile.js') }}?v=2"
        defer>

</script>


{{-- ==========================================
     AUTOMATIC SAVE AND VIEW MECHANIC
     ========================================== --}}

<script>

window.addEventListener('load', () => {

    const parameters = new URLSearchParams(
        window.location.search
    );

    const viewMemberId = parameters.get(
        'view_member'
    );

    const failedFormId = @json(
        $errors->any()
            ? old('member_form_id')
            : null
    );


    /* ======================================
       OPEN DIALOG SAFELY
       ====================================== */

    function openMemberDialog(id) {

        const dialog = document.getElementById(id);

        if (!dialog) {
            return;
        }

        document.querySelectorAll('dialog[open]')
            .forEach(currentDialog => {

                if (currentDialog !== dialog) {

                    currentDialog.close();

                }

            });

        if (!dialog.open) {

            dialog.showModal();

        }

        window.lucide?.createIcons();

    }


    /* ======================================
       RESTORE FORM AFTER VALIDATION ERROR
       ====================================== */

    if (failedFormId !== null) {

        openMemberDialog(

            'sp-member-dialog-' + failedFormId

        );

    }


    /* ======================================
       AUTOMATICALLY VIEW SAVED MECHANIC
       ====================================== */

    else if (viewMemberId) {

        const viewDialog = document.getElementById(

            'fm-view-member-' + viewMemberId

        );

        if (viewDialog) {

            document.getElementById(

                'member-' + viewMemberId

            )?.scrollIntoView({

                block: 'center'

            });

            openMemberDialog(

                'fm-view-member-' + viewMemberId

            );

        }


        // Remove parameters to prevent the modal
        // from reopening on manual refresh.

        parameters.delete('view_member');

        parameters.delete('edit_member');

        parameters.delete('add_member');

        const queryString = parameters.toString();

        window.history.replaceState(

            {},

            '',

            window.location.pathname +

            (queryString ? '?' + queryString : '') +

            window.location.hash

        );

    }


    /* ======================================
       CLOSE VIEW PROFILE MODAL
       ====================================== */

    document.querySelectorAll(

        '[data-view-close]'

    ).forEach(button => {

        button.addEventListener('click', () => {

            button.closest('dialog')?.close();

        });

    });


    /* ======================================
       EDIT DIRECTLY FROM VIEW PROFILE
       ====================================== */

    document.querySelectorAll(

        '[data-view-edit]'

    ).forEach(button => {

        button.addEventListener('click', () => {

            button.closest('dialog')?.close();

            openMemberDialog(

                button.dataset.viewEdit

            );

        });

    });


    /* ======================================
       PREVENT DUPLICATE FORM SUBMISSION
       ====================================== */

    document.querySelectorAll(

        '.fm-member-form'

    ).forEach(form => {

        form.addEventListener('submit', event => {

            if (event.defaultPrevented) {

                return;

            }

            if (form.dataset.saving === 'true') {

                event.preventDefault();

                return;

            }

            if (!form.checkValidity()) {

                event.preventDefault();

                form.reportValidity();

                return;

            }

            const selectedSpecializations =

                form.querySelectorAll(

                    '[data-specialization]:checked'

                );

            if (selectedSpecializations.length === 0) {

                event.preventDefault();

                return;

            }

            form.dataset.saving = 'true';

            const saveButton = form.querySelector(

                '[data-member-save]'

            );

            if (saveButton) {

                saveButton.disabled = true;

                saveButton.replaceChildren();

                const spinner =
                    document.createElement('span');

                spinner.className = 'fm-save-spinner';

                spinner.setAttribute(
                    'aria-hidden',
                    'true'
                );

                const loadingText =
                    document.createElement('span');

                loadingText.textContent = 'Saving...';

                saveButton.append(

                    spinner,

                    loadingText

                );

            }

        });

    });


    /* ======================================
       PROFILE PICTURE PREVIEW
       ====================================== */

    document.querySelectorAll(

        '[data-member-photo]'

    ).forEach(input => {

        const preview = input.closest('label')

            ?.querySelector('[data-photo-preview]');

        const originalSource =

            preview?.getAttribute('src') || '';

        input.addEventListener('change', () => {

            const file = input.files[0];

            if (!preview) {

                return;

            }

            // Restore the old photo if no file is selected.

            if (!file) {

                if (originalSource) {

                    preview.src = originalSource;

                    preview.hidden = false;

                } else {

                    preview.removeAttribute('src');

                    preview.hidden = true;

                }

                return;

            }

            const allowedTypes = [

                'image/jpeg',

                'image/png',

                'image/webp'

            ];

            if (

                !allowedTypes.includes(file.type) ||

                file.size > 5 * 1024 * 1024

            ) {

                input.value = '';

                if (originalSource) {

                    preview.src = originalSource;

                    preview.hidden = false;

                } else {

                    preview.removeAttribute('src');

                    preview.hidden = true;

                }

                return;

            }

            const reader = new FileReader();

            reader.onload = event => {

                if (input.files[0] !== file) {

                    return;

                }

                preview.src = event.target.result;

                preview.hidden = false;

            };

            reader.readAsDataURL(file);

        });

    });


    /* ======================================
       CLICK OUTSIDE TO CLOSE VIEW MODAL
       ====================================== */

    document.querySelectorAll(

        '.fm-member-view'

    ).forEach(dialog => {

        dialog.addEventListener('click', event => {

            if (event.target !== dialog) {

                return;

            }

            const rect = dialog.getBoundingClientRect();

            const outside =

                event.clientX < rect.left ||

                event.clientX > rect.right ||

                event.clientY < rect.top ||

                event.clientY > rect.bottom;

            if (outside) {

                dialog.close();

            }

        });

    });


    /* ======================================
       RESTORE SAVE BUTTON AFTER BACK NAVIGATION
       ====================================== */

    window.addEventListener('pageshow', event => {

        if (!event.persisted) {

            return;

        }

        document.querySelectorAll(

            '.fm-member-form[data-saving="true"]'

        ).forEach(form => {

            delete form.dataset.saving;

            const saveButton = form.querySelector(

                '[data-member-save]'

            );

            const memberId = form.querySelector(

                '[name="member_form_id"]'

            )?.value;

            if (saveButton) {

                saveButton.textContent =

                    memberId === 'new'

                        ? 'Add Mechanic'

                        : 'Save Changes';

            }

            const phone = form.querySelector(

                '[data-member-phone]'

            );

            phone?.dispatchEvent(

                new Event('input', {

                    bubbles: true

                })

            );

        });

    });


    /* ======================================
       INITIALIZE LUCIDE ICONS
       ====================================== */

    window.lucide?.createIcons();

});

</script>

@endsection
