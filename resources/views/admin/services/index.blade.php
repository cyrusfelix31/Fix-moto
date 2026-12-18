@extends('admin.layouts.app')

@section('title', 'Services - FixMoto')
@section('page_title', 'Services')

@section('content')

<style>

#fm-services {
    --red: #c50912;
    --muted: #64748b;
    --border: #e5e7eb;
    display: grid;
    gap: 22px;
    min-width: 0;
    width: 100%;
    color: #171717;
}

#fm-services * {
    box-sizing: border-box;
}

#fm-services .svc-hero {
    padding: 32px;
    border-radius: 20px;
    background: linear-gradient(
        120deg,
        #171717,
        #242424,
        #400b0b
    );
    color: white;
}

#fm-services .svc-kicker {
    color: #ff4b4b;
    letter-spacing: 2px;
    font-size: 12px;
    font-weight: 800;
    margin: 0 0 12px;
}

#fm-services .svc-hero h1 {
    color: white;
    font-size: clamp(26px, 4vw, 38px);
    margin: 0 0 10px;
    font-weight: 800;
}

#fm-services .svc-hero p:last-child {
    color: #d1d5db;
    margin: 0;
}

#fm-services .svc-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
}

#fm-services .svc-stat,
#fm-services .svc-panel {
    background: #ffffff;
    border: 1px solid var(--border);
    border-radius: 18px;
    box-shadow: 0 4px 14px rgba(0,0,0,.04);
    min-width: 0;
}

#fm-services .svc-stat {
    padding: 22px;
}

#fm-services .svc-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: var(--muted);
    font-weight: 700;
}

#fm-services .svc-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    color: var(--red);
    background: #fee2e2;
    flex-shrink: 0;
}

#fm-services .svc-icon.green {
    color: #15803d;
    background: #dcfce7;
}

#fm-services .svc-stat strong {
    display: block;
    font-size: 34px;
    font-weight: 800;
    margin: 14px 0 6px;
}

#fm-services .svc-stat small {
    color: var(--muted);
    font-size: 12px;
}

#fm-services .svc-panel {
    padding: 24px;
}

#fm-services .svc-heading {
    margin-bottom: 22px;
}

#fm-services .svc-heading h2 {
    font-size: 20px;
    font-weight: 800;
    margin: 0 0 6px;
}

#fm-services .svc-heading p {
    margin: 0;
    color: var(--muted);
    font-size: 13px;
}

#fm-services .svc-bars {
    display: grid;
    gap: 20px;
}

#fm-services .svc-bar-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 8px;
    font-size: 14px;
}

#fm-services .svc-bar-label span {
    color: var(--muted);
    font-size: 12px;
}

#fm-services .svc-track {
    height: 10px;
    background: #f1f1f1;
    border-radius: 20px;
    overflow: hidden;
}

#fm-services .svc-fill {
    height: 100%;
    background: linear-gradient(
        90deg,
        #ed111b,
        #99070d
    );
    border-radius: 20px;
}

#fm-services .svc-table-wrap {
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 12px;
}

#fm-services table {
    width: 100%;
    min-width: 680px;
    border-collapse: collapse;
    font-size: 13px;
}

#fm-services th {
    background: #f8fafc;
    color: #475569;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

#fm-services td,
#fm-services th {
    padding: 15px 16px;
    vertical-align: top;
}

#fm-services td {
    border-top: 1px solid #edf0f2;
}

#fm-services tbody tr:hover {
    background: #fafafa;
}

#fm-services .svc-link {
    color: #b91c1c;
    font-weight: 700;
    text-decoration: underline;
}

#fm-services .svc-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    max-width: 480px;
}

#fm-services .svc-tag {
    display: inline-flex;
    padding: 5px 9px;
    background: #f1f5f9;
    color: #334155;
    border-radius: 7px;
    font-size: 11px;
}

#fm-services .svc-badge {
    display: inline-flex;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
    background: #f1f5f9;
    color: #475569;
}

#fm-services .svc-badge.green {
    background: #dcfce7;
    color: #166534;
}

#fm-services .svc-badge.red {
    background: #fee2e2;
    color: #b91c1c;
}

#fm-services .svc-badge.amber {
    background: #fef3c7;
    color: #92400e;
}

#fm-services .svc-filters {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr auto;
    gap: 12px;
    align-items: end;
    margin-bottom: 20px;
}

#fm-services .svc-field {
    min-width: 0;
}

#fm-services .svc-field label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 7px;
}

#fm-services .svc-field input,
#fm-services .svc-field select {
    width: 100%;
    min-width: 0;
    height: 44px;
    padding: 0 12px;
    border-radius: 9px;
    border: 1px solid #dfe3e8;
    color: #171717;
    background: white;
    font-size: 13px;
}

#fm-services input:focus,
#fm-services select:focus {
    outline: 2px solid #fca5a5;
    border-color: var(--red);
}

#fm-services .svc-actions {
    display: flex;
    gap: 8px;
}

#fm-services .svc-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    height: 44px;
    padding: 0 16px;
    background: var(--red);
    color: white;
    border: 0;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
}

#fm-services .svc-btn.reset {
    background: #f1f5f9;
    color: #334155;
}

#fm-services .svc-note {
    font-size: 12px;
    color: var(--muted);
    margin: 12px 0 0;
}

#fm-services .svc-empty {
    text-align: center;
    color: var(--muted);
    padding: 30px;
}

#fm-services #service-directory {
    scroll-margin-top: 20px;
}

@media (max-width: 1250px) {

    #fm-services .svc-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    #fm-services .svc-filters {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {

    #fm-services {
        gap: 14px;
    }

    #fm-services .svc-hero,
    #fm-services .svc-panel {
        padding: 18px;
    }

    #fm-services .svc-stat {
        padding: 14px;
    }

    #fm-services .svc-stat strong {
        font-size: 27px;
    }

    #fm-services .svc-icon {
        width: 32px;
        height: 32px;
    }

    #fm-services .svc-filters {
        grid-template-columns: 1fr;
    }

    #fm-services .svc-actions > * {
        flex: 1;
    }
}

</style>

<div id="fm-services">

    {{-- PAGE HEADER --}}

    <section class="svc-hero">

        <p class="svc-kicker">
            FIXMOTO SERVICE DIRECTORY
        </p>

        <h1>Services Overview</h1>

        <p>
            Monitor all repair services offered by
            mechanic shops across Calapan City.
        </p>

    </section>

    {{-- TOTAL SERVICE CARDS --}}

    <section class="svc-stats">

        @foreach([
            [
                'Total Services',
                $totalServices,
                'wrench',
                "Across {$totalShops} registered shops",
                ''
            ],
            [
                'Service Types',
                $totalServiceTypes,
                'layers',
                'Unique selected service categories',
                ''
            ],
            [
                'Shops Offering Services',
                $shopsWithServices,
                'store',
                'Shops with selected services',
                'green'
            ],
            [
                'Disabled Records',
                $disabledServices,
                'circle-x',
                'Excluded from service totals',
                ''
            ],
        ] as [$label, $value, $icon, $description, $color])

            <article class="svc-stat">

                <div class="svc-stat-top">

                    <span>{{ $label }}</span>

                    <span class="svc-icon {{ $color }}">
                        <i data-lucide="{{ $icon }}"></i>
                    </span>

                </div>

                <strong>
                    {{ number_format($value) }}
                </strong>

                <small>{{ $description }}</small>

            </article>

        @endforeach

    </section>

    {{-- SERVICE DISTRIBUTION CHART --}}

    <section class="svc-panel">

        <div class="svc-heading">

            <h2>Service Distribution</h2>

            <p>
                Total mechanic shops offering
                each type of service.
            </p>

        </div>

        <div class="svc-bars">

            @forelse($serviceSummary as $service)

                @php
                    $percentage = $totalShops > 0
                        ? round(
                            100 * $service['total'] / $totalShops,
                            1
                        )
                        : 0;
                @endphp

                <div>

                    <div class="svc-bar-label">

                        <a
                            class="svc-link"
                            href="{{ route('admin.services', [
                                'service' => $service['key'],
                                'status' => 'enabled'
                            ]) }}#service-directory"
                        >
                            {{ $service['label'] }}
                        </a>

                        <span>
                            {{ $service['total'] }} shops
                            - {{ $percentage }}%
                        </span>

                    </div>

                    <div
                        class="svc-track"
                        role="progressbar"
                        aria-label="{{ $service['label'] }}"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-valuenow="{{ $percentage }}"
                    >

                        <div
                            class="svc-fill"
                            style="width: {{ $percentage }}%"
                        ></div>

                    </div>

                    <p class="svc-note">
                        {{ $service['verified'] }}
                        fully verified shops
                    </p>

                </div>

            @empty

                <div class="svc-empty">
                    No services selected by mechanic shops.
                </div>

            @endforelse

        </div>

    </section>

    {{-- TOTAL SERVICES PER MECHANIC SHOP --}}

    <section class="svc-panel">

        <div class="svc-heading">

            <h2>Services per Mechanic Shop</h2>

            <p>
                Complete list and total services
                of each registered mechanic shop.
            </p>

        </div>

        <div class="svc-table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>Mechanic Shop</th>
                        <th>Services Offered</th>
                        <th>Total Services</th>
                        <th>Shop Status</th>
                        <th>Verification</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($shopSummary as $shop)

                        <tr>

                            <td>

                                <a
                                    class="svc-link"
                                    href="{{ route('admin.services', [
                                        'shop' => $shop['id'],
                                        'status' => 'enabled'
                                    ]) }}#service-directory"
                                >
                                    {{ $shop['name'] }}
                                </a>

                            </td>

                            <td>

                                <div class="svc-tags">

                                    @forelse($shop['services'] as $service)

                                        <span class="svc-tag">
                                            {{ $service }}
                                        </span>

                                    @empty

                                        <span>
                                            No services selected
                                        </span>

                                    @endforelse

                                </div>

                            </td>

                            <td>
                                <strong>{{ $shop['total'] }}</strong>
                            </td>

                            <td>

                                <span class="svc-badge {{ $shop['online'] ? 'green' : '' }}">

                                    {{ $shop['online'] ? 'Online' : 'Offline' }}

                                </span>

                            </td>

                            <td>

                                <span class="svc-badge {{ $shop['verified'] ? 'green' : 'amber' }}">

                                    {{ $shop['verified'] ? 'Verified' : 'Not fully verified' }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="svc-empty">
                                No registered mechanic shops.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

    {{-- SERVICE DIRECTORY --}}

    <section
        class="svc-panel"
        id="service-directory"
    >

        <div class="svc-heading">

            <h2>Mechanic Shop Service Directory</h2>

            <p>
                Search and filter services
                from all registered mechanic shops.
            </p>

        </div>

        {{-- SEARCH AND FILTERS --}}

        <form
            method="GET"
            action="{{ route('admin.services') }}#service-directory"
            class="svc-filters"
        >

            <div class="svc-field">

                <label for="svc-search">
                    Search
                </label>

                <input
                    id="svc-search"
                    type="search"
                    name="search"
                    maxlength="120"
                    placeholder="Search shop or service..."
                    value="{{ $search }}"
                >

            </div>

            <div class="svc-field">

                <label for="svc-shop">
                    Mechanic Shop
                </label>

                <select id="svc-shop" name="shop">

                    <option value="">
                        All Shops
                    </option>

                    @foreach($shops as $shop)

                        <option
                            value="{{ $shop->id }}"
                            @selected(
                                $selectedShop === (string) $shop->id
                            )
                        >
                            {{ $shop->shop_name }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="svc-field">

                <label for="svc-service">
                    Service
                </label>

                <select id="svc-service" name="service">

                    <option value="">
                        All Services
                    </option>

                    @foreach($serviceOptions as $service)

                        <option
                            value="{{ $service['key'] }}"
                            @selected(
                                $selectedService === $service['key']
                            )
                        >
                            {{ $service['label'] }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="svc-field">

                <label for="svc-status">
                    Service Status
                </label>

                <select id="svc-status" name="status">

                    <option
                        value="enabled"
                        @selected($status === 'enabled')
                    >
                        Selected Services
                    </option>

                    <option
                        value="disabled"
                        @selected($status === 'disabled')
                    >
                        Disabled Records
                    </option>

                    <option
                        value="all"
                        @selected($status === 'all')
                    >
                        All Records
                    </option>

                </select>

            </div>

            <div class="svc-actions">

                <button
                    type="submit"
                    class="svc-btn"
                >
                    Filter
                </button>

                <a
                    href="{{ route('admin.services') }}#service-directory"
                    class="svc-btn reset"
                >
                    Reset
                </a>

            </div>

        </form>

        <p
            class="svc-note"
            style="margin:0 0 14px;"
            aria-live="polite"
        >

            Showing
            <strong>
                {{ $filteredServices->count() }}
            </strong>
            matching service records.

        </p>

        <div class="svc-table-wrap">

            <table>

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Mechanic Shop</th>
                        <th>Service Name</th>
                        <th>Service Status</th>
                        <th>Shop Status</th>
                        <th>Verification</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($filteredServices as $item)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>
                                    {{ $item['shop_name'] }}
                                </strong>
                            </td>

                            <td>{{ $item['label'] }}</td>

                            <td>

                                <span class="svc-badge {{ $item['enabled'] ? 'green' : 'red' }}">

                                    {{ $item['enabled'] ? 'Selected' : 'Disabled record' }}

                                </span>

                            </td>

                            <td>

                                <span class="svc-badge {{ $item['online'] ? 'green' : '' }}">

                                    {{ $item['online'] ? 'Online' : 'Offline' }}

                                </span>

                            </td>

                            <td>

                                <span class="svc-badge {{ $item['verified'] ? 'green' : 'amber' }}">

                                    {{ $item['verified'] ? 'Verified' : 'Not fully verified' }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="svc-empty">
                                No services match your filters.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection