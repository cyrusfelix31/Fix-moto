<?php

namespace App\Services;

use App\Models\DispatchAttempt;
use App\Models\DispatchSetting;
use App\Models\MechanicProfile;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\DB;

class AutomaticDispatchService
{
    /*
    |--------------------------------------------------------------------------
    | PROCESS WAITING RIDER REQUESTS
    |--------------------------------------------------------------------------
    */

    public function process(): int
    {
        $dispatched = 0;

        $requestIds = ServiceRequest::query()
            ->whereIn('dispatch_status', [
                'pending',
                'offered',
                'no_mechanics'
            ])
            ->where('service_status', 'pending')
            ->whereNull('mechanic_id')
            ->whereNull('mechanic_shop_member_id')
            ->where(function ($query) {
                $query->whereIn('dispatch_status', [
                    'pending',
                    'offered'
                ])
                ->orWhere('expires_at', '>', now());
            })
            ->orderBy('created_at')
            ->orderBy('id')
            ->pluck('id');

        foreach ($requestIds as $requestId) {

            if ($this->dispatchRequest((int) $requestId)) {
                $dispatched++;
            }

        }

        return $dispatched;
    }

    /*
    |--------------------------------------------------------------------------
    | AUTOMATIC SEQUENTIAL DISPATCH
    |--------------------------------------------------------------------------
    */

    public function dispatchRequest(int $requestId): bool
    {
        return DB::transaction(function () use (
            $requestId
        ): bool {

            /*
            |--------------------------------------------------------------------------
            | LOCK SERVICE REQUEST
            |--------------------------------------------------------------------------
            */

            $job = ServiceRequest::query()
                ->whereKey($requestId)
                ->lockForUpdate()
                ->first();

            /*
            |--------------------------------------------------------------------------
            | VALIDATE REQUEST STATUS
            |--------------------------------------------------------------------------
            */

            if (
                !$job
                || !in_array(
                    $job->dispatch_status,
                    [
                        'pending',
                        'offered',
                        'no_mechanics'
                    ],
                    true
                )
                || $job->service_status !== 'pending'
                || $job->mechanic_id
                || $job->mechanic_shop_member_id
            ) {
                return false;
            }

            $now = now();

            /*
            |--------------------------------------------------------------------------
            | CHECK OVERALL REQUEST EXPIRATION
            |--------------------------------------------------------------------------
            */

            if (
                !$job->expires_at
                || $job->expires_at->lte($now)
            ) {

                $job->dispatchAttempts()
                    ->where('status', 'offered')
                    ->update([
                        'status' => 'expired'
                    ]);

                $job->update([
                    'dispatch_status' => 'no_mechanics'
                ]);

                return false;
            }

            /*
            |--------------------------------------------------------------------------
            | EXPIRE UNANSWERED OFFERS
            |--------------------------------------------------------------------------
            */

            $job->dispatchAttempts()
                ->where('status', 'offered')
                ->where('expires_at', '<=', $now)
                ->update([
                    'status' => 'expired'
                ]);

            /*
            |--------------------------------------------------------------------------
            | GET REQUESTED SERVICES
            |--------------------------------------------------------------------------
            */

            $services =
                ShopServiceMatcher::requestedServices($job);

            /*
            |--------------------------------------------------------------------------
            | VALIDATE RIDER LOCATION
            |--------------------------------------------------------------------------
            */

            if (
                !$services
                || !is_numeric($job->latitude)
                || !is_numeric($job->longitude)
            ) {

                $job->dispatchAttempts()
                    ->where('status', 'offered')
                    ->update([
                        'status' => 'cancelled'
                    ]);

                $job->update([
                    'dispatch_status' => 'pending'
                ]);

                return false;
            }

            $lat = (float) $job->latitude;

            $lng = (float) $job->longitude;

            /*
            |--------------------------------------------------------------------------
            | READ SAVED ADMIN SETTINGS
            |--------------------------------------------------------------------------
            |
            | These values are retrieved directly from the
            | dispatch_settings database table.
            |
            */

            $radius = DispatchSetting::radius();

            $timeout = DispatchSetting::responseTimeout();

            /*
            |--------------------------------------------------------------------------
            | CHECK MECHANIC SHOP ELIGIBILITY
            |--------------------------------------------------------------------------
            */

            $eligible = static function (
                MechanicProfile $shop
            ) use (
                $lat,
                $lng,
                $radius,
                $services
            ): bool {

                return is_numeric($shop->latitude)

                    && is_numeric($shop->longitude)

                    && $shop->distanceTo(
                        $lat,
                        $lng
                    ) <= $radius

                    && ShopServiceMatcher::isQualified(
                        $shop,
                        $services
                    );

            };

            /*
            |--------------------------------------------------------------------------
            | CHECK EXISTING ACTIVE OFFERS
            |--------------------------------------------------------------------------
            */

            $offers = $job->dispatchAttempts()
                ->where('status', 'offered')
                ->orderBy('distance_km')
                ->orderBy('id')
                ->get();

            $hasValidOffer = false;

            foreach ($offers as $offer) {

                $shop = MechanicProfile::query()
                    ->where(
                        'user_id',
                        $offer->mechanic_id
                    )
                    ->first();

                /*
                 * Keep only one qualified active offer.
                 */

                if (
                    !$hasValidOffer
                    && $shop
                    && $eligible($shop)
                    && $offer->expires_at
                    && $offer->expires_at->gt(now())
                ) {

                    $hasValidOffer = true;

                } else {

                    /*
                     * Cancel invalid or duplicate offers.
                     */

                    $offer->update([

                        'status' =>
                            $offer->expires_at
                            && $offer->expires_at->lte(now())

                                ? 'expired'

                                : 'cancelled',

                    ]);

                }

            }

            /*
            |--------------------------------------------------------------------------
            | WAIT FOR CURRENT SHOP RESPONSE
            |--------------------------------------------------------------------------
            */

            if ($hasValidOffer) {

                if ($job->dispatch_status !== 'offered') {

                    $job->update([
                        'dispatch_status' => 'offered'
                    ]);

                }

                return false;
            }

            /*
            |--------------------------------------------------------------------------
            | EXCLUDE PREVIOUSLY NOTIFIED SHOPS
            |--------------------------------------------------------------------------
            |
            | Shops that already received this request
            | will not receive another offer for it.
            |
            */

            $excluded = $job->dispatchAttempts()
                ->pluck('mechanic_id')
                ->unique()
                ->values();

            /*
            |--------------------------------------------------------------------------
            | FIND NEAREST QUALIFIED MECHANIC SHOP
            |--------------------------------------------------------------------------
            */

            $nearest = MechanicProfile::query()

                ->where('is_verified', true)

                ->where(
                    'verification_status',
                    'fully_verified'
                )

                ->where('is_online', true)

                ->whereNotNull('latitude')

                ->whereNotNull('longitude')

                ->whereNotIn(
                    'user_id',
                    $excluded
                )

                ->whereHas('availableMembers')

                ->get()

                /*
                 * Filter using the administrator's
                 * configured maximum dispatch radius.
                 */

                ->filter($eligible)

                /*
                 * Calculate distance from the rider.
                 */

                ->map(fn ($shop) => [

                    'profile' => $shop,

                    'distance_km' =>
                        $shop->distanceTo(
                            $lat,
                            $lng
                        ),

                ])

                /*
                 * Nearest shop always comes first.
                 */

                ->sort(fn ($a, $b) =>

                    (
                        $a['distance_km']
                        <=>
                        $b['distance_km']
                    )

                    ?:

                    (
                        $a['profile']->user_id
                        <=>
                        $b['profile']->user_id
                    )

                )

                ->first();

            /*
            |--------------------------------------------------------------------------
            | NO QUALIFIED SHOP AVAILABLE
            |--------------------------------------------------------------------------
            */

            if (!$nearest) {
                // Finish early only after every contacted shop has declined.
                // Otherwise, allow a temporarily unavailable shop to come online.
                $attempts = $job->dispatchAttempts()->get();
                if ($attempts->isNotEmpty()
                    && $attempts->every(fn ($attempt) => $attempt->status === 'declined')) {
                    $job->update([
                        'dispatch_status' => 'no_mechanics',
                        'expires_at' => $now,
                    ]);
                    return false;
                }

                if ($job->dispatch_status !== 'pending') {

                    $job->update([
                        'dispatch_status' => 'pending'
                    ]);

                }

                return false;
            }

            /*
            |--------------------------------------------------------------------------
            | APPLY ADMIN RESPONSE TIMEOUT
            |--------------------------------------------------------------------------
            */

            $expires = now()->addSeconds($timeout);

            /*
            |--------------------------------------------------------------------------
            | RESPECT OVERALL REQUEST EXPIRATION
            |--------------------------------------------------------------------------
            */

            if ($expires->gt($job->expires_at)) {

                $expires = $job->expires_at;

            }

            /*
            |--------------------------------------------------------------------------
            | PREVENT DUPLICATE OR EXPIRED OFFERS
            |--------------------------------------------------------------------------
            */

            if (
                $expires->lte(now())

                || $job->dispatchAttempts()
                    ->where('status', 'offered')
                    ->exists()
            ) {

                return false;

            }

            /*
            |--------------------------------------------------------------------------
            | CREATE OFFER FOR THE NEAREST SHOP
            |--------------------------------------------------------------------------
            */

            DispatchAttempt::create([

                'service_request_id' => $job->id,

                'mechanic_id' =>
                    $nearest['profile']->user_id,

                'status' => 'offered',

                'expires_at' => $expires,

                'distance_km' =>
                    $nearest['distance_km'],

                'attempt_number' =>
                    (int) $job->dispatchAttempts()
                        ->max('attempt_number') + 1,

            ]);

            /*
            |--------------------------------------------------------------------------
            | UPDATE SERVICE REQUEST STATUS
            |--------------------------------------------------------------------------
            */

            $job->update([
                'dispatch_status' => 'offered'
            ]);

            return true;

        }, 3);
    }
}