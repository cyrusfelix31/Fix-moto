<?php

namespace App\Services;

class AppointmentServiceCatalog
{
    /*
    |--------------------------------------------------------------------------
    | EMERGENCY ROADSIDE SERVICES
    |--------------------------------------------------------------------------
    */

    public static function roadside(): array
    {
        // FM_EMERGENCY_ROADSIDE_SERVICES

        return ShopServiceCatalog::normalize([

            // ==========================
            // URGENT TIRE PROBLEMS
            // ==========================

            'Flat tire',

            'Tire Inflation',

            'Spare Tire Installation',

            // ==========================
            // BATTERY BREAKDOWN
            // ==========================

            'Battery problem',

            'Battery Replacement',

            'Battery Jump-start',

            // ==========================
            // MOTORCYCLE CHAIN BREAKDOWN
            // ==========================

            'Chain problem',

            // ==========================
            // ELECTRICAL FAILURE
            // ==========================

            'Electrical problem',

            // ==========================
            // URGENT BRAKE PROBLEMS
            // ==========================

            'Brake System Inspection',

            // ==========================
            // ENGINE OVERHEATING
            // ==========================

            'Cooling System Inspection',

            // ==========================
            // VEHICLE STARTING FAILURE
            // ==========================

            'Starter System Diagnostics',

            'Charging System Diagnostics',

            // ==========================
            // UNKNOWN VEHICLE BREAKDOWN
            // ==========================

            'Vehicle Diagnostics',

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | REQUEST HELP SERVICES
    |--------------------------------------------------------------------------
    */

    public static function roadsideOptions(): array
    {
        return ShopServiceCatalog::matchingServices(

            ShopServiceCatalog::riderOptions(),

            self::roadside()

        );
    }

    /*
    |--------------------------------------------------------------------------
    | APPOINTMENT ONLY SERVICES
    |--------------------------------------------------------------------------
    */

    public static function appointmentOnly(): array
    {
        return array_values(
            array_filter(

                ShopServiceCatalog::riderOptions(),

                fn ($service) =>
                    !self::isRoadside($service)

            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ALL APPOINTMENT SERVICES
    |--------------------------------------------------------------------------
    */

    public static function appointmentOptions(): array
    {
        return ShopServiceCatalog::riderOptions();
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK ROADSIDE SERVICE
    |--------------------------------------------------------------------------
    */

    public static function isRoadside(
        string $service
    ): bool {

        return ShopServiceCatalog::supports(

            self::roadside(),

            [$service]

        );
    }

    /*
    |--------------------------------------------------------------------------
    | CHECK IF APPOINTMENT IS REQUIRED
    |--------------------------------------------------------------------------
    */

    public static function requiresAppointment(
        string $service
    ): bool {

        return !self::isRoadside($service);

    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE MULTIPLE ROADSIDE SERVICES
    |--------------------------------------------------------------------------
    */

    public static function supportsRoadside(
        array $services
    ): bool {

        return ShopServiceCatalog::supports(

            self::roadside(),

            $services

        );
    }
}