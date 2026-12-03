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
| Check pending rider requests every 5 seconds.
|
| The AutomaticDispatchService handles:
|
| 1. Finding the nearest qualified mechanic shop.
| 2. Sending the request to one shop at a time.
| 3. Checking mechanic shop availability.
| 4. Checking mechanic specialization.
| 5. Expiring unanswered service offers.
| 6. Sending requests to the next nearest shop.
| 7. Checking newly available mechanic shops.
| 8. Checking overall request expiration.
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
| Run this command to manually process waiting service requests:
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