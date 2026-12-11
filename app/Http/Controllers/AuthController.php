<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\MechanicProfile;
use App\Models\MechanicDocument;
use App\Models\RegistrationOtp;
use App\Models\MechanicShopService;
use App\Models\User;
use App\Notifications\MechanicApplicationSubmitted;
use App\Rules\OwnerFullName;
use App\Services\BarangayLocator;
use App\Services\ShopDocumentService;
use App\Services\RegistrationOtpService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showMechanicAccess(): View
    {
        return view('auth.mechanic-access');
    }

    public function showRegister(
        BarangayLocator $locator
    ): View {
        return view('auth.register', [
            'cityBoundary' => $locator->cityFeature(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTRATION
    |--------------------------------------------------------------------------
    */

    public function register(
        Request $request,
        BarangayLocator $locator,
        ShopDocumentService $documentService,
        RegistrationOtpService $otpService
    ) {

        // ======================================
        // TERMS AND CONDITIONS VALIDATION
        // ======================================

        $request->validate([
            'terms' => ['required', 'accepted'],
        ], [
            'terms.required' =>
                'Please accept the Terms and Conditions.',

            'terms.accepted' =>
                'You must agree to the Terms and Conditions before creating an account.',
        ]);


        $request->merge([
            'name' => trim((string) $request->input('name')),
            'email' => mb_strtolower(trim((string) $request->input('email'))),
            'phone' => trim((string) $request->input('phone')),
            'shop_phone' => trim((string) $request->input('shop_phone')),
        ]);

        $phonePattern = '/^09[0-9]{9}$/';

        $data = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
                new OwnerFullName
            ],

            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                Rule::unique('users', 'email'),

                function (
                    string $attribute,
                    mixed $value,
                    \Closure $fail
                ): void {

                    if (
                        User::query()
                            ->whereRaw(
                                'LOWER(email) = ?',
                                [
                                    mb_strtolower(
                                        trim((string) $value)
                                    )
                                ]
                            )
                            ->exists()
                    ) {
                        $fail(
                            'This email address is already registered.'
                        );
                    }
                },
            ],

            'phone' => [
                'nullable',
                'required_if:role,mechanic',
                'string',
                'regex:'.$phonePattern
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed'
            ],

            'role' => [
                'required',
                Rule::in(['rider', 'mechanic'])
            ],

            'shop_name' => [
                'exclude_unless:role,mechanic',
                'required',
                'string',
                'max:255'
            ],

            'shop_phone' => [
                'exclude_unless:role,mechanic',
                'required',
                'string',
                'regex:'.$phonePattern
            ],

            'service_address' => [
                'exclude_unless:role,mechanic',
                'required',
                'string',
                'max:1000'
            ],

            'latitude' => [
                'exclude_unless:role,mechanic',
                'required',
                'numeric',
                'between:-90,90'
            ],

            'longitude' => [
                'exclude_unless:role,mechanic',
                'required',
                'numeric',
                'between:-180,180'
            ],

            'services' => [
                'exclude_unless:role,mechanic',
                'nullable',
                'array'
            ],

            ...$documentService->rules(true),

        ], [

            'email.email' =>
                'Invalid email address. Please include an @ symbol.',

            'email.unique' =>
                'This email address is already registered.',

            'name.required' =>
                'Please enter your first and last name.',

            'phone.regex' =>
                'Enter an 11-digit Philippine mobile number starting with 09.',

            'shop_phone.regex' =>
                'Enter an 11-digit Philippine mobile number starting with 09.',

        ]);

        $locationMatch = null;
        $documents = [];

        /*
        |--------------------------------------------------------------------------
        | MECHANIC LOCATION AND DOCUMENTS
        |--------------------------------------------------------------------------
        */

        if ($data['role'] === 'mechanic') {

            $locationMatch = $locator->locate(
                (float) $data['latitude'],
                (float) $data['longitude']
            );

            if (
                ! $locationMatch['within_city']
                || $locationMatch['status'] !== 'matched'
            ) {

                throw ValidationException::withMessages([

                    'latitude' =>
                        'Choose a precise shop location inside a known Calapan City barangay.',

                ]);
            }

            $documents = $documentService->store($request);
        }

        /*
        |--------------------------------------------------------------------------
        | PREPARE REGISTRATION DATA
        |--------------------------------------------------------------------------
        */

        $payload = $data;

        unset($payload['password_confirmation']);

        foreach (MechanicDocument::TYPES as $type => $label) {

            unset(
                $payload[$type],
                $payload[$type.'_expiration']
            );
        }

        $payload['password'] = Hash::make(
            $data['password']
        );

        if ($locationMatch) {

            $payload['_location_match'] = [

                'barangay_name' =>
                    $locationMatch['barangay_name'],

                'barangay_id' =>
                    $locationMatch['barangay_id'],

                'status' =>
                    $locationMatch['status'],

            ];
        }

        $payload['documents'] = $documents;

        /*
        |--------------------------------------------------------------------------
        | GENERATE AND SEND OTP
        |--------------------------------------------------------------------------
        */

        $challenge = null;

        try {

            [$challenge, $code] = $otpService->issue(
                $data['email'],
                $payload
            );

            $otpService->send(
                $challenge,
                $code
            );

        } catch (Throwable $exception) {

            Log::error(
                'FixMoto OTP failure: registration_issue_or_send',
                [
                    'exception_type' => get_class($exception),
                    'exception_code' => $exception->getCode(),
                ]
            );

            if ($challenge) {

                $challenge->update([
                    'resend_available_at' => now(),
                ]);

                return back()

                    ->withErrors([

                        'otp' =>
                            'We could not send your verification code. Check your email address or request another code.',

                    ])

                    ->withInput([

                        'challenge_id' => $challenge->id,

                        'otp_email' => $challenge->email,

                        'otp_resend_remaining' => 0,

                    ])

                    ->with(
                        'otp_challenge',
                        $challenge->id
                    )

                    ->with(
                        'otp_email',
                        $challenge->email
                    )

                    ->with(
                        'otp_resend_seconds',
                        0
                    );
            }

            $documentService->delete(
                array_column(
                    $documents,
                    'document_path'
                )
            );

            return back()

                ->withErrors([

                    'email' =>
                        'We could not start email verification. Check the email delivery settings and try again.',

                ])

                ->withInput(
                    $request->except([
                        'password',
                        'password_confirmation',
                    ])
                );
        }

        return back()

            ->with(
                'otp_challenge',
                $challenge->id
            )

            ->with(
                'otp_email',
                $challenge->email
            )

            ->with(
                'otp_resend_seconds',
                (int) config(
                    'fixmoto.otp_resend_seconds',
                    60
                )
            )

            ->with(
                'success',
                'A verification code was submitted for delivery. Check your inbox or Spam folder.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK EMAIL AVAILABILITY
    |--------------------------------------------------------------------------
    */

    public function checkEmail(Request $request)
    {
        $data = $request->validate([

            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255'
            ],

        ], [

            'email.email' =>
                'Invalid email address. Please include an @ symbol.',

        ]);

        $email = mb_strtolower(
            trim($data['email'])
        );

        $available = ! User::query()

            ->whereRaw(
                'LOWER(email) = ?',
                [$email]
            )

            ->exists();

        return response()->json([

            'available' => $available,

            'message' => $available

                ? null

                : 'This email address is already registered.',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY REGISTRATION OTP
    |--------------------------------------------------------------------------
    */

    public function verifyRegistrationOtp(
        Request $request,
        RegistrationOtpService $otpService
    ) {

        $digitCount = 6;

        $data = $request->validate([

            'challenge_id' => [
                'required',
                'uuid'
            ],

            'otp' => [
                'required',
                'digits:'.$digitCount
            ],

        ]);

        $result = DB::transaction(
            function () use ($data, $otpService): array {

                $challenge = RegistrationOtp::query()

                    ->whereKey($data['challenge_id'])

                    ->lockForUpdate()

                    ->first();

                if (
                    ! $challenge

                    || $challenge->purpose !== 'registration'

                    || $challenge->verified_at
                ) {

                    return [

                        'error' =>
                            'This verification session is no longer valid. Start registration again.',

                    ];
                }

                $maxAttempts = max(
                    1,
                    (int) config(
                        'fixmoto.otp_max_attempts',
                        5
                    )
                );

                /*
                |--------------------------------------------------------------------------
                | CHECK MAXIMUM OTP ATTEMPTS
                |--------------------------------------------------------------------------
                */

                if ($challenge->attempts >= $maxAttempts) {

                    return [

                        'error' =>
                            'Maximum attempts reached. This code is invalid; request a new code when the resend timer allows.',

                        'email' => $challenge->email,

                        'attempts_remaining' => 0,

                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | CHECK OTP EXPIRATION
                |--------------------------------------------------------------------------
                */

                if ($challenge->expires_at->isPast()) {

                    return [

                        'error' =>
                            'This code has expired. Request a new code to continue.',

                        'email' => $challenge->email,

                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | CHECK INCORRECT OTP
                |--------------------------------------------------------------------------
                */

                if (
                    ! Hash::check(
                        $data['otp'],
                        $challenge->otp_hash
                    )
                ) {

                    $challenge->attempts++;

                    $attemptsRemaining = max(

                        0,

                        $maxAttempts - $challenge->attempts

                    );

                    if ($attemptsRemaining === 0) {

                        $challenge->otp_hash = Hash::make(
                            Str::random(64)
                        );

                        $challenge->expires_at = now();
                    }

                    $challenge->save();

                    return [

                        'error' => $attemptsRemaining > 0

                            ? "Incorrect code. {$attemptsRemaining} verification attempts remaining."

                            : 'Incorrect code. 0 attempts remaining. This code is invalid; request a new code when the resend timer allows.',

                        'email' => $challenge->email,

                        'attempts_remaining' => $attemptsRemaining,

                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | SUCCESSFUL OTP VERIFICATION
                |--------------------------------------------------------------------------
                */

                $payload = $challenge->payload;

                if (
                    User::query()

                        ->whereRaw(
                            'LOWER(email) = ?',
                            [$challenge->email]
                        )

                        ->exists()
                ) {

                    return [

                        'error' =>
                            'This email address is already registered.',

                        'email' => $challenge->email,

                    ];
                }

                $challenge->update([

                    'verified_at' => now(),

                ]);

                /*
                |--------------------------------------------------------------------------
                | CREATE USER ACCOUNT
                |--------------------------------------------------------------------------
                */

                $user = User::create([

                    'name' => $payload['name'],

                    'email' => $challenge->email,

                    'phone' => $payload['phone'],

                    'password' => $payload['password']
                        ?? Hash::make(Str::random(64)),

                    'role' => $payload['role'],

                    'password_setup_required' =>
                        $payload['role'] === 'mechanic'
                        && empty($payload['password']),

                    'profile_photo_setup_required' =>
                        $payload['role'] === 'mechanic',

                ]);

                $user->forceFill([

                    'email_verified_at' => now(),

                ])->save();

                /*
                |--------------------------------------------------------------------------
                | CREATE MECHANIC PROFILE
                |--------------------------------------------------------------------------
                */

                if ($user->role === 'mechanic') {

                    $locationMatch =
                        $payload['_location_match'];

                    $profile = MechanicProfile::create([

                        'user_id' => $user->id,

                        'shop_name' =>
                            $payload['shop_name'],

                        'shop_phone' =>
                            $payload['shop_phone'],

                        'service_address' =>
                            $payload['service_address'],

                        'barangay' =>
                            $locationMatch['barangay_name'],

                        'barangay_id' =>
                            $locationMatch['barangay_id'],

                        'barangay_match_status' =>
                            $locationMatch['status'],

                        'latitude' =>
                            $payload['latitude'],

                        'longitude' =>
                            $payload['longitude'],

                        'services' =>
                            $payload['services'] ?? [],

                        'verification_status' =>
                            'pending_verification',

                        'is_verified' => false,

                        'is_online' => false,

                    ]);

                    $profile->shopServices()->createMany(

                        array_map(

                            fn (string $name): array => [

                                'name' => $name,

                                'is_enabled' => true,

                            ],

                            MechanicShopService::DEFAULT_SERVICES

                        )
                    );

                    $profile->documents()->createMany(
                        $payload['documents']
                    );
                }

                AuditLog::record(

                    $user,

                    'user.registered',

                    details: [

                        'role' => $user->role,

                        'email_verified' => true,

                    ]
                );

                return ['user' => $user];

            }
        );

        /*
        |--------------------------------------------------------------------------
        | HANDLE OTP ERRORS
        |--------------------------------------------------------------------------
        */

        if (isset($result['error'])) {

            $challenge = RegistrationOtp::query()

                ->find($data['challenge_id']);

            return back()

                ->withErrors([

                    'otp' => $result['error'],

                ])

                ->withInput([

                    'challenge_id' =>
                        $data['challenge_id'],

                    'otp_email' =>
                        $result['email'] ?? '',

                    'otp_attempts_remaining' =>
                        $result['attempts_remaining'] ?? null,

                    'otp_resend_remaining' => $challenge

                        ? max(
                            0,
                            $challenge->resend_available_at->getTimestamp()
                            - now()->getTimestamp()
                        )

                        : 0,

                ]);
        }

        $user = $result['user'];

        /*
        |--------------------------------------------------------------------------
        | NOTIFY ADMIN OF MECHANIC APPLICATION
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'mechanic') {

            User::query()

                ->where('role', 'admin')

                ->get()

                ->each(

                    fn (User $admin) => $admin->notify(

                        new MechanicApplicationSubmitted(

                            $user->id,

                            $user->mechanicProfile?->shop_name
                                ?? $user->name

                        )
                    )
                );
        }

        Auth::login($user);

        $request->session()->regenerate();

        if ($user->role === 'mechanic') {

            return redirect()

                ->route('mechanic.verification.status')

                ->with(

                    'success',

                    'Your registration has been submitted successfully.'

                );
        }

        return redirect()

            ->route('rider.dashboard')

            ->with(

                'success',

                'Your email address has been verified.'

            );
    }

    /*
    |--------------------------------------------------------------------------
    | RESEND REGISTRATION OTP
    |--------------------------------------------------------------------------
    */

    public function resendRegistrationOtp(
        Request $request,
        RegistrationOtpService $otpService
    ) {

        $data = $request->validate([

            'challenge_id' => [
                'required',
                'uuid'
            ],

        ]);

        $challenge = RegistrationOtp::query()

            ->find($data['challenge_id']);

        if (
            ! $challenge

            || $challenge->purpose !== 'registration'

            || $challenge->verified_at
        ) {

            return back()->withErrors([

                'otp' =>
                    'This verification session has expired. Start registration again.',

            ]);
        }

        if ($challenge->resend_available_at->isFuture()) {

            return back()

                ->withErrors([

                    'otp' =>
                        'Please wait before requesting another code.',

                ])

                ->withInput([

                    'challenge_id' => $challenge->id,

                    'otp_email' => $challenge->email,

                    'otp_resend_remaining' => max(

                        0,

                        $challenge->resend_available_at->getTimestamp()
                        - now()->getTimestamp()

                    ),

                ]);
        }

        $code = DB::transaction(

            function () use ($data, $otpService): ?string {

                $locked = RegistrationOtp::query()

                    ->whereKey($data['challenge_id'])

                    ->lockForUpdate()

                    ->first();

                if (
                    ! $locked
                    || $locked->verified_at
                ) {
                    return null;
                }

                if ($locked->resend_available_at->isFuture()) {
                    return null;
                }

                return $otpService->resend($locked);
            }
        );

        if (! $code) {

            return back()->withErrors([

                'otp' =>
                    'Please wait before requesting another code.',

            ]);
        }

        try {

            $otpService->send(
                $challenge,
                $code
            );

        } catch (Throwable $exception) {

            Log::error(

                'FixMoto OTP failure: registration_resend',

                [
                    'exception_type' => get_class($exception),
                    'exception_code' => $exception->getCode(),
                ]

            );

            $challenge->refresh();

            $challenge->update([

                'resend_available_at' => now(),

            ]);

            return back()

                ->withErrors([

                    'otp' =>
                        'We could not resend the code. Check the email delivery settings and try again.',

                ])

                ->withInput([

                    'challenge_id' => $challenge->id,

                    'otp_email' => $challenge->email,

                    'otp_resend_remaining' => 0,

                ]);
        }

        return back()

            ->with(
                'otp_challenge',
                $challenge->id
            )

            ->with(
                'otp_email',
                $challenge->email
            )

            ->with(

                'otp_resend_seconds',

                (int) config(
                    'fixmoto.otp_resend_seconds',
                    60
                )

            )

            ->with(

                'success',

                'A new verification code has been sent. The previous code no longer works.'

            );
    }

    /*
    |--------------------------------------------------------------------------
    | REQUEST MECHANIC ACCESS OTP
    |--------------------------------------------------------------------------
    */

    public function requestMechanicAccessCode(
        Request $request,
        RegistrationOtpService $otpService
    ) {

        $data = $request->validate([

            'email' => [
                'required',
                'string',
                'email:rfc',
                'max:255'
            ],

        ]);

        $email = mb_strtolower(
            trim($data['email'])
        );

        $user = User::query()

            ->whereRaw(
                'LOWER(email) = ?',
                [$email]
            )

            ->where('role', 'mechanic')

            ->first();

        [$challenge, $code] = $otpService->issue(

            $email,

            ['user_id' => $user?->id],

            'mechanic_access'

        );

        if ($user) {

            try {

                $otpService->send(
                    $challenge,
                    $code
                );

            } catch (Throwable $exception) {

                Log::error(

                    'FixMoto OTP failure: mechanic_access_send',

                    [
                        'exception_type' => get_class($exception),
                        'exception_code' => $exception->getCode(),
                    ]

                );

                $challenge->delete();

                return back()

                    ->withErrors([

                        'email' =>
                            'We could not send a code right now. Please try again.',

                    ])

                    ->onlyInput('email');
            }
        }

        return back()

            ->with(

                'mechanic_access_challenge',

                $challenge->id

            )

            ->with(

                'mechanic_access_email',

                $email

            )

            ->with(

                'success',

                'If this email belongs to a mechanic shop, an access code has been sent.'

            );
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY MECHANIC ACCESS OTP
    |--------------------------------------------------------------------------
    */

    public function verifyMechanicAccessCode(
        Request $request
    ) {

        $digitCount = 6;

        $data = $request->validate([

            'challenge_id' => [
                'required',
                'uuid'
            ],

            'otp' => [
                'required',
                'digits:'.$digitCount
            ],

        ]);

        $result = DB::transaction(

            function () use ($data): array {

                $challenge = RegistrationOtp::query()

                    ->whereKey($data['challenge_id'])

                    ->lockForUpdate()

                    ->first();

                if (
                    ! $challenge

                    || $challenge->purpose !== 'mechanic_access'

                    || $challenge->verified_at
                ) {

                    return [

                        'error' =>
                            'This access code is no longer valid. Request a new one.',

                    ];
                }

                $maxAttempts = max(

                    1,

                    (int) config(
                        'fixmoto.otp_max_attempts',
                        5
                    )

                );

                if ($challenge->attempts >= $maxAttempts) {

                    return [

                        'error' =>
                            'Maximum attempts reached. This code is invalid; request a new code when the resend timer allows.',

                        'email' => $challenge->email,

                        'attempts_remaining' => 0,

                    ];
                }

                if ($challenge->expires_at->isPast()) {

                    return [

                        'error' =>
                            'This access code has expired. Request a new code.',

                        'email' => $challenge->email,

                    ];
                }

                if (
                    ! Hash::check(
                        $data['otp'],
                        $challenge->otp_hash
                    )
                ) {

                    $challenge->attempts++;

                    $attemptsRemaining = max(

                        0,

                        $maxAttempts - $challenge->attempts

                    );

                    if ($attemptsRemaining === 0) {

                        $challenge->otp_hash = Hash::make(

                            Str::random(64)

                        );

                        $challenge->expires_at = now();
                    }

                    $challenge->save();

                    return [

                        'error' => $attemptsRemaining > 0

                            ? "Incorrect code. {$attemptsRemaining} verification attempts remaining."

                            : 'Incorrect code. 0 attempts remaining. This code is invalid; request a new code when the resend timer allows.',

                        'email' => $challenge->email,

                        'attempts_remaining' => $attemptsRemaining,

                    ];
                }

                $user = User::query()

                    ->whereKey(
                        $challenge->payload['user_id'] ?? 0
                    )

                    ->where('role', 'mechanic')

                    ->first();

                if (
                    ! $user
                    || $user->is_suspended
                ) {

                    return [

                        'error' =>
                            'This access code is no longer valid. Request a new one.',

                    ];
                }

                $challenge->update([

                    'verified_at' => now(),

                ]);

                return ['user' => $user];

            }
        );

        if (isset($result['error'])) {

            $challenge = RegistrationOtp::query()

                ->whereKey($data['challenge_id'])

                ->first();

            $response = back()

                ->withErrors([

                    'otp' => $result['error'],

                ])

                ->withInput([

                    'challenge_id' =>
                        $data['challenge_id'],

                    'otp_attempts_remaining' =>
                        $result['attempts_remaining'] ?? null,

                ]);

            return $challenge?->purpose === 'mechanic_access'

                ? $response

                    ->with(

                        'mechanic_access_challenge',

                        $challenge->id

                    )

                    ->with(

                        'mechanic_access_email',

                        $result['email'] ?? $challenge->email

                    )

                : $response;
        }

        Auth::login($result['user']);

        $request->session()->regenerate();

        $profile = $result['user']->mechanicProfile;

        if (

            $profile?->is_verified

            && $profile->verification_status === 'fully_verified'

            && ! $result['user']->password_setup_required

        ) {

            return redirect()->route(
                'mechanic.dashboard'
            );
        }

        return redirect()->route(
            'mechanic.verification.status'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RESEND MECHANIC ACCESS OTP
    |--------------------------------------------------------------------------
    */

    public function resendMechanicAccessCode(
        Request $request,
        RegistrationOtpService $otpService
    ) {

        $data = $request->validate([

            'challenge_id' => [
                'required',
                'uuid'
            ],

        ]);

        $challenge = RegistrationOtp::query()

            ->whereKey($data['challenge_id'])

            ->where('purpose', 'mechanic_access')

            ->first();

        if (
            ! $challenge
            || $challenge->verified_at
        ) {

            return back()->withErrors([

                'otp' =>
                    'This access session has expired. Request a new code.',

            ]);
        }

        if ($challenge->resend_available_at->isFuture()) {

            return back()

                ->withErrors([

                    'otp' =>
                        'Please wait before requesting another code.',

                ])

                ->withInput([

                    'challenge_id' => $challenge->id,

                ])

                ->with(

                    'mechanic_access_challenge',

                    $challenge->id

                )

                ->with(

                    'mechanic_access_email',

                    $challenge->email

                );
        }

        $code = DB::transaction(

            function () use ($challenge, $otpService): ?string {

                $locked = RegistrationOtp::query()

                    ->whereKey($challenge->id)

                    ->lockForUpdate()

                    ->first();

                if (

                    ! $locked

                    || $locked->verified_at

                    || $locked->resend_available_at->isFuture()

                ) {

                    return null;
                }

                return $otpService->resend($locked);
            }
        );

        if (
            $code

            && ! empty($challenge->payload['user_id'])
        ) {

            try {

                $otpService->send(
                    $challenge,
                    $code
                );

            } catch (Throwable $exception) {

                Log::error(

                    'FixMoto OTP failure: mechanic_access_resend',

                    [
                        'exception_type' => get_class($exception),
                        'exception_code' => $exception->getCode(),
                    ]

                );

                $challenge->refresh();

                $challenge->update([

                    'resend_available_at' => now(),

                ]);

                return back()

                    ->withErrors([

                        'otp' =>
                            'We could not resend the code. Try again.',

                    ])

                    ->with(

                        'mechanic_access_challenge',

                        $challenge->id

                    )

                    ->with(

                        'mechanic_access_email',

                        $challenge->email

                    )

                    ->withInput([

                        'challenge_id' => $challenge->id,

                        'otp_resend_remaining' => 0,

                    ]);
            }
        }

        return back()

            ->with(

                'mechanic_access_challenge',

                $challenge->id

            )

            ->with(

                'mechanic_access_email',

                $challenge->email

            )

            ->with(

                'success',

                'A new access code has been sent if the account exists.'

            );
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        $credentials = $request->validate([

            'email' => [
                'required',
                'string'
            ],

            'password' => [
                'required'
            ],

        ]);

        if (
            ! Auth::attempt(

                $credentials,

                $request->boolean('remember')

            )
        ) {

            return back()

                ->withErrors([

                    'email' =>
                        'The provided credentials are incorrect.',

                ])

                ->onlyInput('email');
        }

        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | CHECK SUSPENDED ACCOUNT
        |--------------------------------------------------------------------------
        */

        if ($user->is_suspended) {

            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return back()->withErrors([

                'email' =>
                    'This account is suspended.',

            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE LOGIN HISTORY
        |--------------------------------------------------------------------------
        */

        DB::transaction(

            function () use ($user): void {

                $user->update([

                    'last_login_at' => now(),

                ]);

                AuditLog::record(

                    $user,

                    'user.logged_in'

                );
            }
        );

        $request->session()->regenerate();

        /*
        |--------------------------------------------------------------------------
        | CHECK MECHANIC VERIFICATION
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'mechanic') {

            $profile = $user->mechanicProfile;

            if (

                ! $profile

                || ! $profile->is_verified

                || $profile->verification_status !== 'fully_verified'

            ) {

                return redirect()->route(

                    'mechanic.verification.status'

                );
            }

            if ($user->password_setup_required) {

                return redirect()->route(

                    'mechanic.password.setup.notice'

                );
            }
        }

        return redirect()->route(

            $user->role.'.dashboard'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        AuditLog::record(

            $request->user(),

            'user.logged_out'

        );

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}