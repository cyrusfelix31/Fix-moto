document.addEventListener('DOMContentLoaded', () => {

    const form = document.getElementById('registration-form');

    if (!form) return;

    const role = () =>
        form.querySelector('input[name="role"]:checked')?.value || 'rider';

    const feedback = name =>
        form.querySelector(`[data-feedback-for="${CSS.escape(name)}"]`);

    const namePart = String.raw`\p{L}+(?:['â€™.-]\p{L}+)*\.?`;

    const namePattern = new RegExp(
        `^${namePart}(?:\\s+${namePart})+(?:,?\\s+(?:Jr\\.?|Sr\\.?|II|III|IV|V))?$`,
        'iu'
    );

    const emailPattern =
        /^[A-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[A-Z0-9](?:[A-Z0-9-]{0,61}[A-Z0-9])?(?:\.[A-Z0-9](?:[A-Z0-9-]{0,61}[A-Z0-9])?)+$/i;

    const phonePattern = /^09[0-9]{9}$/;

    let emailTimer = null;
    let emailController = null;
    let emailCheckVersion = 0;

    let lastCheckedEmail = '';
    let lastEmailResult = null;
    let lastCheckedAt = 0;

    let emailRetryAt = 0;
    let pendingEmail = '';
    let pendingRequest = null;

    let isSubmitting = false;

    /* ==========================================
       FIELD VALIDATION STATUS
       ========================================== */

    function renderField(
        input,
        message = '',
        valid = false,
        pending = false
    ) {

        const node = feedback(input.name);

        const invalid =
            Boolean(message) && !valid && !pending;

        if (node) {

            node.textContent = message;

            node.classList.toggle(
                'is-valid',
                Boolean(valid)
            );

            node.classList.toggle(
                'is-invalid',
                invalid
            );
        }

        input.classList.toggle(
            'is-valid',
            Boolean(valid)
        );

        input.classList.toggle(
            'is-invalid',
            invalid
        );

        if (invalid) {
            input.setAttribute('aria-invalid', 'true');
        } else {
            input.removeAttribute('aria-invalid');
        }
    }

    /* ==========================================
       FULL NAME VALIDATION
       ========================================== */

    function validateName(input, final = false) {

        const value = input.value
            .trim()
            .replace(/\s+/gu, ' ');

        if (!value) {

            renderField(
                input,
                final
                    ? 'Please enter your first and last name.'
                    : ''
            );

            return !final;
        }

        if (!namePattern.test(value)) {

            const onlyOneName =
                /^\p{L}+(?:['â€™.-]\p{L}+)*\.?$/u.test(value);

            const message = onlyOneName

                ? (
                    final
                        ? 'Please enter your first and last name.'
                        : ''
                )

                : 'Use letters, spaces, periods, hyphens, and apostrophes only.';

            renderField(input, message);

            return !message;
        }

        const core = value.replace(
            /,?\s+(?:Jr\.?|Sr\.?|II|III|IV|V)$/iu,
            ''
        );

        const parts = core.split(/\s+/u);

        const countLetters = part =>
            [...part.matchAll(/\p{L}/gu)].length;

        if (
            parts.length < 2
            || countLetters(parts[0]) < 2
            || countLetters(parts.at(-1)) < 2
        ) {

            renderField(
                input,
                final
                    ? 'Please enter your first and last name.'
                    : ''
            );

            return !final;
        }

        renderField(input, '', true);

        return true;
    }

    /* ==========================================
       CONTACT NUMBER VALIDATION
       ========================================== */

    function validatePhone(input, final = false) {

        if (input.disabled) {
            return true;
        }

        const value = input.value;
        let message = '';

        if (!value) {

            if (final && input.required) {
                message = 'Contact number is required.';
            }

        } else if (/[^0-9]/.test(value)) {

            message = 'Contact number must contain numbers only.';

        } else if (
            value.charAt(0) !== '0'
            || (
                value.length >= 2
                && !value.startsWith('09')
            )
        ) {

            message = 'Contact number must start with 09.';

        } else if (value.length !== 11) {

            message = 'Contact number must contain exactly 11 digits.';

        }

        const valid = /^09[0-9]{9}$/.test(value);

        renderField(
            input,
            message,
            valid
        );

        input.setCustomValidity(message);

        return !message;
    }

    /* ==========================================
       EMAIL REQUEST CANCELLATION
       ========================================== */

    function cancelEmailCheck() {

        clearTimeout(emailTimer);

        emailCheckVersion++;

        emailController?.abort();

        emailController = null;
        pendingRequest = null;
        pendingEmail = '';
    }

    /* ==========================================
       EMAIL VALIDATION
       ========================================== */

    async function validateEmail(input) {

        clearTimeout(emailTimer);

        const email = input.value.trim().toLowerCase();

        if (!email) {

            cancelEmailCheck();

            renderField(
                input,
                'Please enter an email address.'
            );

            return false;
        }

        if (!email.includes('@')) {

            cancelEmailCheck();

            renderField(
                input,
                'Invalid email address. Please include an @ symbol.'
            );

            return false;
        }

        if (
            !emailPattern.test(email)
            || input.validity.typeMismatch
        ) {

            cancelEmailCheck();

            renderField(
                input,
                'Please enter a valid email address.'
            );

            return false;
        }

        /* REUSE RECENT EMAIL CHECK */

        if (
            lastCheckedEmail === email
            && lastEmailResult !== null
            && Date.now() - lastCheckedAt < 15000
        ) {

            renderField(
                input,

                lastEmailResult
                    ? 'Email is not registered in FixMoto. OTP verification is required.'
                    : 'This email address is already registered.',

                lastEmailResult
            );

            return lastEmailResult;
        }

        /* PREVENT DUPLICATE ACTIVE REQUESTS */

        if (
            pendingRequest
            && pendingEmail === email
        ) {

            return pendingRequest;
        }

        /* HANDLE RATE LIMIT COOLDOWN */

        if (Date.now() < emailRetryAt) {

            const remaining = Math.ceil(
                (emailRetryAt - Date.now()) / 1000
            );

            renderField(
                input,
                `Please wait ${remaining} seconds before checking again.`,
                false,
                true
            );

            return false;
        }

        const version = ++emailCheckVersion;

        emailController?.abort();

        const controller = new AbortController();

        emailController = controller;
        pendingEmail = email;

        renderField(
            input,
            'Checking email...',
            false,
            true
        );

        const request = (async () => {

            try {

                const url = new URL(
                    input.dataset.emailCheckUrl,
                    window.location.origin
                );

                url.searchParams.set('email', email);

                const response = await fetch(url, {

                    method: 'GET',

                    credentials: 'same-origin',

                    cache: 'no-store',

                    signal: controller.signal,

                    headers: {
                        Accept: 'application/json'
                    }
                });

                if (
                    version !== emailCheckVersion
                    || input.value.trim().toLowerCase() !== email
                ) {

                    return false;
                }

                /* HANDLE 429 TOO MANY REQUESTS */

                if (response.status === 429) {

                    const retryAfter = Number(
                        response.headers.get('Retry-After')
                    );

                    const seconds =
                        Number.isFinite(retryAfter)
                        && retryAfter > 0
                            ? retryAfter
                            : 60;

                    emailRetryAt =
                        Date.now() + seconds * 1000;

                    renderField(
                        input,
                        `Too many email checks. Please wait ${seconds} seconds.`,
                        false,
                        true
                    );

                    return false;
                }

                if (!response.ok) {

    if (response.status === 422) {

        const result = await response.json();

        if (version !== emailCheckVersion) {
            return false;
        }

        renderField(
            input,
            result.errors?.email?.[0]
                || 'Please enter a valid email address.'
        );

        return false;
    }

    renderField(
        input,
        'Unable to check this email right now.'
    );

    return false;
}

                const result = await response.json();

                if (
                    version !== emailCheckVersion
                    || input.value.trim().toLowerCase() !== email
                ) {

                    return false;
                }

                const available =
                    result.available === true;

                lastCheckedEmail = email;
                lastEmailResult = available;
                lastCheckedAt = Date.now();

                renderField(

                    input,

                    available

                        ? 'Email is not registered in FixMoto. OTP verification is required.'

                        : (
                            result.message
                            || 'This email address is already registered.'
                        ),

                    available
                );

                return available;

            } catch (error) {

                if (
                    error.name !== 'AbortError'
                    && version === emailCheckVersion
                ) {

                    renderField(
                        input,
                        'Unable to check this email right now.'
                    );
                }

                return false;

            } finally {

                if (version === emailCheckVersion) {

                    pendingRequest = null;
                    pendingEmail = '';
                    emailController = null;
                }
            }

        })();

        pendingRequest = request;

        return request;
    }

    /* ==========================================
       DOCUMENT EXPIRATION VALIDATION
       ========================================== */

    function validateExpiration(
        input,
        final = false
    ) {

        const value = input.value;

        let message = '';

        if (
            !value
            && input.required
            && final
        ) {

            message =
                'Enter this documentâ€™s expiration date.';

        } else if (value) {

            const match =
                /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);

            const date =
                match
                    ? new Date(`${value}T00:00:00`)
                    : null;

            const calendarDate = date

                ? `${date.getFullYear()}-${String(
                    date.getMonth() + 1
                ).padStart(2, '0')}-${String(
                    date.getDate()
                ).padStart(2, '0')}`

                : null;

            if (
                !match
                || !date
                || Number.isNaN(date.getTime())
                || calendarDate !== value
            ) {

                message =
                    'Enter a valid date with a four-digit year.';

            } else {

                const today = new Date();

                today.setHours(0, 0, 0, 0);

                const max = new Date(today);

                max.setFullYear(
                    max.getFullYear()
                    + Number(
                        window.FixMotoRegistrationConfig
                            ?.maxDocumentYears || 20
                    )
                );

                const toDateString = dateValue =>
                    `${dateValue.getFullYear()}-${String(
                        dateValue.getMonth() + 1
                    ).padStart(2, '0')}-${String(
                        dateValue.getDate()
                    ).padStart(2, '0')}`;

                if (value < toDateString(today)) {

                    message =
                        'This document has expired.';

                } else if (
                    value > toDateString(max)
                ) {

                    message =
                        `Choose a date within ${max.getFullYear()}.`;
                }
            }
        }

        renderField(
            input,
            message,
            Boolean(value) && !message
        );

        return !message;
    }

    /* ==========================================
       PASSWORD VALIDATION
       ========================================== */

    function validatePassword() {

        const password = form.querySelector(
            '[data-registration-password]'
        );

        const confirmation = form.querySelector(
            '[data-registration-password-confirmation]'
        );

        if (
            !password
            || !confirmation
            || password.disabled
        ) {

            return true;
        }

        const passwordError =

            password.value.length < 8

                ? 'Use at least 8 characters.'

                : '';

        const confirmationError =

            !confirmation.value

                ? 'Confirm your password.'

                : confirmation.value !== password.value

                    ? 'Passwords do not match.'

                    : '';

        renderField(
            password,
            passwordError,
            !passwordError
        );

        renderField(
            confirmation,
            confirmationError,
            !confirmationError
        );

        return !passwordError && !confirmationError;
    }

    /* ==========================================
       STRICT CONTACT NUMBER VALIDATION
       ========================================== */

    form.querySelectorAll(
        '[data-registration-phone]'
    ).forEach(input => {

        input.setAttribute('maxlength', '11');
        input.setAttribute('minlength', '11');
        input.setAttribute('inputmode', 'numeric');
        input.setAttribute('pattern', '09[0-9]{9}');

        function getPhoneInputError(value) {

            if (/[^0-9]/.test(value)) {

                return 'Contact number must contain numbers only.';

            }

            if (value.length > 11) {

                return 'Contact number cannot exceed 11 digits.';

            }

            if (
                value.length > 0
                && value.charAt(0) !== '0'
            ) {

                return 'Contact number must start with 09.';

            }

            if (
                value.length >= 2
                && !value.startsWith('09')
            ) {

                return 'Contact number must start with 09.';

            }

            return '';
        }

        /* PREVENT INVALID TYPED CONTACT NUMBER */

        input.addEventListener('beforeinput', event => {

            if (
                event.inputType?.startsWith('delete')
                || event.data == null
            ) {
                return;
            }

            const current = input.value;

            const start =
                input.selectionStart ?? current.length;

            const end =
                input.selectionEnd ?? start;

            const next =
                current.slice(0, start)
                + event.data
                + current.slice(end);

            const message = getPhoneInputError(next);

            if (message) {

                event.preventDefault();

                renderField(input, message);

            }

        });

        /* PREVENT INVALID PASTED CONTACT NUMBER */

        input.addEventListener('paste', event => {

            const pasted =
                event.clipboardData?.getData('text') ?? '';

            const start =
                input.selectionStart ?? input.value.length;

            const end =
                input.selectionEnd ?? start;

            const next =
                input.value.slice(0, start)
                + pasted
                + input.value.slice(end);

            const message = getPhoneInputError(next);

            if (message) {

                event.preventDefault();

                renderField(input, message);

            }

        });

    });

    /* ==========================================
       REAL-TIME FIELD VALIDATION
       ========================================== */

    form.addEventListener('input', event => {

        const input = event.target;

        if (!(input instanceof HTMLInputElement)) {

            return;
        }

        if (
            input.matches('[data-registration-name]')
        ) {

            validateName(input);

        } else if (
            input.matches('[data-registration-phone]')
        ) {

            validatePhone(input);

        } else if (
            input.matches('[data-registration-email]')
        ) {

            cancelEmailCheck();

            renderField(input);

            const email = input.value.trim();

            if (!email) {

                return;
            }

            if (
                emailPattern.test(email)
                && !input.validity.typeMismatch
            ) {

                emailTimer = setTimeout(
                    () => validateEmail(input),
                    1000
                );
            }

        } else if (
            input.matches('[data-registration-expiration]')
        ) {

            validateExpiration(input);

        } else if (
            input.matches(
                '[data-registration-password], [data-registration-password-confirmation]'
            )
        ) {

            validatePassword();
        }
    });

    /* ==========================================
       VALIDATION WHEN LEAVING A FIELD
       ========================================== */

    form.addEventListener('blur', event => {

        const input = event.target;

        if (
            !(input instanceof HTMLInputElement)
            || input.disabled
        ) {

            return;
        }

        if (
            input.matches('[data-registration-phone]')
        ) {

            validatePhone(input, true);

        } else if (
            input.matches('[data-registration-email]')
        ) {

            clearTimeout(emailTimer);

            validateEmail(input);

        } else if (
            input.matches('[data-registration-name]')
        ) {

            validateName(input, true);

        } else if (
            input.matches('[data-registration-expiration]')
        ) {

            validateExpiration(input, true);

        } else if (
            input.matches(
                '[data-registration-password], [data-registration-password-confirmation]'
            )
        ) {

            validatePassword();
        }

    }, true);

    /* ==========================================
       REGISTRATION FORM SUBMISSION
       ========================================== */

    form.addEventListener('submit', async event => {

        event.preventDefault();

        if (isSubmitting) {

            return;
        }

        isSubmitting = true;

        clearTimeout(emailTimer);

        const submit = form.querySelector(
            '#registration-submit'
        );

        const originalText = submit?.textContent;

        if (submit) {

            submit.disabled = true;
            submit.textContent = 'Checking...';
        }

        let submittingToServer = false;

        try {

            const email = form.querySelector(
                '[data-registration-email]'
            );

            const namesValid = [

                ...form.querySelectorAll(
                    '[data-registration-name]'
                )

            ].map(input =>
                validateName(input, true)
            ).every(Boolean);

            const phonesValid = [

                ...form.querySelectorAll(
                    '[data-registration-phone]'
                )

            ].filter(input =>
                !input.disabled
                && (input.required || input.value)

            ).map(input =>
                validatePhone(input, true)

            ).every(Boolean);

            const datesValid = [

                ...form.querySelectorAll(
                    '[data-registration-expiration]'
                )

            ].filter(input =>
                !input.disabled

            ).map(input =>
                validateExpiration(input, true)

            ).every(Boolean);

            const passwordsValid = validatePassword();

            const shopRequiredMissing =

                role() === 'mechanic'

                && (

                    !form.querySelector(
                        '[name="shop_name"]'
                    )?.value.trim()

                    || !form.querySelector(
                        '[name="service_address"]'
                    )?.value.trim()
                );

            const locationMissing =

                role() === 'mechanic'

                && (

                    !form.querySelector(
                        '[name="latitude"]'
                    )?.value

                    || !form.querySelector(
                        '[name="longitude"]'
                    )?.value
                );

            const formFieldsValid =
                form.reportValidity();

            if (

                !namesValid

                || !phonesValid

                || !datesValid

                || !passwordsValid

                || shopRequiredMissing

                || locationMissing

                || !formFieldsValid
            ) {

                form.querySelector(
                    '.is-invalid'
                )?.scrollIntoView({

                    behavior: 'smooth',

                    block: 'center'
                });

                if (locationMissing) {

                    document.getElementById(
                        'open-shop-map'
                    )?.click();
                }

                return;
            }

            const checkedEmail =
                email?.value.trim().toLowerCase();

            const emailValid =
                email
                    ? await validateEmail(email)
                    : false;

            if (
                !emailValid
                || email.value.trim().toLowerCase() !== checkedEmail
            ) {

                email?.focus();

                return;
            }

            if (!form.reportValidity()) {

                return;
            }

            if (submit) {

                submit.textContent = 'Submitting...';
            }

            HTMLFormElement.prototype.submit.call(form);

            submittingToServer = true;

        } finally {

            if (!submittingToServer) {

                isSubmitting = false;

                if (submit) {

                    submit.disabled = false;

                    submit.textContent = originalText;
                }
            }
        }
    });

    /* ==========================================
       OTP VERIFICATION MODAL
       ========================================== */

    const otpDialog = document.getElementById(
        'registration-otp-dialog'
    );

    if (
        otpDialog?.dataset.challenge
        && !otpDialog.open
    ) {

        otpDialog.showModal();

        window.lucide?.createIcons();

        document.getElementById(
            'registration-otp-code'
        )?.focus();
    }

    /* ==========================================
       OTP INPUT - NUMBERS ONLY
       ========================================== */

    const otpInput = document.getElementById(
        'registration-otp-code'
    );

    otpInput?.addEventListener('input', () => {

        otpInput.value = otpInput.value

            .replace(/[^0-9]/g, '')

            .slice(
                0,
                otpInput.maxLength > 0
                    ? otpInput.maxLength
                    : 6
            );
    });

    /* ==========================================
       PREVENT DUPLICATE OTP VERIFICATION
       ========================================== */

    const verifyForm = otpInput?.closest('form');

    let verifying = false;

    verifyForm?.addEventListener('submit', event => {

        if (verifying) {

            event.preventDefault();

            return;
        }

        verifying = true;

        const verifyButton =
            verifyForm.querySelector('[type="submit"]');

        if (verifyButton) {

            verifyButton.disabled = true;

            verifyButton.textContent = 'Verifying...';
        }
    });

    /* ==========================================
       OTP RESEND COUNTDOWN
       ========================================== */

    const resendButton = document.getElementById(
        'registration-resend-otp'
    );

    const countdown = document.getElementById(
        'registration-resend-countdown'
    );

    const seconds = Number(
        otpDialog?.dataset.resendSeconds || 0
    );

    const resendAt = Date.now()

        + Math.max(
            0,
            Number.isFinite(seconds) ? seconds : 0
        ) * 1000;

    let resendSubmitting = false;

    const tick = () => {

        if (!resendButton || !countdown) {

            return;
        }

        const remaining = Math.max(

            0,

            Math.ceil(
                (resendAt - Date.now()) / 1000
            )
        );

        resendButton.disabled =
            resendSubmitting || remaining > 0;

        countdown.textContent =

            resendSubmitting

                ? 'Requesting a new code...'

                : remaining > 0

                    ? `Resend available in ${remaining}s`

                    : 'You can request a new code.';
    };

    if (resendButton) {

        tick();

        window.setInterval(tick, 1000);

        resendButton.closest('form')

            ?.addEventListener('submit', event => {

                if (
                    resendSubmitting
                    || Date.now() < resendAt
                ) {

                    event.preventDefault();

                    return;
                }

                resendSubmitting = true;

                resendButton.disabled = true;

                resendButton.textContent = 'Sending...';

                tick();
            });
    }

    /* ==========================================
       CLOSE OTP MODAL
       ========================================== */

    document.getElementById(
        'close-registration-otp'
    )?.addEventListener('click', () => {

        otpDialog?.close();

const emailInput = form.querySelector(
    '[data-registration-email]'
);

if (emailInput) {
    emailInput.focus();
    emailInput.select();
}
    });

});
