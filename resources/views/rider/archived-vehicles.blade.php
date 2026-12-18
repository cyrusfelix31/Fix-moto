@extends('layouts.app')

@section('title', 'Archived Vehicles - FixMoto')

@section('page_title', 'Archived Vehicles')

@section('content')

{{-- FM_ARCHIVED_VEHICLES_PAGE --}}

<style>

#fm-archive-page {
    display: grid;
    gap: 20px;
    width: 100%;
    min-width: 0;
    color: #171717;
}

#fm-archive-page * {
    box-sizing: border-box;
}

#fm-archive-page .archive-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

#fm-archive-page h1 {
    font-size: 28px;
    font-weight: 800;
    margin: 0 0 7px;
}

#fm-archive-page p {
    color: #64748b;
    font-size: 13px;
    margin: 0;
}

#fm-archive-page .archive-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    padding: 7px;
    border: 1px solid #e5e7eb;
    background: #fff;
    border-radius: 12px;
    width: fit-content;
}

#fm-archive-page .archive-tab {
    padding: 11px 18px;
    border-radius: 8px;
    color: #475569;
    text-decoration: none;
    font-weight: 700;
    font-size: 13px;
}

#fm-archive-page .archive-tab.active {
    background: #c50912;
    color: #fff;
}

#fm-archive-page .archive-list {
    display: grid;
    gap: 14px;
}

#fm-archive-page .archive-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 18px;
    padding: 22px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 15px;
}

#fm-archive-page .archive-info {
    display: flex;
    flex: 1;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

#fm-archive-page .archive-icon {
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 53px;
    height: 53px;
    background: #f1f5f9;
    color: #64748b;
    border-radius: 12px;
}

#fm-archive-page .archive-info h2 {
    font-size: 17px;
    font-weight: 800;
    margin: 0 0 7px;
    overflow-wrap: anywhere;
}

#fm-archive-page .archive-meta {
    margin-top: 6px;
    font-size: 12px;
    color: #64748b;
}

#fm-archive-page .archive-status {
    display: inline-flex;
    padding: 5px 9px;
    background: #f1f5f9;
    color: #475569;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    margin-top: 9px;
}

#fm-archive-page .archive-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

#fm-archive-page .archive-history {
    color: #c50912;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

#fm-archive-page .restore-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 15px;
    background: #fff;
    color: #15803d;
    border: 1px solid #86efac;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

#fm-archive-page .restore-btn:hover {
    background: #f0fdf4;
}

#fm-archive-page .restore-btn svg {
    width: 17px;
    height: 17px;
}

#fm-archive-page .archive-empty {
    padding: 55px 22px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    text-align: center;
}

#fm-archive-page .archive-empty .archive-icon {
    margin: 0 auto 15px;
    width: 65px;
    height: 65px;
}

#fm-archive-page .archive-empty h2 {
    font-size: 19px;
    margin: 0 0 8px;
}

#fm-archive-page .archive-success {
    padding: 14px 18px;
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
    border-radius: 10px;
    font-size: 13px;
}

@media (max-width: 650px) {

    #fm-archive-page .archive-card {
        padding: 16px;
    }

    #fm-archive-page .archive-info {
        flex-basis: 100%;
    }

    #fm-archive-page .archive-actions {
        width: 100%;
        justify-content: space-between;
        padding-top: 12px;
        border-top: 1px solid #e5e7eb;
    }
}

</style>

<div id="fm-archive-page">

    <div class="archive-header">

        <div>
            <h1>Archived Vehicles</h1>

            <p>
                View or restore your archived vehicles.
            </p>
        </div>

    </div>

    <nav class="archive-tabs">

        <a
            class="archive-tab"
            href="{{ route('rider.vehicles.index') }}"
        >
            Active Vehicles
        </a>

        <a
            class="archive-tab active"
            href="{{ route('rider.vehicles.archived') }}"
        >
            Archived ({{ $vehicles->count() }})
        </a>

    </nav>

    @if(session('success'))

        <div class="archive-success" role="status">

            {{ session('success') }}

        </div>

    @endif

    <div class="archive-list">

        @forelse($vehicles as $vehicle)

            <article class="archive-card">

                <div class="archive-info">

                    <div class="archive-icon">

                        <i data-lucide="{{ $vehicle->vehicle_category === 'two_wheeled' ? 'bike' : 'car-front' }}"></i>

                    </div>

                    <div>

                        <h2>

                            {{ $vehicle->brand }}
                            {{ $vehicle->model }}

                        </h2>

                        <p>

                            {{ $vehicle->vehicle_category === 'two_wheeled' ? 'Two-Wheels' : 'Four-Wheels' }}

                            &bull;

                            {{ $vehicle->vehicle_type }}

                            &bull;

                            {{ $vehicle->year }}

                        </p>

                        <div class="archive-meta">

                            Plate Number:

                            {{ $vehicle->plate_number ?: 'Not specified' }}

                        </div>

                        <span class="archive-status">
                            Archived
                        </span>

                    </div>

                </div>

                <div class="archive-actions">

                    <a
                        class="archive-history"
                        href="{{ route('rider.vehicles.history', $vehicle->id) }}"
                    >

                        View Service History

                    </a>

                    <form
                        method="POST"
                        action="{{ route('rider.vehicles.archive.update', $vehicle->id) }}"
                        data-fm-vehicle-confirm="restore"
                        data-fm-vehicle-name="{{ trim($vehicle->brand . ' ' . $vehicle->model . ' ' . $vehicle->year) }}"
                        data-fm-vehicle-plate="{{ $vehicle->plate_number ?: 'No plate number' }}"
                    >

                        @csrf
                        @method('PATCH')

                        <input
                            type="hidden"
                            name="action"
                            value="restore"
                        >

                        <button
                            type="submit"
                            class="restore-btn"
                        >

                            <i data-lucide="archive-restore"></i>

                            Restore

                        </button>

                    </form>

                </div>

            </article>

        @empty

            <div class="archive-empty">

                <div class="archive-icon">

                    <i data-lucide="archive"></i>

                </div>

                <h2>No Archived Vehicles</h2>

                <p>
                    Vehicles you archive will appear here.
                </p>

            </div>

        @endforelse

    </div>

</div>

@include('rider.partials.vehicle-confirmation')

@endsection