<?php

namespace App\Services;

class AppointmentServiceCatalog
{
    /*
    |--------------------------------------------------------------------------
    | BASIC ROADSIDE SERVICES
    |--------------------------------------------------------------------------
    */

    public static function roadside(): array
    {
        return ShopServiceCatalog::normalize([

            'Flat tire',

            'Battery Replacement',

            'Battery Jump-start',

            'Battery problem',

            'Chain problem',

            'Spark Plug Replacement',

            'Electrical problem',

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