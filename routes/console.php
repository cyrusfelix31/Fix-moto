<?php

use App\Services\AutomaticDispatchService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// DEFAULT LARAVEL COMMAND

Artisan::command('inspire', function () {

    $this->comment(
        Inspiring::quote()
    );

})->purpose('Display an inspiring quote');


// AUTOMATIC DISPATCH SCHEDULER

Schedule::call(function () {

    app(AutomaticDispatchService::class)
        ->process();

})

->name('fixmoto-automatic-dispatch')

->everyFiveSeconds()

->withoutOverlapping();


// MANUAL DISPATCH TEST COMMAND

Artisan::command('fixmoto:dispatch-check', function () {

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

})->purpose(
    'Check waiting FixMoto rider requests'
);
