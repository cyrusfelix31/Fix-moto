<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DispatchAttempt;
use App\Models\MechanicProfile;
use App\Models\MechanicShopMember;
use App\Models\MechanicShopService;
use App\Models\MechanicLocation;
use App\Models\ServiceRequest;
use App\Notifications\MechanicAvailabilityNotice;
use App\Services\AutomaticDispatchService;
use App\Services\BarangayLocator;
use App\Services\ShopServiceCatalog;
use App\Services\ShopServiceMatcher;
use App\Services\GpsDistance;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MechanicController extends Controller
{
    private const ACTIVE_SERVICE_STATUSES = [
        'accepted',
        'on_the_way',
        'arrived',
        'diagnosing',
        'repairing',
    ];

    // AUTOMATIC DISPATCH RECHECK

    private function recheckDispatch(): void
    {
        try {
            app(AutomaticDispatchService::class)->process();
        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    // MECHANIC DASHBOARD

    public function dashboard(Request $request): View
    {
        $user = $request->user();

        $profile = $user->mechanicProfile()
            ->withCount('activeMembers')
            ->firstOrFail();

        return view('mechanic.dashboard', [

            'mechanicPerformance' =>
                \App\Services\MechanicPerformanceService::forShop(
                    $profile
                ),

            'appointmentOverview' =>
                \App\Services\AppointmentOverview::forUser(
                    request()->user()
                ),

            'profile' => $profile,

            'offerCount' => DispatchAttempt::query()
                ->where('mechanic_id', $user->id)
                ->where('status', 'offered')
                ->where('expires_at', '>', now())
                ->whereHas('serviceRequest', fn ($query) =>
                    $query->where('dispatch_status', 'offered')
                )
                ->count(),

            'activeJobCount' => $user->assignedRequests()
                ->whereIn(
                    'service_status',
                    self::ACTIVE_SERVICE_STATUSES
                )
                ->count(),

            'teamMemberCount' =>
                $profile->members()->count(),

            'availableMemberCount' =>
                $profile->availableMechanicCount(),
        ]);
    }


    public function liveDispatch(Request $request): View
    {
        return view('mechanic.live-dispatch');
    }

    public function liveDispatchData(
        Request $request
    ): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $profile = $user->mechanicProfile()
            ->withCount('activeMembers')
            ->firstOrFail();

        $jobs = $user->assignedRequests()
            // Include accepted request history
            ->where(function ($query) {

                $query->where(function ($active) {

                    $active
                        ->where('dispatch_status', 'assigned')
                        ->whereIn(
                            'service_status',
                            self::ACTIVE_SERVICE_STATUSES
                        );

                })->orWhereIn(
                    'service_status',
                    [
                        'completed',
                        'cancelled',
                    ]
                );

            })
            ->with('assignedMechanicMember:id,name')
            ->latest()
            ->get();

        $data = $jobs->map(function ($job) use ($profile) {

            $distance = null;

            if (
                is_numeric($profile->latitude)
                && is_numeric($profile->longitude)
                && is_numeric($job->latitude)
                && is_numeric($job->longitude)
            ) {
                $distance = round(
                    GpsDistance::meters(
                        (float) $profile->latitude,
                        (float) $profile->longitude,
                        (float) $job->latitude,
                        (float) $job->longitude
                    ) / 1000,
                    2
                );
            }

            return [
                'id' => $job->id,

                'reference' => $job->reference,

                'service' => $job->issue_category,

                'status' => $job->service_status,

                'status_label' =>
                    $job->serviceStatusLabel(),

                'mechanic' =>
                    $job->assignedMechanicMember?->name,

                'latitude' => $job->latitude,

                'longitude' => $job->longitude,

                'distance_km' => $distance,
            ];

        })->values();

        return response()->json([

            'shop' => [
                'name' => $profile->shop_name
                    ?: $user->name,

                'address' => $profile->service_address,

                'latitude' => $profile->latitude,

                'longitude' => $profile->longitude,

                'online' => (bool) (
                    $profile->is_online
                    && $profile->active_members_count > 0
                    && !$user->is_suspended
                ),
            ],

            'jobs' => $data,

        ])->header('Cache-Control', 'private, no-store');
    }


    public function confirmReturnToShop(
        Request $request,
        MechanicShopMember $member
    ): RedirectResponse {

        abort_unless(
            $request->user()->role === 'mechanic',
            403
        );

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        DB::transaction(function () use (
            $profile,
            $member,
            $request
        ) {

            $shop = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            // VERIFY MEMBER BELONGS TO THIS SHOP

            $lockedMember = $shop->members()
                ->whereKey($member->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$lockedMember->is_away_for_dispatch) {
                return;
            }

            // SERVICE MUST BE FINISHED OR CANCELLED

            $active = $lockedMember->serviceRequests()
                ->whereIn(
                    'service_status',
                    self::ACTIVE_SERVICE_STATUSES
                )
                ->exists();

            if ($active) {

                throw ValidationException::withMessages([
                    'team' =>
                        'The mechanic still has an active roadside request.',
                ]);

            }

            // OWNER CONFIRMS PHYSICAL RETURN

            $lockedMember->forceFill([
                'is_away_for_dispatch' => false,
            ])->save();

            AuditLog::record(
                $request->user(),
                'mechanic.returned_to_shop',
                details: [
                    'mechanic_shop_member_id' =>
                        $lockedMember->id,

                    'mechanic_name' =>
                        $lockedMember->name,
                ]
            );

        }, 3);

        // RECHECK WAITING RIDER REQUESTS

        $this->recheckDispatch();

        return back()->with(
            'success',
            'Mechanic return confirmed. Availability updated.'
        );
    }
    // SHOP REQUESTS

    public function shopRequests(Request $request): View
    {
        $user = $request->user();

        $profile = $user->mechanicProfile()
            ->withCount('activeMembers')
            ->firstOrFail();

        $incomingOffers = DispatchAttempt::query()
            ->where('mechanic_id', $user->id)
            ->where('status', 'offered')
            ->where('expires_at', '>', now())
            ->whereHas('serviceRequest', fn ($query) =>
                $query
                    ->where('dispatch_status', 'offered')
                    ->where('service_status', 'pending')
                    ->where('expires_at', '>', now())
            )
            ->with([
                'serviceRequest.rider',
                'serviceRequest.vehicle',
            ])
            ->latest()
            ->get();

        $qualifiedMechanicsByOffer = [];

        foreach ($incomingOffers as $offer) {

            $qualifiedMechanicsByOffer[$offer->id] =
                ShopServiceMatcher::qualifiedMembers(
                    $profile,
                    ShopServiceMatcher::requestedServices(
                        $offer->serviceRequest
                    )
                );
        }

        return view('mechanic.shop-requests', [
            'profile' => $profile,

            'incomingOffers' => $incomingOffers,

            'qualifiedMechanicsByOffer' =>
                $qualifiedMechanicsByOffer,

            'availableMembers' =>
                $profile->availableMembers()
                    ->orderBy('name')
                    ->get(),

            'activeJobs' => $user->assignedRequests()
                ->whereIn(
                    'service_status',
                    self::ACTIVE_SERVICE_STATUSES
                )
                ->with([
                    'rider',
                    'vehicle',
                    'assignedMechanicMember',
                ])
                ->latest()
                ->get(),

            'completedJobs' => $user->assignedRequests()
                ->where('service_status', 'completed')
                ->with([
                    'rider',
                    'vehicle',
                    'assignedMechanicMember',
                    'statusHistory',
                ])
                ->latest()
                ->limit(20)
                ->get(),
        ]);
    }

    // MECHANIC TEAM

    public function team(Request $request): View
    {
        $profile = $request->user()
            ->mechanicProfile()
            ->withCount('activeMembers')
            ->firstOrFail();

        return view('mechanic.team', [

            'availableMemberIds' =>
                $profile->availableMembers()
                    ->pluck('id'),
            'profile' => $profile,

            'teamMembers' => $profile->members()
                ->withCount([
                    'serviceRequests as active_request_count' =>
                        fn ($query) => $query->whereIn(
                            'service_status',
                            self::ACTIVE_SERVICE_STATUSES
                        ),
                ])
                ->orderBy('name')
                ->get(),
        ]);
    }

    // SHOP PROFILE

    public function shopProfile(
        Request $request,
        BarangayLocator $locator
    ): View {
        return app(ShopProfileController::class)
            ->index($request, $locator);
    }

    // SHOP AVAILABILITY

    public function toggleAvailability(
        Request $request
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        $updated = DB::transaction(function () use (
            $profile,
            $request
        ): bool {

            $lockedProfile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                !$lockedProfile->is_verified ||
                $lockedProfile->verification_status
                    !== 'fully_verified',
                403,
                'Your account must be verified first.'
            );

            $goingOnline = !$lockedProfile->is_online;

            if (
                $goingOnline &&
                !$lockedProfile->activeMembers()->exists()
            ) {
                return false;
            }

            $lockedProfile->update([
                'is_online' => $goingOnline,
            ]);

            AuditLog::record(
                $request->user(),
                'mechanic.availability_updated',
                details: [
                    'is_online' => $goingOnline,
                ]
            );

            return true;
        }, 3);

        if (!$updated) {

            $this->notifyNoActiveMechanics($request);

            return back()->withErrors([
                'team' =>
                    'Your shop needs at least one active mechanic before going online.',
            ]);
        }

        $this->recheckDispatch();

        return back()->with(
            'success',
            'Availability updated.'
        );
    }

    // ADD MECHANIC

    public function storeTeamMember(
        Request $request
    ): RedirectResponse {

        return app(ShopProfileController::class)
            ->storeMember($request);
    }

    // EDIT MECHANIC

    public function updateTeamMember(
        Request $request,
        MechanicShopMember $member
    ): RedirectResponse {

        return app(ShopProfileController::class)
            ->updateMember($request, $member);
    }

    // UPDATE SHOP PROFILE

    public function updateShopProfile(
        Request $request,
        BarangayLocator $locator
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        $data = $request->validate([
            'shop_name' => ['required', 'string', 'max:255'],
            'shop_phone' => ['sometimes', 'required', 'string', 'max:32'],
            'service_address' => ['required', 'string', 'max:1000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $match = $locator->locate(
            (float) $data['latitude'],
            (float) $data['longitude']
        );

        if (
            !$match['within_city'] ||
            $match['status'] !== 'matched'
        ) {

            throw ValidationException::withMessages([
                'latitude' =>
                    'Choose a valid shop location within Calapan City.',
            ]);
        }

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request
                ->file('logo')
                ->store('shop-profiles/logos', 'public');
        }

        unset($data['logo']);

        DB::transaction(function () use (
            $profile,
            $request,
            $data,
            $match
        ): void {

            $lockedProfile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedProfile->update([
                ...$data,
                'barangay' => $match['barangay_name'],
                'barangay_id' => $match['barangay_id'],
                'barangay_match_status' => $match['status'],
            ]);

            AuditLog::record(
                $request->user(),
                'mechanic_shop.profile_updated'
            );
        });

        $this->recheckDispatch();

        return back()->with(
            'success',
            'Shop profile updated.'
        );
    }

    // UPDATE OWNER PROFILE

    public function updateOwnerProfile(
        Request $request
    ): RedirectResponse {

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,'.$request->user()->id,
            ],
        ]);

        $owner = $request->user();

        if ($owner->email !== $data['email']) {
            $owner->email_verified_at = null;
        }

        $owner->fill($data);
        $owner->save();

        return back()->with(
            'success',
            'Owner information updated.'
        );
    }

    // UPDATE PROFILE PHOTO

    public function updateProfilePhoto(
        Request $request
    ): RedirectResponse {

        $request->validate([
            'owner_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'shop_logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        if ($request->hasFile('owner_photo')) {

            $owner = $request->user();
            $oldPath = $owner->avatar_path;

            $path = $request->file('owner_photo')
                ->store('shop-profiles/owners', 'public');

            if (!$path) {
                return back()->withErrors([
                    'owner_photo' => 'Unable to save photo.',
                ]);
            }

            $owner->update([
                'avatar_path' => $path,
            ]);

            if (
                $oldPath &&
                str_starts_with(
                    $oldPath,
                    'shop-profiles/owners/'
                )
            ) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        if ($request->hasFile('shop_logo')) {

            $path = $request->file('shop_logo')
                ->store('shop-profiles/logos', 'public');

            if (!$path) {
                return back()->withErrors([
                    'shop_logo' => 'Unable to save logo.',
                ]);
            }

            $request->user()
                ->mechanicProfile()
                ->firstOrFail()
                ->update([
                    'logo_path' => $path,
                ]);
        }

        return back()->with(
            'success',
            'Profile photo updated.'
        );
    }

    // REMOVE MECHANIC

    public function removeTeamMember(
        Request $request,
        MechanicShopMember $member
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        abort_unless(
            (int) $member->mechanic_profile_id
                === (int) $profile->id,
            404
        );

        $removed = DB::transaction(function () use (
            $profile,
            $member
        ): bool {

            $lockedProfile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $member = $lockedProfile->members()
                ->whereKey($member->id)
                ->lockForUpdate()
                ->firstOrFail();
            if ($member->is_away_for_dispatch) {
                return false;
            }


            if (
                $member->appointments()
                    ->whereIn('status', [
                        'confirmed',
                        'checked_in',
                        'repairing',
                        'awaiting_completion',
                    ])
                    ->exists() ||
                $member->serviceRequests()
                    ->whereIn(
                        'service_status',
                        self::ACTIVE_SERVICE_STATUSES
                    )
                    ->exists()
            ) {
                return false;
            }

            $member->delete();

            if (!$lockedProfile->activeMembers()->exists()) {
                $lockedProfile->update([
                    'is_online' => false,
                ]);
            }

            return true;
        });

        if (!$removed) {
            return back()->withErrors([
                'team' =>
                    'A mechanic who is away, busy, or has a confirmed appointment cannot be removed.',
            ]);
        }

        $this->recheckDispatch();

        return back()->with(
            'success',
            'Mechanic removed.'
        );
    }

    // ADD SHOP SERVICE

    public function storeShopService(
        Request $request
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:mechanic_shop_services,name,NULL,id,mechanic_profile_id,'.$profile->id,
            ],
        ]);

        DB::transaction(function () use (
            $profile,
            $data
        ): void {

            $lockedProfile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedProfile->shopServices()->create([
                'name' => $data['name'],
                'is_enabled' => true,
            ]);

            $this->syncShopServices(
                $lockedProfile,
                null,
                $data['name']
            );
        });

        $this->recheckDispatch();

        return back()->with(
            'success',
            'Service added to your shop.'
        );
    }

    // EDIT SHOP SERVICE

    public function updateShopService(
        Request $request,
        MechanicShopService $service
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        abort_unless(
            (int) $service->mechanic_profile_id
                === (int) $profile->id,
            404
        );

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:mechanic_shop_services,name,'.$service->id.',id,mechanic_profile_id,'.$profile->id,
            ],
        ]);

        DB::transaction(function () use (
            $profile,
            $service,
            $data
        ): void {

            $lockedProfile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $service = $lockedProfile->shopServices()
                ->whereKey($service->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldName = $service->name;

            $service->update($data);

            $this->syncShopServices(
                $lockedProfile,
                $oldName,
                $service->is_enabled ? $service->name : null
            );
        });

        $this->recheckDispatch();

        return back()->with(
            'success',
            'Service updated.'
        );
    }

    // ENABLE OR DISABLE SHOP SERVICE

    public function toggleShopService(
        Request $request,
        MechanicShopService $service
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        abort_unless(
            (int) $service->mechanic_profile_id
                === (int) $profile->id,
            404
        );

        DB::transaction(function () use (
            $profile,
            $service
        ): void {

            $lockedProfile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $service = $lockedProfile->shopServices()
                ->whereKey($service->id)
                ->lockForUpdate()
                ->firstOrFail();

            $service->update([
                'is_enabled' => !$service->is_enabled,
            ]);

            $this->syncShopServices(
                $lockedProfile,
                $service->name,
                $service->is_enabled ? $service->name : null
            );
        });

        $this->recheckDispatch();

        return back()->with(
            'success',
            'Service availability updated.'
        );
    }

    // REMOVE SHOP SERVICE

    public function removeShopService(
        Request $request,
        MechanicShopService $service
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        abort_unless(
            (int) $service->mechanic_profile_id
                === (int) $profile->id,
            404
        );

        DB::transaction(function () use (
            $profile,
            $service
        ): void {

            $lockedProfile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $service = $lockedProfile->shopServices()
                ->whereKey($service->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldName = $service->name;

            $service->delete();

            $this->syncShopServices(
                $lockedProfile,
                $oldName,
                null
            );
        });

        $this->recheckDispatch();

        return back()->with(
            'success',
            'Service removed.'
        );
    }

    // SYNCHRONIZE SHOP SERVICES

    private function syncShopServices(
        MechanicProfile $profile,
        ?string $oldName,
        ?string $newName
    ): void {

        $services = ShopServiceCatalog::normalize(
            $profile->services ?? []
        );

        if ($oldName !== null) {

            $normalized = ShopServiceCatalog::normalize([
                $oldName,
            ]);

            $oldKey = mb_strtolower(
                $normalized[0] ?? $oldName
            );

            $services = array_values(array_filter(
                $services,
                fn ($service) =>
                    mb_strtolower($service) !== $oldKey
            ));
        }

        if ($newName !== null) {
            $services[] = $newName;
        }

        $services = ShopServiceCatalog::normalize($services);

        if (count($services) > 100) {
            throw ValidationException::withMessages([
                'name' => 'Maximum of 100 services allowed.',
            ]);
        }

        $profile->update([
            'services' => $services,
        ]);
    }

    // ACTIVATE OR DEACTIVATE MECHANIC

    public function toggleTeamMember(
        Request $request,
        MechanicShopMember $member
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        abort_unless(
            (int) $member->mechanic_profile_id
                === (int) $profile->id,
            404
        );

        $updated = DB::transaction(function () use (
            $profile,
            $member,
            $request
        ): bool {

            $lockedProfile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $member = $lockedProfile->members()
                ->whereKey($member->id)
                ->lockForUpdate()
                ->firstOrFail();
            if ($member->is_away_for_dispatch) {
                return false;
            }


            if (
                $member->is_active && (
                    $member->appointments()
                        ->whereIn('status', [
                            'confirmed',
                            'checked_in',
                            'repairing',
                            'awaiting_completion',
                        ])
                        ->exists() ||
                    $member->serviceRequests()
                        ->whereIn(
                            'service_status',
                            self::ACTIVE_SERVICE_STATUSES
                        )
                        ->exists()
                )
            ) {
                return false;
            }

            $member->update([
                'is_active' => !$member->is_active,
            ]);

            if (!$lockedProfile->activeMembers()->exists()) {
                $lockedProfile->update([
                    'is_online' => false,
                ]);
            }

            AuditLog::record(
                $request->user(),
                'mechanic_shop.member_status_updated',
                details: [
                    'mechanic_shop_member_id' => $member->id,
                    'is_active' => $member->is_active,
                ]
            );

            return true;
        }, 3);

        if (!$updated) {
            return back()->withErrors([
                'team' =>
                    'A mechanic who is away, busy, or has a confirmed appointment cannot be deactivated.',
            ]);
        }

        // RECHECK WAITING RIDER REQUESTS

        $this->recheckDispatch();

        return back()->with(
            'success',
            'Mechanic availability updated.'
        );
    }

    // ACCEPT OFFER AND MANUALLY DEPLOY SELECTED MECHANIC

    public function acceptOffer(
        Request $request,
        DispatchAttempt $attempt
    ): RedirectResponse {

        abort_unless(
            (int) $attempt->mechanic_id
                === (int) $request->user()->id,
            403
        );

        $data = $request->validate([
            'onsite_ready' => ['accepted'],
            'mechanic_shop_member_id' => [
                'required',
                'integer',
                'exists:mechanic_shop_members,id',
            ],
        ], [
            'mechanic_shop_member_id.required' =>
                'Please select a qualified mechanic.',
        ]);

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        $result = DB::transaction(function () use (
            $request,
            $attempt,
            $profile,
            $data
        ): array {

            $lockedProfile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !$lockedProfile->is_verified ||
                !$lockedProfile->is_online ||
                $lockedProfile->verification_status
                    !== 'fully_verified'
            ) {
                return [
                    'status' => 'error',
                    'message' =>
                        'Your shop must be online and fully verified.',
                ];
            }

            $serviceRequest = ServiceRequest::query()
                ->whereKey($attempt->service_request_id)
                ->lockForUpdate()
                ->firstOrFail();

            $attempt = DispatchAttempt::query()
                ->whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                (int) $attempt->mechanic_id
                    === (int) $request->user()->id,
                403
            );

            if (
                $attempt->status !== 'offered' ||
                $serviceRequest->dispatch_status !== 'offered' ||
                $serviceRequest->service_status !== 'pending' ||
                $serviceRequest->mechanic_id ||
                $serviceRequest->mechanic_shop_member_id
            ) {
                return [
                    'status' => 'error',
                    'message' => 'This offer is no longer available.',
                ];
            }

            if (
                $attempt->expires_at->lte(now()) ||
                !$serviceRequest->expires_at ||
                $serviceRequest->expires_at->lte(now())
            ) {

                $attempt->update([
                    'status' => 'expired',
                ]);

                return [
                    'status' => 'redispatch',
                    'message' => 'This offer has expired.',
                ];
            }

            $requestedServices =
                ShopServiceMatcher::requestedServices(
                    $serviceRequest
                );

            $qualifiedMembers =
                ShopServiceMatcher::qualifiedMembers(
                    $lockedProfile,
                    $requestedServices,
                    true
                );

            if ($qualifiedMembers->isEmpty()) {

                $attempt->update([
                    'status' => 'cancelled',
                ]);

                return [
                    'status' => 'redispatch',
                    'message' =>
                        'No qualified mechanic is available.',
                ];
            }

            // USE ONLY THE MECHANIC SELECTED BY THE SHOP

            $member = $qualifiedMembers->first(
                fn ($member) =>
                    (int) $member->id ===
                    (int) $data['mechanic_shop_member_id']
            );

            if (!$member) {
                return [
                    'status' => 'error',
                    'message' =>
                        'The selected mechanic is busy, inactive, or does not match the requested specializations.',
                ];
            }

            $attempt->update([
                'status' => 'accepted',
                'responded_at' => now(),
            ]);

            $serviceRequest->dispatchAttempts()
                ->where('status', 'offered')
                ->where('id', '!=', $attempt->id)
                ->update([
                    'status' => 'cancelled',
                ]);

            // LOCK MECHANIC UNTIL RETURN TO SHOP

            $member->forceFill([
                'is_away_for_dispatch' => true,
            ])->save();

            $serviceRequest->update([
                'mechanic_id' => $request->user()->id,
                'mechanic_shop_member_id' => $member->id,
                'dispatch_status' => 'assigned',
                'service_status' => 'on_the_way',
            ]);

            $serviceRequest->statusHistory()->create([
                'status' => 'accepted',
                'note' => 'The mechanic shop accepted the request.',
                'changed_by' => $request->user()->id,
            ]);

            $serviceRequest->statusHistory()->create([
                'status' => 'on_the_way',
                'note' =>
                    $member->name.' was selected and deployed by the shop owner.',
                'changed_by' => $request->user()->id,
            ]);

            AuditLog::record(
                $request->user(),
                'mechanic_shop.request_assigned',
                details: [
                    'service_request_reference' =>
                        $serviceRequest->reference,

                    'mechanic_shop_member_id' => $member->id,
                    'mechanic_name' => $member->name,
                    'requested_services' => $requestedServices,
                    'assignment_type' => 'manual',
                ]
            );

            AuditLog::record(
                $request->user(),
                'mechanic.offer_accepted',
                details: [
                    'service_request_reference' =>
                        $serviceRequest->reference,
                ]
            );

            return [
                'status' => 'accepted',
                'message' =>
                    $member->name.' has been assigned and is on the way.',
            ];
        }, 3);

        if ($result['status'] === 'redispatch') {
            $this->offerNextMechanic(
                $attempt->service_request_id
            );
        }

        if ($result['status'] !== 'accepted') {
            return back()->withErrors([
                'offer' => $result['message'],
            ]);
        }

        $this->recheckDispatch();

        return back()->with(
            'success',
            $result['message']
        );
    }

    // DECLINE OFFER

    public function declineOffer(
        Request $request,
        DispatchAttempt $attempt
    ): RedirectResponse {

        abort_unless(
            (int) $attempt->mechanic_id
                === (int) $request->user()->id,
            403
        );

        $declined = DB::transaction(function () use (
            $attempt,
            $request
        ): bool {

            $serviceRequest = ServiceRequest::query()
                ->whereKey($attempt->service_request_id)
                ->lockForUpdate()
                ->firstOrFail();

            $attempt = DispatchAttempt::query()
                ->whereKey($attempt->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                (int) $attempt->mechanic_id
                    === (int) $request->user()->id,
                403
            );

            if (
                $attempt->status !== 'offered' ||
                $serviceRequest->dispatch_status !== 'offered'
            ) {
                return false;
            }

            if ($attempt->expires_at->lte(now())) {

                $attempt->update([
                    'status' => 'expired',
                ]);

                return false;
            }

            $attempt->update([
                'status' => 'declined',
                'responded_at' => now(),
            ]);

            AuditLog::record(
                $request->user(),
                'mechanic.offer_declined',
                details: [
                    'service_request_id' =>
                        $serviceRequest->id,
                ]
            );

            return true;
        }, 3);

        $this->offerNextMechanic(
            $attempt->service_request_id
        );

        if (!$declined) {
            return back()->withErrors([
                'offer' => 'This offer is no longer available.',
            ]);
        }

        return back()->with(
            'success',
            'Request declined.'
        );
    }

    // MANUAL ASSIGNMENT FOR OLDER ACCEPTED REQUESTS

    public function assignMechanic(
        Request $request,
        ServiceRequest $serviceRequest
    ): RedirectResponse {

        abort_unless(
            (int) $serviceRequest->mechanic_id
                === (int) $request->user()->id,
            403
        );

        $data = $request->validate([
            'onsite_ready' => ['accepted'],
            'mechanic_shop_member_id' => [
                'required',
                'integer',
                'exists:mechanic_shop_members,id',
            ],
        ]);

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        $memberName = DB::transaction(function () use (
            $request,
            $profile,
            $serviceRequest,
            $data
        ): string {

            $profile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $serviceRequest = ServiceRequest::query()
                ->whereKey($serviceRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                (int) $serviceRequest->mechanic_id
                    === (int) $request->user()->id,
                403
            );

            abort_if(
                $serviceRequest->dispatch_status !== 'assigned' ||
                $serviceRequest->service_status !== 'accepted' ||
                $serviceRequest->mechanic_shop_member_id,
                409,
                'This request cannot be reassigned.'
            );

            abort_unless(
                $profile->is_verified &&
                $profile->is_online &&
                $profile->verification_status === 'fully_verified',
                422,
                'Your shop must be verified and online.'
            );

            $member = $profile->activeMembers()
                ->whereKey($data['mechanic_shop_member_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $requestedServices =
                ShopServiceMatcher::requestedServices(
                    $serviceRequest
                );

            abort_unless(
                ShopServiceMatcher::memberIsQualified(
                    $member,
                    $requestedServices
                ) &&
                ShopServiceCatalog::supports(
                    $profile->services ?? [],
                    $requestedServices
                ),
                422,
                'This mechanic does not match the required specializations.'
            );

            abort_unless(
                $profile->availableMembers()
                    ->whereKey($member->id)
                    ->exists(),
                422,
                'This mechanic is busy or reserved for an upcoming appointment.'
            );

            // LOCK MECHANIC UNTIL RETURN TO SHOP

            $member->forceFill([
                'is_away_for_dispatch' => true,
            ])->save();

            $serviceRequest->update([
                'mechanic_shop_member_id' => $member->id,
            ]);

            AuditLog::record(
                $request->user(),
                'mechanic_shop.request_assigned',
                details: [
                    'service_request_reference' =>
                        $serviceRequest->reference,
                    'mechanic_shop_member_id' => $member->id,
                ]
            );

            return $member->name;
        }, 3);

        return back()->with(
            'success',
            'Request assigned to '.$memberName.'.'
        );
    }

    // SERVICE STATUS AND GPS ARRIVAL VERIFICATION

    public function updateStatus(
        Request $request,
        ServiceRequest $serviceRequest
    ): RedirectResponse {

        abort_unless(
            (int) $serviceRequest->mechanic_id
                === (int) $request->user()->id,
            403
        );

        $data = $request->validate([
            'status' => [
                'required',
                'in:on_the_way,arrived',
            ],
            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'gps_latitude' => [
                'required_if:status,arrived',
                'numeric',
                'between:-90,90',
            ],
            'gps_longitude' => [
                'required_if:status,arrived',
                'numeric',
                'between:-180,180',
            ],
            'gps_accuracy' => [
                'required_if:status,arrived',
                'numeric',
                'min:0',
                'max:10000',
            ],
            'gps_captured_at' => [
                'required_if:status,arrived',
                'integer',
                'min:1',
            ],
        ]);

        DB::transaction(function () use (
            $serviceRequest,
            $request,
            $data
        ): void {

            $serviceRequest = ServiceRequest::query()
                ->whereKey($serviceRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                (int) $serviceRequest->mechanic_id
                    === (int) $request->user()->id,
                403
            );

            abort_if(
                $serviceRequest->dispatch_status !== 'assigned' ||
                !$serviceRequest->mechanic_shop_member_id,
                409,
                'Assign a mechanic first.'
            );

            if ($data['status'] === 'on_the_way') {

                abort_if(
                    $serviceRequest->service_status !== 'accepted',
                    422,
                    'Invalid status transition.'
                );

            } else {

                abort_if(
                    $serviceRequest->service_status !== 'on_the_way',
                    422,
                    'The mechanic must be on the way first.'
                );

                $capturedAt =
                    CarbonImmutable::createFromTimestampMs(
                        (int) $data['gps_captured_at']
                    );

                $age = now()->getTimestampMs()
                    - $capturedAt->getTimestampMs();

                $maxAge = max(
                    10,
                    (int) config(
                        'fixmoto.gps_max_age_seconds',
                        120
                    )
                ) * 1000;

                abort_if(
                    $age < -10000 || $age > $maxAge,
                    422,
                    'GPS reading has expired.'
                );

                abort_if(
                    (float) $data['gps_accuracy'] >
                    (float) config(
                        'fixmoto.gps_max_accuracy_meters',
                        35
                    ),
                    422,
                    'GPS location is not accurate enough.'
                );

                $distance = GpsDistance::meters(
                    (float) $data['gps_latitude'],
                    (float) $data['gps_longitude'],
                    (float) $serviceRequest->latitude,
                    (float) $serviceRequest->longitude
                );

                abort_if(
                    $distance > (float) config(
                        'fixmoto.gps_arrival_radius_meters',
                        50
                    ),
                    422,
                    'You are outside the allowed arrival radius.'
                );

                MechanicLocation::query()->create([
                    'mechanic_id' => $request->user()->id,
                    'service_request_id' => $serviceRequest->id,
                    'latitude' => $data['gps_latitude'],
                    'longitude' => $data['gps_longitude'],
                    'accuracy_meters' => $data['gps_accuracy'],
                    'reported_at' => $capturedAt,
                ]);

                // GPS IS RECORDED, BUT RIDER CONFIRMS ARRIVAL.

                return;
            }

            $serviceRequest->update([
                'service_status' => $data['status'],
            ]);

            $serviceRequest->statusHistory()->create([
                'status' => $data['status'],
                'note' => $data['note'] ?? null,
                'changed_by' => $request->user()->id,
            ]);

            AuditLog::record(
                $request->user(),
                'mechanic.job_status_updated',
                details: [
                    'service_request_reference' =>
                        $serviceRequest->reference,
                    'status' => $data['status'],
                ]
            );
        }, 3);

        return back()->with(
            'success',
            $data['status'] === 'arrived'
                ? 'GPS location verified. Waiting for rider confirmation.'
                : 'Mechanic is on the way.'
        );
    }

    // AUTOMATIC REDISPATCH

    private function offerNextMechanic(
        int $serviceRequestId
    ): void {

        try {
            app(AutomaticDispatchService::class)
                ->dispatchRequest($serviceRequestId);

        } catch (\Throwable $exception) {
            report($exception);
        }
    }

    // AVAILABILITY NOTIFICATION

    private function notifyNoActiveMechanics(
        Request $request
    ): void {

        $request->user()->notify(
            new MechanicAvailabilityNotice(
                'Your shop currently has no available mechanics. Activate a mechanic or wait until an existing request is completed.'
            )
        );
    }
}
