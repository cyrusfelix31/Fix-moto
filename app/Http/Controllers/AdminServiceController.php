<?php

namespace App\Http\Controllers;

use App\Models\MechanicProfile;
use App\Services\ShopServiceCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminServiceController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'shop' => ['nullable', 'integer', 'min:1'],
            'service' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:enabled,disabled,all'],
        ]);

        $search = trim($filters['search'] ?? '');
        $selectedShop = (string) ($filters['shop'] ?? '');
        $selectedService = $filters['service'] ?? '';
        $status = $filters['status'] ?? 'enabled';

        $shops = MechanicProfile::query()
            ->with('shopServices')
            ->orderBy('shop_name')
            ->get();

        $rows = collect();
        $shopSummary = collect();

        foreach ($shops as $shop) {

            $selected = [];
            $disabled = [];

            // Get actual services selected by the shop.
            foreach (
                ShopServiceCatalog::normalize(
                    $shop->services ?? []
                ) as $key
            ) {
                $selected[mb_strtolower($key)] =
                    ShopServiceCatalog::label($key);
            }

            // Separate disabled service records.
            foreach ($shop->shopServices as $record) {

                if ($record->is_enabled) {
                    continue;
                }

                foreach (
                    ShopServiceCatalog::normalize(
                        [$record->name]
                    ) as $key
                ) {

                    $canonical = mb_strtolower($key);

                    if (!array_key_exists($canonical, $selected)) {

                        $disabled[$canonical] =
                            ShopServiceCatalog::label($key);
                    }
                }
            }

            $verified = $shop->is_verified &&
                $shop->verification_status === 'fully_verified';

            foreach (
                [true => $selected, false => $disabled]
                as $enabled => $services
            ) {

                foreach ($services as $key => $label) {

                    $rows->push([
                        'shop_id' => $shop->id,
                        'shop_name' => $shop->shop_name,
                        'key' => (string) $key,
                        'label' => $label,
                        'enabled' => (bool) $enabled,
                        'online' => (bool) $shop->is_online,
                        'verified' => $verified,
                    ]);
                }
            }

            $shopSummary->push([
                'id' => $shop->id,
                'name' => $shop->shop_name,
                'total' => count($selected),
                'disabled' => count($disabled),
                'online' => (bool) $shop->is_online,
                'verified' => $verified,
                'services' => array_values($selected),
            ]);
        }

        // ==========================================
        // SERVICE TOTALS
        // ==========================================

        $enabledRows = $rows->where('enabled', true);

        $totalServices = $enabledRows->count();

        $disabledServices = $rows
            ->where('enabled', false)
            ->count();

        $totalShops = $shops->count();

        $shopsWithServices = $shopSummary
            ->where('total', '>', 0)
            ->count();

        // ==========================================
        // SERVICE DISTRIBUTION
        // ==========================================

        $serviceSummary = $enabledRows
            ->groupBy('key')
            ->map(function ($items, $key) {

                return [
                    'key' => (string) $key,
                    'label' => $items->first()['label'],
                    'total' => $items->count(),
                    'verified' => $items
                        ->where('verified', true)
                        ->count(),
                ];
            })
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
            ->sortByDesc('total')
            ->values();

        $totalServiceTypes = $serviceSummary->count();

        $serviceOptions = $rows
            ->unique('key')
            ->sortBy('label', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        // ==========================================
        // SEARCH AND FILTERING
        // ==========================================

        $filteredServices = $rows->filter(
            function ($item) use (
                $search,
                $selectedShop,
                $selectedService,
                $status
            ) {

                return (
                    $search === '' ||
                    mb_stripos(
                        $item['shop_name'].' '.$item['label'],
                        $search
                    ) !== false
                )
                && (
                    $selectedShop === '' ||
                    (string) $item['shop_id'] === $selectedShop
                )
                && (
                    $selectedService === '' ||
                    $item['key'] === $selectedService
                )
                && (
                    $status === 'all' ||
                    $item['enabled'] === ($status === 'enabled')
                );
            }
        )->values();

        return view('admin.services.index', compact(
            'shops',
            'shopSummary',
            'totalServices',
            'disabledServices',
            'totalShops',
            'shopsWithServices',
            'serviceSummary',
            'totalServiceTypes',
            'serviceOptions',
            'filteredServices',
            'search',
            'selectedShop',
            'selectedService',
            'status'
        ));
    }
}