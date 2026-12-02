<style>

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
    }

    .fm-invalid-input {
        border-color: #dc2626 !important;
        box-shadow: 0 0 0 3px rgba(220,38,38,.07);
    }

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

    .fm-no-services {
        padding: 15px;
        border: 1px solid #fed7aa;
        border-radius: 10px;
        background: #fff7ed;
        color: #92400e;
        font-size: 13px;
        line-height: 1.7;
    }

    .fm-member-form [data-member-save]:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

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


    <dialog class="sp-dialog"
            id="sp-member-dialog-{{ $dialogId }}"
            aria-labelledby="sp-member-title-{{ $dialogId }}">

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

            <button type="button"
                    class="sp-icon-button"
                    data-close
                    aria-label="Close">

                <i data-lucide="x"></i>

            </button>

        </div>


        <form method="POST"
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

            <input type="hidden"
                   name="member_form_id"
                   value="{{ $dialogId }}">


            @if($restoreInput)

                <div class="sp-error" role="alert">

                    @foreach($errors->all() as $error)

                        <div>{{ $error }}</div>

                    @endforeach

                </div>

            @endif


            {{-- FULL NAME --}}

            <label class="sp-field">

                Full name

                <input type="text"
                       name="name"
                       value="{{ $restoreInput
                           ? old('name')
                           : $member?->name }}"
                       placeholder="Enter mechanic's full name"
                       maxlength="255"
                       required>

            </label>


            {{-- CONTACT NUMBER --}}

            <div class="sp-field">

                <label for="member-phone-{{ $dialogId }}">

                    Contact number

                </label>

                <input type="tel"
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
                       pattern="[0-9]{11}"
                       data-member-phone
                       aria-describedby="phone-error-{{ $dialogId }}"
                       required>

                <div class="fm-phone-bottom">

                    <p class="fm-member-phone-error"
                       id="phone-error-{{ $dialogId }}"
                       data-phone-error
                       aria-live="polite"
                       hidden>

                    </p>

                    <span class="fm-phone-count"
                          data-phone-count>

                        0/11

                    </span>

                </div>

            </div>


            {{-- SPECIALIZATION CHECKLIST --}}

            <fieldset class="fm-specialization-field"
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

                                <input type="checkbox"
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

                    <span class="fm-specialization-count"
                          data-specialization-count>

                        0 specialization(s) selected

                    </span>

                    <p class="fm-specialization-error"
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


            {{-- YEARS OF EXPERIENCE --}}

            <label class="sp-field">

                Years of experience

                <input type="number"
                       name="years_of_experience"
                       value="{{ $restoreInput
                           ? old('years_of_experience')
                           : $member?->years_of_experience }}"
                       min="0"
                       max="80"
                       step="1"
                       placeholder="Enter years of experience">

            </label>


            {{-- PROFILE PICTURE --}}

            <label class="sp-upload">

                <i data-lucide="upload-cloud"></i>

                <strong>

                    Mechanic Profile Picture

                </strong>

                <small>

                    JPG, JPEG, PNG or WEBP — Max 5 MB

                </small>

                <img class="fm-photo-preview"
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

                <input type="file"
                       name="profile_picture"
                       accept=".jpg,.jpeg,.png,.webp"
                       data-member-photo>

            </label>


            {{-- ACTION BUTTONS --}}

            <div class="sp-dialog-actions">

                <button type="button"
                        class="sp-button sp-outline"
                        data-close>

                    Cancel

                </button>

                <button type="submit"
                        class="sp-button sp-primary"
                        data-member-save
                        @disabled(
                            count($availableSpecializations) === 0
                        )>

                    {{ $editing
                        ? 'Save Changes'
                        : 'Add Mechanic' }}

                </button>

            </div>

        </form>

    </dialog>

@endforeach


<script>

document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.fm-member-form')
        .forEach(form => {

            const phone = form.querySelector(
                '[data-member-phone]'
            );

            const phoneError = form.querySelector(
                '[data-phone-error]'
            );

            const phoneCount = form.querySelector(
                '[data-phone-count]'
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


            // PHONE NUMBER VALIDATION

            function validatePhone(showError = false) {

                const originalValue = phone.value;

                const sanitizedValue = originalValue

                    .replace(/[^0-9]/g, '')

                    .slice(0, 11);

                phone.value = sanitizedValue;

                phoneCount.textContent =

                    `${sanitizedValue.length}/11`;

                const valid =

                    /^[0-9]{11}$/.test(sanitizedValue);

                let message = '';

                if (!valid) {

                    message = sanitizedValue.length === 0

                        ? 'Please enter the contact number.'

                        : 'Contact number must contain exactly 11 digits.';

                }

                phone.setCustomValidity(message);

                phoneError.textContent = message;

                phoneError.hidden =

                    !showError || valid;

                phone.classList.toggle(

                    'fm-invalid-input',

                    showError && !valid

                );

                phone.setAttribute(

                    'aria-invalid',

                    String(showError && !valid)

                );

                return valid;

            }


            // PREVENT LETTERS AND SPECIAL CHARACTERS

            phone.addEventListener('beforeinput', event => {

                if (

                    event.data &&

                    /[^0-9]/.test(event.data) &&

                    event.inputType === 'insertText'

                ) {

                    event.preventDefault();

                    phoneTouched = true;

                    phoneError.textContent =

                        'Numbers only. Letters and special characters are not allowed.';

                    phoneError.hidden = false;

                }

            });


            // REAL-TIME PHONE VALIDATION

            phone.addEventListener('input', () => {

                phoneTouched = true;

                validatePhone(true);

                updateSaveButton();

            });


            phone.addEventListener('blur', () => {

                phoneTouched = true;

                validatePhone(true);

                updateSaveButton();

            });


            // SPECIALIZATION VALIDATION

            function validateSpecializations(
                showError = false
            ) {

                const checked = options.filter(
                    option => option.checked
                );

                const valid = checked.length > 0;

                if (selectionCount) {

                    selectionCount.textContent =

                        `${checked.length} specialization(s) selected`;

                }

                if (specializationError) {

                    specializationError.hidden =

                        !showError || valid;

                }

                return valid;

            }


            options.forEach(option => {

                option.addEventListener('change', () => {

                    specializationTouched = true;

                    validateSpecializations(true);

                    updateSaveButton();

                });

            });


            // ENABLE SAVE ONLY WHEN VALID

            function updateSaveButton() {

                const phoneValid = validatePhone(
                    phoneTouched
                );

                const specializationValid =
                    validateSpecializations(
                        specializationTouched
                    );

                saveButton.disabled =

                    !phoneValid ||

                    !specializationValid ||

                    form.dataset.saving === 'true';

            }


            // VALIDATE BEFORE SAVING

            form.addEventListener('submit', event => {

                phoneTouched = true;

                specializationTouched = true;

                const phoneValid = validatePhone(true);

                const specializationValid =
                    validateSpecializations(true);

                if (!phoneValid || !specializationValid) {

                    event.preventDefault();

                    event.stopImmediatePropagation();

                    if (!phoneValid) {

                        phone.focus();

                    } else {

                        options[0]?.focus();

                    }

                    return;

                }

            }, true);


            // INITIALIZE EXISTING VALUES

            updateSaveButton();

        });

});

</script>