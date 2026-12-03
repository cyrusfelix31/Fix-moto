<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceProgressController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CHECK IF MECHANIC IS TRAVELLING
    |--------------------------------------------------------------------------
    */

    private function travelling(ServiceRequest $job): bool
    {
        return $job->dispatch_status === 'assigned'
            && $job->mechanic_id
            && $job->mechanic_shop_member_id
            && in_array(
                $job->service_status,
                ['accepted', 'on_the_way'],
                true
            );
    }

    /*
    |--------------------------------------------------------------------------
    | GET SERVICE PROGRESS
    |--------------------------------------------------------------------------
    */

    public function show(
        Request $request,
        ServiceRequest $serviceRequest
    ): JsonResponse {

        $viewer = $request->user();

        $isRider =
            (int) $serviceRequest->rider_id
            === (int) $viewer->id;

        $isMechanic =
            (int) $serviceRequest->mechanic_id
            === (int) $viewer->id;

        /*
        |--------------------------------------------------------------------------
        | VERIFY ACCESS PERMISSION
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $viewer->role === 'admin'
            || $isRider
            || $isMechanic,
            403
        );

        /*
        |--------------------------------------------------------------------------
        | SERVICE STATUS INFORMATION
        |--------------------------------------------------------------------------
        */

        $data = [

            'service_status' =>
                $serviceRequest->service_status,

            'dispatch_status' =>
                $serviceRequest->dispatch_status,

            'updated_at' =>
                $serviceRequest->updated_at
                    ?->toIso8601String(),

            'tracking' => null,

        ];

        /*
        |--------------------------------------------------------------------------
        | DISPLAY ASSIGNED MECHANIC SHOP LOCATION
        |--------------------------------------------------------------------------
        |
        | Registered shop location remains visible even when
        | the mechanic has arrived or completed the service.
        |
        */

        if (

            $isRider &&

            $serviceRequest->mechanic_id &&

            in_array(

                $serviceRequest->service_status,

                [
                    'accepted',
                    'on_the_way',
                    'arrived',
                    'diagnosing',
                    'repairing',
                    'completed',
                ],

                true

            )

        ) {

            /*
            |--------------------------------------------------------------------------
            | GET ASSIGNED MECHANIC SHOP
            |--------------------------------------------------------------------------
            */

            $shop =
                $serviceRequest
                    ->mechanic
                    ?->mechanicProfile;

            /*
            |--------------------------------------------------------------------------
            | GET LATEST LIVE GPS LOCATION
            |--------------------------------------------------------------------------
            |
            | Live GPS is only available while the assigned
            | mechanic is travelling to the rider.
            |
            */

            $live = null;

            if ($this->travelling($serviceRequest)) {

                $live = DB::table(
                    'service_request_live_locations'
                )

                    ->where(
                        'service_request_id',
                        $serviceRequest->id
                    )

                    ->where(
                        'mechanic_id',
                        $serviceRequest->mechanic_id
                    )

                    ->where(
                        'mechanic_shop_member_id',
                        $serviceRequest->mechanic_shop_member_id
                    )

                    ->where(
                        'reported_at',
                        '>=',
                        now()->subSeconds(90)
                    )

                    ->first();

            }

            /*
            |--------------------------------------------------------------------------
            | RETURN SHOP AND MECHANIC INFORMATION
            |--------------------------------------------------------------------------
            */

            $data['tracking'] = [

                'shop_name' =>
                    $shop?->shop_name,

                'mechanic_name' =>
                    $serviceRequest
                        ->assignedMechanicMember
                        ?->name,

                /*
                |--------------------------------------------------------------------------
                | REGISTERED SHOP COORDINATES
                |--------------------------------------------------------------------------
                */

                'shop_latitude' =>
                    $shop?->latitude,

                'shop_longitude' =>
                    $shop?->longitude,

                /*
                |--------------------------------------------------------------------------
                | LOCATION SOURCE
                |--------------------------------------------------------------------------
                */

                'source' =>
                    $live ? 'live' : 'shop',

                /*
                |--------------------------------------------------------------------------
                | CURRENT TRACKING COORDINATES
                |--------------------------------------------------------------------------
                */

                'latitude' =>
                    $live?->latitude
                    ?? $shop?->latitude,

                'longitude' =>
                    $live?->longitude
                    ?? $shop?->longitude,

                'reported_at' =>
                    $live?->reported_at,

            ];

        }

        /*
        |--------------------------------------------------------------------------
        | RETURN JSON RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()

            ->json($data)

            ->header(
                'Cache-Control',
                'no-store, private'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | RECEIVE MECHANIC LIVE GPS LOCATION
    |--------------------------------------------------------------------------
    */

    public function location(
        Request $request,
        ServiceRequest $serviceRequest
    ): JsonResponse {

        /*
        |--------------------------------------------------------------------------
        | VERIFY MECHANIC ROLE
        |--------------------------------------------------------------------------
        */

        abort_unless(

            $request->user()->role === 'mechanic',

            403

        );

        /*
        |--------------------------------------------------------------------------
        | VALIDATE GPS INFORMATION
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'enabled' => [
                'required',
                'boolean',
            ],

            'latitude' => [
                'required_if:enabled,true',
                'nullable',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required_if:enabled,true',
                'nullable',
                'numeric',
                'between:-180,180',
            ],

            'accuracy' => [
                'required_if:enabled,true',
                'nullable',
                'numeric',
                'between:0,100',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | REQUIRE COORDINATES WHEN GPS IS ENABLED
        |--------------------------------------------------------------------------
        */

        if ($data['enabled']) {

            abort_if(

                !isset(

                    $data['latitude'],

                    $data['longitude'],

                    $data['accuracy']

                ),

                422

            );

        }

        /*
        |--------------------------------------------------------------------------
        | SAVE GPS INFORMATION
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (

            $request,

            $serviceRequest,

            $data

        ) {

            /*
            |--------------------------------------------------------------------------
            | LOCK SERVICE REQUEST
            |--------------------------------------------------------------------------
            */

            $job = ServiceRequest::query()

                ->whereKey($serviceRequest->id)

                ->lockForUpdate()

                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | VERIFY ASSIGNED MECHANIC
            |--------------------------------------------------------------------------
            */

            abort_unless(

                (int) $job->mechanic_id

                    ===

                (int) $request->user()->id,

                403

            );

            $rows = DB::table(

                'service_request_live_locations'

            )->where(

                'service_request_id',

                $job->id

            );

            /*
            |--------------------------------------------------------------------------
            | DISABLE LIVE GPS
            |--------------------------------------------------------------------------
            */

            if (!$data['enabled']) {

                $rows->delete();

                return;

            }

            /*
            |--------------------------------------------------------------------------
            | VERIFY ACTIVE SERVICE REQUEST
            |--------------------------------------------------------------------------
            */

            abort_unless(

                $this->travelling($job),

                409,

                'Tracking is no longer available.'

            );

            /*
            |--------------------------------------------------------------------------
            | SAVE LATEST LIVE GPS LOCATION
            |--------------------------------------------------------------------------
            */

            DB::table(
                'service_request_live_locations'
            )

                ->updateOrInsert(

                    [

                        'service_request_id' =>
                            $job->id,

                    ],

                    [

                        'mechanic_id' =>
                            $job->mechanic_id,

                        'mechanic_shop_member_id' =>
                            $job->mechanic_shop_member_id,

                        'latitude' =>
                            $data['latitude'],

                        'longitude' =>
                            $data['longitude'],

                        'accuracy' =>
                            $data['accuracy'],

                        'reported_at' =>
                            now(),

                    ]

                );

        });

        /*
        |--------------------------------------------------------------------------
        | RETURN SUCCESS RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()

            ->json([

                'ok' => true,

            ])

            ->header(

                'Cache-Control',

                'no-store, private'

            );
    }
}