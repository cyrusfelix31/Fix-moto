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
    |
    | Only verified and ONLINE mechanic shops
    | with enabled appointments can receive bookings.
    |
    */

    private function shops()
    {
        return $this->verifiedShops()
            ->where('is_online', true)
            ->where('appointments_enabled', true)
            ->with('activeMembers');
    }

    /*
    |--------------------------------------------------------------------------
    | RIDER SHOP DIRECTORY
    |--------------------------------------------------------------------------
    |
    | Both online and offline verified shops
    | remain visible in the directory.
    |
    */

    private function directory(Request $request)
    {
        // FM_SERVICE_FIRST_APPOINTMENT_DIRECTORY

        $data = $request->validate([
            'services' => 'nullable|array|max:10',
            'services.*' => 'required|string|max:255',
            'vehicle_id' => 'nullable|integer',
            'edit_services' => 'nullable|boolean',
        ]);

        $appointmentOptions =
            \App\Services\AppointmentServiceCatalog::appointmentOptions();

        $selectedAppointmentServices =
            ShopServiceCatalog::normalize(
                $data['services'] ?? []
            );

        if (
            !empty($selectedAppointmentServices)
            && !ShopServiceCatalog::supports(
                $appointmentOptions,
                $selectedAppointmentServices
            )
        ) {
            return redirect()
                ->route('rider.appointments')
                ->withErrors([
                    'services' => 'Please select valid appointment services.',
                ]);
        }

        usort(
            $appointmentOptions,
            fn ($a, $b) => strcasecmp(
                ShopServiceCatalog::label($a),
                ShopServiceCatalog::label($b)
            )
        );

        $showMatchingShops =
            !empty($selectedAppointmentServices)
            && !$request->boolean('edit_services');

        $shops = collect();

        if ($showMatchingShops) {

            $shops = $this->verifiedShops()
                ->with([
                    'activeMembers',
                    'barangay',
                ])
                ->orderByDesc('is_online')
                ->orderBy('shop_name')
                ->get()
                ->filter(function ($shop) use (
                    $selectedAppointmentServices
                ) {

                    // A shop must offer ALL selected services.

                    if (!ShopServiceCatalog::supports(
                        $shop->services ?? [],
                        $selectedAppointmentServices
                    )) {
                        return false;
                    }

                    // At least one active mechanic must be
                    // qualified for all requested services.

                    return $this->qualified(
                        $shop,
                        $selectedAppointmentServices
                    )->isNotEmpty();

                })
                ->values();
        }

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
                'offlineShops',
                'appointmentOptions',
                'selectedAppointmentServices',
                'showMatchingShops'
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

    private function memberBookingDays($shop, $member): array
    {
        return array_values(array_unique(array_map('intval',
            $member->appointment_days ?? $shop->appointment_days ?? range(1, 7)
        )));
    }

    private function memberBookingSlots($shop, $member): array
    {
        $slots = array_values(array_unique(array_filter(
            $member->appointment_slots ?? $shop->appointment_slots ?? self::SLOTS,
            fn ($slot) => is_string($slot)
                && preg_match('/^(?:[01][0-9]|2[0-3]):00$/D', $slot)
        )));
        sort($slots, SORT_STRING);
        return $slots;
    }

    private function memberSlotsFor($shop, $member, CarbonImmutable $date): array
    {
        return in_array($date->isoWeekday(), $this->memberBookingDays($shop, $member), true)
            ? $this->memberBookingSlots($shop, $member)
            : [];
    }

    /*
    |--------------------------------------------------------------------------
    | MECHANIC APPOINTMENT SETTINGS
    |--------------------------------------------------------------------------
    */

    public function settings(Request $request)
    {
        abort_unless($request->user()->role === 'mechanic', 403);

        $data = $request->validate([
            'enabled' => 'required_without:member_id|boolean',
            'member_id' => 'nullable|integer|min:1',
            'days' => 'nullable|array|max:7',
            'days.*' => 'integer|between:1,7|distinct',
            'slots' => 'nullable|array|max:24',
            'slots.*' => ['required', 'string', 'distinct', 'regex:/^(?:[01][0-9]|2[0-3]):00$/D'],
        ]);

        $profile = $request->user()->mechanicProfile()->firstOrFail();

        DB::transaction(function () use ($profile, $data, $request) {
            // Same shop lock used by booking creation, so changes and bookings are serialized.
            $shop = MechanicProfile::whereKey($profile->id)->lockForUpdate()->firstOrFail();

            if (!empty($data['member_id'])) {
                $member = $shop->activeMembers()->whereKey($data['member_id'])
                    ->lockForUpdate()->firstOrFail();
                // An empty array means explicitly unavailable, not the inherited default.
                $days = array_values(array_unique(array_map('intval', $data['days'] ?? [])));
                $slots = array_values(array_unique($data['slots'] ?? []));
                sort($days, SORT_NUMERIC);
                sort($slots, SORT_STRING);
                $member->forceFill([
                    'appointment_days' => $days,
                    'appointment_slots' => $slots,
                ])->save();

                AuditLog::record($request->user(), 'appointment.schedule_updated', details: [
                    'mechanic_profile_id' => $shop->id,
                    'mechanic_shop_member_id' => $member->id,
                    'days' => $days,
                    'slots' => $slots,
                ]);
                return;
            }

            // The shop-level switch remains independent of individual schedules.
            if ($data['enabled'] && (!$shop->is_verified || $shop->verification_status !== 'fully_verified')) {
                $this->fail('Shop verification is required.');
            }
            $shop->forceFill(['appointments_enabled' => (bool) $data['enabled']])->save();
            AuditLog::record($request->user(), 'appointment.schedule_updated', details: [
                'mechanic_profile_id' => $shop->id,
                'enabled' => (bool) $shop->appointments_enabled,
            ]);
        });

        return back()->with('success', 'Appointment availability saved successfully.');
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

            if ($request->input('tab') === 'appointments') {

                return redirect()->route(
                    'rider.history',
                    ['type' => 'appointment']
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
            'requestedMechanic',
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
                compact('records', 'role')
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
            'shop_id' => 'nullable|integer',
            'vehicle_id' => 'nullable|integer',
            'services' => 'nullable|array|max:10',
            'services.*' => 'string|max:255',
        ]);

        $vehicles = $request->user()
            ->vehicles()
            ->where('is_active', true) // FM_ACTIVE_APPOINTMENT_VEHICLES
            ->get();

        $services = ShopServiceCatalog::riderOptions();

        $selected = ShopServiceCatalog::normalize(
            $data['services'] ?? []
        );

        $preferredShop = null;

        $preferredShopId = $data['shop_id']
            ?? old('shop_id');

        // Booking must start with a selected shop. Preserve request-help selections.
        if (!$preferredShopId) {
            return redirect()->route('rider.appointments', array_filter([
                'vehicle_id' => $data['vehicle_id'] ?? null,
                'services' => $data['services'] ?? [],
            ]));
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDATE SELECTED SHOP
        |--------------------------------------------------------------------------
        |
        | Offline shops cannot access
        | their appointment booking form.
        |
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
                            'The selected shop is offline or not accepting appointments.',
                    ]);
            }

            $services = ShopServiceCatalog::matchingServices(
                ShopServiceCatalog::riderOptions(),
                $preferredShop->services ?? []
            );

                        // FM_APPOINTMENT_MATCH_VALIDATION

            // A booking must contain valid preselected services.
            // Never silently remove unsupported services.

            if (
                empty($selected)
                || !ShopServiceCatalog::supports(
                    ShopServiceCatalog::riderOptions(),
                    $selected
                )
                || !ShopServiceCatalog::supports(
                    $preferredShop->services ?? [],
                    $selected
                )
                || $this->qualified(
                    $preferredShop,
                    $selected
                )->isEmpty()
            ) {

                return redirect()
                    ->route('rider.appointments', array_filter([
                        'vehicle_id' => $data['vehicle_id'] ?? null,
                        'services' => $selected,
                        'edit_services' => 1,
                    ]))
                    ->withErrors([
                        'appointment' =>
                            'Select services supported by the shop and its qualified mechanics.',
                    ]);
            }

            // Keep the original service selection.
            // Do not display unrelated shop services.

            $services = $selected;
        }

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

    private function eligibleMembersForSlot($shop, array $services, CarbonImmutable $at)
    {
        $members = $this->qualified($shop, $services)->filter(
            fn ($member) => in_array($at->format('H:i'), $this->memberSlotsFor($shop, $member, $at), true)
        );
        $bookings = Appointment::where('mechanic_profile_id', $shop->id)
            ->where('scheduled_at', $at->format('Y-m-d H:i:s'))
            ->whereIn('status', self::OPEN)
            ->get(['mechanic_shop_member_id', 'requested_mechanic_id']);

        // An older booking without a mechanic still needs an assignment.
        if ($bookings->contains(fn ($booking) =>
            !$booking->mechanic_shop_member_id && !$booking->requested_mechanic_id)) {
            return collect();
        }

        $busyIds = $bookings->map(fn ($booking) =>
            (int) ($booking->mechanic_shop_member_id ?? $booking->requested_mechanic_id));
        $members = $members->reject(fn ($member) => $busyIds->contains((int) $member->id));

        $buffer = max(15, (int) config('fixmoto.appointment_dispatch_buffer_minutes', 120));
        if (
            $at->isSameDay(CarbonImmutable::now('Asia/Manila'))
            || $at->lte(CarbonImmutable::now('Asia/Manila')->addMinutes($buffer))
        ) {
            $availableIds = $shop->availableMembers(false)->pluck('id');
            $members = $members->filter(fn ($member) => $availableIds->contains($member->id));
        }

        return $members->values();
    }

    public function options(Request $request)
    {
        abort_unless($request->user()->role === 'rider', 403);

        $data = $request->validate([
            'services' => 'required|array|min:1|max:10',
            'services.*' => 'required|string|max:255',
            'date' => 'nullable|date_format:Y-m-d',
            'shop_id' => 'required|integer',
        ]);

        $services = ShopServiceCatalog::normalize($data['services']);
        if (empty($services) || !ShopServiceCatalog::supports(ShopServiceCatalog::riderOptions(), $services)) {
            $this->fail('Invalid service selection.');
        }

        $date = empty($data['date']) ? null : CarbonImmutable::parse($data['date'], 'Asia/Manila')->startOfDay();
        $today = CarbonImmutable::now('Asia/Manila')->startOfDay();
        if ($date && ($date->lt($today) || $date->gt($today->addDays(60)))) {
            $this->fail('Select a date from today within 60 days.');
        }

        $shop = $this->shops()->whereKey($data['shop_id'])->first();
        if (!$shop) {
            return response()->json([]);
        }

        $memberData = fn ($member) => [
            'id' => $member->id,
            'name' => $member->name,
            'specialization' => $member->specialization,
        ];

        $members = $this->qualified($shop, $services)->filter(
            fn ($member) => !empty($this->memberBookingDays($shop, $member))
                && !empty($this->memberBookingSlots($shop, $member))
        )->values();
        $membersBySlot = [];
        if ($date) {
            $candidateSlots = $members->flatMap(
                fn ($member) => $this->memberSlotsFor($shop, $member, $date)
            )->unique()->sort()->values();
            foreach ($candidateSlots as $slot) {
                $at = CarbonImmutable::parse($data['date'].' '.$slot, 'Asia/Manila');
                if (!$at->isFuture()) {
                    continue;
                }
                $eligible = $this->eligibleMembersForSlot($shop, $services, $at);
                if ($eligible->isNotEmpty()) {
                    $membersBySlot[$slot] = $eligible->map($memberData)->values()->all();
                }
            }
        }

        // KEEP QUALIFIED MECHANICS IN THE DROPDOWN.
        // Availability is validated separately for the
        // selected date and time through mechanics_by_slot.
        // This allows riders to choose another date.

return response()->json([[
            'id' => $shop->id,
            'name' => $shop->shop_name,
            'address' => $shop->service_address,
            'is_online' => (bool) $shop->is_online,
            'status' => 'Online',
            'mechanics' => $members->map($memberData)->values()->all(),
            'slots' => array_keys($membersBySlot),
            'mechanics_by_slot' => $membersBySlot,
        ]]);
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

        $data = $request->validate([
            'vehicle_id' => 'required|integer',
            'shop_id' => 'required|integer',
            'services' => 'required|array|min:1|max:10',
            'services.*' => 'required|string|max:255',
            'date' => 'required|date_format:Y-m-d',

            'time' => ['required', 'string', 'regex:/^(?:[01][0-9]|2[0-3]):00$/D'],

            'requested_mechanic_id' => 'required|integer|min:1',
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

            User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // FM_ARCHIVE_APPOINTMENT_GUARD

            $currentVehicle = \App\Models\Vehicle::query()
                ->whereKey($vehicle->id)
                ->where('user_id', $user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$currentVehicle->is_active) {

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'vehicle_id' =>
                        'Archived vehicles cannot be used for appointments.',
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | VERIFY ONLINE SHOP BEFORE SAVING
            |--------------------------------------------------------------------------
            |
            | Prevent booking if the shop goes offline
            | while the rider is completing the form.
            |
            */

            $shop = $this->shops()
                ->whereKey($data['shop_id'])
                ->lockForUpdate()
                ->first();

            if (!$shop) {

                $this->fail(
                    'The selected shop is offline or no longer accepting appointments.'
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

            // Individual schedule and existing reservations are checked below.
            if (!$at->isFuture()) {

                $this->fail(
                    'The selected appointment time has already passed.'
                );
            }

            $eligibleMembers = $this->eligibleMembersForSlot($shop, $services, $at);
            if ($eligibleMembers->isEmpty()) {
                $this->fail('No qualified mechanic is available for this schedule.');
            }
            $requestedId = (int) $data['requested_mechanic_id'];
            if (!$eligibleMembers->contains('id', $requestedId)) {
                $this->fail('The requested mechanic is unavailable or not qualified for the selected services.');
            }

            $time = $at->format('Y-m-d H:i:s');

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
                    . Str::upper(Str::random(8)),

                'rider_id' => $user->id,

                'vehicle_id' => $vehicle->id,

                'mechanic_profile_id' => $shop->id,

                'mechanic_shop_member_id' => $requestedId,
                'requested_mechanic_id' => $requestedId,

                'services' => $services,

                'scheduled_at' => $time,

                'status' => 'pending',

                'notes' => null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | RECORD APPOINTMENT IN AUDIT LOGS
            |--------------------------------------------------------------------------
            */

            AuditLog::record(
                $user,
                'appointment.created',
                details: [
                    'reference' => $created->reference,
                    'mechanic_profile_id' => $shop->id,
                    'scheduled_at' => $time,
                    'requested_mechanic_id' => $requestedId,
                    'mechanic_shop_member_id' => $requestedId,
                ]
            );
        });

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

        $data = $request->validate([

            'action' =>
                'required|in:confirm,decline,cancel,check_in,start,finish,complete',

            'member_id' => 'nullable|integer',

            'reason' => 'nullable|string|max:500',

        ]);

        $user = $request->user();

        DB::transaction(function () use (
            $appointment,
            $data,
            $user
        ) {

            /*
            |--------------------------------------------------------------------------
            | LOCK SHOP AND APPOINTMENT RECORD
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

            // FM_RIDER_CANCEL_PENDING_ONLY

            if (
                $action === 'cancel'
                && $rider
                && $a->status !== 'pending'
            ) {

                $this->fail(
                    'You can only cancel an appointment before it is confirmed. Contact the mechanic shop if you cannot attend.'
                );

            }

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

                $scheduled = CarbonImmutable::parse(
                    $a->getRawOriginal('scheduled_at'),
                    'Asia/Manila'
                );

                // FM_APPOINTMENT_24_HOUR_VALIDATION

                if (
                    $a->created_at
                    && $a->created_at->lte(now()->subHours(24))
                ) {

                    $this->fail(
                        'The 24-hour appointment confirmation period has expired.'
                    );

                }

                if (!$scheduled->isFuture()) {

                    $this->fail(
                        'The appointment schedule has already passed.'
                    );
                }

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
                        (int) ($a->requested_mechanic_id
                            ?? $a->mechanic_shop_member_id
                            ?? $data['member_id']
                            ?? 0)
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

                $busy = Appointment::where('mechanic_profile_id', $shop->id)
                    ->where(function ($query) use ($member) {
                        $query->where('mechanic_shop_member_id', $member->id)
                            ->orWhere(function ($query) use ($member) {
                                $query->whereNull('mechanic_shop_member_id')
                                    ->where('requested_mechanic_id', $member->id);
                            });
                    })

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
                | ROADSIDE REQUEST CONFLICT CHECK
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
                )->addMinutes($bufferMinutes);

                if (
                    (
                        $scheduled->isSameDay(
                            CarbonImmutable::now('Asia/Manila')
                        )
                        || $scheduled->lte($reservationLimit)
                    )

                    && !$shop->availableMembers(false)
                        ->whereKey($member->id)
                        ->exists()
                ) {

                    $this->fail(
                        'This mechanic is busy. Select an available mechanic for this upcoming appointment.'
                    );
                }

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

            $previousStatus = $a->status;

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
            | RECORD APPOINTMENT ACTIVITIES IN AUDIT LOGS
            |--------------------------------------------------------------------------
            */

            AuditLog::record(
                $user,
                'appointment.' . $next,
                details: [

                    'reference' => $a->reference,

                    'previous_status' => $previousStatus,

                    'status' => $next,

                    'mechanic_profile_id' => $shop->id,

                    'mechanic_shop_member_id' =>
                        $a->mechanic_shop_member_id,

                ]
            );
        });

        /*
        |--------------------------------------------------------------------------
        | REDIRECT RIDER TO HISTORY
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'rider') {

            return $this->riderHistory(
                'Appointment updated successfully.'
            );
        }

        return back()->with(
            'success',
            'Appointment updated successfully.'
        );
    }
}
