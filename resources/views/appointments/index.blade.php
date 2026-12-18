
@extends($role === 'admin' ? 'admin.layouts.admin' : 'layouts.app')

@section('title', 'Appointments')
@section('page_title', 'Appointments')

@section('content')

@include('appointments.styles')

<div class="apt-page">

    <div class="apt-head">

        <div>

            <small>
                FIXMOTO / SCHEDULED SERVICES
            </small>

            <h1>
                {{ $role === 'mechanic'
                    ? 'Appointment Requests'
                    : 'Appointments' }}
            </h1>

            <p>
                {{ $role === 'rider'
                    ? 'Manage bookings at your preferred mechanic shop.'
                    : 'Monitor scheduled repair bookings.' }}
            </p>

        </div>

        @if($role === 'rider')

            <a
                class="apt-btn apt-no-print"
                href="{{ route('rider.appointments.create') }}"
            >
                + Book appointment
            </a>

        @endif

    </div>

    @if($errors->any())

        <div class="apt-error" role="alert">
            {{ $errors->first() }}
        </div>

    @endif

    {{-- MECHANIC SHOP SCHEDULE SETTINGS --}}

    @if($role === 'mechanic')

        <details class="apt-card apt-no-print">

            <summary style="cursor: pointer; font-weight: 700">

                Appointment availability and schedule

            </summary>

            <form
                method="POST"
                action="{{ route('mechanic.appointments.settings') }}"
                style="margin-top: 12px"
            >

                @csrf

                <label for="enabled">

                    Accept new appointments

                </label>

                <select name="enabled" id="enabled">

                    <option
                        value="1"
                        @selected($profile->appointments_enabled)
                    >
                        Enabled
                    </option>

                    <option
                        value="0"
                        @selected(!$profile->appointments_enabled)
                    >
                        Disabled
                    </option>

                </select>

                <label>Booking days</label>

                <div class="apt-grid">

                    @foreach([
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                        7 => 'Sunday'
                    ] as $i => $day)

                        <label class="apt-choice">

                            <input
                                type="checkbox"
                                name="days[]"
                                value="{{ $i }}"
                                @checked(
                                    in_array(
                                        $i,
                                        array_map(
                                            'intval',
                                            $profile->appointment_days
                                            ?? [1,2,3,4,5,6,7]
                                        )
                                    )
                                )
                            >

                            {{ $day }}

                        </label>

                    @endforeach

                </div>

                <label>
                    Available hourly slots (PHT)
                </label>

                <div class="apt-grid">

                    @foreach([
                        '08:00',
                        '09:00',
                        '10:00',
                        '11:00',
                        '13:00',
                        '14:00',
                        '15:00',
                        '16:00'
                    ] as $slot)

                        <label class="apt-choice">

                            <input
                                type="checkbox"
                                name="slots[]"
                                value="{{ $slot }}"
                                @checked(
                                    in_array(
                                        $slot,
                                        $profile->appointment_slots
                                        ?? [
                                            '08:00',
                                            '09:00',
                                            '10:00',
                                            '11:00',
                                            '13:00',
                                            '14:00',
                                            '15:00',
                                            '16:00'
                                        ]
                                    )
                                )
                            >

                            {{ $slot }}

                        </label>

                    @endforeach

                </div>

                <p>

                    One booking per slot.
                    Changes apply to new requests only.

                </p>

                <button class="apt-btn">
                    Save schedule
                </button>

            </form>

        </details>

    @endif

    {{-- APPOINTMENT FILTERS --}}

    <section class="apt-card apt-no-print">

        <form
            class="apt-filter"
            method="GET"
            action="{{ route($role . '.appointments') }}"
        >

            <div>

                <label for="apt-search">
                    Search bookings
                </label>

                <input
                    id="apt-search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Reference, shop, rider or vehicle"
                >

            </div>

            <div>

                <label for="apt-status">
                    Status
                </label>

                <select
                    name="status"
                    id="apt-status"
                >

                    <option value="">
                        All statuses
                    </option>

                    @foreach([
                        'pending',
                        'confirmed',
                        'declined',
                        'checked_in',
                        'repairing',
                        'awaiting_completion',
                        'completed',
                        'cancelled',
                        'expired',
                        'no_show'
                    ] as $s)

                        <option
                            value="{{ $s }}"
                            @selected(request('status') === $s)
                        >

                            {{ ucfirst(str_replace('_', ' ', $s)) }}

                        </option>

                    @endforeach

                </select>

            </div>

            <button class="apt-btn">
                Apply
            </button>

            <a
                class="apt-btn secondary"
                href="{{ route($role . '.appointments') }}"
            >
                Reset
            </a>

        </form>

    </section>

    {{-- PRINT APPOINTMENTS --}}

    <div class="apt-head">

        <p>
            {{ $records->total() }}
            matching appointment(s)
        </p>

        <a
            class="apt-btn secondary apt-no-print"
            href="{{ route(
                $role . '.appointments',
                array_merge(
                    request()->only('status', 'search'),
                    ['print' => 1]
                )
            ) }}"
            target="_blank"
            rel="noopener"
        >
            Print appointment report
        </a>

    </div>

    {{-- APPOINTMENT RECORDS --}}

    @forelse($records as $a)

        <section class="apt-card">

            <div class="apt-head">

                <div>

                    <h2 style="margin: 0">

                        {{ implode(
                            ', ',
                            array_map(
                                fn ($s) =>
                                    \App\Services\ShopServiceCatalog::label($s),
                                $a->services
                            )
                        ) }}

                    </h2>

                    <p>{{ $a->reference }}</p>

                </div>

                <span class="apt-status {{ $a->status }}">

                    {{ ucfirst(str_replace('_', ' ', $a->status)) }}

                </span>

            </div>

            <div class="apt-meta">

                <div>

                    <small>Appointment schedule</small>

                    <strong>

                        {{ $a->scheduled_at->format('M d, Y · h:i A') }}

                        PHT

                    </strong>

                </div>

                <div>

                    <small>Vehicle</small>

                    <strong>

                        {{ $a->vehicle?->brand }}

                        {{ $a->vehicle?->model }}

                    </strong>

                </div>

                <div>

                    <small>Mechanic shop</small>

                    <strong>

                        {{ $a->shop?->shop_name }}

                    </strong>

                    <p>
                        {{ $a->shop?->service_address }}
                    </p>

                </div>

                <div>

                    <small>Rider</small>

                    <strong>
                        {{ $a->rider?->name }}
                    </strong>

                </div>

                <div>

                    <small>Assigned mechanic</small>

                    <strong>
                        {{ $a->member?->name ?? 'Not assigned' }}
                    </strong>

                </div>

                <div>

                    <small>Notes</small>

                    {{ $a->notes ?: 'None' }}

                </div>

            </div>

            @if($a->reason)

                <p>

                    <strong>Reason:</strong>

                    {{ $a->reason }}

                </p>

            @endif

            {{-- ACCEPT OR DECLINE APPOINTMENT --}}

            @if(
                $role === 'mechanic'
                && $a->status === 'pending'
            )

                <div class="apt-actions apt-no-print">

                    <form
                        method="POST"
                        action="{{ route('mechanic.appointments.update', $a) }}"
                    >

                        @csrf
                        @method('PATCH')

                        <input
                            type="hidden"
                            name="action"
                            value="confirm"
                        >

                        <label for="member-{{ $a->id }}">

                            Assign qualified mechanic

                        </label>

                        <select
                            name="member_id"
                            id="member-{{ $a->id }}"
                            required
                        >

                            <option value="">
                                Choose mechanic
                            </option>

                            @foreach(
                                $profile->activeMembers->filter(
                                    fn ($m) =>
                                        \App\Services\ShopServiceMatcher::memberIsQualified(
                                            $m,
                                            $a->services
                                        )
                                ) as $m
                            )

                                <option value="{{ $m->id }}">

                                    {{ $m->name }}

                                </option>

                            @endforeach

                        </select>

                        <button class="apt-btn green">

                            Accept appointment

                        </button>

                    </form>

                    <form
                        method="POST"
                        action="{{ route('mechanic.appointments.update', $a) }}"
                    >

                        @csrf
                        @method('PATCH')

                        <input
                            type="hidden"
                            name="action"
                            value="decline"
                        >

                        <label>

                            Decline reason

                            <input
                                name="reason"
                                required
                                maxlength="500"
                            >

                        </label>

                        <button class="apt-btn">
                            Decline
                        </button>

                    </form>

                </div>

            {{-- MECHANIC SERVICE PROGRESS --}}

            @elseif(
                $role === 'mechanic'
                && in_array(
                    $a->status,
                    [
                        'confirmed',
                        'checked_in',
                        'repairing'
                    ]
                )
            )

                @php

                    $action = match($a->status) {

                        'confirmed' => 'check_in',

                        'checked_in' => 'start',

                        default => 'finish',

                    };

                @endphp

                <form
                    class="apt-no-print"
                    method="POST"
                    action="{{ route('mechanic.appointments.update', $a) }}"
                >

                    @csrf
                    @method('PATCH')

                    <input
                        type="hidden"
                        name="action"
                        value="{{ $action }}"
                    >

                    <button class="apt-btn green">

                        {{ match($action) {

                            'check_in' => 'Confirm check-in',

                            'start' => 'Start repair',

                            default => 'Mark repair finished',

                        } }}

                    </button>

                </form>

            {{-- RIDER COMPLETION CONFIRMATION --}}

            @elseif(
                $role === 'rider'
                && $a->status === 'awaiting_completion'
            )

                <form
                    class="apt-no-print"
                    method="POST"
                    action="{{ route('rider.appointments.update', $a) }}"
                >

                    @csrf
                    @method('PATCH')

                    <input
                        type="hidden"
                        name="action"
                        value="complete"
                    >

                    <button class="apt-btn green">

                        Confirm completed repair

                    </button>

                </form>

            @endif

            {{-- CANCEL APPOINTMENT --}}

            {{-- FM_SHARED_CANCEL_PENDING_ONLY --}}

            @if(
                (
                    $role === 'rider'
                    && $a->status === 'pending'
                )
                ||
                (
                    $role === 'mechanic'
                    && in_array(
                        $a->status,
                        ['pending', 'confirmed'],
                        true
                    )
                )
            )

                <form
                    class="apt-no-print"
                    method="POST"
                    action="{{ route($role . '.appointments.update', $a) }}"
                    style="margin-top: 12px"
                >

                    @csrf
                    @method('PATCH')

                    <input
                        type="hidden"
                        name="action"
                        value="cancel"
                    >

                    <label>

                        Cancellation reason

                        <input
                            name="reason"
                            required
                            maxlength="500"
                        >

                    </label>

                    <button class="apt-btn secondary">

                        Cancel appointment

                    </button>

                </form>

            @endif

        </section>

    @empty

        <section
            class="apt-card"
            style="text-align: center"
        >

            <h2>No appointments found</h2>

            <p>
                Try another filter or book a new service.
            </p>

        </section>

    @endforelse

    <div class="apt-no-print">

        {{ $records->links() }}

    </div>

</div>

@endsection
