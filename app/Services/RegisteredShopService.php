<?php

namespace App\Services;

use App\Models\MechanicProfile;

class RegisteredShopService
{
    /**
     * Retrieve all registered mechanic shop services.
     */
    public static function all(): array
    {
        $shops = MechanicProfile::query()
            ->where('is_verified', true)
            ->where('verification_status', 'fully_verified')
            ->get(['services']);

        $services = [];

        foreach ($shops as $shop) {

            $shopServices = $shop->services ?? [];

            if (is_string($shopServices)) {

                $shopServices = json_decode(
                    $shopServices,
                    true
                ) ?? [];

            }

            if (!is_array($shopServices)) {
                continue;
            }

            foreach ($shopServices as $service) {

                if (!is_string($service)) {
                    continue;
                }

                $service = trim($service);

                if ($service !== '') {
                    $services[] = $service;
                }

            }

        }

        $services = ShopServiceCatalog::normalize($services);

        $services = collect($services)
            ->filter(fn ($service) =>
                is_string($service) &&
                trim($service) !== ''
            )
            ->unique(fn ($service) =>
                mb_strtolower(trim($service))
            )
            ->sortBy(fn ($service) =>
                ShopServiceCatalog::label($service)
            )
            ->values()
            ->all();

        return $services;
    }
}