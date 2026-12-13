@extends('layouts.app')

@section('title', 'Mechanic Shop Dashboard')

@section('page_title', 'Mechanic shop dashboard')

@section('content')

@php

    $isVerified =
        $profile->verification_status === 'fully_verified';

    $verificationLabel = $isVerified
        ? 'Fully verified'
        : ucfirst(
            str_replace(
                '_',
                ' ',
                $profile->verification_status
                    ?? 'pending_verification'
            )
        );

    $availabilityStatus = $profile->availabilityStatus();

    $statusClass = match ($availabilityStatus) {
        'Available' => 'available',
        'Busy' => 'busy',
        default => 'offline',
    };

@endphp

<style>

    /*
    |--------------------------------------------------------------------------
    | FIXMOTO MECHANIC DASHBOARD
    |--------------------------------------------------------------------------
    */

    .fm-dashboard {
        --fm-red: #e30613;
        --fm-dark-red: #b9000b;
        --fm-soft-red: #fce8e9;
        --fm-text: #17191f;
        --fm-muted: #707580;
        --fm-border: #e2e4e8;
        --fm-white: #ffffff;

        max-width: 1600px;
        margin: 0 auto;
        padding: 26px 34px 48px;
        color: var(--fm-text);
        font-family: Inter, Segoe UI, Arial, sans-serif;
    }


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD HEADER
    |--------------------------------------------------------------------------
    */

    body:has(.fm-dashboard) {
        background: #f5f5f7;
    }

    body:has(.fm-dashboard) .topbar {
        min-height: 96px;
        height: auto;
        padding-top: 20px;
        padding-bottom: 20px;
        background:
            linear-gradient(
                125deg,
                #ffffff 65%,
                #f4f4f6 100%
            );
        border-bottom: 1px solid #e5e7eb;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .025);
    }

    body:has(.fm-dashboard) .topbar h1 {
        margin-top: 5px;
        font-size: clamp(20px, 2.1vw, 29px);
        font-weight: 800;
        letter-spacing: -.7px;
        color: #17191f;
    }

    body:has(.fm-dashboard) .eyebrow {
        color: #e30613;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .15em;
    }

    body:has(.fm-dashboard) .topbar .profile-chip {
        padding-left: 20px;
        border-left: 1px solid #e2e4e8;
    }

    body:has(.fm-dashboard) .topbar .profile-chip img {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        object-fit: cover;
        background: #f1f2f4;
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 1px #e2e4e8;
    }

    body:has(.fm-dashboard) .profile-chip strong {
        color: #17191f;
        font-size: 14px;
        font-weight: 750;
    }

    body:has(.fm-dashboard) .profile-chip small {
        color: #707580;
        font-size: 12px;
    }


    /*
    |--------------------------------------------------------------------------
    | SIDEBAR
    |--------------------------------------------------------------------------
    */

    body:has(.fm-dashboard) .role-sidebar {
        background:
            radial-gradient(
                circle at bottom left,
                rgba(227, 6, 19, .12),
                transparent 40%
            ),
            linear-gradient(
                160deg,
                #1b1b1f,
                #101114
            );

        border-right: 1px solid rgba(255, 255, 255, .05);

        box-shadow: 5px 0 24px rgba(0, 0, 0, .07);
    }

    body:has(.fm-dashboard) .role-sidebar nav {
        gap: 9px;
    }

    body:has(.fm-dashboard) .role-sidebar .nav-link {
        min-height: 46px;
        padding: 12px 15px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 650;
        transition: background .18s ease;
    }

    body:has(.fm-dashboard)
    .role-sidebar
    .nav-link.active {
        color: #ffffff;
        background:
            linear-gradient(
                100deg,
                #e30613,
                #850710
            );
        box-shadow: 0 5px 15px rgba(227, 6, 19, .18);
    }

    body:has(.fm-dashboard)
    .role-sidebar
    .nav-link.active svg {
        color: #ffffff;
    }

    body:has(.fm-dashboard)
    .role-sidebar
    .nav-link:not(.active):hover {
        background: rgba(255, 255, 255, .07);
        color: #ffffff;
    }

    body:has(.fm-dashboard) .logout-form {
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, .12);
    }


    /*
    |--------------------------------------------------------------------------
    | VERIFICATION NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    body:has(.fm-dashboard)
    .mechanic-verification-notices {
        position: relative;
        margin: 24px 34px 0;
        padding: 22px 24px 22px 88px;
        border: 1px solid #efd49b;
        border-radius: 16px;

        background:
            linear-gradient(
                115deg,
                #fff6e4,
                #fffdf7
            );

        color: #5e4818;

        box-shadow: 0 4px 14px rgba(115, 79, 5, .025);
    }

    body:has(.fm-dashboard)
    .mechanic-verification-notices::before {
        content: "";
        position: absolute;
        top: 22px;
        left: 22px;
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: #faeac8;
    }

    body:has(.fm-dashboard)
    .mechanic-verification-notices::after {
        content: "✓";
        position: absolute;
        top: 32px;
        left: 32px;
        width: 26px;
        height: 26px;
        display: grid;
        place-items: center;
        border: 2px solid #ba7b11;
        border-radius: 50%;
        color: #ba7b11;
        font-weight: 800;
        font-size: 15px;
    }

    body:has(.fm-dashboard)
    .mechanic-verification-notices strong {
        display: block;
        margin-bottom: 12px;
        font-size: 16px;
        font-weight: 750;
        color: #302719;
    }

    body:has(.fm-dashboard)
    .mechanic-verification-notices p {
        position: relative;
        margin: 7px 0;
        padding-left: 15px;
        font-size: 13px;
        line-height: 1.65;
        color: #71603b;
    }

    body:has(.fm-dashboard)
    .mechanic-verification-notices p::before {
        content: "";
        position: absolute;
        top: 8px;
        left: 0;
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #bf8a2b;
    }


    /*
    |--------------------------------------------------------------------------
    | GENERAL SECTION HEADER
    |--------------------------------------------------------------------------
    */

    .fm-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }

    .fm-section-heading h2 {
        margin: 0 0 5px;
        font-size: 19px;
        font-weight: 750;
        letter-spacing: -.4px;
        color: var(--fm-text);
    }

    .fm-section-heading p {
        margin: 0;
        font-size: 13px;
        line-height: 1.6;
        color: var(--fm-muted);
    }

    .fm-section-tag {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border: 1px solid var(--fm-border);
        border-radius: 9px;
        background: #ffffff;
        color: #676c75;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
    }

    .fm-section-tag svg {
        width: 15px;
        height: 15px;
    }


    /*
    |--------------------------------------------------------------------------
    | MECHANIC AVAILABILITY ALERT
    |--------------------------------------------------------------------------
    */

    .fm-availability-alert {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        padding: 23px 24px;
        margin-bottom: 25px;
        border: 1px solid #f2bec2;
        border-radius: 16px;

        background:
            linear-gradient(
                120deg,
                #fff7f7,
                #fde9eb
            );
    }

    .fm-alert-icon {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 14px;
        color: var(--fm-red);
        background: #fbd8dc;
    }

    .fm-alert-icon svg {
        width: 27px;
        height: 27px;
        stroke-width: 1.9;
    }

    .fm-alert-content {
        flex: 1;
        min-width: 0;
        padding-left: 20px;
        border-left: 1px solid #edb5ba;
    }

    .fm-alert-content h3 {
        margin: 0 0 7px;
        font-size: 17px;
        line-height: 1.4;
        font-weight: 750;
        color: #8b1019;
    }

    .fm-alert-content p {
        margin: 0 0 15px;
        color: #87535a;
        font-size: 13px;
        line-height: 1.75;
    }

    .fm-alert-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 40px;
        padding: 11px 16px;
        border-radius: 9px;
        background: var(--fm-red);
        color: #ffffff !important;
        font-size: 12px;
        font-weight: 750;
        text-decoration: none;
        transition: background .18s ease;
    }

    .fm-alert-button:hover {
        background: var(--fm-dark-red);
    }

    .fm-alert-button svg {
        width: 17px;
        height: 17px;
    }


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD STATISTICS
    |--------------------------------------------------------------------------
    */

    .fm-dashboard-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 24px;
    }

    .fm-stat-card {
        position: relative;
        isolation: isolate;
        min-width: 0;
        min-height: 175px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 18px;
        padding: 22px;
        overflow: hidden;

        border: 1px solid var(--fm-border);
        border-radius: 17px;
        background: var(--fm-white);

        box-shadow:
            0 4px 7px rgba(15, 23, 42, .025),
            0 8px 20px rgba(15, 23, 42, .035);

        transition:
            transform .2s ease,
            box-shadow .2s ease;
    }

    .fm-stat-card:hover {
        transform: translateY(-3px);

        box-shadow:
            0 10px 24px rgba(15, 23, 42, .08);
    }

    .fm-stat-card::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 145px;
        height: 145px;
        bottom: -100px;
        right: -35px;
        border-radius: 50%;
        background: #fdf0f1;
        pointer-events: none;
    }

    .fm-stat-card.fm-verification-stat::before {
        content: "";
        position: absolute;
        inset: auto 0 0;
        height: 3px;
        background:
            linear-gradient(
                90deg,
                #e30613,
                #ff777e
            );
    }

    .fm-stat-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
    }

    .fm-stat-label {
        font-size: 11px;
        font-weight: 750;
        line-height: 1.6;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: #6c717d;
    }

    .fm-stat-icon {
        width: 45px;
        height: 45px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 12px;
        color: var(--fm-red);
        background: var(--fm-soft-red);
    }

    .fm-stat-icon svg {
        width: 23px;
        height: 23px;
        stroke-width: 1.9;
    }

    .fm-stat-value {
        display: block;
        margin-bottom: 7px;
        color: var(--fm-text);
        font-size: 37px;
        line-height: 1.12;
        font-weight: 800;
        letter-spacing: -1.5px;
    }

    .fm-stat-value.verification {
        font-size: 25px;
        line-height: 1.25;
        letter-spacing: -.6px;
        overflow-wrap: anywhere;
    }

    .fm-stat-description {
        display: block;
        color: var(--fm-muted);
        font-size: 11px;
        line-height: 1.5;
    }


    /*
    |--------------------------------------------------------------------------
    | SHOP INFORMATION PANEL
    |--------------------------------------------------------------------------
    */

    .fm-shop-panel {
        padding: 25px;
        border: 1px solid var(--fm-border);
        border-radius: 18px;
        background: #ffffff;

        box-shadow:
            0 5px 18px rgba(15, 23, 42, .04);
    }

    .fm-shop-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding-bottom: 23px;
        border-bottom: 1px solid #eceef1;
    }

    .fm-shop-identity {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 17px;
    }

    .fm-shop-icon {
        width: 67px;
        height: 67px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 16px;
        background: var(--fm-soft-red);
        color: var(--fm-red);
    }

    .fm-shop-icon svg {
        width: 32px;
        height: 32px;
        stroke-width: 1.8;
    }

    .fm-shop-details {
        min-width: 0;
    }

    .fm-shop-eyebrow {
        display: block;
        margin-bottom: 5px;
        color: var(--fm-red);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .fm-shop-details h2 {
        margin: 0 0 8px;
        font-size: 23px;
        line-height: 1.3;
        font-weight: 800;
        letter-spacing: -.5px;
        color: var(--fm-text);
        overflow-wrap: anywhere;
    }

    .fm-shop-address {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin: 0;
        color: var(--fm-muted);
        font-size: 13px;
        line-height: 1.65;
    }

    .fm-shop-address svg {
        width: 16px;
        height: 16px;
        margin-top: 2px;
        flex-shrink: 0;
    }


    /*
    |--------------------------------------------------------------------------
    | AVAILABILITY BADGES
    |--------------------------------------------------------------------------
    */

    .fm-shop-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .fm-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .fm-shop-status.available {
        background: #e6f6eb;
        color: #188249;
        border: 1px solid #c7e9d2;
    }

    .fm-shop-status.busy {
        background: #fff2d9;
        color: #a2680a;
        border: 1px solid #f4dfb7;
    }

    .fm-shop-status.offline {
        background: #f0f1f3;
        color: #737984;
        border: 1px solid #e3e5e9;
    }


    /*
    |--------------------------------------------------------------------------
    | QUICK SHOP OVERVIEW
    |--------------------------------------------------------------------------
    */

    .fm-shop-overview {
        display: flex;
        align-items: center;
        gap: 25px;
        padding: 19px 0;
        border-bottom: 1px solid #eceef1;
    }

    .fm-overview-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .fm-overview-item svg {
        width: 19px;
        height: 19px;
        color: var(--fm-red);
    }

    .fm-overview-item span {
        display: block;
        font-size: 11px;
        color: var(--fm-muted);
    }

    .fm-overview-item strong {
        display: block;
        margin-top: 3px;
        font-size: 13px;
        font-weight: 750;
        color: var(--fm-text);
    }

    .fm-overview-divider {
        width: 1px;
        height: 32px;
        background: #e5e7eb;
    }


    /*
    |--------------------------------------------------------------------------
    | QUICK ACTIONS HEADER
    |--------------------------------------------------------------------------
    */

    .fm-quick-heading {
        margin-top: 24px;
        margin-bottom: 17px;
    }

    .fm-quick-heading h3 {
        margin: 0 0 6px;
        font-size: 17px;
        font-weight: 750;
        color: var(--fm-text);
    }

    .fm-quick-heading p {
        margin: 0;
        color: var(--fm-muted);
        font-size: 12px;
        line-height: 1.7;
    }


    /*
    |--------------------------------------------------------------------------
    | QUICK ACTION CARDS
    |--------------------------------------------------------------------------
    */

    .fm-quick-actions {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
    }

    .fm-action-card {
        min-width: 0;
        min-height: 195px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
        padding: 20px;
        border: 1px solid var(--fm-border);
        border-radius: 13px;
        background: #ffffff;
        text-decoration: none;
        color: var(--fm-text);

        transition:
            background .2s ease,
            border-color .2s ease,
            transform .2s ease,
            box-shadow .2s ease;
    }

    .fm-action-card:hover {
        border-color: #efadb2;
        background: #fffafa;
        transform: translateY(-2px);
        box-shadow: 0 5px 18px rgba(227, 6, 19, .06);
    }

    .fm-action-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
    }

    .fm-action-icon {
        width: 43px;
        height: 43px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: var(--fm-soft-red);
        color: var(--fm-red);
    }

    .fm-action-icon svg {
        width: 21px;
        height: 21px;
        stroke-width: 1.9;
    }

    .fm-action-arrow {
        width: 19px;
        height: 19px;
        color: #9196a0;
    }

    .fm-action-card:hover .fm-action-arrow {
        color: var(--fm-red);
    }

    .fm-action-card h3 {
        margin: 2px 0 0;
        font-size: 15px;
        font-weight: 750;
        color: var(--fm-text);
    }

    .fm-action-card p {
        margin: 0;
        font-size: 12px;
        line-height: 1.7;
        color: var(--fm-muted);
    }

    .fm-action-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: auto;
        padding-top: 5px;
        color: var(--fm-red);
        font-size: 12px;
        font-weight: 750;
    }

    .fm-action-link svg {
        width: 15px;
        height: 15px;
    }


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD FOOTER
    |--------------------------------------------------------------------------
    */

    .fm-dashboard-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-top: 25px;
        color: #9196a0;
        font-size: 11px;
    }

    .fm-footer-brand {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .fm-footer-brand svg {
        width: 15px;
        height: 15px;
    }


    /*
    |--------------------------------------------------------------------------
    | ACCESSIBILITY
    |--------------------------------------------------------------------------
    */

    .fm-dashboard a:focus-visible {
        outline: 3px solid rgba(227, 6, 19, .3);
        outline-offset: 4px;
    }


    /*
    |--------------------------------------------------------------------------
    | TABLET RESPONSIVE DESIGN
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1200px) {

        .fm-dashboard-stats {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

        .fm-stat-card {
            min-height: 155px;
        }

    }

    @media (max-width: 900px) {

        .fm-dashboard {
            padding: 22px 18px 35px;
        }

        body:has(.fm-dashboard) .topbar {
            min-height: 80px;
            padding: 15px 18px;
        }

        body:has(.fm-dashboard)
        .mechanic-verification-notices {
            margin: 18px 18px 0;
        }

        .fm-quick-actions {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

    }


    /*
    |--------------------------------------------------------------------------
    | MOBILE RESPONSIVE DESIGN
    |--------------------------------------------------------------------------
    */

    @media (max-width: 580px) {

        .fm-dashboard {
            padding: 20px 15px 30px;
        }

        .fm-section-heading {
            align-items: flex-start;
        }

        .fm-section-heading h2 {
            font-size: 18px;
        }

        .fm-section-tag {
            display: none;
        }

        .fm-dashboard-stats {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
            gap: 11px;
        }

        .fm-stat-card {
            min-height: 155px;
            padding: 15px;
            border-radius: 13px;
        }

        .fm-stat-top {
            gap: 7px;
        }

        .fm-stat-label {
            font-size: 9px;
        }

        .fm-stat-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
        }

        .fm-stat-icon svg {
            width: 18px;
            height: 18px;
        }

        .fm-stat-value {
            font-size: 30px;
        }

        .fm-stat-value.verification {
            font-size: 20px;
        }

        .fm-stat-description {
            font-size: 10px;
        }

        .fm-availability-alert {
            gap: 12px;
            padding: 16px;
        }

        .fm-alert-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
        }

        .fm-alert-icon svg {
            width: 20px;
            height: 20px;
        }

        .fm-alert-content {
            padding-left: 12px;
        }

        .fm-alert-content h3 {
            font-size: 14px;
        }

        .fm-alert-content p {
            font-size: 12px;
        }

        .fm-alert-button {
            font-size: 11px;
            padding: 10px 12px;
        }

        .fm-shop-panel {
            padding: 18px;
        }

        .fm-shop-heading {
            flex-wrap: wrap;
        }

        .fm-shop-identity {
            gap: 12px;
        }

        .fm-shop-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
        }

        .fm-shop-icon svg {
            width: 24px;
            height: 24px;
        }

        .fm-shop-details h2 {
            font-size: 19px;
        }

        .fm-shop-address {
            font-size: 12px;
        }

        .fm-shop-overview {
            flex-wrap: wrap;
            gap: 15px;
        }

        .fm-overview-divider {
            display: none;
        }

        .fm-quick-actions {
            grid-template-columns: 1fr;
        }

        .fm-action-card {
            min-height: 170px;
        }

        .fm-dashboard-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        body:has(.fm-dashboard)
        .mechanic-verification-notices {
            margin: 16px 15px 0;
            padding: 17px 17px 17px 65px;
        }

        body:has(.fm-dashboard)
        .mechanic-verification-notices::before {
            top: 17px;
            left: 15px;
            width: 36px;
            height: 36px;
        }

        body:has(.fm-dashboard)
        .mechanic-verification-notices::after {
            top: 24px;
            left: 22px;
            width: 22px;
            height: 22px;
            font-size: 12px;
        }

        body:has(.fm-dashboard)
        .mechanic-verification-notices strong {
            font-size: 14px;
        }

        body:has(.fm-dashboard)
        .mechanic-verification-notices p {
            font-size: 12px;
        }

    }

    @media (max-width: 350px) {

        .fm-dashboard-stats {
            grid-template-columns: 1fr;
        }

    }

    @media (prefers-reduced-motion: reduce) {

        .fm-dashboard *,
        .fm-dashboard *::before,
        .fm-dashboard *::after {
            transition: none !important;
            animation: none !important;
        }

    }


    /* FIXMOTO MODERN MECHANIC DASHBOARD */

    .fm-dashboard {

        --fm-red: #c90000;
        --fm-dark-red: #a90000;
        --fm-soft-red: #fff0f0;
        --fm-text: #171717;
        --fm-muted: #6b7280;
        --fm-border: #e5e7eb;

        padding: 24px 30px 36px;

    }

    .fm-dashboard,
    .fm-dashboard * {

        box-sizing: border-box;

    }

    .fm-dashboard a:focus-visible,
    .fm-dashboard button:focus-visible {

        outline: 2px solid #c90000;
        outline-offset: 4px;

    }


    /* ==========================================
       WELCOME SECTION
    ========================================== */

    .fm-modern-welcome {

        display: flex;
        flex-direction: column;

        gap: 17px;

        margin-bottom: 20px;
        padding: 24px;

        background: #ffffff;

        border: 1px solid #e5e7eb;
        border-radius: 18px;

        box-shadow:
            0 3px 12px rgba(0,0,0,.025);

    }

    .fm-modern-shop {

        display: flex;

        align-items: center;
        justify-content: space-between;

        flex-wrap: wrap;

        gap: 15px;

    }

    .fm-modern-identity {

        display: flex;

        align-items: center;

        gap: 15px;

        min-width: 0;

    }

    .fm-modern-shop-title {

        min-width: 0;

    }

    .fm-modern-shop-icon {

        display: grid;

        place-items: center;

        width: 60px;
        height: 60px;

        flex: 0 0 60px;

        background: #fee2e2;

        color: #c90000;

        border-radius: 15px;

    }

    .fm-modern-shop-icon svg {

        width: 30px;
        height: 30px;

    }

    .fm-modern-eyebrow {

        display: block;

        color: #c90000;

        font-size: 10px;
        font-weight: 800;

        letter-spacing: 1.2px;

        margin-bottom: 5px;

    }

    .fm-modern-shop-title h2 {

        margin: 0 0 5px;

        color: #171717;

        font-size: clamp(22px, 3vw, 30px);

        font-weight: 800;

        overflow-wrap: anywhere;

    }

    .fm-modern-verification {

        display: inline-flex;

        align-items: center;

        gap: 5px;

        color: #525252;

        font-size: 12px;
        font-weight: 650;

    }

    .fm-modern-verification svg {

        width: 15px;
        height: 15px;

    }

    .fm-modern-description {

        margin: 0;

        font-size: 13px;

        line-height: 1.6;

        color: #6b7280;

    }


    /* ==========================================
       PRIMARY QUICK ACTIONS
    ========================================== */

    .fm-modern-actions {

        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 12px;

    }

    .fm-modern-action {

        display: flex;

        flex-direction: column;

        align-items: flex-start;

        gap: 8px;

        min-width: 0;
        min-height: 120px;

        padding: 18px;

        border: 1px solid transparent;
        border-radius: 13px;

        text-decoration: none !important;

        transition:
            background .2s,
            transform .2s,
            box-shadow .2s;

    }

    .fm-modern-action:hover {

        transform: translateY(-2px);

        box-shadow:
            0 5px 15px rgba(0,0,0,.06);

    }

    .fm-modern-action.primary {

        background: #c90000;

        color: #ffffff !important;

    }

    .fm-modern-action.primary:hover {

        background: #a90000;

    }

    .fm-modern-action.secondary {

        background: #fff1f1;

        color: #c90000 !important;

        border-color: #fecaca;

    }

    .fm-modern-action.secondary:hover {

        background: #fee2e2;

    }

    .fm-modern-action-top {

        display: flex;

        align-items: center;

        justify-content: space-between;

        width: 100%;

        margin-bottom: 4px;

    }

    .fm-modern-action-top svg {

        width: 23px;
        height: 23px;

    }

    .fm-modern-action-top svg:last-child {

        width: 16px;
        height: 16px;

    }

    .fm-modern-action strong {

        font-size: 15px;

        font-weight: 750;

        line-height: 1.5;

    }

    .fm-modern-action small {

        font-size: 12px;

        line-height: 1.5;

        opacity: .95;

    }


    /* ==========================================
       COMPACT APPOINTMENT OVERVIEW
    ========================================== */

    .fm-dashboard .fm-appointment-overview {

        margin: 0 0 20px;

        padding: 22px;

        border-radius: 16px;

    }

    .fm-dashboard .fm-appointment-grid {

        display: grid;

        grid-template-columns:
            repeat(5, minmax(0, 1fr));

        gap: 10px;

    }

    .fm-dashboard .fm-appointment-card {

        min-width: 0;

        padding: 14px;

        background: #fafafa;

        border-radius: 11px;

    }

    .fm-dashboard .fm-appointment-label {

        font-size: 12px;

        line-height: 1.5;

        overflow-wrap: anywhere;

    }

    .fm-dashboard .fm-appointment-value {

        font-size: 27px;

        line-height: 1.2;

        font-weight: 800;

    }


    /* ==========================================
       COMPACT SHOP STATISTICS
    ========================================== */

    .fm-dashboard .fm-dashboard-stats {

        grid-template-columns:
            repeat(4, minmax(0, 1fr));

        gap: 12px;

        margin-bottom: 20px;

    }

    .fm-dashboard .fm-stat-card {

        min-height: 130px;

        padding: 18px;

        gap: 12px;

        border-radius: 14px;

        box-shadow:
            0 3px 12px rgba(0,0,0,.025);

    }

    .fm-dashboard .fm-stat-card::after {

        display: none;

    }

    .fm-dashboard .fm-stat-label {

        font-size: 11px;

        font-weight: 650;

        line-height: 1.5;

    }

    .fm-dashboard .fm-stat-value {

        font-size: 29px;

        line-height: 1.25;

    }

    .fm-dashboard .fm-stat-value.verification {

        font-size: clamp(16px, 1.5vw, 21px);

        overflow-wrap: anywhere;

    }

    .fm-dashboard .fm-stat-description {

        font-size: 11px;

        line-height: 1.5;

    }

    .fm-dashboard .fm-stat-icon {

        width: 38px;
        height: 38px;

        flex: 0 0 38px;

        border-radius: 10px;

    }

    .fm-dashboard .fm-stat-icon svg {

        width: 20px;
        height: 20px;

    }


    /* ==========================================
       MECHANIC AVAILABILITY
    ========================================== */

    .fm-modern-availability {

        padding: 20px;

        margin-bottom: 20px;

        background: #ffffff;

        border: 1px solid #e5e7eb;

        border-radius: 15px;

    }

    .fm-modern-availability-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        flex-wrap: wrap;

        gap: 15px;

        margin-bottom: 16px;

    }

    .fm-modern-availability-title {

        display: flex;

        align-items: center;

        gap: 12px;

    }

    .fm-modern-availability-icon {

        display: grid;

        place-items: center;

        width: 43px;
        height: 43px;

        flex: 0 0 43px;

        border-radius: 11px;

        background: #dcfce7;

        color: #15803d;

    }

    .fm-modern-availability-icon svg {

        width: 23px;
        height: 23px;

    }

    .fm-modern-availability-title h3 {

        margin: 0 0 4px;

        font-size: 16px;

        font-weight: 750;

    }

    .fm-modern-availability-title p {

        margin: 0;

        font-size: 12px;

        color: #6b7280;

    }

    .fm-modern-availability-count {

        color: #15803d;

        font-size: 14px;

        font-weight: 750;

    }

    .fm-modern-progress {

        height: 9px;

        overflow: hidden;

        background: #e5e7eb;

        border-radius: 20px;

    }

    .fm-modern-progress-fill {

        height: 100%;

        background: #15803d;

        border-radius: 20px;

        transition: width .3s ease;

    }

    .fm-modern-availability-footer {

        display: flex;

        align-items: center;

        justify-content: space-between;

        flex-wrap: wrap;

        gap: 10px;

        margin-top: 12px;

        font-size: 12px;

        color: #6b7280;

    }

    .fm-modern-availability-footer a {

        display: inline-flex;

        align-items: center;

        gap: 6px;

        color: #c90000;

        font-weight: 700;

        text-decoration: none;

    }

    .fm-modern-availability-footer svg {

        width: 15px;
        height: 15px;

    }


    /* ==========================================
       SHOP INFORMATION AND QUICK ACTIONS
    ========================================== */

    .fm-dashboard .fm-shop-panel {

        padding: 22px;

        border-radius: 16px;

        box-shadow:
            0 3px 12px rgba(0,0,0,.025);

    }

    .fm-dashboard .fm-shop-icon {

        width: 55px;
        height: 55px;

        flex-basis: 55px;

        border-radius: 12px;

    }

    .fm-dashboard .fm-shop-details h2 {

        font-size: 23px;

    }

    .fm-dashboard .fm-shop-address {

        font-size: 12px;

        overflow-wrap: anywhere;

    }

    .fm-dashboard .fm-quick-actions {

        display: grid;

        grid-template-columns:
            repeat(4, minmax(0, 1fr));

        gap: 12px;

    }

    .fm-dashboard .fm-action-card {

        min-width: 0;

        min-height: 165px;

        padding: 16px;

        gap: 10px;

        border-radius: 12px;

    }

    .fm-dashboard .fm-action-card h3 {

        font-size: 14px;

        line-height: 1.5;

    }

    .fm-dashboard .fm-action-card p {

        font-size: 12px;

        line-height: 1.6;

    }

    .fm-dashboard .fm-action-icon {

        width: 40px;
        height: 40px;

        border-radius: 10px;

    }

    .fm-dashboard .fm-action-link {

        font-size: 12px;

    }


    /* ==========================================
       RESPONSIVE TABLET
    ========================================== */

    @@media (max-width: 1250px) {

        .fm-dashboard .fm-dashboard-stats {

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

        }

        .fm-dashboard .fm-appointment-grid {

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

        }

        .fm-dashboard .fm-quick-actions {

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

        }

    }

    @@media (max-width: 900px) {

        .fm-dashboard {

            padding: 20px 18px 30px;

        }

    }


    /* ==========================================
       RESPONSIVE MOBILE
    ========================================== */

    @@media (max-width: 600px) {

        .fm-dashboard {

            padding: 15px 12px 25px;

        }

        .fm-modern-welcome {

            padding: 17px;

            gap: 15px;

            border-radius: 14px;

        }

        .fm-modern-shop-icon {

            width: 46px;
            height: 46px;

            flex-basis: 46px;

        }

        .fm-modern-shop-icon svg {

            width: 24px;
            height: 24px;

        }

        .fm-modern-shop-title h2 {

            font-size: 22px;

        }

        .fm-modern-actions {

            gap: 8px;

        }

        .fm-modern-action {

            padding: 13px;

            min-height: 118px;

        }

        .fm-modern-action strong {

            font-size: 13px;

        }

        .fm-modern-action small {

            font-size: 11px;

        }

        .fm-dashboard .fm-dashboard-stats {

            gap: 9px;

        }

        .fm-dashboard .fm-stat-card {

            min-height: 125px;

            padding: 13px;

        }

        .fm-dashboard .fm-stat-value {

            font-size: 25px;

        }

        .fm-dashboard .fm-stat-value.verification {

            font-size: 16px;

        }

        .fm-dashboard .fm-stat-label {

            font-size: 11px;

        }

        .fm-dashboard .fm-appointment-overview {

            padding: 15px;

        }

        .fm-dashboard .fm-appointment-grid {

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 8px;

        }

        .fm-dashboard .fm-appointment-card {

            padding: 12px;

        }

        .fm-modern-availability {

            padding: 15px;

        }

        .fm-modern-availability-title h3 {

            font-size: 14px;

        }

        .fm-modern-availability-title p {

            font-size: 11px;

        }

        .fm-dashboard .fm-shop-panel {

            padding: 16px;

        }

        .fm-dashboard .fm-quick-actions {

            grid-template-columns:
                minmax(0, 1fr);

        }

        .fm-dashboard .fm-action-card {

            min-height: 140px;

        }

    }

    @@media (max-width: 360px) {

        .fm-modern-actions,

        .fm-dashboard .fm-dashboard-stats {

            grid-template-columns:
                minmax(0, 1fr);

        }

    }

    @@media (prefers-reduced-motion: reduce) {

        .fm-dashboard * {

            transition: none !important;

        }

        .fm-modern-action:hover {

            transform: none;

        }

    }

</style>


{{-- ==========================================
     MECHANIC SHOP DASHBOARD
     ========================================== --}}

<div class="fm-dashboard">


    {{-- DASHBOARD OVERVIEW HEADING --}}

    
    {{-- FIXMOTO MODERN DASHBOARD HEADER --}}

    <section class="fm-modern-welcome">

        <div class="fm-modern-shop">

            <div class="fm-modern-identity">

                <span class="fm-modern-shop-icon">

                    <i data-lucide="store"></i>

                </span>

                <div class="fm-modern-shop-title">

                    <span class="fm-modern-eyebrow">

                        FIXMOTO - MECHANIC SHOP

                    </span>

                    <h2>

                        {{ $profile->shop_name }}

                    </h2>

                    <span class="fm-modern-verification">

                        <i data-lucide="badge-check"></i>

                        {{ $verificationLabel }}

                    </span>

                </div>

            </div>

            <span class="fm-shop-status {{ $statusClass }}">

                <span class="fm-status-dot"></span>

                {{ $availabilityStatus }}

            </span>

        </div>

        <p class="fm-modern-description">

            Manage your daily operations, service requests,
            appointments and mechanic team.

        </p>

        <div class="fm-modern-actions">

            {{-- SHOP REQUESTS --}}

            <a
                href="{{ route('mechanic.shop-requests') }}"
                class="fm-modern-action primary"
            >

                <div class="fm-modern-action-top">

                    <i data-lucide="radio"></i>

                    <i data-lucide="arrow-up-right"></i>

                </div>

                <strong>

                    Shop Requests

                </strong>

                <small>

                    {{ $offerCount }} incoming request(s)

                </small>

            </a>

            {{-- APPOINTMENT REQUESTS --}}

            <a
                href="{{ route('mechanic.appointments') }}"
                class="fm-modern-action secondary"
            >

                <div class="fm-modern-action-top">

                    <i data-lucide="calendar-days"></i>

                    <i data-lucide="arrow-up-right"></i>

                </div>

                <strong>

                    Appointment Requests

                </strong>

                <small>

                    {{ $appointmentOverview['pending'] ?? 0 }}
                    pending appointment(s)

                </small>

            </a>

        </div>

    </section>



    {{-- ======================================
         MECHANIC AVAILABILITY WARNING
         ====================================== --}}

    @if($availableMemberCount === 0)

        <section class="fm-availability-alert"
                 role="status">

            <div class="fm-alert-icon">

                <i data-lucide="users"></i>

            </div>

            <div class="fm-alert-content">

                <h3>
                    No mechanics are currently available
                </h3>

                <p>

                    Your shop cannot receive or accept
                    new service requests until at least
                    one mechanic is available.

                    @if($activeJobCount > 0)

                        Your mechanic team currently has
                        {{ $activeJobCount }}
                        active
                        {{ $activeJobCount === 1
                            ? 'request'
                            : 'requests' }}.

                    @endif

                </p>

                <a href="{{ route('mechanic.team') }}"
                   class="fm-alert-button">

                    Manage mechanic availability

                    <i data-lucide="arrow-right"></i>

                </a>

            </div>

        </section>

    @endif


    {{-- ======================================
         DASHBOARD STATISTICS
         ====================================== --}}

    @include('appointments.dashboard-overview', ['appointmentRoute' => 'mechanic.appointments'])

    <section class="fm-dashboard-stats"
             aria-label="Shop statistics">


        {{-- VERIFICATION STATUS --}}

        <article class="fm-stat-card fm-verification-stat">

            <div class="fm-stat-top">

                <span class="fm-stat-label">

                    Verification

                </span>

                <span class="fm-stat-icon">

                    <i data-lucide="badge-check"></i>

                </span>

            </div>

            <div>

                <strong class="fm-stat-value verification">

                    {{ $verificationLabel }}

                </strong>

                <small class="fm-stat-description">

                    {{ $isVerified
                        ? 'Shop account approved'
                        : 'Shop verification status' }}

                </small>

            </div>

        </article>


        {{-- INCOMING REQUESTS --}}

        <article class="fm-stat-card">

            <div class="fm-stat-top">

                <span class="fm-stat-label">

                    Incoming shop requests

                </span>

                <span class="fm-stat-icon">

                    <i data-lucide="radio"></i>

                </span>

            </div>

            <div>

                <strong class="fm-stat-value">

                    {{ $offerCount }}

                </strong>

                <small class="fm-stat-description">

                    Waiting for acceptance

                </small>

            </div>

        </article>


        {{-- ACTIVE REQUESTS --}}

        <article class="fm-stat-card">

            <div class="fm-stat-top">

                <span class="fm-stat-label">

                    Active requests

                </span>

                <span class="fm-stat-icon">

                    <i data-lucide="briefcase"></i>

                </span>

            </div>

            <div>

                <strong class="fm-stat-value">

                    {{ $activeJobCount }}

                </strong>

                <small class="fm-stat-description">

                    Currently in progress

                </small>

            </div>

        </article>


        {{-- ACTIVE MECHANICS --}}

        <article class="fm-stat-card">

            <div class="fm-stat-top">

                <span class="fm-stat-label">

                    Active mechanics

                </span>

                <span class="fm-stat-icon">

                    <i data-lucide="users"></i>

                </span>

            </div>

            <div>

                <strong class="fm-stat-value">

                    {{ $profile->active_members_count }}

                </strong>

                <small class="fm-stat-description">

                    {{ $teamMemberCount }} registered mechanics

                </small>

            </div>

        </article>

    </section>


    {{-- ======================================
         SHOP INFORMATION
         ====================================== --}}

    
    {{-- FIXMOTO MECHANIC AVAILABILITY --}}

    @php

        $totalActiveMechanics =
            (int) $profile->active_members_count;

        $availableMechanics =
            (int) $availableMemberCount;

        $availabilityPercentage =
            $totalActiveMechanics > 0

                ? min(
                    100,
                    max(
                        0,
                        round(
                            ($availableMechanics /
                            $totalActiveMechanics) * 100
                        )
                    )
                )

                : 0;

    @endphp

    <section class="fm-modern-availability">

        <div class="fm-modern-availability-header">

            <div class="fm-modern-availability-title">

                <span class="fm-modern-availability-icon">

                    <i data-lucide="users"></i>

                </span>

                <div>

                    <h3>Mechanic Availability</h3>

                    <p>

                        Currently available members of your team.

                    </p>

                </div>

            </div>

            <strong class="fm-modern-availability-count">

                {{ $availableMechanics }}

                of

                {{ $totalActiveMechanics }}

                available

            </strong>

        </div>

        <div
            class="fm-modern-progress"
            role="progressbar"
            aria-label="Mechanic availability"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-valuenow="{{ $availabilityPercentage }}"
        >

            <div
                class="fm-modern-progress-fill"
                style="width: {{ $availabilityPercentage }}%;"
            ></div>

        </div>

        <div class="fm-modern-availability-footer">

            <span>

                {{ $availabilityPercentage }}% of active mechanics
                currently available

            </span>

            <a href="{{ route('mechanic.team') }}">

                Manage Team

                <i data-lucide="arrow-right"></i>

            </a>

        </div>

    </section>

    {{-- MECHANIC PERFORMANCE CHART --}}

    @include('mechanic.partials.performance-chart', [
        'performance' => $mechanicPerformance
    ])

<section class="fm-shop-panel">


        {{-- SHOP NAME AND STATUS --}}

        <div class="fm-shop-heading">

            <div class="fm-shop-identity">

                <div class="fm-shop-icon">

                    <i data-lucide="store"></i>

                </div>

                <div class="fm-shop-details">

                    <span class="fm-shop-eyebrow">

                        Mechanic shop

                    </span>

                    <h2>

                        {{ $profile->shop_name }}

                    </h2>

                    <p class="fm-shop-address">

                        <i data-lucide="map-pin"></i>

                        <span>

                            {{ $profile->service_address
                                ?: 'Shop address not yet configured' }}

                        </span>

                    </p>

                </div>

            </div>


            {{-- DYNAMIC SHOP AVAILABILITY --}}

            <span class="fm-shop-status {{ $statusClass }}">

                <span class="fm-status-dot"></span>

                {{ $availabilityStatus }}

            </span>

        </div>


        {{-- ==================================
             QUICK SHOP INFORMATION
             ================================== --}}

        <div class="fm-shop-overview">

            <div class="fm-overview-item">

                <i data-lucide="users"></i>

                <div>

                    <span>Available mechanics</span>

                    <strong>

                        {{ $availableMemberCount }}
                        of
                        {{ $profile->active_members_count }}

                    </strong>

                </div>

            </div>


            <div class="fm-overview-divider"></div>


            <div class="fm-overview-item">

                <i data-lucide="briefcase"></i>

                <div>

                    <span>Active requests</span>

                    <strong>

                        {{ $activeJobCount }}
                        {{ $activeJobCount === 1
                            ? 'request'
                            : 'requests' }}

                    </strong>

                </div>

            </div>


            <div class="fm-overview-divider"></div>


            <div class="fm-overview-item">

                <i data-lucide="shield-check"></i>

                <div>

                    <span>Account status</span>

                    <strong>

                        {{ $verificationLabel }}

                    </strong>

                </div>

            </div>

        </div>


        {{-- ==================================
             QUICK ACTIONS
             ================================== --}}

        <div class="fm-quick-heading">

            <h3>Quick actions</h3>

            <p>

                Manage shop requests, dispatch mechanics,
                and keep your shop information up to date.

            </p>

        </div>


        <div class="fm-quick-actions">

            {{-- FIXMOTO REPORTS QUICK ACTION --}}

            @if(\Illuminate\Support\Facades\Route::has('mechanic.reports'))

                <a
                    href="{{ route('mechanic.reports') }}"
                    class="fm-action-card"
                >

                    <div class="fm-action-top">

                        <span class="fm-action-icon">

                            <i data-lucide="file-text"></i>

                        </span>

                        <i
                            data-lucide="arrow-up-right"
                            class="fm-action-arrow"
                        ></i>

                    </div>

                    <h3>Reports</h3>

                    <p>

                        Review service records, appointment
                        transactions and mechanic reports.

                    </p>

                    <span class="fm-action-link">

                        View reports

                        <i data-lucide="arrow-right"></i>

                    </span>

                </a>

            @endif



            {{-- SHOP REQUESTS --}}

            <a href="{{ route('mechanic.shop-requests') }}"
               class="fm-action-card">

                <div class="fm-action-top">

                    <span class="fm-action-icon">

                        <i data-lucide="briefcase"></i>

                    </span>

                    <i data-lucide="arrow-up-right"
                       class="fm-action-arrow"></i>

                </div>

                <h3>Shop requests</h3>

                <p>

                    Review incoming service offers,
                    assign qualified mechanics,
                    and monitor active requests.

                </p>

                <span class="fm-action-link">

                    Open requests

                    <i data-lucide="arrow-right"></i>

                </span>

            </a>


            {{-- MECHANIC TEAM --}}

            <a href="{{ route('mechanic.team') }}"
               class="fm-action-card">

                <div class="fm-action-top">

                    <span class="fm-action-icon">

                        <i data-lucide="users"></i>

                    </span>

                    <i data-lucide="arrow-up-right"
                       class="fm-action-arrow"></i>

                </div>

                <h3>Mechanic team</h3>

                <p>

                    Add mechanics, manage their
                    specializations, and update
                    team availability.

                </p>

                <span class="fm-action-link">

                    Manage team

                    <i data-lucide="arrow-right"></i>

                </span>

            </a>


            {{-- SHOP PROFILE --}}

            <a href="{{ route('mechanic.shop-profile') }}"
               class="fm-action-card">

                <div class="fm-action-top">

                    <span class="fm-action-icon">

                        <i data-lucide="map-pin"></i>

                    </span>

                    <i data-lucide="arrow-up-right"
                       class="fm-action-arrow"></i>

                </div>

                <h3>Shop profile</h3>

                <p>

                    Update your shop information,
                    offered repair services,
                    and GPS location.

                </p>

                <span class="fm-action-link">

                    Edit shop profile

                    <i data-lucide="arrow-right"></i>

                </span>

            </a>

        </div>

    </section>


    {{-- ======================================
         DASHBOARD FOOTER
         ====================================== --}}

    

    <footer class="fm-dashboard-footer">

        <div class="fm-footer-brand">

            <i data-lucide="wrench"></i>

            <span>

                FixMoto Mechanic Management System

            </span>

        </div>

        <span>

            Calapan City, Oriental Mindoro

        </span>

    </footer>

</div>

@endsection