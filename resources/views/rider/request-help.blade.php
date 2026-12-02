
@extends('layouts.app')

@section('title', 'Request Roadside Help')
@section('page_title', 'Request roadside help')

@section('content')

<div class="page">

    <nav class="rider-breadcrumb"
         aria-label="Breadcrumb">

        <ol>
            <li>
                <a href="{{ route('rider.dashboard') }}">
                    Dashboard
                </a>
            </li>

            <li aria-current="page">
                Request help
            </li>
        </ol>

    </nav>

    <div class="card rider-request-card">

        <h2>Request roadside help</h2>

        <p class="muted request-intro">

            Complete these three steps to get help.

        </p>

        {{-- VALIDATION ERRORS --}}

        @if($errors->any())

            <div class="alert error rider-error"
                 role="alert">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        {{-- REQUEST STEPPER --}}

        <nav class="request-stepper"
             aria-label="Request steps">

            <button type="button"
                    class="stepper-step active"
                    data-step-target="0"
                    aria-current="step">

                <span>1</span>

                <b>Select Vehicle</b>

            </button>

            <i aria-hidden="true"></i>

            <button type="button"
                    class="stepper-step"
                    data-step-target="1">

                <span>2</span>

                <b>Select Services</b>

            </button>

            <i aria-hidden="true"></i>

            <button type="button"
                    class="stepper-step"
                    data-step-target="2">

                <span>3</span>

                <b>Location</b>

            </button>

        </nav>

        <form id="service-request-form"
              method="POST"
              action="{{ route('rider.requests.store') }}"
              class="request-wizard"
              novalidate>

            @csrf

            {{-- ======================================
                 STEP 1: SELECT VEHICLE
                 ====================================== --}}

            <section class="wizard-panel"
                     data-wizard-step="0">

                <label for="request-vehicle">

                    Select Vehicle

                </label>

                <select id="request-vehicle"
                        name="vehicle_id"
                        required>

                    <option value="">

                        Choose one of your vehicles

                    </option>

                    @foreach($vehicles as $vehicle)

                        <option value="{{ $vehicle->id }}"

                            @selected(
                                old('vehicle_id')
                                    == $vehicle->id
                            )>

                            {{ $vehicleCategories[
                                $vehicle->vehicle_category
                            ] ?? 'Vehicle' }}

                            ·

                            {{ $vehicle->brand }}

                            {{ $vehicle->model }}

                            ({{ $vehicle->year }})

                        </option>

                    @endforeach

                </select>

                @if($vehicles->isEmpty())

                    <p class="wizard-hint">

                        Add your vehicle on the

                        <a href="{{ route(
                            'rider.vehicles.index'
                        ) }}">

                            Vehicles page

                        </a>

                        before requesting service.

                    </p>

                @endif

                <div class="wizard-actions">

                    <span></span>

                    <button type="button"
                            class="btn primary"
                            data-next
                            @disabled($vehicles->isEmpty())>

                        Continue to services

                    </button>

                </div>

            </section>

            {{-- ======================================
                 STEP 2: SELECT SERVICES
                 ====================================== --}}

            <section class="wizard-panel"
                     data-wizard-step="1"
                     hidden>

                <fieldset class="service-fieldset">

                    <legend>

                        Select Services

                    </legend>

                    <p class="wizard-hint">

                        Choose all the services you need.

                    </p>

                    <p class="wizard-hint">

                        FixMoto will find the nearest available
                        mechanic who specializes in your
                        selected services.

                    </p>

                    {{-- DYNAMIC SHOP SERVICES --}}

                    @if(count($availableServices) === 0)

                        <div class="alert warning"
                             role="status">

                            No mechanic shop services
                            are currently registered.

                            Please try again later.

                        </div>

                    @endif

                    <div class="service-options">

                        @foreach($availableServices as $service)

                            <label class="service-option">

                                <input type="checkbox"
                                       name="services[]"
                                       value="{{ $service }}"

                                       @checked(
                                           in_array(
                                               $service,
                                               (array) old(
                                                   'services',
                                                   []
                                               ),
                                               true
                                           )
                                       )>

                                <span class="service-option-icon">

                                    <i data-lucide="{{

                                        $service === 'Flat tire'

                                            ? 'circle-dot'

                                            : (
                                                $service === 'Battery problem'

                                                    ? 'battery-warning'

                                                    : (
                                                        $service === 'Electrical problem'

                                                            ? 'zap'

                                                            : 'wrench'
                                                    )
                                            )

                                    }}"></i>

                                </span>

                                <span class="service-option-label">

                                    {{ \App\Services\ShopServiceCatalog::label(
                                        $service
                                    ) }}

                                </span>

                                <span class="service-check"
                                      aria-hidden="true">

                                    <i data-lucide="check"></i>

                                </span>

                            </label>

                        @endforeach

                    </div>

                    {{-- SELECTED SERVICES COUNTER --}}

                    <p id="selected-services-count"
                       class="wizard-hint"
                       style="margin-top:12px"
                       aria-live="polite">

                        0 services selected

                    </p>

                </fieldset>

                <div class="wizard-actions">

                    <button type="button"
                            class="btn outline"
                            data-back>

                        Back

                    </button>

                    <button type="button"
                            class="btn primary"
                            data-next
                            @disabled(count($availableServices) === 0)>

                        Continue to location

                    </button>

                </div>

            </section>

            {{-- ======================================
                 STEP 3: LOCATION
                 ====================================== --}}

            <section class="wizard-panel"
                     data-wizard-step="2"
                     hidden>

                <div class="pin-heading">

                    <div>

                        <h3>Pin Location</h3>

                        <p class="wizard-hint">

                            Your current location can be
                            detected automatically.

                            You may adjust the pin if necessary.

                        </p>

                    </div>

                    <button id="gps-button"
                            type="button"
                            class="btn outline gps-button"
                            onclick="locateRider()">

                        <i data-lucide="crosshair"></i>

                        Use GPS

                    </button>

                </div>

                {{-- GPS MAP --}}

                <div id="request-location-map"
                     class="request-location-map"
                     style="height:300px;"
                     role="application"
                     aria-label="Choose service location on map">

                </div>

                {{-- GPS STATUS --}}

                <p id="gps-status"
                   class="wizard-hint"
                   role="status"
                   aria-live="polite">

                    Detecting your current location...

                </p>

                {{-- GPS INFORMATION --}}

                <div id="gps-details"
                     style="display:none; margin:12px 0;">

                    <p>

                        <strong>Latitude:</strong>

                        <span id="display-latitude">

                            —

                        </span>

                    </p>

                    <p>

                        <strong>Longitude:</strong>

                        <span id="display-longitude">

                            —

                        </span>

                    </p>

                    <p>

                        <strong>Location accuracy:</strong>

                        <span id="display-accuracy">

                            —

                        </span>

                    </p>

                </div>

                {{-- HIDDEN GPS COORDINATES --}}

                <input id="latitude"
                       name="latitude"
                       type="hidden"
                       value="{{ old('latitude') }}">

                <input id="longitude"
                       name="longitude"
                       type="hidden"
                       value="{{ old('longitude') }}">

                {{-- NEARBY LANDMARK --}}

                <label for="landmark">

                    Nearby landmark

                    <span class="muted">

                        (optional)

                    </span>

                    <input id="landmark"
                           name="landmark"
                           value="{{ old('landmark') }}"
                           maxlength="255"
                           placeholder="Street, building, or nearby landmark">

                </label>

                {{-- SELECTED SERVICES SUMMARY --}}

                <div id="request-services-summary"
                     style="
                         margin:16px 0;
                         padding:14px;
                         border:1px solid #e5e7eb;
                         border-radius:12px;
                         background:#f8f9fa;
                     ">

                    <strong>

                        Requested Services

                    </strong>

                    <div id="request-services-summary-list"
                         style="
                             display:grid;
                             gap:8px;
                             margin-top:10px;
                         ">

                    </div>

                    <p class="wizard-hint"
                       style="margin-bottom:0">

                        Only available mechanics with matching
                        specializations can be assigned to
                        this request.

                    </p>

                </div>

                {{-- REQUEST BUTTONS --}}

                <div class="wizard-actions">

                    <button type="button"
                            class="btn outline"
                            data-back>

                        Back

                    </button>

                    <button id="submit-request"
                            type="submit"
                            class="btn amber">

                        Request assistance

                    </button>

                </div>

            </section>

            {{-- VALIDATION ERROR --}}

            <p class="wizard-error"
               id="wizard-error"
               role="alert"
               hidden>

            </p>

        </form>

    </div>

</div>

<script>

    /* ==========================================
       GET HTML ELEMENTS
       ========================================== */

    const requestForm =
        document.getElementById(
            'service-request-form'
        );

    const wizardPanels = [

        ...document.querySelectorAll(
            '[data-wizard-step]'
        )

    ];

    const wizardSteps = [

        ...document.querySelectorAll(
            '.stepper-step'
        )

    ];

    const wizardError =
        document.getElementById(
            'wizard-error'
        );

    const latitudeInput =
        document.getElementById(
            'latitude'
        );

    const longitudeInput =
        document.getElementById(
            'longitude'
        );

    const gpsStatus =
        document.getElementById(
            'gps-status'
        );

    const gpsButton =
        document.getElementById(
            'gps-button'
        );

    const gpsDetails =
        document.getElementById(
            'gps-details'
        );

    const submitButton =
        document.getElementById(
            'submit-request'
        );

    const selectedServicesCount =
        document.getElementById(
            'selected-services-count'
        );

    const servicesSummary =
        document.getElementById(
            'request-services-summary-list'
        );


    /* ==========================================
       GPS AND WIZARD VARIABLES
       ========================================== */

    let currentWizardStep = 0;

    let requestMap = null;

    let requestLocationMarker = null;

    let accuracyCircle = null;

    let isLocating = false;

    let isSubmitting = false;

    let locationRequestId = 0;

    let selectedAccuracy = null;

    let selectedSource = 'manual';

    const maxSelectedServices = 10;


    /* ==========================================
       CALAPAN SERVICE AREA
       ========================================== */

    const serviceArea = {

        minLatitude: 13.1,

        maxLatitude: 13.7,

        minLongitude: 121.1,

        maxLongitude: 121.5

    };


    /* ==========================================
       GET SELECTED SERVICES
       ========================================== */

    function getSelectedServices() {

        return [

            ...requestForm.querySelectorAll(
                'input[name="services[]"]:checked'
            )

        ];

    }


    /* ==========================================
       UPDATE SELECTED SERVICES COUNTER
       ========================================== */

    function updateSelectedServices() {

        const selected = getSelectedServices();

        selectedServicesCount.textContent =

            `${selected.length} service(s) selected`;

        const serviceInputs =

            requestForm.querySelectorAll(
                'input[name="services[]"]'
            );

        serviceInputs.forEach(input => {

            input.disabled =

                !input.checked &&

                selected.length >= maxSelectedServices;

        });

        updateServicesSummary();

    }


    /* ==========================================
       DISPLAY REQUESTED SERVICES SUMMARY
       ========================================== */

    function updateServicesSummary() {

        servicesSummary.replaceChildren();

        const selected = getSelectedServices();

        if (selected.length === 0) {

            const emptyMessage =
                document.createElement('p');

            emptyMessage.textContent =
                'No services selected.';

            servicesSummary.appendChild(
                emptyMessage
            );

            return;

        }

        selected.forEach(input => {

            const option = input.closest(
                '.service-option'
            );

            const label = option?.querySelector(
                '.service-option-label'
            )?.textContent.trim() || input.value;

            const row =
                document.createElement('div');

            row.style.display = 'flex';

            row.style.alignItems = 'center';

            row.style.gap = '8px';

            const icon =
                document.createElement('i');

            icon.setAttribute(
                'data-lucide',
                'circle-check'
            );

            icon.style.width = '17px';

            icon.style.height = '17px';

            icon.style.color = '#15803d';

            icon.style.flexShrink = '0';

            const text =
                document.createElement('span');

            text.textContent = label;

            row.append(
                icon,
                text
            );

            servicesSummary.appendChild(row);

        });

        window.lucide?.createIcons();

    }


    /* ==========================================
       SERVICE CHECKBOX EVENTS
       ========================================== */

    requestForm.querySelectorAll(
        'input[name="services[]"]'
    ).forEach(input => {

        input.addEventListener('change', () => {

            if (
                getSelectedServices().length
                    > maxSelectedServices
            ) {

                input.checked = false;

                wizardError.textContent =
                    'You can select up to 10 services.';

                wizardError.hidden = false;

            } else {

                wizardError.hidden = true;

            }

            updateSelectedServices();

        });

    });


    /* ==========================================
       VALIDATE SERVICE LOCATION
       ========================================== */

    function isValidServiceLocation(
        latitude,
        longitude
    ) {

        return (

            Number.isFinite(latitude) &&

            Number.isFinite(longitude) &&

            latitude >= serviceArea.minLatitude &&

            latitude <= serviceArea.maxLatitude &&

            longitude >= serviceArea.minLongitude &&

            longitude <= serviceArea.maxLongitude

        );

    }


    /* ==========================================
       DISPLAY GPS STATUS MESSAGE
       ========================================== */

    function showGpsStatus(
        message,
        type = 'normal'
    ) {

        gpsStatus.textContent = message;

        if (type === 'success') {

            gpsStatus.style.color = '#145740';

        } else if (type === 'error') {

            gpsStatus.style.color = '#dc2626';

        } else {

            gpsStatus.style.color = '';

        }

    }


    /* ==========================================
       CLEAR INVALID LOCATION
       ========================================== */

    function clearRiderLocation() {

        selectedAccuracy = null;

        selectedSource = 'manual';

        latitudeInput.value = '';

        longitudeInput.value = '';

        gpsDetails.style.display = 'none';

        if (requestMap && requestLocationMarker) {

            requestMap.removeLayer(
                requestLocationMarker
            );

            requestLocationMarker = null;

        }

        if (requestMap && accuracyCircle) {

            requestMap.removeLayer(
                accuracyCircle
            );

            accuracyCircle = null;

        }

    }


    /* ==========================================
       SET RIDER LOCATION
       ========================================== */

    function setRiderLocation(
        latitude,
        longitude,
        accuracy = null,
        source = 'manual'
    ) {

        // CHECK VALID LOCATION

        if (!isValidServiceLocation(
            latitude,
            longitude
        )) {

            clearRiderLocation();

            showGpsStatus(

                'The selected location is outside the FixMoto service area.',

                'error'

            );

            return false;

        }

        selectedAccuracy = accuracy;

        selectedSource = source;

        const location = [
            latitude,
            longitude
        ];


        // SAVE COORDINATES

        latitudeInput.value =
            latitude.toFixed(7);

        longitudeInput.value =
            longitude.toFixed(7);


        // DISPLAY COORDINATES

        document.getElementById(
            'display-latitude'
        ).textContent = latitude.toFixed(7);

        document.getElementById(
            'display-longitude'
        ).textContent = longitude.toFixed(7);

        document.getElementById(
            'display-accuracy'
        ).textContent = Number.isFinite(accuracy)

            ? `Approximately ${Math.round(accuracy)} meters`

            : 'Manually selected location';

        gpsDetails.style.display = 'block';


        // UPDATE MAP LOCATION

        if (requestMap) {

            requestMap.setView(
                location,
                16
            );

            if (requestLocationMarker) {

                requestMap.removeLayer(
                    requestLocationMarker
                );

            }

            if (accuracyCircle) {

                requestMap.removeLayer(
                    accuracyCircle
                );

                accuracyCircle = null;

            }


            // CREATE DRAGGABLE MARKER

            requestLocationMarker = L.marker(

                location,

                {
                    draggable: true
                }

            )

            .addTo(requestMap)

            .bindPopup(
                'Your service location'
            )

            .openPopup();


            // MANUAL LOCATION ADJUSTMENT

            requestLocationMarker.on(
                'dragend',
                event => {

                    locationRequestId++;

                    finishGpsRequest();

                    const position =
                        event.target.getLatLng();

                    setRiderLocation(

                        position.lat,

                        position.lng,

                        null,

                        'manual'

                    );

                }
            );


            // GPS ACCURACY CIRCLE

            if (
                Number.isFinite(accuracy)
                && accuracy > 0
            ) {

                accuracyCircle = L.circle(

                    location,

                    {

                        radius: accuracy,

                        color: '#145740',

                        weight: 1,

                        fillColor: '#145740',

                        fillOpacity: 0.10

                    }

                ).addTo(requestMap);

            }

        }


        // DISPLAY GPS SUCCESS MESSAGE

        if (source === 'gps') {

            if (
                Number.isFinite(accuracy)
                && accuracy > 100
            ) {

                showGpsStatus(

                    `GPS accuracy is approximately ${Math.round(accuracy)} meters. Please adjust the pin if needed.`

                );

            } else {

                showGpsStatus(

                    'Current GPS location detected. Confirm that the pin matches your actual location.',

                    'success'

                );

            }

        } else {

            showGpsStatus(

                'Service location successfully pinned on the map.',

                'success'

            );

        }

        return true;

    }


    /* ==========================================
       INITIALIZE LEAFLET MAP
       ========================================== */

    function initializeRequestMap() {

        if (typeof L === 'undefined') {

            showGpsStatus(

                'Map service is unavailable. Please refresh the page.',

                'error'

            );

            return;

        }

        if (!requestMap) {

            requestMap = L.map(

                'request-location-map'

            ).setView(

                [13.4112, 121.1803],

                13

            );


            // OPENSTREETMAP TILE LAYER

            L.tileLayer(

                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',

                {

                    attribution:
                        '&copy; OpenStreetMap contributors',

                    maxZoom: 19

                }

            ).addTo(requestMap);


            // RESTORE EXISTING COORDINATES

            if (
                latitudeInput.value &&
                longitudeInput.value
            ) {

                setRiderLocation(

                    Number(latitudeInput.value),

                    Number(longitudeInput.value),

                    selectedAccuracy,

                    selectedSource

                );

            }


            // MANUAL LOCATION SELECTION

            requestMap.on(
                'click',
                event => {

                    locationRequestId++;

                    finishGpsRequest();

                    setRiderLocation(

                        event.latlng.lat,

                        event.latlng.lng,

                        null,

                        'manual'

                    );

                }
            );

        }


        // RESIZE MAP AFTER OPENING STEP

        window.setTimeout(() => {

            requestMap?.invalidateSize();

        }, 100);

    }


    /* ==========================================
       DISPLAY CURRENT WIZARD STEP
       ========================================== */

    function showWizardStep(step) {

        currentWizardStep = step;

        wizardPanels.forEach(
            (panel, index) => {

                panel.hidden =
                    index !== step;

            }
        );

        wizardSteps.forEach(
            (button, index) => {

                button.classList.toggle(

                    'active',

                    index === step

                );

                button.classList.toggle(

                    'complete',

                    index < step

                );

                if (index === step) {

                    button.setAttribute(

                        'aria-current',

                        'step'

                    );

                } else {

                    button.removeAttribute(
                        'aria-current'
                    );

                }

                button.disabled =
                    index > step;

            }
        );

        wizardError.hidden = true;


        // INITIALIZE MAP ON LOCATION STEP

        if (step === 2) {

            initializeRequestMap();

            updateServicesSummary();

        }

    }


    /* ==========================================
       VALIDATE FORM STEPS
       ========================================== */

    function validateWizardStep(step) {

        // VEHICLE VALIDATION

        if (

            step === 0 &&

            !document.getElementById(
                'request-vehicle'
            ).value

        ) {

            return 'Please select a vehicle to continue.';

        }


        // SERVICE VALIDATION

        if (step === 1) {

            const selected =
                getSelectedServices();

            if (selected.length === 0) {

                return 'Select at least one service to continue.';

            }

            if (
                selected.length
                    > maxSelectedServices
            ) {

                return 'You can select up to 10 services.';

            }

        }


        // GPS LOCATION VALIDATION

        if (step === 2) {

            if (isLocating) {

                return 'GPS location detection is still in progress.';

            }

            const latitude =
                Number(latitudeInput.value);

            const longitude =
                Number(longitudeInput.value);

            if (

                !latitudeInput.value ||

                !longitudeInput.value ||

                !isValidServiceLocation(
                    latitude,
                    longitude
                )

            ) {

                return 'Pin a valid service location within the Calapan service area.';

            }

        }

        return null;

    }


    /* ==========================================
       CONTINUE BUTTON
       ========================================== */

    requestForm.querySelectorAll(
        '[data-next]'
    ).forEach(button => {

        button.addEventListener('click', () => {

            const error =
                validateWizardStep(
                    currentWizardStep
                );

            if (error) {

                wizardError.textContent = error;

                wizardError.hidden = false;

                return;

            }

            showWizardStep(

                Math.min(

                    currentWizardStep + 1,

                    wizardPanels.length - 1

                )

            );

        });

    });


    /* ==========================================
       BACK BUTTON
       ========================================== */

    requestForm.querySelectorAll(
        '[data-back]'
    ).forEach(button => {

        button.addEventListener('click', () => {

            showWizardStep(

                Math.max(
                    currentWizardStep - 1,
                    0
                )

            );

        });

    });


    /* ==========================================
       STEPPER NAVIGATION
       ========================================== */

    wizardSteps.forEach(button => {

        button.addEventListener('click', () => {

            const target = Number(
                button.dataset.stepTarget
            );

            if (
                target <= currentWizardStep
            ) {

                showWizardStep(target);

            }

        });

    });


    /* ==========================================
       RESET GPS BUTTON
       ========================================== */

    function finishGpsRequest() {

        isLocating = false;

        gpsButton.disabled = false;

        gpsButton.innerHTML = `

            <i data-lucide="crosshair"></i>

            Use GPS

        `;

        window.lucide?.createIcons();

    }


    /* ==========================================
       AUTOMATIC GPS LOCATION DETECTION
       ========================================== */

    function locateRider() {

        // PREVENT DUPLICATE GPS REQUEST

        if (isLocating) {

            return;

        }


        // CHECK SECURE CONNECTION

        if (!window.isSecureContext) {

            showGpsStatus(

                'GPS requires HTTPS or localhost. You may manually pin your location.',

                'error'

            );

            return;

        }


        // CHECK GEOLOCATION SUPPORT

        if (!('geolocation' in navigator)) {

            showGpsStatus(

                'Your browser does not support GPS location.',

                'error'

            );

            return;

        }

        isLocating = true;

        const requestId =
            ++locationRequestId;


        // UPDATE GPS BUTTON

        gpsButton.disabled = true;

        gpsButton.textContent =
            'Locating...';

        showGpsStatus(

            'Detecting your current location. Please allow location access.'

        );


        // GET CURRENT DEVICE LOCATION

        navigator.geolocation.getCurrentPosition(

            position => {

                if (
                    requestId !== locationRequestId
                ) {

                    return;

                }

                const latitude =
                    position.coords.latitude;

                const longitude =
                    position.coords.longitude;

                const accuracy =
                    position.coords.accuracy;

                setRiderLocation(

                    latitude,

                    longitude,

                    accuracy,

                    'gps'

                );

                finishGpsRequest();

            },


            // HANDLE GPS ERRORS

            error => {

                if (
                    requestId !== locationRequestId
                ) {

                    return;

                }

                const messages = {

                    1:
                        'Location permission denied. Allow location access or manually select your location.',

                    2:
                        'Location unavailable. Enable your device location services.',

                    3:
                        'GPS request timed out. Please try again.'

                };

                showGpsStatus(

                    messages[error.code]

                        || 'Unable to detect your current location.',

                    'error'

                );

                finishGpsRequest();

            },


            // GPS OPTIONS

            {

                enableHighAccuracy: true,

                timeout: 30000,

                maximumAge: 0

            }

        );

    }


    /* ==========================================
       VALIDATE FORM BEFORE SUBMISSION
       ========================================== */

    requestForm.addEventListener(
        'submit',
        event => {

            if (isSubmitting) {

                event.preventDefault();

                return;

            }

            for (
                let step = 0;
                step < wizardPanels.length;
                step++
            ) {

                const error =
                    validateWizardStep(step);

                if (error) {

                    event.preventDefault();

                    showWizardStep(step);

                    wizardError.textContent = error;

                    wizardError.hidden = false;

                    return;

                }

            }


            // PREVENT DUPLICATE REQUESTS

            isSubmitting = true;

            submitButton.disabled = true;

            submitButton.textContent =
                'Finding qualified mechanic...';

        }
    );


    /* ==========================================
       RESTORE SUBMIT BUTTON
       ========================================== */

    window.addEventListener(
        'pageshow',
        event => {

            if (event.persisted) {

                isSubmitting = false;

                submitButton.disabled = false;

                submitButton.textContent =
                    'Request assistance';

            }

        }
    );


    /* ==========================================
       INITIALIZE PAGE
       ========================================== */

    window.locateRider =
        locateRider;

    showWizardStep(0);

    updateSelectedServices();

    window.lucide?.createIcons();


    // AUTOMATIC GPS DETECTION

    if (

        !latitudeInput.value ||

        !longitudeInput.value

    ) {

        locateRider();

    }

</script>

@endsection
