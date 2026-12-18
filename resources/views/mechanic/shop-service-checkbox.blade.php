<style>
    /* SHOP SERVICE MODAL */

    #sp-service-dialog {
        width: min(650px, calc(100% - 30px));
        max-height: 90dvh;
        padding: 0;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        background: #ffffff;
        color: #171717;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .18);
    }

    #sp-service-dialog::backdrop {
        background: rgba(20, 24, 30, .55);
        backdrop-filter: blur(4px);
    }

    /* HEADER */

    .fm-services-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 15px;
        padding: 24px;
        border-bottom: 1px solid #e5e7eb;
    }

    .fm-services-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .fm-services-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #fff0f0;
        color: #dc101b;
    }

    .fm-services-icon svg {
        width: 22px;
        height: 22px;
    }

    .fm-services-header h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 750;
        color: #171717;
    }

    .fm-services-header p {
        margin: 12px 0 0;
        color: #717780;
        font-size: 13px;
        line-height: 1.6;
    }

    .fm-services-close {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border: none;
        border-radius: 8px;
        background: transparent;
        color: #dc101b;
        cursor: pointer;
    }

    .fm-services-close:hover {
        background: #fff0f0;
    }

    .fm-services-close svg {
        width: 20px;
        height: 20px;
    }

    /* BODY */

    .fm-services-body {
        padding: 24px;
    }

    .fm-services-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 15px;
    }

    .fm-services-toolbar strong {
        font-size: 14px;
        font-weight: 700;
    }

    .fm-select-all {
        border: none;
        background: transparent;
        color: #dc101b;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .fm-select-all:hover {
        text-decoration: underline;
    }

    .fm-select-all:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    /* CHECKBOX GRID */

    .fm-services-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .fm-service-option {
        display: flex;
        align-items: center;
        gap: 11px;
        min-height: 65px;
        padding: 13px;
        border: 1px solid #dfe2e6;
        border-radius: 11px;
        background: #ffffff;
        cursor: pointer;
        transition: .18s ease;
    }

    .fm-service-option:hover {
        background: #fffafa;
        border-color: #dc101b;
    }

    .fm-service-option.is-selected {
        background: #fff1f2;
        border-color: #dc101b;
    }

    .fm-service-option.is-existing {
        background: #f4f5f6;
        border-color: #e5e7eb;
        cursor: not-allowed;
        opacity: .7;
    }

    .fm-service-checkbox {
        appearance: auto !important;
        -webkit-appearance: checkbox !important;
        width: 19px !important;
        height: 19px !important;
        min-width: 19px;
        margin: 0 !important;
        padding: 0 !important;
        accent-color: #dc101b;
        cursor: pointer;
        flex-shrink: 0;
    }

    .fm-service-checkbox:disabled {
        cursor: not-allowed;
    }

    .fm-service-text {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .fm-service-name {
        color: #242424;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .fm-service-status {
        color: #717780;
        font-size: 11px;
        font-weight: 400;
    }

    .fm-service-status[hidden] {
        display: none !important;
    }

    /* CUSTOM SERVICE */

    .fm-custom-section {
        padding-top: 22px;
        margin-top: 22px;
        border-top: 1px solid #e5e7eb;
    }

    .fm-custom-label {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        font-size: 13px;
        font-weight: 700;
        color: #242424;
    }

    .fm-custom-label span {
        color: #81858d;
        font-size: 11px;
        font-weight: 400;
    }

    .fm-custom-input {
        width: 100%;
        min-height: 46px;
        padding: 12px 14px;
        border: 1px solid #dce0e5;
        border-radius: 10px;
        background: #ffffff;
        color: #171717;
        font-size: 14px;
    }

    .fm-custom-input:focus {
        outline: none;
        border-color: #dc101b;
        box-shadow: 0 0 0 3px rgba(220, 16, 27, .08);
    }

    .fm-custom-hint {
        margin: 9px 0 0;
        color: #717780;
        font-size: 11px;
        line-height: 1.6;
    }

    /* ERROR MESSAGE */

    .fm-service-error {
        margin-top: 15px;
        padding: 12px 14px;
        border: 1px solid #fecaca;
        border-radius: 9px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 12px;
        line-height: 1.6;
    }

    .fm-service-error[hidden] {
        display: none !important;
    }

    /* SELECTED COUNT */

    .fm-services-summary {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-top: 20px;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        background: #f7f8fa;
        color: #62666d;
        font-size: 12px;
        font-weight: 600;
    }

    .fm-services-summary svg {
        width: 17px;
        height: 17px;
        color: #dc101b;
    }

    /* FOOTER */

    .fm-services-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding: 20px 24px;
        border-top: 1px solid #e5e7eb;
        background: #ffffff;
    }

    .fm-services-cancel,
    .fm-services-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 46px;
        padding: 12px 18px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .fm-services-cancel {
        border: 1px solid #dce0e5;
        background: #ffffff;
        color: #555b63;
    }

    .fm-services-cancel:hover {
        background: #f4f4f5;
    }

    .fm-services-submit {
        border: 1px solid #dc101b;
        background: #dc101b;
        color: #ffffff;
    }

    .fm-services-submit:hover {
        background: #b90c16;
    }

    .fm-services-submit:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .fm-services-submit svg {
        width: 17px;
        height: 17px;
    }

    #sp-service-dialog button:focus-visible,
    #sp-service-dialog input:focus-visible {
        outline: 3px solid rgba(220, 16, 27, .25);
        outline-offset: 3px;
    }

    /* LEGACY ELEMENTS */

    #fm-legacy-service-controls {
        display: none !important;
    }

    /* RESPONSIVE DESIGN */

    @media (max-width: 580px) {

        .fm-services-grid {
            grid-template-columns: 1fr;
        }

        .fm-services-header,
        .fm-services-body {
            padding: 20px;
        }

        .fm-services-header h2 {
            font-size: 19px;
        }

        .fm-service-option {
            min-height: 54px;
        }

        .fm-services-footer {
            padding: 18px 20px;
        }

        .fm-services-cancel {
            flex: 1;
        }

        .fm-services-submit {
            flex: 2;
        }

    }
</style>


{{-- ADD SHOP SERVICES MODAL --}}

<dialog class="sp-dialog"
        id="sp-service-dialog"
        aria-labelledby="sp-service-title">

    {{-- HEADER --}}

    <div class="fm-services-header">

        <div>

            <div class="fm-services-title">

                <div class="fm-services-icon">

                    <i data-lucide="wrench"></i>

                </div>

                <h2 id="sp-service-title">

                    Add Shop Services

                </h2>

            </div>

            <p>

                Select one or more repair services
                offered by your mechanic shop.

            </p>

        </div>

        <button type="button"
                class="fm-services-close"
                data-close
                aria-label="Close">

            <i data-lucide="x"></i>

        </button>

    </div>


    {{-- MODAL BODY --}}

    <div class="fm-services-body">

        <div class="fm-services-toolbar">

            <strong>Available services</strong>

            <button type="button"
                    id="fm-select-all"
                    class="fm-select-all">

                Select All

            </button>

        </div>


        {{-- SERVICE CHECKBOXES --}}

        <div class="fm-services-grid">

            @foreach(
                \App\Services\ShopServiceCatalog::normalize(
                    $defaultServices
                ) as $service
            )

                <label class="fm-service-option">

                    <input type="checkbox"
                           class="fm-service-checkbox"
                           value="{{ $service }}">

                    <span class="fm-service-text">

                        <span class="fm-service-name">

                            {{ \App\Services\ShopServiceCatalog::label(
                                $service
                            ) }}

                        </span>

                        <small class="fm-service-status"
                               hidden>

                            Already added

                        </small>

                    </span>

                </label>

            @endforeach

        </div>


        {{-- CUSTOM SERVICE --}}

        <div class="fm-custom-section">

            <label for="fm-custom-service"
                   class="fm-custom-label">

                Custom service

                <span>(Optional)</span>

            </label>

            <input type="text"
                   id="fm-custom-service"
                   class="fm-custom-input"
                   maxlength="100"
                   autocomplete="off"
                   placeholder="Example: Change Oil">

            <p class="fm-custom-hint">

                Enter another repair service that is
                not included in the available options.

            </p>

        </div>


        {{-- ERROR MESSAGE --}}

        <div id="fm-service-error"
             class="fm-service-error"
             role="alert"
             hidden>
        </div>


        {{-- SELECTED COUNT --}}

        <div class="fm-services-summary"
             aria-live="polite">

            <i data-lucide="list-checks"></i>

            <span id="fm-service-count">

                0 services selected

            </span>

        </div>

    </div>


    {{-- FOOTER BUTTONS --}}

    <div class="fm-services-footer">

        <button type="button"
                class="fm-services-cancel"
                data-close>

            Cancel

        </button>

        <button type="button"
                id="fm-add-services"
                class="fm-services-submit"
                disabled>

            <i data-lucide="plus"></i>

            <span id="fm-add-services-text">

                Add Selected Services

            </span>

        </button>

    </div>


    {{-- KEEP EXISTING JS COMPATIBILITY --}}

    <div id="fm-legacy-service-controls"
         hidden
         aria-hidden="true">

        <select id="sp-service-select"
                tabindex="-1">

            <option value=""></option>

            @foreach($defaultServices as $service)

                <option value="{{ $service }}">

                    {{ \App\Services\ShopServiceCatalog::label(
                        $service
                    ) }}

                </option>

            @endforeach

        </select>

        <input type="text"
               id="sp-custom-service"
               tabindex="-1">

        <p id="sp-service-error"></p>

        <button type="button"
                id="sp-add-service"
                tabindex="-1">

            Add Service

        </button>

    </div>

</dialog>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const dialog = document.getElementById(
        'sp-service-dialog'
    );

    const serviceList = document.getElementById(
        'sp-service-list'
    );

    if (!dialog || !serviceList) {
        return;
    }

    const emptyMessage = document.getElementById(
        'sp-empty-services'
    );

    const selectAllButton = document.getElementById(
        'fm-select-all'
    );

    const addButton = document.getElementById(
        'fm-add-services'
    );

    const addButtonText = document.getElementById(
        'fm-add-services-text'
    );

    const customInput = document.getElementById(
        'fm-custom-service'
    );

    const countText = document.getElementById(
        'fm-service-count'
    );

    const errorBox = document.getElementById(
        'fm-service-error'
    );

    const checkboxes = Array.from(
        dialog.querySelectorAll('.fm-service-checkbox')
    );

    const serviceLabels = @json(
        \App\Services\ShopServiceCatalog::LABELS
    );


    // NORMALIZE SERVICE NAME

    function normalizeService(value) {

        const service = String(value || '').trim();

        const lower = service.toLowerCase();

        for (const [key, label] of Object.entries(
            serviceLabels
        )) {

            if (
                key.toLowerCase() === lower ||
                label.toLowerCase() === lower
            ) {

                return key;

            }

        }

        return service;

    }


    // GET DISPLAY LABEL

    function getServiceLabel(service) {

        const normalized = normalizeService(service);

        return serviceLabels[normalized] || normalized;

    }


    // GET EXISTING SHOP SERVICES

    function getExistingServices() {

        return Array.from(

            serviceList.querySelectorAll(
                'input[name="services[]"]'
            )

        ).map(input =>

            normalizeService(input.value).toLowerCase()

        );

    }


    // SHOW ERROR

    function showError(message) {

        errorBox.textContent = message;

        errorBox.hidden = false;

    }


    // CLEAR ERROR

    function clearError() {

        errorBox.textContent = '';

        errorBox.hidden = true;

    }


    // UPDATE CHECKBOX STYLES

    function updateCheckboxStyles() {

        checkboxes.forEach(checkbox => {

            const option = checkbox.closest(
                '.fm-service-option'
            );

            option.classList.toggle(
                'is-selected',
                checkbox.checked && !checkbox.disabled
            );

            option.classList.toggle(
                'is-existing',
                checkbox.disabled
            );

        });

    }


    // UPDATE SELECTED SERVICE COUNT

    function updateSelectedCount() {

        const selected = checkboxes.filter(
            checkbox =>
                checkbox.checked &&
                !checkbox.disabled
        );

        const customService = customInput.value.trim();

        const total =
            selected.length + (customService ? 1 : 0);

        countText.textContent =
            total +
            (total === 1
                ? ' service selected'
                : ' services selected'
            );

        addButton.disabled = total === 0;

        addButtonText.textContent = total > 0
            ? 'Add Selected Services (' + total + ')'
            : 'Add Selected Services';

        const available = checkboxes.filter(
            checkbox => !checkbox.disabled
        );

        const allSelected =
            available.length > 0 &&
            available.every(
                checkbox => checkbox.checked
            );

        selectAllButton.textContent = allSelected
            ? 'Deselect All'
            : 'Select All';

        selectAllButton.disabled =
            available.length === 0;

        updateCheckboxStyles();

    }


    // DISABLE ALREADY ADDED SERVICES

    function refreshServices() {

        const existingServices = getExistingServices();

        checkboxes.forEach(checkbox => {

            const service = normalizeService(
                checkbox.value
            ).toLowerCase();

            const alreadyAdded =
                existingServices.includes(service);

            checkbox.checked = alreadyAdded;

            checkbox.disabled = alreadyAdded;

            const status = checkbox
                .closest('.fm-service-option')
                .querySelector('.fm-service-status');

            status.hidden = !alreadyAdded;

        });

        customInput.value = '';

        clearError();

        updateSelectedCount();

    }


    // REFRESH WHEN MODAL OPENS

    const observer = new MutationObserver(function () {

        if (dialog.open) {

            refreshServices();

        }

    });

    observer.observe(dialog, {

        attributes: true,

        attributeFilter: ['open']

    });


    // INDIVIDUAL CHECKBOX EVENTS

    checkboxes.forEach(checkbox => {

        checkbox.addEventListener('change', function () {

            clearError();

            updateSelectedCount();

        });

    });


    // SELECT ALL AND DESELECT ALL

    selectAllButton.addEventListener('click', function () {

        const available = checkboxes.filter(
            checkbox => !checkbox.disabled
        );

        const allSelected =
            available.length > 0 &&
            available.every(
                checkbox => checkbox.checked
            );

        available.forEach(checkbox => {

            checkbox.checked = !allSelected;

        });

        clearError();

        updateSelectedCount();

    });


    // CUSTOM SERVICE INPUT

    customInput.addEventListener('input', function () {

        clearError();

        updateSelectedCount();

    });


    // CREATE ICON

    function createIcon(name, className = '') {

        const icon = document.createElement('i');

        icon.setAttribute('data-lucide', name);

        if (className) {

            icon.className = className;

        }

        return icon;

    }


    // UPDATE EMPTY SERVICES MESSAGE

    function updateEmptyMessage() {

        if (!emptyMessage) {

            return;

        }

        emptyMessage.hidden =
            serviceList.querySelectorAll(
                '.sp-service-row'
            ).length > 0;

    }


    // CREATE NEW SERVICE ROW

    function createServiceRow(service) {

        const normalized = normalizeService(service);

        const label = getServiceLabel(normalized);

        const row = document.createElement('div');

        row.className = 'sp-service-row';

        row.dataset.service = normalized;


        // WRENCH ICON

        const wrenchIcon = createIcon('wrench');


        // SERVICE NAME

        const name = document.createElement('span');

        name.textContent = label;


        // HIDDEN INPUT FOR SAVING

        const input = document.createElement('input');

        input.type = 'hidden';

        input.name = 'services[]';

        input.value = normalized;


        // CHECK ICON

        const checkIcon = createIcon(
            'circle-check',
            'sp-service-check'
        );


        // REMOVE BUTTON

        const removeButton =
            document.createElement('button');

        removeButton.type = 'button';

        removeButton.className = 'sp-service-remove';

        removeButton.setAttribute(
            'data-remove-service',
            ''
        );

        removeButton.setAttribute(
            'aria-label',
            'Remove ' + label
        );

        removeButton.title = 'Remove service';

        removeButton.appendChild(
            createIcon('x')
        );


        // REMOVE SERVICE EVENT

        removeButton.addEventListener(
            'click',
            function (event) {

                event.preventDefault();

                event.stopPropagation();

                row.remove();

                updateEmptyMessage();

            }
        );


        // APPEND SERVICE ROW ELEMENTS

        row.appendChild(wrenchIcon);

        row.appendChild(name);

        row.appendChild(input);

        row.appendChild(checkIcon);

        row.appendChild(removeButton);

        serviceList.appendChild(row);

    }


    // ADD MULTIPLE SERVICES

    addButton.addEventListener('click', function () {

        clearError();

        const existingServices = new Set(
            getExistingServices()
        );

        const selectedServices = [];

        const selectedKeys = new Set();


        // GET SELECTED CHECKBOXES

        checkboxes.forEach(checkbox => {

            if (
                !checkbox.checked ||
                checkbox.disabled
            ) {

                return;

            }

            const service = normalizeService(
                checkbox.value
            );

            const key = service.toLowerCase();

            if (
                !existingServices.has(key) &&
                !selectedKeys.has(key)
            ) {

                selectedServices.push(service);

                selectedKeys.add(key);

            }

        });


        // ADD CUSTOM SERVICE

        const customService = normalizeService(
            customInput.value
        );

        if (customService) {

            if (customService.length > 100) {

                showError(
                    'Service name must not exceed 100 characters.'
                );

                return;

            }

            const customKey =
                customService.toLowerCase();

            if (
                existingServices.has(customKey) ||
                selectedKeys.has(customKey)
            ) {

                showError(
                    'This service is already added or selected.'
                );

                return;

            }

            selectedServices.push(customService);

            selectedKeys.add(customKey);

        }


        // VALIDATE SELECTED SERVICES

        if (selectedServices.length === 0) {

            showError(
                'Please select at least one service.'
            );

            return;

        }


        // MAXIMUM NUMBER OF SERVICES

        const currentTotal =
            serviceList.querySelectorAll(
                'input[name="services[]"]'
            ).length;

        const total =
            currentTotal + selectedServices.length;

        if (total > 100) {

            showError(
                'Maximum of 100 services per shop is allowed.'
            );

            return;

        }


        // ADD ALL SELECTED SERVICES

        selectedServices.forEach(service => {

            createServiceRow(service);

        });


        // UPDATE SERVICE LIST

        updateEmptyMessage();


        // REFRESH LUCIDE ICONS

        if (window.lucide) {

            window.lucide.createIcons();

        }


        // RESET MODAL

        refreshServices();


        // CLOSE MODAL

        dialog.close();

    });


    // CLOSE BUTTONS

    dialog.querySelectorAll('[data-close]')
        .forEach(button => {

            button.addEventListener('click', function () {

                if (dialog.open) {

                    dialog.close();

                }

            });

        });


    // CUSTOM SERVICE ENTER KEY

    customInput.addEventListener('keydown', function (event) {

        if (event.key === 'Enter') {

            event.preventDefault();

            if (!addButton.disabled) {

                addButton.click();

            }

        }

    });


    // INITIALIZE

    updateEmptyMessage();

    refreshServices();

    if (window.lucide) {

        window.lucide.createIcons();

    }

});
</script>