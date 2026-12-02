<?php

namespace App\Services;

use App\Models\DispatchAttempt;
use App\Models\MechanicProfile;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\DB;

class AutomaticDispatchService
{
    public function process(): int
    {
        $dispatched = 0;

        $requestIds = ServiceRequest::query()
            ->whereIn('dispatch_status', [
                'pending',
                'offered',
                'no_mechanics',
            ])
            ->where('service_status', 'pending')
            ->whereNull('mechanic_id')
            ->whereNull('mechanic_shop_member_id')
            ->where('expires_at', '>', now())
            ->orderBy('created_at')
            ->pluck('id');

        foreach ($requestIds as $requestId) {

            if ($this->dispatchRequest($requestId)) {

                $dispatched++;

            }
        }

        // EXPIRE OLD WAITING REQUESTS

        $expiredIds = ServiceRequest::query()
            ->whereIn('dispatch_status', [
                'pending',
                'offered',
            ])
            ->where('service_status', 'pending')
            ->whereNull('mechanic_id')
            ->where('expires_at', '<=', now())
            ->pluck('id');

        foreach ($expiredIds as $requestId) {

            $this->dispatchRequest($requestId);

        }

        return $dispatched;
    }


    public function dispatchRequest(
        int $requestId
    ): bool {

        return DB::transaction(function () use (
            $requestId
        ): bool {

            $serviceRequest = ServiceRequest::query()
                ->whereKey($requestId)
                ->lockForUpdate()
                ->first();

            if (!$serviceRequest) {

                return false;

            }

            // ONLY PROCESS WAITING REQUESTS

            if (
                !in_array(
                    $serviceRequest->dispatch_status,
                    [
                        'pending',
                        'offered',
                        'no_mechanics',
                    ],
                    true
                )
                || $serviceRequest->service_status !== 'pending'
                || $serviceRequest->mechanic_id
                || $serviceRequest->mechanic_shop_member_id
            ) {

                return false;

            }

            // CHECK REQUEST EXPIRATION

            if (
                !$serviceRequest->expires_at ||
                $serviceRequest->expires_at->lte(now())
            ) {

                $serviceRequest->dispatchAttempts()
                    ->where('status', 'offered')
                    ->update([
                        'status' => 'expired',
                    ]);

                $serviceRequest->update([
                    'dispatch_status' => 'no_mechanics',
                ]);

                return false;

            }

            // EXPIRE OLD OFFERS

            $serviceRequest->dispatchAttempts()
                ->where('status', 'offered')
                ->where('expires_at', '<=', now())
                ->update([
                    'status' => 'expired',
                ]);

            // GET REQUESTED SERVICES

            $requestedServices =
                ShopServiceMatcher::requestedServices(
                    $serviceRequest
                );

            if (empty($requestedServices)) {

                return false;

            }

            // CHECK CURRENT OFFERS

            $currentOffers = $serviceRequest
                ->dispatchAttempts()
                ->where('status', 'offered')
                ->where('expires_at', '>', now())
                ->get();

            $hasValidOffer = false;

            foreach ($currentOffers as $offer) {

                $shop = MechanicProfile::query()
                    ->where(
                        'user_id',
                        $offer->mechanic_id
                    )
                    ->first();

                if (
                    $shop &&
                    !$hasValidOffer &&
                    ShopServiceMatcher::isQualified(
                        $shop,
                        $requestedServices
                    )
                ) {

                    $hasValidOffer = true;

                    continue;

                }

                // SHOP NO LONGER QUALIFIED

                $offer->update([
                    'status' => 'cancelled',
                ]);

            }

            // PREVENT DUPLICATE OFFERS

            if ($hasValidOffer) {

                if (
                    $serviceRequest->dispatch_status
                        !== 'offered'
                ) {

                    $serviceRequest->update([
                        'dispatch_status' => 'offered',
                    ]);

                }

                return false;

            }

            // EXCLUDE DECLINED AND EXPIRED OFFERS

            $excludedShopIds = $serviceRequest
                ->dispatchAttempts()
                ->whereIn('status', [
                    'declined',
                    'expired',
                ])
                ->pluck('mechanic_id');

            $radius = (float) config(
                'fixmoto.dispatch_radius',
                25
            );

            // FIND QUALIFIED SHOPS

            $nearestShop = MechanicProfile::query()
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
                    $excludedShopIds
                )
                ->whereHas('availableMembers')
                ->get()

                ->map(
                    fn (MechanicProfile $profile): array => [

                        'profile' => $profile,

                        'distance_km' =>
                            $profile->distanceTo(
                                (float) $serviceRequest->latitude,
                                (float) $serviceRequest->longitude
                            ),

                    ]
                )

                ->filter(
                    fn (array $shop): bool =>

                        $shop['distance_km'] <= $radius

                        && ShopServiceMatcher::isQualified(
                            $shop['profile'],
                            $requestedServices
                        )
                )

                ->sortBy('distance_km')
                ->first();

            // KEEP WAITING UNTIL A QUALIFIED SHOP IS FOUND

            if (!$nearestShop) {

                if (
                    $serviceRequest->dispatch_status
                        !== 'pending'
                ) {

                    $serviceRequest->update([
                        'dispatch_status' => 'pending',
                    ]);

                }

                return false;

            }

            $profile = $nearestShop['profile'];

            // SET OFFER EXPIRATION

            $offerExpiration = now()->addSeconds(
                (int) config(
                    'fixmoto.response_timeout',
                    1200
                )
            );

            if (
                $offerExpiration->gt(
                    $serviceRequest->expires_at
                )
            ) {

                $offerExpiration =
                    $serviceRequest->expires_at;

            }

            // CREATE OFFER FOR THE SHOP ONLY

            DispatchAttempt::create([

                'service_request_id' =>
                    $serviceRequest->id,

                'mechanic_id' =>
                    $profile->user_id,

                'status' =>
                    'offered',

                'expires_at' =>
                    $offerExpiration,

                'distance_km' =>
                    $nearestShop['distance_km'],

                'attempt_number' =>
                    $serviceRequest
                        ->dispatchAttempts()
                        ->count() + 1,

            ]);

            // WAIT FOR SHOP OWNER'S SELECTION

            $serviceRequest->update([

                'dispatch_status' => 'offered',

            ]);

            return true;

        }, 3);
    }
}