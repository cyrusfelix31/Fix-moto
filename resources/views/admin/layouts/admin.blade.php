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

    <title>
        @yield('title', 'FIXMOTO Administrator')
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>

    @stack('styles')

    <style>

        .admin-sidebar {
            z-index: 3000;
        }

        .admin-main {
            position: relative;
            isolation: isolate;
            min-width: 0;
        }

        .admin-main .leaflet-container {
            position: relative;
            isolation: isolate;
            z-index: 0;
            width: 100%;
        }

        @@media (max-width: 900px) {

            .admin-shell {
                display: block;
                width: 100%;
                min-width: 0;
            }

            .admin-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: min(280px, calc(100vw - 48px));
                max-width: 100%;
                height: 100dvh;
                overflow-y: auto;
                overflow-x: hidden;
                transform: translateX(-110%);
                visibility: hidden;
                transition:
                    transform .22s ease,
                    visibility .22s ease;
            }

            .admin-sidebar.open {
                transform: translateX(0);
                visibility: visible;
            }

            .admin-main {
                width: 100%;
                min-width: 0;
                margin-left: 0;
            }

            .admin-menu {
                display: grid;
                place-items: center;
                width: 44px;
                height: 44px;
                flex-shrink: 0;
                cursor: pointer;
            }

            .admin-nav-backdrop:not([hidden]) {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 2999;
                background: rgba(0, 0, 0, .48);
            }

            body.admin-nav-open {
                overflow: hidden;
            }

            .admin-page {
                width: 100%;
                min-width: 0;
                padding: 16px 14px;
                box-sizing: border-box;
            }

            .admin-topbar {
                gap: 10px;
                padding: 12px 14px;
            }

            .admin-account {
                min-width: 0;
            }

            .admin-bottom-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .admin-bottom-grid > * {
                min-width: 0;
            }

        }

        @@media (max-width: 520px) {

            .admin-name {
                display: none;
            }

            .admin-topbar h2 {
                font-size: 16px;
            }

            .admin-topbar {
                padding: 10px;
            }

        }

    </style>

</head>

<body class="admin-body">

@php

    $pendingVerifications =
        \App\Models\User::pendingVerification()->count();

@endphp

<div class="admin-shell">

    {{-- ADMIN SIDEBAR --}}

    <aside class="admin-sidebar" id="admin-sidebar">

        {{-- FIXMOTO LOGO --}}

        <a class="admin-brand"
           href="{{ route('admin.dashboard') }}"
           aria-label="FixMoto admin dashboard">

            <span class="admin-brand-tile">

                <img class="fixmoto-logo"
                     src="{{ asset('images/fixmoto-sidebar-logo.png') }}?v=1"
                     alt="FixMoto">

            </span>

        </a>

        {{-- SERVICE AREA --}}

        <div class="service-area">

            <span class="area-dot"></span>

            <div>

                <small>SERVICE AREA</small>

                <strong>Calapan City</strong>

            </div>

        </div>

        {{-- ADMIN NAVIGATION --}}

        <nav class="admin-nav" aria-label="Admin navigation">

            @foreach([

                [
                    'admin.dashboard',
                    'layout-dashboard',
                    'Dashboard'
                ],

                [
                    'admin.live-dispatch',
                    'map-pin',
                    'Live dispatch'
                ],

                [
                    'admin.users-mechanics',
                    'users',
                    'Users & shops'
                ],
                ['admin.services', 'wrench', 'Services'],

                [
                    'admin.verification',
                    'badge-check',
                    'Verification'
                ],

                [
                    'admin.monitoring',
                    'activity',
                    'System monitoring'
                ],

                [
                    'admin.audit-trail',
                    'clipboard-list',
                    'Audit logs'
                ],

                [
                    'admin.reports',
                    'file-text',
                    'Reports'
                ],

                [
                    'admin.settings',
                    'settings',
                    'Settings'
                ],

            ] as [$route, $icon, $label])

                @if(\Illuminate\Support\Facades\Route::has($route))

                    @php

                        $active = $route === 'admin.verification'

                            ? request()->routeIs('admin.verification*')

                            : request()->routeIs($route);

                    @endphp

                    <a href="{{ route($route) }}"
                       class="admin-nav-link {{ $active ? 'active' : '' }}"
                       @if($active) aria-current="page" @endif>

                        <i data-lucide="{{ $icon }}"></i>

                        <span>{{ $label }}</span>

                        @if(
                            $route === 'admin.verification'
                            && $pendingVerifications > 0
                        )

                            <b>{{ $pendingVerifications }}</b>

                        @endif

                    </a>

                @endif

            @endforeach

        </nav>

        {{-- LOGOUT --}}

        <form method="POST"
              action="{{ route('logout') }}"
              class="admin-logout"
              style="margin-top: auto;">

            @csrf

            <button type="submit">

                <i data-lucide="log-out"></i>

                Log out

            </button>

        </form>

    </aside>

    {{-- MAIN CONTENT --}}

    <main class="admin-main">

        <header class="admin-topbar">

            {{-- MOBILE MENU --}}

            <button class="admin-menu"
                    type="button"
                    id="admin-menu-button"
                    aria-label="Open navigation"
                    aria-controls="admin-sidebar"
                    aria-expanded="false">

                <i data-lucide="menu"></i>

            </button>

            {{-- PAGE TITLE --}}

            <h2>
                @yield('page_title', 'Dashboard')
            </h2>

            {{-- ADMIN ACCOUNT --}}

            <div class="admin-account">

                <details class="profile-menu">

                    <summary>

                        <span class="admin-avatar">

                            {{ strtoupper(
                                substr(
                                    auth()->user()->name,
                                    0,
                                    1
                                )
                            ) }}

                        </span>

                        <span class="admin-name">

                            {{ auth()->user()->name }}

                        </span>

                        <i data-lucide="chevron-down"></i>

                    </summary>

                    <div class="profile-popover">

                        <strong>Administrator</strong>

                        <form method="POST"
                              action="{{ route('logout') }}">

                            @csrf

                            <button type="submit">

                                Log out

                            </button>

                        </form>

                    </div>

                </details>

                {{-- NOTIFICATION INFORMATION --}}

                @php

                    $adminNotifications = auth()->user()

                        ->notifications()

                        ->latest()

                        ->limit(6)

                        ->get();

                    $unreadAdminNotifications = auth()->user()

                        ->unreadNotifications()

                        ->count();

                @endphp

                {{-- NOTIFICATION BUTTON --}}

                <button class="notification-button"
                        type="button"
                        id="admin-notification-button"
                        aria-label="Notifications"
                        aria-controls="notifications"
                        aria-expanded="false">

                    <i data-lucide="bell"></i>

                    @if(
                        $pendingVerifications > 0
                        || $unreadAdminNotifications > 0
                    )

                        <span></span>

                    @endif

                </button>

                {{-- NOTIFICATION DROPDOWN --}}

                <div class="notifications-popover"
                     id="notifications">

                    <strong>Notifications</strong>

                    @if(
                        $adminNotifications->isNotEmpty()
                        || $pendingVerifications > 0
                    )

                        @if($pendingVerifications > 0)

                            <p>

                                {{ $pendingVerifications }}

                                mechanic shop

                                {{ $pendingVerifications === 1
                                    ? 'application'
                                    : 'applications' }}

                                pending review.

                            </p>

                        @endif

                        @foreach($adminNotifications as $notification)

                            <a class="admin-notification-item"

                               href="{{ route(
                                   'admin.notifications.open',
                                   $notification->id
                               ) }}">

                                <span>

                                    {{ $notification->data['message']
                                        ?? 'FixMoto notification' }}

                                </span>

                                <small>

                                    {{ $notification->created_at
                                        ->diffForHumans() }}

                                </small>

                            </a>

                        @endforeach

                        <a href="{{ route('admin.verification') }}">

                            View applications

                        </a>

                    @else

                        <p>No pending shop applications.</p>

                    @endif

                </div>

            </div>

        </header>

        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))

            <div class="admin-alert success" role="status">

                {{ session('success') }}

            </div>

        @endif

        {{-- ERROR MESSAGE --}}

        @if(session('error'))

            <div class="admin-alert error" role="alert">

                {{ session('error') }}

            </div>

        @endif

        {{-- VALIDATION ERRORS --}}

        @if($errors->any())

            <div class="admin-alert error" role="alert">

                @foreach($errors->all() as $error)

                    <div>{{ $error }}</div>

                @endforeach

            </div>

        @endif

        {{-- PAGE CONTENT --}}

        @yield('content')

    </main>

</div>

{{-- ADMIN JAVASCRIPT --}}

<script>

document.addEventListener('DOMContentLoaded', () => {

    const notificationButton = document.getElementById(
        'admin-notification-button'
    );

    const notifications = document.getElementById(
        'notifications'
    );

    notificationButton?.addEventListener('click', event => {

        event.stopPropagation();

        if (!notifications) {
            return;
        }

        const opened = notifications.classList.toggle('open');

        notificationButton.setAttribute(
            'aria-expanded',
            String(opened)
        );

    });

    document.addEventListener('click', event => {

        if (

            notifications

            && !notifications.contains(event.target)

            && !notificationButton?.contains(event.target)

        ) {

            notifications.classList.remove('open');

            notificationButton?.setAttribute(
                'aria-expanded',
                'false'
            );

        }

        document.querySelectorAll(

            '.profile-menu[open], .verification-action-menu[open]'

        ).forEach(menu => {

            if (!menu.contains(event.target)) {

                menu.removeAttribute('open');

            }

        });

    });

    document.addEventListener('keydown', event => {

        if (event.key === 'Escape') {

            notifications?.classList.remove('open');

            notificationButton?.setAttribute(
                'aria-expanded',
                'false'
            );

        }

    });

    window.lucide?.createIcons();

});

</script>

@stack('scripts')

</body>
</html>