<?php

namespace App\Services;

use App\Models\Vehicle;

class VehicleRoadsideCompatibility
{
    // Model-family facts; unknown or ambiguous variants get general options only.
    private const CHAIN = [
        'honda|cbr150r', 'honda|cb150r', 'honda|xr150l',
        'honda|crf150l', 'honda|tmx125alpha', 'honda|waversx',
        'yamaha|sniper155', 'yamaha|yzfr3', 'yamaha|mt15',
        'yamaha|mt03', 'yamaha|mt07', 'yamaha|xsr700',
        'yamaha|ytx125', 'suzuki|raiderr150', 'suzuki|raiderr150fi',
        'suzuki|smashfi',
    ];

    private const BELT = [
        'honda|click125', 'honda|click160', 'honda|beat', 'honda|dio',
        'honda|airblade160', 'honda|adv160', 'honda|pcx160',
        'yamaha|mioi125', 'yamaha|miogear', 'yamaha|miogravis',
        'yamaha|miofazzio', 'yamaha|aerox', 'yamaha|nmax',
        'suzuki|avenis', 'suzuki|burgmanstreet', 'suzuki|burgmanstreet125ex',
    ];

    private const GASOLINE_CARS = [
        'toyota|vios', 'toyota|wigo', 'toyota|raize', 'toyota|avanza',
        'honda|city', 'honda|cityhatchback', 'honda|brio',
        'mitsubishi|mirageg4', 'mitsubishi|xpander', 'mitsubishi|xforce',
    ];

    // Combustion model families whose exact fuel/trim may differ.
    // Do not infer spark plugs for these families.
    private const OTHER_COMBUSTION_CARS = [
        'toyota|hilux', 'toyota|fortuner', 'toyota|hiace',
        'toyota|hiaceglgrandia', 'ford|ranger', 'ford|everest',
        'mitsubishi|triton',
    ];

    private const LIQUID_COOLED_BIKES = [
        'honda|click125', 'honda|click160', 'honda|airblade160',
        'honda|adv160', 'honda|pcx160', 'honda|cbr150r', 'honda|cb150r',
        'yamaha|nmax', 'yamaha|aerox', 'yamaha|sniper155',
        'yamaha|yzfr3', 'yamaha|mt15', 'yamaha|mt03', 'yamaha|mt07',
        'yamaha|xsr700',
    ];

    public static function options(Vehicle $vehicle): array
    {
        $key = self::key($vehicle->brand).'|'.self::key($vehicle->model);
        $two = $vehicle->vehicle_category === 'two_wheeled';
        $four = $vehicle->vehicle_category === 'four_wheeled';

        if (!$two && !$four) {
            return [];
        }

        $chain = $two && in_array($key, self::CHAIN, true);
        $belt = $two && in_array($key, self::BELT, true);
        $gas = $chain || $belt || ($four && in_array($key, self::GASOLINE_CARS, true));
        $combustion = $gas || ($four && in_array($key, self::OTHER_COMBUSTION_CARS, true));
        $liquid = ($two && in_array($key, self::LIQUID_COOLED_BIKES, true))
            || ($four && $combustion);

        $services = [
            'Flat tire', 'Tire Inflation', 'Tire Valve Replacement',
            'Battery problem', 'Battery Replacement', 'Battery Jump-start',
            'Battery Terminal Repair', 'Electrical problem', 'Fuse Replacement',
            'Light Bulb Replacement', 'Horn Repair', 'Brake System Inspection',
            'Vehicle Diagnostics', 'Minor Mechanical Repair',
        ];

        if ($four) {
            $services[] = 'Spare Tire Installation';
        }

        if ($gas) {
            array_push($services, 'Spark Plug Replacement', 'Ignition Coil Replacement');
        }

        if ($combustion) {
            array_push($services, 'Engine Oil Top-up', 'Air Filter Replacement',
                'Starter System Diagnostics', 'Charging System Diagnostics');
        }

        if ($chain) {
            $services[] = 'Chain problem';
        }

        if ($belt) {
            $services[] = 'Drive Belt Inspection';
        }

        // Cable equipment is not inferred from transmission alone.
        // Offer only known conventional cable-clutch examples.
        if ($two && $vehicle->transmission === 'manual'
            && in_array($key, ['honda|tmx125alpha', 'honda|xr150l', 'honda|crf150l',
                'suzuki|raiderr150', 'suzuki|raiderr150fi', 'yamaha|sniper155'], true)) {
            $services[] = 'Clutch Cable Inspection';
        }

        if ($two && in_array($key, ['honda|tmx125alpha', 'honda|xr150l',
            'honda|crf150l', 'yamaha|ytx125'], true)) {
            $services[] = 'Throttle Cable Inspection';
        }

        if ($liquid) {
            $services[] = 'Cooling System Inspection';
        }

        return ShopServiceCatalog::matchingServices(
            AppointmentServiceCatalog::roadside(), $services
        );
    }

    private static function key(?string $value): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower($value ?? '')) ?? '';
    }
}
