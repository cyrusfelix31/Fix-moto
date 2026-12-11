<style>
    .fm-terms-section {
        margin: 24px 0;
        padding: 20px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
    }

    .fm-terms-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .fm-terms-icon {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        background: #fff1f1;
        color: #c90000;
        border-radius: 10px;
    }

    .fm-terms-header h3 {
        margin: 0 0 4px;
        font-size: 17px;
        font-weight: 750;
        color: #171717;
    }

    .fm-terms-header p {
        margin: 0;
        font-size: 12px;
        color: #6b7280;
    }

    .fm-terms-open {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        min-height: 46px;
        padding: 12px 15px;
        background: #fff5f5;
        border: 1px solid #fecaca;
        border-radius: 9px;
        color: #c90000;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .fm-terms-open:hover {
        background: #fee2e2;
    }

    .fm-terms-section .fm-terms-agreement {
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        gap: 12px;
        margin-top: 18px;
        cursor: pointer;
    }

    .fm-terms-agreement input[type="checkbox"] {
        width: 19px;
        height: 19px;
        min-width: 19px;
        margin: 2px 0 0;
        accent-color: #c90000;
        cursor: pointer;
    }

    .fm-terms-agreement span {
        font-size: 13px;
        line-height: 1.7;
        color: #404040;
    }

    .fm-terms-error {
        display: block;
        margin-top: 10px;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 600;
    }

    .fm-terms-success {
        margin-top: 10px;
        font-size: 12px;
        font-weight: 600;
        color: #15803d;
    }

    .fm-terms-section [hidden] {
        display: none !important;
    }

    .fm-terms-dialog {
        width: min(680px, calc(100% - 28px));
        max-height: 88vh;
        padding: 0;
        border: 0;
        border-radius: 18px;
        background: #ffffff;
        color: #171717;
        overflow: hidden;
        box-shadow: 0 20px 70px rgba(0,0,0,.25);
    }

    .fm-terms-dialog[open] {
        display: flex;
        flex-direction: column;
    }

    .fm-terms-dialog::backdrop {
        background: rgba(0,0,0,.55);
        backdrop-filter: blur(3px);
    }

    .fm-terms-dialog-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 22px;
        border-bottom: 1px solid #e5e7eb;
    }

    .fm-terms-dialog-header h2 {
        font-size: 22px;
        margin: 0 0 5px;
        font-weight: 800;
    }

    .fm-terms-dialog-header p {
        margin: 0;
        font-size: 12px;
        color: #6b7280;
    }

    .fm-terms-close {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        background: #f3f4f6;
        border: 0;
        border-radius: 8px;
        cursor: pointer;
    }

    .fm-terms-body {
        min-height: 0;
        overflow-y: auto;
        padding: 24px;
        overscroll-behavior: contain;
    }

    .fm-terms-body h3 {
        margin: 22px 0 8px;
        color: #171717;
        font-size: 15px;
        font-weight: 750;
    }

    .fm-terms-body h3:first-child {
        margin-top: 0;
    }

    .fm-terms-body p,
    .fm-terms-body li {
        font-size: 13px;
        line-height: 1.8;
        color: #525252;
    }

    .fm-terms-body ul {
        padding-left: 20px;
    }

    .fm-terms-dialog-footer {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding: 18px 22px;
        background: #ffffff;
        border-top: 1px solid #e5e7eb;
    }

    .fm-terms-button {
        min-height: 44px;
        padding: 12px 20px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .fm-terms-button.secondary {
        background: #ffffff;
        border: 1px solid #d1d5db;
        color: #404040;
    }

    .fm-terms-button.primary {
        background: #c90000;
        border: 1px solid #c90000;
        color: #ffffff;
    }

    .fm-terms-button.primary:hover {
        background: #a90000;
    }

    .fm-terms-section button:focus-visible,
    .fm-terms-section input:focus-visible {
        outline: 2px solid #c90000;
        outline-offset: 3px;
    }

    @@media (max-width: 600px) {
        .fm-terms-section {
            padding: 15px;
        }

        .fm-terms-dialog-header,
        .fm-terms-body {
            padding: 18px;
        }

        .fm-terms-dialog-header h2 {
            font-size: 18px;
        }

        .fm-terms-dialog-footer {
            padding: 15px;
        }

        .fm-terms-button {
            flex: 1;
        }
    }
</style>

<section class="fm-terms-section">

    <div class="fm-terms-header">

        <span class="fm-terms-icon">
            <i data-lucide="shield-check"></i>
        </span>

        <div>
            <h3>Terms and Conditions</h3>

            <p>
                Please review our terms before creating your account.
            </p>
        </div>

    </div>

    <button
        type="button"
        class="fm-terms-open"
        id="fm-open-terms"
        aria-haspopup="dialog">

        <i data-lucide="file-text"></i>

        Read Terms and Conditions

        <i data-lucide="chevron-right"></i>

    </button>

    <label class="fm-terms-agreement">

        <input
            type="checkbox"
            name="terms"
            id="fm-terms-checkbox"
            value="1"
            aria-describedby="fm-terms-error"
            @checked(old('terms'))
            required>

        <span>
            I have read and agree to the
            <strong>Terms and Conditions</strong>
            of FixMoto.
        </span>

    </label>

    <small
        class="fm-terms-error"
        id="fm-terms-error"
        role="alert"
        @if(!$errors->has('terms')) hidden @endif>

        {{ $errors->first('terms')
            ?: 'You must accept the Terms and Conditions before continuing.' }}

    </small>

    <div
        class="fm-terms-success"
        id="fm-terms-success"
        role="status"
        hidden>

        Terms and Conditions accepted.

    </div>


    {{-- TERMS AND CONDITIONS MODAL --}}

    <dialog
        id="fm-terms-dialog"
        class="fm-terms-dialog"
        aria-labelledby="fm-terms-title">

        <div class="fm-terms-dialog-header">

            <div>

                <h2 id="fm-terms-title">
                    FixMoto Terms and Conditions
                </h2>

                <p>Version 1.0</p>

            </div>

            <button
                type="button"
                class="fm-terms-close"
                id="fm-close-terms"
                aria-label="Close Terms and Conditions">

                <i data-lucide="x"></i>

            </button>

        </div>


        <div class="fm-terms-body">

            <h3>1. Acceptance of Terms</h3>

            <p>
                By creating an account and using FixMoto,
                you agree to follow these Terms and Conditions.
                If you do not agree, do not proceed with
                registration.
            </p>


            <h3>2. Purpose of the Platform</h3>

            <p>
                FixMoto is a GPS-based platform designed
                to connect riders with mechanic shops
                for roadside assistance and scheduled
                vehicle repairs within Calapan City,
                Oriental Mindoro.
            </p>

            <p>
                Service availability depends on mechanic
                specialization, location, working schedules
                and current availability.
            </p>


            <h3>3. Account Registration and Security</h3>

            <ul>
                <li>
                    Users must provide accurate and
                    complete registration information.
                </li>

                <li>
                    Users must protect their passwords
                    and email verification codes.
                </li>

                <li>
                    Impersonation and fraudulent account
                    registration are prohibited.
                </li>

                <li>
                    Users must be legally eligible to
                    use the services or have the required
                    parent or guardian authorization.
                </li>
            </ul>


            <h3>4. Rider Responsibilities</h3>

            <ul>
                <li>
                    Provide accurate vehicle information
                    and service location.
                </li>

                <li>
                    Submit genuine roadside assistance
                    and appointment requests.
                </li>

                <li>
                    Select the appropriate service
                    for the vehicle problem.
                </li>

                <li>
                    Confirm mechanic arrival and repair
                    completion truthfully.
                </li>

                <li>
                    Treat mechanic shop personnel
                    respectfully.
                </li>
            </ul>


            <h3>5. Mechanic Shop Responsibilities</h3>

            <ul>
                <li>
                    Submit authentic identification
                    and required business documents.
                </li>

                <li>
                    Maintain accurate shop information
                    and GPS location.
                </li>

                <li>
                    Assign qualified mechanics based
                    on their specializations.
                </li>

                <li>
                    Update mechanic availability
                    and appointment schedules.
                </li>

                <li>
                    Provide professional and responsible
                    repair services.
                </li>

                <li>
                    Communicate estimated repair costs
                    before performing repairs.
                </li>
            </ul>


            <h3>6. Automatic Mechanic Dispatch</h3>

            <p>
                FixMoto uses location, shop availability
                and mechanic specialization to identify
                eligible service providers.
            </p>

            <p>
                Estimated travel and arrival times
                may change due to traffic, weather,
                road conditions and other circumstances.
                These estimates are not guaranteed.
            </p>


            <h3>7. Appointment Booking</h3>

            <ul>
                <li>
                    Appointments are subject to the
                    selected mechanic's availability.
                </li>

                <li>
                    An appointment is confirmed only
                    after acceptance by the mechanic shop.
                </li>

                <li>
                    Riders must respect confirmed
                    appointment dates and times.
                </li>

                <li>
                    Mechanic shops must communicate
                    necessary schedule changes.
                </li>
            </ul>


            <h3>8. Cancellation and Missed Appointments</h3>

            <p>
                Riders and mechanic shops may cancel
                eligible requests or appointments
                according to the system's cancellation
                rules.
            </p>

            <p>
                Valid cancellation reasons must be
                provided when required by the system.
                Repeated intentional misuse may be
                reviewed by the administrator.
            </p>


            <h3>9. Service Fees and Payments</h3>

            <p>
                Repair charges, replacement parts
                and other service costs should be
                discussed and agreed upon by the rider
                and mechanic shop before repair.
            </p>

            <p>
                FixMoto does not currently process
                online payments through the platform.
            </p>


            <h3>10. Personal Information and Privacy</h3>

            <p>
                FixMoto uses registration information,
                vehicle details, location information,
                verification documents and service
                records to support its operations.
            </p>

            <p>
                Information necessary for dispatch
                and appointment coordination may be
                shared with the relevant service provider.
            </p>

            <p>
                A separate Privacy Notice should explain
                data collection, retention, security,
                sharing and user privacy rights.
            </p>


            <h3>11. Prohibited Activities</h3>

            <ul>
                <li>Submitting fake service requests.</li>
                <li>Using fraudulent documents.</li>
                <li>Harassment or abusive behavior.</li>
                <li>Unauthorized access to other accounts.</li>
                <li>Misrepresentation of mechanic qualifications.</li>
                <li>Interference with system operations.</li>
            </ul>


            <h3>12. Account Suspension</h3>

            <p>
                The administrator may review reported
                violations and restrict or suspend
                accounts when justified by the findings.
                Users should have an opportunity to
                report errors or request a review.
            </p>


            <h3>13. Service Limitations and Safety</h3>

            <p>
                FixMoto facilitates service coordination.
                Repair services are performed by the
                assigned service provider.
            </p>

            <p>
                FixMoto is not an emergency response
                service. In situations involving immediate
                danger or serious injury, contact the
                appropriate emergency services.
            </p>

            <p>
                Nothing in these terms removes rights
                or responsibilities that cannot legally
                be excluded.
            </p>


            <h3>14. Changes to Terms and Conditions</h3>

            <p>
                These terms may be updated when system
                features or operating policies change.
                Users should be informed of material
                changes before they take effect.
            </p>


            <h3>15. Contact and Support</h3>

            <p>
                For account concerns, service complaints
                or questions regarding these terms,
                contact the authorized FixMoto
                administrator through the official
                support channel.
            </p>

        </div>


        <div class="fm-terms-dialog-footer">

            <button
                type="button"
                class="fm-terms-button secondary"
                id="fm-decline-terms">

                Close

            </button>

            <button
                type="button"
                class="fm-terms-button primary"
                id="fm-accept-terms">

                I Agree

            </button>

        </div>

    </dialog>

</section>


<script>
(function () {

    const checkbox = document.getElementById(
        'fm-terms-checkbox'
    );

    const dialog = document.getElementById(
        'fm-terms-dialog'
    );

    const openButton = document.getElementById(
        'fm-open-terms'
    );

    const closeButton = document.getElementById(
        'fm-close-terms'
    );

    const declineButton = document.getElementById(
        'fm-decline-terms'
    );

    const acceptButton = document.getElementById(
        'fm-accept-terms'
    );

    const error = document.getElementById(
        'fm-terms-error'
    );

    const success = document.getElementById(
        'fm-terms-success'
    );

    const form = document.getElementById(
        'registration-form'
    );

    if (!checkbox || !dialog || !form) {
        return;
    }


    function updateAgreement() {

        success.hidden = !checkbox.checked;

        if (checkbox.checked) {

            error.hidden = true;

            checkbox.removeAttribute('aria-invalid');

        }

    }


    openButton.addEventListener('click', () => {

        dialog.showModal();

    });


    closeButton.addEventListener('click', () => {

        dialog.close();

    });


    declineButton.addEventListener('click', () => {

        dialog.close();

    });


    acceptButton.addEventListener('click', () => {

        checkbox.checked = true;

        checkbox.dispatchEvent(
            new Event('change', {
                bubbles: true
            })
        );

        dialog.close();

    });


    checkbox.addEventListener(
        'change',
        updateAgreement
    );


    // Prevent registration if terms are not accepted.

    form.addEventListener('submit', event => {

        if (!checkbox.checked) {

            event.preventDefault();

            event.stopImmediatePropagation();

            error.hidden = false;

            checkbox.setAttribute(
                'aria-invalid',
                'true'
            );

            checkbox.focus();

            checkbox.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        }

    }, true);


    updateAgreement();

})();
</script>
