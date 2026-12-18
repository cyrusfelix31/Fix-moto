
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}">

    <link
        rel="icon"
        type="image/svg+xml"
        href="{{ asset('images/fixmoto-mark.svg') }}?v=4">

    <title>
        @yield('title', 'FIXMOTO')
    </title>

    {{-- MAIN CSS AND JAVASCRIPT --}}

    @vite([
        'resources/css/app.css',
        'resources/css/rider.css',
        'resources/js/app.js'
    ])

    {{-- LEAFLET MAP CSS --}}

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    {{-- LEAFLET MAP JAVASCRIPT --}}

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
    </script>

    {{-- CHART JS --}}

    <script
        src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js">
    </script>

    {{-- LUCIDE ICONS --}}

    <script
        src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js">
    </script>

    {{-- PAGE SPECIFIC STYLES --}}

    @stack('styles')

</head>

<body>

@auth

    @php

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | ROLE-BASED NAVIGATION
        |--------------------------------------------------------------------------
        */

        $navigation = match($user->role) {

            /*
            |--------------------------------------------------------------------------
            | RIDER NAVIGATION
            |--------------------------------------------------------------------------
            */

            'rider' => [

                [
                    'rider.dashboard',
                    'layout-dashboard',
                    'Dashboard'
                ],

                [
                    'rider.vehicles.index',
                    'car-front',
                    'Vehicles'
                ],

                [
                    'rider.request-help',
                    'siren',
                    'Request Help'
                ],

                [
                    'rider.appointments',
                    'calendar-days',
                    'Appointments'
                ],

                [
                    'rider.history',
                    'history',
                    'History'
                ],

                [
                    'rider.invoices',
                    'receipt',
                    'Payment'
                ],

                [
                    'rider.reports',
                    'file-text',
                    'Reports'
                ],

            ],

            /*
            |--------------------------------------------------------------------------
            | MECHANIC SHOP NAVIGATION
            |--------------------------------------------------------------------------
            */

            'mechanic' => [

                [
                    'mechanic.dashboard',
                    'layout-dashboard',
                    'Dashboard'
                ],

                [
                    'mechanic.live-dispatch',
                    'map-pin',
                    'Live Dispatch'
                ],

                [
                    'mechanic.shop-requests',
                    'clipboard-list',
                    'Shop Requests'
                ],

                [
                    'mechanic.appointments',
                    'calendar-days',
                    'Appointment Requests'
                ],

                [
                    'mechanic.team',
                    'users',
                    'Mechanic Team'
                ],

                [
                    'mechanic.shop-profile',
                    'store',
                    'Shop Profile'
                ],

                [
                    'mechanic.invoices',
                    'receipt',
                    'Payment'
                ],

                [
                    'mechanic.reports',
                    'file-text',
                    'Reports'
                ],

            ],

            /*
            |--------------------------------------------------------------------------
            | ADMIN NAVIGATION
            |--------------------------------------------------------------------------
            */

            'admin' => [

                [
                    'admin.dashboard',
                    'layout-dashboard',
                    'Dashboard'
                ],

                [
                    'admin.live-dispatch',
                    'map-pin',
                    'Live Dispatch'
                ],

                [
                    'admin.appointments',
                    'calendar-days',
                    'Appointments'
                ],

                [
                    'admin.users-mechanics',
                    'users',
                    'Users & Shops'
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
                    'System Monitoring'
                ],

                [
                    'admin.audit-trail',
                    'clipboard-list',
                    'Audit Logs'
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

            ],

            default => [],

        };

        /*
        |--------------------------------------------------------------------------
        | ACCOUNT ROLE LABEL
        |--------------------------------------------------------------------------
        */

        $roleLabel = match($user->role) {

            'rider' => 'Rider',

            'mechanic' => 'Mechanic Shop',

            'admin' => 'Administrator',

            default => ucfirst($user->role),

        };

    @endphp


    <div class="app-shell">

        {{-- ==================================
             SIDEBAR NAVIGATION
        =================================== --}}

        <aside
            class="sidebar admin-app-sidebar"
            id="sidebar">

            {{-- FIXMOTO LOGO --}}

            <a
                class="brand"
                href="{{ route($user->role . '.dashboard') }}"
                aria-label="FixMoto dashboard">

                <span class="admin-brand-tile">

                    <img
                        class="fixmoto-logo"
                        src="{{ asset('images/fixmoto-sidebar-logo.png') }}?v=1"
                        alt="FixMoto">

                </span>

            </a>


            {{-- ==================================
                 NAVIGATION LINKS
            =================================== --}}

            <nav aria-label="Main navigation">

                @foreach($navigation as [$routeName, $icon, $label])

                    @if(\Illuminate\Support\Facades\Route::has($routeName))

                        @php

                            /*
                            |--------------------------------------------------------------------------
                            | ACTIVE NAVIGATION
                            |--------------------------------------------------------------------------
                            */

                            $isActive = request()->routeIs(
                                $routeName
                            );

                            /*
                            |--------------------------------------------------------------------------
                            | RIDER REQUEST DETAILS
                            |--------------------------------------------------------------------------
                            */

                            if (
                                $routeName === 'rider.history'

                                && request()->routeIs(
                                    'rider.requests.show'
                                )
                            ) {

                                $isActive = true;

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | RIDER VEHICLE PAGES
                            |--------------------------------------------------------------------------
                            */

                            if (
                                $routeName === 'rider.vehicles.index'

                                && request()->routeIs(
                                    'rider.vehicles.*'
                                )
                            ) {

                                $isActive = true;

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | RIDER APPOINTMENTS
                            |--------------------------------------------------------------------------
                            */

                            if (
                                $routeName === 'rider.appointments'

                                && request()->routeIs(
                                    'rider.appointments',
                                    'rider.appointments.*'
                                )
                            ) {

                                $isActive = true;

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | MECHANIC APPOINTMENTS
                            |--------------------------------------------------------------------------
                            */

                            if (
                                $routeName === 'mechanic.appointments'

                                && request()->routeIs(
                                    'mechanic.appointments',
                                    'mechanic.appointments.*'
                                )
                            ) {

                                $isActive = true;

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | ADMIN APPOINTMENTS
                            |--------------------------------------------------------------------------
                            */

                            if (
                                $routeName === 'admin.appointments'

                                && request()->routeIs(
                                    'admin.appointments',
                                    'admin.appointments.*'
                                )
                            ) {

                                $isActive = true;

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | MECHANIC SHOP PROFILE
                            |--------------------------------------------------------------------------
                            */

                            if (
                                $routeName === 'mechanic.shop-profile'

                                && request()->routeIs(
                                    'mechanic.shop-profile.*'
                                )
                            ) {

                                $isActive = true;

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | MECHANIC TEAM
                            |--------------------------------------------------------------------------
                            */

                            if (
                                $routeName === 'mechanic.team'

                                && request()->routeIs(
                                    'mechanic.team.*'
                                )
                            ) {

                                $isActive = true;

                            }

                            /*
                            |--------------------------------------------------------------------------
                            | ADMIN VERIFICATION
                            |--------------------------------------------------------------------------
                            */

                            if (
                                $routeName === 'admin.verification'

                                && request()->routeIs(
                                    'admin.verification*'
                                )
                            ) {

                                $isActive = true;

                            }

                        @endphp


                        <a
                            href="{{ route($routeName) }}"

                            class="nav-link {{ $isActive ? 'active' : '' }}"

                            @if($isActive)
                                aria-current="page"
                            @endif
                        >

                            <i data-lucide="{{ $icon }}"></i>

                            <span>

                                {{ $label }}

                            </span>

                        </a>

                    @endif

                @endforeach

            </nav>


            {{-- ==================================
                 LOGOUT BUTTON
            =================================== --}}

            <form
                method="POST"
                action="{{ route('logout') }}"
                class="logout-form">

                @csrf

                <button
                    type="submit"
                    class="nav-link">

                    <i data-lucide="log-out"></i>

                    <span>

                        Log out

                    </span>

                </button>

            </form>

        </aside>


        {{-- ==================================
             MAIN CONTENT
        =================================== --}}

        <main class="dashboard-main">


            {{-- ==================================
                 TOP NAVIGATION BAR
            =================================== --}}

            <header class="topbar">

                <div style="
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    min-width: 0;
                ">


                    {{-- RESPONSIVE HAMBURGER BUTTON --}}

                    <button
                        type="button"
                        id="menu-toggle"
                        class="menu-button"
                        aria-label="Toggle navigation"
                        aria-controls="sidebar"
                        aria-expanded="false">

                        <i data-lucide="menu"></i>

                    </button>


                    {{-- PAGE TITLE --}}

                    <div>

                        <p class="eyebrow">

                            FIXMOTO

                        </p>

                        <h1>

                            @yield('page_title', 'Dashboard')

                        </h1>

                    </div>

                </div>


                {{-- ==================================
                     USER PROFILE
                =================================== --}}

                <div class="profile-chip">

                    <span>

                        {{ strtoupper(substr($user->name, 0, 1)) }}

                    </span>

                    <div>

                        <strong>

                            {{ $user->name }}

                        </strong>

                        <small>

                            {{ $roleLabel }}

                        </small>

                    </div>

                </div>

            </header>


            {{-- ==================================
                 FLASH NOTIFICATIONS
            =================================== --}}

            @if(!request()->routeIs(
                'rider.requests.show',
                'mechanic.shop-requests'
            ))


                {{-- SUCCESS MESSAGE --}}

                @if(session('success'))

                    <div
                        class="alert success"
                        role="status">

                        {{ session('success') }}

                    </div>

                @endif


                {{-- WARNING MESSAGE --}}

                @if(session('warning'))

                    <div
                        class="alert warning"
                        role="alert">

                        {{ session('warning') }}

                    </div>

                @endif


                {{-- ERROR MESSAGE --}}

                @if(session('error'))

                    <div
                        class="alert error"
                        role="alert">

                        {{ session('error') }}

                    </div>

                @endif

            @endif


            {{-- ==================================
                 PAGE CONTENT
            =================================== --}}

            @yield('content')


        </main>

    </div>


@else


    {{-- ==================================
         LOGIN AND REGISTRATION
    =================================== --}}

    <main class="auth-main">

        @yield('content')

    </main>


@endauth


{{-- ==================================
     INITIALIZE LUCIDE ICONS
=================================== --}}

<script>

    document.addEventListener(

        'DOMContentLoaded',

        function () {

            if (
                typeof window.lucide?.createIcons === 'function'
            ) {

                window.lucide.createIcons();

            }

        }

    );

</script>


{{-- ==================================
     PAGE SPECIFIC SCRIPTS
=================================== --}}

@stack('scripts')


</body>

</html>
