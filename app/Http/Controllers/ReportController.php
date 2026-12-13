<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use App\Models\Appointment;
use App\Models\MechanicProfile;
use App\Models\ServiceRequest;
use App\Services\BarangayLocator;
use App\Services\ShopServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportController extends Controller
{
    public function index(
        Request $request,
        BarangayLocator $locator
    ) {
        $user = $request->user();
        $role = $user->role;

        abort_unless(
            in_array($role, [
                'admin',
                'rider',
                'mechanic'
            ], true),
            403
        );

        $history = false;

        /*
        |--------------------------------------------------------------------------
        | VALIDATE REPORT FILTERS
        |--------------------------------------------------------------------------
        */

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'service_type' => [
                'nullable',
                'in:all,roadside,appointment',
            ],
            'status' => [
                'nullable',
                'in:all,completed,pending,cancelled,expired'
            ],
            'shop' => ['nullable', 'integer'],
            'mechanic' => ['nullable', 'integer'],
            'barangay' => ['nullable', 'integer'],
            'vehicle' => ['nullable', 'string', 'max:255'],
            'service' => ['nullable', 'string', 'max:255'],
            'specialization' => [
                'nullable',
                'string',
                'max:255'
            ],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => [
                'nullable',
                'date_format:Y-m-d',
                ...($request->filled('from')
                    ? ['after_or_equal:from']
                    : [])
            ],
            'print' => ['nullable', 'boolean'],
            'export' => ['nullable', 'in:csv'],
        ]);

        $filters['service_type'] =
            $filters['service_type'] ?? 'all';

        $filters['status'] =
            $filters['status'] ?? 'all';

        if ($role !== 'admin') {
            unset($filters['shop']);
        }

        if ($role !== 'mechanic') {
            unset($filters['mechanic']);
        }

        /*
        |--------------------------------------------------------------------------
        | GET BARANGAYS AND FILTER OPTIONS
        |--------------------------------------------------------------------------
        */

        $barangays = Barangay::orderBy('name')->get();

        $shops = [];
        $mechanics = [];
        $vehicles = [];
        $services = [];
        $specializationOptions = [];

        $rows = collect();

        /*
        |--------------------------------------------------------------------------
        | GET MECHANIC SHOP FILTER OPTIONS
        |--------------------------------------------------------------------------
        */

        if ($role === 'admin') {

            $shops = MechanicProfile::query()
                ->orderBy('shop_name')
                ->pluck('shop_name', 'id')
                ->all();

        }

        /*
        |--------------------------------------------------------------------------
        | GET MECHANIC NAME FILTER OPTIONS
        |--------------------------------------------------------------------------
        */

        if ($role === 'mechanic') {

            $profile = $user->mechanicProfile;

            if ($profile) {

                $mechanics = $profile->members()
                    ->orderBy('name')
                    ->pluck('name', 'id')
                    ->all();

            }
        }

        /*
        |--------------------------------------------------------------------------
        | GET ALL REQUESTS FROM THE DATABASE
        |--------------------------------------------------------------------------
        */

        $query = ServiceRequest::query()
            ->with([
                'rider',
                'vehicle',
                'mechanic.mechanicProfile',
                'assignedMechanicMember',
                'statusHistory',
                'dispatchAttempts.mechanic.mechanicProfile',
            ]);

        /*
        |--------------------------------------------------------------------------
        | RIDER ACCESS
        |--------------------------------------------------------------------------
        |
        | Riders can only see their own service requests.
        |
        */

        if ($role === 'rider') {

            $query->where(
                'rider_id',
                $user->id
            );

        }

        /*
        |--------------------------------------------------------------------------
        | MECHANIC SHOP ACCESS
        |--------------------------------------------------------------------------
        |
        | Include assigned requests and currently active offers
        | belonging to the authenticated mechanic shop.
        |
        */

        if ($role === 'mechanic') {

            $query->where(function ($q) use ($user) {

                $q->where(
                    'mechanic_id',
                    $user->id
                )

                ->orWhere(function ($offerQuery) use ($user) {

                    $offerQuery
                        ->whereNull('mechanic_id')
                        ->where('dispatch_status', 'offered')
                        ->where('service_status', 'pending')
                        ->where('expires_at', '>', now())
                        ->whereHas(
                            'dispatchAttempts',
                            function ($attempt) use ($user) {

                                $attempt
                                    ->where(
                                        'mechanic_id',
                                        $user->id
                                    )
                                    ->where('status', 'offered')
                                    ->where(
                                        'expires_at',
                                        '>',
                                        now()
                                    );

                            }
                        );

                });

            });

        }

        /*
        |--------------------------------------------------------------------------
        | DATE FILTER
        |--------------------------------------------------------------------------
        */

        if (!empty($filters['from'])) {

            $query->whereDate(
                'created_at',
                '>=',
                $filters['from']
            );

        }

        if (!empty($filters['to'])) {

            $query->whereDate(
                'created_at',
                '<=',
                $filters['to']
            );

        }

        /*
        |--------------------------------------------------------------------------
        | GET LATEST DATABASE RECORDS
        |--------------------------------------------------------------------------
        */

        $jobs = $filters['service_type'] === 'appointment'
            ? collect()
            : $query
            ->latest('created_at')
            ->latest('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | BUILD REPORT RECORDS
        |--------------------------------------------------------------------------
        */

        foreach ($jobs as $job) {

            $own = $role !== 'mechanic'
                || (int) $job->mechanic_id
                    === (int) $user->id;

            /*
            |--------------------------------------------------------------------------
            | MECHANIC SHOP INFORMATION
            |--------------------------------------------------------------------------
            */

            $activeOffer = $job->dispatchAttempts
                ->filter(function ($attempt) use (
                    $role,
                    $user
                ) {

                    return $attempt->status === 'offered'
                        && $attempt->expires_at
                        && $attempt->expires_at->isFuture()
                        && (
                            $role !== 'mechanic'
                            || (int) $attempt->mechanic_id
                                === (int) $user->id
                        );

                })
                ->sortByDesc('id')
                ->first();

            $shopUser = $job->mechanic;

            if (!$shopUser && $activeOffer) {
                $shopUser = $activeOffer->mechanic;
            }

            $shopProfile = $shopUser?->mechanicProfile;

            $shopId = $shopProfile?->id;

            $shopName = $shopProfile?->shop_name
                ?: 'Not assigned';

            if ($shopId) {
                $shops[$shopId] = $shopName;
            }

            /*
            |--------------------------------------------------------------------------
            | ASSIGNED MECHANIC INFORMATION
            |--------------------------------------------------------------------------
            */

            $member = $own
                ? $job->assignedMechanicMember
                : null;

            $memberId = $member?->id;

            $memberName = $member?->name
                ?: 'Not assigned';

            if ($memberId) {
                $mechanics[$memberId] = $memberName;
            }

            /*
            |--------------------------------------------------------------------------
            | CURRENT SERVICE STATUS
            |--------------------------------------------------------------------------
            */

            $serviceStatus =
                $job->service_status ?? 'pending';

            $dispatchStatus =
                $job->dispatch_status ?? 'pending';

            $cancelled =
                $serviceStatus === 'cancelled'
                || $dispatchStatus === 'cancelled';

            $completed =
                $serviceStatus === 'completed'
                || $dispatchStatus === 'completed';

            $expired =
                $dispatchStatus === 'expired'
                || $serviceStatus === 'expired'
                || (
                    !$job->mechanic_id
                    && $serviceStatus === 'pending'
                    && $job->expires_at
                    && $job->expires_at->isPast()
                );

            /*
            |--------------------------------------------------------------------------
            | CLASSIFY REPORT STATUS
            |--------------------------------------------------------------------------
            */

            if ($cancelled) {

                $reportStatus = 'cancelled';

            } elseif ($completed) {

                $reportStatus = 'completed';

            } elseif ($expired) {

                $reportStatus = 'expired';

            } else {

                $reportStatus = 'pending';

            }

            /*
            |--------------------------------------------------------------------------
            | DISPLAY ACTUAL SERVICE PROGRESS
            |--------------------------------------------------------------------------
            */

            if ($cancelled) {

                $status = 'Cancelled';

            } elseif ($completed) {

                $status = 'Completed';

            } elseif ($expired) {

                $status = 'Expired';

            } elseif (
                in_array(
                    $serviceStatus,
                    ['repairing', 'repair_in_progress'],
                    true
                )
            ) {

                $status = 'Repair in Progress';

            } elseif ($serviceStatus === 'diagnosing') {

                $status = 'Mechanic Diagnosing';

            } elseif ($serviceStatus === 'arrived') {

                $status = 'Mechanic Arrived';

            } elseif ($serviceStatus === 'on_the_way') {

                $status = 'Mechanic on the Way';

            } elseif (
                $serviceStatus === 'accepted'
                || $dispatchStatus === 'assigned'
                || $dispatchStatus === 'accepted'
            ) {

                $status = 'Accepted';

            } elseif ($dispatchStatus === 'offered') {

                $status = 'Waiting for Shop Confirmation';

            } elseif ($dispatchStatus === 'no_mechanics') {

                $status = 'No mechanic available';

            } else {

                $status = 'Searching for a mechanic';

            }

            /*
            |--------------------------------------------------------------------------
            | ACCOMMODATION STATUS
            |--------------------------------------------------------------------------
            */

            if ($cancelled) {

                $accommodation = 'cancelled';

            } elseif ($job->mechanic_id || $completed) {

                $accommodation = 'accommodated';

            } elseif ($expired) {

                $accommodation = 'unaccommodated';

            } else {

                $accommodation = 'pending';

            }

            /*
            |--------------------------------------------------------------------------
            | SERVICE LOCATION AND BARANGAY
            |--------------------------------------------------------------------------
            */

            $location = $this->getLocation(
                $job,
                $locator,
                $barangays
            );

            /*
            |--------------------------------------------------------------------------
            | VEHICLE INFORMATION
            |--------------------------------------------------------------------------
            */

            $vehicleType =
                $job->vehicle?->vehicle_category
                ?: $job->vehicle?->vehicle_type
                ?: 'Unknown';

            $vehicleBrand =
                $job->vehicle?->brand ?? '';

            $vehicleModel =
                $job->vehicle?->model ?? '';

            $vehicleYear =
                $job->vehicle?->year ?? '';

            $vehicleDetails = trim(
                $vehicleBrand . ' '
                . $vehicleModel . ' '
                . $vehicleYear
            );

            $vehicleDisplay = $vehicleType;

            if ($vehicleDetails !== '') {

                $vehicleDisplay .=
                    ' - ' . $vehicleDetails;

            }

            /*
            |--------------------------------------------------------------------------
            | REQUESTED SERVICES
            |--------------------------------------------------------------------------
            */

            $requested = ShopServiceCatalog::normalize(
                $job->services ?: [$job->issue_category]
            );

            $serviceLabels = array_map(
                fn ($service) =>
                    ShopServiceCatalog::label($service),
                $requested
            );

            /*
            |--------------------------------------------------------------------------
            | MECHANIC SPECIALIZATION
            |--------------------------------------------------------------------------
            */

            $specializations = $member
                ? ShopServiceCatalog::normalize(
                    $member->specializationList()
                )
                : [];

            $specializationLabels = array_map(
                fn ($specialization) =>
                    ShopServiceCatalog::label(
                        $specialization
                    ),
                $specializations
            );

            /*
            |--------------------------------------------------------------------------
            | ARRIVAL WAITING TIME
            |--------------------------------------------------------------------------
            */

            $arrived = $job->statusHistory
                ->where('status', 'arrived')
                ->sortBy('created_at')
                ->first()
                ?->created_at;

            $wait = $own
                ? $this->elapsedSeconds(
                    $job->created_at,
                    $arrived
                )
                : null;

            /*
            |--------------------------------------------------------------------------
            | MECHANIC SHOP RESPONSE TIME
            |--------------------------------------------------------------------------
            */

            $acceptedAttempt = $job->dispatchAttempts
                ->filter(function ($attempt) use ($job) {

                    return $attempt->status === 'accepted'
                        && (int) $attempt->mechanic_id
                            === (int) $job->mechanic_id;

                })
                ->sortByDesc('id')
                ->first();

            $response = $own
                ? $this->elapsedSeconds(
                    $acceptedAttempt?->created_at,
                    $acceptedAttempt?->responded_at
                )
                : null;

            /*
            |--------------------------------------------------------------------------
            | POPULATE FILTER OPTIONS
            |--------------------------------------------------------------------------
            */

            $vehicles[$vehicleType] = $vehicleType;

            foreach ($requested as $service) {

                $services[$service] =
                    ShopServiceCatalog::label($service);

            }

            foreach ($specializations as $specialization) {

                $specializationOptions[$specialization] =
                    ShopServiceCatalog::label(
                        $specialization
                    );

            }

            /*
            |--------------------------------------------------------------------------
            | ADMIN MECHANIC SHOP FILTER
            |--------------------------------------------------------------------------
            */

            if (
                $role === 'admin'
                && !empty($filters['shop'])
                && (int) $shopId
                    !== (int) $filters['shop']
            ) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | MECHANIC NAME FILTER
            |--------------------------------------------------------------------------
            */

            if (
                $role === 'mechanic'
                && !empty($filters['mechanic'])
                && (int) $memberId
                    !== (int) $filters['mechanic']
            ) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | REQUESTED SERVICE FILTER
            |--------------------------------------------------------------------------
            */

            if (
                !empty($filters['service'])
                && !in_array(
                    $filters['service'],
                    $requested,
                    true
                )
            ) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | MECHANIC SPECIALIZATION FILTER
            |--------------------------------------------------------------------------
            */

            if (
                !empty($filters['specialization'])
                && !in_array(
                    $filters['specialization'],
                    $specializations,
                    true
                )
            ) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | BARANGAY FILTER
            |--------------------------------------------------------------------------
            */

            if (
                !empty($filters['barangay'])
                && (int) ($location['barangay_id'] ?? 0)
                    !== (int) $filters['barangay']
            ) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | VEHICLE FILTER
            |--------------------------------------------------------------------------
            */

            if (
                !empty($filters['vehicle'])
                && $vehicleType !== $filters['vehicle']
            ) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | ADD DATABASE RECORD TO REPORT
            |--------------------------------------------------------------------------
            */

            $rows->push([

                'id' => $job->id,

                'service_type' => 'roadside',

                'type_label' => 'Request Help',

                'sort_at' =>
                    $job->created_at?->getTimestamp() ?? 0,

                'scheduled_at' => null,

                'reference' => $job->reference,

                'date' => $job->created_at
                    ?->timezone('Asia/Manila')
                    ->format('M d, Y h:i A')
                    ?? 'Not recorded',

                'rider' => $own
                    ? ($job->rider?->name ?? 'Unknown')
                    : 'Not assigned',

                'shop_id' => $shopId,

                'shop' => $shopName,

                'member_id' => $memberId,

                'member' => $memberName,

                'barangay' => $location['barangay_name']
                    ?? 'Unmatched',

                'city' => ($location['within_city'] ?? false)
                    ? 'Calapan City'
                    : 'Unverified location',

                'vehicle' => $vehicleDisplay,

                'vehicle_type' => $vehicleType,

                'vehicle_brand' => $vehicleBrand,

                'vehicle_model' => $vehicleModel,

                'services' => !empty($serviceLabels)
                    ? implode(', ', $serviceLabels)
                    : 'Not recorded',

                'service_keys' => $requested,

                'service_labels' => $serviceLabels,

                'specialization' =>
                    !empty($specializationLabels)
                        ? implode(', ', $specializationLabels)
                        : 'Not recorded',

                'accommodation' => $accommodation,

                'report_status' => $reportStatus,

                'status' => $status,

                'wait' => $wait,

                'response' => $response,

            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | SORT FILTER OPTIONS
        |--------------------------------------------------------------------------
        */


        /*
        |--------------------------------------------------------------------------
        | GLOBAL REPORT SEARCH
        |--------------------------------------------------------------------------
        */


        /*
        |--------------------------------------------------------------------------
        | APPOINTMENT REPORT RECORDS
        |--------------------------------------------------------------------------
        |
        | Rider: Own appointments only.
        | Mechanic: Own shop appointments only.
        | Admin: All appointment records.
        |
        */

        if ($filters['service_type'] !== 'roadside') {

            $appointments = Appointment::query()
                ->with([
                    'rider',
                    'vehicle',
                    'shop',
                    'member',
                ]);

            /*
            |--------------------------------------------------------------------------
            | ROLE BASED ACCESS
            |--------------------------------------------------------------------------
            */

            if ($role === 'rider') {

                $appointments->where(
                    'rider_id',
                    $user->id
                );

            } elseif ($role === 'mechanic') {

                $profileId = $user->mechanicProfile?->id;

                if ($profileId) {

                    $appointments->where(
                        'mechanic_profile_id',
                        $profileId
                    );

                } else {

                    $appointments->whereRaw('1 = 0');

                }
            }

            /*
            |--------------------------------------------------------------------------
            | DATE FILTER
            |--------------------------------------------------------------------------
            */

            if (!empty($filters['from'])) {

                $appointments->whereDate(
                    'scheduled_at',
                    '>=',
                    $filters['from']
                );

            }

            if (!empty($filters['to'])) {

                $appointments->whereDate(
                    'scheduled_at',
                    '<=',
                    $filters['to']
                );

            }

            /*
            |--------------------------------------------------------------------------
            | PROCESS APPOINTMENT RECORDS
            |--------------------------------------------------------------------------
            */

            foreach ($appointments->get() as $appointment) {

                $shop = $appointment->shop;

                $member = $appointment->member;

                $vehicle = $appointment->vehicle;

                $shopId = $shop?->id;

                $memberId = $member?->id;

                /*
                |--------------------------------------------------------------------------
                | VEHICLE INFORMATION
                |--------------------------------------------------------------------------
                */

                $vehicleType =
                    $vehicle?->vehicle_category
                    ?: $vehicle?->vehicle_type
                    ?: 'Unknown';

                $brand = $vehicle?->brand ?? '';

                $model = $vehicle?->model ?? '';

                $vehicleDetails = trim(
                    $brand . ' ' .
                    $model . ' ' .
                    ($vehicle?->year ?? '')
                );

                /*
                |--------------------------------------------------------------------------
                | REQUESTED SERVICES
                |--------------------------------------------------------------------------
                */

                $requested = ShopServiceCatalog::normalize(
                    $appointment->services ?? []
                );

                $labels = array_map(
                    fn ($service) =>
                        ShopServiceCatalog::label($service),
                    $requested
                );

                /*
                |--------------------------------------------------------------------------
                | MECHANIC SPECIALIZATION
                |--------------------------------------------------------------------------
                */

                $specializations = $member

                    ? ShopServiceCatalog::normalize(
                        $member->specializationList()
                    )

                    : [];

                $specializationLabels = array_map(
                    fn ($specialization) =>
                        ShopServiceCatalog::label($specialization),
                    $specializations
                );

                /*
                |--------------------------------------------------------------------------
                | APPOINTMENT SHOP LOCATION
                |--------------------------------------------------------------------------
                */

                $location = $shop

                    ? $this->getLocation(
                        $shop,
                        $locator,
                        $barangays
                    )

                    : [];

                if ($shop?->barangay_id) {

                    $barangay = $barangays->firstWhere(
                        'id',
                        $shop->barangay_id
                    );

                    if ($barangay) {

                        $location = [
                            'barangay_id' => $barangay->id,
                            'barangay_name' => $barangay->name,
                            'within_city' => true,
                        ];
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | FILTER OPTIONS
                |--------------------------------------------------------------------------
                */

                if ($shopId) {

                    $shops[$shopId] = $shop->shop_name;

                }

                if ($memberId) {

                    $mechanics[$memberId] = $member->name;

                }

                $vehicles[$vehicleType] = $vehicleType;

                foreach ($requested as $service) {

                    $services[$service] =
                        ShopServiceCatalog::label($service);

                }

                foreach ($specializations as $specialization) {

                    $specializationOptions[$specialization] =
                        ShopServiceCatalog::label(
                            $specialization
                        );
                }

                /*
                |--------------------------------------------------------------------------
                | ADMIN MECHANIC SHOP FILTER
                |--------------------------------------------------------------------------
                */

                if (
                    $role === 'admin'
                    && !empty($filters['shop'])
                    && (int) $shopId !==
                        (int) $filters['shop']
                ) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | MECHANIC NAME FILTER
                |--------------------------------------------------------------------------
                */

                if (
                    $role === 'mechanic'
                    && !empty($filters['mechanic'])
                    && (int) $memberId !==
                        (int) $filters['mechanic']
                ) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | SERVICE FILTER
                |--------------------------------------------------------------------------
                */

                if (
                    !empty($filters['service'])
                    && !in_array(
                        $filters['service'],
                        $requested,
                        true
                    )
                ) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | SPECIALIZATION FILTER
                |--------------------------------------------------------------------------
                */

                if (
                    !empty($filters['specialization'])
                    && !in_array(
                        $filters['specialization'],
                        $specializations,
                        true
                    )
                ) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | BARANGAY FILTER
                |--------------------------------------------------------------------------
                */

                if (
                    !empty($filters['barangay'])
                    && (int) ($location['barangay_id'] ?? 0)
                        !== (int) $filters['barangay']
                ) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | VEHICLE TYPE FILTER
                |--------------------------------------------------------------------------
                */

                if (
                    !empty($filters['vehicle'])
                    && $vehicleType !== $filters['vehicle']
                ) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | APPOINTMENT STATUS MAPPING
                |--------------------------------------------------------------------------
                */

                $reportStatus = match ($appointment->status) {

                    'completed' => 'completed',

                    'cancelled',
                    'declined' => 'cancelled',

                    'expired',
                    'no_show' => 'expired',

                    default => 'pending',

                };

                /*
                |--------------------------------------------------------------------------
                | ACCOMMODATION STATUS
                |--------------------------------------------------------------------------
                */

                $accommodation = match ($appointment->status) {

                    'confirmed',
                    'checked_in',
                    'repairing',
                    'awaiting_completion',
                    'completed' => 'accommodated',

                    'cancelled',
                    'declined' => 'cancelled',

                    'expired',
                    'no_show' => 'unaccommodated',

                    default => 'pending',

                };

                /*
                |--------------------------------------------------------------------------
                | ADD APPOINTMENT TO REPORT COLLECTION
                |--------------------------------------------------------------------------
                */

                $rows->push([

                    'id' => $appointment->id,

                    'service_type' => 'appointment',

                    'type_label' => 'Appointment',

                    'sort_at' =>
                        $appointment->created_at
                            ?->getTimestamp() ?? 0,

                    'scheduled_at' =>
                        $appointment->getRawOriginal('scheduled_at')
                            ? \Carbon\CarbonImmutable::parse(
                                $appointment->getRawOriginal('scheduled_at'),
                                'Asia/Manila'
                            )->format('M d, Y h:i A') . ' PHT'
                            : null,

                    'reference' =>
                        $appointment->reference,

                    'date' =>
                        $appointment->created_at
                            ?->timezone('Asia/Manila')
                            ->format('M d, Y h:i A')
                            ?? 'Not recorded',

                    'rider' =>
                        $appointment->rider?->name
                        ?? 'Unknown',

                    'shop_id' => $shopId,

                    'shop' =>
                        $shop?->shop_name
                        ?? 'Not assigned',

                    'member_id' => $memberId,

                    'member' =>
                        $member?->name
                        ?? 'Not assigned',

                    'barangay' =>
                        $location['barangay_name']
                        ?? 'Unmatched',

                    'city' =>
                        ($location['within_city'] ?? false)
                            ? 'Calapan City'
                            : 'Unverified location',

                    'vehicle' =>
                        $vehicleType .
                        ($vehicleDetails !== ''
                            ? ' - ' . $vehicleDetails
                            : ''),

                    'vehicle_type' => $vehicleType,

                    'vehicle_brand' => $brand,

                    'vehicle_model' => $model,

                    'services' =>
                        implode(', ', $labels)
                        ?: 'Not recorded',

                    'service_keys' => $requested,

                    'service_labels' => $labels,

                    'specialization' =>
                        implode(
                            ', ',
                            $specializationLabels
                        )
                        ?: 'Not recorded',

                    'accommodation' => $accommodation,

                    'report_status' => $reportStatus,

                    'status' => $appointment->statusLabel(),

                    // Arrival waiting time is only
                    // applicable to roadside requests.

                    'wait' => null,

                    'response' => null,

                ]);

            }
        }

        /*
        |--------------------------------------------------------------------------
        | SORT ALL TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        $rows = $rows
            ->sortByDesc('sort_at')
            ->values();

        $search = trim($filters['search'] ?? '');

        if ($search !== '') {

            $keyword = mb_strtolower($search);

            $rows = $rows->filter(function ($row) use ($keyword) {

                $fields = [

                    $row['reference'] ?? '',
                    $row['type_label'] ?? '',
                    $row['scheduled_at'] ?? '',

                    $row['date'] ?? '',

                    $row['rider'] ?? '',

                    $row['shop'] ?? '',

                    $row['member'] ?? '',

                    $row['barangay'] ?? '',

                    $row['city'] ?? '',

                    $row['vehicle'] ?? '',

                    $row['vehicle_type'] ?? '',

                    $row['vehicle_brand'] ?? '',

                    $row['vehicle_model'] ?? '',

                    $row['services'] ?? '',

                    $row['specialization'] ?? '',

                    $row['status'] ?? '',

                    $row['report_status'] ?? '',

                    $row['accommodation'] ?? '',

                ];

                $text = mb_strtolower(
                    implode(' ', $fields)
                );

                return str_contains(
                    $text,
                    $keyword
                );

            })->values();

        }

        asort($shops, SORT_NATURAL | SORT_FLAG_CASE);
        asort($mechanics, SORT_NATURAL | SORT_FLAG_CASE);
        asort($vehicles);
        asort($services);
        asort($specializationOptions);

        /*
        |--------------------------------------------------------------------------
        | REPORT STATISTICS
        |--------------------------------------------------------------------------
        */



        // FIXMOTO_FILTERED_PRINT_CSV

        // Printed summaries must include only
        // records matching the applied status filter.

        if (
            $request->boolean('print')
            && $filters['status'] !== 'all'
        ) {

            $rows = $rows
                ->where(
                    'report_status',
                    $filters['status']
                )
                ->values();

        }

        $waitingRecords = $rows->whereNotNull('wait');

        $stats = [

            'Total records' => $rows->count(),

            'Completed' => $rows
                ->where('report_status', 'completed')
                ->count(),

            'Pending' => $rows
                ->where('report_status', 'pending')
                ->count(),

            'Cancelled' => $rows
                ->where('report_status', 'cancelled')
                ->count(),

            'Expired' => $rows
                ->where('report_status', 'expired')
                ->count(),

            'Average arrival wait' =>
                $waitingRecords->isEmpty()

                    ? 'Not recorded'

                    : round(
                        $waitingRecords->avg('wait') / 60,
                        1
                    ) . ' min',

        ];

        /*
        |--------------------------------------------------------------------------
        | ROLE-BASED PERFORMANCE SUMMARY
        |--------------------------------------------------------------------------
        |
        | Admin: Group by mechanic shop.
        | Mechanic shop: Group by individual mechanic.
        |
        */

        $performanceBreakdown = collect();

        if (
            in_array(
                $role,
                ['admin', 'mechanic'],
                true
            )
        ) {

            $groupKey = $role === 'admin'
                ? 'shop_id'
                : 'member_id';

            $nameKey = $role === 'admin'
                ? 'shop'
                : 'member';

            $performanceBreakdown = $rows

                ->filter(
                    fn ($row) =>
                        !empty($row[$groupKey])
                        && $row['accommodation']
                            === 'accommodated'
                )

                ->groupBy($groupKey)

                ->map(function ($group) use (
                    $groupKey,
                    $nameKey
                ) {

                    $waiting = $group
                        ->whereNotNull('wait');

                    return [

                        'id' => $group
                            ->first()[$groupKey],

                        'name' => $group
                            ->first()[$nameKey],

                        'total' => $group->count(),

                        'completed' => $group
                            ->where(
                                'report_status',
                                'completed'
                            )
                            ->count(),

                        'pending' => $group
                            ->where(
                                'report_status',
                                'pending'
                            )
                            ->count(),

                        'cancelled' => $group
                            ->where(
                                'report_status',
                                'cancelled'
                            )
                            ->count(),

                        'expired' => $group
                            ->where(
                                'report_status',
                                'expired'
                            )
                            ->count(),

                        'average_wait' =>
                            $waiting->isEmpty()

                                ? 'Not recorded'

                                : round(
                                    $waiting->avg('wait') / 60,
                                    1
                                ) . ' min',

                    ];

                })

                ->sortByDesc('total')

                ->values();

        }

        /*
        |--------------------------------------------------------------------------
        | SERVICE STATUS FILTER
        |--------------------------------------------------------------------------
        |
        | All statuses is the default.
        | New requests will not be hidden.
        |
        */

        if ($filters['status'] !== 'all') {

            $rows = $rows
                ->where(
                    'report_status',
                    $filters['status']
                )
                ->values();

        }

        /*
        |--------------------------------------------------------------------------
        | SERVICE BREAKDOWN
        |--------------------------------------------------------------------------
        */

        $serviceBreakdown = [];

        foreach ($rows as $row) {

            foreach (
                array_unique($row['service_labels'])
                as $serviceName
            ) {

                $serviceBreakdown[$serviceName] =
                    ($serviceBreakdown[$serviceName] ?? 0)
                    + 1;

            }

        }

        arsort($serviceBreakdown);

        /*
        |--------------------------------------------------------------------------
        | PRINT AND PAGINATION
        |--------------------------------------------------------------------------
        */


        /*
        |--------------------------------------------------------------------------
        | EXPORT FILTERED REPORTS TO CSV
        |--------------------------------------------------------------------------
        |
        | Export all matching records.
        | Do not limit export to the current page.
        | Preserve existing role-based data access.
        |
        */

        if (($filters['export'] ?? null) === 'csv') {

            $columns = [

                'reference' =>
                    'Reference',

                'type_label' =>
                    'Service Type',

                'date' =>
                    'Request / Booking Date (PHT)',

                'scheduled_at' =>
                    'Appointment Schedule (PHT)',

                'rider' =>
                    'Rider',

                'shop' =>
                    'Mechanic Shop',

                'member' =>
                    'Assigned Mechanic',

                'services' =>
                    'Service Requested',

                'specialization' =>
                    'Mechanic Specialization',

                'barangay' =>
                    'Barangay',

                'city' =>
                    'City',

                'vehicle' =>
                    'Vehicle',

                'report_status' =>
                    'Service Status',

                'status' =>
                    'Detailed Status',

            ];

            // ADMIN REPORTS ARE GROUPED BY SHOP.

            if ($role === 'admin') {
                unset($columns['member']);
            }

            $filename = 'FixMoto-'
                . $role
                . '-reports-'
                . now('Asia/Manila')->format('Ymd-His')
                . '.csv';

            return response()->streamDownload(

                static function () use (
                    $rows,
                    $columns
                ) {

                    $output = fopen(
                        'php://output',
                        'wb'
                    );

                    // UTF-8 BOM FOR MICROSOFT EXCEL

                    fwrite(
                        $output,
                        "\xEF\xBB\xBF"
                    );

                    // CSV COLUMN HEADINGS

                    fputcsv(
                        $output,
                        array_values($columns),
                        ',',
                        '"',
                        ''
                    );

                    // EXPORT FILTERED RECORDS ONLY

                    foreach ($rows as $row) {

                        $values = [];

                        foreach (
                            $columns as $key => $heading
                        ) {

                            $value = (string) (
                                $row[$key] ?? ''
                            );

                            if ($key === 'report_status') {

                                $value = ucfirst(
                                    $value
                                );

                            }

                            // PREVENT CSV FORMULA INJECTION

                            if (
                                preg_match(
                                    '/^(?:[\t\r\n]|[\s\x{FEFF}]*[=+\-@])/u',
                                    $value
                                )
                            ) {

                                $value = "'" . $value;

                            }

                            $values[] = $value;

                        }

                        fputcsv(
                            $output,
                            $values,
                            ',',
                            '"',
                            ''
                        );

                    }

                    fclose($output);

                },

                $filename,

                [

                    'Content-Type' =>
                        'text/csv; charset=UTF-8',

                    'Cache-Control' =>
                        'private, no-store',

                ]

            );

        }

        $printing = $request->boolean('print');

        $page = LengthAwarePaginator::resolveCurrentPage();

        if ($printing) {

            $records = $rows;

        } else {

            $records = new LengthAwarePaginator(

                $rows
                    ->forPage($page, 20)
                    ->values(),

                $rows->count(),

                20,

                $page,

                [
                    'path' => $request->url(),
                ]

            );

            $records->appends($filters);

        }

        /*
        |--------------------------------------------------------------------------
        | RETURN EXISTING REPORT DESIGN
        |--------------------------------------------------------------------------
        */

        return view(

            $printing
                ? 'reports.print'
                : 'reports.index',

            compact(
                'role',
                'history',
                'filters',
                'barangays',
                'vehicles',
                'shops',
                'mechanics',
                'services',
                'specializationOptions',
                'serviceBreakdown',
                'performanceBreakdown',
                'records',
                'stats'
            )

        );

    }

    /*
    |--------------------------------------------------------------------------
    | GET SERVICE LOCATION
    |--------------------------------------------------------------------------
    */

    private function getLocation(
        $job,
        BarangayLocator $locator,
        $barangays
    ): array {

        if (
            is_numeric($job->latitude)
            && is_numeric($job->longitude)
        ) {

            return $locator->locate(
                (float) $job->latitude,
                (float) $job->longitude,
                $barangays
            );

        }

        return [
            'barangay_id' => null,
            'barangay_name' => null,
            'within_city' => false,
        ];

    }

    /*
    |--------------------------------------------------------------------------
    | CALCULATE ELAPSED TIME
    |--------------------------------------------------------------------------
    */

    private function elapsedSeconds(
        $start,
        $end
    ): ?int {

        if (!$start || !$end) {

            return null;

        }

        if ($end->lt($start)) {

            return null;

        }

        return (int) $start->diffInSeconds($end);

    }

}
