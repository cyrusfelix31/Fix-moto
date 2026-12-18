<?php

use App\Models\Appointment;
use App\Services\AutomaticDispatchService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| DEFAULT LARAVEL COMMAND
|--------------------------------------------------------------------------
*/

Artisan::command('inspire', function () {

    $this->comment(Inspiring::quote());

})->purpose('Display an inspiring quote');


/*
|--------------------------------------------------------------------------
| AUTOMATIC DISPATCH SCHEDULER
|--------------------------------------------------------------------------
*/

Schedule::call(function () {

    app(AutomaticDispatchService::class)->process();

})
    ->name('fixmoto-automatic-dispatch')
    ->everyFiveSeconds()
    ->withoutOverlapping();


/*
|--------------------------------------------------------------------------
| MANUAL AUTOMATIC DISPATCH CHECK
|--------------------------------------------------------------------------
*/

Artisan::command('fixmoto:dispatch-check', function () {

    $this->info('Checking pending rider requests...');

    try {

        $dispatched = app(
            AutomaticDispatchService::class
        )->process();

        if ($dispatched > 0) {

            $this->info(
                $dispatched .
                ' rider request(s) successfully dispatched.'
            );

        } else {

            $this->info(
                'No new qualified dispatch offers.'
            );

        }

        return 0;

    } catch (\Throwable $exception) {

        report($exception);

        $this->error(
            'Automatic dispatch failed: '
            . $exception->getMessage()
        );

        return 1;

    }

})->purpose('Check waiting FixMoto rider requests');


/*
|--------------------------------------------------------------------------
| APPOINTMENT EXPIRATION COMMAND
|--------------------------------------------------------------------------
*/

Artisan::command('fixmoto:appointments-expire', function () {

    /*
    |--------------------------------------------------------------------------
    | CHECK DATABASE TABLE
    |--------------------------------------------------------------------------
    */

    if (!Schema::hasTable('appointments')) {

        $this->warn(
            'Appointments table does not exist.'
        );

        $this->warn(
            'Please run the appointment database migration.'
        );

        return 1;

    }

    try {

        $now = now('Asia/Manila');

        /*
        |--------------------------------------------------------------------------
        | EXPIRE PENDING APPOINTMENTS
        |--------------------------------------------------------------------------
        */

        $expired = Appointment::query()

            // FM_APPOINTMENT_24_HOUR_EXPIRATION

            ->where('status', 'pending')

            ->where(function ($query) use ($now) {

                $query->where(
                    'created_at',
                    '<=',
                    now()->subHours(24)
                )

                ->orWhere(
                    'scheduled_at',
                    '<=',
                    $now->format('Y-m-d H:i:s')
                );

            })

            ->update([

                'status' => 'expired',

                'reason' =>
                    'The 24-hour confirmation deadline or appointment time has passed.',

                'updated_at' => now(),

            ]);

        /*
        |--------------------------------------------------------------------------
        | MARK MISSED APPOINTMENTS AS NO SHOW
        |--------------------------------------------------------------------------
        */

        $noShows = Appointment::query()

            ->where('status', 'confirmed')

            ->where(
                'scheduled_at',
                '<=',
                $now->copy()
                    ->subHour()
                    ->format('Y-m-d H:i:s')
            )

            ->update([

                'status' => 'no_show',

                'reason' =>
                    'Check-in was not recorded within the one-hour grace period.',

                'updated_at' => now(),

            ]);

        /*
        |--------------------------------------------------------------------------
        | DISPLAY RESULTS
        |--------------------------------------------------------------------------
        */

        $this->info(
            "Expired appointments: {$expired}"
        );

        $this->info(
            "No-show appointments: {$noShows}"
        );

        return 0;

    } catch (\Throwable $exception) {

        report($exception);

        $this->error(
            'Appointment expiration failed: '
            . $exception->getMessage()
        );

        return 1;

    }

})->purpose('Check expired and missed appointments');


/*
|--------------------------------------------------------------------------
| APPOINTMENT SCHEDULER
|--------------------------------------------------------------------------
*/

Schedule::command('fixmoto:appointments-expire')

    ->everyMinute()

    ->withoutOverlapping()

    ->when(function () {

        return Schema::hasTable('appointments');

    });


/*
|--------------------------------------------------------------------------
| FM_APPOINTMENT_NOTIFICATION_SCHEDULER
|--------------------------------------------------------------------------
*/

\Illuminate\Support\Facades\Artisan::command(
    'fixmoto:appointments-notify',
    function () {

        if (
            !\Illuminate\Support\Facades\Schema::hasTable(
                'appointment_email_deliveries'
            )
        ) {

            $this->error(
                'Run the appointment email delivery migration first.'
            );

            return 1;

        }

        $lock = \Illuminate\Support\Facades\Cache::lock(
            'fixmoto-appointment-email-processing',
            600
        );

        if (!$lock->get()) {
            $this->info('Notification processing already running.');
            return 0;
        }

        try {

            $sent = app(
                \App\Services\AppointmentNotificationService::class
            )->process();

            $this->info(
                "Appointment emails submitted: {$sent}"
            );

            return 0;

        } finally {

            $lock->release();

        }

    }
)->purpose(
    'Send appointment confirmations and daily reminders'
);

\Illuminate\Support\Facades\Schedule::command(
    'fixmoto:appointments-notify'
)

    ->everyMinute()

    ->timezone('Asia/Manila')

    ->withoutOverlapping(10);
