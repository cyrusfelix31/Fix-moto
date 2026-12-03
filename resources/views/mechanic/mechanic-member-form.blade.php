<style>

    /* ==========================================
       VALIDATION ERROR MESSAGES
       ========================================== */

    .fm-member-phone-error,
    .fm-specialization-error {
        color: #dc2626;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.5;
        margin: 0;
    }

    .fm-member-phone-error[hidden],
    .fm-specialization-error[hidden] {
        display: none;
    }

    /* ==========================================
       PHONE NUMBER COUNTER
       ========================================== */

    .fm-phone-bottom {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        align-items: flex-start;
    }

    .fm-phone-count {
        color: #737b77;
        font-size: 12px;
        margin-left: auto;
        white-space: nowrap;
        transition: color .18s ease;
    }

    /* ==========================================
       INVALID INPUT - RED
       ========================================== */

    .fm-invalid-input {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220,38,38,.07);
    }

    body .fm-member-form input[data-member-phone].fm-invalid-input,
    body .fm-member-form input[data-member-phone].fm-invalid-input:focus,
    body .fm-member-form input[data-member-phone].fm-invalid-input:focus-visible {
        border: 1px solid #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220,38,38,.10) !important;
        outline: none !important;
        background-color: #ffffff !important;
    }

    /* ==========================================
       CORRECT INPUT - GREEN
       ========================================== */

    body .fm-member-form input[data-member-phone].fm-valid-input,
    body .fm-member-form input[data-member-phone].fm-valid-input:focus,
    body .fm-member-form input[data-member-phone].fm-valid-input:focus-visible {
        border: 1px solid #16a34a !important;
        box-shadow: 0 0 0 3px rgba(22,163,74,.10) !important;
        outline: none !important;
        background-color: #ffffff !important;
    }

    /* ==========================================
       PHONE COUNTER COLORS
       ========================================== */

    .fm-phone-count.fm-valid-count {
        color: #16a34a !important;
        font-weight: 600;
    }

    .fm-phone-count.fm-invalid-count {
        color: #dc2626 !important;
        font-weight: 600;
    }

    /* ==========================================
       SPECIALIZATION FIELD
       ========================================== */

    .fm-specialization-field {
        display: grid;
        gap: 10px;
        min-width: 0;
    }

    .fm-specialization-title {
        font-size: 14px;
        font-weight: 600;
        color: #202925;
    }

    .fm-specialization-description {
        font-size: 12px;
        color: #737b77;
        margin: 0;
    }

    /* ==========================================
       SPECIALIZATION CHECKLIST
       ========================================== */

    .fm-specialization-list {
        border: 1px solid #dcdfe1;
        border-radius: 12px;
        padding: 10px;
        background: #ffffff;
        max-height: 260px;
        overflow-y: auto;
        display: grid;
        gap: 5px;
    }

    .fm-specialization-option {
        display: flex !important;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border: 1px solid transparent;
        border-radius: 9px;
        cursor: pointer;
        transition: background .18s ease;
    }

    .fm-specialization-option:hover {
        background: #f7f7f7;
    }

    .fm-specialization-option:has(input:checked) {
        background: #fff1f1;
        border-color: #f5caca;
    }

    .fm-specialization-option input[type="checkbox"] {
        width: 19px !important;
        height: 19px !important;
        min-height: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        flex-shrink: 0;
        accent-color: #dc2626;
        cursor: pointer;
    }

    .fm-specialization-option span {
        font-size: 14px;
        font-weight: 500;
        color: #202925;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .fm-specialization-count {
        font-size: 12px;
        font-weight: 500;
        color: #737b77;
    }

    /* ==========================================
       NO AVAILABLE SHOP SERVICES
       ========================================== */

    .fm-no-services {
        padding: 15px;
        border: 1px solid #fed7aa;
        border-radius: 10px;
        background: #fff7ed;
        color: #92400e;
        font-size: 13px;
        line-height: 1.7;
    }

    /* ==========================================
       GREEN SAVE BUTTON
       ========================================== */

    body .fm-member-form [data-member-save]:not(:disabled) {
        background: #145740 !important;
        background-image: none !important;
        border-color: #145740 !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }

    body .fm-member-form [data-member-save]:hover:not(:disabled) {
        background: #104734 !important;
        border-color: #104734 !important;
        color: #ffffff !important;
    }

    body .fm-member-form [data-member-save]:disabled {
        background: #e5e7eb !important;
        background-image: none !important;
        border-color: #e5e7eb !important;
        color: #9ca3af !important;
        opacity: 1 !important;
        cursor: not-allowed !important;
        box-shadow: none !important;
    }

    /* ==========================================
       PROFILE PICTURE PREVIEW
       ========================================== */

    .fm-photo-preview {
        width: 85px;
        height: 85px;
        border-radius: 50%;
        object-fit: cover;
        margin: 8px auto;
    }

    .fm-photo-preview[hidden] {
        display: none;
    }

</style>


@php

    $availableSpecializations =
        \App\Services\ShopServiceCatalog::normalize(
            $profile->services ?? []
        );

@endphp


@foreach(collect([null])->concat($teamMembers) as $member)

    @php

        $editing = $member !== null;

        $dialogId = $editing
            ? $member->id
            : 'new';

        $restoreInput = $errors->any()
            && (string) old('member_form_id')
                === (string) $dialogId;

        $checkedSpecializations =
            $restoreInput

                ? (array) old('specializations', [])

                : ($member?->specializationList() ?? []);

        $checkedSpecializations = array_map(

            fn ($service) => mb_strtolower($service),

            \App\Services\ShopServiceCatalog::normalize(
                $checkedSpecializations
            )

        );

    @endphp


    {{-- ==========================================
         ADD / EDIT MECHANIC MODAL
         ========================================== --}}

    <dialog
        class="sp-dialog"
        id="sp-member-dialog-{{ $dialogId }}"
        aria-labelledby="sp-member-title-{{ $dialogId }}">

        {{-- MODAL HEADER --}}

        <div class="sp-dialog-header">

            <div>

                <h2 id="sp-member-title-{{ $dialogId }}">

                    {{ $editing
                        ? 'Edit Mechanic'
                        : 'Add Mechanic' }}

                </h2>

                <p>
                    Provide the mechanic's personal details.
                </p>

            </div>

            <button
                type="button"
                class="sp-icon-button"
                data-close
                aria-label="Close">

                <i data-lucide="x"></i>

            </button>

        </div>


        {{-- ==========================================
             MECHANIC FORM
             ========================================== --}}

        <form
            method="POST"
            action="{{ $editing
                ? route(
                    'mechanic.shop-profile.members.update',
                    $member
                )
                : route(
                    'mechanic.shop-profile.members.store'
                ) }}"
            enctype="multipart/form-data"
            class="sp-dialog-form fm-member-form">

            @csrf

            <input
                type="hidden"
                name="member_form_id"
                value="{{ $dialogId }}">


            {{-- SERVER VALIDATION ERRORS --}}

            @if($restoreInput)

                <div class="sp-error" role="alert">

                    @foreach($errors->all() as $error)

                        <div>{{ $error }}</div>

                    @endforeach

                </div>

            @endif


            {{-- ==========================================
                 FULL NAME
                 ========================================== --}}

            <label class="sp-field">

                Full name

                <input
                    type="text"
                    name="name"
                    value="{{ $restoreInput
                        ? old('name')
                        : $member?->name }}"
                    placeholder="Enter mechanic's full name"
                    maxlength="255"
                    required>

            </label>


            {{-- ==========================================
                 CONTACT NUMBER
                 ========================================== --}}

            <div class="sp-field">

                <label for="member-phone-{{ $dialogId }}">

                    Contact number

                </label>

                <input
                    type="tel"
                    id="member-phone-{{ $dialogId }}"
                    name="phone"
                    value="{{ $restoreInput
                        ? old('phone')
                        : $member?->phone }}"
                    placeholder="09XXXXXXXXX"
                    inputmode="numeric"
                    autocomplete="tel-national"
                    maxlength="11"
                    minlength="11"
                    pattern="09[0-9]{9}"
                    data-member-phone
                    aria-describedby="phone-error-{{ $dialogId }}"
                    required>


                {{-- ERROR MESSAGE AND COUNTER --}}

                <div class="fm-phone-bottom">

                    <p
                        class="fm-member-phone-error"
                        id="phone-error-{{ $dialogId }}"
                        data-phone-error
                        aria-live="polite"
                        hidden>
                    </p>

                    <span
                        class="fm-phone-count"
                        data-phone-count>

                        0/11

                    </span>

                </div>

            </div>


            {{-- ==========================================
                 SPECIALIZATION CHECKLIST
                 ========================================== --}}

            <fieldset
                class="fm-specialization-field"
                style="border:0;padding:0;margin:0">

                <legend class="fm-specialization-title">

                    Specialization

                </legend>

                <p class="fm-specialization-description">

                    Select the services this mechanic
                    can perform.

                </p>


                @if(count($availableSpecializations) > 0)

                    <div class="fm-specialization-list">

                        @foreach($availableSpecializations as $service)

                            <label class="fm-specialization-option">

                                <input
                                    type="checkbox"
                                    name="specializations[]"
                                    value="{{ $service }}"
                                    data-specialization
                                    @checked(
                                        in_array(
                                            mb_strtolower($service),
                                            $checkedSpecializations,
                                            true
                                        )
                                    )>

                                <span>

                                    {{ \App\Services\ShopServiceCatalog::label(
                                        $service
                                    ) }}

                                </span>

                            </label>

                        @endforeach

                    </div>


                    {{-- SPECIALIZATION COUNTER --}}

                    <span
                        class="fm-specialization-count"
                        data-specialization-count>

                        0 specialization(s) selected

                    </span>


                    {{-- SPECIALIZATION ERROR --}}

                    <p
                        class="fm-specialization-error"
                        data-specialization-error
                        role="status"
                        hidden>

                        Please select at least one specialization.

                    </p>

                @else

                    <div class="fm-no-services">

                        <strong>

                            No shop services available.

                        </strong>

                        <p>

                            Add and save your Shop Services
                            before assigning mechanic
                            specializations.

                        </p>

                    </div>

                @endif

            </fieldset>


            {{-- ==========================================
                 YEARS OF EXPERIENCE
                 ========================================== --}}

            <label class="sp-field">

                Years of experience

                <input
                    type="number"
                    name="years_of_experience"
                    value="{{ $restoreInput
                        ? old('years_of_experience')
                        : $member?->years_of_experience }}"
                    min="0"
                    max="80"
                    step="1"
                    placeholder="Enter years of experience">

            </label>


            {{-- ==========================================
                 PROFILE PICTURE
                 ========================================== --}}

            <label class="sp-upload">

                <i data-lucide="upload-cloud"></i>

                <strong>

                    Mechanic Profile Picture

                </strong>

                <small>

                    JPG, JPEG, PNG or WEBP — Max 5 MB

                </small>

                <img
                    class="fm-photo-preview"
                    data-photo-preview
                    alt="Mechanic profile picture preview"

                    @if($member?->profile_picture)

                        src="{{ route(
                            'mechanic.shop-profile.members.photo',
                            $member
                        ) }}"

                    @else

                        hidden

                    @endif>

                <input
                    type="file"
                    name="profile_picture"
                    accept=".jpg,.jpeg,.png,.webp"
                    data-member-photo>

            </label>


            {{-- ==========================================
                 ACTION BUTTONS
                 ========================================== --}}

            <div class="sp-dialog-actions">

                <button
                    type="button"
                    class="sp-button sp-outline"
                    data-close>

                    Cancel

                </button>

                <button
                    type="submit"
                    class="sp-button sp-primary fm-action-confirm"
                    data-member-save
                    disabled>

                    {{ $editing
                        ? 'Save Changes'
                        : 'Add Mechanic' }}

                </button>

            </div>

        </form>

    </dialog>

@endforeach


{{-- ==========================================
     JAVASCRIPT FORM VALIDATION
     ========================================== --}}

<script>

document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.fm-member-form')

        .forEach(form => {

            /*
            |--------------------------------------------------------------------------
            | FORM ELEMENTS
            |--------------------------------------------------------------------------
            */

            const phone = form.querySelector(
                '[data-member-phone]'
            );

            const phoneError = form.querySelector(
                '[data-phone-error]'
            );

            const phoneCount = form.querySelector(
                '[data-phone-count]'
            );

            const fullName = form.querySelector(
                'input[name="name"]'
            );

            const options = [

                ...form.querySelectorAll(
                    '[data-specialization]'
                )

            ];

            const selectionCount = form.querySelector(
                '[data-specialization-count]'
            );

            const specializationError = form.querySelector(
                '[data-specialization-error]'
            );

            const saveButton = form.querySelector(
                '[data-member-save]'
            );

            let phoneTouched = false;

            let specializationTouched = false;

            let lastAcceptedPhone = '';


            /*
            |--------------------------------------------------------------------------
            | NORMALIZE PHONE NUMBER
            |--------------------------------------------------------------------------
            |
            | Automatically converts:
            |
            | 9           -> 09
            | 9123456789  -> 09123456789
            |
            | Rejects invalid starting digits.
            |
            */

            function normalizePhone(value) {

                value = String(value);

                // Reject letters and special characters.

                if (/[^0-9]/.test(value)) {

                    return null;

                }

                // Allow empty input.

                if (value === '') {

                    return '';

                }

                // Automatically add 0 before 9.

                if (value.startsWith('9')) {

                    value = '0' + value;

                }

                // The first digit must be 0.

                if (value[0] !== '0') {

                    return null;

                }

                // The second digit must be 9.

                if (

                    value.length >= 2

                    &&

                    value[1] !== '9'

                ) {

                    return null;

                }

                // Restrict to 11 digits.

                if (value.length > 11) {

                    return null;

                }

                return value;

            }


            /*
            |--------------------------------------------------------------------------
            | PHONE NUMBER VALIDATION
            |--------------------------------------------------------------------------
            */

            function validatePhone(showError = false) {

                const value = phone.value;

                phoneCount.textContent =

                    `${value.length}/11`;


                /*
                 * Phone must start with 09 and
                 * contain exactly 11 digits.
                 */

                const valid =

                    /^09[0-9]{9}$/.test(value);


                /*
                 * Validation error message.
                 */

                let message = '';

                if (value.length === 0) {

                    message =

                        'Please enter the contact number.';

                }

                else if (

                    value[0] !== '0'

                    ||

                    (

                        value.length >= 2

                        &&

                        !value.startsWith('09')

                    )

                ) {

                    message =

                        'Contact number must start with 09.';

                }

                else if (!valid) {

                    message =

                        'Contact number must contain exactly 11 digits.';

                }


                /*
                 * Update browser validation.
                 */

                phone.setCustomValidity(message);


                /*
                 * Remove error when valid.
                 * No success message is displayed.
                 */

                phoneError.textContent =

                    valid ? '' : message;

                phoneError.hidden =

                    valid || !showError;


                /*
                 * Green border when valid.
                 */

                phone.classList.toggle(

                    'fm-valid-input',

                    valid

                );


                /*
                 * Red border when invalid.
                 */

                phone.classList.toggle(

                    'fm-invalid-input',

                    showError && !valid

                );


                /*
                 * Green counter when correct.
                 */

                phoneCount.classList.toggle(

                    'fm-valid-count',

                    valid

                );


                /*
                 * Red counter when incomplete.
                 */

                phoneCount.classList.toggle(

                    'fm-invalid-count',

                    showError && !valid

                );


                /*
                 * Update accessibility validation.
                 */

                phone.setAttribute(

                    'aria-invalid',

                    String(showError && !valid)

                );


                return valid;

            }


            /*
            |--------------------------------------------------------------------------
            | BLOCK INVALID CHARACTERS BEFORE TYPING
            |--------------------------------------------------------------------------
            |
            | This prevents invalid digits from appearing
            | inside the contact number input.
            |
            */

            phone.addEventListener('beforeinput', event => {

                /*
                 * Handle inserted characters.
                 */

                if (

                    !event.cancelable

                    ||

                    !event.inputType

                    ||

                    !event.inputType.startsWith('insert')

                ) {

                    return;

                }

                if (typeof event.data !== 'string') {

                    return;

                }

                /*
                 * Block letters and special characters.
                 */

                if (/[^0-9]/.test(event.data)) {

                    event.preventDefault();

                    return;

                }


                /*
                 * Get the current cursor position.
                 */

                const start =

                    phone.selectionStart

                    ??

                    phone.value.length;

                const end =

                    phone.selectionEnd

                    ??

                    phone.value.length;


                /*
                 * Calculate the value before it appears.
                 */

                const nextValue =

                    phone.value.slice(0, start)

                    +

                    event.data

                    +

                    phone.value.slice(end);


                /*
                 * Check if the proposed number is allowed.
                 */

                const normalized = normalizePhone(

                    nextValue

                );


                /*
                 * Block invalid first digit, second
                 * digit, and excessive length.
                 */

                if (normalized === null) {

                    event.preventDefault();

                    return;

                }


                /*
                 * Automatically convert 9 to 09.
                 */

                if (normalized !== nextValue) {

                    event.preventDefault();

                    phone.value = normalized;

                    lastAcceptedPhone = normalized;

                    phoneTouched = true;

                    const cursorPosition = Math.min(

                        normalized.length,

                        start + event.data.length + 1

                    );

                    phone.setSelectionRange(

                        cursorPosition,

                        cursorPosition

                    );

                    updateSaveButton();

                }

            });


            /*
            |--------------------------------------------------------------------------
            | REAL-TIME INPUT VALIDATION
            |--------------------------------------------------------------------------
            |
            | Fallback protection for mobile keyboards,
            | autofill, deletion, and other input methods.
            |
            */

            phone.addEventListener('input', () => {

                const currentValue = phone.value;

                const normalized = normalizePhone(

                    currentValue

                );


                /*
                 * Restore the previous accepted value
                 * if an invalid number was entered.
                 */

                if (normalized === null) {

                    phone.value = lastAcceptedPhone;

                } else {

                    if (phone.value !== normalized) {

                        phone.value = normalized;

                    }

                    lastAcceptedPhone = normalized;

                }

                phoneTouched = true;

                updateSaveButton();

            });


            /*
            |--------------------------------------------------------------------------
            | VALIDATE PASTED CONTACT NUMBER
            |--------------------------------------------------------------------------
            */

            phone.addEventListener('paste', event => {

                const pastedText =

                    event.clipboardData?.getData('text');

                if (typeof pastedText !== 'string') {

                    return;

                }

                event.preventDefault();


                /*
                 * Remove surrounding whitespace.
                 */

                const pastedNumber = pastedText.trim();


                /*
                 * Do not accept letters or special characters.
                 */

                if (/[^0-9]/.test(pastedNumber)) {

                    return;

                }


                /*
                 * Get current selection.
                 */

                const start =

                    phone.selectionStart

                    ??

                    phone.value.length;

                const end =

                    phone.selectionEnd

                    ??

                    phone.value.length;


                /*
                 * Combine the current and pasted values.
                 */

                const nextValue =

                    phone.value.slice(0, start)

                    +

                    pastedNumber

                    +

                    phone.value.slice(end);


                /*
                 * Validate the pasted number.
                 */

                const normalized = normalizePhone(

                    nextValue

                );


                /*
                 * Reject invalid pasted phone numbers.
                 */

                if (normalized === null) {

                    return;

                }


                /*
                 * Accept the normalized number.
                 */

                phone.value = normalized;

                lastAcceptedPhone = normalized;

                phoneTouched = true;

                const addedPrefix =

                    normalized.length - nextValue.length;

                const cursorPosition = Math.min(

                    normalized.length,

                    start + pastedNumber.length + addedPrefix

                );

                phone.setSelectionRange(

                    cursorPosition,

                    cursorPosition

                );

                updateSaveButton();

            });


            /*
            |--------------------------------------------------------------------------
            | VALIDATE WHEN LEAVING PHONE INPUT
            |--------------------------------------------------------------------------
            */

            phone.addEventListener('blur', () => {

                phoneTouched = true;

                updateSaveButton();

            });


            /*
            |--------------------------------------------------------------------------
            | FULL NAME INPUT
            |--------------------------------------------------------------------------
            */

            fullName?.addEventListener('input', () => {

                updateSaveButton();

            });


            /*
            |--------------------------------------------------------------------------
            | SPECIALIZATION VALIDATION
            |--------------------------------------------------------------------------
            */

            function validateSpecializations(

                showError = false

            ) {

                const checked = options.filter(

                    option => option.checked

                );

                const valid = checked.length > 0;


                /*
                 * Update specialization counter.
                 */

                if (selectionCount) {

                    selectionCount.textContent =

                        `${checked.length} specialization(s) selected`;

                }


                /*
                 * Display an error if there is
                 * no selected specialization.
                 */

                if (specializationError) {

                    specializationError.hidden =

                        !showError || valid;

                }


                return valid;

            }


            /*
            |--------------------------------------------------------------------------
            | SPECIALIZATION CHECKBOX EVENT
            |--------------------------------------------------------------------------
            */

            options.forEach(option => {

                option.addEventListener('change', () => {

                    specializationTouched = true;

                    updateSaveButton();

                });

            });


            /*
            |--------------------------------------------------------------------------
            | ENABLE SAVE BUTTON ONLY WHEN VALID
            |--------------------------------------------------------------------------
            */

            function updateSaveButton() {

                const phoneValid = validatePhone(

                    phoneTouched

                );

                const specializationValid =

                    validateSpecializations(

                        specializationTouched

                    );

                const nameValid =

                    Boolean(fullName?.value.trim());


                /*
                 * Disable Add Mechanic or Save Changes
                 * if required information is incomplete.
                 */

                saveButton.disabled =

                    !phoneValid

                    ||

                    !specializationValid

                    ||

                    !nameValid

                    ||

                    form.dataset.saving === 'true';

            }


            /*
            |--------------------------------------------------------------------------
            | VALIDATE BEFORE SAVING
            |--------------------------------------------------------------------------
            */

            form.addEventListener('submit', event => {

                phoneTouched = true;

                specializationTouched = true;

                const phoneValid = validatePhone(true);

                const specializationValid =

                    validateSpecializations(true);

                const nameValid =

                    Boolean(fullName?.value.trim());


                /*
                 * Block invalid form submission.
                 */

                if (

                    !phoneValid

                    ||

                    !specializationValid

                    ||

                    !nameValid

                ) {

                    event.preventDefault();

                    event.stopImmediatePropagation();

                    if (!nameValid) {

                        fullName?.focus();

                    }

                    else if (!phoneValid) {

                        phone.focus();

                    }

                    else {

                        options[0]?.focus();

                    }

                    return;

                }

            }, true);


            /*
            |--------------------------------------------------------------------------
            | INITIALIZE EXISTING PHONE NUMBER
            |--------------------------------------------------------------------------
            */

            const originalPhone = phone.value;

            const normalizedPhone = normalizePhone(

                originalPhone

            );

            if (normalizedPhone !== null) {

                phone.value = normalizedPhone;

                lastAcceptedPhone = normalizedPhone;

            } else {

                /*
                 * Keep existing invalid database values
                 * visible so they can be corrected.
                 * Do not silently overwrite stored data.
                 */

                lastAcceptedPhone = '';

            }

            phoneTouched = phone.value.length > 0;


            /*
            |--------------------------------------------------------------------------
            | INITIALIZE FORM VALIDATION
            |--------------------------------------------------------------------------
            */

            updateSaveButton();

        });

});

</script>