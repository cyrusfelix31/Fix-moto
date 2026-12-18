<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MechanicAccountSetupController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\RiderController;
use App\Http\Controllers\ShopProfileController;
use App\Http\Controllers\ShopVerificationController;
use App\Http\Controllers\ServiceProgressController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\EnsureMechanicVerified;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    return auth()->check()
        ? redirect()->route(
            auth()->user()->role . '.dashboard'
        )
        : redirect()->route('login');

})->name('home');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login

    Route::get('/login', [
        AuthController::class,
        'showLogin',
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login',
    ]);


    // Mechanic access

    Route::get('/mechanic/access', [
        AuthController::class,
        'showMechanicAccess',
    ])->name('mechanic.access');

    Route::post('/mechanic/access/code', [
        AuthController::class,
        'requestMechanicAccessCode',
    ])->middleware('throttle:mechanic-access-request')
        ->name('mechanic.access-code.request');

    Route::post('/mechanic/access/verify', [
        AuthController::class,
        'verifyMechanicAccessCode',
    ])->middleware('throttle:mechanic-access-verify')
        ->name('mechanic.access-code.verify');

    Route::post('/mechanic/access/resend', [
        AuthController::class,
        'resendMechanicAccessCode',
    ])->middleware('throttle:mechanic-access-resend')
        ->name('mechanic.access-code.resend');


    // Registration

    Route::get('/register', [
        AuthController::class,
        'showRegister',
    ])->name('register');

    Route::get('/register/email-check', [
        AuthController::class,
        'checkEmail',
    ])->middleware('throttle:registration-email-check')
        ->name('register.email-check');

    Route::post('/register', [
        AuthController::class,
        'register',
    ])->middleware('throttle:registration-submit');


    // Registration OTP

    Route::post('/register/verify-otp', [
        AuthController::class,
        'verifyRegistrationOtp',
    ])->middleware('throttle:registration-otp-verify')
        ->name('register.verify-otp');

    Route::post('/register/resend-otp', [
        AuthController::class,
        'resendRegistrationOtp',
    ])->middleware('throttle:registration-otp-resend')
        ->name('register.resend-otp');

});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [
    AuthController::class,
    'logout',
])->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| MECHANIC PASSWORD SETUP
|--------------------------------------------------------------------------
*/

Route::get('/mechanic/password-setup/{token}', [
    MechanicAccountSetupController::class,
    'show',
])->name('mechanic.password.setup');

Route::post('/mechanic/password-setup', [
    MechanicAccountSetupController::class,
    'store',
])->middleware('throttle:5,1')
    ->name('mechanic.password.setup.store');


/*
|--------------------------------------------------------------------------
| SERVICE REQUEST PROGRESS
|--------------------------------------------------------------------------
*/

Route::get('/service-requests/{serviceRequest}/progress', [
    ServiceProgressController::class,
    'show',
])->middleware([
    'auth',
    'throttle:60,1',
])->name('service-requests.progress');


/*
|--------------------------------------------------------------------------
| MECHANIC LIVE GPS LOCATION
|--------------------------------------------------------------------------
*/

Route::post('/service-requests/{serviceRequest}/location', [
    ServiceProgressController::class,
    'location',
])->middleware([
    'auth',
    'role:mechanic',
    EnsureMechanicVerified::class,
    'throttle:60,1',
])->name('service-requests.location');


/*
|--------------------------------------------------------------------------
| LOCATION SEARCH AND GPS
|--------------------------------------------------------------------------
*/

Route::middleware('throttle:registration-location')
    ->group(function () {

        Route::get('/locations/search', [
            LocationController::class,
            'search',
        ])->name('locations.search');

        Route::get('/locations/reverse', [
            LocationController::class,
            'reverse',
        ])->name('locations.reverse');

    });


/*
|--------------------------------------------------------------------------
| MECHANIC VERIFICATION AND ACCOUNT SETUP
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:mechanic',
])
    ->prefix('mechanic')
    ->name('mechanic.')
    ->group(function () {

        // Password setup notice

        Route::get('/password-setup-required', [
            MechanicAccountSetupController::class,
            'notice',
        ])->name('password.setup.notice');


        // Resend password setup email

        Route::post('/password-setup-required/resend', [
            MechanicAccountSetupController::class,
            'resend',
        ])->middleware('throttle:3,1')
            ->name('password.setup.resend');


        // Profile photo setup

        Route::get('/profile-setup', [
            MechanicAccountSetupController::class,
            'photoSetup',
        ])->name('profile.setup');

        Route::post('/profile-setup', [
            MechanicAccountSetupController::class,
            'savePhotoSetup',
        ])->middleware('throttle:5,1')
            ->name('profile.setup.save');


        // Verification status

        Route::get('/verification-status', [
            ShopVerificationController::class,
            'status',
        ])->name('verification.status');


        // Resubmit rejected documents

        Route::post('/verification-resubmit', [
            ShopVerificationController::class,
            'resubmit',
        ])->middleware('throttle:5,1')
            ->name('verification.resubmit');

    });


/*
|--------------------------------------------------------------------------
| RIDER ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:rider',
])
    ->prefix('rider')
    ->name('rider.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | RIDER DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [
            RiderController::class,
            'dashboard',
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | VEHICLE MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/vehicles', [
            RiderController::class,
            'vehicles',
        ])->name('vehicles.index');

        Route::post('/vehicles', [
            RiderController::class,
            'storeVehicle',
        ])->name('vehicles.store');

        // FM_VEHICLE_ARCHIVE_ROUTES

        Route::get('/vehicles/archived', [
            \App\Http\Controllers\VehicleArchiveController::class,
            'index',
        ])->name('vehicles.archived');

        Route::patch('/vehicles/{vehicle}/archive', [
            \App\Http\Controllers\VehicleArchiveController::class,
            'update',
        ])->whereNumber('vehicle')
          ->name('vehicles.archive.update');



        // VEHICLE SERVICE HISTORY

        Route::get('/vehicles/{vehicle}/history', [
            \App\Http\Controllers\VehicleHistoryController::class,
            'show',
        ])->whereNumber('vehicle')
          ->name('vehicles.history');




        /*
        |--------------------------------------------------------------------------
        | RIDER HISTORY
        |--------------------------------------------------------------------------
        */

        Route::get('/history', [
            RiderController::class,
            'history',
        ])->name('history');


        /*
        |--------------------------------------------------------------------------
        | RIDER REPORTS
        |--------------------------------------------------------------------------
        */

        Route::get('/reports', [
            ReportController::class,
            'index',
        ])->name('reports');


        /*
        |--------------------------------------------------------------------------
        | REQUEST ROADSIDE ASSISTANCE
        |--------------------------------------------------------------------------
        */

        Route::get('/request-help', [
            RiderController::class,
            'requestHelp',
        ])->name('request-help');


        /*
        |--------------------------------------------------------------------------
        | CREATE SERVICE REQUEST
        |--------------------------------------------------------------------------
        */

        Route::post('/requests', [
            RiderController::class,
            'storeRequest',
        ])->name('requests.store');


        /*
        |--------------------------------------------------------------------------
        | VIEW SERVICE REQUEST
        |--------------------------------------------------------------------------
        */

        Route::get('/requests/{serviceRequest}', [
            RiderController::class,
            'showRequest',
        ])->name('requests.show');


        /*
        |--------------------------------------------------------------------------
        | RIDER SERVICE STATUS CONFIRMATION
        |--------------------------------------------------------------------------
        */

        Route::post('/requests/{serviceRequest}/status', [
            RiderController::class,
            'updateStatus',
        ])->name('requests.status');


        /*
        |--------------------------------------------------------------------------
        | RIDER APPOINTMENTS - NEW FEATURE
        |--------------------------------------------------------------------------
        |
        | View appointments
        | Book new appointments
        | Select preferred mechanic shop
        | Check qualified shops and available schedules
        | Submit appointment requests
        | Cancel appointments
        | Confirm completed repairs
        |
        */

        // View all rider appointments

        Route::get('/appointments', [
            AppointmentController::class,
            'index',
        ])->name('appointments');


        // Create new appointment

        Route::get('/appointments/create', [
            AppointmentController::class,
            'create',
        ])->name('appointments.create');


        // Get qualified shops and available time slots

        Route::get('/appointments/options', [
            AppointmentController::class,
            'options',
        ])->name('appointments.options');


        // Submit new appointment

        Route::post('/appointments', [
            AppointmentController::class,
            'store',
        ])->name('appointments.store');


        // Update appointment status

        Route::patch('/appointments/{appointment}', [
            AppointmentController::class,
            'update',
        ])->name('appointments.update');

    });


/*
|--------------------------------------------------------------------------
| VERIFIED MECHANIC SHOP ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:mechanic',
    EnsureMechanicVerified::class,
])
    ->prefix('mechanic')
    ->name('mechanic.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | MECHANIC DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [
            MechanicController::class,
            'dashboard',
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | SHOP REQUESTS
        |--------------------------------------------------------------------------
        */

        Route::get('/shop-requests', [
            MechanicController::class,
            'shopRequests',
        ])->name('shop-requests');

        Route::post('/team/{member}/confirm-return', [
            MechanicController::class,
            'confirmReturnToShop',
        ])->name('team.confirm-return');



        Route::get('/live-dispatch', [
            MechanicController::class,
            'liveDispatch'
        ])->name('live-dispatch');

        Route::get('/live-dispatch/data', [
            MechanicController::class,
            'liveDispatchData'
        ])->middleware('throttle:60,1')
          ->name('live-dispatch.data');



        /*
        |--------------------------------------------------------------------------
        | MECHANIC APPOINTMENT REQUESTS - NEW FEATURE
        |--------------------------------------------------------------------------
        |
        | Manage incoming appointment requests
        | Accept or decline appointments
        | Assign qualified mechanic
        | Update appointment repair progress
        | Manage appointment schedule
        |
        */

        // View appointment requests

        Route::get('/appointments', [
            AppointmentController::class,
            'index',
        ])->name('appointments');


        // Accept, decline or update appointment

        Route::patch('/appointments/{appointment}', [
            AppointmentController::class,
            'update',
        ])->name('appointments.update');


        // Update appointment availability and schedule

        Route::post('/appointment-settings', [
            AppointmentController::class,
            'settings',
        ])->name('appointments.settings');


        /*
        |--------------------------------------------------------------------------
        | MECHANIC TEAM
        |--------------------------------------------------------------------------
        */

        Route::get('/team', [
            MechanicController::class,
            'team',
        ])->name('team');


        /*
        |--------------------------------------------------------------------------
        | SHOP PROFILE
        |--------------------------------------------------------------------------
        */

        Route::get('/shop-profile', [
            ShopProfileController::class,
            'index',
        ])->name('shop-profile');


        /*
        |--------------------------------------------------------------------------
        | MECHANIC SERVICE REPORTS
        |--------------------------------------------------------------------------
        |
        | Includes:
        | - Printable mechanic reports
        | - Previous service transactions
        | - Barangay and city information
        | - Vehicle information
        | - Mechanic specialization
        | - Date range filtering
        | - Accommodation filtering
        | - Mechanic response time
        | - Mechanic arrival waiting time
        |
        */

        Route::get('/reports', [
            ReportController::class,
            'index',
        ])->name('reports');


        /*
        |--------------------------------------------------------------------------
        | MECHANIC SHOP AVAILABILITY
        |--------------------------------------------------------------------------
        */

        Route::post('/availability', [
            MechanicController::class,
            'toggleAvailability',
        ])->name('availability');


        /*
        |--------------------------------------------------------------------------
        | UPDATE SHOP PROFILE
        |--------------------------------------------------------------------------
        */

        Route::post('/shop-profile', [
            MechanicController::class,
            'updateShopProfile',
        ])->name('shop-profile.update');


        /*
        |--------------------------------------------------------------------------
        | UPDATE SHOP OWNER PROFILE
        |--------------------------------------------------------------------------
        */

        Route::post('/shop-profile/owner', [
            MechanicController::class,
            'updateOwnerProfile',
        ])->name('shop-profile.owner.update');


        /*
        |--------------------------------------------------------------------------
        | UPDATE PROFILE PHOTO
        |--------------------------------------------------------------------------
        */

        Route::post('/shop-profile/photo', [
            MechanicController::class,
            'updateProfilePhoto',
        ])->name('shop-profile.photo');


        /*
        |--------------------------------------------------------------------------
        | SHOP OWNER PHOTO
        |--------------------------------------------------------------------------
        */

        Route::get('/shop-profile/owner/photo', [
            ShopProfileController::class,
            'ownerPhoto',
        ])->name('shop-profile.owner.photo');


        /*
        |--------------------------------------------------------------------------
        | SHOP OWNER DETAILS
        |--------------------------------------------------------------------------
        */

        Route::post('/shop-profile/owner/details', [
            ShopProfileController::class,
            'updateOwner',
        ])->name('shop-profile.owner.details.update');


        /*
        |--------------------------------------------------------------------------
        | SHOP MEMBER MANAGEMENT
        |--------------------------------------------------------------------------
        */

        Route::post('/shop-profile/members', [
            ShopProfileController::class,
            'storeMember',
        ])->name('shop-profile.members.store');

        Route::post('/shop-profile/members/{member}', [
            ShopProfileController::class,
            'updateMember',
        ])->name('shop-profile.members.update');

        Route::get('/shop-profile/members/{member}/photo', [
            ShopProfileController::class,
            'memberPhoto',
        ])->name('shop-profile.members.photo');


        /*
        |--------------------------------------------------------------------------
        | SHOP PROFILE DETAILS
        |--------------------------------------------------------------------------
        */

        Route::get('/shop-profile/details', [
            ShopProfileController::class,
            'index',
        ])->name('shop-profile.details');

        Route::post('/shop-profile/details', [
            ShopProfileController::class,
            'update',
        ])->name('shop-profile.details.update');


        /*
        |--------------------------------------------------------------------------
        | MECHANIC TEAM MANAGEMENT
        |--------------------------------------------------------------------------
        */

        // Add mechanic member

        Route::post('/team', [
            MechanicController::class,
            'storeTeamMember',
        ])->name('team.store');


        // Activate or deactivate mechanic

        Route::post('/team/{member}/toggle', [
            MechanicController::class,
            'toggleTeamMember',
        ])->name('team.toggle');


        // Update mechanic member

        Route::put('/team/{member}', [
            MechanicController::class,
            'updateTeamMember',
        ])->name('team.update');


        // Remove mechanic member

        Route::delete('/team/{member}', [
            MechanicController::class,
            'removeTeamMember',
        ])->name('team.destroy');


        /*
        |--------------------------------------------------------------------------
        | SHOP SERVICES
        |--------------------------------------------------------------------------
        */

        // Add shop service

        Route::post('/shop-services', [
            MechanicController::class,
            'storeShopService',
        ])->name('shop-services.store');


        // Update shop service

        Route::put('/shop-services/{service}', [
            MechanicController::class,
            'updateShopService',
        ])->name('shop-services.update');


        // Enable or disable shop service

        Route::post('/shop-services/{service}/toggle', [
            MechanicController::class,
            'toggleShopService',
        ])->name('shop-services.toggle');


        // Remove shop service

        Route::delete('/shop-services/{service}', [
            MechanicController::class,
            'removeShopService',
        ])->name('shop-services.destroy');


        /*
        |--------------------------------------------------------------------------
        | ACCEPT OR DECLINE SERVICE REQUEST
        |--------------------------------------------------------------------------
        */

        Route::post('/offers/{attempt}/accept', [
            MechanicController::class,
            'acceptOffer',
        ])->name('offers.accept');

        Route::post('/offers/{attempt}/decline', [
            MechanicController::class,
            'declineOffer',
        ])->name('offers.decline');


        /*
        |--------------------------------------------------------------------------
        | ASSIGN QUALIFIED MECHANIC
        |--------------------------------------------------------------------------
        */

        Route::post('/requests/{serviceRequest}/assign', [
            MechanicController::class,
            'assignMechanic',
        ])->name('requests.assign');


        /*
        |--------------------------------------------------------------------------
        | UPDATE SERVICE REQUEST STATUS
        |--------------------------------------------------------------------------
        */

        Route::post('/requests/{serviceRequest}/status', [
            MechanicController::class,
            'updateStatus',
        ])->name('requests.status');

    });


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'role:admin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ADMIN NOTIFICATIONS
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/notifications/{notification}',

            function (
                \Illuminate\Http\Request $request,
                string $notification
            ) {

                $record = $request->user()
                    ->notifications()
                    ->whereKey($notification)
                    ->firstOrFail();

                $record->markAsRead();

                $target = $record->data['url']
                    ?? route('admin.verification');

                return redirect()->to($target);

            }

        )->name('notifications.open');


        /*
        |--------------------------------------------------------------------------
        | ADMIN DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [
            AdminController::class,
            'dashboard',
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | GEOGRAPHICAL DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard/geography', [
            AdminController::class,
            'dashboardGeography',
        ])->name('dashboard.geography');


        /*
        |--------------------------------------------------------------------------
        | LIVE DISPATCH MONITORING
        |--------------------------------------------------------------------------
        */

        Route::get('/live-dispatch', [
            AdminController::class,
            'liveDispatch',
        ])->name('live-dispatch');

        Route::get('/live-dispatch/data', [
            AdminController::class,
            'liveDispatchData'
        ])->middleware('throttle:60,1')
          ->name('live-dispatch.data');



        /*
        |--------------------------------------------------------------------------
        | USERS AND MECHANIC SHOPS
        |--------------------------------------------------------------------------
        */

        Route::get('/users-mechanics', [
            AdminController::class,
            'usersMechanics',
        ])->name('users-mechanics');

        
// ADMIN SERVICES
        Route::get('/services', [
            \App\Http\Controllers\AdminServiceController::class,
            'index',
        ])->name('services');



        /*
        |--------------------------------------------------------------------------
        | ADMIN APPOINTMENT MONITORING - NEW FEATURE
        |--------------------------------------------------------------------------
        |
        | View all appointment transactions
        | Monitor appointment statuses
        | Search appointment records
        | Filter appointments
        | Print appointment reports
        |
        */

        Route::get('/appointments', [
            AppointmentController::class,
            'index',
        ])->name('appointments');


        /*
        |--------------------------------------------------------------------------
        | SYSTEM MONITORING
        |--------------------------------------------------------------------------
        */

        Route::get('/monitoring', [
            AdminController::class,
            'monitoring',
        ])->name('monitoring');


        /*
        |--------------------------------------------------------------------------
        | AUDIT TRAIL
        |--------------------------------------------------------------------------
        */

        Route::get('/audit-trail', [
            AdminController::class,
            'auditTrail',
        ])->name('audit-trail');


        /*
        |--------------------------------------------------------------------------
        | ADMIN REPORTS
        |--------------------------------------------------------------------------
        |
        | Includes:
        | - Rider service reports
        | - Mechanic service reports
        | - Printable reports
        | - Barangay
        | - City
        | - Vehicle
        | - Specialization
        | - Date filtering
        | - Accommodation filtering
        | - Mechanic waiting time
        |
        */

        Route::get('/reports', [
            ReportController::class,
            'index',
        ])->name('reports');


        /*
        |--------------------------------------------------------------------------
        | SYSTEM SETTINGS
        |--------------------------------------------------------------------------
        */

        Route::get('/settings', [
            AdminController::class,
            'settings',
        ])->name('settings');

        Route::post('/settings', [
            AdminController::class,
            'updateSettings',
        ])->name('settings.update');


        /*
        |--------------------------------------------------------------------------
        | SYSTEM STATUS
        |--------------------------------------------------------------------------
        */

        Route::post('/system-status', [
            AdminController::class,
            'updateSystemStatus',
        ])->name('system-status.update');


        /*
        |--------------------------------------------------------------------------
        | SUSPEND OR REACTIVATE USER
        |--------------------------------------------------------------------------
        */

        Route::post('/users/{user}/suspend', [
            AdminController::class,
            'toggleSuspension',
        ])->name('users.suspend');


        /*
        |--------------------------------------------------------------------------
        | MECHANIC VERIFICATION MANAGEMENT
        |--------------------------------------------------------------------------
        */

        // View verification applications

        Route::get('/verification', [
            ShopVerificationController::class,
            'index',
        ])->name('verification');


        // View individual mechanic application

        Route::get('/verification/{user}', [
            ShopVerificationController::class,
            'show',
        ])->name('verification.show');


        /*
        |--------------------------------------------------------------------------
        | VIEW VERIFICATION DOCUMENT
        |--------------------------------------------------------------------------
        */

        Route::get('/documents/{document}', [
            ShopVerificationController::class,
            'viewDocument',
        ])->name('documents.view');


        /*
        |--------------------------------------------------------------------------
        | APPROVE OR REJECT INDIVIDUAL DOCUMENT
        |--------------------------------------------------------------------------
        */

        Route::post('/documents/{document}/review', [
            ShopVerificationController::class,
            'reviewDocument',
        ])->name('documents.review');


        /*
        |--------------------------------------------------------------------------
        | FINAL MECHANIC VERIFICATION
        |--------------------------------------------------------------------------
        */

        Route::post('/mechanics/{user}/verify', [
            ShopVerificationController::class,
            'decide',
        ])->name('mechanics.verify');

    });


// FM_SERVICE_INVOICE_ROUTES

foreach (['rider', 'mechanic'] as $invoiceRole) {

    \Illuminate\Support\Facades\Route::middleware([
        'auth',
        'role:' . $invoiceRole,
    ])
        ->prefix($invoiceRole)
        ->name($invoiceRole . '.')
        ->group(function () use ($invoiceRole) {

            \Illuminate\Support\Facades\Route::get(
                '/invoices',
                [\App\Http\Controllers\ServiceInvoiceController::class, 'index']
            )->name('invoices');

            \Illuminate\Support\Facades\Route::get(
                '/invoices/{invoice}',
                [\App\Http\Controllers\ServiceInvoiceController::class, 'show']
            )->whereNumber('invoice')
             ->name('invoices.show');

            if ($invoiceRole === 'mechanic') {

                \Illuminate\Support\Facades\Route::post(
                    '/invoices',
                    [\App\Http\Controllers\ServiceInvoiceController::class, 'store']
                )->middleware(
                    \App\Http\Middleware\EnsureMechanicVerified::class
                )->name('invoices.store');

            }

        });
}
