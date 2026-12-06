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

            ->where('status', 'pending')

            ->where(
                'scheduled_at',
                '<=',
                $now->format('Y-m-d H:i:s')
            )

            ->update([

                'status' => 'expired',

                'reason' =>
                    'Appointment time passed before confirmation.',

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
