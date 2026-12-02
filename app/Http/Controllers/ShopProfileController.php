<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\MechanicProfile;
use App\Models\MechanicShopMember;
use App\Services\AutomaticDispatchService;
use App\Services\BarangayLocator;
use App\Services\ShopServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ShopProfileController extends Controller
{
    private const ACTIVE_STATUSES = [
        'accepted',
        'on_the_way',
        'arrived',
        'diagnosing',
        'repairing',
    ];

    // RECHECK WAITING RIDER REQUESTS

    private function recheckDispatch(): void
    {
        try {

            app(AutomaticDispatchService::class)
                ->process();

        } catch (Throwable $exception) {

            report($exception);

        }
    }

    // DISPLAY SHOP PROFILE

    public function index(
        Request $request,
        BarangayLocator $locator
    ): View {

        $owner = $request->user();

        $profile = $owner->mechanicProfile()
            ->withCount('activeMembers')
            ->firstOrFail();

        $teamMembers = $profile->members()
            ->withCount([
                'serviceRequests as active_request_count' =>
                    fn ($query) => $query->whereIn(
                        'service_status',
                        self::ACTIVE_STATUSES
                    ),
            ])
            ->orderBy('name')
            ->get();

        return view('mechanic.shop-profile', [

            'owner' => $owner,

            'profile' => $profile,

            'teamMembers' => $teamMembers,

            'cityBoundary' => $locator->cityFeature(),

            'defaultServices' =>
                config('fixmoto.services', []),

            'serviceLabels' =>
                ShopServiceCatalog::LABELS,

            'specializationOptions' =>
                ShopServiceCatalog::normalize(
                    $profile->services ?? []
                ),

        ]);
    }

    // UPDATE OWNER INFORMATION

    public function updateOwner(
        Request $request
    ): RedirectResponse {

        $owner = $request->user();

        $owner->mechanicProfile()->firstOrFail();

        $data = $request->validate([

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($owner->id),
            ],

            'phone' => [
                'required',
                'string',
                'max:32',
            ],

            'profile_picture' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

        ]);

        unset($data['profile_picture']);

        $this->withPhoto(

            $request->file('profile_picture'),

            $owner->profile_picture,

            function (?string $path) use (
                $owner,
                $data
            ): void {

                DB::transaction(function () use (
                    $owner,
                    $data,
                    $path
                ): void {

                    if ($owner->email !== $data['email']) {
                        $owner->email_verified_at = null;
                    }

                    $owner->fill($data);

                    if ($path !== null) {
                        $owner->profile_picture = $path;
                    }

                    $owner->save();

                    AuditLog::record(
                        $owner,
                        'mechanic_shop.owner_updated'
                    );
                });
            }
        );

        return redirect()
            ->route('mechanic.shop-profile')
            ->with(
                'success',
                'Owner information updated successfully.'
            );
    }

    // ADD NEW MECHANIC

    public function storeMember(
        Request $request
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        $data = $this->validateMember(
            $request,
            $profile
        );

        $savedMember = null;

        $this->withPhoto(

            $request->file('profile_picture'),

            null,

            function (?string $path) use (
                $profile,
                $data,
                $request,
                &$savedMember
            ): void {

                $savedMember = DB::transaction(
                    function () use (
                        $profile,
                        $data,
                        $path,
                        $request
                    ): MechanicShopMember {

                        $lockedProfile = MechanicProfile::query()
                            ->whereKey($profile->id)
                            ->lockForUpdate()
                            ->firstOrFail();

                        if ($lockedProfile->members()->count() >= 50) {

                            throw ValidationException::withMessages([
                                'team' =>
                                    'Maximum of 50 mechanics per shop.',
                            ]);
                        }

                        $this->ensureSpecializationsAllowed(
                            $lockedProfile,
                            json_decode(
                                $data['specialization'],
                                true
                            )
                        );

                        $member = $lockedProfile
                            ->members()
                            ->create([
                                ...$data,
                                'profile_picture' => $path,
                                'is_active' => true,
                            ]);

                        AuditLog::record(
                            $request->user(),
                            'mechanic_shop.member_added',
                            details: [
                                'mechanic_shop_member_id' =>
                                    $member->id,

                                'name' => $member->name,
                            ]
                        );

                        return $member;
                    },
                    3
                );
            }
        );

        // FIND WAITING REQUESTS FOR THE NEW MECHANIC

        $this->recheckDispatch();

        return redirect()
            ->route('mechanic.shop-profile', [
                'view_member' => $savedMember->id,
            ])
            ->with(
                'success',
                'Mechanic added successfully.'
            );
    }

    // UPDATE MECHANIC SPECIALIZATION

    public function updateMember(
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

        $data = $this->validateMember(
            $request,
            $profile
        );

        $this->withPhoto(

            $request->file('profile_picture'),

            $member->profile_picture,

            function (?string $path) use (
                $profile,
                $member,
                $data,
                $request
            ): void {

                DB::transaction(function () use (
                    $profile,
                    $member,
                    $data,
                    $path,
                    $request
                ): void {

                    $lockedProfile = MechanicProfile::query()
                        ->whereKey($profile->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $selectedServices = json_decode(
                        $data['specialization'],
                        true
                    );

                    $this->ensureSpecializationsAllowed(
                        $lockedProfile,
                        $selectedServices
                    );

                    $lockedMember = $lockedProfile
                        ->members()
                        ->whereKey($member->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    // RETAIN REQUIRED SPECIALIZATIONS
                    // FOR ACTIVE REQUESTS

                    $activeRequests =
                        $lockedMember->serviceRequests()
                            ->whereIn(
                                'service_status',
                                self::ACTIVE_STATUSES
                            )
                            ->get();

                    foreach ($activeRequests as $activeRequest) {

                        $requiredServices =
                            $activeRequest->services
                                ?: [$activeRequest->issue_category];

                        if (!ShopServiceCatalog::supports(
                            $selectedServices,
                            $requiredServices
                        )) {

                            throw ValidationException::withMessages([
                                'specializations' =>
                                    'You cannot remove a specialization required by an active service request.',
                            ]);
                        }
                    }

                    if ($path !== null) {
                        $data['profile_picture'] = $path;
                    }

                    $lockedMember->update($data);

                    AuditLog::record(
                        $request->user(),
                        'mechanic_shop.member_updated',
                        details: [
                            'mechanic_shop_member_id' =>
                                $lockedMember->id,

                            'specializations' =>
                                $selectedServices,
                        ]
                    );

                }, 3);
            }
        );

        // AUTOMATICALLY REDISPATCH WAITING REQUESTS
        // AFTER SPECIALIZATION HAS BEEN SAVED

        $this->recheckDispatch();

        return redirect()
            ->route('mechanic.shop-profile', [
                'view_member' => $member->id,
            ])
            ->with(
                'success',
                'Mechanic information updated successfully.'
            );
    }

    // VALIDATE MECHANIC INFORMATION

    private function validateMember(
        Request $request,
        MechanicProfile $profile
    ): array {

        $allowedServices = ShopServiceCatalog::normalize(
            $profile->services ?? []
        );

        $data = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'regex:/^[0-9]{11}$/',
            ],

            'specializations' => [
                'required',
                'array',
                'min:1',
                'max:50',
            ],

            'specializations.*' => [
                'required',
                'string',
                'distinct',
                Rule::in($allowedServices),
            ],

            'years_of_experience' => [
                'nullable',
                'integer',
                'between:0,80',
            ],

            'profile_picture' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

        ], [

            'name.required' =>
                'Please enter the mechanic full name.',

            'phone.required' =>
                'Please enter the contact number.',

            'phone.regex' =>
                'Contact number must contain exactly 11 digits. Letters and special characters are not allowed.',

            'specializations.required' =>
                'Please select at least one specialization.',

            'specializations.min' =>
                'Please select at least one specialization.',

            'specializations.*.in' =>
                'The selected specialization is not included in your shop services.',

            'years_of_experience.integer' =>
                'Years of experience must be a whole number.',

            'years_of_experience.between' =>
                'Years of experience must be between 0 and 80.',

            'profile_picture.max' =>
                'Profile picture must not exceed 5 MB.',

        ]);

        $selectedServices =
            ShopServiceCatalog::normalize(
                $data['specializations']
            );

        $this->ensureSpecializationsAllowed(
            $profile,
            $selectedServices
        );

        $encoded = json_encode(
            $selectedServices,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_THROW_ON_ERROR
        );

        if (mb_strlen($encoded) > 255) {

            throw ValidationException::withMessages([
                'specializations' =>
                    'Selected specializations exceed the current storage limit. Please select fewer services.',
            ]);
        }

        $data['specialization'] = $encoded;

        unset(
            $data['specializations'],
            $data['profile_picture']
        );

        return $data;
    }

    // VERIFY SPECIALIZATIONS BELONG TO THE SHOP

    private function ensureSpecializationsAllowed(
        MechanicProfile $profile,
        array $selected
    ): void {

        $allowed = ShopServiceCatalog::normalize(
            $profile->services ?? []
        );

        if (
            empty($selected) ||
            !ShopServiceCatalog::supports(
                $allowed,
                $selected
            )
        ) {

            throw ValidationException::withMessages([
                'specializations' =>
                    'Please select services currently offered by your shop.',
            ]);
        }
    }

    // SAVE SHOP SERVICES AND LOCATION

    public function update(
        Request $request,
        BarangayLocator $locator
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        $data = $request->validate([

            'shop_phone' => [
                'nullable',
                'string',
                'max:32',
            ],

            'service_address' => [
                'required',
                'string',
                'max:1000',
            ],

            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],

            'services' => [
                'nullable',
                'array',
                'max:50',
            ],

            'services.*' => [
                'required',
                'string',
                'max:100',
                'distinct',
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
                    'Shop location must match a known barangay within Calapan City.',
            ]);
        }

        $services = ShopServiceCatalog::normalize(
            $data['services'] ?? []
        );

        DB::transaction(function () use (
            $profile,
            $data,
            $services,
            $match,
            $request
        ): void {

            $lockedProfile = MechanicProfile::query()
                ->whereKey($profile->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedProfile->update([

                'shop_phone' =>
                    $data['shop_phone'] ?? null,

                'service_address' =>
                    $data['service_address'],

                'latitude' =>
                    $data['latitude'],

                'longitude' =>
                    $data['longitude'],

                'barangay' =>
                    $match['barangay_name'],

                'barangay_id' =>
                    $match['barangay_id'],

                'barangay_match_status' =>
                    $match['status'],

                'services' => $services,

            ]);

            AuditLog::record(
                $request->user(),
                'mechanic_shop.profile_updated',
                details: [
                    'services' => $services,
                    'latitude' => $lockedProfile->latitude,
                    'longitude' => $lockedProfile->longitude,
                ]
            );

        }, 3);

        // NEW SERVICES ARE NOW AVAILABLE TO RIDERS

        $this->recheckDispatch();

        return redirect()
            ->route('mechanic.shop-profile')
            ->with(
                'success',
                'Shop profile saved successfully.'
            );
    }

    // DISPLAY OWNER PHOTO

    public function ownerPhoto(Request $request)
    {
        return $this->photoResponse(
            $request->user()->profile_picture
        );
    }

    // DISPLAY MECHANIC PHOTO

    public function memberPhoto(
        Request $request,
        MechanicShopMember $member
    ) {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        abort_unless(

            (int) $member->mechanic_profile_id
                === (int) $profile->id,

            404

        );

        return $this->photoResponse(
            $member->profile_picture
        );
    }

    // SECURE PHOTO STORAGE

    private function withPhoto(
        ?UploadedFile $file,
        ?string $oldPath,
        callable $save
    ): void {

        $path = null;

        if ($file !== null) {

            $path = $file->store(
                'shop-profile-photos',
                'local'
            );

            if (!$path) {

                throw new RuntimeException(
                    'Unable to save profile picture.'
                );
            }
        }

        try {

            $save($path);

        } catch (Throwable $exception) {

            if ($path) {

                Storage::disk('local')
                    ->delete($path);

            }

            throw $exception;
        }

        if (
            $path &&
            $oldPath &&
            str_starts_with(
                $oldPath,
                'shop-profile-photos/'
            )
        ) {

            Storage::disk('local')
                ->delete($oldPath);

        }
    }

    // SECURE PHOTO RESPONSE

    private function photoResponse(
        ?string $path
    ) {

        abort_unless(

            $path &&
            str_starts_with(
                $path,
                'shop-profile-photos/'
            ) &&
            Storage::disk('local')->exists($path),

            404

        );

        return Storage::disk('local')->response(
            $path,
            null,
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}
