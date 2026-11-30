<?php

namespace App\Services;

use App\Mail\RegistrationOtpMail;
use App\Models\RegistrationOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class RegistrationOtpService
{
    protected function generateCode(): string
    {
        return str_pad(
            (string) random_int(0, 999999),
            6,
            '0',
            STR_PAD_LEFT
        );
    }

    public function validateEmailAddress(string $email): string
    {
        $email = mb_strtolower(trim($email));

        Validator::make([
            'email' => $email,
        ], [
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
            ],
        ], [
            'email.email' =>
                'Please enter a valid email address with an existing email domain.',
        ])->validate();

        return $email;
    }

    public function issue(
        string $email,
        array $payload,
        string $purpose = 'registration'
    ): array {

        $email = $this->validateEmailAddress($email);

        $code = $this->generateCode();

        $expirationMinutes = (int) config(
            'fixmoto.otp_expiration_minutes',
            5
        );

        $resendSeconds = (int) config(
            'fixmoto.otp_resend_seconds',
            60
        );

        $challenge = RegistrationOtp::create([
            'id' => (string) Str::uuid(),
            'email' => $email,
            'purpose' => $purpose,
            'otp_hash' => Hash::make($code),
            'payload' => $payload,
            'attempts' => 0,
            'expires_at' => now()->addMinutes(
                $expirationMinutes
            ),
            'resend_available_at' => now()->addSeconds(
                $resendSeconds
            ),
            'verified_at' => null,
        ]);

        return [$challenge, $code];
    }

    public function send(
        RegistrationOtp $challenge,
        string $code
    ): void {

        try {

            if (config('mail.default') !== 'smtp') {

                throw new RuntimeException(
                    'SMTP mailer is not configured.'
                );
            }

            Mail::mailer('smtp')
                ->to($challenge->email)
                ->send(
                    new RegistrationOtpMail(
                        $code,
                        (int) config(
                            'fixmoto.otp_expiration_minutes',
                            5
                        ),
                        $challenge->purpose
                    )
                );

            Log::info('FixMoto OTP submitted to mail transport.', [
                'challenge_id' => $challenge->id,
                'purpose' => $challenge->purpose,
            ]);

        } catch (Throwable $exception) {

            Log::error('FixMoto OTP email delivery failed.', [
                'challenge_id' => $challenge->id,
                'exception_type' => get_class($exception),
                'exception_code' => $exception->getCode(),
            ]);

            throw $exception;
        }
    }

    public function resend(
        RegistrationOtp $challenge
    ): string {

        if ($challenge->verified_at !== null) {

            throw new RuntimeException(
                'This OTP has already been verified.'
            );
        }

        if ($challenge->resend_available_at->isFuture()) {

            throw new RuntimeException(
                'Please wait before requesting a new OTP.'
            );
        }

        $code = $this->generateCode();

        $challenge->update([
            'otp_hash' => Hash::make($code),

            'attempts' => 0,

            'expires_at' => now()->addMinutes(
                (int) config(
                    'fixmoto.otp_expiration_minutes',
                    5
                )
            ),

            'resend_available_at' => now()->addSeconds(
                (int) config(
                    'fixmoto.otp_resend_seconds',
                    60
                )
            ),
        ]);

        return $code;
    }
}