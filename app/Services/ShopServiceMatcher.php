<?php

namespace App\Services;

use App\Models\MechanicProfile;
use App\Models\MechanicShopMember;
use App\Models\ServiceRequest;
use Illuminate\Support\Collection;

class ShopServiceMatcher
{
    public static function requestedServices(
        ServiceRequest $request
    ): array {

        return ShopServiceCatalog::normalize(
            $request->services
                ?: [$request->issue_category]
        );

    }


    public static function shopServices(
        MechanicProfile $profile
    ): array {

        return ShopServiceCatalog::normalize(
            $profile->services ?? []
        );

    }


    public static function memberIsQualified(
        MechanicShopMember $member,
        array $requested
    ): bool {

        if (!$member->is_active) {

            return false;

        }

        return ShopServiceCatalog::supports(

            $member->specializationList(),

            $requested

        );

    }


    public static function qualifiedMembers(
        MechanicProfile $profile,
        array $requested,
        bool $lock = false
    ): Collection {

        $requested = ShopServiceCatalog::normalize(
            $requested
        );

        if (
            empty($requested) ||
            !$profile->is_verified ||
            $profile->verification_status !== 'fully_verified' ||
            !$profile->is_online
        ) {

            return collect();

        }

        if (!ShopServiceCatalog::supports(
            self::shopServices($profile),
            $requested
        )) {

            return collect();

        }

        if (!$profile->hasAvailableMechanic()) {

            return collect();

        }

        $query = $profile->availableMembers()
            ->orderBy('name');

        if ($lock) {

            $query->lockForUpdate();

        }

        return $query->get()

            ->filter(

                fn (MechanicShopMember $member): bool =>

                    self::memberIsQualified(
                        $member,
                        $requested
                    )

            )

            ->values();

    }


    public static function isQualified(
        MechanicProfile $profile,
        array $requested
    ): bool {

        return self::qualifiedMembers(

            $profile,

            $requested

        )->isNotEmpty();

    }


    // RETAIN COMPATIBILITY WITH EXISTING CODE

    public static function selectMechanic(
        MechanicProfile $profile,
        array $requested,
        bool $lock = false
    ): ?MechanicShopMember {

        return self::qualifiedMembers(

            $profile,

            $requested,

            $lock

        )->first();

    }
}