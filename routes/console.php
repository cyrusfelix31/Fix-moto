<?php

use App\Services\AutomaticDispatchService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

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
|
| Automatically check rider requests every 5 seconds.
|
| Features:
|
| 1. Find the nearest qualified mechanic shop.
| 2. Check shop verification.
| 3. Check shop availability.
| 4. Check mechanic specialization.
| 5. Send requests to one qualified shop at a time.
| 6. Expire unanswered dispatch offers.
| 7. Dispatch to the next qualified mechanic shop.
| 8. Recheck pending rider requests.
| 9. Process overall request expiration.
| 10. Prevent overlapping scheduled executions.
|
*/

Schedule::call(function () {

    app(AutomaticDispatchService::class)->process();

})
    ->name('fixmoto-automatic-dispatch')
    ->everyFiveSeconds()
    ->withoutOverlapping();


/*
|--------------------------------------------------------------------------
| MANUAL DISPATCH CHECK COMMAND
|--------------------------------------------------------------------------
|
| Run:
|
| php artisan fixmoto:dispatch-check
|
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