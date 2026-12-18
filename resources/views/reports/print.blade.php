<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>FixMoto Service Report</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 25px;
            background: #eeeeee;
            color: #171717;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        .print-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            max-width: 1400px;
            margin: 0 auto 18px;
        }

        .print-toolbar h2 {
            font-size: 18px;
            margin: 0;
        }

        .print-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .print-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 18px;
            border-radius: 8px;
            border: 0;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .print-button-primary {
            background: #c90000;
            color: #ffffff;
        }

        .print-button-secondary {
            background: #ffffff;
            border: 1px solid #dddddd;
            color: #333333;
        }

        .print-document {
            max-width: 1400px;
            background: #ffffff;
            margin: auto;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
        }

        .report-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 3px solid #c90000;
            padding-bottom: 18px;
            margin-bottom: 22px;
        }

        .report-logo {
            width: 130px;
            height: auto;
            object-fit: contain;
        }

        .heading-title {
            text-align: right;
        }

        .heading-title h1 {
            font-size: 23px;
            margin: 0 0 7px;
        }

        .heading-title p {
            font-size: 12px;
            color: #525252;
            margin: 3px 0;
        }

        .report-section-title {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin: 22px 0 12px;
        }

        .report-information {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 25px;
            border: 1px solid #dddddd;
            background: #fafafa;
            border-radius: 7px;
            padding: 16px;
        }

        .report-information div {
            line-height: 1.6;
        }

        .report-information strong {
            color: #404040;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 10px;
            margin: 12px 0 20px;
        }

        .summary-card {
            border: 1px solid #dddddd;
            padding: 12px;
            border-radius: 6px;
        }

        .summary-card span {
            display: block;
            color: #666666;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .summary-card strong {
            font-size: 18px;
        }

        .summary-card.completed {
            border-bottom: 3px solid #16a34a;
        }

        .summary-card.pending {
            border-bottom: 3px solid #d97706;
        }

        .summary-card.cancelled {
            border-bottom: 3px solid #dc2626;
        }

        .summary-card.completed strong {
            color: #15803d;
        }

        .summary-card.pending strong {
            color: #b45309;
        }

        .summary-card.cancelled strong {
            color: #dc2626;
        }

        .print-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .print-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .print-table th {
            background: #171717;
            color: #ffffff;
            padding: 10px 7px;
            text-align: left;
            border: 1px solid #404040;
        }

        .print-table td {
            border: 1px solid #dddddd;
            padding: 9px 7px;
            line-height: 1.5;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .print-table tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .breakdown-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        .breakdown-table th {
            background: #f3f3f3;
            color: #333333;
            padding: 10px;
            border: 1px solid #dddddd;
            text-align: left;
        }

        .breakdown-table td {
            padding: 10px;
            border: 1px solid #dddddd;
            vertical-align: top;
        }

        .muted {
            font-size: 9px;
            color: #737373;
        }

        .status {
            display: inline-block;
            padding: 4px 7px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 9px;
        }

        .status.completed {
            background: #dcfce7;
            color: #15803d;
        }

        .status.pending {
            background: #fef3c7;
            color: #a16207;
        }

        .status.expired,
        .status.cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .empty {
            text-align: center;
            padding: 25px !important;
            color: #666666;
        }

        .report-note {
            font-size: 10px;
            color: #666666;
            line-height: 1.7;
            margin-top: 18px;
        }

        .report-footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            border-top: 1px solid #dddddd;
            padding-top: 15px;
            margin-top: 25px;
            font-size: 10px;
            color: #666666;
        }

        @@media screen and (max-width: 800px) {

            body {
                padding: 12px;
            }

            .print-document {
                padding: 18px;
            }

            .report-information {
                grid-template-columns: 1fr;
            }

            .summary-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .report-heading {
                flex-wrap: wrap;
            }

            .heading-title {
                text-align: left;
            }

            .print-table {
                min-width: 900px;
            }

            .breakdown-table {
                min-width: 550px;
            }

        }

        @@page {
            size: A4 landscape;
            margin: 10mm;
        }

        @@media print {

            body {
                background: #ffffff;
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-toolbar {
                display: none !important;
            }

            .print-document {
                max-width: none;
                padding: 0;
                margin: 0;
                box-shadow: none;
                border-radius: 0;
            }

            .print-table-wrap {
                overflow: visible;
            }

            .print-table {
                font-size: 8px;
            }

            .print-table td,
            .print-table th {
                padding: 6px 5px;
            }

            .breakdown-table {
                font-size: 10px;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
            }

            .report-heading,
            .report-information,
            .summary-grid {
                break-inside: avoid;
            }

            .report-section-title {
                break-after: avoid;
            }

        }

    </style>

</head>

<body>

@php

    $user = auth()->user();

    $selectedStatus = $filters['status'] ?? 'all';

    /*
    |--------------------------------------------------------------------------
    | REPORT ACCOUNT TYPE
    |--------------------------------------------------------------------------
    */

    $roleName = match($role) {

        'admin' => 'Administrator',

        'mechanic' => 'Mechanic Shop',

        'rider' => 'Rider',

        default => ucfirst($role),

    };

    $reportTitle = match($role) {

        'admin' => 'MECHANIC SHOP SERVICE REPORT',

        'mechanic' => 'MECHANIC SERVICE REPORT',

        default => 'RIDER SERVICE REPORT',

    };

    $performanceTitle = $role === 'admin'
        ? 'Mechanic Shop Performance'
        : 'Mechanic Performance';

    $performanceName = $role === 'admin'
        ? 'Mechanic Shop'
        : 'Mechanic Name';

    /*
    |--------------------------------------------------------------------------
    | SELECTED FILTER VALUES
    |--------------------------------------------------------------------------
    */

    $shopName = !empty($filters['shop'])

        ? ($shops[$filters['shop']] ?? 'Unavailable shop')

        : 'All mechanic shops';

    $mechanicName = !empty($filters['mechanic'])

        ? ($mechanics[$filters['mechanic']] ?? 'Unavailable mechanic')

        : 'All mechanics';

    $barangayName = !empty($filters['barangay'])

        ? (
            $barangays->firstWhere(
                'id',
                (int) $filters['barangay']
            )?->name ?? 'Unknown'
        )

        : 'All barangays';

    $vehicleName = !empty($filters['vehicle'])

        ? (
            $vehicles[$filters['vehicle']]
            ?? $filters['vehicle']
        )

        : 'All vehicles';

    $serviceName = !empty($filters['service'])

        ? (
            $services[$filters['service']]
            ?? $filters['service']
        )

        : 'All services';



    /*
    |--------------------------------------------------------------------------
    | FORMAT WAITING TIME
    |--------------------------------------------------------------------------
    */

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

    $backFilters = $filters;

    unset(
        $backFilters['print'],
        $backFilters['export'],
        $backFilters['page']
    );

@endphp

{{-- PRINT TOOLBAR --}}

<div class="print-toolbar">

    <h2>Print Preview</h2>

    <div class="print-actions">

        <a href="{{ route(
                request()->route()->getName(),
                $backFilters
            ) }}"
           class="print-button print-button-secondary">

            Back to Reports

        </a>

        <button type="button"
                class="print-button print-button-primary"
                onclick="window.print()">

            Print / Save as PDF

        </button>

    </div>

</div>

<div class="print-document">

    {{-- REPORT HEADER --}}

    <div class="report-heading">

        <img class="report-logo"
             src="{{ asset('images/fixmoto-sidebar-logo.png') }}"
             alt="FixMoto">

        <div class="heading-title">

            <h1>FIXMOTO {{ $reportTitle }}</h1>

            <p>GPS-Based Mechanic Dispatch System</p>

            <p>Calapan City, Oriental Mindoro</p>

        </div>

    </div>

    {{-- REPORT INFORMATION --}}

    <div class="report-section-title">

        Report Information

    </div>

    <div class="report-information">

        <div>

            <strong>Service Type:</strong>

            {{ [
                'all' => 'All Services',
                'roadside' => 'Request Help',
                'appointment' => 'Appointments'
            ][$filters['service_type'] ?? 'all'] }}

        </div>


        <div>

            <strong>Search Keyword:</strong>

            {{ $filters['search'] ?? 'All records' }}

        </div>


        <div>

            <strong>Generated by:</strong>

            {{ $user->name }}

        </div>

        <div>

            <strong>Account type:</strong>

            {{ $roleName }}

        </div>

        <div>

            <strong>Date generated:</strong>

            {{ now('Asia/Manila')->format('M d, Y h:i A') }}

        </div>

        <div>

            <strong>Report type:</strong>

            {{ ucfirst($selectedStatus) }} Services

        </div>

        {{-- ADMIN: SELECTED MECHANIC SHOP --}}

        @if($role === 'admin')

            <div>

                <strong>Mechanic Shop:</strong>

                {{ $shopName }}

            </div>

        {{-- MECHANIC SHOP: SELECTED MECHANIC --}}

        @elseif($role === 'mechanic')

            <div>

                <strong>Mechanic Shop:</strong>

                {{ $user->mechanicProfile?->shop_name
                    ?? $user->name }}

            </div>

            <div>

                <strong>Mechanic Name:</strong>

                {{ $mechanicName }}

            </div>

        @endif

        <div>

            <strong>City:</strong>

            Calapan City

        </div>

        <div>

            <strong>Barangay:</strong>

            {{ $barangayName }}

        </div>

        <div>

            <strong>Vehicle type:</strong>

            {{ $vehicleName }}

        </div>

        {{-- FM_PRINT_REGISTERED_VEHICLE --}}

        @if($role === 'rider')

            <div>

                <strong>Registered Vehicle:</strong>

                @if(!empty($filters['registered_vehicle_id']))

                    {{ $registeredVehicles[$filters['registered_vehicle_id']] ?? 'Unavailable vehicle' }}

                @else

                    All my vehicles

                @endif

            </div>

        @endif


        <div>

            <strong>Requested service:</strong>

            {{ $serviceName }}

        </div>

        

        <div>

            <strong>From:</strong>

            {{ $filters['from'] ?? 'Not specified' }}

        </div>

        <div>

            <strong>To:</strong>

            {{ $filters['to'] ?? 'Not specified' }}

        </div>

        <div>

            <strong>Service status:</strong>

            {{ ucfirst($selectedStatus) }}

        </div>

        <div>

            <strong>Matching records:</strong>

            {{ $records->count() }}

        </div>

    </div>

    {{-- REPORT SUMMARY --}}

    <div class="report-section-title">

        Filtered Service Summary

    </div>

    <div class="summary-grid">

        @foreach($stats as $label => $value)

            @continue(
                in_array(
                    strtolower(trim($label)),
                    [
                        'average arrival wait',
                        'average waiting time',
                        'average wait',
                    ],
                    true
                )
            )

            <div class="summary-card {{ strtolower($label) }}">

                <span>

                    {{ $label }}

                </span>

                <strong>

                    {{ $value }}

                </strong>

            </div>

        @endforeach

    </div>

    {{-- ROLE-BASED PERFORMANCE SUMMARY --}}

    @if(in_array($role, ['admin', 'mechanic'], true))

        <div class="report-section-title">

            {{ $performanceTitle }}

        </div>

        <div class="print-table-wrap">

            <table class="breakdown-table">

                <thead>

                    <tr>

                        <th>{{ $performanceName }}</th>
                        <th>Total Records</th>
                        <th>Completed</th>
                        <th>Pending</th>
                        <th>Cancelled</th>
                        

                    </tr>

                </thead>

                <tbody>

                    @forelse($performanceBreakdown as $item)

                        <tr>

                            <td>

                                <strong>{{ $item['name'] }}</strong>

                            </td>

                            <td>{{ $item['total'] }}</td>

                            <td>

                                <span class="status completed">

                                    {{ $item['completed'] }}

                                </span>

                            </td>

                            <td>

                                <span class="status pending">

                                    {{ $item['pending'] }}

                                </span>

                            </td>

                            <td>

                                <span class="status cancelled">

                                    {{ $item['cancelled'] }}

                                </span>

                            </td>

                            

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="empty">

                                No matching performance records.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    @endif

    {{-- SERVICE BREAKDOWN --}}

    <div class="report-section-title">

        {{ ucfirst($selectedStatus) }} Service Breakdown

    </div>

    <div class="print-table-wrap">

        <table class="breakdown-table">

            <thead>

                <tr>

                    <th>Service Name</th>

                    <th>Total Requests</th>

                </tr>

            </thead>

            <tbody>

                @forelse($serviceBreakdown as $name => $count)

                    <tr>

                        <td>{{ $name }}</td>

                        <td>

                            <strong>{{ $count }}</strong>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="2" class="empty">

                            No matching service records.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- DETAILED SERVICE RECORDS --}}

    <div class="report-section-title">

        {{ ucfirst($selectedStatus) }} Service Records

    </div>

    <div class="print-table-wrap">

        <table class="print-table">

            <thead>

                <tr>

                    <th>No.</th>
                    <th>Reference</th>
                    <th>Date</th>
                    <th>Rider</th>
                    <th>Mechanic Shop</th>

                    @if($role !== 'admin')

                        <th>Mechanic Name</th>

                    @endif

                    <th>Requested Service</th>
                    
                    <th>Barangay / City</th>
                    <th>Vehicle</th>
                    
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                @forelse($records as $record)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>

                            <strong>

                                {{ $record['reference'] }}

                            </strong>

                            <br>

                            {{ $record['type_label']
                                ?? 'Request Help' }}

                            

                        </td>

                        <td>{{-- FM_REPORT_SCHEDULE_DISPLAY --}}

@if(($record['service_type'] ?? 'roadside') === 'appointment')

    @php

        $printScheduleText = trim(
            preg_replace(
                '/\s+PHT$/i',
                '',
                $record['scheduled_at'] ?? ''
            )
        );

        $printSchedule = null;

        if ($printScheduleText !== '') {

            try {

                $printSchedule =
                    \Carbon\CarbonImmutable::parse(
                        $printScheduleText,
                        'Asia/Manila'
                    );

            } catch (\Throwable $exception) {

                $printSchedule = null;

            }

        }

    @endphp

    @if($printSchedule)

        <small>Appointment Date</small>

        <br>

        <strong>

            {{ $printSchedule->format('M d, Y') }}

        </strong>

        <br>

        <small>Appointment Time</small>

        <br>

        <strong>

            {{ $printSchedule->format('h:i A') }} PHT

        </strong>

    @else

        Schedule not recorded

    @endif

    <br>

    <small>

        Booked: {{ $record['date'] }}

    </small>

@else

    {{ $record['date'] }}

@endif</td>

                        <td>{{ $record['rider'] }}</td>

                        <td>

                            <strong>

                                {{ $record['shop'] }}

                            </strong>

                        </td>

                        @if($role !== 'admin')

                            <td>{{ $record['member'] }}</td>

                        @endif

                        <td>{{ $record['services'] }}</td>

                        

                        <td>

                            {{ $record['barangay'] }}

                            <br>

                            <span class="muted">

                                {{ $record['city'] }}

                            </span>

                        </td>

                        <td>{{ $record['vehicle'] }}</td>

                        

                        <td>

                            <span class="status {{ $record['report_status'] }}">

                                {{ ucfirst($record['report_status']) }}

                            </span>

                            @if(
    $record['report_status'] === 'pending'
    || ($record['service_type'] ?? '') === 'appointment'
)

                                <br>

                                <span class="muted">

                                    {{ $record['status'] }}

                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="{{ $role === 'admin' ? 9 : 10 }}"
                            class="empty"
                        >

                            No matching service records found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- REPORT NOTES --}}

    <div class="report-note">

        <strong>Report Notes:</strong>

        

        <p>

            Overall summary and performance statistics include
            Completed, Pending, Cancelled and Expired records within the
            applied shop, mechanic, service,
            location, vehicle and date filters.

            Detailed records follow the selected service status.

        </p>

        <p>

            A request containing multiple services may be counted
            under multiple service categories.

            Completed service records represent recorded requested
            services associated with completed requests, not an
            independently verified list of repair tasks.

        </p>

        <p>

            Expired requests are shown when included by the selected filters.

        </p>

        @if($role === 'admin')

            <p>

                Admin performance statistics are grouped by
                the mechanic shop assigned to the request.
                Unassigned requests are included in applicable
                overall totals but not in shop performance rows.

            </p>

        @endif

    </div>

    {{-- REPORT FOOTER --}}

    <div class="report-footer">

        <div>

            FixMoto | GPS-Based Mechanic Dispatch System

        </div>

        <div>

            Total printed records: {{ $records->count() }}

        </div>

    </div>

</div>

</body>

</html>