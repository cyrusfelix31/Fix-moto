<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DispatchSetting;
use App\Models\MechanicProfile;
use App\Models\ServiceRequest;
use App\Models\Vehicle;
use App\Services\AutomaticDispatchService;
use App\Services\ShopServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RiderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | RIDER DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard(Request $request): View
    {
        $user = $request->user();

        abort_unless(
            $user && $user->role === 'rider',
            403
        );

        return view('rider.dashboard', [
            'latestRoadsideRequest' => $user->riderRequests()->latest('id')->first(),

            'appointmentOverview' =>
                \App\Services\AppointmentOverview::forUser(
                    $user
                ),


            'vehicleCount' =>
                $user->vehicles()->where('is_active', true)->count(),

            'availableShopCount' => MechanicProfile::query()
                ->where('is_verified', true)
                ->where('verification_status', 'fully_verified')
                ->where('is_online', true)
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->whereHas('availableMembers')
                ->get()
                ->filter(
                    fn ($profile) =>
                        $profile->hasAvailableMechanic()
                )
                ->count(),

            'activeRequestCount' => $user->riderRequests()
                ->whereNotIn('dispatch_status', [
                    'completed',
                    'cancelled',
                    'no_mechanics',
                ])
                ->whereNotIn('service_status', [
                    'completed',
                    'cancelled',
                ])
                ->count(),

            'completedRequestCount' =>
                $user->riderRequests()
                    ->where('service_status', 'completed')
                    ->count(),

            'mechanicShops' => MechanicProfile::query()
                ->where('is_verified', true)
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->with('mechanic')
                ->withCount('activeMembers')
                ->get(),

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | RIDER VEHICLES
    |--------------------------------------------------------------------------
    */

    public function vehicles(Request $request): View
    {
        return view('rider.vehicles', [

            'vehicles' => $request->user()
                ->vehicles()
                ->where('is_active', true) // FM_ACTIVE_VEHICLE_FILTER
                ->latest()
                ->get(),

            'vehicleCategories' =>
                config('fixmoto.vehicle_categories', []),

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | REQUEST HISTORY
    |--------------------------------------------------------------------------
    */

    public function history(Request $request): View
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | GET ALL RIDER SERVICE REQUESTS
        |--------------------------------------------------------------------------
        */

        $records = ServiceRequest::query()
            ->where('rider_id', $user->id)
            ->with([
                'vehicle',
                'mechanic.mechanicProfile',
                'assignedMechanicMember',
                'statusHistory',
            ])
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | PREPARE DATA FOR EXISTING SERVICE HISTORY
        |--------------------------------------------------------------------------
        */

        $records->through(function (
            ServiceRequest $serviceRequest
        ) {

            /*
            |--------------------------------------------------------------------------
            | REQUESTED SERVICES
            |--------------------------------------------------------------------------
            */

            $services = $serviceRequest->services;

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
                    $serviceRequest->issue_category,
                ];

            }

            $services = ShopServiceCatalog::normalize(
                (array) $services
            );

            $serviceNames = array_map(
                fn ($service) =>
                    ShopServiceCatalog::label($service),
                $services
            );

            $serviceName = implode(
                ', ',
                $serviceNames
            );

            /*
            |--------------------------------------------------------------------------
            | CURRENT REQUEST STATUS
            |--------------------------------------------------------------------------
            */

            $serviceStatus =
                $serviceRequest->service_status
                ?? 'pending';

            $dispatchStatus =
                $serviceRequest->dispatch_status
                ?? 'pending';

            $status = 'Searching for a mechanic';

            $statusClass = 'expired';

            /*
            |--------------------------------------------------------------------------
            | CANCELLED
            |--------------------------------------------------------------------------
            */

            if (
                $serviceStatus === 'cancelled'
                || $dispatchStatus === 'cancelled'
            ) {

                $status = 'Cancelled';

                $statusClass = 'cancelled';

            }

            /*
            |--------------------------------------------------------------------------
            | COMPLETED
            |--------------------------------------------------------------------------
            */

            elseif (
                $serviceStatus === 'completed'
                || $dispatchStatus === 'completed'
            ) {

                $status = 'Completed';

                $statusClass = 'completed';

            }

            /*
            |--------------------------------------------------------------------------
            | EXPIRED
            |--------------------------------------------------------------------------
            */

            elseif (
                $serviceStatus === 'expired'
                || $dispatchStatus === 'expired'
                || ($serviceStatus === 'pending'
                    && in_array($dispatchStatus, ['pending', 'offered', 'no_mechanics'], true)
                    && !$serviceRequest->mechanic_id
                    && (!$serviceRequest->expires_at || $serviceRequest->expires_at->lte(now())))
            ) {

                $status = 'Expired';

                $statusClass = 'expired';

            }

            /*
            |--------------------------------------------------------------------------
            | REPAIR IN PROGRESS
            |--------------------------------------------------------------------------
            */

            elseif (
                $serviceStatus === 'repairing'
                || $serviceStatus === 'repair_in_progress'
            ) {

                $status = 'Repair in Progress';

            }

            /*
            |--------------------------------------------------------------------------
            | DIAGNOSING
            |--------------------------------------------------------------------------
            */

            elseif (
                $serviceStatus === 'diagnosing'
            ) {

                $status = 'Mechanic Diagnosing';

            }

            /*
            |--------------------------------------------------------------------------
            | ARRIVED
            |--------------------------------------------------------------------------
            */

            elseif (
                $serviceStatus === 'arrived'
            ) {

                $status = 'Mechanic Arrived';

            }

            /*
            |--------------------------------------------------------------------------
            | ON THE WAY
            |--------------------------------------------------------------------------
            */

            elseif (
                $serviceStatus === 'on_the_way'
            ) {

                $status = 'Mechanic on the Way';

            }

            /*
            |--------------------------------------------------------------------------
            | ACCEPTED
            |--------------------------------------------------------------------------
            */

            elseif (
                $serviceStatus === 'accepted'
                || $dispatchStatus === 'assigned'
                || $dispatchStatus === 'accepted'
            ) {

                $status = 'Accepted';

            }

            /*
            |--------------------------------------------------------------------------
            | WAITING FOR SHOP CONFIRMATION
            |--------------------------------------------------------------------------
            */

            elseif (
                $dispatchStatus === 'offered'
            ) {

                $status =
                    'Waiting for Shop Confirmation';

            }

            /*
            |--------------------------------------------------------------------------
            | NO AVAILABLE MECHANIC
            |--------------------------------------------------------------------------
            */

            elseif (
                $dispatchStatus === 'no_mechanics'
            ) {

                $status = 'No mechanic available';

            }

            /*
            |--------------------------------------------------------------------------
            | VEHICLE INFORMATION
            |--------------------------------------------------------------------------
            */

            $vehicle = $serviceRequest->vehicle;

            $vehicleName = $vehicle
                ? trim(implode(' ', array_filter([
                    $vehicle->brand,
                    $vehicle->model,
                    $vehicle->year,
                ])))
                : 'Vehicle unavailable';

            /*
            |--------------------------------------------------------------------------
            | MECHANIC SHOP INFORMATION
            |--------------------------------------------------------------------------
            */

            $mechanicUser =
                $serviceRequest->mechanic;

            $shopProfile =
                $mechanicUser?->mechanicProfile;

            $shopName =
                $shopProfile?->shop_name
                ?: 'Not assigned yet';

            /*
            |--------------------------------------------------------------------------
            | ASSIGNED MECHANIC INFORMATION
            |--------------------------------------------------------------------------
            */

            $assignedMechanic =
                $serviceRequest->assignedMechanicMember;

            $mechanicName =
                $assignedMechanic?->name
                ?: 'Not assigned yet';

            /*
            |--------------------------------------------------------------------------
            | SERVICE LOCATION
            |--------------------------------------------------------------------------
            */

            $barangay =
                $serviceRequest->barangay
                ?: $serviceRequest->landmark
                ?: 'Location not recorded';

            $city =
                $serviceRequest->city
                ?: 'Calapan City';

            /*
            |--------------------------------------------------------------------------
            | ARRIVAL WAITING TIME
            |--------------------------------------------------------------------------
            */

            $arrivalWaitingTime = null;

            $arrivalRecord = $serviceRequest
                ->statusHistory
                ->where('status', 'arrived')
                ->sortBy('created_at')
                ->first();

            if (
                $arrivalRecord?->created_at
                && $serviceRequest->created_at
            ) {

                $arrivalWaitingTime = max(
                    0,
                    (int) $serviceRequest
                        ->created_at
                        ->diffInSeconds(
                            $arrivalRecord->created_at,
                            false
                        )
                );

            }

            /*
            |--------------------------------------------------------------------------
            | RETURN EXISTING HISTORY CARD DATA
            |--------------------------------------------------------------------------
            */

            return [

                'id' =>
                    $serviceRequest->id,

                'reference' =>
                    $serviceRequest->reference,

                'services' =>
                    $serviceName
                    ?: 'Roadside Assistance',

                'status' =>
                    $status,

                'status_class' =>
                    $statusClass,

                'date' =>
                    $serviceRequest->created_at?->format(
                        'M d, Y'
                    ) ?? 'Not recorded',

                'time' =>
                    $serviceRequest->created_at?->format(
                        'h:i A'
                    ) ?? '',

                'vehicle' =>
                    $vehicleName,

                'barangay' =>
                    $barangay,

                'city' =>
                    $city,

                'shop' =>
                    $shopName,

                'mechanic' =>
                    $mechanicName,

                'wait' =>
                    $arrivalWaitingTime,

            ];

        });

        /*
        |--------------------------------------------------------------------------
        | KEEP ORIGINAL SERVICE HISTORY DESIGN
        |--------------------------------------------------------------------------
        */

        return view('rider.service-history', [

            'records' => $records,

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | GET ALL AVAILABLE SERVICES
    |--------------------------------------------------------------------------
    |
    | Includes all 14 default services:
    |
    | 1. Battery Repair
    | 2. Brake Repair
    | 3. Chain Repair and Adjustment
    | 4. Electrical Repair
    | 5. Engine Repair
    | 6. Flat Tire Repair
    | 7. Battery Replacement
    | 8. Tire Replacement
    | 9. Fuel System Repair
    | 10. Cooling System Repair
    | 11. Clutch Repair
    | 12. Transmission Repair
    | 13. Spark Plug Replacement
    | 14. Vehicle Diagnostics
    |
    | Also includes custom services registered by mechanic shops.
    |
    */

    private function getAvailableShopServices(): array
    {
        // FM_REGISTERED_EMERGENCY_SERVICES

        /*
        |--------------------------------------------------------------------------
        | GET EMERGENCY SERVICE CATALOG
        |--------------------------------------------------------------------------
        |
        | Appointment-only services are automatically excluded.
        |
        */

        $emergencyServices =
            \App\Services\AppointmentServiceCatalog::roadsideOptions();


        /*
        |--------------------------------------------------------------------------
        | GET REGISTERED SERVICES FROM VERIFIED SHOPS
        |--------------------------------------------------------------------------
        */

        $registeredServices = MechanicProfile::query()

            ->where('is_verified', true)

            ->where(
                'verification_status',
                'fully_verified'
            )

            ->get(['services'])

            ->flatMap(function ($shop) {

                return ShopServiceCatalog::normalize(
                    $shop->services ?? []
                );

            })

            ->all();


        /*
        |--------------------------------------------------------------------------
        | MATCH REGISTERED SERVICES WITH EMERGENCY CATALOG
        |--------------------------------------------------------------------------
        |
        | Only services offered by at least one verified shop
        | will be displayed in Request Help.
        |
        */

        return ShopServiceCatalog::matchingServices(

            $registeredServices,

            $emergencyServices

        );
    }


    /*
    |--------------------------------------------------------------------------
    | REQUEST HELP PAGE
    |--------------------------------------------------------------------------
    |
    | Step 1: Select Vehicle
    | Step 2: Select Services and Describe the Problem
    | Step 3: Location and Review
    |
    */

    public function requestHelp(Request $request): View
    {
        return view('rider.request-help', [

            'vehicles' => $request->user()
                ->vehicles()
                ->where('is_active', true) // FM_ACTIVE_VEHICLE_FILTER
                ->latest()
                ->get(),

            'vehicleCategories' =>
                config('fixmoto.vehicle_categories', []),

            'availableServices' =>
                $this->getAvailableShopServices(),

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | ALLOWED VEHICLE TYPES
    |--------------------------------------------------------------------------
    */

    private function allowedVehicleTypes(): array
    {
        $catalog = config(
            'vehicle_registration_catalog',
            []
        );

        $allowed = [];

        foreach ($catalog as $category => $transmissions) {

            $types = [];

            foreach ($transmissions as $vehicleTypes) {

                $types = array_merge(
                    $types,
                    array_keys($vehicleTypes)
                );

            }

            $allowed[$category] = array_values(
                array_unique($types)
            );

        }

        return $allowed;
    }


    /*
    |--------------------------------------------------------------------------
    | REGISTER VEHICLE
    |--------------------------------------------------------------------------
    */

    public function storeVehicle(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | NORMALIZE INPUT VALUES
        |--------------------------------------------------------------------------
        */

        $request->merge([

            'brand' => is_string(
                $request->input('brand')
            )

                ? trim($request->input('brand'))

                : $request->input('brand'),

            'model' => is_string(
                $request->input('model')
            )

                ? trim($request->input('model'))

                : $request->input('model'),

            'plate_number' => is_string(
                $request->input('plate_number')
            )

                ? mb_strtoupper(
                    trim($request->input('plate_number'))
                )

                : $request->input('plate_number'),

        ]);


        /*
        |--------------------------------------------------------------------------
        | GET ALLOWED VEHICLE CATEGORIES
        |--------------------------------------------------------------------------
        */

        $vehicleCategories = config(
            'fixmoto.vehicle_categories',
            []
        );

        $allowedVehicleTypes =
            $this->allowedVehicleTypes();


        /*
        |--------------------------------------------------------------------------
        | VALIDATE VEHICLE INFORMATION
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'vehicle_category' => [
                'required',
                'string',
                Rule::in(
                    array_keys($vehicleCategories)
                ),
            ],

            'transmission' => [
                'required',
                Rule::in(
                    $request->input('vehicle_category') === 'two_wheeled'
                        ? ['automatic', 'manual', 'semi_automatic']
                        : ['automatic', 'manual']
                ),
            ],

            'vehicle_type' => [
                'required',
                'string',
                'max:100',
            ],

            'brand' => [
                'required',
                'string',
                'max:100',
                'not_in:__other__',
            ],

            'model' => [
                'required',
                'string',
                'max:100',
                'not_in:__other__',
            ],

            'year' => [
                'required',
                'integer',
                'between:1950,'.date('Y'),
            ],

            'plate_number' => [
                'required',
                'string',
                'max:30',
                'regex:/^[A-Z0-9]+(?:[ -][A-Z0-9]+)*$/',
            ],

        ], [

            'vehicle_category.required' =>
                'Please select a vehicle category.',

            'vehicle_category.in' =>
                'Please select a valid vehicle category.',

            'transmission.required' =>
                'Please select the transmission type.',

            'transmission.in' =>
                'Please select a valid transmission type for this vehicle.',

            'vehicle_type.required' =>
                'Please select your vehicle type.',

            'brand.required' =>
                'Please select or enter your vehicle brand.',

            'brand.not_in' =>
                'Please enter your actual vehicle brand.',

            'brand.max' =>
                'Vehicle brand must not exceed 100 characters.',

            'model.required' =>
                'Please select or enter your vehicle model.',

            'model.not_in' =>
                'Please enter your actual vehicle model.',

            'model.max' =>
                'Vehicle model must not exceed 100 characters.',

            'year.required' =>
                'Please select the manufacturing year.',

            'year.integer' =>
                'Please enter a valid manufacturing year.',

            'year.between' =>
                'Please select a valid manufacturing year.',

            'plate_number.required' =>
                'Please enter your vehicle plate number.',

            'plate_number.regex' =>
                'Plate number may contain letters, numbers, spaces, and hyphens only.',

            'plate_number.max' =>
                'Plate number must not exceed 30 characters.',

        ]);


        /*
        |--------------------------------------------------------------------------
        | VALIDATE VEHICLE CATEGORY AND TYPE
        |--------------------------------------------------------------------------
        */

        $category = $data['vehicle_category'];

        // FM_TRANSMISSION_FIRST_VALIDATION

        $catalog = config(
            'vehicle_registration_catalog',
            []
        );

        $selectedTransmission = $data['transmission'];

        $compatibleTypes =
            $catalog[$category][$selectedTransmission]
            ?? [];

        if (empty($compatibleTypes)) {

            throw ValidationException::withMessages([
                'transmission' =>
                    'Select a valid transmission for this vehicle category.',
            ]);
        }

        if (!array_key_exists(
            $data['vehicle_type'],
            $compatibleTypes
        )) {

            throw ValidationException::withMessages([
                'vehicle_type' =>
                    'The selected vehicle type is not compatible with the transmission.',
            ]);
        }

        $compatibleBrands =
            $compatibleTypes[$data['vehicle_type']];

        if (!array_key_exists(
            $data['brand'],
            $compatibleBrands
        )) {

            throw ValidationException::withMessages([
                'brand' =>
                    'Select a compatible vehicle brand.',
            ]);
        }

        $compatibleModels =
            $compatibleBrands[$data['brand']];

        if (!in_array(
            $data['model'],
            $compatibleModels,
            true
        )) {

            throw ValidationException::withMessages([
                'model' =>
                    'The selected model does not match the vehicle specifications.',
            ]);
        }


        $allowedTypes = $allowedVehicleTypes[
            $category
        ] ?? [];

        if (!in_array(

            $data['vehicle_type'],

            $allowedTypes,

            true

        )) {

            throw ValidationException::withMessages([

                'vehicle_type' =>
                    'The selected vehicle type does not match the vehicle category.',

            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | VALIDATE BRAND AND MODEL
        |--------------------------------------------------------------------------
        */

        $data['brand'] = trim(
            $data['brand']
        );

        $data['model'] = trim(
            $data['model']
        );

        if ($data['brand'] === '') {

            throw ValidationException::withMessages([

                'brand' =>
                    'Please enter a valid vehicle brand.',

            ]);

        }

        if ($data['model'] === '') {

            throw ValidationException::withMessages([

                'model' =>
                    'Please enter a valid vehicle model.',

            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | NORMALIZE PLATE NUMBER
        |--------------------------------------------------------------------------
        */

        $plateNumber = trim(
            $data['plate_number'] ?? ''
        );

        $data['plate_number'] =

            $plateNumber !== ''

                ? mb_strtoupper($plateNumber)

                : null;

        $data['year'] = (int) $data['year'];


        /*
        |--------------------------------------------------------------------------
        | SAVE VEHICLE
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $request,
            $data
        ): void {

            $vehicle = $request->user()

                ->vehicles()

                ->create([

                    'vehicle_category' =>
                        $data['vehicle_category'],

                    'vehicle_type' =>
                        $data['vehicle_type'],

                    'transmission' =>
                        $data['transmission'],

                    'brand' =>
                        $data['brand'],

                    'model' =>
                        $data['model'],

                    'year' =>
                        $data['year'],

                    'plate_number' =>
                        $data['plate_number'],

                ]);


            /*
            |--------------------------------------------------------------------------
            | RECORD VEHICLE AUDIT LOG
            |--------------------------------------------------------------------------
            */

            AuditLog::record(

                $request->user(),

                'vehicle.created',

                details: [

                    'vehicle_id' =>
                        $vehicle->id,

                    'vehicle_category' =>
                        $vehicle->vehicle_category,

                    'vehicle_type' =>
                        $vehicle->vehicle_type,

                    'brand' =>
                        $vehicle->brand,

                    'model' =>
                        $vehicle->model,

                ]

            );

        }, 3);


        return redirect()

            ->route('rider.vehicles.index')

            ->with(
                'success',
                'Vehicle added successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE SERVICE REQUEST
    |--------------------------------------------------------------------------
    */

    public function storeRequest(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | RETRIEVE SERVICE CATALOG
        |--------------------------------------------------------------------------
        |
        | All default and registered custom services.
        |
        */

        $allowedServices =
            $this->getAvailableShopServices();


        /*
        |--------------------------------------------------------------------------
        | VALIDATE SERVICE REQUEST
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | VEHICLE VALIDATION
            |--------------------------------------------------------------------------
            */

            'vehicle_id' => [
                'required',
                'integer',
                'exists:vehicles,id',
            ],


            /*
            |--------------------------------------------------------------------------
            | MULTIPLE SERVICE SELECTION
            |--------------------------------------------------------------------------
            */

            'services' => [
                'required_without:issue_category',
                'array',
                'min:1',
                'max:10',
            ],

            'services.*' => [
                'required',
                'string',
                'distinct',
                'max:100',
                Rule::in($allowedServices),
            ],


            /*
            |--------------------------------------------------------------------------
            | LEGACY SINGLE SERVICE SUPPORT
            |--------------------------------------------------------------------------
            */

            'issue_category' => [
                'required_without:services',
                'nullable',
                'string',
                'max:100',
                Rule::in($allowedServices),
            ],


            /*
            |--------------------------------------------------------------------------
            | OPTIONAL PROBLEM DESCRIPTION
            |--------------------------------------------------------------------------
            |
            | The description is located in Step 2.
            | Riders may submit a request without a description.
            |
            */

            'problem_description' => [
                'nullable',
                'string',
                'max:500',
            ],


            /*
            |--------------------------------------------------------------------------
            | OPTIONAL LEGACY NOTES
            |--------------------------------------------------------------------------
            */

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],


            /*
            |--------------------------------------------------------------------------
            | GPS LOCATION VALIDATION
            |--------------------------------------------------------------------------
            */

            'latitude' => [
                'required',
                'numeric',
                'between:13.1,13.7',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:121.1,121.5',
            ],


            /*
            |--------------------------------------------------------------------------
            | NEARBY LANDMARK
            |--------------------------------------------------------------------------
            */

            'landmark' => [
                'nullable',
                'string',
                'max:255',
            ],

        ], [

            'vehicle_id.required' =>
                'Please select a vehicle.',

            'vehicle_id.exists' =>
                'The selected vehicle is not available.',

            'services.required_without' =>
                'Please select at least one service.',

            'services.array' =>
                'Please select valid services.',

            'services.min' =>
                'Please select at least one service.',

            'services.max' =>
                'You can select a maximum of 10 services.',

            'services.*.required' =>
                'Please select a valid service.',

            'services.*.distinct' =>
                'Duplicate services are not allowed.',

            'services.*.in' =>
                'A selected service is no longer available. Please refresh the page.',

            'services.*.max' =>
                'Service names must not exceed 100 characters.',

            'issue_category.in' =>
                'The selected service is not available.',

            'problem_description.string' =>
                'Please enter a valid problem description.',

            'problem_description.max' =>
                'Problem description must not exceed 500 characters.',

            'latitude.required' =>
                'Please pin your service location.',

            'longitude.required' =>
                'Please pin your service location.',

            'latitude.numeric' =>
                'Invalid latitude coordinates.',

            'longitude.numeric' =>
                'Invalid longitude coordinates.',

            'latitude.between' =>
                'Your location is outside the FixMoto service area.',

            'longitude.between' =>
                'Your location is outside the FixMoto service area.',

            'landmark.max' =>
                'Nearby landmark must not exceed 255 characters.',

        ]);


        /*
        |--------------------------------------------------------------------------
        | VERIFY VEHICLE OWNERSHIP
        |--------------------------------------------------------------------------
        */

        $vehicle = Vehicle::whereKey(

            $data['vehicle_id']

        )

            ->where(

                'user_id',

                $request->user()->id

            )

            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | NORMALIZE SELECTED SERVICES
        |--------------------------------------------------------------------------
        */

        $selectedServices =
            ShopServiceCatalog::normalize(

                $data['services']

                    ?? [

                        $data['issue_category'] ?? null

                    ]

            );


        /*
        |--------------------------------------------------------------------------
        | PREVENT EMPTY SERVICE REQUESTS
        |--------------------------------------------------------------------------
        */

        if (empty($selectedServices)) {

            throw ValidationException::withMessages([

                'services' =>
                    'Please select at least one service.',

            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | PREVENT EXCESSIVE SERVICE SELECTION
        |--------------------------------------------------------------------------
        */

        if (count($selectedServices) > 10) {

            throw ValidationException::withMessages([

                'services' =>
                    'You can select a maximum of 10 services.',

            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | VERIFY SELECTED SERVICES
        |--------------------------------------------------------------------------
        |
        | Checks if all requested services are valid catalog options.
        |
        | Actual mechanic availability and specialization are checked
        | during automatic dispatch.
        |
        */

        if (!ShopServiceCatalog::supports(

            \App\Services\VehicleRoadsideCompatibility::options($vehicle),

            $selectedServices

        )) {

            throw ValidationException::withMessages([

                'services' =>
                    'One or more selected services are not available in the service catalog.',

            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | GET OPTIONAL PROBLEM DESCRIPTION
        |--------------------------------------------------------------------------
        */

        $problemDescription = trim(

            $data['problem_description'] ?? ''

        );


        /*
        |--------------------------------------------------------------------------
        | CREATE SERVICE REQUEST
        |--------------------------------------------------------------------------
        */

        $serviceRequest = DB::transaction(

            function () use (

                $request,

                $vehicle,

                $data,

                $selectedServices,

                $problemDescription

            ) {

                // FM_ARCHIVE_REQUEST_GUARD

                $currentVehicle = \App\Models\Vehicle::query()
                    ->whereKey($vehicle->id)
                    ->where('user_id', $request->user()->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!ShopServiceCatalog::supports(
                    \App\Services\VehicleRoadsideCompatibility::options($currentVehicle),
                    $selectedServices
                )) {
                    throw ValidationException::withMessages([
                        'services' => 'Select only services compatible with your vehicle.',
                    ]);
                }

                if (!$currentVehicle->is_active) {

                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'vehicle_id' =>
                            'Please select an active vehicle. Archived vehicles cannot request roadside assistance.',
                    ]);
                }


                /*
                |--------------------------------------------------------------------------
                | GENERATE UNIQUE REQUEST REFERENCE
                |--------------------------------------------------------------------------
                */

                do {

                    $reference =

                        'FM-'

                        .now()->format('Ymd')

                        .'-'

                        .strtoupper(
                            bin2hex(random_bytes(3))
                        );

                } while (

                    ServiceRequest::query()

                        ->where('reference', $reference)

                        ->exists()

                );


                /*
                |--------------------------------------------------------------------------
                | SAVE SERVICE REQUEST
                |--------------------------------------------------------------------------
                */

                $serviceRequest = ServiceRequest::create([

                    'reference' =>
                        $reference,


                    /*
                    |--------------------------------------------------------------------------
                    | RIDER INFORMATION
                    |--------------------------------------------------------------------------
                    */

                    'rider_id' =>
                        $request->user()->id,

                    'vehicle_id' =>
                        $vehicle->id,


                    /*
                    |--------------------------------------------------------------------------
                    | REQUESTED SERVICES
                    |--------------------------------------------------------------------------
                    */

                    'issue_category' =>
                        $selectedServices[0],

                    'services' =>
                        $selectedServices,


                    /*
                    |--------------------------------------------------------------------------
                    | PROBLEM DESCRIPTION
                    |--------------------------------------------------------------------------
                    */

                    'problem_description' =>
                        $problemDescription,

                    'notes' =>
                        $data['notes'] ?? null,


                    /*
                    |--------------------------------------------------------------------------
                    | RIDER LOCATION
                    |--------------------------------------------------------------------------
                    */

                    'latitude' =>
                        $data['latitude'],

                    'longitude' =>
                        $data['longitude'],

                    'landmark' =>
                        $data['landmark'] ?? null,


                    /*
                    |--------------------------------------------------------------------------
                    | MECHANIC ASSIGNMENT
                    |--------------------------------------------------------------------------
                    */

                    'mechanic_id' =>
                        null,

                    'mechanic_shop_member_id' =>
                        null,


                    /*
                    |--------------------------------------------------------------------------
                    | INITIAL REQUEST STATUS
                    |--------------------------------------------------------------------------
                    */

                    'dispatch_status' =>
                        'pending',

                    'service_status' =>
                        'pending',


                    /*
                    |--------------------------------------------------------------------------
                    | REQUEST EXPIRATION
                    |--------------------------------------------------------------------------
                    */

                    'expires_at' => now()->addMinutes(DispatchSetting::dispatchTimeout()),

                ]);


                /*
                |--------------------------------------------------------------------------
                | RECORD REQUEST AUDIT LOG
                |--------------------------------------------------------------------------
                */

                AuditLog::record(

                    $request->user(),

                    'service_request.created',

                    details: [

                        'reference' =>
                            $serviceRequest->reference,

                        'vehicle_id' =>
                            $vehicle->id,

                        'requested_services' =>
                            $selectedServices,

                        'dispatch_status' =>
                            'pending',

                    ]

                );


                return $serviceRequest;

            },

            3

        );


        /*
        |--------------------------------------------------------------------------
        | AUTOMATIC MECHANIC DISPATCH
        |--------------------------------------------------------------------------
        |
        | The existing automatic dispatch service is responsible
        | for checking:
        |
        | 1. Mechanic shop verification
        | 2. Shop online status
        | 3. Mechanic availability
        | 4. Matching services
        | 5. Matching mechanic specializations
        | 6. Distance from rider
        |
        */

        try {

            app(AutomaticDispatchService::class)

                ->dispatchRequest(

                    $serviceRequest->id

                );

        } catch (\Throwable $exception) {

            report($exception);

        }


        /*
        |--------------------------------------------------------------------------
        | REFRESH REQUEST STATUS
        |--------------------------------------------------------------------------
        */

        $serviceRequest->refresh();


        /*
        |--------------------------------------------------------------------------
        | GENERATE SUCCESS MESSAGE
        |--------------------------------------------------------------------------
        */

        $message = match (

            $serviceRequest->dispatch_status

        ) {

            'offered' =>

                'Your request was sent to a qualified mechanic shop. The shop owner will select your mechanic.',

            'assigned' =>

                'A qualified mechanic has been assigned to your request.',

            'no_mechanics' =>

                'No qualified mechanic is currently available for your selected services.',

            default =>

                'Your request has been submitted. We are searching for an available mechanic with the required specializations.',

        };


        /*
        |--------------------------------------------------------------------------
        | REDIRECT TO SERVICE REQUEST PAGE
        |--------------------------------------------------------------------------
        */

        return redirect()

            ->route(

                'rider.requests.show',

                $serviceRequest

            )

            ->with(

                'success',

                $message

            );
    }


    /*
    |--------------------------------------------------------------------------
    | DISPLAY SERVICE REQUEST
    |--------------------------------------------------------------------------
    */

    public function showRequest(

        Request $request,

        ServiceRequest $serviceRequest

    ) {

        /*
        |--------------------------------------------------------------------------
        | VERIFY REQUEST OWNERSHIP
        |--------------------------------------------------------------------------
        */

        abort_unless(

            (int) $serviceRequest->rider_id

                === (int) $request->user()->id,

            403

        );


        /*
        |--------------------------------------------------------------------------
        | LOAD RELATED REQUEST INFORMATION
        |--------------------------------------------------------------------------
        */

        $serviceRequest->load([

            'vehicle',

            'mechanic.mechanicProfile',

            'assignedMechanicMember',

            'dispatchAttempts.mechanic.mechanicProfile',

            'statusHistory',

            'quotations.items',

            'payments',

        ]);


        /*
        |--------------------------------------------------------------------------
        | DISPLAY RIDER REQUEST PAGE
        |--------------------------------------------------------------------------
        */

        return view(

            'rider.request',

            compact('serviceRequest')

        );
    }


    /*
    |--------------------------------------------------------------------------
    | RIDER SERVICE STATUS CONFIRMATION
    |--------------------------------------------------------------------------
    |
    | Riders are responsible for confirming:
    |
    | 1. Mechanic arrival
    | 2. Repair in progress
    | 3. Service completion
    |
    */

    public function updateStatus(

        Request $request,

        ServiceRequest $serviceRequest

    ) {

        /*
        |--------------------------------------------------------------------------
        | VERIFY REQUEST OWNERSHIP
        |--------------------------------------------------------------------------
        */

        abort_unless(

            (int) $serviceRequest->rider_id

                === (int) $request->user()->id,

            403

        );


        /*
        |--------------------------------------------------------------------------
        | VALIDATE CONFIRMATION
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'status' => [
                'required',
                'in:arrived,repairing,completed',
            ],

            'confirmed' => [
                'required',
                'accepted',
            ],

            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],

        ], [

            'status.required' =>
                'Please select a valid service status.',

            'status.in' =>
                'The selected service status is invalid.',

            'confirmed.required' =>
                'Please confirm this action.',

            'confirmed.accepted' =>
                'You must confirm this action before continuing.',

        ]);


        /*
        |--------------------------------------------------------------------------
        | UPDATE SERVICE PROGRESS
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (

            $request,

            $serviceRequest,

            $data

        ): void {

            /*
            |--------------------------------------------------------------------------
            | LOCK REQUEST DURING STATUS UPDATE
            |--------------------------------------------------------------------------
            */

            $serviceRequest = ServiceRequest::query()

                ->whereKey(

                    $serviceRequest->id

                )

                ->lockForUpdate()

                ->firstOrFail();


            /*
            |--------------------------------------------------------------------------
            | VERIFY OWNERSHIP AGAIN
            |--------------------------------------------------------------------------
            */

            abort_unless(

                (int) $serviceRequest->rider_id

                    === (int) $request->user()->id,

                403

            );


            /*
            |--------------------------------------------------------------------------
            | VERIFY DISPATCH STATUS
            |--------------------------------------------------------------------------
            */

            abort_if(

                $serviceRequest->dispatch_status
                    !== 'assigned',

                409,

                'This request has not been assigned.'

            );


            /*
            |--------------------------------------------------------------------------
            | VERIFY ASSIGNED MECHANIC
            |--------------------------------------------------------------------------
            */

            abort_if(

                !$serviceRequest->mechanic_shop_member_id,

                422,

                'No mechanic has been assigned.'

            );


            /*
            |--------------------------------------------------------------------------
            | ALLOWED SERVICE STATUS TRANSITIONS
            |--------------------------------------------------------------------------
            */

            $allowedTransitions = [

                'on_the_way' =>
                    'arrived',

                'arrived' =>
                    'repairing',

                'diagnosing' =>
                    'repairing',

                'repairing' =>
                    'completed',

            ];


            /*
            |--------------------------------------------------------------------------
            | PREVENT INVALID STATUS TRANSITIONS
            |--------------------------------------------------------------------------
            */

            $nextStatus =

                $allowedTransitions[

                    $serviceRequest->service_status

                ] ?? null;

            abort_if(

                $nextStatus !== $data['status'],

                422,

                'Invalid service status transition.'

            );


            /*
            |--------------------------------------------------------------------------
            | SAVE NEW SERVICE STATUS
            |--------------------------------------------------------------------------
            */

            $serviceRequest->update([

                'service_status' =>
                    $data['status'],

            ]);


            /*
            |--------------------------------------------------------------------------
            | DEFAULT STATUS HISTORY MESSAGES
            |--------------------------------------------------------------------------
            */

            $statusMessages = [

                'arrived' =>

                    'The rider confirmed that the mechanic has arrived.',

                'repairing' =>

                    'The rider confirmed that the repair has started.',

                'completed' =>

                    'The rider confirmed that the service has been completed.',

            ];


            /*
            |--------------------------------------------------------------------------
            | RECORD SERVICE STATUS HISTORY
            |--------------------------------------------------------------------------
            */

            $serviceRequest->statusHistory()->create([

                'status' =>
                    $data['status'],

                'note' =>
                    $data['note']

                    ?? $statusMessages[
                        $data['status']
                    ],

                'changed_by' =>
                    $request->user()->id,

            ]);


            /*
            |--------------------------------------------------------------------------
            | RECORD RIDER AUDIT LOG
            |--------------------------------------------------------------------------
            */

            AuditLog::record(

                $request->user(),

                'rider.service_status_confirmed',

                details: [

                    'service_request_reference' =>
                        $serviceRequest->reference,

                    'status' =>
                        $data['status'],

                ]

            );

        }, 3);


        /*
        |--------------------------------------------------------------------------
        | RECHECK PENDING REQUESTS AFTER COMPLETION
        |--------------------------------------------------------------------------
        */

        if ($data['status'] === 'completed') {

            try {

                app(AutomaticDispatchService::class)

                    ->process();

            } catch (\Throwable $exception) {

                report($exception);

            }

        }


        /*
        |--------------------------------------------------------------------------
        | SUCCESS MESSAGES
        |--------------------------------------------------------------------------
        */

        $messages = [

            'arrived' =>

                'Mechanic arrival confirmed successfully.',

            'repairing' =>

                'Repair started successfully.',

            'completed' =>

                'Service completed successfully.',

        ];


        /*
        |--------------------------------------------------------------------------
        | REDIRECT TO SERVICE REQUEST
        |--------------------------------------------------------------------------
        */

        return redirect()

            ->route(

                'rider.requests.show',

                $serviceRequest

            )

            ->with(

                'success',

                $messages[$data['status']]

            );
    }
}
