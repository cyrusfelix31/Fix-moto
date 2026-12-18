<?php

namespace App\Services;

use App\Models\Appointment;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AppointmentNotificationService
{
    public function process(): int
    {
        $now = CarbonImmutable::now('Asia/Manila');

        $sent = 0;

        /*
        |--------------------------------------------------------------------------
        | CONFIRMED APPOINTMENT NOTIFICATIONS
        |--------------------------------------------------------------------------
        */

        Appointment::query()

            ->where('status', 'confirmed')

            ->where(
                'scheduled_at',
                '>',
                $now->format('Y-m-d H:i:s')
            )

            ->with(['rider', 'shop.mechanic'])

            ->chunkById(100, function ($appointments) use (&$sent) {

                foreach ($appointments as $appointment) {

                    $sent += $this->notify(
                        $appointment,
                        'confirmation'
                    );

                }

            });

        /*
        |--------------------------------------------------------------------------
        | MIDNIGHT APPOINTMENT REMINDERS
        |--------------------------------------------------------------------------
        |
        | Send once per appointment per recipient per day.
        | Automatically catches up if the scheduler starts late.
        |
        */

        Appointment::query()

            ->whereIn(
                'status',
                ['pending', 'confirmed']
            )

            ->where(
                'scheduled_at',
                '>',
                $now->format('Y-m-d H:i:s')
            )

            ->where(
                'scheduled_at',
                '<',
                $now->addDay()
                    ->startOfDay()
                    ->format('Y-m-d H:i:s')
            )

            ->with(['rider', 'shop.mechanic'])

            ->chunkById(
                100,
                function ($appointments) use ($now, &$sent) {

                    foreach ($appointments as $appointment) {

                        $sent += $this->notify(
                            $appointment,
                            'midnight:' . $now->format('Y-m-d')
                        );

                    }

                }
            );

        return $sent;
    }

    private function notify(
        Appointment $appointment,
        string $event
    ): int {

        $appointment->refresh();

        $appointment->loadMissing([
            'rider',
            'shop.mechanic',
        ]);

        if (
            !in_array(
                $appointment->status,
                ['pending', 'confirmed'],
                true
            )
        ) {
            return 0;
        }

        if (
            $event === 'confirmation'
            && $appointment->status !== 'confirmed'
        ) {
            return 0;
        }

        $scheduled = CarbonImmutable::parse(
            $appointment->getRawOriginal('scheduled_at'),
            'Asia/Manila'
        );

        if (!$scheduled->isFuture()) {
            return 0;
        }

        if (
            $appointment->status === 'pending'
            && $appointment->created_at
            && $appointment->created_at->lte(
                now()->subHours(24)
            )
        ) {
            return 0;
        }

        $recipients = collect([

            $appointment->rider,

            $appointment->shop?->mechanic,

        ])->filter()->unique('id');

        $sent = 0;

        foreach ($recipients as $recipient) {

            if (
                !filter_var(
                    $recipient->email,
                    FILTER_VALIDATE_EMAIL
                )
            ) {
                continue;
            }

            $key = [

                'appointment_id' => $appointment->id,

                'recipient_id' => $recipient->id,

                'event_key' => $event,

            ];

            $alreadySent = DB::table(
                'appointment_email_deliveries'
            )->where($key)->exists();

            if ($alreadySent) {
                continue;
            }

            $confirmed = $appointment->status === 'confirmed';

            $shopName = $appointment->shop?->shop_name
                ?? 'Mechanic Shop';

            $services = implode(
                ', ',
                array_map(
                    fn ($service) => ShopServiceCatalog::label($service),
                    ShopServiceCatalog::normalize(
                        $appointment->services ?? []
                    )
                )
            );

            $subject = match (true) {

                $event === 'confirmation' =>
                    'FixMoto - Appointment Confirmed',

                $confirmed =>
                    'FixMoto - Appointment Reminder Today',

                $recipient->role === 'mechanic' =>
                    'FixMoto - Appointment Validation Required',

                default =>
                    'FixMoto - Pending Appointment Reminder',

            };

            $message = [
                'Hello ' . $recipient->name . ',',
                '',
                $subject,
                '',
                'Reference: ' . $appointment->reference,
                'Mechanic Shop: ' . $shopName,
                'Service: ' . $services,
                'Date: ' . $scheduled->format('F d, Y'),
                'Time: ' . $scheduled->format('h:i A') . ' PHT',
                'Status: ' . $appointment->statusLabel(),
                '',
            ];

            if ($confirmed) {

                $message[] = $recipient->role === 'mechanic'

                    ? 'Please ensure that the assigned mechanic is ready for the confirmed appointment.'

                    : 'Your appointment is confirmed. Please arrive at the mechanic shop at your scheduled time.';

            } elseif ($recipient->role === 'mechanic') {

                $message[] = 'Please validate the appointment and assigned mechanic availability in FixMoto.';

                $message[] = 'Pending appointments expire after 24 hours or when the scheduled time passes.';

            } else {

                $message[] = 'Your appointment is still awaiting mechanic shop confirmation.';

                $message[] = 'Please check FixMoto for the latest appointment status.';

            }

            $message[] = '';
            $message[] = 'Thank you for using FixMoto.';
            $message[] = 'This is an automated notification.';

            try {

                Mail::raw(
                    implode("\n", $message),
                    function ($mail) use ($recipient, $subject) {

                        $mail->to($recipient->email)
                            ->subject($subject);

                    }
                );

                DB::table(
                    'appointment_email_deliveries'
                )->insertOrIgnore(
                    array_merge(
                        $key,
                        ['sent_at' => now()]
                    )
                );

                $sent++;

            } catch (\Throwable $exception) {

                report($exception);

                // Failed emails may be retried
                // during the next scheduler run.

            }

        }

        return $sent;
    }
}