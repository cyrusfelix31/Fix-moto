{{-- FM_VEHICLE_CONFIRMATION_MODAL --}}

@once

<style>

#fm-vehicle-dialog {
    position: fixed !important;
    inset: 0 !important;
    width: calc(100% - 32px) !important;
    max-width: 460px !important;
    max-height: calc(100vh - 32px);
    height: fit-content;
    margin: auto !important;
    padding: 0 !important;
    border: 1px solid #e5e7eb;
    border-radius: 22px;
    background: #ffffff;
    color: #171717;
    box-shadow: 0 24px 80px rgba(0,0,0,.24);
    overflow: auto;
}

#fm-vehicle-dialog:not([open]) {
    display: none !important;
}

#fm-vehicle-dialog[open] {
    display: block !important;
    animation: fmVehicleAppear .18s ease-out;
}

#fm-vehicle-dialog::backdrop {
    background: rgba(15,23,42,.58);
    backdrop-filter: blur(4px);
}

@keyframes fmVehicleAppear {
    from {
        opacity: 0;
        transform: translateY(10px) scale(.98);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

#fm-vehicle-dialog * {
    box-sizing: border-box;
}

#fm-vehicle-dialog .fm-vd-content {
    padding: 26px;
}

#fm-vehicle-dialog .fm-vd-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

#fm-vehicle-dialog .fm-vd-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 58px;
    height: 58px;
    border-radius: 17px;
    background: #fff0f0;
    color: #c50912;
}

#fm-vehicle-dialog .fm-vd-icon svg {
    width: 28px !important;
    height: 28px !important;
    flex-shrink: 0;
}

#fm-vehicle-dialog .fm-vd-close {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    padding: 0;
    border: 0;
    border-radius: 9px;
    background: #f3f4f6;
    color: #64748b;
    font-size: 23px;
    line-height: 1;
    cursor: pointer;
}

#fm-vehicle-dialog .fm-vd-title {
    margin: 0 0 10px;
    font-size: 23px;
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: -.4px;
    color: #171717;
}

#fm-vehicle-dialog .fm-vd-description {
    margin: 0 0 18px;
    font-size: 14px;
    color: #64748b;
    line-height: 1.7;
}

#fm-vehicle-dialog .fm-vd-vehicle {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 16px;
    margin-bottom: 18px;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
    background: #f8fafc;
}

#fm-vehicle-dialog .fm-vd-car-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 11px;
    background: #ffffff;
    color: #c50912;
}

#fm-vehicle-dialog .fm-vd-car-icon svg {
    width: 22px !important;
    height: 22px !important;
}

#fm-vehicle-dialog .fm-vd-name {
    display: block;
    font-size: 15px;
    font-weight: 750;
    color: #171717;
    overflow-wrap: anywhere;
}

#fm-vehicle-dialog .fm-vd-plate {
    display: block;
    margin-top: 4px;
    color: #64748b;
    font-size: 12px;
    overflow-wrap: anywhere;
}

#fm-vehicle-dialog .fm-vd-notice {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 13px;
    color: #64748b;
    line-height: 1.7;
}

#fm-vehicle-dialog .fm-vd-notice svg {
    width: 18px !important;
    height: 18px !important;
    flex-shrink: 0;
    margin-top: 2px;
}

#fm-vehicle-dialog .fm-vd-actions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 11px;
    margin-top: 24px;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

#fm-vehicle-dialog .fm-vd-button {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    min-height: 46px;
    padding: 11px 12px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 750;
    line-height: 1.4;
    cursor: pointer;
    transition: background .15s ease;
}

#fm-vehicle-dialog .fm-vd-cancel {
    background: #ffffff;
    color: #334155;
    border: 1px solid #d1d5db;
}

#fm-vehicle-dialog .fm-vd-cancel:hover {
    background: #f3f4f6;
}

#fm-vehicle-dialog .fm-vd-confirm {
    background: #c50912;
    color: #ffffff !important;
    border: 1px solid #c50912;
}

#fm-vehicle-dialog .fm-vd-confirm:hover {
    background: #a50810;
}

#fm-vehicle-dialog .fm-vd-button:focus-visible,
#fm-vehicle-dialog .fm-vd-close:focus-visible {
    outline: 3px solid #94a3b8;
    outline-offset: 3px;
}

/* RESTORE MODE */

#fm-vehicle-dialog[data-mode="restore"] .fm-vd-icon {
    color: #15803d;
    background: #dcfce7;
}

#fm-vehicle-dialog[data-mode="restore"] .fm-vd-confirm {
    background: #15803d;
    border-color: #15803d;
}

#fm-vehicle-dialog[data-mode="restore"] .fm-vd-confirm:hover {
    background: #166534;
}

/* MOBILE RESPONSIVE */

@media (max-width: 480px) {

    #fm-vehicle-dialog .fm-vd-content {
        padding: 20px;
    }

    #fm-vehicle-dialog .fm-vd-title {
        font-size: 21px;
    }

    #fm-vehicle-dialog .fm-vd-actions {
        gap: 8px;
    }

    #fm-vehicle-dialog .fm-vd-button {
        font-size: 12px;
    }
}

@media (prefers-reduced-motion: reduce) {

    #fm-vehicle-dialog[open] {
        animation: none;
    }

    #fm-vehicle-dialog .fm-vd-button {
        transition: none;
    }
}

</style>

<dialog
    id="fm-vehicle-dialog"
    aria-labelledby="fm-vd-title"
    aria-describedby="fm-vd-description fm-vd-notice"
    data-mode="archive"
>

    <div class="fm-vd-content">

        <div class="fm-vd-header">

            <div class="fm-vd-icon">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <rect x="3" y="3" width="18" height="5" rx="1"/>
                    <path d="M5 8v12h14V8"/>
                    <path d="M10 12h4"/>
                </svg>

            </div>

            <button
                type="button"
                class="fm-vd-close"
                id="fm-vd-close"
                aria-label="Close confirmation"
            >
                &times;
            </button>

        </div>

        <h2 class="fm-vd-title" id="fm-vd-title">
            Archive vehicle?
        </h2>

        <p
            class="fm-vd-description"
            id="fm-vd-description"
        >
            Are you sure you want to archive this vehicle?
        </p>

        <div class="fm-vd-vehicle">

            <div class="fm-vd-car-icon">

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="m5 10 2-5h10l2 5"/>
                    <rect x="3" y="10" width="18" height="8" rx="2"/>
                    <path d="M5 18v2M19 18v2M7 14h2M15 14h2"/>
                </svg>

            </div>

            <div>

                <strong
                    class="fm-vd-name"
                    id="fm-vd-name"
                >
                    Selected vehicle
                </strong>

                <span
                    class="fm-vd-plate"
                    id="fm-vd-plate"
                ></span>

            </div>

        </div>

        <div class="fm-vd-notice">

            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                aria-hidden="true"
            >
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v5M12 7h.01"/>
            </svg>

            <div id="fm-vd-notice">
                Your service history will be retained.
                You can restore this vehicle anytime.
            </div>

        </div>

        <div class="fm-vd-actions">

            <button
                type="button"
                id="fm-vd-cancel"
                class="fm-vd-button fm-vd-cancel"
                autofocus
            >
                Cancel
            </button>

            <button
                type="button"
                id="fm-vd-confirm"
                class="fm-vd-button fm-vd-confirm"
            >
                Archive Vehicle
            </button>

        </div>

    </div>

</dialog>

<script>

(function () {

    const dialog = document.getElementById(
        'fm-vehicle-dialog'
    );

    if (!dialog || dialog.dataset.initialized) {
        return;
    }

    dialog.dataset.initialized = 'true';

    const title = document.getElementById('fm-vd-title');
    const description = document.getElementById('fm-vd-description');
    const name = document.getElementById('fm-vd-name');
    const plate = document.getElementById('fm-vd-plate');
    const notice = document.getElementById('fm-vd-notice');

    const confirmButton = document.getElementById('fm-vd-confirm');
    const cancelButton = document.getElementById('fm-vd-cancel');
    const closeButton = document.getElementById('fm-vd-close');

    let pendingForm = null;
    let pendingSubmitter = null;
    let previousOverflow = '';

    const approvedForms = new WeakSet();

    // ==========================================
    // OPEN ARCHIVE OR RESTORE MODAL
    // ==========================================

    document.addEventListener('submit', function (event) {

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (!form.matches('form[data-fm-vehicle-confirm]')) {
            return;
        }

        if (approvedForms.has(form)) {

            approvedForms.delete(form);

            return;
        }

        event.preventDefault();

        if (dialog.open) {
            return;
        }

        const mode = form.dataset.fmVehicleConfirm;

        const restore = mode === 'restore';

        pendingForm = form;
        pendingSubmitter = event.submitter || null;

        dialog.dataset.mode = restore
            ? 'restore'
            : 'archive';

        title.textContent = restore
            ? 'Restore vehicle?'
            : 'Archive vehicle?';

        description.textContent = restore

            ? 'Do you want to restore this vehicle to your active vehicles?'

            : 'Are you sure you want to archive this vehicle?';

        name.textContent =
            form.dataset.fmVehicleName
            || 'Selected vehicle';

        plate.textContent =
            form.dataset.fmVehiclePlate
            || 'No plate number';

        notice.textContent = restore

            ? 'This vehicle will become active again. All previous service records will remain available.'

            : 'Your service history will be retained. You can restore this vehicle from Archived Vehicles anytime.';

        confirmButton.textContent = restore
            ? 'Restore Vehicle'
            : 'Archive Vehicle';

        previousOverflow = document.body.style.overflow;

        dialog.showModal();

        document.body.style.overflow = 'hidden';

        cancelButton.focus();

    });

    // ==========================================
    // CANCEL CONFIRMATION
    // ==========================================

    function closeModal() {

        pendingForm = null;
        pendingSubmitter = null;

        if (dialog.open) {
            dialog.close();
        }

        document.body.style.overflow = previousOverflow;
    }

    cancelButton.addEventListener('click', closeModal);

    closeButton.addEventListener('click', closeModal);

    dialog.addEventListener('cancel', function (event) {

        event.preventDefault();

        closeModal();

    });

    // Click outside the modal.

    dialog.addEventListener('click', function (event) {

        if (event.target === dialog) {

            const rect = dialog.getBoundingClientRect();

            const outside =
                event.clientX < rect.left
                || event.clientX > rect.right
                || event.clientY < rect.top
                || event.clientY > rect.bottom;

            if (outside) {
                closeModal();
            }
        }

    });

    // ==========================================
    // CONFIRM EXISTING FORM SUBMISSION
    // ==========================================

    confirmButton.addEventListener('click', function () {

        if (!pendingForm) {
            return;
        }

        const form = pendingForm;
        const submitter = pendingSubmitter;

        closeModal();

        approvedForms.add(form);

        try {

            if (submitter && submitter.form === form) {

                form.requestSubmit(submitter);

            } else {

                form.requestSubmit();

            }

        } finally {

            approvedForms.delete(form);

        }

    });

})();

</script>

@endonce