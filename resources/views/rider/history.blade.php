@extends('layouts.app')

@section('title', 'Service History')
@section('page_title', 'Service History')

@section('content')

<style>

    .history-appointment-link {
        display: flex;
        justify-content: flex-end;
        margin: 12px 24px;
    }

    .history-appointment-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: #b90000;
        background: #ffffff;
        border: 1px solid #dddddd;
        border-radius: 9px;
        padding: 11px 16px;
        text-decoration: none;
        font-weight: 700;
        font-size: 13px;
        transition: .2s ease;
    }

    .history-appointment-button:hover {
        background: #fff1f1;
        border-color: #c90000;
        color: #c90000;
    }

    .history-appointment-button svg {
        width: 17px;
        height: 17px;
    }

    .history-appointment-button:focus-visible {
        outline: 2px solid #c90000;
        outline-offset: 3px;
    }

    .history-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        background: #f3f4f6;
        color: #525252;
    }

    .history-status-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .history-status-badge.completed {
        background: #dcfce7;
        color: #15803d;
    }

    .history-status-badge.pending,
    .history-status-badge.offered {
        background: #fef3c7;
        color: #a16207;
    }

    .history-status-badge.accepted,
    .history-status-badge.assigned,
    .history-status-badge.on_the_way {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .history-status-badge.arrived,
    .history-status-badge.diagnosing,
    .history-status-badge.repairing {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .history-status-badge.cancelled,
    .history-status-badge.rejected {
        background: #fee2e2;
        color: #b91c1c;
    }

    .history-status-badge.expired,
    .history-status-badge.no_mechanics {
        background: #f3f4f6;
        color: #525252;
    }

    .history-empty-state {
        padding: 40px 20px;
        text-align: center;
    }

    .history-empty-state svg {
        width: 36px;
        height: 36px;
        color: #a3a3a3;
        margin-bottom: 12px;
    }

    .history-empty-state h3 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .history-empty-state p {
        font-size: 13px;
        color: #737373;
        margin-bottom: 16px;
    }

    .history-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 20px;
        font-size: 13px;
    }

    .history-pagination > div {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .history-pagination a,
    .history-pagination .pagination-disabled {
        display: inline-flex;
        padding: 8px 13px;
        border: 1px solid #dddddd;
        border-radius: 8px;
        background: #ffffff;
        color: #333333;
        text-decoration: none;
        font-weight: 600;
    }

    .history-pagination a:hover {
        background: #fff1f1;
        border-color: #c90000;
        color: #c90000;
    }

    .history-pagination .pagination-disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    @@media (max-width: 600px) {

        .history-appointment-link {
            margin: 12px;
        }

        .history-appointment-button {
            width: 100%;
        }

        .history-pagination {
            justify-content: center;
        }

    }

</style>


{{-- APPOINTMENT HISTORY BUTTON --}}

<div class="history-appointment-link">

    <a
        href="{{ route('rider.appointments') }}"
        class="history-appointment-button"
    >

        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >

            <rect
                x="3"
                y="5"
                width="18"
                height="16"
                rx="2"
            />

            <path d="M16 3v4"/>

            <path d="M8 3v4"/>

            <path d="M3 10h18"/>

            <path d="m9 15 2 2 4-4"/>

        </svg>

        View Appointment History

        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >

            <path d="M5 12h14"/>

            <path d="m12 5 7 7-7 7"/>

        </svg>

    </a>

</div>


<div class="page">

    {{-- BREADCRUMB --}}

    <nav
        class="rider-breadcrumb"
        aria-label="Breadcrumb"
    >

        <ol>

            <li>

                <a href="{{ route('rider.dashboard') }}">

                    Dashboard

                </a>

            </li>

            <li aria-current="page">

                History

            </li>

        </ol>

    </nav>


    {{-- SERVICE HISTORY --}}

    <section class="card">

        <div class="card-header">

            <div>

                <h2>All Service Requests</h2>

                <p class="muted">

                    Track your current and previous
                    roadside assistance requests.

                </p>

            </div>

        </div>


        {{-- SERVICE REQUEST TABLE --}}

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>Reference</th>

                        <th>Vehicle</th>

                        <th>Services</th>

                        <th>Service Status</th>

                        <th>Dispatch Status</th>

                        <th>Date Requested</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($requests as $serviceRequest)

                        @php

                            $serviceStatus =
                                $serviceRequest->service_status
                                ?? 'pending';

                            $dispatchStatus =
                                $serviceRequest->dispatch_status
                                ?? 'pending';

                            $services =
                                $serviceRequest->services;

                            if (is_string($services)) {

                                $decoded = json_decode(
                                    $services,
                                    true
                                );

                                $services = is_array($decoded)
                                    ? $decoded
                                    : [$services];

                            }

                            if (empty($services)) {

                                $services = [
                                    $serviceRequest->issue_category
                                ];

                            }

                            $services = array_filter(
                                (array) $services
                            );

                            $serviceNames = array_map(
                                fn ($service) =>
                                    \App\Services\ShopServiceCatalog::label(
                                        $service
                                    ),
                                $services
                            );

                        @endphp

                        <tr>

                            {{-- REFERENCE NUMBER --}}

                            <td>

                                <a href="{{ route(
                                    'rider.requests.show',
                                    $serviceRequest
                                ) }}">

                                    <strong>

                                        {{ $serviceRequest->reference }}

                                    </strong>

                                </a>

                            </td>


                            {{-- VEHICLE INFORMATION --}}

                            <td>

                                @if($serviceRequest->vehicle)

                                    {{ $serviceRequest->vehicle->brand }}

                                    {{ $serviceRequest->vehicle->model }}

                                    {{ $serviceRequest->vehicle->year }}

                                @else

                                    Vehicle unavailable

                                @endif

                            </td>


                            {{-- REQUESTED SERVICES --}}

                            <td>

                                {{ implode(', ', $serviceNames)
                                    ?: 'Roadside Assistance' }}

                            </td>


                            {{-- SERVICE STATUS --}}

                            <td>

                                <span class="history-status-badge {{ $serviceStatus }}">

                                    {{ $serviceRequest->serviceStatusLabel() }}

                                </span>

                            </td>


                            {{-- DISPATCH STATUS --}}

                            <td>

                                <span class="history-status-badge {{ $dispatchStatus }}">

                                    {{ match($dispatchStatus) {

                                        'pending' =>
                                            'Searching for Mechanic',

                                        'offered' =>
                                            'Waiting for Shop Confirmation',

                                        'assigned' =>
                                            'Accepted',

                                        'accepted' =>
                                            'Accepted',

                                        'no_mechanics' =>
                                            'No Mechanic Available',

                                        'completed' =>
                                            'Completed',

                                        'cancelled' =>
                                            'Cancelled',

                                        'expired' =>
                                            'Expired',

                                        default =>
                                            ucwords(
                                                str_replace(
                                                    '_',
                                                    ' ',
                                                    $dispatchStatus
                                                )
                                            ),

                                    } }}

                                </span>

                            </td>


                            {{-- REQUEST DATE --}}

                            <td>

                                {{ $serviceRequest->created_at?->format(
                                    'M d, Y'
                                ) ?? 'Not recorded' }}

                                <br>

                                <small class="muted">

                                    {{ $serviceRequest->created_at?->format(
                                        'h:i A'
                                    ) }}

                                </small>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6">

                                <div class="history-empty-state">

                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >

                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="9"
                                        />

                                        <path d="M12 7v5l3 2"/>

                                    </svg>

                                    <h3>

                                        No Service Requests Yet

                                    </h3>

                                    <p>

                                        Your submitted roadside
                                        assistance requests
                                        will appear here.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- HISTORY PAGINATION --}}

        @if($requests->hasPages())

            <nav
                class="history-pagination"
                aria-label="History pagination"
            >

                <span>

                    Showing {{ $requests->firstItem() }}

                    to {{ $requests->lastItem() }}

                    of {{ $requests->total() }} records

                </span>

                <div>

                    @if($requests->onFirstPage())

                        <span class="pagination-disabled">

                            Previous

                        </span>

                    @else

                        <a href="{{ $requests->previousPageUrl() }}">

                            Previous

                        </a>

                    @endif


                    <span>

                        Page {{ $requests->currentPage() }}

                        of {{ $requests->lastPage() }}

                    </span>


                    @if($requests->hasMorePages())

                        <a href="{{ $requests->nextPageUrl() }}">

                            Next

                        </a>

                    @else

                        <span class="pagination-disabled">

                            Next

                        </span>

                    @endif

                </div>

            </nav>

        @endif

    </section>

</div>

@endsection
