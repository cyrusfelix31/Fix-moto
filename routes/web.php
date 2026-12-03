<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MechanicAccountSetupController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MechanicController;
use App\Http\Controllers\RiderController;
use App\Http\Controllers\ShopProfileController;
use App\Http\Controllers\ShopVerificationController;
use App\Http\Controllers\ServiceProgressController;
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
            auth()->user()->role.'.dashboard'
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

    // Registration page

    Route::get('/register', [
        AuthController::class,
        'showRegister',
    ])->name('register');

    // Email availability checking

    Route::get('/register/email-check', [
        AuthController::class,
        'checkEmail',
    ])->middleware('throttle:registration-email-check')
      ->name('register.email-check');

    // Create account

    Route::post('/register', [
        AuthController::class,
        'register',
    ])->middleware('throttle:registration-submit');

    // Verify registration OTP

    Route::post('/register/verify-otp', [
        AuthController::class,
        'verifyRegistrationOtp',
    ])->middleware('throttle:registration-otp-verify')
      ->name('register.verify-otp');

    // Resend registration OTP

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
|
| Receives the current GPS location from the assigned mechanic.
| Used by the rider Dispatch Status to display the mechanic's
| location, road distance, and estimated travel time.
|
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
| MECHANIC VERIFICATION STATUS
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

        // Optional profile photo setup

        Route::get('/profile-setup', [
            MechanicAccountSetupController::class,
            'photoSetup',
        ])->name('profile.setup');

        Route::post('/profile-setup', [
            MechanicAccountSetupController::class,
            'savePhotoSetup',
        ])->middleware('throttle:5,1')
          ->name('profile.setup.save');

        // View verification status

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


        /*
        |--------------------------------------------------------------------------
        | SERVICE HISTORY
        |--------------------------------------------------------------------------
        */

        Route::get('/history', [
            RiderController::class,
            'history',
        ])->name('history');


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
        | VIEW SERVICE REQUEST AND DISPATCH STATUS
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

    });


/*
|--------------------------------------------------------------------------
| VERIFIED MECHANIC ROUTES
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
        | SHOP AVAILABILITY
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
        | OWNER PROFILE
        |--------------------------------------------------------------------------
        */

        Route::post('/shop-profile/owner', [
            MechanicController::class,
            'updateOwnerProfile',
        ])->name('shop-profile.owner.update');


        /*
        |--------------------------------------------------------------------------
        | PROFILE PHOTO
        |--------------------------------------------------------------------------
        */

        Route::post('/shop-profile/photo', [
            MechanicController::class,
            'updateProfilePhoto',
        ])->name('shop-profile.photo');


        /*
        |--------------------------------------------------------------------------
        | SECURE OWNER PROFILE PICTURE
        |--------------------------------------------------------------------------
        */

        Route::get('/shop-profile/owner/photo', [
            ShopProfileController::class,
            'ownerPhoto',
        ])->name('shop-profile.owner.photo');


        /*
        |--------------------------------------------------------------------------
        | UPDATE OWNER DETAILS
        |--------------------------------------------------------------------------
        */

        Route::post('/shop-profile/owner/details', [
            ShopProfileController::class,
            'updateOwner',
        ])->name('shop-profile.owner.details.update');


        /*
        |--------------------------------------------------------------------------
        | SHOP MEMBERS
        |--------------------------------------------------------------------------
        */

        // Add mechanic

        Route::post('/shop-profile/members', [
            ShopProfileController::class,
            'storeMember',
        ])->name('shop-profile.members.store');

        // Update mechanic

        Route::post('/shop-profile/members/{member}', [
            ShopProfileController::class,
            'updateMember',
        ])->name('shop-profile.members.update');

        // Secure mechanic profile picture

        Route::get('/shop-profile/members/{member}/photo', [
            ShopProfileController::class,
            'memberPhoto',
        ])->name('shop-profile.members.photo');


        /*
        |--------------------------------------------------------------------------
        | SHOP DETAILS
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
        | TEAM MANAGEMENT
        |--------------------------------------------------------------------------
        */

        // Register mechanic

        Route::post('/team', [
            MechanicController::class,
            'storeTeamMember',
        ])->name('team.store');

        // Activate or deactivate mechanic

        Route::post('/team/{member}/toggle', [
            MechanicController::class,
            'toggleTeamMember',
        ])->name('team.toggle');

        // Update mechanic information

        Route::put('/team/{member}', [
            MechanicController::class,
            'updateTeamMember',
        ])->name('team.update');

        // Remove mechanic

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

        // Accept rider request

        Route::post('/offers/{attempt}/accept', [
            MechanicController::class,
            'acceptOffer',
        ])->name('offers.accept');

        // Decline rider request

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
        | SERVICE REQUEST STATUS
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


        /*
        |--------------------------------------------------------------------------
        | USERS AND MECHANIC SHOPS
        |--------------------------------------------------------------------------
        */

        Route::get('/users-mechanics', [
            AdminController::class,
            'usersMechanics',
        ])->name('users-mechanics');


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