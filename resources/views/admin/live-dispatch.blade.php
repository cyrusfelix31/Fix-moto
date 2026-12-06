@extends('admin.layouts.app')
@section('title', 'Live Dispatch')
@section('page_title', 'Live dispatch')

@section('content')

<style>
    .live-dispatch-page {
        width: 100%;
        min-width: 0;
    }

    .live-dispatch-page .map-card {
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }

    #liveDispatchMap {
        position: relative;
        isolation: isolate;
        z-index: 0;
        width: 100%;
        height: 500px;
        border-radius: 8px;
    }

    .live-dispatch-page .panel-header {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .live-dispatch-page .map-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    @media (max-width: 900px) {
        #liveDispatchMap {
            height: 400px;
        }

        .live-dispatch-page .map-card {
            padding: 14px;
        }
    }

    @media (max-width: 520px) {
        #liveDispatchMap {
            height: 340px;
        }

        .live-dispatch-page .map-card {
            padding: 12px;
        }

        .live-dispatch-page .map-legend {
            font-size: 11px;
            gap: 8px;
        }
    }
</style>

<div class="admin-page live-dispatch-page">

    {{-- PAGE HEADER --}}
    <div class="admin-page-header">

        <div>

            <p class="live-kicker">
                GPS OPERATIONS · CALAPAN CITY
            </p>

            <h1>Live dispatch</h1>

            <p>
                Monitor available mechanic shops
                and active roadside requests.
            </p>

        </div>

    </div>

    {{-- LIVE DISPATCH MAP --}}
    <div class="map-card">

        <div class="panel-header">

            <h2>Dispatch map</h2>

            <div class="map-legend">

                <span>
                    <i class="legend-dot green"></i>
                    Available shops
                </span>

                <span>
                    <i class="legend-dot amber"></i>
                    Offline shops
                </span>

                <span>
                    <i class="legend-dot red"></i>
                    Unassigned
                </span>

            </div>

        </div>

        <div id="liveDispatchMap"
             aria-label="Live dispatch map of Calapan City">
        </div>

    </div>

</div>

<script>

const map = L.map('liveDispatchMap').setView(
    [13.4112, 121.1803],
    13
);

// Resize Leaflet whenever its container changes size
if (typeof ResizeObserver !== 'undefined') {

    new ResizeObserver(() => {

        map.invalidateSize({
            pan: false
        });

    }).observe(
        document.getElementById('liveDispatchMap')
    );

}

// OpenStreetMap tile layer
L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap'
    }
).addTo(map);

// Display mechanic shops
@foreach($mechanics as $profile)

    @if(
        is_numeric($profile->latitude)
        && is_numeric($profile->longitude)
    )

        @php

            $shopName = $profile->shop_name
                ?: ($profile->mechanic?->name ?? 'Mechanic shop');

            $shopStatus = $profile->is_online
                && $profile->active_members_count > 0
                ? 'Available'
                : 'Offline';

            $shopDetails = $shopName
                .' — '.$shopStatus
                .' — '.$profile->service_address
                .' — '.$profile->active_members_count
                .' mechanic(s)';

        @endphp

        L.circleMarker(
            [
                {{ $profile->latitude }},
                {{ $profile->longitude }}
            ],
            {
                radius: 8,
                color: '#ffffff',
                weight: 2,
                fillColor: {{ Js::from(
                    $shopStatus === 'Available'
                        ? '#16a34a'
                        : '#f59e0b'
                ) }},
                fillOpacity: 1
            }
        )
        .addTo(map)
        .bindPopup(
            document.createTextNode(
                {{ Js::from($shopDetails) }}
            )
        );

    @endif

@endforeach

// Display active roadside requests
@foreach($requests as $request)

    @if(
        is_numeric($request->latitude)
        && is_numeric($request->longitude)
    )

        @php

            $requestDetails = $request->reference
                .' — '.$request->issue_category;

        @endphp

        L.circleMarker(
            [
                {{ $request->latitude }},
                {{ $request->longitude }}
            ],
            {
                radius: 7,
                color: '#ffffff',
                weight: 2,
                fillColor: '#dc2626',
                fillOpacity: 1
            }
        )
        .addTo(map)
        .bindPopup(
            document.createTextNode(
                {{ Js::from($requestDetails) }}
            )
        );

    @endif

@endforeach

// Update map size when browser changes orientation
window.addEventListener('orientationchange', () => {

    setTimeout(() => {
        map.invalidateSize();
    }, 250);

});

</script>

{{-- REAL-TIME REQUEST PROGRESS --}}
@foreach($requests as $request)

    <span
        hidden
        data-progress-url="{{ route(
            'service-requests.progress',
            $request
        ) }}"
        data-progress-status="{{ $request->service_status }}"
        data-progress-dispatch="{{ $request->dispatch_status }}">
    </span>

@endforeach

@endsection
