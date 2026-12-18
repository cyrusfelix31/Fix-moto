<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\MechanicProfile;
use App\Models\MechanicShopMember;
use App\Services\BarangayLocator;
use App\Services\AutomaticDispatchService;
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

    /*
    |--------------------------------------------------------------------------
    | AUTOMATIC DISPATCH RECHECK
    |--------------------------------------------------------------------------
    */

    private function recheckDispatch(): void
    {
        try {
            app(AutomaticDispatchService::class)->process();
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DISPLAY SHOP PROFILE
    |--------------------------------------------------------------------------
    */

    public function index(
        Request $request,
        BarangayLocator $locator
    ): View {

        $owner = $request->user();

        $profile = $owner->mechanicProfile()
            ->withCount('activeMembers')
            ->firstOrFail();

        // Get registered mechanics.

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

        // Get available shop services.

        $defaultServices = ShopServiceCatalog::normalize(
            array_merge(
                ShopServiceCatalog::shopOptions(),
                ShopServiceCatalog::normalize(
                    $profile->services ?? []
                )
            )
        );

        // Get service display labels.

        $serviceLabels = ShopServiceCatalog::LABELS;

        foreach ($defaultServices as $service) {
            $serviceLabels[$service] =
                ShopServiceCatalog::label($service);
        }

        // Get available specialization options.

        $specializationOptions =
            ShopServiceCatalog::normalize(
                $profile->services ?? []
            );

        return view('mechanic.shop-profile', [
            'owner' => $owner,
            'profile' => $profile,
            'teamMembers' => $teamMembers,
            'cityBoundary' => $locator->cityFeature(),
            'defaultServices' => $defaultServices,
            'serviceLabels' => $serviceLabels,
            'specializationOptions' => $specializationOptions,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE OWNER INFORMATION
    |--------------------------------------------------------------------------
    */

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
                'regex:/^[0-9]{11}$/',
            ],

            'profile_picture' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

        ], [

            'email.required' =>
                'Please enter your email address.',

            'email.email' =>
                'Please enter a valid email address.',

            'email.unique' =>
                'This email address is already registered.',

            'phone.required' =>
                'Please enter your contact number.',

            'phone.regex' =>
                'Contact number must contain exactly 11 digits.',

            'profile_picture.image' =>
                'Please upload a valid image.',

            'profile_picture.mimes' =>
                'Profile picture must be JPG, JPEG, PNG, or WEBP.',

            'profile_picture.max' =>
                'Profile picture must not exceed 5 MB.',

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

                    // Reset email verification if email changes.

                    if ($owner->email !== $data['email']) {
                        $owner->email_verified_at = null;
                    }

                    $owner->fill($data);

                    // Save new profile picture.

                    if ($path !== null) {
                        $owner->profile_picture = $path;
                    }

                    $owner->save();

                    // Record audit log.

                    AuditLog::record(
                        $owner,
                        'mechanic_shop.owner_updated'
                    );

                });

            }
        );

        return back()->with(
            'success',
            'Owner information updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ADD MECHANIC
    |--------------------------------------------------------------------------
    */

    public function storeMember(
        Request $request
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        // Prepare specialization input.

        $this->prepareSpecializationInput($request);

        // Validate mechanic information.

        $data = $request->validate(
            $this->memberRules(),
            $this->memberMessages()
        );

        // Validate selected specializations.

        $data['specialization'] =
            $this->validateSpecialization(
                $profile,
                $data['specialization'] ?? null
            );

        unset($data['profile_picture']);

        // Save mechanic information and profile picture.

        $this->withPhoto(
            $request->file('profile_picture'),
            null,

            function (?string $path) use (
                $profile,
                $data,
                $request
            ): void {

                DB::transaction(function () use (
                    $profile,
                    $data,
                    $path,
                    $request
                ): void {

                    $lockedProfile = MechanicProfile::query()
                        ->whereKey($profile->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Maximum of 50 mechanics per shop.

                    if ($lockedProfile->members()->count() >= 50) {

                        throw ValidationException::withMessages([
                            'team' =>
                                'Maximum of 50 mechanics per shop.',
                        ]);

                    }

                    // Recheck selected specializations.

                    $data['specialization'] =
                        $this->validateSpecialization(
                            $lockedProfile,
                            $data['specialization'] ?? null
                        );

                    // Create mechanic record.

                    $member = $lockedProfile->members()->create([
                        ...$data,
                        'profile_picture' => $path,
                        'is_active' => true,
                    ]);

                    // Record audit log.

                    AuditLog::record(
                        $request->user(),
                        'mechanic_shop.member_added',

                        details: [
                            'mechanic_shop_member_id' =>
                                $member->id,

                            'name' =>
                                $member->name,

                            'specialization' =>
                                $member->specialization,
                        ]
                    );

                }, 3);

            }
        );

        // Recheck pending rider requests.

        $this->recheckDispatch();

        /*
        |--------------------------------------------------------------------------
        | CLOSE ADD MECHANIC MODAL AFTER SUCCESSFUL SAVE
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('mechanic.team')
            ->with(
                'success',
                'Mechanic added successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE MECHANIC INFORMATION
    |--------------------------------------------------------------------------
    */

    public function updateMember(
        Request $request,
        MechanicShopMember $member
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        // Verify mechanic shop ownership.

        abort_unless(
            (int) $member->mechanic_profile_id
                === (int) $profile->id,
            404
        );

        // Prepare specialization input.

        $this->prepareSpecializationInput($request);

        // Validate updated mechanic information.

        $data = $request->validate(
            $this->memberRules(),
            $this->memberMessages()
        );

        // Validate selected specialization.

        $data['specialization'] =
            $this->validateSpecialization(
                $profile,
                $data['specialization'] ?? null
            );

        unset($data['profile_picture']);

        // Save updated mechanic information.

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

                    $lockedMember = MechanicShopMember::query()
                        ->whereKey($member->id)
                        ->where(
                            'mechanic_profile_id',
                            $lockedProfile->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                    // Validate specialization again.

                    $data['specialization'] =
                        $this->validateSpecialization(
                            $lockedProfile,
                            $data['specialization'] ?? null
                        );

                    // Update profile picture.

                    if ($path !== null) {
                        $data['profile_picture'] = $path;
                    }

                    // Save mechanic information.

                    $lockedMember->update($data);

                    // Record audit log.

                    AuditLog::record(
                        $request->user(),
                        'mechanic_shop.member_updated',

                        details: [
                            'mechanic_shop_member_id' =>
                                $lockedMember->id,

                            'specialization' =>
                                $lockedMember->specialization,
                        ]
                    );

                }, 3);

            }
        );

        // Recheck pending rider requests.

        $this->recheckDispatch();

        /*
        |--------------------------------------------------------------------------
        | CLOSE EDIT MECHANIC MODAL AFTER SUCCESSFUL UPDATE
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('mechanic.team')
            ->with(
                'success',
                'Mechanic information updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE SHOP PROFILE, SERVICES, AND LOCATION
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        BarangayLocator $locator
    ): RedirectResponse {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        // Validate shop information.

        $data = $request->validate([

            'shop_phone' => [
                'nullable',
                'string',
                'regex:/^[0-9]{11}$/',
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
                'max:100',
            ],

            'services.*' => [
                'required',
                'string',
                'max:100',
                'distinct',
            ],

        ], [

            'shop_phone.regex' =>
                'Shop contact number must contain exactly 11 digits.',

            'service_address.required' =>
                'Please enter your mechanic shop address.',

            'latitude.required' =>
                'Please pin your mechanic shop location.',

            'longitude.required' =>
                'Please pin your mechanic shop location.',

            'latitude.numeric' =>
                'Invalid latitude coordinates.',

            'longitude.numeric' =>
                'Invalid longitude coordinates.',

            'services.array' =>
                'Please select valid mechanic shop services.',

            'services.max' =>
                'You can register a maximum of 100 services.',

            'services.*.required' =>
                'Service name cannot be empty.',

            'services.*.max' =>
                'Service name must not exceed 100 characters.',

            'services.*.distinct' =>
                'Duplicate services are not allowed.',

        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDATE SHOP LOCATION WITHIN CALAPAN CITY
        |--------------------------------------------------------------------------
        */

        $match = $locator->locate(
            (float) $data['latitude'],
            (float) $data['longitude']
        );

        if (
            !$match['within_city']
            || $match['status'] !== 'matched'
        ) {

            throw ValidationException::withMessages([
                'latitude' =>
                    'Shop location must match a known barangay within Calapan City.',
            ]);

        }

        // Normalize registered shop services.

        $services = ShopServiceCatalog::normalize(
            $data['services'] ?? []
        );

        /*
        |--------------------------------------------------------------------------
        | SAVE UPDATED SHOP PROFILE
        |--------------------------------------------------------------------------
        */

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

                'services' =>
                    $services,

            ]);

            // Record audit log.

            AuditLog::record(
                $request->user(),
                'mechanic_shop.profile_updated',

                details: [
                    'services' =>
                        $services,

                    'latitude' =>
                        $lockedProfile->latitude,

                    'longitude' =>
                        $lockedProfile->longitude,
                ]
            );

        }, 3);

        // Recheck pending rider requests.

        $this->recheckDispatch();

        return back()->with(
            'success',
            'Shop profile saved successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PREPARE SPECIALIZATION INPUT
    |--------------------------------------------------------------------------
    */

    private function prepareSpecializationInput(
        Request $request
    ): void {

        $specialization = $request->input(
            'specializations',
            $request->input('specialization')
        );

        if (is_array($specialization)) {

            foreach ($specialization as $service) {

                if (!is_string($service)) {

                    throw ValidationException::withMessages([
                        'specialization' =>
                            'Please select valid mechanic specializations.',
                    ]);

                }

            }

            $specialization =
                ShopServiceCatalog::normalize(
                    $specialization
                );

            $request->merge([
                'specialization' =>
                    implode(', ', $specialization),
            ]);

            return;
        }

        if (is_string($specialization)) {

            $request->merge([
                'specialization' =>
                    trim($specialization),
            ]);

        }
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE MECHANIC SPECIALIZATION
    |--------------------------------------------------------------------------
    */

    private function validateSpecialization(
        MechanicProfile $profile,
        ?string $specialization
    ): ?string {

        if (
            $specialization === null
            || trim($specialization) === ''
        ) {

            return null;

        }

        // Convert specialization string into array.

        $selectedServices = preg_split(
            '/\s*[,;|\r\n]+\s*/u',
            trim($specialization),
            -1,
            PREG_SPLIT_NO_EMPTY
        ) ?: [];

        // Normalize selected services.

        $selectedServices =
            ShopServiceCatalog::normalize(
                $selectedServices
            );

        // Get registered shop services.

        $shopServices =
            ShopServiceCatalog::normalize(
                $profile->services ?? []
            );

        // Check if selected specialization belongs to the shop.

        if (
            !empty($selectedServices)
            && !ShopServiceCatalog::supports(
                $shopServices,
                $selectedServices
            )
        ) {

            $missingServices =
                ShopServiceCatalog::missingServices(
                    $shopServices,
                    $selectedServices
                );

            $missingLabels = array_map(
                fn ($service) =>
                    ShopServiceCatalog::label($service),
                $missingServices
            );

            throw ValidationException::withMessages([
                'specialization' =>

                    'These specializations are not offered by your shop: '

                    .implode(', ', $missingLabels)

                    .'. Add them to your shop services first.',
            ]);

        }

        // Convert selected services into a string.

        $result = implode(', ', $selectedServices);

        if (mb_strlen($result) > 255) {

            throw ValidationException::withMessages([
                'specialization' =>
                    'The selected specializations exceed the allowed storage length.',
            ]);

        }

        return $result !== ''
            ? $result
            : null;
    }

    /*
    |--------------------------------------------------------------------------
    | SECURE OWNER PROFILE PICTURE
    |--------------------------------------------------------------------------
    */

    public function ownerPhoto(Request $request)
    {
        return $this->photoResponse(
            $request->user()->profile_picture
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SECURE MECHANIC PROFILE PICTURE
    |--------------------------------------------------------------------------
    */

    public function memberPhoto(
        Request $request,
        MechanicShopMember $member
    ) {

        $profile = $request->user()
            ->mechanicProfile()
            ->firstOrFail();

        // Verify mechanic shop ownership.

        abort_unless(
            (int) $member->mechanic_profile_id
                === (int) $profile->id,
            404
        );

        return $this->photoResponse(
            $member->profile_picture
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MECHANIC VALIDATION RULES
    |--------------------------------------------------------------------------
    |
    | Contact number requirements:
    |
    | - Must start with 09.
    | - Must contain exactly 11 digits.
    | - Numbers only.
    | - No letters or special characters.
    |
    */

    private function memberRules(): array
    {
        return [

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            /*
            |--------------------------------------------------------------------------
            | UPDATED CONTACT NUMBER VALIDATION
            |--------------------------------------------------------------------------
            */

            'phone' => [
                'required',
                'string',
                'regex:/\A09[0-9]{9}\z/',
            ],

            'specialization' => [
                'nullable',
                'string',
                'max:255',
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

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | MECHANIC VALIDATION MESSAGES
    |--------------------------------------------------------------------------
    */

    private function memberMessages(): array
    {
        return [

            'name.required' =>
                'Please enter the mechanic name.',

            'name.max' =>
                'Mechanic name must not exceed 255 characters.',

            'phone.required' =>
                'Please enter the mechanic contact number.',

            'phone.string' =>
                'Please enter the contact number as text.',

            'phone.regex' =>
                'Contact number must start with 09 and contain exactly 11 digits.',

            'specialization.string' =>
                'Please select valid specializations.',

            'specialization.max' =>
                'Selected specializations exceed the allowed length.',

            'years_of_experience.integer' =>
                'Years of experience must be a whole number.',

            'years_of_experience.between' =>
                'Years of experience must be between 0 and 80.',

            'profile_picture.image' =>
                'Please upload a valid profile picture.',

            'profile_picture.mimes' =>
                'Profile picture must be JPG, JPEG, PNG, or WEBP.',

            'profile_picture.max' =>
                'Profile picture must not exceed 5 MB.',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | SECURE IMAGE STORAGE
    |--------------------------------------------------------------------------
    */

    private function withPhoto(
        ?UploadedFile $file,
        ?string $oldPath,
        callable $save
    ): void {

        $path = null;

        // Save new profile picture.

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

        // Save information to the database.

        try {

            $save($path);

        } catch (Throwable $exception) {

            // Remove uploaded photo if database saving fails.

            if ($path) {

                Storage::disk('local')->delete($path);

            }

            throw $exception;
        }

        // Delete old photo after successful update.

        if (
            $path
            && $oldPath
            && $path !== $oldPath
            && str_starts_with(
                $oldPath,
                'shop-profile-photos/'
            )
        ) {

            Storage::disk('local')->delete($oldPath);

        }
    }

    /*
    |--------------------------------------------------------------------------
    | RETURN SECURE PROFILE PICTURE
    |--------------------------------------------------------------------------
    */

    private function photoResponse(?string $path)
    {

        abort_unless(
            $path
            && str_starts_with(
                $path,
                'shop-profile-photos/'
            )
            && Storage::disk('local')->exists($path),
            404
        );

        return Storage::disk('local')->response(
            $path,
            null,
            [
                'Cache-Control' =>
                    'private, no-store',

                'X-Content-Type-Options' =>
                    'nosniff',
            ]
        );
    }
}