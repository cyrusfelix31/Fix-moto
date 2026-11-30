<?php

namespace App\Providers;

use App\Models\RegistrationOtp;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        /*
        |--------------------------------------------------------------------------
        | EMAIL AVAILABILITY CHECK
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'registration-email-check',
            function (Request $request) {

                return Limit::perMinute(60)
                    ->by('email-check:'.$request->ip())
                    ->response(function (
                        Request $request,
                        array $headers
                    ) {
                        return response()->json([
                            'available' => false,
                            'message' =>
                                'Too many email checks. Please try again later.',
                        ], 429, $headers);
                    });
            }
        );

        /*
        |--------------------------------------------------------------------------
        | REGISTRATION SUBMISSION
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'registration-submit',
            function (Request $request) {

                return Limit::perMinute(5)
                    ->by('registration:'.$request->ip())
                    ->response(function (
                        Request $request,
                        array $headers
                    ) {

                        $seconds = max(
                            1,
                            (int) ($headers['Retry-After'] ?? 60)
                        );

                        return redirect()
                            ->route('register')
                            ->withErrors([
                                'email' =>
                                    "Too many registration requests. Please wait {$seconds} seconds.",
                            ])
                            ->withInput(
                                $request->only([
                                    'name',
                                    'email',
                                    'phone',
                                    'role',
                                    'shop_name',
                                    'shop_phone',
                                    'service_address',
                                    'latitude',
                                    'longitude',
                                ])
                            );
                    });
            }
        );

        /*
        |--------------------------------------------------------------------------
        | REGISTRATION OTP VERIFICATION
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'registration-otp-verify',
            function (Request $request) {

                return Limit::perMinute(10)
                    ->by('otp-verify:'.$request->ip())
                    ->response(function (
                        Request $request,
                        array $headers
                    ) {

                        return $this->otpRateLimitResponse(
                            $request,
                            $headers,
                            'verification'
                        );
                    });
            }
        );

        /*
        |--------------------------------------------------------------------------
        | REGISTRATION OTP RESEND
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'registration-otp-resend',
            function (Request $request) {

                return Limit::perMinute(5)
                    ->by('otp-resend:'.$request->ip())
                    ->response(function (
                        Request $request,
                        array $headers
                    ) {

                        return $this->otpRateLimitResponse(
                            $request,
                            $headers,
                            'resend'
                        );
                    });
            }
        );

        /*
        |--------------------------------------------------------------------------
        | MECHANIC ACCESS REQUEST
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'mechanic-access-request',
            function (Request $request) {

                return Limit::perMinute(5)
                    ->by(
                        'mechanic-request:'.$request->ip()
                    );
            }
        );

        /*
        |--------------------------------------------------------------------------
        | MECHANIC ACCESS VERIFICATION
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'mechanic-access-verify',
            function (Request $request) {

                return Limit::perMinute(10)
                    ->by(
                        'mechanic-verify:'.$request->ip()
                    );
            }
        );

        /*
        |--------------------------------------------------------------------------
        | MECHANIC ACCESS RESEND
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'mechanic-access-resend',
            function (Request $request) {

                return Limit::perMinute(3)
                    ->by(
                        'mechanic-resend:'.$request->ip()
                    );
            }
        );

        /*
        |--------------------------------------------------------------------------
        | LOCATION SEARCH AND GPS
        |--------------------------------------------------------------------------
        */

        RateLimiter::for(
            'registration-location',
            function (Request $request) {

                return Limit::perMinute(60)
                    ->by(
                        'location:'.$request->ip()
                    );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FRIENDLY OTP RATE LIMIT RESPONSE
    |--------------------------------------------------------------------------
    */

    private function otpRateLimitResponse(
        Request $request,
        array $headers,
        string $action
    ) {

        $seconds = max(
            1,
            (int) ($headers['Retry-After'] ?? 60)
        );

        $challengeId = $request->input('challenge_id');

        $response = redirect()
            ->route('register')
            ->withErrors([
                'otp' =>
                    "Too many {$action} requests. Please wait {$seconds} seconds.",
            ]);

        if (
            is_string($challengeId)
            && Str::isUuid($challengeId)
        ) {

            $challenge = RegistrationOtp::query()
                ->whereKey($challengeId)
                ->where('purpose', 'registration')
                ->whereNull('verified_at')
                ->first();

            if ($challenge) {

                $cooldown = max(
                    0,
                    $challenge->resend_available_at
                        ->getTimestamp()
                    - now()->getTimestamp()
                );

                if ($action === 'resend') {

                    $cooldown = max(
                        $cooldown,
                        $seconds
                    );
                }

                $response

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
                        $cooldown
                    )

                    ->withInput([
                        'challenge_id' =>
                            $challenge->id,
                    ]);
            }
        }

        return $response;
    }
}   