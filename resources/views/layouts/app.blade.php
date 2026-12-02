
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <link rel="icon"
          type="image/svg+xml"
          href="{{ asset('images/fixmoto-mark.svg') }}?v=4">

    <title>@yield('title', 'FIXMOTO')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>


    {{-- CUSTOM CONFIRMATION MODAL DESIGN --}}

    <style>

        .fm-confirm-modal {
            position: fixed;
            inset: 0;
            margin: auto;
            width: min(525px, calc(100% - 32px));
            max-height: calc(100dvh - 32px);
            overflow-y: auto;
            padding: 40px 33px 33px;
            border: 1px solid #e5e7eb;
            border-radius: 22px;
            background: #ffffff;
            color: #202925;
            text-align: center;
            font-family: Inter, Segoe UI, Arial, sans-serif;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.20);
        }

        .fm-confirm-modal[open] {
            animation: fm-modal-enter 0.22s ease-out;
        }

        .fm-confirm-modal::backdrop {
            background: rgba(25, 40, 34, 0.58);
            backdrop-filter: blur(4px);
        }

        .fm-confirm-close {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #747d78;
            padding: 0;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .fm-confirm-close:hover {
            background: #f0f2f1;
            color: #202925;
        }

        .fm-confirm-close svg {
            width: 20px;
            height: 20px;
        }

        .fm-confirm-icon {
            width: 74px;
            height: 74px;
            margin: 0 auto 24px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e5f1eb;
            color: #145740;
        }

        .fm-confirm-icon svg {
            width: 34px;
            height: 34px;
            stroke-width: 2;
        }

        .fm-confirm-title {
            margin: 0 0 16px;
            font-size: 24px;
            font-weight: 750;
            line-height: 1.35;
            color: #202925;
        }

        .fm-confirm-message {
            margin: 0 0 30px;
            color: #737b77;
            font-size: 16px;
            font-weight: 400;
            line-height: 1.8;
            overflow-wrap: anywhere;
        }

        .fm-confirm-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .fm-confirm-cancel,
        .fm-confirm-submit {
            width: 100%;
            min-height: 56px;
            padding: 12px 16px;
            border-radius: 12px;
            font-family: inherit;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition:
                background 0.18s ease,
                border-color 0.18s ease,
                transform 0.18s ease;
        }

        .fm-confirm-cancel {
            border: 1px solid #d7deda;
            background: #ffffff;
            color: #35443d;
        }

        .fm-confirm-cancel:hover {
            background: #f4f6f5;
            border-color: #aebcb4;
        }

        .fm-confirm-submit {
            border: 1px solid #145740;
            background: #145740;
            color: #ffffff;
        }

        .fm-confirm-submit:hover {
            background: #0e4532;
            border-color: #0e4532;
        }

        .fm-confirm-cancel:active,
        .fm-confirm-submit:active {
            transform: scale(0.98);
        }

        .fm-confirm-submit:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .fm-confirm-modal button:focus-visible {
            outline: 3px solid #98b8a7;
            outline-offset: 3px;
        }

        /* DECLINE AND DESTRUCTIVE ACTIONS */

        .fm-confirm-modal.is-danger .fm-confirm-icon {
            background: #fce8e8;
            color: #b91c1c;
        }

        .fm-confirm-modal.is-danger .fm-confirm-submit {
            background: #b91c1c;
            border-color: #b91c1c;
        }

        .fm-confirm-modal.is-danger .fm-confirm-submit:hover {
            background: #991b1b;
            border-color: #991b1b;
        }

        /* MODAL ANIMATION */

        @keyframes fm-modal-enter {

            from {
                opacity: 0;
                transform: translateY(12px) scale(0.96);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

        }

        /* RESPONSIVE MOBILE DESIGN */

        @media (max-width: 520px) {

            .fm-confirm-modal {
                padding: 36px 22px 24px;
                border-radius: 18px;
            }

            .fm-confirm-icon {
                width: 65px;
                height: 65px;
            }

            .fm-confirm-title {
                font-size: 21px;
            }

            .fm-confirm-message {
                font-size: 14px;
                line-height: 1.7;
            }

            .fm-confirm-actions {
                gap: 10px;
            }

            .fm-confirm-cancel,
            .fm-confirm-submit {
                min-height: 50px;
                font-size: 14px;
            }

        }

        @media (prefers-reduced-motion: reduce) {

            .fm-confirm-modal[open] {
                animation: none;
            }

            .fm-confirm-modal button {
                transition: none;
            }

        }

    </style>

</head>

<body>

<div class="app-shell">

    @auth

        <aside class="sidebar role-sidebar">

            <a class="brand"
               href="{{ route(auth()->user()->role . '.dashboard') }}"
               aria-label="FixMoto dashboard">

                <span class="admin-brand-tile">

                    <img class="fixmoto-logo"
                         src="{{ asset('images/fixmoto-sidebar-logo.png') }}?v=1"
                         alt="FixMoto">

                </span>

            </a>

            <nav>

                <a href="{{ route(auth()->user()->role . '.dashboard') }}"
                   class="nav-link {{ request()->routeIs(auth()->user()->role . '.dashboard') ? 'active' : '' }}">

                    <i data-lucide="layout-dashboard"></i>

                    <span>Dashboard</span>

                </a>


                {{-- RIDER NAVIGATION --}}

                @if(auth()->user()->role === 'rider')

                    <a href="{{ route('rider.vehicles.index') }}"
                       class="nav-link {{ request()->routeIs('rider.vehicles.*') ? 'active' : '' }}">

                        <i data-lucide="car"></i>

                        <span>Vehicles</span>

                    </a>

                    <a href="{{ route('rider.request-help') }}"
                       class="nav-link {{ request()->routeIs('rider.request-help') ? 'active' : '' }}">

                        <i data-lucide="siren"></i>

                        <span>Request Help</span>

                    </a>

                    <a href="{{ route('rider.history') }}"
                       class="nav-link {{ request()->routeIs('rider.history', 'rider.requests.show') ? 'active' : '' }}">

                        <i data-lucide="history"></i>

                        <span>History</span>

                    </a>


                {{-- MECHANIC NAVIGATION --}}

                @elseif(auth()->user()->role === 'mechanic')

                    <a href="{{ route('mechanic.shop-requests') }}"
                       class="nav-link {{ request()->routeIs('mechanic.shop-requests') ? 'active' : '' }}">

                        <i data-lucide="briefcase"></i>

                        <span>Shop requests</span>

                    </a>

                    <a href="{{ route('mechanic.team') }}"
                       class="nav-link {{ request()->routeIs('mechanic.team') ? 'active' : '' }}">

                        <i data-lucide="users"></i>

                        <span>Mechanic team</span>

                    </a>

                    <a href="{{ route('mechanic.shop-profile') }}"
                       class="nav-link {{ request()->routeIs('mechanic.shop-profile') ? 'active' : '' }}">

                        <i data-lucide="map-pin"></i>

                        <span>Shop profile</span>

                    </a>


                {{-- ADMIN NAVIGATION --}}

                @else

                    <a href="{{ route('admin.users-mechanics') }}"
                       class="nav-link">

                        <i data-lucide="building-2"></i>

                        <span>Mechanic shops</span>

                    </a>

                    <a href="#requests"
                       class="nav-link">

                        <i data-lucide="radio"></i>

                        <span>Requests</span>

                    </a>

                @endif

            </nav>


            {{-- LOGOUT --}}

            <form method="POST"
                  action="{{ route('logout') }}"
                  class="logout-form">

                @csrf

                <button type="submit"
                        class="nav-link logout">

                    <i data-lucide="log-out"></i>

                    <span>Log out</span>

                </button>

            </form>

        </aside>

    @endauth


    {{-- MAIN CONTENT --}}

    <main class="@auth dashboard-main @else auth-main @endauth">

        @auth

            <header class="topbar">

                <button class="menu-button"
                        type="button"
                        onclick="document.querySelector('.sidebar').classList.toggle('open')"
                        aria-label="Open menu">

                    <i data-lucide="menu"></i>

                </button>

                <div>

                    <p class="eyebrow">
                        FIXMOTO
                    </p>

                    <h1>
                        @yield('page_title')
                    </h1>

                </div>


                {{-- PROFILE INFORMATION --}}

                <div class="profile-chip">

                    @if(auth()->user()->role === 'mechanic')

                        @if(auth()->user()->avatar_path)

                            <img src="{{ Storage::disk('public')->url(auth()->user()->avatar_path) }}"
                                 alt="{{ auth()->user()->name }} profile photo">

                        @else

                            <img src="{{ asset('images/default-profile-avatar.svg') }}"
                                 alt="Default profile avatar">

                        @endif

                    @else

                        <span>

                            {{ substr(auth()->user()->name, 0, 1) }}

                        </span>

                    @endif

                    <div>

                        @if(auth()->user()->role === 'mechanic')

                            <strong class="shop-name-visible"
                                    title="{{ auth()->user()->mechanicProfile?->shop_name }}">

                                {{ auth()->user()->mechanicProfile?->shop_name ?: 'Mechanic shop' }}

                            </strong>

                            <small>

                                {{ auth()->user()->name }}

                                · Mechanic shop

                            </small>

                        @else

                            <strong>

                                {{ auth()->user()->name }}

                            </strong>

                            <small>

                                {{ ucfirst(auth()->user()->role) }}

                            </small>

                        @endif

                    </div>

                </div>

            </header>


            {{-- MECHANIC VERIFICATION NOTIFICATIONS --}}

            @if(auth()->user()->role === 'mechanic')

                @php
                    $verificationNotices = auth()->user()
                        ->notifications()
                        ->latest()
                        ->limit(3)
                        ->get();
                @endphp

                @if($verificationNotices->isNotEmpty())

                    <aside class="mechanic-verification-notices"
                           aria-label="Verification updates">

                        <strong>

                            Verification updates

                        </strong>

                        @foreach($verificationNotices as $notice)

                            <p>

                                {{ $notice->data['message'] ?? 'Your verification status was updated.' }}

                            </p>

                        @endforeach

                    </aside>

                @endif

            @endif

        @endauth


        {{-- SESSION MESSAGES --}}

        @if(session('success'))

            <div class="alert success">

                {{ session('success') }}

            </div>

        @endif

        @if(session('warning'))

            <div class="alert warning">

                {{ session('warning') }}

            </div>

        @endif


        {{-- PAGE CONTENT --}}

        @yield('content')

    </main>

</div>


{{-- =========================================
     REUSABLE CUSTOM CONFIRMATION MODAL
========================================= --}}

<dialog id="fixmotoConfirmModal"
        class="fm-confirm-modal"
        aria-labelledby="fmConfirmTitle"
        aria-describedby="fmConfirmMessage">

    <button type="button"
            class="fm-confirm-close"
            id="fmConfirmClose"
            aria-label="Close confirmation">

        <i data-lucide="x"></i>

    </button>


    <div class="fm-confirm-icon"
         id="fmConfirmIcon">

        <i data-lucide="clipboard-check"></i>

    </div>


    <h2 class="fm-confirm-title"
        id="fmConfirmTitle">

        Confirm Action?

    </h2>


    <p class="fm-confirm-message"
       id="fmConfirmMessage">

        Are you sure you want to continue?

    </p>


    <div class="fm-confirm-actions">

        <button type="button"
                class="fm-confirm-cancel"
                id="fmConfirmCancel"
                autofocus>

            Cancel

        </button>

        <button type="button"
                class="fm-confirm-submit"
                id="fmConfirmSubmit">

            Confirm

        </button>

    </div>

</dialog>


{{-- INITIALIZE LUCIDE ICONS --}}

<script>

    window.lucide?.createIcons();

</script>


{{-- =========================================
     CUSTOM CONFIRMATION MODAL FUNCTIONALITY
========================================= --}}

<script>

    (() => {

        const modal = document.getElementById(
            'fixmotoConfirmModal'
        );

        const modalTitle = document.getElementById(
            'fmConfirmTitle'
        );

        const modalMessage = document.getElementById(
            'fmConfirmMessage'
        );

        const modalIcon = document.getElementById(
            'fmConfirmIcon'
        );

        const confirmButton = document.getElementById(
            'fmConfirmSubmit'
        );

        const cancelButton = document.getElementById(
            'fmConfirmCancel'
        );

        const closeButton = document.getElementById(
            'fmConfirmClose'
        );

        if (!modal) {
            return;
        }

        let pendingForm = null;

        let pendingSubmitter = null;

        let pendingAction = null;

        let pendingOfferId = null;

        const confirmedForms = new WeakSet();


        // GET CONFIRMATION INFORMATION

        function getConfirmationDetails(message, form) {

            const normalizedMessage =
                message.toLowerCase();

            let title = 'Confirm Action?';

            let description = message;

            let icon = 'clipboard-check';

            let type = 'success';


            // ACCEPT SERVICE REQUEST

            if (
                normalizedMessage.includes('accept') &&
                normalizedMessage.includes('request')
            ) {

                title = 'Confirm Service Request?';

                description =
                    'Accept this request and confirm that the assigned mechanic is ready to travel to the rider’s location.';

                icon = 'clipboard-check';

            }


            // DECLINE SERVICE REQUEST

            else if (
                normalizedMessage.includes('decline')
            ) {

                title = 'Decline Service Request?';

                description =
                    'Are you sure you want to decline this rider’s service request?';

                icon = 'alert-circle';

                type = 'danger';

            }


            // CONFIRM MECHANIC ARRIVAL

            else if (
                normalizedMessage.includes('arriv')
            ) {

                title = 'Confirm Mechanic Arrival?';

                description = message;

                icon = 'map-pin';

            }


            // CONFIRM REPAIR STARTED

            else if (
                normalizedMessage.includes('repair') &&
                (
                    normalizedMessage.includes('start') ||
                    normalizedMessage.includes('progress')
                )
            ) {

                title = 'Confirm Repair Started?';

                description = message;

                icon = 'wrench';

            }


            // CONFIRM SERVICE COMPLETION

            else if (
                normalizedMessage.includes('complet')
            ) {

                title = 'Confirm Service Completion?';

                description = message;

                icon = 'check-circle';

            }


            // DELETE CONFIRMATION

            else if (
                normalizedMessage.includes('delete') ||
                normalizedMessage.includes('remove')
            ) {

                title = 'Confirm Removal?';

                description = message;

                icon = 'trash-2';

                type = 'danger';

            }


            // CANCEL REQUEST CONFIRMATION

            else if (
                normalizedMessage.includes('cancel')
            ) {

                title = 'Cancel Service Request?';

                description = message;

                icon = 'alert-circle';

                type = 'danger';

            }


            // LOGOUT CONFIRMATION

            else if (
                normalizedMessage.includes('logout') ||
                normalizedMessage.includes('log out')
            ) {

                title = 'Confirm Logout?';

                description = message;

                icon = 'log-out';

            }


            // CUSTOM DATA ATTRIBUTES

            if (form.dataset.confirmTitle) {

                title = form.dataset.confirmTitle;

            }

            if (form.dataset.confirmMessage) {

                description =
                    form.dataset.confirmMessage;

            }

            if (form.dataset.confirmType) {

                type = form.dataset.confirmType;

            }

            if (form.dataset.confirmIcon) {

                icon = form.dataset.confirmIcon;

            }


            return {

                title,

                description,

                icon,

                type

            };

        }


        // DETECT EXISTING JAVASCRIPT CONFIRMATION

        function getExistingConfirmation(form) {

            if (
                form.hasAttribute(
                    'data-confirm-message'
                )
            ) {

                return form.dataset.confirmMessage;

            }

            const handler =
                form.getAttribute('onsubmit') || '';

            // Only intercept a standalone return confirm().

            const match = handler.match(
                /^\s*return\s+(?:window\.)?confirm\s*\(\s*(['"])(.*?)\1\s*\)\s*;?\s*$/s
            );

            if (match) {

                return match[2];

            }

            return null;

        }


        // OPEN CONFIRMATION MODAL

        function openConfirmation(
            form,
            submitter,
            message
        ) {

            pendingForm = form;

            pendingSubmitter = submitter;

            pendingAction = form.action;

            pendingOfferId = form
                .closest('.incoming-offer')
                ?.dataset.offerId || null;


            const details =
                getConfirmationDetails(
                    message,
                    form
                );


            modalTitle.textContent =
                details.title;

            modalMessage.textContent =
                details.description;


            modal.classList.toggle(
                'is-danger',
                details.type === 'danger'
            );


            modalIcon.replaceChildren();

            const iconElement =
                document.createElement('i');

            iconElement.setAttribute(
                'data-lucide',
                details.icon
            );

            modalIcon.appendChild(
                iconElement
            );


            confirmButton.disabled = false;

            confirmButton.textContent = 'Confirm';


            if (!modal.open) {

                modal.showModal();

            }

            window.lucide?.createIcons();

            cancelButton.focus();

        }


        // CLOSE CONFIRMATION MODAL

        function closeConfirmation() {

            const previousSubmitter =
                pendingSubmitter;

            pendingForm = null;

            pendingSubmitter = null;

            pendingAction = null;

            pendingOfferId = null;


            if (modal.open) {

                modal.close();

            }


            if (
                previousSubmitter?.isConnected &&
                !previousSubmitter.disabled
            ) {

                previousSubmitter.focus();

            }

        }


        // HANDLE EXISTING FORM CONFIRMATIONS

        document.addEventListener(
            'submit',
            event => {

                const form = event.target;

                if (
                    !(form instanceof HTMLFormElement)
                ) {

                    return;

                }


                // ALLOW ALREADY CONFIRMED FORMS

                if (confirmedForms.has(form)) {

                    return;

                }


                const message =
                    getExistingConfirmation(form);


                // NORMAL FORMS CONTINUE AS USUAL

                if (message === null) {

                    return;

                }


                // PREVENT DEFAULT BROWSER POPUP

                event.preventDefault();

                event.stopImmediatePropagation();


                if (modal.open) {

                    return;

                }


                openConfirmation(

                    form,

                    event.submitter,

                    message

                );

            },

            true

        );


        // FIND THE LATEST FORM AFTER REQUEST REFRESH

        function resolvePendingForm() {

            if (!pendingOfferId) {

                if (pendingForm?.isConnected) {

                    return {

                        form: pendingForm,

                        submitter: pendingSubmitter

                    };

                }

                return null;

            }


            // FIND THE SAME OFFER IN THE CURRENT PAGE

            const currentCard = [

                ...document.querySelectorAll(
                    '.incoming-offer'
                )

            ].find(card => {

                return card.dataset.offerId ===
                    pendingOfferId;

            });


            if (!currentCard) {

                return null;

            }


            const currentForm = [

                ...currentCard.querySelectorAll('form')

            ].find(form => {

                return form.action === pendingAction;

            });


            if (!currentForm) {

                return null;

            }


            const currentSubmitter =
                currentForm.querySelector(
                    'button[type="submit"], input[type="submit"]'
                );


            if (!currentSubmitter) {

                return null;

            }


            return {

                form: currentForm,

                submitter: currentSubmitter

            };

        }


        // DISPLAY EXPIRED REQUEST MESSAGE

        function showUnavailableMessage() {

            modalTitle.textContent =
                'Request No Longer Available';

            modalMessage.textContent =
                'This request has expired or is no longer available. Please close this window and check the latest requests.';

            modal.classList.add(
                'is-danger'
            );

            modalIcon.replaceChildren();

            const iconElement =
                document.createElement('i');

            iconElement.setAttribute(
                'data-lucide',
                'clock-alert'
            );

            modalIcon.appendChild(
                iconElement
            );

            confirmButton.disabled = true;

            window.lucide?.createIcons();

        }


        // CONFIRM BUTTON FUNCTIONALITY

        confirmButton.addEventListener(
            'click',
            () => {

                if (!pendingForm) {

                    return;

                }


                const current =
                    resolvePendingForm();


                if (!current) {

                    showUnavailableMessage();

                    return;

                }


                const form = current.form;

                const submitter =
                    current.submitter;


                // CHECK OFFER EXPIRATION

                const countdown = form

                    .closest('.incoming-offer')

                    ?.querySelector(
                        '.offer-countdown'
                    );


                const expiresAt = countdown

                    ? Date.parse(
                        countdown.dataset.expires
                    )

                    : NaN;


                const expired =

                    Number.isFinite(expiresAt) &&

                    expiresAt <= Date.now();


                // PREVENT INVALID OR EXPIRED SUBMISSIONS

                if (
                    expired ||
                    submitter?.disabled
                ) {

                    showUnavailableMessage();

                    return;

                }


                // VALIDATE ORIGINAL FORM

                if (!form.checkValidity()) {

                    closeConfirmation();

                    form.reportValidity();

                    return;

                }


                confirmButton.disabled = true;

                confirmButton.textContent =
                    'Processing...';


                // SAVE THE ORIGINAL INLINE CONFIRMATION

                const originalHandler =
                    form.getAttribute('onsubmit');


                const standaloneConfirmation =

                    originalHandler &&

                    /^\s*return\s+(?:window\.)?confirm\s*\(\s*(['"])(.*?)\1\s*\)\s*;?\s*$/s

                    .test(originalHandler);


                // TEMPORARILY REMOVE BROWSER CONFIRMATION

                if (standaloneConfirmation) {

                    form.removeAttribute(
                        'onsubmit'
                    );

                }


                // ALLOW THE ORIGINAL FORM TO CONTINUE

                confirmedForms.add(form);

                closeConfirmation();


                try {

                    if (
                        submitter &&
                        submitter.form === form
                    ) {

                        form.requestSubmit(
                            submitter
                        );

                    } else {

                        form.requestSubmit();

                    }

                } finally {

                    confirmedForms.delete(
                        form
                    );


                    // RESTORE ORIGINAL HANDLER

                    if (
                        standaloneConfirmation &&
                        form.isConnected
                    ) {

                        form.setAttribute(

                            'onsubmit',

                            originalHandler

                        );

                    }

                }

            }
        );


        // CANCEL BUTTON

        cancelButton.addEventListener(

            'click',

            closeConfirmation

        );


        // CLOSE BUTTON

        closeButton.addEventListener(

            'click',

            closeConfirmation

        );


        // ESCAPE KEY

        modal.addEventListener(
            'cancel',
            event => {

                event.preventDefault();

                closeConfirmation();

            }
        );


        // CLICK OUTSIDE TO CLOSE

        modal.addEventListener(
            'click',
            event => {

                if (event.target !== modal) {

                    return;

                }


                const rect =
                    modal.getBoundingClientRect();


                const outside =

                    event.clientX < rect.left ||

                    event.clientX > rect.right ||

                    event.clientY < rect.top ||

                    event.clientY > rect.bottom;


                if (outside) {

                    closeConfirmation();

                }

            }
        );


        // MONITOR REQUEST WHILE MODAL IS OPEN

        window.setInterval(() => {

            if (
                !modal.open ||
                !pendingForm
            ) {

                return;

            }


            const current =
                resolvePendingForm();


            if (!current) {

                showUnavailableMessage();

                return;

            }


            const countdown = current.form

                .closest('.incoming-offer')

                ?.querySelector(
                    '.offer-countdown'
                );


            const expiresAt = countdown

                ? Date.parse(
                    countdown.dataset.expires
                )

                : NaN;


            if (

                current.submitter?.disabled ||

                (
                    Number.isFinite(expiresAt) &&
                    expiresAt <= Date.now()
                )

            ) {

                showUnavailableMessage();

            }

        }, 1000);

    })();

</script>

</body>

</html>
