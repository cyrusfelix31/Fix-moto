<?php

namespace App\Services;

use App\Models\MechanicProfile;
use App\Models\MechanicShopMember;
use App\Models\ServiceRequest;
use Illuminate\Support\Collection;

class ShopServiceMatcher
{
    /*
    |--------------------------------------------------------------------------
    | GET RIDER REQUESTED SERVICES
    |--------------------------------------------------------------------------
    */

    public static function requestedServices(
        ServiceRequest $request
    ): array {

        return ShopServiceCatalog::normalize(

            $request->services

                ?: [$request->issue_category]

        );

    }


    /*
    |--------------------------------------------------------------------------
    | GET REGISTERED SHOP SERVICES
    |--------------------------------------------------------------------------
    */

    public static function shopServices(
        MechanicProfile $profile
    ): array {

        return ShopServiceCatalog::normalize(

            $profile->services ?? []

        );

    }


    /*
    |--------------------------------------------------------------------------
    | CHECK INDIVIDUAL MECHANIC SPECIALIZATION
    |--------------------------------------------------------------------------
    */

    public static function memberIsQualified(

        MechanicShopMember $member,

        array $requested

    ): bool {

        if (!$member->is_active) {

            return false;

        }


        $requested = ShopServiceCatalog::normalize(
            $requested
        );


        if (empty($requested)) {

            return false;

        }


        $specializations = ShopServiceCatalog::normalize(

            $member->specializationList()

        );


        return ShopServiceCatalog::supports(

            $specializations,

            $requested

        );

    }


    /*
    |--------------------------------------------------------------------------
    | GET ALL QUALIFIED AND AVAILABLE MECHANICS
    |--------------------------------------------------------------------------
    */

    public static function qualifiedMembers(

        MechanicProfile $profile,

        array $requested,

        bool $lock = false

    ): Collection {

        $requested = ShopServiceCatalog::normalize(
            $requested
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDATE SHOP ELIGIBILITY
        |--------------------------------------------------------------------------
        */

        if (

            empty($requested)

            || !$profile->is_verified

            || $profile->verification_status
                !== 'fully_verified'

            || !$profile->is_online

        ) {

            return collect();

        }


        /*
        |--------------------------------------------------------------------------
        | VALIDATE REGISTERED SHOP SERVICES
        |--------------------------------------------------------------------------
        */

        if (

            !ShopServiceCatalog::supports(

                self::shopServices($profile),

                $requested

            )

        ) {

            return collect();

        }


        /*
        |--------------------------------------------------------------------------
        | FIND AVAILABLE MECHANICS
        |--------------------------------------------------------------------------
        */

        $query = $profile

            ->availableMembers()

            ->orderBy('name');


        if ($lock) {

            $query->lockForUpdate();

        }


        /*
        |--------------------------------------------------------------------------
        | FILTER BASED ON SPECIALIZATION
        |--------------------------------------------------------------------------
        */

        return $query

            ->get()

            ->filter(function (

                MechanicShopMember $member

            ) use (

                $requested

            ): bool {

                return self::memberIsQualified(

                    $member,

                    $requested

                );

            })

            ->values();

    }


    /*
    |--------------------------------------------------------------------------
    | CHECK IF SHOP IS QUALIFIED
    |--------------------------------------------------------------------------
    */

    public static function isQualified(

        MechanicProfile $profile,

        array $requested

    ): bool {

        return self::qualifiedMembers(

            $profile,

            $requested

        )->isNotEmpty();

    }


    /*
    |--------------------------------------------------------------------------
    | RETAIN COMPATIBILITY WITH EXISTING DISPATCH CODE
    |--------------------------------------------------------------------------
    */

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