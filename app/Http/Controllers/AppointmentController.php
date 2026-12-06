<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\MechanicProfile;
use App\Models\User;
use App\Services\ShopServiceCatalog;
use App\Services\ShopServiceMatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\CarbonImmutable;

class AppointmentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | APPOINTMENT CONSTANTS
    |--------------------------------------------------------------------------
    */

    private const OPEN = [
        'pending',
        'confirmed',
        'checked_in',
        'repairing',
        'awaiting_completion',
    ];

    private const STATUSES = [
        'pending',
        'confirmed',
        'declined',
        'checked_in',
        'repairing',
        'awaiting_completion',
        'completed',
        'cancelled',
        'expired',
        'no_show',
    ];

    private const SLOTS = [
        '08:00',
        '09:00',
        '10:00',
        '11:00',
        '13:00',
        '14:00',
        '15:00',
        '16:00',
    ];

    /*
    |--------------------------------------------------------------------------
    | VALIDATION ERROR
    |--------------------------------------------------------------------------
    */

    private function fail(string $message): never
    {
        throw ValidationException::withMessages([
            'appointment' => $message,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFIED MECHANIC SHOPS
    |--------------------------------------------------------------------------
    */

    private function verifiedShops()
    {
        return MechanicProfile::query()
            ->where('is_verified', true)
            ->where('verification_status', 'fully_verified');
    }

    /*
    |--------------------------------------------------------------------------
    | SHOPS ACCEPTING APPOINTMENTS
    |--------------------------------------------------------------------------
    */

    private function shops()
    {
        return $this->verifiedShops()
            ->where('appointments_enabled', true)
            ->with('activeMembers');
    }

    /*
    |--------------------------------------------------------------------------
    | RIDER SHOP DIRECTORY
    |--------------------------------------------------------------------------
    */

    private function directory(Request $request)
    {
        $shops = $this->verifiedShops()
            ->with('activeMembers')
            ->orderByDesc('is_online')
            ->orderBy('shop_name')
            ->get();

        $totalShops = $shops->count();

        $onlineShops = $shops
            ->where('is_online', true)
            ->count();

        $offlineShops = $totalShops - $onlineShops;

        return view(
            'appointments.directory',
            compact(
                'shops',
                'totalShops',
                'onlineShops',
                'offlineShops'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | REDIRECT TO RIDER HISTORY
    |--------------------------------------------------------------------------
    */

    private function riderHistory(string $message)
    {
        return redirect()
            ->route('rider.history', [
                'type' => 'appointment',
            ])
            ->with('success', $message);
    }

    /*
    |--------------------------------------------------------------------------
    | AVAILABLE TIME SLOTS
    |--------------------------------------------------------------------------
    */

    private function slotsFor(
        $shop,
        CarbonImmutable $date
    ): array {

        $days = $shop->appointment_days
            ?? [1, 2, 3, 4, 5, 6, 7];

        if (!in_array(
            $date->isoWeekday(),
            array_map('intval', $days),
            true
        )) {
            return [];
        }

        return array_values(
            array_intersect(
                self::SLOTS,
                $shop->appointment_slots ?? self::SLOTS
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MECHANIC APPOINTMENT SETTINGS
    |--------------------------------------------------------------------------
    */

    public function settings(Request $request)
    {
        abort_unless(
            $request->user()->role === 'mechanic',
            403
        );

        $data = $request->validate([
            'enabled' => 'required|boolean',
            'days' => 'nullable|array',
            'days.*' => 'integer|between:1,7',
            'slots' => 'nullable|array',
            'slots.*' => 'in:' . implode(',', self::SLOTS),
        ]);

        if (
            $data['enabled']
            && (
                empty($data['days'])
                || empty($data['slots'])
            )
        ) {
            $this->fail(
                'Select at least one day and time slot.'
            );
        }

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        DB::transaction(function () use (
            $profile,
            $data,
            $request
        ) {

            $shop = MechanicProfile::whereKey(
                $profile->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $data['enabled']
                && (
                    !$shop->is_verified
                    || $shop->verification_status !== 'fully_verified'
                )
            ) {
                $this->fail(
                    'Shop verification is required.'
                );
            }

            $shop->forceFill([

                'appointments_enabled' =>
                    (bool) $data['enabled'],

                'appointment_days' =>
                    array_values(
                        array_unique(
                            $data['days'] ?? []
                        )
                    ),

                'appointment_slots' =>
                    array_values(
                        array_unique(
                            $data['slots'] ?? []
                        )
                    ),

            ])->save();

            // Record appointment schedule changes.

            AuditLog::record(
                $request->user(),
                'appointment.schedule_updated',
                details: [
                    'mechanic_profile_id' => $shop->id,

                    'enabled' =>
                        (bool) $shop->appointments_enabled,
                ]
            );

        });

        return back()->with(
            'success',
            'Appointment schedule saved successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK QUALIFIED MECHANICS
    |--------------------------------------------------------------------------
    */

    private function qualified($shop, array $services)
    {
        if (
            empty($services)
            || !ShopServiceCatalog::supports(
                $shop->services ?? [],
                $services
            )
        ) {
            return collect();
        }

        return $shop->activeMembers->filter(

            fn ($member) =>
                ShopServiceMatcher::memberIsQualified(
                    $member,
                    $services
                )

        );
    }

    /*
    |--------------------------------------------------------------------------
    | APPOINTMENTS PAGE
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $user = $request->user();

        $role = $user->role;

        /*
        |--------------------------------------------------------------------------
        | RIDER APPOINTMENTS
        |--------------------------------------------------------------------------
        */

        if ($role === 'rider') {

            abort_if(
                $request->boolean('print'),
                403
            );

            if (
                $request->input('tab') === 'appointments'
            ) {

                return redirect()->route(
                    'rider.history',
                    [
                        'type' => 'appointment',
                    ]
                );
            }

            return $this->directory($request);
        }

        /*
        |--------------------------------------------------------------------------
        | APPOINTMENT DATABASE RECORDS
        |--------------------------------------------------------------------------
        */

        $query = Appointment::with([
            'rider',
            'vehicle',
            'shop',
            'member',
        ]);

        $profile = null;

        /*
        |--------------------------------------------------------------------------
        | MECHANIC SHOP DATA RESTRICTIONS
        |--------------------------------------------------------------------------
        */

        if ($role === 'mechanic') {

            $profile = $user
                ->mechanicProfile()
                ->firstOrFail();

            $profile->loadMissing('activeMembers');

            $query->where(
                'mechanic_profile_id',
                $profile->id
            );

        } else {

            abort_unless(
                $role === 'admin',
                403
            );

        }

        /*
        |--------------------------------------------------------------------------
        | SEARCH AND FILTERING
        |--------------------------------------------------------------------------
        */

        $filters = $request->validate([

            'status' => [
                'nullable',
                'in:' . implode(',', self::STATUSES),
            ],

            'search' => [
                'nullable',
                'string',
                'max:150',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | ADMIN AND PRINT REPORT FILTERS
        |--------------------------------------------------------------------------
        */

        if (
            $role === 'admin'
            || $request->boolean('print')
        ) {

            if (!empty($filters['status'])) {

                $query->where(
                    'status',
                    $filters['status']
                );

            }

            if (!empty($filters['search'])) {

                $term = '%'
                    . trim($filters['search'])
                    . '%';

                $query->where(function ($q) use ($term) {

                    $q->where(
                        'reference',
                        'like',
                        $term
                    )

                    ->orWhereHas(
                        'shop',
                        fn ($shop) =>
                            $shop->where(
                                'shop_name',
                                'like',
                                $term
                            )
                    )

                    ->orWhereHas(
                        'rider',
                        fn ($rider) =>
                            $rider->where(
                                'name',
                                'like',
                                $term
                            )
                    )

                    ->orWhereHas(
                        'member',
                        fn ($member) =>
                            $member->where(
                                'name',
                                'like',
                                $term
                            )
                    )

                    ->orWhereHas(
                        'vehicle',
                        function ($vehicle) use ($term) {

                            $vehicle->where(
                                'brand',
                                'like',
                                $term
                            )

                            ->orWhere(
                                'model',
                                'like',
                                $term
                            );

                        }
                    );

                });

            }

        }

        /*
        |--------------------------------------------------------------------------
        | PRIORITY SORTING
        |--------------------------------------------------------------------------
        */

        if ($role === 'mechanic') {

            $query->orderByRaw("
                CASE
                    WHEN status = 'pending' THEN 1
                    WHEN status = 'confirmed' THEN 2
                    WHEN status = 'checked_in' THEN 3
                    WHEN status = 'repairing' THEN 4
                    WHEN status = 'awaiting_completion' THEN 5
                    ELSE 6
                END
            ");

        }

        $query->latest('id');

        /*
        |--------------------------------------------------------------------------
        | PRINT REPORTS
        |--------------------------------------------------------------------------
        */

        if ($request->boolean('print')) {

            $records = $query->get();

            return view(
                'appointments.print',
                compact(
                    'records',
                    'role'
                )
            );

        }

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        $records = $query
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | ROLE-BASED APPOINTMENT INTERFACE
        |--------------------------------------------------------------------------
        */

        return view(

            $role === 'mechanic'
                ? 'appointments.mechanic'
                : 'appointments.index',

            compact(
                'records',
                'role',
                'profile'
            )

        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE APPOINTMENT
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        abort_unless(
            $request->user()->role === 'rider',
            403
        );

        $data = $request->validate([

            'shop_id' =>
                'nullable|integer',

            'vehicle_id' =>
                'nullable|integer',

            'services' =>
                'nullable|array|max:10',

            'services.*' =>
                'string|max:255',

        ]);

        /*
        |--------------------------------------------------------------------------
        | RIDER REGISTERED VEHICLES
        |--------------------------------------------------------------------------
        */

        $vehicles = $request->user()
            ->vehicles()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | AVAILABLE SERVICES
        |--------------------------------------------------------------------------
        */

        $services = ShopServiceCatalog::riderOptions();

        $selected = ShopServiceCatalog::normalize(
            $data['services'] ?? []
        );

        $preferredShop = null;

        $preferredShopId = $data['shop_id']
            ?? old('shop_id');

        /*
        |--------------------------------------------------------------------------
        | PREFERRED MECHANIC SHOP
        |--------------------------------------------------------------------------
        */

        if ($preferredShopId) {

            $preferredShop = $this->shops()
                ->whereKey($preferredShopId)
                ->first();

            if (!$preferredShop) {

                return redirect()

                    ->route('rider.appointments')

                    ->withErrors([

                        'appointment' =>
                            'The selected shop is not accepting appointments.',

                    ]);

            }

            /*
            |--------------------------------------------------------------------------
            | SHOP SERVICES
            |--------------------------------------------------------------------------
            */

            $services = ShopServiceCatalog::matchingServices(

                ShopServiceCatalog::riderOptions(),

                $preferredShop->services ?? []

            );

            $selected = ShopServiceCatalog::matchingServices(
                $selected,
                $services
            );

        }

        /*
        |--------------------------------------------------------------------------
        | APPOINTMENT BOOKING FORM
        |--------------------------------------------------------------------------
        */

        return view(

            'appointments.create',

            [
                'vehicles' => $vehicles,

                'services' => $services,

                'selected' => $selected,

                'slots' => self::SLOTS,

                'preferredShop' => $preferredShop,

                'preferredShopId' => $preferredShopId,
            ]

        );
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK AVAILABLE APPOINTMENT SCHEDULES
    |--------------------------------------------------------------------------
    */

    public function options(Request $request)
    {
        abort_unless(
            $request->user()->role === 'rider',
            403
        );

        $data = $request->validate([

            'services' =>
                'required|array|min:1|max:10',

            'services.*' =>
                'required|string|max:255',

            'date' =>
                'required|date_format:Y-m-d',

            'shop_id' =>
                'nullable|integer',

        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDATE SELECTED SERVICES
        |--------------------------------------------------------------------------
        */

        $services = ShopServiceCatalog::normalize(
            $data['services']
        );

        if (
            empty($services)
            || !ShopServiceCatalog::supports(
                ShopServiceCatalog::riderOptions(),
                $services
            )
        ) {
            $this->fail(
                'Invalid service selection.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDATE APPOINTMENT DATE
        |--------------------------------------------------------------------------
        */

        $date = CarbonImmutable::parse(
            $data['date'],
            'Asia/Manila'
        );

        $today = CarbonImmutable::now(
            'Asia/Manila'
        )->startOfDay();

        if ($date->lt($today)) {

            $this->fail(
                'Appointment date cannot be in the past.'
            );

        }

        if ($date->gt($today->addDays(60))) {

            $this->fail(
                'Select a date within 60 days.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | FIND ELIGIBLE MECHANIC SHOPS
        |--------------------------------------------------------------------------
        */

        $query = $this->shops()
            ->orderByDesc('is_online')
            ->orderBy('shop_name');

        if (!empty($data['shop_id'])) {

            $query->whereKey(
                $data['shop_id']
            );

        }

        $shops = $query->get();

        $result = [];

        foreach ($shops as $shop) {

            /*
            |--------------------------------------------------------------------------
            | CHECK QUALIFIED MECHANICS
            |--------------------------------------------------------------------------
            */

            if (
                $this->qualified(
                    $shop,
                    $services
                )->isEmpty()
            ) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | CHECK RESERVED TIME SLOTS
            |--------------------------------------------------------------------------
            */

            $busy = Appointment::where(
                'mechanic_profile_id',
                $shop->id
            )

                ->whereIn(
                    'status',
                    self::OPEN
                )

                ->whereDate(
                    'scheduled_at',
                    $data['date']
                )

                ->pluck('scheduled_at')

                ->map(
                    fn ($value) =>
                        CarbonImmutable::parse(
                            $value,
                            'Asia/Manila'
                        )->format('H:i')
                )

                ->all();

            /*
            |--------------------------------------------------------------------------
            | RETURN AVAILABLE FUTURE SCHEDULES
            |--------------------------------------------------------------------------
            */

            $slots = array_values(
                array_filter(

                    $this->slotsFor(
                        $shop,
                        $date
                    ),

                    fn ($slot) =>

                        !in_array(
                            $slot,
                            $busy,
                            true
                        )

                        && CarbonImmutable::parse(
                            $data['date'] . ' ' . $slot,
                            'Asia/Manila'
                        )->isFuture()

                )
            );

            if (!empty($slots)) {

                $result[] = [

                    'id' => $shop->id,

                    'name' => $shop->shop_name,

                    'address' => $shop->service_address,

                    'is_online' =>
                        (bool) $shop->is_online,

                    'status' =>
                        $shop->is_online
                            ? 'Online'
                            : 'Offline',

                    'slots' => $slots,

                ];

            }

        }

        return response()->json($result);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE APPOINTMENT
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        abort_unless(
            $request->user()->role === 'rider',
            403
        );

        /*
        |--------------------------------------------------------------------------
        | VALIDATE APPOINTMENT FORM
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'vehicle_id' =>
                'required|integer',

            'shop_id' =>
                'required|integer',

            'services' =>
                'required|array|min:1|max:10',

            'services.*' =>
                'required|string|max:255',

            'date' =>
                'required|date_format:Y-m-d',

            'time' =>
                'required|in:' . implode(
                    ',',
                    self::SLOTS
                ),

            'notes' =>
                'nullable|string|max:1000',

        ]);

        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | VERIFY VEHICLE OWNERSHIP
        |--------------------------------------------------------------------------
        */

        $vehicle = $user->vehicles()
            ->findOrFail(
                $data['vehicle_id']
            );

        /*
        |--------------------------------------------------------------------------
        | VALIDATE SERVICES
        |--------------------------------------------------------------------------
        */

        $services = ShopServiceCatalog::normalize(
            $data['services']
        );

        if (
            empty($services)
            || !ShopServiceCatalog::supports(
                ShopServiceCatalog::riderOptions(),
                $services
            )
        ) {

            $this->fail(
                'Invalid service selection.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | VALIDATE DATE AND TIME
        |--------------------------------------------------------------------------
        */

        $at = CarbonImmutable::parse(
            $data['date'] . ' ' . $data['time'],
            'Asia/Manila'
        );

        $lastDate = CarbonImmutable::now(
            'Asia/Manila'
        )
            ->addDays(60)
            ->endOfDay();

        if (
            !$at->isFuture()
            || $at->gt($lastDate)
        ) {

            $this->fail(
                'Select a future appointment date within 60 days.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | SAVE APPOINTMENT USING DATABASE TRANSACTION
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (

            $data,
            $user,
            $vehicle,
            $services,
            $at

        ) {

            /*
            |--------------------------------------------------------------------------
            | LOCK RIDER RECORD
            |--------------------------------------------------------------------------
            */

            User::whereKey($user->id)

                ->lockForUpdate()

                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | VERIFY MECHANIC SHOP
            |--------------------------------------------------------------------------
            */

            $shop = $this->shops()

                ->whereKey(
                    $data['shop_id']
                )

                ->lockForUpdate()

                ->first();

            if (!$shop) {

                $this->fail(
                    'The selected shop is no longer accepting appointments.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | VERIFY QUALIFIED MECHANIC
            |--------------------------------------------------------------------------
            */

            if (
                $this->qualified(
                    $shop,
                    $services
                )->isEmpty()
            ) {

                $this->fail(
                    'This mechanic shop has no qualified mechanic for all selected services.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | VERIFY APPOINTMENT SLOT
            |--------------------------------------------------------------------------
            */

            if (!in_array(

                $data['time'],

                $this->slotsFor(
                    $shop,
                    $at
                ),

                true

            )) {

                $this->fail(
                    'The selected appointment schedule is unavailable.'
                );

            }

            if (!$at->isFuture()) {

                $this->fail(
                    'The selected appointment time has already passed.'
                );

            }

            $time = $at->format(
                'Y-m-d H:i:s'
            );

            /*
            |--------------------------------------------------------------------------
            | PREVENT SHOP DOUBLE BOOKING
            |--------------------------------------------------------------------------
            */

            $shopBooked = Appointment::where(
                'mechanic_profile_id',
                $shop->id
            )

                ->where(
                    'scheduled_at',
                    $time
                )

                ->whereIn(
                    'status',
                    self::OPEN
                )

                ->exists();

            if ($shopBooked) {

                $this->fail(
                    'This appointment slot is already booked. Please choose another time.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | PREVENT RIDER DOUBLE BOOKING
            |--------------------------------------------------------------------------
            */

            $riderBooked = Appointment::where(
                'rider_id',
                $user->id
            )

                ->where(
                    'scheduled_at',
                    $time
                )

                ->whereIn(
                    'status',
                    self::OPEN
                )

                ->exists();

            if ($riderBooked) {

                $this->fail(
                    'You already have an appointment at this time.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | CREATE APPOINTMENT RECORD
            |--------------------------------------------------------------------------
            */

            $created = Appointment::create([

                'reference' =>

                    'FM-APT-'

                    . now('Asia/Manila')->format('Ymd')

                    . '-'

                    . Str::upper(
                        Str::random(8)
                    ),

                'rider_id' =>
                    $user->id,

                'vehicle_id' =>
                    $vehicle->id,

                'mechanic_profile_id' =>
                    $shop->id,

                'mechanic_shop_member_id' =>
                    null,

                'services' =>
                    $services,

                'scheduled_at' =>
                    $time,

                'status' =>
                    'pending',

                'notes' =>
                    $data['notes'] ?? null,

            ]);

            /*
            |--------------------------------------------------------------------------
            | RECORD APPOINTMENT CREATION IN AUDIT LOGS
            |--------------------------------------------------------------------------
            */

            AuditLog::record(

                $user,

                'appointment.created',

                details: [

                    'reference' =>
                        $created->reference,

                    'mechanic_profile_id' =>
                        $shop->id,

                    'scheduled_at' =>
                        $time,

                ]

            );

        });

        /*
        |--------------------------------------------------------------------------
        | AUTOMATIC REDIRECT TO RIDER HISTORY
        |--------------------------------------------------------------------------
        */

        return $this->riderHistory(
            'Your appointment request has been sent successfully. Please wait for the mechanic shop to confirm your booking.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE APPOINTMENT STATUS
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Appointment $appointment
    ) {

        /*
        |--------------------------------------------------------------------------
        | VALIDATE APPOINTMENT ACTION
        |--------------------------------------------------------------------------
        */

        $data = $request->validate([

            'action' =>
                'required|in:confirm,decline,cancel,check_in,start,finish,complete',

            'member_id' =>
                'nullable|integer',

            'reason' =>
                'nullable|string|max:500',

        ]);

        $user = $request->user();

        DB::transaction(function () use (

            $appointment,
            $data,
            $user

        ) {

            /*
            |--------------------------------------------------------------------------
            | LOCK MECHANIC SHOP AND APPOINTMENT RECORD
            |--------------------------------------------------------------------------
            */

            $shop = MechanicProfile::whereKey(
                $appointment->mechanic_profile_id
            )

                ->lockForUpdate()

                ->firstOrFail();

            $a = Appointment::whereKey(
                $appointment->id
            )

                ->lockForUpdate()

                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | CHECK APPOINTMENT OWNERSHIP
            |--------------------------------------------------------------------------
            */

            $rider =

                $user->role === 'rider'

                && (int) $a->rider_id === (int) $user->id;

            $mechanic =

                $user->role === 'mechanic'

                && (int) $shop->user_id === (int) $user->id;

            abort_unless(
                $rider || $mechanic,
                403
            );

            $action = $data['action'];

            $next = null;

            /*
            |--------------------------------------------------------------------------
            | CONFIRM APPOINTMENT
            |--------------------------------------------------------------------------
            */

            if (
                $action === 'confirm'
                && $mechanic
                && $a->status === 'pending'
            ) {

                /*
                |--------------------------------------------------------------------------
                | VALIDATE SCHEDULE
                |--------------------------------------------------------------------------
                */

                $scheduled = CarbonImmutable::parse(

                    $a->getRawOriginal('scheduled_at'),

                    'Asia/Manila'

                );

                if (!$scheduled->isFuture()) {

                    $this->fail(
                        'The appointment schedule has already passed.'
                    );

                }

                /*
                |--------------------------------------------------------------------------
                | VERIFY SHOP STATUS
                |--------------------------------------------------------------------------
                */

                if (
                    !$shop->is_verified
                    || $shop->verification_status !== 'fully_verified'
                ) {

                    $this->fail(
                        'Shop verification is required.'
                    );

                }

                /*
                |--------------------------------------------------------------------------
                | ASSIGN QUALIFIED MECHANIC
                |--------------------------------------------------------------------------
                */

                $member = $this->qualified(

                    $shop,

                    $a->services

                )

                    ->firstWhere(

                        'id',

                        (int) ($data['member_id'] ?? 0)

                    );

                if (!$member) {

                    $this->fail(
                        'Select a qualified active mechanic.'
                    );

                }

                /*
                |--------------------------------------------------------------------------
                | PREVENT MECHANIC DOUBLE BOOKING
                |--------------------------------------------------------------------------
                */

                $busy = Appointment::where(

                    'mechanic_shop_member_id',

                    $member->id

                )

                    ->where(

                        'scheduled_at',

                        $a->getRawOriginal('scheduled_at')

                    )

                    ->whereIn(

                        'status',

                        self::OPEN

                    )

                    ->where(

                        'id',

                        '!=',

                        $a->id

                    )

                    ->exists();

                if ($busy) {

                    $this->fail(
                        'The selected mechanic is already booked.'
                    );

                }

                /*
                |--------------------------------------------------------------------------
                | ROADside REQUEST AND APPOINTMENT CONFLICT CHECK
                |--------------------------------------------------------------------------
                */

                $bufferMinutes = max(

                    15,

                    (int) config(

                        'fixmoto.appointment_dispatch_buffer_minutes',

                        120

                    )

                );

                $reservationLimit = CarbonImmutable::now(

                    'Asia/Manila'

                )->addMinutes(
                    $bufferMinutes
                );

                if (

                    $scheduled->lte(
                        $reservationLimit
                    )

                    && !$shop->availableMembers(false)

                        ->whereKey($member->id)

                        ->exists()

                ) {

                    $this->fail(
                        'This mechanic is busy. Select an available mechanic for this upcoming appointment.'
                    );

                }

                /*
                |--------------------------------------------------------------------------
                | SAVE ASSIGNED MECHANIC
                |--------------------------------------------------------------------------
                */

                $a->mechanic_shop_member_id = $member->id;

                $next = 'confirmed';

            }

            /*
            |--------------------------------------------------------------------------
            | DECLINE APPOINTMENT
            |--------------------------------------------------------------------------
            */

            elseif (

                $action === 'decline'

                && $mechanic

                && $a->status === 'pending'

            ) {

                if (
                    trim($data['reason'] ?? '') === ''
                ) {

                    $this->fail(
                        'Enter a reason for declining the appointment.'
                    );

                }

                $next = 'declined';

            }

            /*
            |--------------------------------------------------------------------------
            | CANCEL APPOINTMENT
            |--------------------------------------------------------------------------
            */

            elseif (

                $action === 'cancel'

                && in_array(

                    $a->status,

                    [
                        'pending',
                        'confirmed',
                    ],

                    true

                )

            ) {

                if (
                    trim($data['reason'] ?? '') === ''
                ) {

                    $this->fail(
                        'Enter a cancellation reason.'
                    );

                }

                $next = 'cancelled';

            }

            /*
            |--------------------------------------------------------------------------
            | CONFIRM RIDER CHECK-IN
            |--------------------------------------------------------------------------
            */

            elseif (

                $action === 'check_in'

                && $mechanic

                && $a->status === 'confirmed'

            ) {

                $scheduled = CarbonImmutable::parse(

                    $a->getRawOriginal('scheduled_at'),

                    'Asia/Manila'

                );

                /*
                |--------------------------------------------------------------------------
                | CHECK APPOINTMENT DATE
                |--------------------------------------------------------------------------
                */

                if (

                    $scheduled->toDateString()

                    !== CarbonImmutable::now(

                        'Asia/Manila'

                    )->toDateString()

                ) {

                    $this->fail(
                        'Check-in is available only on the appointment date.'
                    );

                }

                /*
                |--------------------------------------------------------------------------
                | CHECK-IN OPENS 15 MINUTES BEFORE APPOINTMENT
                |--------------------------------------------------------------------------
                */

                if (

                    $scheduled

                        ->subMinutes(15)

                        ->isFuture()

                ) {

                    $this->fail(
                        'Check-in opens 15 minutes before the appointment.'
                    );

                }

                /*
                |--------------------------------------------------------------------------
                | ONE-HOUR APPOINTMENT GRACE PERIOD
                |--------------------------------------------------------------------------
                */

                if (

                    $scheduled

                        ->addHour()

                        ->isPast()

                ) {

                    $this->fail(
                        'The appointment grace period has passed. Please rebook.'
                    );

                }

                /*
                |--------------------------------------------------------------------------
                | VERIFY ASSIGNED MECHANIC AVAILABILITY
                |--------------------------------------------------------------------------
                |
                | Ignore the reservation buffer because the
                | mechanic is checking in an assigned appointment.
                | Existing active-service restrictions still apply.
                |
                */

                $member = $shop->availableMembers(false)

                    ->whereKey(

                        $a->mechanic_shop_member_id

                    )

                    ->lockForUpdate()

                    ->first();

                if (

                    !$member

                    || !ShopServiceMatcher::memberIsQualified(

                        $member,

                        $a->services

                    )

                ) {

                    $this->fail(
                        'The assigned mechanic is busy or no longer qualified.'
                    );

                }

                $next = 'checked_in';

            }

            /*
            |--------------------------------------------------------------------------
            | START VEHICLE REPAIR
            |--------------------------------------------------------------------------
            */

            elseif (

                $action === 'start'

                && $mechanic

                && $a->status === 'checked_in'

            ) {

                $next = 'repairing';

            }

            /*
            |--------------------------------------------------------------------------
            | FINISH VEHICLE REPAIR
            |--------------------------------------------------------------------------
            */

            elseif (

                $action === 'finish'

                && $mechanic

                && $a->status === 'repairing'

            ) {

                $next = 'awaiting_completion';

            }

            /*
            |--------------------------------------------------------------------------
            | RIDER CONFIRMS REPAIR COMPLETION
            |--------------------------------------------------------------------------
            */

            elseif (

                $action === 'complete'

                && $rider

                && $a->status === 'awaiting_completion'

            ) {

                $next = 'completed';

            }

            /*
            |--------------------------------------------------------------------------
            | INVALID STATUS TRANSITION
            |--------------------------------------------------------------------------
            */

            if (!$next) {

                $this->fail(
                    'This action is not allowed for the current appointment status.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | RECORD PREVIOUS STATUS
            |--------------------------------------------------------------------------
            */

            $previousStatus = $a->status;

            /*
            |--------------------------------------------------------------------------
            | UPDATE APPOINTMENT STATUS
            |--------------------------------------------------------------------------
            */

            $a->status = $next;

            /*
            |--------------------------------------------------------------------------
            | SAVE DECLINE OR CANCELLATION REASON
            |--------------------------------------------------------------------------
            */

            if (

                in_array(

                    $next,

                    [
                        'declined',
                        'cancelled',
                    ],

                    true

                )

            ) {

                $a->reason = trim(

                    $data['reason'] ?? ''

                );

            }

            /*
            |--------------------------------------------------------------------------
            | SAVE APPOINTMENT
            |--------------------------------------------------------------------------
            */

            $a->save();

            /*
            |--------------------------------------------------------------------------
            | RECORD APPOINTMENT ACTIVITIES IN ADMIN AUDIT LOGS
            |--------------------------------------------------------------------------
            */

            AuditLog::record(

                $user,

                'appointment.' . $next,

                details: [

                    'reference' =>
                        $a->reference,

                    'previous_status' =>
                        $previousStatus,

                    'status' =>
                        $next,

                    'mechanic_profile_id' =>
                        $shop->id,

                    'mechanic_shop_member_id' =>
                        $a->mechanic_shop_member_id,

                ]

            );

        });

        /*
        |--------------------------------------------------------------------------
        | REDIRECT RIDER TO SERVICE HISTORY
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'rider') {

            return $this->riderHistory(
                'Appointment updated successfully.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECT MECHANIC SHOP
        |--------------------------------------------------------------------------
        */

        return back()->with(

            'success',

            'Appointment updated successfully.'

        );
    }
}
