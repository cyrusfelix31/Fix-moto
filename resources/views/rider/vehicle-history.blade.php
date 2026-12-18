@extends('layouts.app')

@section('title', 'Vehicle Service History - FixMoto')

@section('page_title', 'Vehicle Service History')

@section('content')

<style>

#fm-vehicle-history {
    --primary: #c50912;
    --text: #171717;
    --muted: #64748b;
    --border: #e5e7eb;

    display: grid;
    gap: 22px;
    width: 100%;
    min-width: 0;
    max-width: 1400px;
    margin: 0 auto;
    color: var(--text);
}

#fm-vehicle-history * {
    box-sizing: border-box;
}

/* BACK BUTTON */

#fm-vehicle-history .vh-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 16px;
    border: 1px solid var(--border);
    border-radius: 9px;
    background: #ffffff;
    color: #334155;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    width: fit-content;
}

#fm-vehicle-history .vh-back:hover {
    color: var(--primary);
    border-color: var(--primary);
}

/* VEHICLE INFORMATION */

#fm-vehicle-history .vh-hero {
    display: flex;
    align-items: center;
    gap: 24px;
    padding: 30px;
    border-radius: 20px;
    background: linear-gradient(
        120deg,
        #171717,
        #252525,
        #400c0c
    );
    color: #ffffff;
}

#fm-vehicle-history .vh-vehicle-icon {
    display: grid;
    place-items: center;
    width: 85px;
    height: 85px;
    flex-shrink: 0;
    background: rgba(255,255,255,.09);
    color: #ff5252;
    border-radius: 20px;
}

#fm-vehicle-history .vh-vehicle-icon svg {
    width: 43px;
    height: 43px;
}

#fm-vehicle-history .vh-kicker {
    color: #ff5555;
    font-size: 11px;
    letter-spacing: 1.6px;
    font-weight: 800;
    margin-bottom: 9px;
}

#fm-vehicle-history .vh-hero h1 {
    margin: 0 0 9px;
    font-size: clamp(24px,4vw,35px);
    font-weight: 800;
    color: #ffffff;
    overflow-wrap: anywhere;
}

#fm-vehicle-history .vh-hero p {
    margin: 0;
    color: #d1d5db;
    font-size: 14px;
}

#fm-vehicle-history .vh-vehicle-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 16px;
}

#fm-vehicle-history .vh-meta-tag {
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.1);
    border-radius: 7px;
    color: #ffffff;
    font-size: 12px;
    padding: 7px 11px;
}

/* SUMMARY CARDS */

#fm-vehicle-history .vh-stats {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 16px;
}

#fm-vehicle-history .vh-stat {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 22px;
    min-width: 0;
}

#fm-vehicle-history .vh-stat-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

#fm-vehicle-history .vh-stat-header span {
    color: var(--muted);
    font-size: 12px;
    font-weight: 700;
}

#fm-vehicle-history .vh-stat-icon {
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    border-radius: 10px;
    background: #fee2e2;
    color: var(--primary);
}

#fm-vehicle-history .vh-stat-icon.green {
    background: #dcfce7;
    color: #15803d;
}

#fm-vehicle-history .vh-stat strong {
    display: block;
    font-size: 32px;
    font-weight: 800;
    margin-top: 15px;
}

/* HISTORY PANEL */

#fm-vehicle-history .vh-panel {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 25px;
    min-width: 0;
}

#fm-vehicle-history .vh-heading h2 {
    margin: 0 0 7px;
    font-size: 21px;
    font-weight: 800;
}

#fm-vehicle-history .vh-heading p {
    margin: 0;
    color: var(--muted);
    font-size: 13px;
}

/* FILTERS */

#fm-vehicle-history .vh-filters {
    display: flex;
    flex-wrap: wrap;
    align-items: end;
    gap: 13px;
    margin: 24px 0;
}

#fm-vehicle-history .vh-field {
    flex: 1 1 170px;
    min-width: 0;
}

#fm-vehicle-history .vh-field label {
    display: block;
    margin-bottom: 7px;
    font-size: 12px;
    font-weight: 700;
}

#fm-vehicle-history .vh-field select {
    width: 100%;
    height: 44px;
    padding: 0 12px;
    background: #ffffff;
    color: #171717;
    border: 1px solid #dfe3e8;
    border-radius: 9px;
    font-size: 13px;
}

#fm-vehicle-history .vh-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    min-height: 44px;
    border-radius: 9px;
    padding: 0 18px;
    border: 0;
    background: var(--primary);
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

#fm-vehicle-history .vh-btn.reset {
    background: #f1f5f9;
    color: #334155;
}

/* HISTORY RECORD CARDS */

#fm-vehicle-history .vh-records {
    display: grid;
    gap: 16px;
}

#fm-vehicle-history .vh-record {
    padding: 22px;
    border: 1px solid var(--border);
    border-radius: 14px;
    background: #ffffff;
}

#fm-vehicle-history .vh-record-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

#fm-vehicle-history .vh-record-title {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

#fm-vehicle-history .vh-service-icon {
    display: grid;
    place-items: center;
    flex-shrink: 0;
    width: 47px;
    height: 47px;
    border-radius: 12px;
    background: #fff1f2;
    color: var(--primary);
}

#fm-vehicle-history .vh-record-title h3 {
    font-size: 17px;
    font-weight: 750;
    margin: 0 0 5px;
    overflow-wrap: anywhere;
}

#fm-vehicle-history .vh-reference {
    font-size: 12px;
    color: var(--muted);
}

#fm-vehicle-history .vh-type {
    display: inline-flex;
    margin-top: 8px;
    padding: 5px 9px;
    border-radius: 6px;
    background: #f1f5f9;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
}

#fm-vehicle-history .vh-status {
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    background: #f1f5f9;
    color: #475569;
}

#fm-vehicle-history .vh-status.completed {
    background: #dcfce7;
    color: #166534;
}

#fm-vehicle-history .vh-status.pending {
    background: #fef3c7;
    color: #92400e;
}

#fm-vehicle-history .vh-status.cancelled {
    background: #fee2e2;
    color: #b91c1c;
}

#fm-vehicle-history .vh-divider {
    height: 1px;
    background: var(--border);
    margin: 20px 0;
}

#fm-vehicle-history .vh-details {
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 18px;
}

#fm-vehicle-history .vh-detail {
    min-width: 0;
}

#fm-vehicle-history .vh-detail span {
    display: block;
    color: var(--muted);
    font-size: 12px;
    margin-bottom: 7px;
}

#fm-vehicle-history .vh-detail strong {
    font-size: 13px;
    font-weight: 650;
    overflow-wrap: anywhere;
}

#fm-vehicle-history .vh-record-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
}

#fm-vehicle-history .vh-record-link {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: var(--primary);
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

/* EMPTY STATE */

#fm-vehicle-history .vh-empty {
    padding: 50px 20px;
    text-align: center;
    color: var(--muted);
}

#fm-vehicle-history .vh-empty svg {
    width: 45px;
    height: 45px;
    color: #94a3b8;
    margin: 0 auto 15px;
}

#fm-vehicle-history .vh-empty h3 {
    color: #334155;
    margin: 0 0 8px;
}

#fm-vehicle-history .vh-results {
    color: var(--muted);
    font-size: 12px;
    margin-bottom: 15px;
}

/* RESPONSIVE */

@media (max-width: 1250px) {

    #fm-vehicle-history .vh-stats,
    #fm-vehicle-history .vh-details {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

@media (max-width: 650px) {

    #fm-vehicle-history {
        gap: 15px;
    }

    #fm-vehicle-history .vh-hero {
        padding: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    #fm-vehicle-history .vh-vehicle-icon {
        width: 55px;
        height: 55px;
    }

    #fm-vehicle-history .vh-vehicle-icon svg {
        width: 29px;
        height: 29px;
    }

    #fm-vehicle-history .vh-stat {
        padding: 15px;
    }

    #fm-vehicle-history .vh-stat strong {
        font-size: 27px;
    }

    #fm-vehicle-history .vh-panel,
    #fm-vehicle-history .vh-record {
        padding: 16px;
    }

    #fm-vehicle-history .vh-filters {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    #fm-vehicle-history .vh-field {
        grid-column: 1 / -1;
    }

    #fm-vehicle-history .vh-details {
        grid-template-columns: 1fr 1fr;
    }
}

</style>

<div id="fm-vehicle-history">

    {{-- BACK TO VEHICLES --}}

    <a
        href="{{ route('rider.vehicles.index') }}"
        class="vh-back"
    >

        <i data-lucide="arrow-left"></i>

        Back to Vehicles

    </a>

    {{-- SELECTED VEHICLE INFORMATION --}}

    <section class="vh-hero">

        <div class="vh-vehicle-icon">

            <i data-lucide="{{ $vehicle->vehicle_category === 'two_wheeled' ? 'bike' : 'car-front' }}"></i>

        </div>

        <div>

            <div class="vh-kicker">
                FIXMOTO VEHICLE PROFILE
            </div>

            <h1>
                {{ $vehicle->brand }}
                {{ $vehicle->model }}
            </h1>

            <p>
                Complete service history of this vehicle.
            </p>

            <div class="vh-vehicle-meta">

                <span class="vh-meta-tag">
                    {{ $vehicle->vehicle_type }}
                </span>

                <span class="vh-meta-tag">
                    {{ $vehicle->year }}
                </span>

                <span class="vh-meta-tag">
                    {{ $vehicle->plate_number ?: 'No plate number' }}
                </span>

                <span class="vh-meta-tag">

                    {{ $vehicle->vehicle_category === 'two_wheeled'
                        ? 'Two-Wheels'
                        : 'Four-Wheels' }}

                </span>

            </div>

        </div>

    </section>

    {{-- VEHICLE STATISTICS --}}

    <section class="vh-stats">

        @foreach([
            [
                'Total Service Records',
                $total,
                'clipboard-list',
                ''
            ],
            [
                'Completed Repairs',
                $completed,
                'circle-check',
                'green'
            ],
            [
                'Request Help',
                $roadsideCount,
                'siren',
                ''
            ],
            [
                'Appointments',
                $appointmentCount,
                'calendar-days',
                ''
            ],
        ] as [$label, $value, $icon, $color])

            <article class="vh-stat">

                <div class="vh-stat-header">

                    <span>{{ $label }}</span>

                    <div class="vh-stat-icon {{ $color }}">

                        <i data-lucide="{{ $icon }}"></i>

                    </div>

                </div>

                <strong>
                    {{ number_format($value) }}
                </strong>

            </article>

        @endforeach

    </section>

    
    {{-- FM_PROBLEM_HISTORY_SECTION --}}

    <style>

        #fm-vehicle-history .vp-list {
            display: grid;
            gap: 12px;
            margin-top: 24px;
        }

        #fm-vehicle-history .vp-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 18px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #ffffff;
            transition: background .2s;
        }

        #fm-vehicle-history .vp-item:hover {
            background: #fafafa;
        }

        #fm-vehicle-history .vp-info {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        #fm-vehicle-history .vp-icon {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #fff1f2;
            color: #c50912;
        }

        #fm-vehicle-history .vp-icon svg {
            width: 23px;
            height: 23px;
        }

        #fm-vehicle-history .vp-name {
            margin: 0;
            font-size: 15px;
            font-weight: 750;
            color: #171717;
            overflow-wrap: anywhere;
        }

        #fm-vehicle-history .vp-number {
            font-size: 13px;
            font-weight: 600;
            color: #94a3b8;
        }

        #fm-vehicle-history .vp-total {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
            font-size: 13px;
            color: #64748b;
        }

        #fm-vehicle-history .vp-empty {
            padding: 45px 20px;
            text-align: center;
            color: #64748b;
        }

        #fm-vehicle-history .vp-empty-icon {
            display: grid;
            place-items: center;
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            background: #f1f5f9;
            border-radius: 18px;
            color: #94a3b8;
        }

        #fm-vehicle-history .vp-empty h3 {
            margin: 0 0 8px;
            color: #334155;
            font-size: 17px;
        }

        @media (max-width: 650px) {

            #fm-vehicle-history .vp-item {
                padding: 13px;
            }

            #fm-vehicle-history .vp-icon {
                width: 36px;
                height: 36px;
            }

            #fm-vehicle-history .vp-name {
                font-size: 14px;
            }
        }

    </style>

    <section class="vh-panel">

        <div class="vh-heading">

            <h2>Service History</h2>

            <p>
                Previously reported problems and services
                for this vehicle.
            </p>

        </div>

        <div class="vp-list">

            @forelse($vehicleProblems as $problem)

                <article class="vp-item">

                    <div class="vp-info">

                        <div class="vp-icon">

                            <i data-lucide="wrench"></i>

                        </div>

                        <h3 class="vp-name">

                            {{ $problem }}

                        </h3>

                    </div>

                    <span class="vp-number">

                        {{ str_pad(
                            $loop->iteration,
                            2,
                            '0',
                            STR_PAD_LEFT
                        ) }}

                    </span>

                </article>

            @empty

                <div class="vp-empty">

                    <div class="vp-empty-icon">

                        <i data-lucide="clipboard-list"></i>

                    </div>

                    <h3>No Recorded Problems</h3>

                    <p>
                        This vehicle has no reported
                        problems or service records yet.
                    </p>

                </div>

            @endforelse

        </div>

        @if($vehicleProblems->isNotEmpty())

            <div class="vp-total">

                Total recorded problem and service types:

                <strong>
                    {{ $vehicleProblems->count() }}
                </strong>

            </div>

        @endif

    </section>
</div>

@endsection