(function () {
    'use strict';

    const routeInstances = new WeakMap();

    const ROUTING_URL =
        'https://router.project-osrm.org/route/v1/driving/';

    const UPDATE_INTERVAL = 30000;
    const MINIMUM_MOVEMENT = 40;

    /*
    |--------------------------------------------------------------------------
    | VALIDATE COORDINATES
    |--------------------------------------------------------------------------
    */

    function validCoordinates(latitude, longitude) {

        return (
            latitude !== null &&
            latitude !== undefined &&
            latitude !== '' &&
            longitude !== null &&
            longitude !== undefined &&
            longitude !== '' &&
            Number.isFinite(Number(latitude)) &&
            Number.isFinite(Number(longitude)) &&
            Math.abs(Number(latitude)) <= 90 &&
            Math.abs(Number(longitude)) <= 180
        );

    }

    /*
    |--------------------------------------------------------------------------
    | ROAD ROUTE DESIGN
    |--------------------------------------------------------------------------
    */

    function installStyles() {

        if (
            document.getElementById(
                'fm-road-navigation-styles'
            )
        ) {
            return;
        }

        const style = document.createElement('style');

        style.id = 'fm-road-navigation-styles';

        style.textContent = `

            .fm-road-panel {
                margin: 14px 0 20px;
                padding: 18px;
                background: #ffffff;
                border: 1px solid #e2e5e9;
                border-radius: 13px;
                font-family: inherit;
            }

            .fm-road-header {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 16px;
            }

            .fm-road-header-icon {
                display: grid;
                place-items: center;
                width: 43px;
                height: 43px;
                flex-shrink: 0;
                background: #fff0f1;
                color: #d60918;
                border-radius: 10px;
            }

            .fm-road-header-icon svg {
                width: 23px;
                height: 23px;
            }

            .fm-road-header strong {
                display: block;
                font-size: 15px;
                color: #171717;
            }

            .fm-road-header small {
                display: block;
                margin-top: 4px;
                font-size: 12px;
                color: #707580;
            }

            /* MAP LEGEND */

            .fm-road-legend {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-wrap: wrap;
                gap: 18px;
                padding: 12px 0 18px;
                border-bottom: 1px solid #eceef1;
            }

            .fm-road-legend-item {
                display: flex;
                align-items: center;
                gap: 7px;
                font-size: 11px;
                color: #666d78;
            }

            .fm-legend-origin {
                width: 11px;
                height: 11px;
                background: #171717;
                border-radius: 50%;
            }

            .fm-legend-rider {
                width: 11px;
                height: 11px;
                background: #d60918;
                border-radius: 50%;
            }

            .fm-legend-mechanic {
                width: 11px;
                height: 11px;
                background: #2563eb;
                border-radius: 50%;
            }

            .fm-legend-route {
                width: 24px;
                height: 5px;
                background: #2563eb;
                border-radius: 10px;
            }

            /* ROUTE INFORMATION */

            .fm-road-stats {
                display: grid;
                grid-template-columns: repeat(
                    3,
                    minmax(0, 1fr)
                );
                gap: 10px;
                padding: 16px 0;
            }

            .fm-road-stat {
                display: flex;
                align-items: center;
                flex-direction: column;
                gap: 7px;
                padding: 12px 8px;
                border: 1px solid #e7e9ed;
                background: #f8f9fa;
                border-radius: 10px;
                text-align: center;
            }

            .fm-road-stat svg {
                width: 18px;
                height: 18px;
                color: #707580;
            }

            .fm-road-stat strong {
                color: #171717;
                font-size: 19px;
                font-weight: 750;
            }

            .fm-road-stat small {
                color: #707580;
                font-size: 11px;
            }

            /* ROUTE STATUS */

            .fm-road-status {
                margin: 0;
                padding: 11px 13px;
                background: #f4f6f8;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                color: #616773;
                font-size: 12px;
                line-height: 1.6;
            }

            .fm-road-status[data-state="success"] {
                background: #f0fdf4;
                border-color: #bbf7d0;
                color: #166534;
            }

            .fm-road-status[data-state="error"] {
                background: #fff7ed;
                border-color: #fed7aa;
                color: #9a3412;
            }

            /* LIVE GPS SECTION */

            .fm-gps-section {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 15px;
                margin-top: 15px;
                padding: 15px;
                background: #f9fafb;
                border: 1px solid #e5e7eb;
                border-radius: 10px;
            }

            .fm-gps-information {
                display: flex;
                align-items: center;
                gap: 11px;
                flex: 1;
                min-width: 180px;
            }

            .fm-gps-icon {
                display: grid;
                place-items: center;
                width: 40px;
                height: 40px;
                border-radius: 10px;
                background: #eceef1;
                color: #616773;
                flex-shrink: 0;
            }

            .fm-gps-icon svg {
                width: 21px;
                height: 21px;
            }

            .fm-gps-information strong {
                display: block;
                font-size: 13px;
                color: #171717;
            }

            .fm-gps-information small {
                display: block;
                font-size: 11px;
                color: #707580;
                line-height: 1.5;
                margin-top: 4px;
            }

            .fm-gps-track-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                min-height: 44px;
                padding: 12px 18px;
                border: 1px solid #d60918;
                border-radius: 9px;
                background: #d60918;
                color: #ffffff;
                font-size: 13px;
                font-weight: 650;
                cursor: pointer;
                transition: background .2s ease;
            }

            .fm-gps-track-btn:hover {
                background: #b50814;
            }

            .fm-gps-track-btn svg {
                width: 17px;
                height: 17px;
            }

            .fm-gps-section[data-tracking="true"] {
                background: #f0fdf4;
                border-color: #bbf7d0;
            }

            .fm-gps-section[data-tracking="true"]
            .fm-gps-icon {
                background: #dcfce7;
                color: #15803d;
            }

            .fm-gps-section[data-tracking="true"]
            .fm-gps-track-btn {
                background: #ffffff;
                border-color: #d1d5db;
                color: #374151;
            }

            .fm-gps-section[data-tracking="true"]
            .fm-gps-track-btn:hover {
                background: #f3f4f6;
            }

            /* PRIVACY INFORMATION */

            .fm-route-privacy {
                color: #707580;
                font-size: 11px;
                line-height: 1.6;
                margin: 14px 0 0;
                text-align: center;
            }

            /* MAP MARKERS */

            .fm-map-pin {
                display: grid;
                place-items: center;
                width: 36px;
                height: 36px;
                border: 3px solid #ffffff;
                border-radius: 50%;
                box-shadow:
                    0 3px 8px rgba(0,0,0,.24);
                color: #ffffff;
                font-size: 14px;
                font-weight: 800;
            }

            .fm-map-pin.shop {
                background: #171717;
            }

            .fm-map-pin.rider {
                background: #d60918;
            }

            .fm-map-pin.mechanic {
                background: #2563eb;
            }

            /* MOBILE RESPONSIVE */

            @media(max-width: 580px) {

                .fm-road-panel {
                    padding: 13px;
                }

                .fm-road-stat strong {
                    font-size: 15px;
                }

                .fm-road-stat small {
                    font-size: 10px;
                }

                .fm-road-legend {
                    gap: 10px;
                }

                .fm-gps-section {
                    flex-direction: column;
                    align-items: stretch;
                }

                .fm-gps-track-btn {
                    width: 100%;
                }

            }

        `;

        document.head.appendChild(style);

    }

    /*
    |--------------------------------------------------------------------------
    | CUSTOM MAP MARKERS
    |--------------------------------------------------------------------------
    */

    function createMarkerIcon(type) {

        const labels = {
            shop: 'S',
            rider: 'R',
            mechanic: 'M'
        };

        return L.divIcon({

            className: '',

            html: `
                <div class="fm-map-pin ${type}">
                    ${labels[type]}
                </div>
            `,

            iconSize: [36, 36],

            iconAnchor: [18, 18],

            popupAnchor: [0, -20]

        });

    }

    /*
    |--------------------------------------------------------------------------
    | CREATE ROAD ROUTE INFORMATION PANEL
    |--------------------------------------------------------------------------
    */

    function createPanel(element, activeRequest) {

        const panel = document.createElement('div');

        panel.className = 'fm-road-panel';

        panel.innerHTML = `

            <div class="fm-road-header">

                <span class="fm-road-header-icon">

                    <i data-lucide="route"></i>

                </span>

                <div>

                    <strong>Route to Rider</strong>

                    <small>
                        Automatically calculated road route
                    </small>

                </div>

            </div>

            <div class="fm-road-legend">

                <span class="fm-road-legend-item">

                    <span class="fm-legend-origin"></span>

                    Mechanic Shop

                </span>

                <span class="fm-road-legend-item">

                    <span class="fm-legend-route"></span>

                    Road Route

                </span>

                <span class="fm-road-legend-item">

                    <span class="fm-legend-rider"></span>

                    Rider

                </span>

                ${activeRequest ? `

                    <span class="fm-road-legend-item">

                        <span
                            class="fm-legend-mechanic">
                        </span>

                        Live GPS

                    </span>

                ` : ''}

            </div>

            <div class="fm-road-stats">

                <div class="fm-road-stat">

                    <i data-lucide="route"></i>

                    <strong data-road-distance>
                        —
                    </strong>

                    <small>Road Distance</small>

                </div>

                <div class="fm-road-stat">

                    <i data-lucide="clock"></i>

                    <strong data-road-duration>
                        —
                    </strong>

                    <small>Estimated Travel</small>

                </div>

                <div class="fm-road-stat">

                    <i data-lucide="navigation"></i>

                    <strong>Driving</strong>

                    <small>Travel Mode</small>

                </div>

            </div>

            <p class="fm-road-status"
               data-road-status
               role="status"
               aria-live="polite">

                Calculating road route...

            </p>

            ${activeRequest ? `

                <div class="fm-gps-section"
                     data-gps-section
                     data-tracking="false">

                    <div class="fm-gps-information">

                        <span class="fm-gps-icon">

                            <i data-lucide="locate-fixed"></i>

                        </span>

                        <div>

                            <strong>
                                Live GPS Location
                            </strong>

                            <small data-gps-description>

                                Using registered shop location

                            </small>

                        </div>

                    </div>

                    <button type="button"
                            class="fm-gps-track-btn"
                            data-live-gps
                            aria-pressed="false">

                        <i data-lucide="locate-fixed"></i>

                        <span data-gps-button-text>

                            Enable Live GPS

                        </span>

                    </button>

                </div>

            ` : ''}

            <p class="fm-route-privacy">

                Road distance and estimated travel time
                are calculated automatically using an
                external routing service.

                ${activeRequest ? `
                    When Live GPS is enabled, your device
                    coordinates are sent to the routing
                    service to update the road route.
                ` : ''}

            </p>

        `;

        element.insertAdjacentElement(
            'afterend',
            panel
        );

        return panel;

    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE ROUTE STATUS
    |--------------------------------------------------------------------------
    */

    function setStatus(state, message, type = '') {

        if (state.destroyed) {
            return;
        }

        const status = state.panel.querySelector(
            '[data-road-status]'
        );

        if (!status) {
            return;
        }

        status.textContent = message;

        status.dataset.state = type;

    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE LIVE GPS BUTTON
    |--------------------------------------------------------------------------
    */

    function updateGpsInterface(state) {

        const section = state.panel.querySelector(
            '[data-gps-section]'
        );

        const button = state.panel.querySelector(
            '[data-live-gps]'
        );

        const buttonText = state.panel.querySelector(
            '[data-gps-button-text]'
        );

        const description = state.panel.querySelector(
            '[data-gps-description]'
        );

        if (section) {

            section.dataset.tracking =
                String(state.isTracking);

        }

        if (button) {

            button.setAttribute(
                'aria-pressed',
                String(state.isTracking)
            );

        }

        if (buttonText) {

            buttonText.textContent = state.isTracking

                ? 'Disable Live GPS'

                : 'Enable Live GPS';

        }

        if (description) {

            if (state.isTracking) {

                description.textContent =
                    state.receivedLiveLocation

                        ? 'Using current device location'

                        : 'Waiting for current GPS location';

            } else {

                description.textContent =
                    'Using registered shop location';

            }

        }

    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT ESTIMATED TRAVEL TIME
    |--------------------------------------------------------------------------
    */

    function formatDuration(seconds) {

        const minutes = Math.max(
            1,
            Math.ceil(seconds / 60)
        );

        if (minutes < 60) {

            return `${minutes} min`;

        }

        const hours = Math.floor(minutes / 60);

        const remaining = minutes % 60;

        return `${hours}h ${remaining}m`;

    }

    /*
    |--------------------------------------------------------------------------
    | CLEAR EXISTING ROAD ROUTE
    |--------------------------------------------------------------------------
    */

    function clearRoute(state) {

        if (state.routeLayer) {

            state.map.removeLayer(
                state.routeLayer
            );

            state.routeLayer = null;

        }

        const distance = state.panel.querySelector(
            '[data-road-distance]'
        );

        const duration = state.panel.querySelector(
            '[data-road-duration]'
        );

        if (distance) {

            distance.textContent = '—';

        }

        if (duration) {

            duration.textContent = '—';

        }

        state.lastRouteOrigin = null;

    }

    /*
    |--------------------------------------------------------------------------
    | CANCEL EXISTING ROUTE REQUEST
    |--------------------------------------------------------------------------
    */

    function cancelRouteRequest(state) {

        state.routeVersion++;

        if (state.abortController) {

            state.abortController.abort();

            state.abortController = null;

        }

    }

    /*
    |--------------------------------------------------------------------------
    | CALCULATE ACTUAL ROAD ROUTE USING OSRM
    |--------------------------------------------------------------------------
    */

    async function calculateRoute(
        state,
        fitMap = true
    ) {

        if (
            state.destroyed ||
            !state.origin ||
            !state.destination
        ) {
            return;
        }

        if (state.abortController) {

            state.abortController.abort();

        }

        const controller = new AbortController();

        state.abortController = controller;

        const currentVersion = ++state.routeVersion;

        const origin = state.origin;

        const destination = state.destination;

        state.lastRouteTime = Date.now();

        const coordinates = [

            `${origin.lng},${origin.lat}`,

            `${destination.lng},${destination.lat}`

        ].join(';');

        const url = ROUTING_URL
            + coordinates
            + '?overview=full'
            + '&geometries=geojson'
            + '&steps=false'
            + '&alternatives=false';

        setStatus(

            state,

            'Calculating the available road route...'

        );

        const timeout = setTimeout(() => {

            controller.abort();

        }, 12000);

        try {

            const response = await fetch(url, {

                signal: controller.signal,

                credentials: 'omit',

                headers: {

                    'Accept': 'application/json'

                }

            });

            if (!response.ok) {

                throw new Error(
                    'Routing service unavailable.'
                );

            }

            const data = await response.json();

            if (

                state.destroyed ||

                currentVersion !== state.routeVersion

            ) {

                return;

            }

            if (

                data.code !== 'Ok' ||

                !Array.isArray(data.routes) ||

                !data.routes.length

            ) {

                throw new Error(
                    'No road route found.'
                );

            }

            const route = data.routes[0];

            if (

                !route.geometry ||

                !Array.isArray(
                    route.geometry.coordinates
                ) ||

                route.geometry.coordinates.length < 2 ||

                !Number.isFinite(route.distance) ||

                !Number.isFinite(route.duration)

            ) {

                throw new Error(
                    'Invalid route information.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | CONVERT GEOJSON TO LEAFLET COORDINATES
            |--------------------------------------------------------------------------
            */

            const points =
                route.geometry.coordinates.map(

                    point => [

                        point[1],

                        point[0]

                    ]

                );

            /*
            |--------------------------------------------------------------------------
            | REMOVE PREVIOUS ROAD ROUTE
            |--------------------------------------------------------------------------
            */

            if (state.routeLayer) {

                state.map.removeLayer(
                    state.routeLayer
                );

            }

            /*
            |--------------------------------------------------------------------------
            | DRAW ROAD ROUTE OUTLINE
            |--------------------------------------------------------------------------
            */

            const outline = L.polyline(points, {

                color: '#ffffff',

                weight: 10,

                opacity: 0.95,

                lineJoin: 'round',

                lineCap: 'round'

            });

            /*
            |--------------------------------------------------------------------------
            | DRAW BLUE ROAD ROUTE
            |--------------------------------------------------------------------------
            */

            const roadLine = L.polyline(points, {

                color: '#2563eb',

                weight: 6,

                opacity: 0.95,

                lineJoin: 'round',

                lineCap: 'round'

            });

            state.routeLayer = L.layerGroup([

                outline,

                roadLine

            ]).addTo(state.map);

            /*
            |--------------------------------------------------------------------------
            | DISPLAY ROAD DISTANCE
            |--------------------------------------------------------------------------
            */

            state.panel.querySelector(

                '[data-road-distance]'

            ).textContent =

                `${(route.distance / 1000).toFixed(2)} km`;

            /*
            |--------------------------------------------------------------------------
            | DISPLAY ESTIMATED TRAVEL TIME
            |--------------------------------------------------------------------------
            */

            state.panel.querySelector(

                '[data-road-duration]'

            ).textContent = formatDuration(

                route.duration

            );

            state.lastRouteOrigin = origin;

            /*
            |--------------------------------------------------------------------------
            | FIT MAP TO ROAD ROUTE
            |--------------------------------------------------------------------------
            */

            if (fitMap) {

                const bounds = L.latLngBounds(points);

                bounds.extend(origin);

                bounds.extend(destination);

                state.map.fitBounds(bounds, {

                    padding: [40, 40],

                    maxZoom: 17

                });

            }

            /*
            |--------------------------------------------------------------------------
            | UPDATE ROAD ROUTE STATUS
            |--------------------------------------------------------------------------
            */

            let message =
                'Road route calculated from the registered mechanic shop location.';

            if (
                state.isTracking &&
                state.receivedLiveLocation
            ) {

                message =
                    'Live GPS enabled. Road route updated from your current location.';

            } else if (state.isTracking) {

                message =
                    'Waiting for GPS location. Showing the registered shop route.';

            }

            setStatus(

                state,

                message,

                'success'

            );

        } catch (error) {

            if (

                state.destroyed ||

                currentVersion !== state.routeVersion

            ) {

                return;

            }

            clearRoute(state);

            setStatus(

                state,

                'Unable to calculate the road route. Please check your internet connection or try again later.',

                'error'

            );

        } finally {

            clearTimeout(timeout);

            if (
                state.abortController === controller
            ) {

                state.abortController = null;

            }

        }

    }

    /*
    |--------------------------------------------------------------------------
    | DISABLE LIVE GPS
    |--------------------------------------------------------------------------
    */

    function stopTracking(
        state,
        restoreShop = true
    ) {

        state.trackingVersion++;

        if (state.watchId !== null) {

            navigator.geolocation.clearWatch(
                state.watchId
            );

            state.watchId = null;

        }

        state.isTracking = false;

        state.receivedLiveLocation = false;

        updateGpsInterface(state);

        /*
        |--------------------------------------------------------------------------
        | REMOVE LIVE GPS MARKER
        |--------------------------------------------------------------------------
        */

        if (state.mechanicMarker) {

            state.map.removeLayer(
                state.mechanicMarker
            );

            state.mechanicMarker = null;

        }

        /*
        |--------------------------------------------------------------------------
        | RESTORE REGISTERED SHOP ROUTE
        |--------------------------------------------------------------------------
        */

        if (restoreShop && !state.destroyed) {

            cancelRouteRequest(state);

            clearRoute(state);

            state.origin = state.shopLocation;

            if (state.origin) {

                calculateRoute(state);

            } else {

                setStatus(

                    state,

                    'Registered shop coordinates are unavailable.',

                    'error'

                );

            }

        }

    }

    /*
    |--------------------------------------------------------------------------
    | HANDLE LIVE GPS ERRORS
    |--------------------------------------------------------------------------
    */

    function handleGpsError(state, message) {

        stopTracking(state, false);

        cancelRouteRequest(state);

        clearRoute(state);

        state.origin = state.shopLocation;

        const trackingVersion =
            state.trackingVersion;

        if (state.origin) {

            calculateRoute(state).then(() => {

                if (

                    !state.destroyed &&

                    !state.isTracking &&

                    state.trackingVersion ===
                        trackingVersion

                ) {

                    const routeAvailable =
                        state.routeLayer !== null;

                    setStatus(

                        state,

                        routeAvailable

                            ? message +
                              ' Showing the registered shop route instead.'

                            : message +
                              ' The shop road route is currently unavailable.',

                        'error'

                    );

                }

            });

        } else {

            setStatus(

                state,

                message,

                'error'

            );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | ENABLE LIVE GPS TRACKING
    |--------------------------------------------------------------------------
    */

    function startTracking(state) {

        /*
        |--------------------------------------------------------------------------
        | LIVE GPS IS AVAILABLE FOR ACTIVE REQUESTS ONLY
        |--------------------------------------------------------------------------
        */

        if (!state.activeRequest) {

            return;

        }

        /*
        |--------------------------------------------------------------------------
        | CHECK IF GPS IS ALREADY ENABLED
        |--------------------------------------------------------------------------
        */

        if (state.isTracking) {

            stopTracking(state);

            return;

        }

        /*
        |--------------------------------------------------------------------------
        | CHECK DEVICE GPS SUPPORT
        |--------------------------------------------------------------------------
        */

        if (!navigator.geolocation) {

            setStatus(

                state,

                'GPS is not supported by this device.',

                'error'

            );

            return;

        }

        /*
        |--------------------------------------------------------------------------
        | CHECK SECURE CONNECTION
        |--------------------------------------------------------------------------
        */

        if (!window.isSecureContext) {

            setStatus(

                state,

                'Live GPS requires HTTPS or localhost.',

                'error'

            );

            return;

        }

        /*
        |--------------------------------------------------------------------------
        | ENABLE GPS
        |--------------------------------------------------------------------------
        */

        state.isTracking = true;

        state.receivedLiveLocation = false;

        const trackingVersion =
            ++state.trackingVersion;

        updateGpsInterface(state);

        setStatus(

            state,

            'Waiting for permission to access your current location...'

        );

        /*
        |--------------------------------------------------------------------------
        | WATCH CURRENT DEVICE LOCATION
        |--------------------------------------------------------------------------
        */

        try {

            state.watchId =
                navigator.geolocation.watchPosition(

                position => {

                    if (

                        state.destroyed ||

                        !state.isTracking ||

                        trackingVersion !==
                            state.trackingVersion

                    ) {

                        return;

                    }

                    const latitude =
                        position.coords.latitude;

                    const longitude =
                        position.coords.longitude;

                    const accuracy =
                        position.coords.accuracy;

                    /*
                    |--------------------------------------------------------------------------
                    | VALIDATE CURRENT GPS COORDINATES
                    |--------------------------------------------------------------------------
                    */

                    if (
                        !validCoordinates(
                            latitude,
                            longitude
                        )
                    ) {

                        return;

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | CHECK GPS ACCURACY
                    |--------------------------------------------------------------------------
                    */

                    if (accuracy > 100) {

                        setStatus(

                            state,

                            'GPS accuracy is low. Waiting for a more accurate location.',

                            'error'

                        );

                        return;

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | GET CURRENT DEVICE LOCATION
                    |--------------------------------------------------------------------------
                    */

                    const currentLocation =
                        L.latLng(

                            latitude,

                            longitude

                        );

                    state.origin = currentLocation;

                    /*
                    |--------------------------------------------------------------------------
                    | ADD OR UPDATE MECHANIC GPS MARKER
                    |--------------------------------------------------------------------------
                    */

                    if (!state.mechanicMarker) {

                        state.mechanicMarker =
                            L.marker(

                                currentLocation,

                                {

                                    icon:
                                        createMarkerIcon(
                                            'mechanic'
                                        )

                                }

                            )
                            .addTo(state.map)
                            .bindPopup(
                                'Current mechanic device location'
                            );

                    } else {

                        state.mechanicMarker.setLatLng(

                            currentLocation

                        );

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | CALCULATE MOVEMENT DISTANCE
                    |--------------------------------------------------------------------------
                    */

                    const now = Date.now();

                    const movedDistance =
                        state.lastRouteOrigin

                            ? state.map.distance(

                                state.lastRouteOrigin,

                                currentLocation

                            )

                            : Infinity;

                    const firstGpsUpdate =

                        !state.receivedLiveLocation;

                    const enoughTimePassed =

                        now - state.lastRouteTime
                            >= UPDATE_INTERVAL;

                    /*
                    |--------------------------------------------------------------------------
                    | UPDATE ROAD ROUTE AUTOMATICALLY
                    |--------------------------------------------------------------------------
                    |
                    | First GPS position updates immediately.
                    | Later updates are limited to every 30 seconds
                    | when movement is at least 40 meters.
                    |
                    */

                    if (

                        firstGpsUpdate ||

                        (

                            enoughTimePassed &&

                            movedDistance >=
                                MINIMUM_MOVEMENT

                        )

                    ) {

                        state.receivedLiveLocation =
                            true;

                        updateGpsInterface(state);

                        if (firstGpsUpdate) {

                            cancelRouteRequest(state);

                            clearRoute(state);

                        }

                        calculateRoute(

                            state,

                            firstGpsUpdate

                        );

                    }

                },

                error => {

                    if (

                        state.destroyed ||

                        !state.isTracking ||

                        trackingVersion !==
                            state.trackingVersion

                    ) {

                        return;

                    }

                    let message =
                        'Unable to obtain your current GPS location.';

                    if (error.code === 1) {

                        message =
                            'Location permission was denied.';

                    } else if (error.code === 2) {

                        message =
                            'Your current GPS location is unavailable.';

                    } else if (error.code === 3) {

                        message =
                            'GPS location request timed out.';

                    }

                    handleGpsError(

                        state,

                        message

                    );

                },

                {

                    enableHighAccuracy: true,

                    timeout: 20000,

                    maximumAge: 5000

                }

            );

        } catch (error) {

            handleGpsError(

                state,

                'Unable to enable Live GPS.'

            );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE ROAD ROUTE
    |--------------------------------------------------------------------------
    */

    function attach(
        map,
        element,
        options = {}
    ) {

        if (routeInstances.has(element)) {

            return;

        }

        installStyles();

        /*
        |--------------------------------------------------------------------------
        | GET RIDER LOCATION
        |--------------------------------------------------------------------------
        */

        const riderLat =
            element.dataset.latitude;

        const riderLng =
            element.dataset.longitude;

        if (
            !validCoordinates(
                riderLat,
                riderLng
            )
        ) {

            return;

        }

        const destination = L.latLng(

            Number(riderLat),

            Number(riderLng)

        );

        /*
        |--------------------------------------------------------------------------
        | GET REGISTERED MECHANIC SHOP LOCATION
        |--------------------------------------------------------------------------
        */

        const shopLocation = validCoordinates(

            options.shopLatitude,

            options.shopLongitude

        )

            ? L.latLng(

                Number(options.shopLatitude),

                Number(options.shopLongitude)

            )

            : null;

        /*
        |--------------------------------------------------------------------------
        | CHECK ACTIVE REQUEST
        |--------------------------------------------------------------------------
        */

        const activeRequest = Boolean(

            options.activeRequest

        );

        /*
        |--------------------------------------------------------------------------
        | CREATE ROAD INFORMATION PANEL
        |--------------------------------------------------------------------------
        */

        const panel = createPanel(

            element,

            activeRequest

        );

        /*
        |--------------------------------------------------------------------------
        | INITIALIZE ROUTE STATE
        |--------------------------------------------------------------------------
        */

        const state = {

            map: map,

            element: element,

            panel: panel,

            origin: shopLocation,

            shopLocation: shopLocation,

            destination: destination,

            activeRequest: activeRequest,

            routeLayer: null,

            mechanicMarker: null,

            shopMarker: null,

            riderMarker: null,

            watchId: null,

            isTracking: false,

            trackingVersion: 0,

            receivedLiveLocation: false,

            lastRouteOrigin: null,

            lastRouteTime: 0,

            routeVersion: 0,

            abortController: null,

            destroyed: false

        };

        routeInstances.set(

            element,

            state

        );

        /*
        |--------------------------------------------------------------------------
        | ADD RIDER DESTINATION MARKER
        |--------------------------------------------------------------------------
        */

        state.riderMarker = L.marker(

            destination,

            {

                icon: createMarkerIcon('rider')

            }

        )
            .addTo(map)
            .bindPopup(
                'Rider service location'
            );

        /*
        |--------------------------------------------------------------------------
        | ADD REGISTERED SHOP MARKER
        |--------------------------------------------------------------------------
        */

        if (shopLocation) {

            state.shopMarker = L.marker(

                shopLocation,

                {

                    icon: createMarkerIcon('shop')

                }

            )
                .addTo(map)
                .bindPopup(
                    'Registered mechanic shop'
                );

            map.fitBounds(

                L.latLngBounds([

                    shopLocation,

                    destination

                ]),

                {

                    padding: [40, 40],

                    maxZoom: 17

                }

            );

            /*
            |--------------------------------------------------------------------------
            | AUTOMATICALLY DISPLAY ROAD ROUTE
            |--------------------------------------------------------------------------
            |
            | No Start Navigation button is required.
            |
            */

            calculateRoute(state);

        } else {

            map.setView(

                destination,

                15

            );

            setStatus(

                state,

                activeRequest

                    ? 'Registered shop location is unavailable. Enable Live GPS to calculate the road route.'

                    : 'Registered shop location is unavailable.',

                'error'

            );

        }

        /*
        |--------------------------------------------------------------------------
        | ENABLE AND DISABLE LIVE GPS BUTTON
        |--------------------------------------------------------------------------
        */

        const gpsButton = panel.querySelector(

            '[data-live-gps]'

        );

        if (gpsButton) {

            gpsButton.addEventListener(

                'click',

                function () {

                    startTracking(state);

                }

            );

        }

        /*
        |--------------------------------------------------------------------------
        | CLEAN UP WHEN REQUEST MAP IS REMOVED
        |--------------------------------------------------------------------------
        */

        map.once('unload', function () {

            state.destroyed = true;

            cancelRouteRequest(state);

            stopTracking(state, false);

            panel.remove();

            routeInstances.delete(element);

        });

        /*
        |--------------------------------------------------------------------------
        | INITIALIZE LUCIDE ICONS
        |--------------------------------------------------------------------------
        */

        if (

            window.lucide &&

            typeof window.lucide.createIcons ===
                'function'

        ) {

            window.lucide.createIcons();

        }

    }

    /*
    |--------------------------------------------------------------------------
    | PUBLIC ROAD ROUTE FUNCTIONS
    |--------------------------------------------------------------------------
    |
    | Keep the existing public function name so that
    | shop-requests.blade.php remains compatible.
    |
    */

    window.FixMotoRoadNavigation = {

        attach: attach

    };

})();