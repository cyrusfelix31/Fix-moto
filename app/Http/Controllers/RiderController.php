<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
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
    // RIDER DASHBOARD

    public function dashboard(Request $request): View
    {
        $user = $request->user();

        return view('rider.dashboard', [

            'vehicleCount' =>
                $user->vehicles()->count(),

            'availableShopCount' => MechanicProfile::query()
                ->where('is_verified', true)
                ->where(
                    'verification_status',
                    'fully_verified'
                )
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

    // RIDER VEHICLES

    public function vehicles(Request $request): View
    {
        return view('rider.vehicles', [

            'vehicles' => $request->user()
                ->vehicles()
                ->latest()
                ->get(),

            'vehicleCategories' =>
                config('fixmoto.vehicle_categories'),

        ]);
    }

    // REQUEST HISTORY

    public function history(Request $request): View
    {
        return view('rider.history', [

            'requests' => $request->user()
                ->riderRequests()
                ->with('vehicle')
                ->latest()
                ->paginate(15),

        ]);
    }

    // REQUEST HELP
    // DYNAMIC SERVICE OPTIONS

    public function requestHelp(Request $request): View
    {
        return view('rider.request-help', [

            'vehicles' => $request->user()
                ->vehicles()
                ->latest()
                ->get(),

            'vehicleCategories' =>
                config('fixmoto.vehicle_categories'),

            'availableServices' =>
                ShopServiceCatalog::riderOptions(),

        ]);
    }

    // REGISTER VEHICLE

    public function storeVehicle(Request $request)
    {
        $data = $request->validate([

            'brand' => [
                'required',
                'string',
                'max:100',
            ],

            'model' => [
                'required',
                'string',
                'max:100',
            ],

            'year' => [
                'required',
                'integer',
                'between:1950,'.(date('Y') + 1),
            ],

            'plate_number' => [
                'nullable',
                'string',
                'max:30',
            ],

            'vehicle_type' => [
                'required',
                'string',
                'max:100',
            ],

            'vehicle_category' => [
                'required',

                Rule::in(
                    array_keys(
                        config('fixmoto.vehicle_categories')
                    )
                ),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],

        ]);

        DB::transaction(function () use (
            $request,
            $data
        ): void {

            $vehicle = $request->user()
                ->vehicles()
                ->create($data);

            AuditLog::record(
                $request->user(),
                'vehicle.created',
                details: [
                    'vehicle_id' => $vehicle->id,
                ]
            );

        });

        return redirect()
            ->route('rider.vehicles.index')
            ->with(
                'success',
                'Vehicle added.'
            );
    }

    // SUBMIT ROADSIDE ASSISTANCE REQUEST

    public function storeRequest(Request $request)
    {
        $allowedServices =
            ShopServiceCatalog::riderOptions();

        $data = $request->validate([

            'vehicle_id' => [
                'required',
                'integer',
                'exists:vehicles,id',
            ],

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
                Rule::in($allowedServices),
            ],

            'issue_category' => [
                'required_without:services',
                'nullable',
                'string',
                'max:100',
                Rule::in($allowedServices),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'problem_description' => [
                'nullable',
                'string',
                'max:2000',
            ],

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

            'landmark' => [
                'nullable',
                'string',
                'max:255',
            ],

        ], [

            'services.required_without' =>
                'Please select at least one service.',

            'services.min' =>
                'Please select at least one service.',

            'services.max' =>
                'You can select a maximum of 10 services.',

            'services.*.in' =>
                'A selected service is no longer available. Please refresh the page.',

            'latitude.required' =>
                'Please pin your service location.',

            'longitude.required' =>
                'Please pin your service location.',

        ]);

        // VERIFY VEHICLE OWNERSHIP

        $vehicle = Vehicle::whereKey(
            $data['vehicle_id']
        )
            ->where(
                'user_id',
                $request->user()->id
            )
            ->firstOrFail();

        // NORMALIZE REQUESTED SERVICES

        $selectedServices =
            ShopServiceCatalog::normalize(

                $data['services']
                    ?? [$data['issue_category'] ?? null]

            );

        if (empty($selectedServices)) {

            throw ValidationException::withMessages([
                'services' =>
                    'Please select at least one service.',
            ]);

        }

        $notes = $data['notes']
            ?? $data['problem_description']
            ?? '';

        // CREATE WAITING SERVICE REQUEST

        $serviceRequest = DB::transaction(
            function () use (

                $request,
                $vehicle,
                $data,
                $selectedServices,
                $notes

            ) {

                $serviceRequest = ServiceRequest::create([

                    'reference' =>
                        'FM-'
                        .now()->format('Ymd')
                        .'-'
                        .strtoupper(
                            bin2hex(random_bytes(3))
                        ),

                    'rider_id' =>
                        $request->user()->id,

                    'vehicle_id' =>
                        $vehicle->id,

                    'issue_category' =>
                        $selectedServices[0],

                    'services' =>
                        $selectedServices,

                    'problem_description' =>
                        $notes,

                    'notes' =>
                        $data['notes'] ?? null,

                    'latitude' =>
                        $data['latitude'],

                    'longitude' =>
                        $data['longitude'],

                    'landmark' =>
                        $data['landmark'] ?? null,

                    'mechanic_id' => null,

                    'mechanic_shop_member_id' => null,

                    'dispatch_status' => 'pending',

                    'service_status' => 'pending',

                    'expires_at' => now()->addMinutes(

                        max(
                            1,
                            (int) config(
                                'fixmoto.dispatch_timeout',
                                120
                            )
                        )

                    ),

                ]);

                AuditLog::record(

                    $request->user(),

                    'service_request.created',

                    details: [

                        'reference' =>
                            $serviceRequest->reference,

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

        // FIND A QUALIFIED SHOP
        // DO NOT AUTOMATICALLY SELECT A MECHANIC

        try {

            app(AutomaticDispatchService::class)
                ->dispatchRequest(
                    $serviceRequest->id
                );

        } catch (\Throwable $exception) {

            report($exception);

        }

        $serviceRequest->refresh();

        // KEEP REQUEST PENDING IF NO QUALIFIED SHOP EXISTS

        $message =
            $serviceRequest->dispatch_status === 'offered'

                ? 'Your request was sent to a qualified mechanic shop. The shop owner will select your mechanic.'

                : 'Your request has been submitted. We are searching for an available mechanic with the required specializations.';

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

    // DISPLAY SERVICE REQUEST

    public function showRequest(
        Request $request,
        ServiceRequest $serviceRequest
    ) {

        abort_unless(

            (int) $serviceRequest->rider_id
                === (int) $request->user()->id,

            403

        );

        $serviceRequest->load([

            'vehicle',

            'mechanic.mechanicProfile',

            'assignedMechanicMember',

            'dispatchAttempts',

            'statusHistory',

            'quotations.items',

            'payments',

        ]);

        return view(
            'rider.request',
            compact('serviceRequest')
        );
    }

    // RIDER CONFIRMS SERVICE PROGRESS

    public function updateStatus(
        Request $request,
        ServiceRequest $serviceRequest
    ) {

        abort_unless(

            (int) $serviceRequest->rider_id
                === (int) $request->user()->id,

            403

        );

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

        ]);

        DB::transaction(function () use (

            $request,
            $serviceRequest,
            $data

        ): void {

            $serviceRequest = ServiceRequest::query()

                ->whereKey(
                    $serviceRequest->id
                )

                ->lockForUpdate()

                ->firstOrFail();

            abort_unless(

                (int) $serviceRequest->rider_id
                    === (int) $request->user()->id,

                403

            );

            abort_if(

                $serviceRequest->dispatch_status
                    !== 'assigned',

                409,

                'This request has not been assigned.'

            );

            abort_if(

                !$serviceRequest->mechanic_shop_member_id,

                422,

                'No mechanic has been assigned.'

            );

            // PREVENT SKIPPING STATUS STEPS

            $allowed = [

                'on_the_way' => 'arrived',

                'arrived' => 'repairing',

                'diagnosing' => 'repairing',

                'repairing' => 'completed',

            ];

            abort_if(

                ($allowed[
                    $serviceRequest->service_status
                ] ?? null) !== $data['status'],

                422,

                'Invalid service status transition.'

            );

            // UPDATE RIDER-CONFIRMED STATUS

            $serviceRequest->update([

                'service_status' =>
                    $data['status'],

            ]);

            $notes = [

                'arrived' =>
                    'The rider confirmed that the mechanic has arrived.',

                'repairing' =>
                    'The rider confirmed that the repair has started.',

                'completed' =>
                    'The rider confirmed that the service has been completed.',

            ];

            $serviceRequest->statusHistory()->create([

                'status' =>
                    $data['status'],

                'note' =>
                    $data['note']
                        ?? $notes[$data['status']],

                'changed_by' =>
                    $request->user()->id,

            ]);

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

        // MECHANIC BECOMES AVAILABLE AFTER COMPLETION
        // AUTOMATICALLY RECHECK WAITING RIDER REQUESTS

        if ($data['status'] === 'completed') {

            try {

                app(AutomaticDispatchService::class)
                    ->process();

            } catch (\Throwable $exception) {

                report($exception);

            }
        }

        $messages = [

            'arrived' =>
                'Mechanic arrival confirmed successfully.',

            'repairing' =>
                'Repair started successfully.',

            'completed' =>
                'Service completed successfully.',

        ];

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
