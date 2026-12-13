@extends('admin.layouts.app')

@section('title', 'Settings')
@section('page_title', 'Settings')

@section('content')

@php

    $radius = old(
        'dispatch_radius',
        \App\Models\DispatchSetting::radius()
    );

    $responseMinutes = old(
        'response_timeout_minutes',
        round(
            \App\Models\DispatchSetting::responseTimeout() / 60,
            6
        )
    );

    $overallTimeout = old(
        'dispatch_timeout',
        \App\Models\DispatchSetting::dispatchTimeout()
    );

@endphp

<style>

.fm-settings,
.fm-settings * {
    box-sizing: border-box;
}

.fm-settings {

    --fm-red: #dc0000;
    --fm-dark: #171717;
    --fm-muted: #64748b;
    --fm-border: #e5e7eb;

    width: 100%;
    max-width: 1250px;
    min-width: 0;
    margin: 0 auto;

}

/* PAGE HEADER */

.fm-settings-header {
    margin-bottom: 25px;
}

.fm-settings-kicker {

    display: block;
    margin-bottom: 9px;
    color: var(--fm-red);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.6px;
    text-transform: uppercase;

}

.fm-settings-header h1 {

    font-size: 30px;
    font-weight: 800;
    color: var(--fm-dark);
    margin: 0 0 8px;
    line-height: 1.3;

}

.fm-settings-header p {

    margin: 0;
    font-size: 14px;
    color: var(--fm-muted);
    line-height: 1.7;

}

/* MAIN PANEL */

.fm-settings-panel {

    border: 1px solid var(--fm-border);
    border-radius: 18px;
    background: #ffffff;
    padding: 25px;
    box-shadow: 0 4px 15px rgba(0,0,0,.025);

}

.fm-settings-panel-header {

    display: flex;
    align-items: center;
    gap: 14px;
    padding-bottom: 22px;
    margin-bottom: 22px;
    border-bottom: 1px solid var(--fm-border);

}

.fm-settings-panel-icon {

    width: 50px;
    height: 50px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    color: var(--fm-red);
    background: #fff0f0;
    border-radius: 13px;

}

.fm-settings-panel-icon svg {
    width: 25px;
    height: 25px;
}

.fm-settings-panel-header h2 {

    color: var(--fm-dark);
    font-size: 19px;
    font-weight: 800;
    margin: 0 0 5px;

}

.fm-settings-panel-header p {

    font-size: 13px;
    color: var(--fm-muted);
    margin: 0;
    line-height: 1.6;

}

/* SETTINGS GRID */

.fm-settings-grid {

    display: grid;
    grid-template-columns: repeat(
        auto-fit,
        minmax(min(100%, 245px), 1fr)
    );

    gap: 16px;
    align-items: stretch;

}

.fm-setting-card {

    display: flex;
    flex-direction: column;

    gap: 16px;

    padding: 20px;

    min-width: 0;

    border: 1px solid var(--fm-border);
    border-radius: 13px;

    background: #ffffff;

    transition:
        border-color .2s ease,
        box-shadow .2s ease;

}

.fm-setting-card:focus-within {

    border-color: #fca5a5;
    box-shadow: 0 0 0 3px rgba(220,0,0,.035);

}

.fm-setting-icon {

    display: grid;
    place-items: center;

    width: 44px;
    height: 44px;

    background: #fff1f2;
    color: #c90000;

    border-radius: 11px;

}

.fm-setting-icon svg {

    width: 22px;
    height: 22px;

}

.fm-setting-heading {

    min-height: 95px;

}

.fm-setting-heading h3 {

    color: var(--fm-dark);
    font-size: 16px;
    font-weight: 750;
    line-height: 1.4;
    margin: 0 0 7px;

}

.fm-setting-heading p {

    margin: 0;
    color: var(--fm-muted);
    font-size: 12px;
    line-height: 1.7;

}

/* INPUTS */

.fm-setting-field {

    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: auto;

}

.fm-setting-field label {

    display: block !important;
    font-size: 12px;
    font-weight: 700;
    color: #374151;

}

.fm-setting-input {

    display: flex;
    align-items: stretch;

    width: 100%;
    min-width: 0;
    min-height: 49px;

    border: 1px solid #d1d5db;
    border-radius: 9px;
    overflow: hidden;

    background: #ffffff;

}

.fm-setting-input:focus-within {

    border-color: var(--fm-red);
    box-shadow: 0 0 0 3px rgba(220,0,0,.06);

}

.fm-settings .fm-setting-input input {

    display: block !important;
    flex: 1;

    width: 100% !important;
    min-width: 0 !important;

    height: 49px !important;
    min-height: 49px !important;

    padding: 10px 14px !important;
    margin: 0 !important;

    border: 0 !important;
    border-radius: 0 !important;
    outline: 0 !important;
    box-shadow: none !important;

    background: transparent !important;
    color: var(--fm-dark);

    font-size: 17px;
    font-weight: 650;
    line-height: 1.4;

}

.fm-setting-unit {

    display: flex;
    align-items: center;
    justify-content: center;

    min-width: 58px;
    padding: 0 14px;

    border-left: 1px solid var(--fm-border);

    background: #f8fafc;
    color: #64748b;

    font-size: 12px;
    font-weight: 600;

}

.fm-setting-range {

    color: var(--fm-muted);
    font-size: 11px;
    line-height: 1.6;

}

.fm-setting-error {

    color: #b91c1c;
    font-size: 12px;
    line-height: 1.5;

}

/* CONFIGURATION SUMMARY */

.fm-settings-summary {

    margin-top: 24px;
    padding: 20px;
    border: 1px solid var(--fm-border);
    border-radius: 12px;
    background: #f8fafc;

}

.fm-summary-heading {

    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 18px;

}

.fm-summary-heading svg {

    width: 18px;
    height: 18px;
    color: #64748b;

}

.fm-summary-heading h3 {

    margin: 0;
    color: var(--fm-dark);
    font-size: 14px;
    font-weight: 750;

}

.fm-summary-grid {

    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;

}

.fm-summary-item {

    min-width: 0;

}

.fm-summary-item small {

    display: block;
    font-size: 11px;
    color: var(--fm-muted);
    margin-bottom: 6px;

}

.fm-summary-item strong {

    display: block;
    color: var(--fm-dark);
    font-size: 24px;
    font-weight: 800;
    line-height: 1.3;
    overflow-wrap: anywhere;

}

.fm-summary-item:first-child strong {

    color: var(--fm-red);

}

.fm-summary-note {

    margin: 18px 0 0;
    padding-top: 15px;

    border-top: 1px solid var(--fm-border);

    font-size: 12px;
    line-height: 1.8;
    color: var(--fm-muted);

}

/* FORM ACTIONS */

.fm-settings-footer {

    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;

    margin-top: 24px;
    padding-top: 20px;

    border-top: 1px solid var(--fm-border);

}

.fm-settings-footer-note {

    display: flex;
    align-items: center;
    gap: 8px;

    font-size: 12px;
    color: var(--fm-muted);

}

.fm-settings-footer-note svg {

    width: 16px;
    height: 16px;
    flex-shrink: 0;

}

.fm-settings-actions {

    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;

}

.fm-settings .fm-settings-btn {

    display: inline-flex !important;
    align-items: center;
    justify-content: center;

    width: auto !important;
    min-height: 45px;

    padding: 11px 19px;

    gap: 8px;

    border: 1px solid #d1d5db;
    border-radius: 9px;

    background: #ffffff;
    color: #374151;

    font-size: 13px;
    font-weight: 700;

    text-decoration: none;
    cursor: pointer;

    transition: background .2s ease;

}

.fm-settings-btn svg {

    width: 17px;
    height: 17px;
    flex-shrink: 0;

}

.fm-settings .fm-settings-btn:hover {

    background: #f3f4f6;

}

.fm-settings .fm-settings-btn.primary {

    background: var(--fm-red) !important;
    color: #ffffff !important;
    border-color: var(--fm-red) !important;

}

.fm-settings .fm-settings-btn.primary:hover {

    background: #b90000 !important;

}

.fm-settings-btn:focus-visible {

    outline: 2px solid #dc0000;
    outline-offset: 3px;

}

/* VALIDATION MESSAGE */

.fm-settings-validation {

    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid #fecaca;
    border-radius: 10px;
    background: #fffafa;
    color: #991b1b;
    font-size: 13px;
    line-height: 1.7;

}

.fm-settings-validation ul {

    margin: 6px 0 0;
    padding-left: 20px;

}

/* RESPONSIVE */

@@media (max-width: 768px) {

    .fm-settings-panel {

        padding: 17px;
        border-radius: 14px;

    }

    .fm-settings-header h1 {

        font-size: 25px;

    }

    .fm-settings-grid {

        grid-template-columns: 1fr;

    }

    .fm-setting-card {

        padding: 16px;

    }

    .fm-setting-heading {

        min-height: 0;

    }

    .fm-summary-item strong {

        font-size: 19px;

    }

    .fm-settings-actions {

        width: 100%;

    }

    .fm-settings .fm-settings-btn {

        flex: 1;

    }

}

@@media (max-width: 400px) {

    .fm-settings-summary {

        padding: 14px;

    }

    .fm-summary-grid {

        gap: 9px;

    }

    .fm-summary-item strong {

        font-size: 16px;

    }

    .fm-settings-actions {

        flex-direction: column;

    }

    .fm-settings .fm-settings-btn {

        width: 100% !important;

    }

}

</style>

<div class="fm-settings">

    {{-- PAGE HEADER --}}

    <header class="fm-settings-header">

        <span class="fm-settings-kicker">

            System Configuration

        </span>

        <h1>Dispatch Settings</h1>

        <p>

            Configure how FixMoto searches for
            and assigns mechanic shops to rider requests.

        </p>

    </header>

    {{-- VALIDATION ERRORS --}}

    @if($errors->any())

        <div
            class="fm-settings-validation"
            role="alert"
        >

            <strong>

                Please check your settings.

            </strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- SETTINGS PANEL --}}

    <section class="fm-settings-panel">

        <div class="fm-settings-panel-header">

            <div class="fm-settings-panel-icon">

                <i data-lucide="settings-2"></i>

            </div>

            <div>

                <h2>Dispatch Configuration</h2>

                <p>

                    Manage search distance and
                    mechanic shop response limits.

                </p>

            </div>

        </div>

        <form
            method="POST"
            action="{{ route('admin.settings.update') }}"
            id="fm-dispatch-settings-form"
        >

            @csrf

            <div class="fm-settings-grid">

                {{-- MAXIMUM DISPATCH RADIUS --}}

                <div class="fm-setting-card">

                    <div class="fm-setting-icon">

                        <i data-lucide="map-pin"></i>

                    </div>

                    <div class="fm-setting-heading">

                        <h3>Dispatch Radius</h3>

                        <p>

                            Maximum distance used when
                            searching for qualified mechanic
                            shops near the rider.

                        </p>

                    </div>

                    <div class="fm-setting-field">

                        <label for="fm-dispatch-radius">

                            Maximum Distance

                        </label>

                        <div class="fm-setting-input">

                            <input
                                type="number"
                                name="dispatch_radius"
                                id="fm-dispatch-radius"
                                value="{{ $radius }}"
                                min="1"
                                max="100"
                                step="1"
                                required
                            >

                            <span class="fm-setting-unit">

                                km

                            </span>

                        </div>

                        <small class="fm-setting-range">

                            Allowed range: 1–100 km

                        </small>

                        @error('dispatch_radius')

                            <small class="fm-setting-error">

                                {{ $message }}

                            </small>

                        @enderror

                    </div>

                </div>

                {{-- SHOP RESPONSE TIMEOUT --}}

                <div class="fm-setting-card">

                    <div class="fm-setting-icon">

                        <i data-lucide="timer"></i>

                    </div>

                    <div class="fm-setting-heading">

                        <h3>Shop Response Timeout</h3>

                        <p>

                            Maximum time given to each shop
                            to respond before the request
                            moves to another qualified shop.

                        </p>

                    </div>

                    <div class="fm-setting-field">

                        <label for="fm-response-timeout">

                            Response Duration

                        </label>

                        <div class="fm-setting-input">

                            <input
                                type="number"
                                name="response_timeout_minutes"
                                id="fm-response-timeout"
                                value="{{ $responseMinutes }}"
                                min="0.166666"
                                max="10"
                                step="any"
                                required
                            >

                            <span class="fm-setting-unit">

                                min

                            </span>

                        </div>

                        <small class="fm-setting-range">

                            Minimum: 10 seconds.
                            Maximum: 10 minutes.

                        </small>

                        @error('response_timeout_minutes')

                            <small class="fm-setting-error">

                                {{ $message }}

                            </small>

                        @enderror

                        @error('response_timeout')

                            <small class="fm-setting-error">

                                {{ $message }}

                            </small>

                        @enderror

                    </div>

                </div>

                {{-- OVERALL DISPATCH TIMEOUT --}}

                <div class="fm-setting-card">

                    <div class="fm-setting-icon">

                        <i data-lucide="clock"></i>

                    </div>

                    <div class="fm-setting-heading">

                        <h3>Overall Dispatch Timeout</h3>

                        <p>

                            Maximum total search time
                            before an unsuccessful request
                            ends and the rider can try again.

                        </p>

                    </div>

                    <div class="fm-setting-field">

                        <label for="fm-overall-timeout">

                            Total Search Duration

                        </label>

                        <div class="fm-setting-input">

                            <input
                                type="number"
                                name="dispatch_timeout"
                                id="fm-overall-timeout"
                                value="{{ $overallTimeout }}"
                                min="10"
                                max="30"
                                step="1"
                                required
                            >

                            <span class="fm-setting-unit">

                                min

                            </span>

                        </div>

                        <small class="fm-setting-range">

                            Allowed range: 10–30 minutes

                        </small>

                        @error('dispatch_timeout')

                            <small class="fm-setting-error">

                                {{ $message }}

                            </small>

                        @enderror

                    </div>

                </div>

            </div>

            {{-- LIVE CONFIGURATION SUMMARY --}}

            <div class="fm-settings-summary">

                <div class="fm-summary-heading">

                    <i data-lucide="info"></i>

                    <h3>Configuration Summary</h3>

                </div>

                <div
                    class="fm-summary-grid"
                    aria-live="polite"
                >

                    <div class="fm-summary-item">

                        <small>Search Radius</small>

                        <strong id="fm-summary-radius">

                            {{ $radius }} km

                        </strong>

                    </div>

                    <div class="fm-summary-item">

                        <small>Response Per Shop</small>

                        <strong id="fm-summary-response">

                            {{ $responseMinutes }} min

                        </strong>

                    </div>

                    <div class="fm-summary-item">

                        <small>Total Search Time</small>

                        <strong id="fm-summary-overall">

                            {{ $overallTimeout }} min

                        </strong>

                    </div>

                </div>

                <p class="fm-summary-note">

                    If a mechanic shop does not respond
                    within the specified response time,
                    FixMoto searches for the next qualified
                    shop. Searching continues until a shop
                    accepts, no eligible shop remains under
                    the dispatch rules, or the overall
                    timeout is reached.

                </p>

            </div>

            {{-- FORM ACTIONS --}}

            <footer class="fm-settings-footer">

                <div class="fm-settings-footer-note">

                    <i data-lucide="shield-check"></i>

                    Administrator configuration

                </div>

                <div class="fm-settings-actions">

                    <a
                        href="{{ route('admin.settings') }}"
                        class="fm-settings-btn"
                    >

                        <i data-lucide="rotate-ccw"></i>

                        Reset Changes

                    </a>

                    <button
                        type="submit"
                        class="fm-settings-btn primary"
                    >

                        <i data-lucide="save"></i>

                        Save Settings

                    </button>

                </div>

            </footer>

        </form>

    </section>

</div>

<script>

(() => {

    const form = document.getElementById(
        'fm-dispatch-settings-form'
    );

    if (!form) {
        return;
    }

    const fields = [

        {
            input: 'fm-dispatch-radius',
            summary: 'fm-summary-radius',
            unit: 'km'
        },

        {
            input: 'fm-response-timeout',
            summary: 'fm-summary-response',
            unit: 'min'
        },

        {
            input: 'fm-overall-timeout',
            summary: 'fm-summary-overall',
            unit: 'min'
        }

    ];

    function updateSummary() {

        fields.forEach(field => {

            const input = document.getElementById(
                field.input
            );

            const summary = document.getElementById(
                field.summary
            );

            if (!input || !summary) {
                return;
            }

            summary.textContent =
                input.value !== '' && input.validity.valid
                    ? input.value + ' ' + field.unit
                    : 'Not valid';

        });

    }

    form.addEventListener(
        'input',
        updateSummary
    );

    updateSummary();

})();

</script>

@endsection