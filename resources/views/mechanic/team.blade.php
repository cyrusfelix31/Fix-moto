@extends('layouts.app')
@section('title', 'Mechanic Team')
@section('page_title', 'Mechanic Team')

@section('content')

<style>

    .fm-team-success {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 16px 20px;
        margin-bottom: 20px;
        background: #ecfdf3;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        color: #166534;
        font-size: 14px;
        font-weight: 600;
        animation: fmSuccessEnter .25s ease;
    }

    .fm-team-success-content {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .fm-team-success-content svg {
        width: 21px;
        height: 21px;
        flex-shrink: 0;
    }

    .fm-team-success-close {
        display: grid;
        place-items: center;
        background: transparent;
        border: none;
        color: #166534;
        cursor: pointer;
        padding: 5px;
        border-radius: 6px;
    }

    .fm-team-success-close:hover {
        background: #dcfce7;
    }

    .fm-team-success-close svg {
        width: 18px;
        height: 18px;
    }

    .fm-team-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .fm-team-specializations {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        max-width: 300px;
    }

    .fm-team-specialization {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        background: #f8faf9;
        border: 1px solid #e2e8e5;
        border-radius: 6px;
        color: #374151;
        font-size: 12px;
        font-weight: 500;
    }

    @keyframes fmSuccessEnter {

        from {
            opacity: 0;
            transform: translateY(-8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }

    }

    @media (prefers-reduced-motion: reduce) {

        .fm-team-success {
            animation: none;
        }

    }

</style>

<div class="page mechanic-page sp-page">

    {{-- SUCCESS NOTIFICATION --}}

    @if(session('success'))

        <div class="fm-team-success"
             id="fm-team-success"
             role="status">

            <div class="fm-team-success-content">

                <i data-lucide="circle-check"></i>

                <span>
                    {{ session('success') }}
                </span>

            </div>

            <button type="button"
                    class="fm-team-success-close"
                    id="fm-team-success-close"
                    aria-label="Close notification">

                <i data-lucide="x"></i>

            </button>

        </div>

    @endif


    {{-- VALIDATION ERRORS --}}

    @if($errors->any())

        <div class="sp-error" role="alert">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif


    {{-- MECHANIC TEAM --}}

    <section class="sp-card">

        <div class="sp-heading">

            <div>

                <h2>Mechanic Team</h2>

                <p class="sp-muted">

                    {{ $profile->active_members_count }}

                    active of

                    {{ $teamMembers->count() }}

                    registered mechanics

                </p>

            </div>

            @if($teamMembers->count() < 50)

                <a href="{{ route(
                    'mechanic.shop-profile',
                    ['add_member' => 1]
                ) }}"
                   class="sp-button sp-primary">

                    <i data-lucide="user-plus"></i>

                    Add Mechanic

                </a>

            @endif

        </div>


        {{-- MAXIMUM MECHANIC LIMIT --}}

        @if($teamMembers->count() >= 50)

            <p class="sp-muted"
               style="margin-bottom:15px">

                Maximum of 50 mechanics per shop
                has been reached.

            </p>

        @endif


        {{-- MECHANIC TABLE --}}

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>Mechanic</th>

                        <th>Contact Number</th>

                        <th>Specialization</th>

                        <th>Experience</th>

                        <th>Status</th>

                        <th>Active Requests</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($teamMembers as $member)

                        @php

                            $specializations =
                                $member->specializationList();

                        @endphp

                        <tr>

                            {{-- MECHANIC NAME AND PHOTO --}}

                            <td>

                                <div class="sp-owner-profile"
                                     style="margin:0">

                                    <div class="sp-avatar">

                                        @if($member->profile_picture)

                                            <img
                                                src="{{ route(
                                                    'mechanic.shop-profile.members.photo',
                                                    $member
                                                ) }}"
                                                alt="Mechanic profile picture">

                                        @else

                                            <i data-lucide="user-round"></i>

                                        @endif

                                    </div>

                                    <strong>

                                        {{ $member->name }}

                                    </strong>

                                </div>

                            </td>


                            {{-- CONTACT NUMBER --}}

                            <td>

                                {{ $member->phone
                                    ?: 'Not provided' }}

                            </td>


                            {{-- SPECIALIZATION --}}

                            <td>

                                @if(count($specializations) > 0)

                                    <div class="fm-team-specializations">

                                        @foreach($specializations as $service)

                                            <span class="fm-team-specialization">

                                                {{ \App\Services\ShopServiceCatalog::label(
                                                    $service
                                                ) }}

                                            </span>

                                        @endforeach

                                    </div>

                                @else

                                    <span class="sp-muted">

                                        General Mechanic

                                    </span>

                                @endif

                            </td>


                            {{-- YEARS OF EXPERIENCE --}}

                            <td>

                                @if($member->years_of_experience !== null)

                                    {{ $member->years_of_experience }}

                                    {{ $member->years_of_experience == 1
                                        ? 'year'
                                        : 'years' }}

                                @else

                                    Not provided

                                @endif

                            </td>


                            {{-- MECHANIC STATUS --}}

                            <td>

                                @if(!$member->is_active)

                                    <span class="sp-status inactive">

                                        Inactive

                                    </span>

                                @elseif(
                                    $member->is_away_for_dispatch
                                    && $member->active_request_count === 0
                                )

                                    <span class="sp-status busy">
                                        Awaiting Return
                                    </span>

                                @elseif(
                                    $member->is_away_for_dispatch
                                    || $member->active_request_count > 0
                                )

                                    <span class="sp-status busy">
                                        Dispatched
                                    </span>

                                @elseif(
                                    !$availableMemberIds->contains(
                                        $member->id
                                    )
                                )

                                    <span class="sp-status busy">

                                        Appointment Reserved / Busy

                                    </span>

                                @else

                                    <span class="sp-status active">

                                        Available

                                    </span>

                                @endif

                            </td>


                            {{-- ACTIVE REQUESTS --}}

                            <td>

                                {{ $member->active_request_count }}

                            </td>


                            {{-- MECHANIC ACTIONS --}}

                            <td>

                                <div class="fm-team-actions">

                                    @if(
                                        $member->is_away_for_dispatch
                                        && $member->active_request_count === 0
                                    )

                                        <form
                                            method="POST"
                                            action="{{ route(
                                                'mechanic.team.confirm-return',
                                                $member
                                            ) }}"
                                            onsubmit="return confirm('Confirm that this mechanic has physically returned to the shop?')"
                                        >

                                            @csrf

                                            <button
                                                type="submit"
                                                class="sp-button"
                                                style="
                                                    background:#15803d;
                                                    color:#ffffff;
                                                    border:1px solid #15803d;
                                                    border-radius:8px;
                                                    padding:10px 14px;
                                                    font-weight:700;
                                                "
                                            >

                                                Confirm Return to Shop

                                            </button>

                                        </form>

                                    @elseif($member->is_away_for_dispatch)

                                        <small style="
                                            color:#b45309;
                                            font-weight:600;
                                        ">
                                            Mechanic is currently deployed.
                                        </small>

                                    @endif


                                    {{-- EDIT MECHANIC --}}

                                    <a href="{{ route(
                                        'mechanic.shop-profile',
                                        ['edit_member' => $member->id]
                                    ) }}"
                                       class="sp-button sp-outline">

                                        <i data-lucide="pencil"></i>

                                        Edit

                                    </a>


                                    {{-- ACTIVATE OR DEACTIVATE --}}

                                    <form method="POST"
                                          action="{{ route(
                                              'mechanic.team.toggle',
                                              $member
                                          ) }}">

                                        @csrf

                                        <button
                                            type="submit"
                                            class="sp-button sp-outline"
                                            @disabled(
                                                $member->is_active
                                                && (
                                                    $member->active_request_count > 0
                                                    || $member->is_away_for_dispatch
                                                )
                                            )>

                                            {{ $member->is_active
                                                ? 'Deactivate'
                                                : 'Activate' }}

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="sp-muted"
                                style="
                                    text-align:center;
                                    padding:35px;
                                ">

                                No mechanics registered yet.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>


<script>

    document.addEventListener('DOMContentLoaded', function () {

        const notification =
            document.getElementById('fm-team-success');

        const closeButton =
            document.getElementById('fm-team-success-close');

        if (notification && closeButton) {

            closeButton.addEventListener('click', function () {

                notification.remove();

            });

        }

    });

</script>

@endsection