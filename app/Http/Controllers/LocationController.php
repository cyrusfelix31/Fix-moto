<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use App\Services\BarangayLocator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LocationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | NORMALIZE BARANGAY NAME
    |--------------------------------------------------------------------------
    */

    private function normalizeBarangayName(
        ?string $value
    ): string {

        $value = mb_strtolower(
            trim($value ?? '')
        );

        $value = explode(',', $value)[0];

        $value = preg_replace(
            '/^(barangay|brgy\.?)\s+/u',
            '',
            $value
        );

        $value = preg_replace(
            '/\s+/u',
            ' ',
            $value
        );

        return trim($value);

    }


    /*
    |--------------------------------------------------------------------------
    | GET STORED BARANGAY COORDINATES
    |--------------------------------------------------------------------------
    */

    private function barangayCoordinates(
        Barangay $barangay,
        BarangayLocator $locator,
        string $name
    ): ?array {

        $attributes = $barangay->getAttributes();

        $coordinatePairs = [

            ['latitude', 'longitude'],

            ['lat', 'lng'],

            ['lat', 'lon'],

            ['center_latitude', 'center_longitude'],

            ['centroid_latitude', 'centroid_longitude'],

            ['center_lat', 'center_lng'],

            ['centroid_lat', 'centroid_lng'],

        ];


        foreach ($coordinatePairs as [$latKey, $lngKey]) {

            $latitude = $attributes[$latKey] ?? null;

            $longitude = $attributes[$lngKey] ?? null;


            if (
                !is_numeric($latitude)
                || !is_numeric($longitude)
            ) {
                continue;
            }


            $latitude = (float) $latitude;

            $longitude = (float) $longitude;


            $match = $locator->locate(
                $latitude,
                $longitude
            );


            if (
                !($match['within_city'] ?? false)

                || ($match['status'] ?? null)
                    !== 'matched'

                || $this->normalizeBarangayName(
                    $match['barangay_name'] ?? ''
                ) !== $this->normalizeBarangayName(
                    $name
                )
            ) {
                continue;
            }


            return [

                'latitude' => $latitude,

                'longitude' => $longitude,

            ];

        }

        return null;

    }


    /*
    |--------------------------------------------------------------------------
    | SEARCH SHOP ADDRESS
    |--------------------------------------------------------------------------
    */

    public function search(
        Request $request,
        BarangayLocator $locator
    ) {

        $data = $request->validate([

            'q' => [
                'required',
                'string',
                'min:2',
                'max:150',
            ],

        ]);


        $query = trim($data['q']);

        $normalizedQuery =
            $this->normalizeBarangayName($query);

        $results = collect();

        $barangayResults = collect();


        /*
        |--------------------------------------------------------------------------
        | SEARCH ALL REGISTERED CALAPAN BARANGAYS
        |--------------------------------------------------------------------------
        */

        $barangays = Barangay::query()->get();


        foreach ($barangays as $barangay) {

            $name = $barangay->getAttribute('name')

                ?? $barangay->getAttribute(
                    'barangay_name'
                );


            if (!$name) {
                continue;
            }


            $normalizedName =
                $this->normalizeBarangayName($name);


            $address = $name
                . ', Calapan City, Oriental Mindoro';


            $exactMatch =

                $normalizedQuery !== ''

                && $normalizedQuery === $normalizedName;


            $partialMatch =

                $normalizedQuery !== ''

                && str_contains(
                    $normalizedName,
                    $normalizedQuery
                );


            if (
                !$exactMatch
                && !$partialMatch
                && stripos($address, $query) === false
            ) {
                continue;
            }


            /*
            |--------------------------------------------------------------------------
            | GET BARANGAY GPS COORDINATES
            |--------------------------------------------------------------------------
            */

            $coordinates = $this->barangayCoordinates(

                $barangay,

                $locator,

                $name

            );


            $barangayResults->push([

                'address' => $address,

                'barangay' => $name,

                'latitude' =>
                    $coordinates['latitude'] ?? null,

                'longitude' =>
                    $coordinates['longitude'] ?? null,

                'type' => 'barangay',

                'exact_match' => $exactMatch,

                'auto_select' =>

                    $exactMatch

                    && $coordinates !== null,

            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | CHECK IF EXACT BARANGAY LOCATION IS AVAILABLE
        |--------------------------------------------------------------------------
        */

        $exactBarangays = $barangayResults
            ->where('exact_match', true)
            ->values();


        if ($exactBarangays->count() === 1) {

            $exactBarangay = $exactBarangays->first();


            if (
                $exactBarangay['latitude'] !== null

                && $exactBarangay['longitude'] !== null
            ) {

                return response()->json([

                    $exactBarangay,

                ]);

            }

        }


        /*
        |--------------------------------------------------------------------------
        | GEOAPIFY ADDRESS SEARCH
        |--------------------------------------------------------------------------
        */

        $apiKey = config('services.geoapify.key');


        if ($apiKey) {

            try {

                $searchText = $query;


                if ($exactBarangays->count() === 1) {

                    $searchText =
                        $exactBarangays->first()['address'];

                } elseif (
                    stripos($searchText, 'Calapan') === false
                ) {

                    $searchText .= ', Calapan City';

                }


                if (
                    stripos($searchText, 'Philippines')
                    === false
                ) {

                    $searchText .= ', Philippines';

                }


                $response = Http::timeout(8)->get(

                    'https://api.geoapify.com/v1/geocode/autocomplete',

                    [

                        'text' => $searchText,

                        'format' => 'json',

                        'limit' => 15,

                        'filter' =>
                            'rect:121.1,13.1,121.5,13.7',

                        'bias' =>
                            'proximity:121.1803,13.4112',

                        'apiKey' => $apiKey,

                    ]

                );


                if ($response->successful()) {

                    foreach (

                        $response->json('results', [])

                        as $place

                    ) {

                        if (
                            !isset($place['lat'], $place['lon'])

                            || !is_numeric($place['lat'])

                            || !is_numeric($place['lon'])
                        ) {
                            continue;
                        }


                        $latitude = (float) $place['lat'];

                        $longitude = (float) $place['lon'];


                        /*
                        |--------------------------------------------------------------------------
                        | VALIDATE CALAPAN CITY BOUNDARY
                        |--------------------------------------------------------------------------
                        */

                        $match = $locator->locate(

                            $latitude,

                            $longitude

                        );


                        if (

                            !($match['within_city'] ?? false)

                            || ($match['status'] ?? null)
                                !== 'matched'

                        ) {
                            continue;
                        }


                        $matchedBarangay =
                            $match['barangay_name'] ?? null;


                        if (!$matchedBarangay) {
                            continue;
                        }


                        $results->push([

                            'address' =>

                                $place['formatted']

                                ?? (
                                    $matchedBarangay
                                    . ', Calapan City'
                                ),

                            'barangay' => $matchedBarangay,

                            'latitude' => $latitude,

                            'longitude' => $longitude,

                            'type' => 'address',

                            'auto_select' => false,

                        ]);

                    }

                }

            } catch (\Exception $exception) {

                // Keep local barangay suggestions available.

            }

        }


        /*
        |--------------------------------------------------------------------------
        | ATTACH VALID GPS COORDINATES TO BARANGAY RESULTS
        |--------------------------------------------------------------------------
        */

        $barangayResults = $barangayResults->map(

            function (array $barangay) use ($results) {

                if (

                    $barangay['latitude'] !== null

                    && $barangay['longitude'] !== null

                ) {

                    return $barangay;

                }


                $matchingLocation = $results->first(

                    function (array $place) use ($barangay) {

                        return

                            $this->normalizeBarangayName(
                                $place['barangay']
                            )

                            ===

                            $this->normalizeBarangayName(
                                $barangay['barangay']
                            );

                    }

                );


                if ($matchingLocation) {

                    $barangay['latitude'] =
                        $matchingLocation['latitude'];

                    $barangay['longitude'] =
                        $matchingLocation['longitude'];

                    $barangay['auto_select'] =
                        $barangay['exact_match'];

                }


                return $barangay;

            }

        );


        /*
        |--------------------------------------------------------------------------
        | PRIORITIZE EXACT BARANGAY MATCHES
        |--------------------------------------------------------------------------
        */

        $exactMatchCount = $barangayResults
            ->where('exact_match', true)
            ->count();


        if ($exactMatchCount !== 1) {

            $barangayResults = $barangayResults->map(

                function (array $barangay) {

                    $barangay['auto_select'] = false;

                    return $barangay;

                }

            );

        }


        $finalResults = $barangayResults

            ->sortByDesc('exact_match')

            ->values()

            ->concat($results)

            ->unique('address')

            ->take(15)

            ->values();


        return response()->json(
            $finalResults
        );

    }


    /*
    |--------------------------------------------------------------------------
    | REVERSE GEOCODING
    |--------------------------------------------------------------------------
    */

    public function reverse(
        Request $request,
        BarangayLocator $locator
    ) {

        $data = $request->validate([

            'latitude' => [

                'required',

                'numeric',

                'between:-90,90',

            ],

            'longitude' => [

                'required',

                'numeric',

                'between:-180,180',

            ],

        ]);


        $latitude = (float) $data['latitude'];

        $longitude = (float) $data['longitude'];


        /*
        |--------------------------------------------------------------------------
        | VALIDATE LOCATION
        |--------------------------------------------------------------------------
        */

        $match = $locator->locate(

            $latitude,

            $longitude

        );


        if (

            !($match['within_city'] ?? false)

            || ($match['status'] ?? null)
                !== 'matched'

        ) {

            return response()->json([

                'message' =>

                    'Choose an exact location inside a known Calapan City barangay.',

            ], 422);

        }


        $barangay =
            $match['barangay_name'] ?? null;


        $address = implode(', ', array_filter([

            $barangay,

            'Calapan City',

            'Oriental Mindoro',

            'Philippines',

        ]));


        /*
        |--------------------------------------------------------------------------
        | GET DETAILED ADDRESS FROM GEOAPIFY
        |--------------------------------------------------------------------------
        */

        $apiKey = config('services.geoapify.key');


        if ($apiKey) {

            try {

                $response = Http::timeout(8)->get(

                    'https://api.geoapify.com/v1/geocode/reverse',

                    [

                        'lat' => $latitude,

                        'lon' => $longitude,

                        'format' => 'json',

                        'apiKey' => $apiKey,

                    ]

                );


                if ($response->successful()) {

                    $address = $response->json(

                        'results.0.formatted'

                    ) ?? $address;

                }

            } catch (\Exception $exception) {

                // Use the local barangay address.

            }

        }


        /*
        |--------------------------------------------------------------------------
        | RETURN VERIFIED LOCATION
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'address' => $address,

            'barangay' => $barangay,

            'latitude' => $latitude,

            'longitude' => $longitude,

        ]);

    }

}