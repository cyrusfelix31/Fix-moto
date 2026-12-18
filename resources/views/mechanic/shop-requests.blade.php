@extends('layouts.app')
@section('title', 'Shop Requests')
@section('page_title', 'Shop requests')

@section('content')

<script src="{{ asset('js/mechanic-road-navigation.js') }}?v=1"></script>

<style>

    /* ==========================================
       FIXMOTO SHOP REQUESTS UI/UX
       ========================================== */

    .fm-shop-page {
        --fm-red: #dc0000;
        --fm-green: #15803d;
        --fm-dark: #17212b;
        --fm-muted: #667085;
        --fm-border: #e1e5eb;

        display: flex;
        flex-direction: column;
        gap: 22px;
        width: 100%;
        min-width: 0;
    }

    .fm-shop-page *,
    .fm-shop-page *::before,
    .fm-shop-page *::after {
        box-sizing: border-box;
    }

    /* ==========================================
       SHARED CARD DESIGN
       ========================================== */

    .fm-shop-page .fm-section,
    .fm-shop-page .fm-shop-summary {
        background: #ffffff;
        border: 1px solid var(--fm-border);
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 4px 15px rgba(25, 35, 50, .045);
        min-width: 0;
        margin: 0;
    }

    /* ==========================================
       SHOP INFORMATION HEADER
       ========================================== */

    .fm-shop-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
    }

    .fm-shop-identity {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        min-width: 0;
    }

    .fm-shop-identity h1 {
        margin: 3px 0 0;
        color: var(--fm-dark);
        font-size: 26px;
        font-weight: 750;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .fm-shop-label {
        color: var(--fm-muted);
        font-size: 13px;
        font-weight: 500;
        margin: 0;
        line-height: 1.5;
    }

    .fm-shop-separator {
        width: 1px;
        height: 42px;
        background: #e1e5eb;
        margin: 0 5px;
    }

    /* ==========================================
       ICON DESIGN
       ========================================== */

    .fm-shop-icon {
        display: grid;
        place-items: center;
        width: 54px;
        height: 54px;
        flex-shrink: 0;
        border-radius: 14px;
        background: #feecee;
        color: #dc0000;
    }

    .fm-shop-icon svg {
        width: 27px;
        height: 27px;
        stroke-width: 2;
    }

    .fm-shop-icon.green {
        background: #e5f5ec;
        color: #15803d;
    }

    .fm-shop-icon.gray {
        background: #f0f2f5;
        color: #737b85;
    }

    .fm-shop-icon.blue {
        background: #eef4ff;
        color: #2563eb;
    }

    /* ==========================================
       VERIFICATION STATUS
       ========================================== */

    .fm-shop-verified {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 30px;
        background: #e5f5ec;
        color: #166534;
        font-size: 12px;
        font-weight: 650;
        white-space: nowrap;
    }

    .fm-shop-verified svg {
        width: 17px;
        height: 17px;
    }

    .fm-shop-verified.unverified {
        background: #fff7df;
        color: #a16207;
    }

    /* ==========================================
       SHOP DETAILS BUTTON
       ========================================== */

    .fm-shop-details-button {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 46px;
        padding: 11px 20px !important;
        background: #ffffff !important;
        border: 1px solid #f0c6c6 !important;
        border-radius: 11px !important;
        color: #dc0000 !important;
        font-size: 14px !important;
        font-weight: 650 !important;
        text-decoration: none;
        transition: all .18s ease;
    }

    .fm-shop-details-button:hover {
        background: #fff2f2 !important;
        border-color: #dc0000 !important;
    }

    .fm-shop-details-button svg {
        width: 20px;
        height: 20px;
    }

    /* ==========================================
       SECTION HEADER
       ========================================== */

    .fm-section-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .fm-section-heading {
        display: flex;
        align-items: center;
        gap: 15px;
        flex: 1;
        min-width: 0;
    }

    .fm-section-heading h2 {
        margin: 0 0 5px;
        color: var(--fm-dark);
        font-size: 21px;
        font-weight: 750;
        line-height: 1.3;
    }

    .fm-section-heading p {
        margin: 0;
        color: var(--fm-muted);
        font-size: 14px;
        line-height: 1.6;
    }

    /* ==========================================
       SHOP AVAILABILITY CARD
       ========================================== */

    #shop-availability[data-online="1"] {
        border-color: #b7dfc8;
        background: linear-gradient(
            125deg,
            #ffffff 60%,
            #edf8f1 100%
        );
    }

    #shop-availability[data-online="0"] {
        background: #ffffff;
        border-color: var(--fm-border);
    }

    .fm-shop-metrics {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto;
        align-items: center;
        gap: 22px;
        margin-top: 22px;
    }

    .fm-shop-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 83px;
        padding: 15px 20px;
        background: #f3f5f7;
        border-radius: 13px;
    }

    #shop-availability[data-online="1"] .fm-shop-stat {
        background: #e6f5ed;
    }

    .fm-shop-stat > svg {
        color: #15803d;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
    }

    .fm-shop-stat-label {
        display: block;
        color: #475467;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
    }

    .fm-shop-stat-value {
        display: block;
        margin-top: 4px;
        color: #17212b;
        font-size: 27px;
        font-weight: 750;
        line-height: 1.25;
    }

    .fm-shop-stat-value small {
        font-size: 20px;
        color: #667085;
        font-weight: 500;
    }

    /* ==========================================
       DYNAMIC SHOP STATUS
       ========================================== */

    .fm-shop-status {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 10px 20px;
        border-left: 1px solid #dce2e8;
    }

    .fm-status-icon {
        display: grid;
        place-items: center;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #eef0f3;
        flex-shrink: 0;
    }

    .fm-status-dot {
        width: 17px;
        height: 17px;
        border-radius: 50%;
        background: #9ca3af;
    }

    .fm-shop-status strong {
        display: block;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.5;
        color: #667085;
    }

    .fm-shop-status.is-available .fm-status-icon {
        background: #e5f5eb;
    }

    .fm-shop-status.is-available .fm-status-dot {
        background: #16a34a;
    }

    .fm-shop-status.is-available strong {
        color: #15803d;
    }

    .fm-shop-status.is-busy .fm-status-icon {
        background: #fff6df;
    }

    .fm-shop-status.is-busy .fm-status-dot {
        background: #d97706;
    }

    .fm-shop-status.is-busy strong {
        color: #a16207;
    }

    .fm-shop-status.is-unavailable .fm-status-icon {
        background: #fce8e8;
    }

    .fm-shop-status.is-unavailable .fm-status-dot {
        background: #dc2626;
    }

    .fm-shop-status.is-unavailable strong {
        color: #b91c1c;
    }

    /* ==========================================
       ONLINE AND OFFLINE BUTTONS
       ========================================== */

    .fm-shop-actions {
        margin: 0;
    }

    .fm-shop-page .fm-availability-button {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 49px;
        padding: 13px 22px !important;
        border-radius: 12px !important;
        font-size: 14px !important;
        font-weight: 650 !important;
        cursor: pointer;
        transition: all .18s ease;
        white-space: nowrap;
        color: #ffffff !important;
    }

    .fm-availability-button svg {
        width: 20px;
        height: 20px;
    }

    .fm-shop-page .fm-go-online {
        background: #145740 !important;
        border: 1px solid #145740 !important;
        background-image: none !important;
    }

    .fm-shop-page .fm-go-online:hover {
        background: #104734 !important;
        border-color: #104734 !important;
    }

    .fm-shop-page .fm-go-offline {
        background: #dc0000 !important;
        border: 1px solid #dc0000 !important;
        background-image: none !important;
    }

    .fm-shop-page .fm-go-offline:hover {
        background: #b90000 !important;
        border-color: #b90000 !important;
    }

    .fm-shop-page .fm-availability-button:disabled {
        background: #e5e7eb !important;
        border-color: #e5e7eb !important;
        color: #9ca3af !important;
        cursor: not-allowed !important;
        box-shadow: none !important;
    }

    /* ==========================================
       AVAILABILITY HELPER MESSAGE
       ========================================== */

    .fm-availability-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 18px;
        padding: 13px 16px;
        background: #fff9e8;
        border: 1px solid #f1e0ae;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.6;
        color: #85651e;
    }

    .fm-availability-notice svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    .fm-availability-notice a {
        color: #85651e;
        font-weight: 700;
        text-decoration: underline;
    }

    /* ==========================================
       REQUEST COUNTERS
       ========================================== */

    .fm-request-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        min-height: 32px;
        padding: 6px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
        background: #f1f3f5;
        color: #667085;
        white-space: nowrap;
    }

    .fm-request-count.has-requests {
        background: #fee5e5;
        color: #c90000;
    }

    .fm-request-count.active {
        background: #e8f0ff;
        color: #2563eb;
    }

    .fm-request-count.completed {
        background: #e6f5ed;
        color: #15803d;
    }

    /* ==========================================
       USER-FRIENDLY EMPTY STATE
       ========================================== */

    .fm-request-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 200px;
        padding: 30px 18px;
        background: #fafbfc;
        border: 1px dashed #d5dce5;
        border-radius: 15px;
        text-align: center;
    }

    .fm-request-empty-icon {
        display: grid;
        place-items: center;
        width: 73px;
        height: 73px;
        margin-bottom: 5px;
        border-radius: 50%;
        background: #fcecee;
        color: #9299a5;
    }

    .fm-request-empty-icon svg {
        width: 36px;
        height: 36px;
        stroke-width: 1.7;
    }

    .fm-request-empty-icon.blue {
        background: #edf3fd;
        color: #7e98bd;
    }

    .fm-request-empty-icon.green {
        background: #e7f4eb;
        color: #65a17a;
    }

    .fm-request-empty h3 {
        margin: 0;
        color: #27313e;
        font-size: 17px;
        font-weight: 700;
    }

    .fm-request-empty p {
        margin: 0;
        color: #737b85;
        font-size: 13px;
        line-height: 1.6;
        max-width: 380px;
    }

    /* ==========================================
       INCOMING AND ACTIVE REQUEST CARDS
       ========================================== */

    .fm-shop-page .request-card {
        padding: 22px;
        margin: 0 0 18px;
        border: 1px solid #e2e6eb;
        border-radius: 14px;
        background: #ffffff;
        min-width: 0;
    }

    .fm-shop-page .request-card:last-child {
        margin-bottom: 0;
    }

    .fm-shop-page .incoming-offer {
        border-top: 3px solid #dc0000;
    }

    .fm-request-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px;
    }

    .fm-request-reference {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #17212b;
        font-size: 16px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .fm-request-reference svg {
        width: 20px;
        height: 20px;
        color: #dc0000;
        flex-shrink: 0;
    }

    .fm-request-state {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 24px;
        padding: 7px 11px;
        background: #fff4dd;
        color: #a16207;
        font-size: 12px;
        font-weight: 650;
    }

    .fm-request-state.blue {
        background: #e9f0ff;
        color: #2563eb;
    }

    .fm-request-state.green {
        background: #e6f5ed;
        color: #15803d;
    }

    /* ==========================================
       REQUEST DETAILS GRID
       ========================================== */

    .fm-request-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .fm-detail-item {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 5px;
        min-width: 0;
        min-height: 72px;
        padding: 12px 15px;
        background: #f7f8fa;
        border: 1px solid #eef0f2;
        border-radius: 10px;
    }

    .fm-detail-item span {
        font-size: 12px;
        color: #737b85;
        font-weight: 500;
    }

    .fm-detail-item strong {
        font-size: 14px;
        color: #27313e;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .fm-detail-item.fm-timer {
        background: #fff4ed;
        border-color: #f5dccb;
    }

    .fm-detail-item.fm-timer .offer-countdown {
        color: #b45309;
        font-size: 21px;
        font-weight: 750;
        font-variant-numeric: tabular-nums;
    }

    .fm-detail-item.fm-timer.is-expired {
        background: #fff0f0;
        border-color: #f4caca;
    }

    .fm-detail-item.fm-timer.is-expired .offer-countdown {
        color: #dc2626;
    }

    /* ==========================================
       REPORTED PROBLEM
       ========================================== */

    .reported-problem-card {
        grid-column: 1 / -1;
        padding: 16px;
        border: 1px solid #e1e4e8;
        border-left: 3px solid #dc0000;
        border-radius: 10px;
        background: #f9fafb;
    }

    .reported-problem-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 10px;
    }

    .reported-problem-heading svg {
        width: 18px;
        height: 18px;
        color: #dc0000;
    }

    .reported-problem-heading strong {
        font-size: 14px;
        font-weight: 700;
        color: #17191f;
    }

    .reported-problem-card p {
        margin: 0;
        color: #374151;
        font-size: 13px;
        line-height: 1.7;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    /* ==========================================
       ROAD NAVIGATION MAP
       ========================================== */

    .fm-request-map {
        width: 100%;
        height: 350px;
        border: 1px solid #e1e4e8;
        border-radius: 13px;
        overflow: hidden;
        background: #f4f5f7;
        isolation: isolate;
    }

    .fm-request-map.active-map {
        height: 400px;
    }

    .fm-route-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 24px 0 15px;
    }

    .fm-route-heading-icon {
        display: grid;
        place-items: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #fff0f1;
        color: #d60918;
    }

    .fm-route-heading-icon svg {
        width: 23px;
        height: 23px;
    }

    .fm-route-heading h3 {
        margin: 0 0 5px;
        font-size: 17px;
        font-weight: 750;
        color: #171717;
    }

    .fm-route-heading p {
        margin: 0;
        font-size: 12px;
        line-height: 1.6;
        color: #707580;
    }

    .fm-location-description {
        margin: 12px 0 16px;
        color: #707580;
        font-size: 12px;
        line-height: 1.7;
    }

    .fm-route-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 14px;
        margin: 14px 0;
        border: 1px solid #e2e5e9;
        border-radius: 10px;
        background: #f7f8fa;
        color: #62666d;
        font-size: 12px;
        line-height: 1.7;
    }

    .fm-route-notice svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    /* ==========================================
       REQUEST ACTION BUTTONS
       ========================================== */

    .fm-request-actions {
        margin-top: 18px;
    }

    .fm-shop-page .fm-request-button {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 46px;
        padding: 12px 20px !important;
        border-radius: 10px !important;
        font-size: 14px !important;
        font-weight: 650 !important;
        color: #ffffff !important;
        cursor: pointer;
        transition: all .18s ease;
    }

    .fm-request-button svg {
        width: 18px;
        height: 18px;
    }

    .fm-shop-page .fm-accept-button {
        background: #145740 !important;
        border: 1px solid #145740 !important;
        background-image: none !important;
    }

    .fm-shop-page .fm-accept-button:hover:not(:disabled) {
        background: #104734 !important;
        border-color: #104734 !important;
    }

    .fm-shop-page .fm-decline-button {
        background: #dc2626 !important;
        border: 1px solid #dc2626 !important;
        background-image: none !important;
    }

    .fm-shop-page .fm-decline-button:hover:not(:disabled) {
        background: #b91c1c !important;
        border-color: #b91c1c !important;
    }

    .fm-shop-page .fm-request-button:disabled {
        background: #e5e7eb !important;
        border-color: #e5e7eb !important;
        color: #9ca3af !important;
        cursor: not-allowed !important;
        box-shadow: none !important;
    }

    .fm-accept-offer-form > .fm-request-button {
        margin-top: 16px;
    }

    /* ==========================================
       SERVICE PROGRESS NOTICE
       ========================================== */

    .fm-request-status-notice {
        padding: 16px;
        margin-top: 16px;
        background: #edf5f0;
        border: 1px solid #d4e5da;
        border-radius: 12px;
    }

    .fm-request-status-notice strong {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #145740;
        font-size: 14px;
    }

    .fm-request-status-notice strong svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .fm-request-status-notice p {
        margin: 8px 0 0;
        color: #667085;
        font-size: 13px;
        line-height: 1.6;
    }

    /* ==========================================
       ASSIGNED MECHANIC INFORMATION
       ========================================== */

    .fm-assigned-mechanic {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        margin-top: 18px;
        border: 1px solid #e1e5eb;
        border-radius: 12px;
        background: #f8faf9;
    }

    .fm-assigned-mechanic-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #e5f5ec;
        color: #15803d;
        flex-shrink: 0;
    }

    .fm-assigned-mechanic-icon svg {
        width: 25px;
        height: 25px;
    }

    .fm-assigned-mechanic p {
        margin: 4px 0 0;
        color: #667085;
        font-size: 13px;
        line-height: 1.6;
    }

    .fm-assigned-mechanic strong {
        display: block;
        font-size: 15px;
        color: #17212b;
    }

    /* ==========================================
       GPS VERIFICATION DESIGN
       ========================================== */

    .fm-shop-page .mechanic-arrival-form {
        padding: 18px;
        margin-top: 16px;
        border: 1px solid #dce4eb;
        border-radius: 12px;
        background: #f8fafc;
    }

    .mechanic-arrival-form > strong {
        display: block;
        margin-bottom: 10px;
        color: #17212b;
        font-size: 15px;
    }

    .mechanic-arrival-form p {
        color: #667085;
        font-size: 13px;
        line-height: 1.7;
    }

    .fm-gps-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 15px 0;
    }

    /* ==========================================
       COMPLETED REQUESTS
       ========================================== */

    .fm-completed-date {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #737b85;
        font-size: 12px;
        padding-top: 16px;
    }

    .fm-completed-date svg {
        width: 16px;
        height: 16px;
    }

    /* ==========================================
       AUTOMATIC REFRESH STATUS
       ========================================== */

    .fm-refresh-status {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 7px;
        color: #737b85;
        font-size: 11px;
        line-height: 1.5;
        margin: -10px 2px 0;
    }

    .fm-refresh-status svg {
        width: 13px;
        height: 13px;
    }

    /* ==========================================
       ACCESSIBILITY
       ========================================== */

    .fm-shop-page button:focus-visible,
    .fm-shop-page a:focus-visible,
    .fm-shop-page select:focus-visible {
        outline: 3px solid #99bca7;
        outline-offset: 3px;
    }

    /* ==========================================
       TABLET RESPONSIVE DESIGN
       ========================================== */

    @media (max-width: 1100px) {

        .fm-shop-metrics {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .fm-shop-actions {
            grid-column: 1 / -1;
        }

        .fm-shop-actions .fm-availability-button {
            width: 100%;
        }

    }

    /* ==========================================
       MOBILE RESPONSIVE DESIGN
       ========================================== */

    @media (max-width: 640px) {

        .fm-shop-page {
            gap: 16px;
        }

        .fm-shop-page .fm-section,
        .fm-shop-page .fm-shop-summary {
            padding: 16px;
            border-radius: 14px;
        }

        .fm-shop-summary {
            align-items: stretch;
        }

        .fm-shop-identity {
            gap: 12px;
        }

        .fm-shop-identity h1 {
            font-size: 21px;
        }

        .fm-shop-separator {
            display: none;
        }

        .fm-shop-details-button {
            width: 100%;
        }

        .fm-section-header {
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .fm-section-heading {
            gap: 11px;
        }

        .fm-section-heading h2 {
            font-size: 18px;
        }

        .fm-section-heading p {
            font-size: 12px;
        }

        .fm-shop-icon {
            width: 44px;
            height: 44px;
            border-radius: 11px;
        }

        .fm-shop-icon svg {
            width: 23px;
            height: 23px;
        }

        .fm-shop-metrics {
            grid-template-columns: 1fr;
            gap: 12px;
            margin-top: 16px;
        }

        .fm-shop-stat {
            min-height: 68px;
            padding: 12px 15px;
        }

        .fm-shop-stat-value {
            font-size: 24px;
        }

        .fm-shop-status {
            padding: 12px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .fm-shop-status strong {
            font-size: 18px;
        }

        .fm-shop-actions {
            grid-column: auto;
        }

        .fm-request-empty {
            min-height: 175px;
            padding: 25px 13px;
        }

        .fm-request-empty h3 {
            font-size: 15px;
        }

        .fm-request-empty p {
            font-size: 12px;
        }

        .fm-shop-page .request-card {
            padding: 14px;
        }

        .fm-request-details {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .fm-detail-item {
            min-height: 62px;
            padding: 11px 13px;
        }

        .fm-request-map {
            height: 290px;
        }

        .fm-request-map.active-map {
            height: 340px;
        }

        .fm-route-heading h3 {
            font-size: 15px;
        }

        .fm-route-heading p {
            font-size: 11px;
        }

        .fm-request-actions .fm-request-button,
        .fm-accept-offer-form > .fm-request-button {
            width: 100%;
        }

        .fm-gps-actions {
            flex-direction: column;
        }

        .fm-gps-actions button {
            width: 100%;
        }

        .fm-refresh-status {
            justify-content: center;
        }

    }

    @media (prefers-reduced-motion: reduce) {

        .fm-shop-page button,
        .fm-shop-page a {
            transition: none !important;
        }

    }

</style>

@php

    $shopVerified =
        $profile->is_verified
        && $profile->verification_status === 'fully_verified';

    $availabilityStatus = $profile->availabilityStatus();

@endphp

<div class="page mechanic-page fm-shop-page">

    {{-- ==========================================
         SHOP INFORMATION HEADER
         ========================================== --}}

    <header class="fm-shop-summary">

        <div class="fm-shop-identity">

            <span class="fm-shop-icon">

                <i data-lucide="store"></i>

            </span>

            <div>

                <p class="fm-shop-label">
                    Mechanic shop
                </p>

                <h1>
                    {{ $profile->shop_name ?: 'Your mechanic shop' }}
                </h1>

            </div>

            <span class="fm-shop-separator"></span>

            @if($shopVerified)

                <span class="fm-shop-verified">

                    <i data-lucide="badge-check"></i>

                    Verified shop

                </span>

            @else

                <span class="fm-shop-verified unverified">

                    <i data-lucide="shield-alert"></i>

                    Verification required

                </span>

            @endif

        </div>

        <a
            class="btn outline fm-shop-details-button"
            href="{{ route('mechanic.shop-profile') }}">

            <i data-lucide="store"></i>

            Shop details

        </a>

    </header>


    {{-- VALIDATION ERRORS --}}

    @if($errors->any())

        <div class="alert error" role="alert">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif


    {{-- SUCCESS MESSAGE --}}

    @if(session('success'))

        <div class="alert success" role="status">

            {{ session('success') }}

        </div>

    @endif


    {{-- ==========================================
         SHOP AVAILABILITY
         ========================================== --}}

    <section
        class="card fm-section"
        id="shop-availability"
        data-online="{{ $profile->is_online ? '1' : '0' }}">

        @php

            $statusClass = match(
                strtolower($availabilityStatus)
            ) {

                'available' => 'is-available',

                'busy' => 'is-busy',

                'offline' => 'is-offline',

                default => 'is-unavailable',

            };

        @endphp

        <div class="fm-section-header">

            <div class="fm-section-heading">

                <span class="fm-shop-icon {{ $profile->is_online ? 'green' : 'gray' }}">

                    <i data-lucide="store"></i>

                </span>

                <div>

                    <h2>Shop availability</h2>

                    <p>
                        Only verified online shops with qualified
                        mechanics can receive service requests.
                    </p>

                </div>

            </div>

        </div>

        <div class="fm-shop-metrics">

            {{-- AVAILABLE MECHANICS --}}

            <div class="fm-shop-stat">

                <i data-lucide="users"></i>

                <div>

                    <span class="fm-shop-stat-label">
                        Available mechanics
                    </span>

                    <strong
                        class="fm-shop-stat-value"
                        data-availability-count>

                        {{ $profile->availableMechanicCount() }}

                        <small>
                            / {{ $profile->active_members_count }}
                        </small>

                    </strong>

                </div>

            </div>


            {{-- SHOP STATUS --}}

            <div class="fm-shop-status {{ $statusClass }}">

                <span class="fm-status-icon">

                    <span class="fm-status-dot"></span>

                </span>

                <div>

                    <span class="fm-shop-stat-label">
                        Shop status
                    </span>

                    <strong>
                        {{ $availabilityStatus }}
                    </strong>

                </div>

            </div>


            {{-- ONLINE AND OFFLINE ACTION --}}

            <form
                method="POST"
                action="{{ route('mechanic.availability') }}"
                class="fm-shop-actions"
                data-fm-confirm-title="{{ $profile->is_online ? 'Go Offline?' : 'Go Online?' }}"
                data-fm-confirm-message="{{ $profile->is_online
                    ? 'Your shop will stop receiving new rider requests while offline.'
                    : 'Your shop will become available to receive qualified rider requests.' }}"
                data-fm-confirm-type="{{ $profile->is_online ? 'danger' : 'success' }}"
                data-fm-confirm-icon="power">

                @csrf

                <button
                    type="submit"
                    class="btn fm-availability-button {{ $profile->is_online ? 'fm-go-offline' : 'fm-go-online' }}"

                    @disabled(
                        !$profile->is_verified ||
                        $profile->verification_status !== 'fully_verified' ||
                        (
                            !$profile->is_online &&
                            !$profile->active_members_count
                        )
                    )>

                    <i data-lucide="power"></i>

                    {{ $profile->is_online
                        ? 'Go offline'
                        : 'Go online' }}

                </button>

            </form>

        </div>


        {{-- AVAILABILITY INFORMATION --}}

        @if(!$shopVerified)

            <div class="fm-availability-notice">

                <i data-lucide="shield-alert"></i>

                <span>

                    Complete your shop verification before
                    going online.

                    <a href="{{ route('mechanic.shop-profile') }}">
                        View shop profile
                    </a>

                </span>

            </div>

        @elseif(!$profile->active_members_count)

            <div class="fm-availability-notice">

                <i data-lucide="users"></i>

                <span>

                    Add at least one active mechanic to
                    make your shop available.

                    <a href="{{ route('mechanic.team') }}">
                        Manage mechanic team
                    </a>

                </span>

            </div>

        @elseif($availabilityStatus === 'Busy')

            <div class="fm-availability-notice">

                <i data-lucide="clock"></i>

                <span>

                    All mechanics are currently busy.
                    Your shop remains online.

                </span>

            </div>

        @endif

    </section>


    {{-- ==========================================
         INCOMING RIDER REQUESTS
         ========================================== --}}

    <section
        class="card fm-section"
        id="incoming-requests">

        <div class="fm-section-header">

            <div class="fm-section-heading">

                <span class="fm-shop-icon">

                    <i data-lucide="radio"></i>

                </span>

                <div>

                    <h2>Incoming Rider Requests</h2>

                    <p>

                        Select a qualified mechanic before
                        accepting and deploying a request.

                    </p>

                </div>

            </div>

            <span class="fm-request-count {{ $incomingOffers->isNotEmpty() ? 'has-requests' : '' }}">

                {{ $incomingOffers->count() }} incoming

            </span>

        </div>


        @forelse($incomingOffers as $offer)

            @php

                $incomingJob = $offer->serviceRequest;

                $qualifiedMembers =
                    $qualifiedMechanicsByOffer[$offer->id]
                    ?? collect();

            @endphp

            @if($incomingJob)

                <article
                    class="request-card incoming-offer"
                    data-offer-id="{{ $offer->id }}">

                    {{-- REQUEST HEADER --}}

                    <div class="fm-request-card-header">

                        <strong class="fm-request-reference">

                            <i data-lucide="clipboard-list"></i>

                            {{ $incomingJob->reference }}

                        </strong>

                        <span class="fm-request-state">

                            <i
                                data-lucide="clock"
                                style="width:14px;height:14px">
                            </i>

                            Awaiting response

                        </span>

                    </div>


                    {{-- REQUEST INFORMATION --}}

                    <div class="completed-request-details fm-request-details">

                        <div class="fm-detail-item">

                            <span>Rider</span>

                            <strong>
                                {{ $incomingJob->rider?->name
                                    ?? 'Unknown rider' }}
                            </strong>

                        </div>

                        <div class="fm-detail-item">

                            <span>Vehicle</span>

                            <strong>
                                {{ $incomingJob->vehicle?->brand }}
                                {{ $incomingJob->vehicle?->model }}
                            </strong>

                        </div>

                        <div class="fm-detail-item">

                            <span>Plate number</span>

                            <strong>
                                {{ $incomingJob->vehicle?->plate_number
                                    ?? 'Not specified' }}
                            </strong>

                        </div>

                        <div class="fm-detail-item">

                            <span>Requested services</span>

                            <strong>

                                {{ implode(', ', array_map(
                                    fn ($service) =>
                                        \App\Services\ShopServiceCatalog::label(
                                            $service
                                        ),
                                    $incomingJob->services
                                        ?: [$incomingJob->issue_category]
                                )) }}

                            </strong>

                        </div>

                        <div class="fm-detail-item">

                            <span>Landmark</span>

                            <strong>

                                {{ $incomingJob->landmark
                                    ?: 'Not specified' }}

                            </strong>

                        </div>

                        <div class="fm-detail-item">

                            <span>Direct distance</span>

                            <strong>

                                {{ number_format(
                                    (float) $offer->distance_km,
                                    2
                                ) }} km

                            </strong>

                        </div>

                        <div class="fm-detail-item fm-timer">

                            <span>Time remaining</span>

                            <strong
                                class="offer-countdown"
                                data-expires="{{ $offer->expires_at->toIso8601String() }}">

                                Calculating...

                            </strong>

                        </div>


                        {{-- REPORTED PROBLEM --}}

                        @if(filled($incomingJob->problem_description))

                            <div class="reported-problem-card">

                                <div class="reported-problem-heading">

                                    <i data-lucide="message-square"></i>

                                    <strong>
                                        Reported Problem
                                    </strong>

                                </div>

                                <p>{{ $incomingJob->problem_description }}</p>

                            </div>

                        @endif

                    </div>


                    {{-- ==========================================
                         RIDER SERVICE LOCATION
                         ========================================== --}}

                    @if(
                        $incomingJob->latitude !== null &&
                        $incomingJob->longitude !== null
                    )

                        <div class="fm-route-heading">

                            <span class="fm-route-heading-icon">

                                <i data-lucide="route"></i>

                            </span>

                            <div>

                                <h3>
                                    Rider service location
                                </h3>

                                <p>
                                    Road route from your shop
                                    to the rider.
                                </p>

                            </div>

                        </div>

                        <div
                            class="fm-request-map"
                            data-rider-map
                            data-latitude="{{ $incomingJob->latitude }}"
                            data-longitude="{{ $incomingJob->longitude }}"
                            data-shop-latitude="{{ $profile->latitude }}"
                            data-shop-longitude="{{ $profile->longitude }}"
                            data-active-request="0"
                            aria-label="Road route from mechanic shop to rider">
                        </div>

                        <p class="fm-location-description">

                            The displayed route starts from
                            your registered mechanic shop
                            and follows the available roads
                            to the rider's pinned location.

                        </p>

                        <div class="fm-route-notice">

                            <i data-lucide="info"></i>

                            <span>

                                Road distance and estimated
                                travel time may differ from
                                the direct distance shown above.

                            </span>

                        </div>

                    @endif


                    {{-- ==========================================
                         QUALIFIED MECHANIC SELECTION
                         ========================================== --}}

                    <div class="fm-request-actions">

                        <form
                            method="POST"
                            action="{{ route(
                                'mechanic.offers.accept',
                                $offer
                            ) }}"
                            class="fm-accept-offer-form"
data-fm-mechanics="{{ $qualifiedMembers->pluck('name', 'id')->toJson() }}"
                            
                            data-fm-confirm-title="Accept Service Request?"
                            data-fm-confirm-message="Confirm that the selected mechanic is ready to assist the rider."
                            data-fm-confirm-type="success"
                            data-fm-confirm-icon="clipboard-check">

                            @csrf

                            @include('mechanic.qualified-mechanic-picker')

                            <label style="display:flex;align-items:flex-start;gap:10px;margin:14px 0;font-size:13px;color:#334155;">
                                <input type="checkbox" name="onsite_ready" value="1" required style="width:18px;height:18px;flex-shrink:0;">
                                <span>I confirm the assigned mechanic has the appropriate portable tools and required parts, and will assess whether the location is safe for the requested service.</span>
                            </label>

                            <button
                                type="submit"
                                class="btn primary offer-action fm-request-button fm-accept-button"
                                data-deploy-button
                                data-server-disabled="{{ (
                                    !$profile->is_online ||
                                    $qualifiedMembers->isEmpty()
                                ) ? '1' : '0' }}"
                                disabled>

                                <i data-lucide="check"></i>

                                Accept &amp; Deploy

                            </button>

                        </form>


                        {{-- DECLINE REQUEST --}}

                        <form
                            method="POST"
                            action="{{ route(
                                'mechanic.offers.decline',
                                $offer
                            ) }}"
                            
                            data-fm-confirm-title="Decline Service Request?"
                            data-fm-confirm-message="Are you sure you want to decline this request? The system will search for another qualified mechanic shop."
                            data-fm-confirm-type="danger"
                            data-fm-confirm-icon="circle-alert"
                            style="margin-top:10px">

                            @csrf

                            <button
                                type="submit"
                                class="btn danger offer-action fm-request-button fm-decline-button">

                                <i data-lucide="x"></i>

                                Decline request

                            </button>

                        </form>

                    </div>

                </article>

            @endif

        @empty

            {{-- EMPTY INCOMING REQUESTS --}}

            <div class="fm-request-empty">

                <span class="fm-request-empty-icon">

                    <i data-lucide="clipboard-list"></i>

                </span>

                <h3>No incoming requests yet</h3>

                <p>

                    @if($profile->is_online)

                        New rider requests will appear
                        here automatically.

                    @else

                        Go online to receive new
                        qualified rider requests.

                    @endif

                </p>

            </div>

        @endforelse

    </section>


    {{-- AUTOMATIC REFRESH STATUS --}}

    <div class="fm-refresh-status">

        <i data-lucide="refresh-cw"></i>

        <span
            id="incoming-poll-status"
            role="status">

            Automatic request updates enabled

        </span>

    </div>


    {{-- ==========================================
         ACTIVE SERVICE REQUESTS
         ========================================== --}}

    <section
        class="card fm-section"
        id="active-requests">

        <div class="fm-section-header">

            <div class="fm-section-heading">

                <span class="fm-shop-icon blue">

                    <i data-lucide="briefcase-business"></i>

                </span>

                <div>

                    <h2>Active requests</h2>

                    <p>

                        Monitor assigned mechanics
                        and ongoing service requests.

                    </p>

                </div>

            </div>

            <span class="fm-request-count active">

                {{ $activeJobs->count() }} active

            </span>

        </div>


        @forelse($activeJobs as $activeJob)

            <article
                class="request-card"
                data-job-id="{{ $activeJob->id }}"
                data-job-status="{{ $activeJob->service_status }}"
                data-job-member="{{ $activeJob->mechanic_shop_member_id }}"
                data-progress-dispatch="{{ $activeJob->dispatch_status }}">

                {{-- ACTIVE REQUEST HEADER --}}

                <div class="fm-request-card-header">

                    <strong class="fm-request-reference">

                        <i data-lucide="clipboard-list"></i>

                        {{ $activeJob->reference }}

                    </strong>

                    <span class="fm-request-state blue">

                        {{ $activeJob->serviceStatusLabel() }}

                    </span>

                </div>


                {{-- RIDER AND VEHICLE INFORMATION --}}

                <div class="fm-request-details">

                    <div class="fm-detail-item">

                        <span>Rider</span>

                        <strong>

                            {{ $activeJob->rider?->name
                                ?? 'Unknown rider' }}

                        </strong>

                    </div>

                    <div class="fm-detail-item">

                        <span>Vehicle</span>

                        <strong>

                            {{ $activeJob->vehicle?->brand }}
                            {{ $activeJob->vehicle?->model }}

                        </strong>

                    </div>

                    <div class="fm-detail-item">

                        <span>Requested services</span>

                        <strong>

                            {{ implode(', ', array_map(
                                fn ($service) =>
                                    \App\Services\ShopServiceCatalog::label(
                                        $service
                                    ),
                                $activeJob->services
                                    ?: [$activeJob->issue_category]
                            )) }}

                        </strong>

                    </div>

                    <div class="fm-detail-item">

                        <span>Landmark</span>

                        <strong>

                            {{ $activeJob->landmark
                                ?: 'Not specified' }}

                        </strong>

                    </div>

                </div>


                {{-- ==========================================
                     ACTIVE REQUEST ROAD NAVIGATION
                     ========================================== --}}

                @if(
                    $activeJob->latitude !== null &&
                    $activeJob->longitude !== null
                )

                    @php

                        $canUseLiveNavigation =

                            $activeJob->assignedMechanicMember

                            && in_array(
                                $activeJob->service_status,
                                ['accepted', 'on_the_way'],
                                true
                            );

                    @endphp

                    <div class="fm-route-heading">

                        <span class="fm-route-heading-icon">

                            <i data-lucide="navigation"></i>

                        </span>

                        <div>

                            <h3>Route to rider</h3>

                            <p>
                                Roadside assistance navigation
                            </p>

                        </div>

                    </div>

                    <div
                        class="fm-request-map active-map"
                        data-rider-map
                        data-latitude="{{ $activeJob->latitude }}"
                        data-longitude="{{ $activeJob->longitude }}"
                        data-shop-latitude="{{ $profile->latitude }}"
                        data-shop-longitude="{{ $profile->longitude }}"
                        data-active-request="{{ $canUseLiveNavigation ? '1' : '0' }}"
                        aria-label="Mechanic navigation route to rider">
                    </div>

                    @if($canUseLiveNavigation)

                        <div class="fm-route-notice">

                            <i data-lucide="locate-fixed"></i>

                            <span>

                                Enable Live GPS on the assigned
                                mechanic's device to update the
                                road route using its current location.

                                Set up navigation before travelling.

                            </span>

                        </div>

                    @else

                        <p class="fm-location-description">

                            Road route from the registered
                            mechanic shop to the rider's
                            service location.

                        </p>

                    @endif

                    <p class="fm-location-description">

                        The rider remains responsible for
                        confirming the mechanic's arrival.

                    </p>

                @endif


                {{-- ==========================================
                     ASSIGNED MECHANIC
                     ========================================== --}}

                @if($activeJob->assignedMechanicMember)

                    <div class="fm-assigned-mechanic">

                        <span class="fm-assigned-mechanic-icon">

                            <i data-lucide="user-round"></i>

                        </span>

                        <div>

                            <span class="fm-shop-stat-label">

                                Assigned mechanic

                            </span>

                            <strong>

                                {{ $activeJob->assignedMechanicMember->name }}

                            </strong>

                            <p>

                                Specialization:

                                {{ $activeJob->assignedMechanicMember->specialization }}

                            </p>

                        </div>

                    </div>

                @elseif($activeJob->service_status === 'accepted')

                    @php

                        $requiredServices =
                            \App\Services\ShopServiceMatcher::requestedServices(
                                $activeJob
                            );

                        $legacyQualified =
                            $availableMembers->filter(
                                fn ($member) =>

                                    \App\Services\ShopServiceMatcher::memberIsQualified(
                                        $member,
                                        $requiredServices
                                    )

                                    &&

                                    \App\Services\ShopServiceCatalog::supports(
                                        $profile->services ?? [],
                                        $requiredServices
                                    )
                            );

                    @endphp

                    <form
                        method="POST"
                        action="{{ route(
                            'mechanic.requests.assign',
                            $activeJob
                        ) }}"
                        class="form-grid"
                        style="margin-top:15px">

                        @csrf

                        <label>

                            Assign qualified mechanic

                            <select
                                name="mechanic_shop_member_id"
                                required>

                                <option value="">
                                    Select mechanic
                                </option>

                                @foreach($legacyQualified as $member)

                                    <option value="{{ $member->id }}">

                                        {{ $member->name }}

                                        &mdash;

                                        {{ $member->specialization }}

                                    </option>

                                @endforeach

                            </select>

                        </label>

                        <label style="display:flex;align-items:flex-start;gap:10px;margin:14px 0;font-size:13px;color:#334155;">
                                <input type="checkbox" name="onsite_ready" value="1" required style="width:18px;height:18px;flex-shrink:0;">
                                <span>I confirm the assigned mechanic has the appropriate portable tools and required parts, and will assess whether the location is safe for the requested service.</span>
                            </label>

                        <button
                            type="submit"
                            class="btn primary fm-request-button fm-accept-button"
                            @disabled($legacyQualified->isEmpty())>

                            Assign mechanic

                        </button>

                    </form>

                @endif


                {{-- ==========================================
                     MARK MECHANIC ON THE WAY
                     ========================================== --}}

                @if(
                    $activeJob->assignedMechanicMember &&
                    $activeJob->service_status === 'accepted'
                )

                    <form
                        method="POST"
                        action="{{ route(
                            'mechanic.requests.status',
                            $activeJob
                        ) }}"
                        style="margin-top:15px"
                        data-fm-confirm-title="Confirm Mechanic Departure?"
                        data-fm-confirm-message="Confirm that the assigned mechanic is now travelling to the rider's location."
                        data-fm-confirm-type="success"
                        data-fm-confirm-icon="navigation">

                        @csrf

                        <input
                            type="hidden"
                            name="status"
                            value="on_the_way">

                        <button
                            type="submit"
                            class="btn primary fm-request-button fm-accept-button">

                            <i data-lucide="navigation"></i>

                            Mark On the Way

                        </button>

                    </form>


                {{-- ==========================================
                     MECHANIC ON THE WAY
                     ========================================== --}}

                @elseif($activeJob->service_status === 'on_the_way')

                    <div class="fm-request-status-notice">

                        <strong>

                            <i data-lucide="navigation"></i>

                            Mechanic is On the Way

                        </strong>

                        <p>

                            The rider will confirm when the
                            assigned mechanic arrives.

                        </p>

                    </div>


                    {{-- GPS ARRIVAL VERIFICATION --}}

                    @if($activeJob->assignedMechanicMember)

                        <form
                            method="POST"
                            action="{{ route(
                                'mechanic.requests.status',
                                $activeJob
                            ) }}"
                            class="mechanic-arrival-form"
                            data-mechanic-arrival
                            data-target-latitude="{{ $activeJob->latitude }}"
                            data-target-longitude="{{ $activeJob->longitude }}"
                            data-radius="{{ config(
                                'fixmoto.gps_arrival_radius_meters',
                                50
                            ) }}"
                            data-max-accuracy="{{ config(
                                'fixmoto.gps_max_accuracy_meters',
                                35
                            ) }}"
                            data-max-age="{{ config(
                                'fixmoto.gps_max_age_seconds',
                                120
                            ) }}">

                            @csrf

                            <input
                                type="hidden"
                                name="status"
                                value="arrived">

                            <input
                                type="hidden"
                                name="gps_latitude"
                                data-gps-latitude>

                            <input
                                type="hidden"
                                name="gps_longitude"
                                data-gps-longitude>

                            <input
                                type="hidden"
                                name="gps_accuracy"
                                data-gps-accuracy>

                            <input
                                type="hidden"
                                name="gps_captured_at"
                                data-gps-captured-at>

                            <strong>

                                Verify location with GPS

                            </strong>

                            <p
                                data-gps-message
                                role="status"
                                aria-live="polite">

                                Waiting for a fresh GPS reading...

                            </p>

                            <p>

                                Distance to rider:

                                <strong data-gps-distance>
                                    &mdash;
                                </strong>

                            </p>

                            <p>

                                GPS accuracy:

                                <span data-gps-accuracy-label>

                                    Not available

                                </span>

                            </p>

                            <div class="fm-gps-actions">

                                <button
                                    type="button"
                                    class="btn outline"
                                    data-gps-retry>

                                    <i data-lucide="crosshair"></i>

                                    Check my location again

                                </button>

                                <button
                                    type="submit"
                                    class="btn primary fm-request-button fm-accept-button"
                                    data-arrival-submit
                                    disabled>

                                    Verify GPS location

                                </button>

                            </div>

                            <small class="muted">

                                GPS verification does not replace
                                the rider's arrival confirmation.

                            </small>

                        </form>

                    @endif


                {{-- ==========================================
                     WAITING FOR RIDER CONFIRMATION
                     ========================================== --}}

                @elseif(in_array(
                    $activeJob->service_status,
                    ['arrived', 'diagnosing', 'repairing'],
                    true
                ))

                    <div class="fm-request-status-notice">

                        <strong>

                            <i data-lucide="clock"></i>

                            Waiting for rider confirmation

                        </strong>

                        <p>

                            The rider confirms the remaining
                            service progress steps.

                        </p>

                    </div>

                @endif

            </article>

        @empty

            <div class="fm-request-empty">

                <span class="fm-request-empty-icon blue">

                    <i data-lucide="briefcase-business"></i>

                </span>

                <h3>No active requests</h3>

                <p>

                    Accepted service requests will
                    appear here automatically.

                </p>

            </div>

        @endforelse

    </section>


    {{-- ==========================================
         RECENTLY COMPLETED REQUESTS
         ========================================== --}}

    <section
        class="card fm-section"
        id="completed-requests">

        <div class="fm-section-header">

            <div class="fm-section-heading">

                <span class="fm-shop-icon green">

                    <i data-lucide="circle-check-big"></i>

                </span>

                <div>

                    <h2>Recently completed</h2>

                    <p>

                        Review recently completed
                        roadside assistance services.

                    </p>

                </div>

            </div>

            <span class="fm-request-count completed">

                {{ $completedJobs->count() }} completed

            </span>

        </div>


        @forelse($completedJobs as $completedJob)

            <article
                class="request-card completed-request-card"
                data-completed-id="{{ $completedJob->id }}">

                <div class="fm-request-card-header">

                    <strong class="fm-request-reference">

                        <i data-lucide="clipboard-check"></i>

                        {{ $completedJob->reference }}

                    </strong>

                    <span class="fm-request-state green">

                        <i
                            data-lucide="check-circle"
                            style="width:14px;height:14px">
                        </i>

                        Completed

                    </span>

                </div>

                <div class="completed-request-details fm-request-details">

                    <div class="fm-detail-item">

                        <span>Rider</span>

                        <strong>

                            {{ $completedJob->rider?->name }}

                        </strong>

                    </div>

                    <div class="fm-detail-item">

                        <span>Vehicle</span>

                        <strong>

                            {{ $completedJob->vehicle?->brand }}

                            {{ $completedJob->vehicle?->model }}

                        </strong>

                    </div>

                    <div class="fm-detail-item">

                        <span>Assigned mechanic</span>

                        <strong>

                            {{ $completedJob->assignedMechanicMember?->name
                                ?? 'Not specified' }}

                        </strong>

                    </div>

                    <div class="fm-detail-item">

                        <span>Services</span>

                        <strong>

                            {{ implode(', ', array_map(
                                fn ($service) =>
                                    \App\Services\ShopServiceCatalog::label(
                                        $service
                                    ),
                                $completedJob->services
                                    ?: [$completedJob->issue_category]
                            )) }}

                        </strong>

                    </div>

                </div>

                <div class="fm-completed-date">

                    <i data-lucide="calendar-check"></i>

                    <span>

                        Completed:

                        {{ $completedJob->statusHistory
                            ->where('status', 'completed')
                            ->sortByDesc('created_at')
                            ->first()?->created_at?->format(
                                'M d, Y h:i A'
                            )

                            ?? $completedJob->updated_at?->format(
                                'M d, Y h:i A'
                            ) }}

                    </span>

                </div>

            </article>

        @empty

            <div class="fm-request-empty">

                <span class="fm-request-empty-icon green">

                    <i data-lucide="circle-check-big"></i>

                </span>

                <h3>No completed requests yet</h3>

                <p>

                    Completed service requests will
                    appear here.

                </p>

            </div>

        @endforelse

    </section>

</div>


{{-- ==========================================
     SHOP REQUEST JAVASCRIPT
     ========================================== --}}

<script>

(() => {

    'use strict';

    let isChecking = false;

    let isSubmitting = false;

    let refreshError = false;

    const riderMaps = new Map();

    const mechanicSelections = new Map();

    const requestUrl = @json(route('mechanic.shop-requests'));


    /*
    |--------------------------------------------------------------------------
    | VALIDATE GPS COORDINATES
    |--------------------------------------------------------------------------
    */

    function validCoordinates(latitude, longitude) {

        return (

            latitude !== null &&

            latitude !== undefined &&

            latitude !== '' &&

            longitude !== null &&

            longitude !== undefined &&

            longitude !== '' &&

            Number.isFinite(Number(latitude)) &&

            Number.isFinite(Number(longitude)) &&

            Math.abs(Number(latitude)) <= 90 &&

            Math.abs(Number(longitude)) <= 180

        );

    }


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE ROAD NAVIGATION MAPS
    |--------------------------------------------------------------------------
    */

    function initializeRiderMaps() {

        if (typeof L === 'undefined') {

            return;

        }

        document.querySelectorAll('[data-rider-map]')

            .forEach(element => {

                if (riderMaps.has(element)) {

                    return;

                }

                const rawLatitude = element.dataset.latitude;

                const rawLongitude = element.dataset.longitude;

                if (!validCoordinates(
                    rawLatitude,
                    rawLongitude
                )) {

                    return;

                }

                const latitude = Number(rawLatitude);

                const longitude = Number(rawLongitude);

                /*
                 * Create Leaflet map.
                 */

                const map = L.map(element, {

                    zoomControl: true,

                    scrollWheelZoom: true,

                    dragging: true,

                    doubleClickZoom: true,

                    touchZoom: true

                }).setView(

                    [latitude, longitude],

                    15

                );

                /*
                 * OpenStreetMap tiles.
                 */

                L.tileLayer(

                    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',

                    {

                        attribution:
                            '&copy; OpenStreetMap contributors',

                        maxZoom: 19

                    }

                ).addTo(map);

                riderMaps.set(element, map);

                /*
                 * Attach existing road navigation.
                 */

                if (

                    window.FixMotoRoadNavigation &&

                    typeof window.FixMotoRoadNavigation.attach
                        === 'function'

                ) {

                    window.FixMotoRoadNavigation.attach(

                        map,

                        element,

                        {

                            shopLatitude:
                                element.dataset.shopLatitude,

                            shopLongitude:
                                element.dataset.shopLongitude,

                            activeRequest:
                                element.dataset.activeRequest === '1'

                        }

                    );

                } else {

                    /*
                     * Fallback rider marker.
                     */

                    L.marker([latitude, longitude])

                        .addTo(map)

                        .bindPopup('Rider service location');

                    const fallback =
                        document.createElement('p');

                    fallback.className = 'muted';

                    fallback.textContent =

                        'Road navigation is unavailable. Please check the navigation JavaScript file.';

                    const directionsLink =
                        document.createElement('a');

                    directionsLink.className =
                        'btn outline';

                    directionsLink.textContent =
                        'Get directions';

                    const directionsUrl = new URL(

                        'https://www.google.com/maps/dir/'

                    );

                    directionsUrl.searchParams.set(

                        'api',

                        '1'

                    );

                    directionsUrl.searchParams.set(

                        'destination',

                        `${latitude},${longitude}`

                    );

                    directionsUrl.searchParams.set(

                        'travelmode',

                        'driving'

                    );

                    directionsLink.href =
                        directionsUrl.toString();

                    directionsLink.target = '_blank';

                    directionsLink.rel =
                        'noopener noreferrer';

                    fallback.appendChild(

                        document.createElement('br')

                    );

                    fallback.appendChild(directionsLink);

                    element.insertAdjacentElement(

                        'afterend',

                        fallback

                    );

                    map.once('unload', () => {

                        fallback.remove();

                    });

                }

                /*
                 * Update map dimensions.
                 */

                setTimeout(() => {

                    if (element.isConnected) {

                        map.invalidateSize();

                    }

                }, 150);

            });

    }


    /*
    |--------------------------------------------------------------------------
    | REMOVE OLD MAPS BEFORE REFRESH
    |--------------------------------------------------------------------------
    */

    function removeSectionMaps(section) {

        for (const [element, map] of riderMaps) {

            if (section.contains(element)) {

                map.remove();

                riderMaps.delete(element);

            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | CHECK IF AN OFFER HAS EXPIRED
    |--------------------------------------------------------------------------
    */

    function offerExpired(card) {

        const countdown = card.querySelector(

            '[data-expires]'

        );

        if (!countdown) {

            return true;

        }

        const expiration = new Date(

            countdown.dataset.expires

        ).getTime();

        return (

            !Number.isFinite(expiration) ||

            expiration <= Date.now()

        );

    }


    /*
    |--------------------------------------------------------------------------
    | ENABLE OR DISABLE ACCEPT BUTTON
    |--------------------------------------------------------------------------
    */

    function updateDeployButton(card) {

        const button = card.querySelector(

            '[data-deploy-button]'

        );

        if (!button) {

            return;

        }

        const selected = card.querySelector(

            '[data-qualified-mechanic]:checked'

        );

        button.disabled =

            !selected ||

            offerExpired(card) ||

            button.dataset.serverDisabled === '1' ||

            isSubmitting;

    }


    /*
    |--------------------------------------------------------------------------
    | SAVE SELECTED QUALIFIED MECHANIC
    |--------------------------------------------------------------------------
    */

    document.addEventListener('change', event => {

        if (!event.target.matches(

            '[data-qualified-mechanic]'

        )) {

            return;

        }

        const card = event.target.closest(

            '[data-offer-id]'

        );

        if (!card) {

            return;

        }

        mechanicSelections.set(

            card.dataset.offerId,

            event.target.value

        );

        updateDeployButton(card);

    });


    /*
    |--------------------------------------------------------------------------
    | RESTORE SELECTED QUALIFIED MECHANIC
    |--------------------------------------------------------------------------
    */

    function restoreSelections() {

        const liveOfferIds = new Set();

        document.querySelectorAll(

            '[data-offer-id]'

        ).forEach(card => {

            const offerId = card.dataset.offerId;

            liveOfferIds.add(offerId);

            const selectedId =

                mechanicSelections.get(offerId)

                ??

                card.querySelector(
                    '[data-qualified-mechanic]:checked'
                )?.value;

            let found = false;

            card.querySelectorAll(

                '[data-qualified-mechanic]'

            ).forEach(input => {

                input.checked =

                    input.value === selectedId;

                if (input.checked) {

                    found = true;

                }

            });

            if (!found) {

                mechanicSelections.delete(offerId);

            } else {

                mechanicSelections.set(

                    offerId,

                    selectedId

                );

            }

            updateDeployButton(card);

        });

        for (const id of mechanicSelections.keys()) {

            if (!liveOfferIds.has(id)) {

                mechanicSelections.delete(id);

            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | COUNTDOWN TIMER
    |--------------------------------------------------------------------------
    */

    function updateCountdowns() {

        document.querySelectorAll(

            '[data-offer-id]'

        ).forEach(card => {

            const countdown = card.querySelector(

                '[data-expires]'

            );

            if (!countdown) {

                return;

            }

            const end = new Date(

                countdown.dataset.expires

            ).getTime();

            const remaining = Math.max(

                0,

                Math.ceil(

                    (end - Date.now()) / 1000

                )

            );

            const timerCard =

                countdown.closest('.fm-timer');

            /*
             * Expired offer.
             */

            if (

                !Number.isFinite(remaining) ||

                remaining <= 0

            ) {

                countdown.textContent = 'Expired';

                timerCard?.classList.add(

                    'is-expired'

                );

                card.querySelectorAll(

                    '.offer-action'

                ).forEach(button => {

                    button.disabled = true;

                });

                return;

            }

            timerCard?.classList.remove(

                'is-expired'

            );

            /*
             * Display minutes and seconds.
             */

            const minutes = Math.floor(

                remaining / 60

            );

            const seconds = remaining % 60;

            countdown.textContent =

                `${minutes}:${String(seconds).padStart(2, '0')}`;

            /*
             * Highlight the final 15 seconds.
             */

            countdown.style.color =

                remaining <= 15

                    ? '#dc2626'

                    : '';

            updateDeployButton(card);

        });

    }


    /*
    |--------------------------------------------------------------------------
    | PREVENT DUPLICATE FORM SUBMISSIONS
    |--------------------------------------------------------------------------
    */

    document.addEventListener('submit', event => {

        if (event.defaultPrevented) {

            return;

        }

        const form = event.target;

        if (

            !(form instanceof HTMLFormElement) ||

            !form.closest('.fm-shop-page')

        ) {

            return;

        }

        if (isSubmitting) {

            event.preventDefault();

            return;

        }

        /*
         * Validate accept request form.
         */

        if (form.matches('.fm-accept-offer-form')) {

            const selected = form.querySelector(

                '[data-qualified-mechanic]:checked'

            );

            const card = form.closest(

                '[data-offer-id]'

            );

            if (

                !selected ||

                !card ||

                offerExpired(card)

            ) {

                event.preventDefault();

                return;

            }

        }

        /*
         * Prevent expired decline submissions.
         */

        const offerCard = form.closest(

            '[data-offer-id]'

        );

        if (

            offerCard &&

            offerExpired(offerCard)

        ) {

            event.preventDefault();

            return;

        }

        isSubmitting = true;

        const submitter = event.submitter;

        if (submitter) {

            submitter.setAttribute(

                'aria-busy',

                'true'

            );

        }

    });


    /*
    |--------------------------------------------------------------------------
    | COMPARE EXISTING AND UPDATED REQUEST SECTIONS
    |--------------------------------------------------------------------------
    */

    function getSignature(section) {

        return JSON.stringify({

            /*
             * Shop availability.
             */

            availability:

                section.id === 'shop-availability'

                    ? section.textContent.trim()

                    : '',

            online:

                section.dataset.online ?? '',

            /*
             * Incoming offers.
             */

            offers: [

                ...section.querySelectorAll(
                    '[data-offer-id]'
                )

            ].map(card => ({

                id:

                    card.dataset.offerId,

                expires:

                    card.querySelector('[data-expires]')
                        ?.dataset.expires,

                disabled:

                    card.querySelector('[data-deploy-button]')
                        ?.dataset.serverDisabled,

                mechanics: [

                    ...card.querySelectorAll(
                        '[data-qualified-mechanic]'
                    )

                ].map(input => ({

                    id:

                        input.value,

                    disabled:

                        input.disabled,

                    details:

                        input.closest('label')
                            ?.textContent.trim()

                }))

            })),

            /*
             * Active requests.
             */

            jobs: [

                ...section.querySelectorAll(
                    '[data-job-id]'
                )

            ].map(card => ({

                id:

                    card.dataset.jobId,

                status:

                    card.dataset.jobStatus,

                member:

                    card.dataset.jobMember,

                dispatch:

                    card.dataset.progressDispatch

            })),

            /*
             * GPS map coordinates.
             */

            maps: [

                ...section.querySelectorAll(
                    '[data-rider-map]'
                )

            ].map(element => ({

                latitude:

                    element.dataset.latitude,

                longitude:

                    element.dataset.longitude,

                shopLatitude:

                    element.dataset.shopLatitude,

                shopLongitude:

                    element.dataset.shopLongitude,

                activeRequest:

                    element.dataset.activeRequest

            })),

            /*
             * Completed requests.
             */

            completed: [

                ...section.querySelectorAll(
                    '[data-completed-id]'
                )

            ].map(card =>

                card.dataset.completedId

            ),

            /*
             * Mechanic selection options.
             */

            selects: [

                ...section.querySelectorAll('select')

            ].map(select =>

                select.innerHTML

            )

        });

    }


    /*
    |--------------------------------------------------------------------------
    | DETECT ACTIVE FORM EDITING
    |--------------------------------------------------------------------------
    */

    function isEditingActiveForm() {

        const activeElement =

            document.activeElement;

        if (activeElement?.matches(

            '#active-requests input:not([type="hidden"]), ' +

            '#active-requests textarea, ' +

            '#active-requests select'

        )) {

            return true;

        }

        return [

            ...document.querySelectorAll(

                '#active-requests select, ' +

                '#active-requests textarea'

            )

        ].some(element =>

            element.value.trim() !== ''

        );

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE AUTOMATIC REFRESH MESSAGE
    |--------------------------------------------------------------------------
    */

    function updateRefreshStatus(success) {

        const status = document.getElementById(

            'incoming-poll-status'

        );

        if (!status) {

            return;

        }

        if (!success) {

            if (!refreshError) {

                status.textContent =

                    'Unable to refresh requests. Retrying automatically...';

                status.style.color = '#b45309';

            }

            refreshError = true;

        } else {

            if (

                refreshError ||

                status.textContent.trim() !==

                    'Automatic request updates enabled'

            ) {

                status.textContent =

                    'Automatic request updates enabled';

                status.style.color = '';

            }

            refreshError = false;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | AUTOMATIC REQUEST REFRESH
    |--------------------------------------------------------------------------
    */

    async function checkRequests() {

        /*
         * Avoid refreshing while the user is
         * confirming or submitting a request.
         */

        if (

            isChecking ||

            isSubmitting ||

            document.hidden ||

            document.querySelector('dialog[open]')

        ) {

            return;

        }

        isChecking = true;

        try {

            const response = await fetch(

                requestUrl,

                {

                    method: 'GET',

                    credentials: 'same-origin',

                    cache: 'no-store'

                }

            );

            if (

                !response.ok ||

                response.redirected

            ) {

                updateRefreshStatus(false);

                return;

            }

            const html = await response.text();

            const updatedDocument =

                new DOMParser().parseFromString(

                    html,

                    'text/html'

                );

            if (

                isSubmitting ||

                document.querySelector('dialog[open]')

            ) {

                return;

            }

            const sectionIds = [

                'shop-availability',

                'incoming-requests',

                'active-requests',

                'completed-requests'

            ];

            for (const id of sectionIds) {

                const current =

                    document.getElementById(id);

                const updated =

                    updatedDocument.getElementById(id);

                if (!current || !updated) {

                    continue;

                }

                /*
                 * Skip unchanged content.
                 */

                if (

                    getSignature(current) ===

                    getSignature(updated)

                ) {

                    continue;

                }

                /*
                 * Preserve mechanic assignment
                 * forms currently being edited.
                 */

                if (

                    id === 'active-requests' &&

                    isEditingActiveForm()

                ) {

                    continue;

                }

                /*
                 * Preserve the existing GPS
                 * arrival initialization.
                 */

                if (

                    id === 'active-requests' &&

                    (

                        current.querySelector(
                            '[data-mechanic-arrival]'
                        )

                        ||

                        updated.querySelector(
                            '[data-mechanic-arrival]'
                        )

                    )

                ) {

                    window.location.reload();

                    return;

                }

                /*
                 * Remove old Leaflet maps.
                 */

                removeSectionMaps(current);

                /*
                 * Update availability styling
                 * using the latest server status.
                 */

                if (id === 'shop-availability') {

                    current.dataset.online =

                        updated.dataset.online ?? '0';

                }

                /*
                 * Replace section content.
                 */

                current.innerHTML =

                    updated.innerHTML;

            }

            /*
             * Reinitialize dynamic page elements.
             */

            restoreSelections();

            initializeRiderMaps();

            updateCountdowns();

            if (window.lucide) {

                window.lucide.createIcons();

            }

            updateRefreshStatus(true);

        } catch (error) {

            console.error(

                'Unable to refresh shop requests:',

                error

            );

            updateRefreshStatus(false);

        } finally {

            isChecking = false;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE SHOP REQUEST PAGE
    |--------------------------------------------------------------------------
    */

    function initializePage() {

        restoreSelections();

        initializeRiderMaps();

        updateCountdowns();

        if (window.lucide) {

            window.lucide.createIcons();

        }

        /*
         * Initial request refresh.
         */

        checkRequests();

        /*
         * Countdown updates every second.
         */

        setInterval(

            updateCountdowns,

            1000

        );

        /*
         * New request checking every five seconds.
         */

        setInterval(

            checkRequests,

            5000

        );

    }


    /*
    |--------------------------------------------------------------------------
    | REFRESH AFTER BROWSER TAB BECOMES ACTIVE
    |--------------------------------------------------------------------------
    */

    document.addEventListener(

        'visibilitychange',

        () => {

            if (!document.hidden) {

                updateCountdowns();

                checkRequests();

            }

        }

    );


    /*
    |--------------------------------------------------------------------------
    | RESTORE AFTER BROWSER BACK
    |--------------------------------------------------------------------------
    */

    window.addEventListener('pageshow', event => {

        if (event.persisted) {

            isSubmitting = false;

            document.querySelectorAll(

                '.fm-shop-page [aria-busy="true"]'

            ).forEach(element => {

                element.removeAttribute('aria-busy');

            });

            restoreSelections();

            updateCountdowns();

            initializeRiderMaps();

            checkRequests();

        }

    });


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE AFTER DOM LOADING
    |--------------------------------------------------------------------------
    */

    if (document.readyState === 'loading') {

        document.addEventListener(

            'DOMContentLoaded',

            initializePage,

            {

                once: true

            }

        );

    } else {

        initializePage();

    }


    /*
    |--------------------------------------------------------------------------
    | FALLBACK MAP INITIALIZATION
    |--------------------------------------------------------------------------
    */

    window.addEventListener(

        'load',

        () => {

            initializeRiderMaps();

        },

        {

            once: true

        }

    );

})();

</script>


{{-- EXISTING GPS ARRIVAL VERIFICATION SCRIPT --}}

<script
    src="{{ asset('js/mechanic-arrival.js') }}?v=1"
    defer>
</script>

<style>
    #fmConfirmDialog {
        box-sizing: border-box;
        width: min(460px, calc(100% - 32px));
        max-height: 90vh;
        overflow: auto;
        margin: auto;
        padding: 28px;
        border: 1px solid #e4e7eb;
        border-radius: 20px;
        background: #ffffff;
        color: #17212b;
        box-shadow: 0 24px 80px rgba(0,0,0,.20);
        font-family: inherit;
    }

    #fmConfirmDialog::backdrop {
        background: rgba(15,23,42,.55);
        backdrop-filter: blur(4px);
    }

    #fmConfirmDialog .fm-modal-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    #fmConfirmDialog .fm-modal-icon {
        display: grid;
        place-items: center;
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: #e5f5ec;
        color: #145740;
        font-size: 28px;
        font-weight: 700;
    }

    #fmConfirmDialog .fm-modal-close {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 50%;
        background: #f3f4f6;
        color: #475467;
        font-size: 24px;
        cursor: pointer;
    }

    #fmConfirmDialog .fm-modal-close:hover {
        background: #e5e7eb;
    }

    #fmConfirmDialog h2 {
        margin: 0 0 10px;
        font-size: 23px;
        font-weight: 750;
        line-height: 1.4;
        color: #17212b;
    }

    #fmConfirmDialog p {
        margin: 0;
        color: #667085;
        font-size: 14px;
        line-height: 1.7;
    }

    #fmConfirmDialog .fm-modal-detail {
        margin-top: 20px;
        padding: 16px;
        border: 1px solid #e1e5eb;
        background: #f8faf9;
        border-radius: 12px;
        overflow-wrap: anywhere;
    }

    #fmConfirmDialog .fm-modal-detail span {
        display: block;
        margin-bottom: 6px;
        color: #667085;
        font-size: 11px;
        font-weight: 650;
        letter-spacing: .6px;
        text-transform: uppercase;
    }

    #fmConfirmDialog .fm-modal-detail strong {
        display: block;
        color: #17212b;
        font-size: 16px;
        font-weight: 700;
    }

    #fmConfirmDialog .fm-modal-detail small {
        display: block;
        color: #15803d;
        font-size: 12px;
        font-weight: 600;
        margin-top: 5px;
    }

    #fmConfirmDialog .fm-modal-actions {
        display: flex;
        gap: 12px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    #fmConfirmDialog .fm-modal-actions button {
        flex: 1;
        min-height: 48px;
        padding: 12px 15px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 650;
        cursor: pointer;
        transition: background .2s ease;
    }

    #fmConfirmDialog .fm-modal-cancel {
        background: #ffffff;
        color: #344054;
        border: 1px solid #d0d5dd;
    }

    #fmConfirmDialog .fm-modal-cancel:hover {
        background: #f3f4f6;
    }

    #fmConfirmDialog .fm-modal-confirm {
        background: #145740;
        color: #ffffff;
        border: 1px solid #145740;
    }

    #fmConfirmDialog .fm-modal-confirm:hover {
        background: #104734;
    }

    #fmConfirmDialog.is-danger .fm-modal-icon {
        background: #fee2e2;
        color: #dc2626;
    }

    #fmConfirmDialog.is-danger .fm-modal-confirm {
        background: #dc2626;
        border-color: #dc2626;
    }

    #fmConfirmDialog.is-danger .fm-modal-confirm:hover {
        background: #b91c1c;
    }

    #fmConfirmDialog button:focus-visible {
        outline: 3px solid #94a3b8;
        outline-offset: 3px;
    }

    #fmConfirmDialog button:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    #fmConfirmDialog [hidden] {
        display: none !important;
    }

    #fmConfirmDialog .fm-modal-error {
        margin-top: 12px;
        padding: 12px;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    @media (max-width: 480px) {
        #fmConfirmDialog {
            padding: 20px;
            border-radius: 16px;
        }

        #fmConfirmDialog h2 {
            font-size: 20px;
        }

        #fmConfirmDialog .fm-modal-actions {
            flex-direction: column-reverse;
        }

        #fmConfirmDialog .fm-modal-actions button {
            width: 100%;
            flex: auto;
        }
    }
</style>

<dialog
    id="fmConfirmDialog"
    aria-labelledby="fmConfirmTitle"
    aria-describedby="fmConfirmMessage"
>
    <div class="fm-modal-top">

        <span
            class="fm-modal-icon"
            id="fmConfirmIcon"
            aria-hidden="true"
        >
            &#10003;
        </span>

        <button
            type="button"
            class="fm-modal-close"
            id="fmConfirmClose"
            aria-label="Close confirmation"
        >
            &times;
        </button>

    </div>

    <h2 id="fmConfirmTitle"></h2>

    <p id="fmConfirmMessage"></p>

    <div
        class="fm-modal-detail"
        id="fmConfirmDetail"
        hidden
    >
        <span>Selected mechanic</span>

        <strong id="fmConfirmMechanic"></strong>

        <small>Qualified mechanic</small>
    </div>

    <p
        class="fm-modal-error"
        id="fmConfirmError"
        role="alert"
        hidden
    ></p>

    <div class="fm-modal-actions">

        <button
            type="button"
            class="fm-modal-cancel"
            id="fmConfirmCancel"
            autofocus
        >
            Cancel
        </button>

        <button
            type="button"
            class="fm-modal-confirm"
            id="fmConfirmSubmit"
        >
            Confirm
        </button>

    </div>

</dialog>

<script>
(() => {

    const modal = document.getElementById(
        'fmConfirmDialog'
    );

    const byId = id => document.getElementById(id);

    const confirmButton = byId('fmConfirmSubmit');

    const error = byId('fmConfirmError');

    const approved = new WeakSet();

    let pending = null;

    let timer = null;

    function checkOffer() {

        if (!pending) {
            return false;
        }

        const { form, submitter } = pending;

        const expiry = form
            .closest('[data-offer-id]')
            ?.querySelector('[data-expires]');

        const expired = expiry &&
            !(Date.parse(expiry.dataset.expires) > Date.now());

        const unavailable =
            !form.isConnected ||
            !!submitter?.disabled;

        error.hidden = !expired && !unavailable;

        error.textContent = expired
            ? 'This request has expired. Please close this window.'
            : 'This action is no longer available. Please close this window.';

        confirmButton.disabled = !error.hidden;

        return error.hidden;
    }

    function reset() {

        clearInterval(timer);

        timer = null;

        pending = null;
    }

    function closeModal() {

        reset();

        if (modal.open) {
            modal.close();
        }
    }

    document.addEventListener('submit', event => {

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (!form.closest('.fm-shop-page')) {
            return;
        }

        if (!form.hasAttribute('data-fm-confirm-title')) {
            return;
        }

        if (approved.has(form)) {
            return;
        }

        event.preventDefault();

        event.stopImmediatePropagation();

        if (modal.open) {
            return;
        }

        const submitter = event.submitter;

        const isAccept = form.matches(
            '.fm-accept-offer-form'
        );

        const selected = form.querySelector(
            '[data-qualified-mechanic]:checked, input[name="mechanic_shop_member_id"]:checked'
        );

        if (isAccept && !selected) {
            return;
        }

        const danger =
            form.dataset.fmConfirmType === 'danger';

        pending = {
            form,
            submitter
        };

        modal.classList.toggle(
            'is-danger',
            danger
        );

        byId('fmConfirmIcon').textContent =
            danger ? '!' : '\u2713';

        byId('fmConfirmTitle').textContent =
            isAccept
                ? 'Confirm mechanic deployment'
                : form.dataset.fmConfirmTitle;

        byId('fmConfirmMessage').textContent =
            form.dataset.fmConfirmMessage;

        byId('fmConfirmDetail').hidden =
            !isAccept;

        let names = {};

        try {

            names = JSON.parse(
                form.dataset.fmMechanics || '{}'
            );

        } catch (error) {

            names = {};
        }

        byId('fmConfirmMechanic').textContent =
            selected
                ? (
                    names[selected.value] ||
                    'Selected qualified mechanic'
                )
                : '';

        confirmButton.textContent =
            isAccept
                ? 'Confirm & Deploy'
                : (
                    submitter?.textContent.trim() ||
                    'Confirm'
                );

        checkOffer();

        modal.showModal();

        timer = setInterval(
            checkOffer,
            250
        );

    }, true);

    byId('fmConfirmClose').addEventListener(
        'click',
        closeModal
    );

    byId('fmConfirmCancel').addEventListener(
        'click',
        closeModal
    );

    modal.addEventListener('cancel', event => {

        event.preventDefault();

        closeModal();
    });

    modal.addEventListener(
        'close',
        reset
    );

    confirmButton.addEventListener('click', () => {

        if (!pending || !checkOffer()) {
            return;
        }

        const {
            form,
            submitter
        } = pending;

        if (!form.reportValidity()) {

            closeModal();

            return;
        }

        approved.add(form);

        closeModal();

        try {

            if (
                submitter &&
                submitter.form === form
            ) {

                form.requestSubmit(submitter);

            } else {

                form.requestSubmit();
            }

        } finally {

            approved.delete(form);
        }

    });

})();
</script>
@endsection