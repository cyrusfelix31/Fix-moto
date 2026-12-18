@extends('layouts.app')

@section('title', 'Service History')
@section('page_title', 'Service History')

@push('styles')

<style>
    .history-page {
        width: 100%;
        min-width: 0;
        padding: 28px;
        box-sizing: border-box;
        color: #171717;
    }

    .history-header {
        margin-bottom: 26px;
    }

    .history-kicker {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.5px;
        color: #c90000;
        margin-bottom: 8px;
    }

    .history-header h1 {
        font-size: 28px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .history-header p {
        margin: 0;
        color: #737373;
        font-size: 14px;
        line-height: 1.6;
    }

    .history-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .history-card {
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 16px;
        padding: 22px;
        min-width: 0;
        box-shadow: 0 4px 18px rgba(0,0,0,.035);
        transition: box-shadow .2s ease;
    }

    .history-card:hover {
        box-shadow: 0 6px 22px rgba(0,0,0,.07);
    }

    .history-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .history-service {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .history-service-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: #fff0f0;
        color: #c90000;
        flex-shrink: 0;
    }

    .history-service-icon svg {
        width: 23px;
        height: 23px;
    }

    .history-service h2 {
        font-size: 17px;
        font-weight: 750;
        margin: 0 0 6px;
        overflow-wrap: anywhere;
    }

    .history-reference {
        font-size: 12px;
        color: #737373;
        overflow-wrap: anywhere;
    }

    .history-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .history-status svg {
        width: 14px;
        height: 14px;
    }

    .history-status.completed {
        background: #dcfce7;
        color: #15803d;
    }

    .history-status.cancelled {
        background: #fee2e2;
        color: #b91c1c;
    }

    .history-status.expired {
        background: #f3f4f6;
        color: #525252;
    }

    .history-divider {
        height: 1px;
        background: #eeeeee;
        margin: 20px 0;
    }

    .history-details {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .history-detail {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        min-width: 0;
    }

    .history-detail > svg {
        width: 18px;
        height: 18px;
        color: #737373;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .history-detail div {
        min-width: 0;
    }

    .history-detail-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: #737373;
        margin-bottom: 6px;
    }

    .history-detail-value {
        display: block;
        color: #262626;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .history-card-footer {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #eeeeee;
    }

    .history-view-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 42px;
        padding: 11px 17px;
        border: 1px solid #dddddd;
        border-radius: 10px;
        background: #ffffff;
        color: #404040;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-sizing: border-box;
        transition: all .2s ease;
    }

    .history-view-button:hover {
        color: #c90000;
        border-color: #c90000;
        background: #fff7f7;
    }

    .history-view-button svg {
        width: 16px;
        height: 16px;
    }

    .history-empty {
        padding: 65px 20px;
        background: #ffffff;
        border: 1px solid #e5e5e5;
        border-radius: 16px;
        text-align: center;
    }

    .history-empty-icon {
        display: grid;
        place-items: center;
        width: 76px;
        height: 76px;
        margin: 0 auto 20px;
        background: #f5f5f5;
        color: #a3a3a3;
        border-radius: 22px;
    }

    .history-empty-icon svg {
        width: 34px;
        height: 34px;
    }

    .history-empty h2 {
        font-size: 19px;
        font-weight: 750;
        margin: 0 0 8px;
    }

    .history-empty p {
        color: #737373;
        font-size: 14px;
        margin: 0 0 22px;
        line-height: 1.6;
    }

    .history-request-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #c90000;
        color: #ffffff;
        border-radius: 10px;
        padding: 13px 20px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .history-request-button:hover {
        background: #a60000;
        color: #ffffff;
    }

    .history-request-button svg {
        width: 17px;
        height: 17px;
    }

    .history-pagination {
        margin-top: 25px;
    }

    @@media (max-width: 1000px) {
        .history-details {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @@media (max-width: 768px) {
        .history-page {
            padding: 20px;
        }

        .history-card {
            padding: 18px;
        }

        .history-header h1 {
            font-size: 24px;
        }
    }

    @@media (max-width: 480px) {
        .history-page {
            padding: 14px;
        }

        .history-card {
            padding: 15px;
            border-radius: 12px;
        }

        .history-details {
            grid-template-columns: 1fr;
            gap: 17px;
        }

        .history-service h2 {
            font-size: 15px;
        }

        .history-service-icon {
            width: 42px;
            height: 42px;
        }

        .history-view-button {
            width: 100%;
        }
    }
</style>

@endpush

@section('content')

@php
    $durationLabel = function ($seconds) {

        if ($seconds === null) {
            return 'Not recorded';
        }

        $seconds = (int) $seconds;

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $remaining = $seconds % 60;

        if ($hours > 0) {
            return $hours . ' hr ' . $minutes . ' min';
        }

        if ($minutes > 0) {
            return $minutes . ' min ' . $remaining . ' sec';
        }

        return $remaining . ' sec';
    };
@endphp

<div class="history-page">

    {{-- PAGE HEADER --}}

    <div class="history-header">

        <div class="history-kicker">
            SERVICE TRANSACTIONS
        </div>

        <h1>Service History</h1>

        <p>
            View your previous roadside assistance requests
            and service details.
        </p>

    </div>

    @php
    $historyType = request('type', 'all');

    if (!in_array($historyType, [
        'all',
        'roadside',
        'appointment'
    ], true)) {
        $historyType = 'all';
    }

    $historyTypes = [
        'all' => [
            'label' => 'All Services',
            'icon' => 'layout-grid',
        ],
        'roadside' => [
            'label' => 'Request Service',
            'icon' => 'wrench',
        ],
        'appointment' => [
            'label' => 'Appointments',
            'icon' => 'calendar-days',
        ],
    ];
@endphp

<style>
    .fm-history-filter {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 18px;
        margin-bottom: 24px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
    }

    .fm-history-filter-title {
        font-size: 13px;
        font-weight: 750;
        margin-right: 8px;
        color: #262626;
    }

    .fm-history-filter a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 18px;
        border: 1px solid #dddddd;
        border-radius: 9px;
        background: #ffffff;
        color: #525252;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .fm-history-filter a:hover {
        background: #fff1f1;
        color: #c90000;
        border-color: #c90000;
    }

    .fm-history-filter a.active {
        background: #c90000;
        border-color: #c90000;
        color: #ffffff !important;
    }

    .fm-history-filter svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .fm-history-group-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 22px 0 16px;
        font-size: 18px;
        font-weight: 750;
        color: #171717;
    }

    .fm-history-group-title svg {
        width: 20px;
        height: 20px;
        color: #c90000;
    }

    .fm-history-success {
        padding: 15px 18px;
        margin-bottom: 20px;
        border: 1px solid #bbf7d0;
        border-radius: 10px;
        background: #f0fdf4;
        color: #166534;
        font-size: 13px;
        font-weight: 600;
    }

    .fm-history-error {
        padding: 15px 18px;
        margin-bottom: 20px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    @@media (max-width: 600px) {
        .fm-history-filter {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 7px;
            padding: 12px;
        }

        .fm-history-filter-title {
            grid-column: 1 / -1;
        }

        .fm-history-filter a {
            flex-direction: column;
            text-align: center;
            padding: 10px 5px;
            font-size: 11px;
        }
    }
</style>

@if(session('success'))
    <div class="fm-history-success" role="status">
        {{ session('success') }}
    </div>
@endif

@if($errors->any() || session('error'))
    <div class="fm-history-error" role="alert">

        @if(session('error'))
            <p>{{ session('error') }}</p>
        @endif

        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach

    </div>
@endif

<nav class="fm-history-filter" aria-label="Service type">

    <span class="fm-history-filter-title">
        Service Type
    </span>

    @foreach($historyTypes as $value => $item)

        <a
            href="{{ route('rider.history', ['type' => $value]) }}"
            class="{{ $historyType === $value ? 'active' : '' }}"
            @if($historyType === $value)
                aria-current="page"
            @endif
        >

            <i data-lucide="{{ $item['icon'] }}"></i>

            {{ $item['label'] }}

        </a>

    @endforeach

</nav>

@if(in_array($historyType, ['all', 'appointment'], true))

    @if($historyType === 'all')

        <h2 class="fm-history-group-title">

            <i data-lucide="calendar-days"></i>

            Scheduled Appointments

        </h2>

    @endif

    @include('rider.appointment-history')

@endif

@if(in_array($historyType, ['all', 'roadside'], true))

    @if($historyType === 'all')

        <h2 class="fm-history-group-title">

            <i data-lucide="wrench"></i>

            Roadside Service Requests

        </h2>

    @endif

{{-- HISTORY RECORDS --}}

    <div class="history-list">

        @forelse($records as $record)

            <article class="history-card">

                <div class="history-card-header">

                    <div class="history-service">

                        <div class="history-service-icon">
                            <i data-lucide="wrench"></i>
                        </div>

                        <div>
                            <h2>{{ $record['services'] }}</h2>

                            <span class="history-reference">
                                {{ $record['reference'] }}
                            </span>
                        </div>

                    </div>

                    <span class="history-status {{ $record['status_class'] }}">

                        @if($record['status_class'] === 'completed')
                            <i data-lucide="check-circle"></i>
                        @elseif($record['status_class'] === 'cancelled')
                            <i data-lucide="x-circle"></i>
                        @else
                            <i data-lucide="clock"></i>
                        @endif

                        {{ $record['status'] }}

                    </span>

                </div>

                <div class="history-divider"></div>

                <div class="history-details">

                    {{-- DATE AND TIME --}}

                    <div class="history-detail">

                        <i data-lucide="calendar-days"></i>

                        <div>
                            <span class="history-detail-label">
                                Date and Time
                            </span>

                            <span class="history-detail-value">
                                {{ $record['date'] }}
                                {{ $record['time'] }}
                            </span>
                        </div>

                    </div>

                    {{-- VEHICLE --}}

                    <div class="history-detail">

                        <i data-lucide="car-front"></i>

                        <div>
                            <span class="history-detail-label">
                                Vehicle
                            </span>

                            <span class="history-detail-value">
                                {{ $record['vehicle'] }}
                            </span>
                        </div>

                    </div>

                    {{-- LOCATION --}}

                    <div class="history-detail">

                        <i data-lucide="map-pin"></i>

                        <div>
                            <span class="history-detail-label">
                                Service Location
                            </span>

                            <span class="history-detail-value">
                                {{ $record['barangay'] }},
                                {{ $record['city'] }}
                            </span>
                        </div>

                    </div>

                    {{-- MECHANIC SHOP --}}

                    <div class="history-detail">

                        <i data-lucide="store"></i>

                        <div>
                            <span class="history-detail-label">
                                Mechanic Shop
                            </span>

                            <span class="history-detail-value">
                                {{ $record['shop'] }}
                            </span>
                        </div>

                    </div>

                    {{-- ASSIGNED MECHANIC --}}

                    <div class="history-detail">

                        <i data-lucide="user-round"></i>

                        <div>
                            <span class="history-detail-label">
                                Assigned Mechanic
                            </span>

                            <span class="history-detail-value">
                                {{ $record['mechanic'] }}
                            </span>
                        </div>

                    </div>

                    {{-- WAITING TIME --}}

                    <div class="history-detail">

                        <i data-lucide="clock"></i>

                        <div>
                            <span class="history-detail-label">
                                Arrival Waiting Time
                            </span>

                            <span class="history-detail-value">
                                {{ $durationLabel($record['wait']) }}
                            </span>
                        </div>

                    </div>

                </div>

                {{-- VIEW DETAILS --}}

                @if(
                    \Illuminate\Support\Facades\Route::has(
                        'rider.requests.show'
                    )
                )

                    <div class="history-card-footer">

                        <a href="{{ route(
                                'rider.requests.show',
                                $record['id']
                            ) }}"
                           class="history-view-button">

                            View Details

                            <i data-lucide="arrow-right"></i>

                        </a>

                    </div>

                @endif

            </article>

        @empty

            <div class="history-empty">

                <div class="history-empty-icon">
                    <i data-lucide="history"></i>
                </div>

                <h2>No service history yet</h2>

                <p>
                    Your previous roadside assistance requests
                    will appear here.
                </p>

                <a href="{{ route('rider.request-help') }}"
                   class="history-request-button">

                    <i data-lucide="siren"></i>

                    Request Help

                </a>

            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}

    @if($records->hasPages())

        <div class="history-pagination">
            {{ $records->withQueryString()->links('pagination.fixmoto-history') }}
        </div>

    @endif

@endif

</div>

@endsection

@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {
        window.lucide?.createIcons();
    });
</script>

@endpush