<?php

namespace App\Services;

use App\Models\MechanicProfile;
use Illuminate\Support\Collection;

class ShopServiceCatalog
{
    /*
    |--------------------------------------------------------------------------
    | DEFAULT SERVICE LABELS
    |--------------------------------------------------------------------------
    */

    public const LABELS = [

        'Battery problem' =>
            'Battery Repair',

        'Brake problem' =>
            'Brake Repair',

        'Chain problem' =>
            'Chain Repair and Adjustment',

        'Electrical problem' =>
            'Electrical Repair',

        'Engine problem' =>
            'Engine Repair',

        'Flat tire' =>
            'Flat Tire Repair',

        'Battery Replacement' =>
            'Battery Replacement',

        'Tire Replacement' =>
            'Tire Replacement',

        'Fuel System Repair' =>
            'Fuel System Repair',

        'Cooling System Repair' =>
            'Cooling System Repair',

        'Clutch Repair' =>
            'Clutch Repair',

        'Transmission Repair' =>
            'Transmission Repair',

        'Spark Plug Replacement' =>
            'Spark Plug Replacement',

        'Vehicle Diagnostics' =>
            'Vehicle Diagnostics',

    ];


    /*
    |--------------------------------------------------------------------------
    | BACKWARD COMPATIBILITY
    |--------------------------------------------------------------------------
    |
    | Supports both LABELS and SERVICES constants.
    |
    */

    public const SERVICES = self::LABELS;


    /*
    |--------------------------------------------------------------------------
    | GET DEFAULT SERVICE OPTIONS
    |--------------------------------------------------------------------------
    */

    public static function options(): array
    {
        return array_keys(self::LABELS);
    }


    /*
    |--------------------------------------------------------------------------
    | GET DEFAULT SERVICES
    |--------------------------------------------------------------------------
    */

    public static function defaultServices(): array
    {
        return self::options();
    }


    /*
    |--------------------------------------------------------------------------
    | GET ALL SERVICE LABELS
    |--------------------------------------------------------------------------
    */

    public static function labels(): array
    {
        return self::LABELS;
    }


    /*
    |--------------------------------------------------------------------------
    | DISPLAY SERVICE LABEL
    |--------------------------------------------------------------------------
    */

    public static function label(?string $service): string
    {
        $service = trim($service ?? '');

        if ($service === '') {

            return 'Unknown service';

        }

        foreach (self::LABELS as $key => $label) {

            if (

                strcasecmp($service, $key) === 0

                ||

                strcasecmp($service, $label) === 0

            ) {

                return $label;

            }

        }

        // Return custom service names.

        return $service;
    }


    /*
    |--------------------------------------------------------------------------
    | NORMALIZE SERVICE NAMES
    |--------------------------------------------------------------------------
    |
    | Supports arrays, JSON strings, and Laravel collections.
    |
    | Converts display labels into canonical service names.
    | Removes duplicate and empty service names.
    |
    */

    public static function normalize(mixed $services): array
    {
        if ($services === null) {

            return [];

        }


        // Convert Laravel collection to array.

        if ($services instanceof Collection) {

            $services = $services->all();

        }


        // Decode JSON service values.

        if (is_string($services)) {

            $decoded = json_decode(
                $services,
                true
            );

            $services = is_array($decoded)

                ? $decoded

                : [$services];

        }


        // Reject invalid service formats.

        if (!is_array($services)) {

            return [];

        }


        $normalized = [];

        $existing = [];


        foreach ($services as $service) {

            if (!is_string($service)) {

                continue;

            }


            // Remove leading and trailing spaces.

            $service = trim($service);


            // Remove repeated spaces.

            $service = preg_replace(

                '/\s+/u',

                ' ',

                $service

            ) ?? $service;


            if ($service === '') {

                continue;

            }


            /*
            |--------------------------------------------------------------------------
            | CONVERT DISPLAY LABEL TO SERVICE KEY
            |--------------------------------------------------------------------------
            */

            $canonicalService = $service;

            foreach (self::LABELS as $key => $label) {

                if (

                    strcasecmp($service, $key) === 0

                    ||

                    strcasecmp($service, $label) === 0

                ) {

                    $canonicalService = $key;

                    break;

                }

            }


            /*
            |--------------------------------------------------------------------------
            | PREVENT DUPLICATE SERVICES
            |--------------------------------------------------------------------------
            */

            $comparisonKey = mb_strtolower(

                trim($canonicalService)

            );

            if (isset($existing[$comparisonKey])) {

                continue;

            }


            $existing[$comparisonKey] = true;

            $normalized[] = $canonicalService;

        }


        return array_values($normalized);
    }


    /*
    |--------------------------------------------------------------------------
    | GET REGISTERED MECHANIC SHOP SERVICES
    |--------------------------------------------------------------------------
    |
    | Includes services offered by fully verified mechanic shops.
    |
    | Offline shops are included because shop availability is
    | checked separately during automatic dispatch.
    |
    */

    public static function registeredServices(): array
    {
        $services = [];

        $shops = MechanicProfile::query()

            ->where('is_verified', true)

            ->where(

                'verification_status',

                'fully_verified'

            )

            ->get(['services']);


        foreach ($shops as $shop) {

            $shopServices = self::normalize(

                $shop->services ?? []

            );

            $services = array_merge(

                $services,

                $shopServices

            );

        }


        return self::normalize($services);
    }


    /*
    |--------------------------------------------------------------------------
    | GET MECHANIC SHOP SERVICE OPTIONS
    |--------------------------------------------------------------------------
    |
    | Combines the 14 default services with custom services
    | registered by verified mechanic shops.
    |
    */

    public static function shopOptions(): array
    {
        return self::normalize(

            array_merge(

                self::options(),

                self::registeredServices()

            )

        );
    }


    /*
    |--------------------------------------------------------------------------
    | GET RIDER SERVICE OPTIONS
    |--------------------------------------------------------------------------
    |
    | Used by RiderController and the Request Help interface.
    |
    */

    public static function riderOptions(): array
    {
        return self::shopOptions();
    }


    /*
    |--------------------------------------------------------------------------
    | GET ALL SERVICE OPTIONS
    |--------------------------------------------------------------------------
    */

    public static function all(): array
    {
        return self::shopOptions();
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK IF SHOP SUPPORTS REQUESTED SERVICES
    |--------------------------------------------------------------------------
    |
    | All requested services must be supported by the shop.
    |
    | Service comparison is case-insensitive.
    |
    */

    public static function supports(

        mixed $shopServices,

        mixed $requestedServices

    ): bool {

        $shopServices = self::normalize(

            $shopServices

        );

        $requestedServices = self::normalize(

            $requestedServices

        );


        if (empty($requestedServices)) {

            return false;

        }


        if (empty($shopServices)) {

            return false;

        }


        $normalizedShopServices = array_map(

            fn ($service) =>

                mb_strtolower(trim($service)),

            $shopServices

        );


        foreach ($requestedServices as $service) {

            if (!in_array(

                mb_strtolower(trim($service)),

                $normalizedShopServices,

                true

            )) {

                return false;

            }

        }


        return true;
    }


    /*
    |--------------------------------------------------------------------------
    | CHECK IF INDIVIDUAL SERVICE EXISTS
    |--------------------------------------------------------------------------
    */

    public static function exists(string $service): bool
    {
        return self::supports(

            self::shopOptions(),

            [$service]

        );
    }


    /*
    |--------------------------------------------------------------------------
    | GET MATCHING SERVICES
    |--------------------------------------------------------------------------
    */

    public static function matchingServices(

        mixed $shopServices,

        mixed $requestedServices

    ): array {

        $shopServices = self::normalize(

            $shopServices

        );

        $requestedServices = self::normalize(

            $requestedServices

        );


        $normalizedShopServices = array_map(

            fn ($service) =>

                mb_strtolower(trim($service)),

            $shopServices

        );


        return array_values(

            array_filter(

                $requestedServices,

                fn ($service) =>

                    in_array(

                        mb_strtolower(trim($service)),

                        $normalizedShopServices,

                        true

                    )

            )

        );
    }


    /*
    |--------------------------------------------------------------------------
    | GET MISSING SERVICES
    |--------------------------------------------------------------------------
    */

    public static function missingServices(

        mixed $shopServices,

        mixed $requestedServices

    ): array {

        $shopServices = self::normalize(

            $shopServices

        );

        $requestedServices = self::normalize(

            $requestedServices

        );


        $normalizedShopServices = array_map(

            fn ($service) =>

                mb_strtolower(trim($service)),

            $shopServices

        );


        return array_values(

            array_filter(

                $requestedServices,

                fn ($service) =>

                    !in_array(

                        mb_strtolower(trim($service)),

                        $normalizedShopServices,

                        true

                    )

            )

        );
    }


    /*
    |--------------------------------------------------------------------------
    | GET SERVICE ICON
    |--------------------------------------------------------------------------
    |
    | Used by the rider service selection interface.
    |
    */

    public static function icon(string $service): string
    {
        $service = mb_strtolower(

            self::label($service)

        );


        return match (true) {

            str_contains(

                $service,

                'battery replacement'

            ) => 'battery-charging',


            str_contains(

                $service,

                'battery'

            ) => 'battery-warning',


            str_contains(

                $service,

                'brake'

            ) => 'wrench',


            str_contains(

                $service,

                'chain'

            ) => 'link',


            str_contains(

                $service,

                'electrical'

            ) => 'zap',


            str_contains(

                $service,

                'engine'

            ) => 'settings',


            str_contains(

                $service,

                'flat tire'

            ) => 'circle-dot',


            str_contains(

                $service,

                'tire replacement'

            ) => 'disc',


            str_contains(

                $service,

                'tire'

            ) => 'circle-dot',


            str_contains(

                $service,

                'fuel'

            ) => 'fuel',


            str_contains(

                $service,

                'cooling'

            ) => 'thermometer',


            str_contains(

                $service,

                'clutch'

            ) => 'cog',


            str_contains(

                $service,

                'transmission'

            ) => 'sliders-horizontal',


            str_contains(

                $service,

                'spark plug'

            ) => 'zap',


            str_contains(

                $service,

                'diagnostic'

            ) => 'scan-search',


            str_contains(

                $service,

                'oil'

            ) => 'droplet',


            str_contains(

                $service,

                'suspension'

            ) => 'settings',


            default => 'wrench',

        };
    }


    /*
    |--------------------------------------------------------------------------
    | GET SERVICES WITH LABELS AND ICONS
    |--------------------------------------------------------------------------
    */

    public static function formattedOptions(): array
    {
        return array_map(

            fn ($service) => [

                'value' => $service,

                'label' => self::label($service),

                'icon' => self::icon($service),

            ],

            self::shopOptions()

        );
    }
}
