@extends('layouts.app')
@section('title', 'Emergency Roadside Assistance')
@section('page_title', 'Request Help')

@section('content')





@php
    $selectedVehicle = old('vehicle_id');
    $selectedServices = \App\Services\ShopServiceCatalog::normalize(old('services', []));

    $requestConfig = [
        'latitude' => old('latitude'),
        'longitude' => old('longitude'),
        'defaultLatitude' => 13.4115,
        'defaultLongitude' => 121.1803,
    ];

    $serviceIcons = [
        'Flat tire' => 'circle-dot',
        'Battery problem' => 'battery-charging',
        'Brake problem' => 'disc',
        'Engine problem' => 'wrench',
        'Chain problem' => 'link',
        'Electrical problem' => 'zap',
        'Fuel problem' => 'fuel',
        'Flat Tire Repair' => 'circle-dot',
        'Battery Repair' => 'battery-charging',
        'Brake Repair' => 'disc',
        'Engine Repair' => 'wrench',
    ];
@endphp

<style>
    /* ========================================
       GENERAL LAYOUT
       ======================================== */

    .rh-page {
        --rh-primary: #d90000;
        --rh-primary-hover: #b90000;
        --rh-text: #171717;
        --rh-muted: #71717a;
        --rh-border: #e4e4e7;
        --rh-background: #f7f7f8;

        width: 100%;
        max-width: 1150px;
        margin: 0 auto;
        color: var(--rh-text);
    }

    .rh-page * {
        box-sizing: border-box;
    }

    .rh-wrapper {
        padding: 16px;
        background: #f5f5f5;
        border: 1px solid #e5e5e5;
        border-radius: 22px;
    }

    .rh-card {
        padding: 26px;
        background: #ffffff;
        border: 1px solid var(--rh-border);
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .025);
    }

    .rh-page [hidden] {
        display: none !important;
    }

    .rh-page button,
    .rh-page input,
    .rh-page textarea {
        font-family: inherit;
    }

    /* ========================================
       HEADER
       ======================================== */

    .rh-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .rh-header-icon {
        display: grid;
        place-items: center;
        width: 60px;
        height: 60px;
        flex-shrink: 0;
        border-radius: 16px;
        background: #fff0f0;
        color: var(--rh-primary);
    }

    .rh-header-icon svg {
        width: 28px;
        height: 28px;
        stroke-width: 2;
    }

    .rh-header h2 {
        margin: 0 0 7px;
        font-size: 25px;
        font-weight: 700;
        line-height: 1.3;
        color: var(--rh-text);
    }

    .rh-header p {
        margin: 0;
        color: var(--rh-muted);
        font-size: 15px;
        line-height: 1.6;
    }

    /* ========================================
       THREE-STEP PROGRESS
       ======================================== */

    .rh-stepper {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0 0 30px;
        margin-bottom: 30px;
        border-bottom: 1px solid var(--rh-border);
    }

    .rh-step {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .rh-step-number {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f3f4f6;
        color: #71717a;
        font-size: 14px;
        font-weight: 750;
    }

    .rh-step-label {
        color: #71717a;
        font-size: 14px;
        font-weight: 600;
    }

    .rh-step.active .rh-step-number {
        background: var(--rh-primary);
        color: #ffffff;
    }

    .rh-step.active .rh-step-label {
        color: var(--rh-primary);
    }

    .rh-step.completed .rh-step-number {
        background: var(--rh-primary);
        color: #ffffff;
    }

    .rh-step.completed .rh-step-label {
        color: var(--rh-text);
    }

    .rh-step-line {
        flex: 1;
        min-width: 15px;
        height: 2px;
        background: #d9d9dc;
        border-radius: 5px;
    }

    .rh-step-line.completed {
        background: var(--rh-primary);
    }

    /* ========================================
       SECTION CONTAINER
       ======================================== */

    .rh-section {
        padding: 18px;
        border: 1px solid var(--rh-border);
        border-radius: 18px;
        background: #ffffff;
    }

    .rh-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .rh-section-heading svg {
        width: 21px;
        height: 21px;
        color: var(--rh-primary);
        flex-shrink: 0;
    }

    .rh-section-heading h3 {
        margin: 0;
        font-size: 21px;
        font-weight: 650;
        color: var(--rh-text);
    }

    .rh-description {
        color: var(--rh-muted);
        font-size: 15px;
        line-height: 1.7;
        margin: 0 0 18px;
    }

    /* ========================================
       SELECT VEHICLE
       ======================================== */

    .rh-vehicle-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .rh-vehicle-option {
        position: relative;
        display: block;
        margin: 0;
        cursor: pointer;
    }

    .rh-vehicle-option input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
    }

    .rh-vehicle-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;
        width: 100%;
        min-height: 126px;
        padding: 17px;
        border: 1px solid var(--rh-border);
        border-radius: 16px;
        background: #ffffff;
        transition:
            background .18s ease,
            border-color .18s ease,
            box-shadow .18s ease;
    }

    .rh-vehicle-option:hover .rh-vehicle-card {
        border-color: #a1a1aa;
        background: #fafafa;
    }

    .rh-vehicle-option input:checked + .rh-vehicle-card {
        background: #fff7f7;
        border-color: var(--rh-primary);
        box-shadow: 0 0 0 2px rgba(217, 0, 0, .07);
    }

    .rh-vehicle-option input:focus-visible + .rh-vehicle-card {
        outline: 2px solid var(--rh-primary);
        outline-offset: 3px;
    }

    .rh-vehicle-icon {
        display: grid;
        place-items: center;
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        border-radius: 13px;
        background: #f1f3f5;
        color: #525b65;
    }

    .rh-vehicle-icon svg {
        width: 24px;
        height: 24px;
    }

    .rh-vehicle-option input:checked
    + .rh-vehicle-card .rh-vehicle-icon {
        background: #ffe8e8;
        color: var(--rh-primary);
    }

    .rh-vehicle-details {
        flex: 1;
        min-width: 0;
    }

    .rh-vehicle-details h4 {
        margin: 0 0 8px;
        font-size: 19px;
        font-weight: 650;
        line-height: 1.4;
        overflow-wrap: anywhere;
        color: var(--rh-text);
    }

    .rh-vehicle-meta {
        margin: 0 0 5px;
        font-size: 14px;
        color: var(--rh-muted);
        line-height: 1.6;
    }

    .rh-vehicle-category {
        margin: 0;
        font-size: 13px;
        color: var(--rh-muted);
    }

    .rh-radio-indicator {
        position: relative;
        width: 22px;
        height: 22px;
        flex-shrink: 0;
        border: 2px solid #a1a1aa;
        border-radius: 50%;
        background: #ffffff;
    }

    .rh-vehicle-option input:checked
    + .rh-vehicle-card .rh-radio-indicator {
        border-color: var(--rh-primary);
    }

    .rh-vehicle-option input:checked
    + .rh-vehicle-card .rh-radio-indicator::after {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--rh-primary);
        transform: translate(-50%, -50%);
    }

    /* ========================================
       ADD ANOTHER VEHICLE
       ======================================== */

    .rh-add-vehicle {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: 16px;
        padding: 17px;
        min-height: 96px;
        border: 1px dashed #d0d0d4;
        border-radius: 14px;
        background: #fafafa;
        text-decoration: none !important;
        transition: .18s ease;
    }

    .rh-add-vehicle:hover {
        border-color: var(--rh-primary);
        background: #fffafa;
    }

    .rh-add-icon {
        display: grid;
        place-items: center;
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        border-radius: 13px;
        background: #f1f3f5;
        color: #52525b;
    }

    .rh-add-icon svg {
        width: 24px;
        height: 24px;
    }

    .rh-add-content {
        flex: 1;
        min-width: 0;
    }

    .rh-add-content h4 {
        margin: 0 0 7px;
        font-size: 19px;
        color: var(--rh-text);
        font-weight: 650;
    }

    .rh-add-content p {
        margin: 0;
        color: var(--rh-muted);
        font-size: 14px;
        line-height: 1.5;
    }

    .rh-add-arrow {
        width: 20px;
        height: 20px;
        color: #71717a;
        flex-shrink: 0;
    }

    .rh-empty-state {
        grid-column: 1 / -1;
        padding: 28px 18px;
        text-align: center;
        border: 1px dashed var(--rh-border);
        border-radius: 14px;
        background: #fafafa;
    }

    .rh-empty-state svg {
        width: 35px;
        height: 35px;
        color: #a1a1aa;
    }

    .rh-empty-state h4 {
        margin: 12px 0 8px;
        font-size: 17px;
    }

    .rh-empty-state p {
        margin: 0;
        color: var(--rh-muted);
        font-size: 14px;
    }

    /* ========================================
       SELECT SERVICES
       ======================================== */

    .rh-service-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 0 0 16px;
    }

    .rh-selected-count {
        padding: 7px 11px;
        border: 1px solid #f2d6d6;
        border-radius: 8px;
        background: #fff3f3;
        color: var(--rh-primary);
        font-size: 12px;
        font-weight: 650;
    }

    .rh-service-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .rh-service-option {
        display: block;
        position: relative;
        margin: 0;
        cursor: pointer;
    }

    .rh-service-option input {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
    }

    .rh-service-card {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 84px;
        padding: 15px;
        border: 1px solid var(--rh-border);
        border-radius: 14px;
        background: #ffffff;
        transition: .18s ease;
    }

    .rh-service-option:hover .rh-service-card {
        border-color: #a1a1aa;
        background: #fafafa;
    }

    .rh-service-option input:checked + .rh-service-card {
        border-color: var(--rh-primary);
        background: #fff7f7;
    }

    .rh-service-option input:focus-visible + .rh-service-card {
        outline: 2px solid var(--rh-primary);
        outline-offset: 3px;
    }

    .rh-service-icon {
        display: grid;
        place-items: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #f3f4f6;
        color: #52525b;
    }

    .rh-service-icon svg {
        width: 21px;
        height: 21px;
    }

    .rh-service-option input:checked
    + .rh-service-card .rh-service-icon {
        color: var(--rh-primary);
        background: #ffe8e8;
    }

    .rh-service-name {
        flex: 1;
        min-width: 0;
        font-size: 15px;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .rh-checkbox-indicator {
        display: grid;
        place-items: center;
        width: 22px;
        height: 22px;
        flex-shrink: 0;
        border: 1.5px solid #a1a1aa;
        border-radius: 6px;
        background: #ffffff;
    }

    .rh-checkbox-indicator svg {
        width: 15px;
        height: 15px;
        color: #ffffff;
        opacity: 0;
    }

    .rh-service-option input:checked
    + .rh-service-card .rh-checkbox-indicator {
        background: var(--rh-primary);
        border-color: var(--rh-primary);
    }

    .rh-service-option input:checked
    + .rh-service-card .rh-checkbox-indicator svg {
        opacity: 1;
    }

    /* ========================================
       INPUT FIELDS
       ======================================== */

    .rh-field {
        margin-top: 22px;
    }

    .rh-field-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
        color: var(--rh-text);
        font-size: 14px;
        font-weight: 650;
    }

    .rh-optional {
        font-size: 12px;
        font-weight: 400;
        color: var(--rh-muted);
    }

    .rh-input,
    .rh-textarea {
        display: block;
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #dcdce0;
        border-radius: 10px;
        outline: none;
        background: #ffffff;
        color: var(--rh-text);
        font-size: 14px;
        transition: .18s ease;
    }

    .rh-input:focus,
    .rh-textarea:focus {
        border-color: var(--rh-primary);
        box-shadow: 0 0 0 3px rgba(217, 0, 0, .06);
    }

    .rh-textarea {
        min-height: 110px;
        resize: vertical;
        line-height: 1.6;
    }

    .rh-input-footer {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        margin-top: 8px;
        font-size: 12px;
        color: var(--rh-muted);
    }

    /* ========================================
       LOCATION MAP
       ======================================== */

    .rh-location-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }

    .rh-location-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 44px;
        padding: 11px 15px;
        border: 1px solid #dedee2;
        border-radius: 10px;
        background: #ffffff;
        color: var(--rh-text);
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
    }

    .rh-location-btn svg {
        width: 17px;
        height: 17px;
    }

    .rh-location-btn:hover {
        background: #f5f5f5;
        border-color: #bdbdc3;
    }

    .rh-location-btn:disabled {
        opacity: .6;
        cursor: wait;
    }

    #rh-map {
        width: 100%;
        height: 370px;
        min-height: 280px;
        border: 1px solid var(--rh-border);
        border-radius: 13px;
        background: #f3f4f6;
        overflow: hidden;
        z-index: 1;
    }

    .rh-location-message {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 13px;
        margin-top: 13px;
        border: 1px solid #e4e4e7;
        border-radius: 10px;
        background: #f8f9fa;
        color: #52525b;
        font-size: 13px;
        line-height: 1.6;
    }

    .rh-location-message svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .rh-location-message.success {
        background: #f0fdf4;
        border-color: #bbf7d0;
        color: #166534;
    }

    .rh-location-message.error {
        background: #fff3f3;
        border-color: #fecaca;
        color: #b91c1c;
    }

    .rh-coordinate-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 14px;
    }

    .rh-coordinate-card {
        padding: 12px;
        border: 1px solid var(--rh-border);
        border-radius: 10px;
        background: #fafafa;
    }

    .rh-coordinate-card small {
        display: block;
        margin-bottom: 5px;
        color: var(--rh-muted);
        font-size: 12px;
    }

    .rh-coordinate-card strong {
        display: block;
        font-size: 14px;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .rh-map-marker {
        display: grid;
        place-items: center;
        width: 37px;
        height: 37px;
        border: 3px solid #ffffff;
        border-radius: 50%;
        background: #d90000;
        color: #ffffff;
        font-size: 14px;
        font-weight: 750;
        box-shadow: 0 3px 9px rgba(0, 0, 0, .22);
    }

    /* ========================================
       REQUEST SUMMARY
       ======================================== */

    .rh-review {
        padding: 18px;
        margin-top: 22px;
        border: 1px solid var(--rh-border);
        border-radius: 15px;
        background: #fafafa;
    }

    .rh-review-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--rh-border);
    }

    .rh-review-heading svg {
        width: 21px;
        height: 21px;
        color: var(--rh-primary);
    }

    .rh-review-heading h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 650;
    }

    .rh-review-row {
        display: grid;
        grid-template-columns: 140px minmax(0, 1fr);
        gap: 14px;
        padding: 15px 0;
        border-bottom: 1px solid #e7e7e7;
    }

    .rh-review-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .rh-review-label {
        color: var(--rh-muted);
        font-size: 13px;
    }

    .rh-review-value {
        color: var(--rh-text);
        font-size: 14px;
        font-weight: 600;
        line-height: 1.6;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .rh-review-services {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .rh-review-tag {
        padding: 6px 10px;
        border: 1px solid #f2caca;
        border-radius: 7px;
        background: #fff0f0;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 600;
    }

    /* ========================================
       NAVIGATION BUTTONS
       ======================================== */

    .rh-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-top: 22px;
    }

    .rh-actions.end {
        justify-content: flex-end;
    }

    .rh-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 54px;
        padding: 14px 20px;
        border: 1px solid transparent;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 650;
        line-height: 1.5;
        cursor: pointer;
        transition: .18s ease;
    }

    .rh-btn svg {
        width: 19px;
        height: 19px;
        flex-shrink: 0;
    }

    .rh-btn-primary {
        min-width: 220px;
        background: var(--rh-primary);
        color: #ffffff;
    }

    .rh-btn-primary:hover:not(:disabled) {
        background: var(--rh-primary-hover);
    }

    .rh-btn-primary:disabled {
        background: #f3f4f6;
        color: #a1a1aa;
        border-color: #f3f4f6;
        cursor: not-allowed;
    }

    .rh-btn-secondary {
        background: #ffffff;
        border-color: #dcdce0;
        color: #3f3f46;
    }

    .rh-btn-secondary:hover {
        background: #f5f5f5;
    }

    /* ========================================
       VALIDATION MESSAGE
       ======================================== */

    .rh-validation {
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #fecaca;
        border-radius: 11px;
        background: #fff3f3;
        color: #b91c1c;
        font-size: 13px;
        line-height: 1.7;
    }

    .rh-validation strong {
        display: block;
        margin-bottom: 7px;
        font-size: 14px;
    }

    .rh-validation ul {
        margin: 0;
        padding-left: 19px;
    }

    /* ========================================
       SUBMISSION CONFIRMATION MODAL
       ======================================== */

    .rh-dialog {
        width: min(460px, calc(100% - 30px));
        max-height: 90vh;
        overflow: auto;
        padding: 0;
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 25px 70px rgba(0, 0, 0, .2);
    }

    .rh-dialog::backdrop {
        background: rgba(0, 0, 0, .48);
        backdrop-filter: blur(4px);
    }

    .rh-dialog-content {
        padding: 30px;
        text-align: center;
    }

    .rh-dialog-icon {
        display: grid;
        place-items: center;
        width: 72px;
        height: 72px;
        margin: 0 auto 20px;
        border-radius: 50%;
        background: #fff0f0;
        color: var(--rh-primary);
    }

    .rh-dialog-icon svg {
        width: 33px;
        height: 33px;
    }

    .rh-dialog h3 {
        margin: 0 0 13px;
        font-size: 23px;
        font-weight: 700;
    }

    .rh-dialog p {
        margin: 0;
        font-size: 14px;
        line-height: 1.8;
        color: var(--rh-muted);
    }

    .rh-dialog-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 25px;
    }

    .rh-dialog-actions .rh-btn {
        min-width: 0;
    }

    /* ========================================
       RESPONSIVE DESIGN
       ======================================== */

    @media (max-width: 950px) {
        .rh-stepper {
            gap: 8px;
        }

        .rh-step-label {
            font-size: 12px;
        }

        .rh-vehicle-card {
            padding: 13px;
            gap: 11px;
        }

        .rh-vehicle-icon {
            width: 46px;
            height: 46px;
        }

        .rh-vehicle-details h4 {
            font-size: 17px;
        }
    }

    @media (max-width: 720px) {
        .rh-wrapper {
            padding: 8px;
            border-radius: 17px;
        }

        .rh-card {
            padding: 18px;
        }

        .rh-header h2 {
            font-size: 21px;
        }

        .rh-header p {
            font-size: 13px;
        }

        .rh-header-icon {
            width: 50px;
            height: 50px;
        }

        .rh-stepper {
            justify-content: space-between;
            gap: 7px;
            padding-bottom: 22px;
            margin-bottom: 22px;
        }

        .rh-step {
            flex: 1;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 7px;
        }

        .rh-step-label {
            font-size: 11px;
        }

        .rh-step-number {
            width: 32px;
            height: 32px;
        }

        .rh-step-line {
            min-width: 10px;
            margin-top: -20px;
        }

        .rh-vehicle-grid {
            grid-template-columns: 1fr;
        }

        .rh-service-grid {
            grid-template-columns: 1fr;
        }

        .rh-vehicle-card {
            min-height: 106px;
        }

        .rh-section {
            padding: 14px;
        }

        .rh-section-heading h3 {
            font-size: 18px;
        }

        .rh-add-content h4 {
            font-size: 16px;
        }

        .rh-add-content p {
            font-size: 12px;
        }

        .rh-actions {
            gap: 9px;
        }

        .rh-btn {
            min-height: 50px;
            padding: 12px;
            font-size: 13px;
        }

        .rh-btn-primary {
            min-width: 0;
            flex: 1;
        }

        #rh-map {
            height: 320px;
        }

        .rh-review-row {
            grid-template-columns: 1fr;
            gap: 6px;
        }
    }

    @media (max-width: 380px) {
        .rh-card {
            padding: 12px;
        }

        .rh-section {
            padding: 11px;
        }

        .rh-vehicle-icon,
        .rh-add-icon {
            width: 40px;
            height: 40px;
        }

        .rh-vehicle-details h4 {
            font-size: 16px;
        }

        .rh-coordinate-grid {
            grid-template-columns: 1fr;
        }

        .rh-location-btn {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .rh-page * {
            scroll-behavior: auto !important;
            transition: none !important;
        }
    }
</style>

<div class="rh-page">

    {{-- Validation errors --}}

    @if($errors->any())
        <div class="rh-validation" role="alert">
            <strong>Please review your request.</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('warning'))
        <div class="rh-validation" role="alert">
            {{ session('warning') }}
        </div>
    @endif

    <div class="rh-wrapper">

        <div class="rh-card">

            {{-- Page header --}}

            <header class="rh-header">

                <div class="rh-header-icon">
                    <i data-lucide="truck"></i>
                </div>

                <div>
                    <h2>Emergency Roadside Assistance</h2>

                    <p>
                        Request immediate roadside assistance from a nearby verified mechanic shop.
                    </p>
                </div>

            </header>

            {{-- Step indicator --}}

            <div class="rh-stepper"
                 aria-label="Request progress">

                <div class="rh-step active"
                     data-step-indicator="1">

                    <span class="rh-step-number">1</span>

                    <span class="rh-step-label">
                        Select Vehicle
                    </span>

                </div>

                <div class="rh-step-line"
                     data-step-line="1">
                </div>

                <div class="rh-step"
                     data-step-indicator="2">

                    <span class="rh-step-number">2</span>

                    <span class="rh-step-label">
                        Select Services
                    </span>

                </div>

                <div class="rh-step-line"
                     data-step-line="2">
                </div>

                <div class="rh-step"
                     data-step-indicator="3">

                    <span class="rh-step-number">3</span>

                    <span class="rh-step-label">
                        Location &amp; Review
                    </span>

                </div>

            </div>

            {{-- Main request form --}}

            <form
                method="POST"
                action="{{ route('rider.requests.store') }}"
                id="roadside-request-form">

                @csrf

                {{-- ========================================
                     STEP 1: SELECT VEHICLE
                     ======================================== --}}

                <div data-step-panel="1">

                    <section class="rh-section">

                        <div class="rh-section-heading">

                            <i data-lucide="car-front"></i>

                            <h3>Select Vehicle</h3>

                        </div>

                        <p class="rh-description">
                            Select the registered vehicle that needs assistance.
                        </p>

                        <div class="rh-vehicle-grid">

                            @forelse($vehicles as $vehicle)

                                @php
                                    $category = $vehicleCategories[
                                        $vehicle->vehicle_category
                                    ] ?? 'Vehicle';

                                    $vehicleName =
                                        trim(
                                            $vehicle->brand.' '.
                                            $vehicle->model
                                        );

                                    $vehicleIcon =
                                        $vehicle->vehicle_category === 'two_wheeled'
                                            ? 'bike'
                                            : 'car-front';
                                @endphp

                                <label class="rh-vehicle-option">

                                    <input
                                        type="radio"
                                        name="vehicle_id"
                                        value="{{ $vehicle->id }}"
                                        data-vehicle-name="{{ $vehicleName }}"
                                        data-compatible-services="{{ json_encode(\App\Services\VehicleRoadsideCompatibility::options($vehicle)) }}"
                                        data-vehicle-plate="{{ $vehicle->plate_number ?: 'No plate number' }}"
                                        data-vehicle-category="{{ $category }}"
                                        data-vehicle-year="{{ $vehicle->year }}"
                                        @checked((string) $selectedVehicle === (string) $vehicle->id)
                                        required>

                                    <div class="rh-vehicle-card">

                                        <div class="rh-vehicle-icon">

                                            <i data-lucide="{{ $vehicleIcon }}"></i>

                                        </div>

                                        <div class="rh-vehicle-details">

                                            <h4>
                                                {{ $vehicleName }}
                                            </h4>

                                            <p class="rh-vehicle-meta">

                                                {{ $vehicle->plate_number ?: 'No plate number' }}

                                                @if($vehicle->year)
                                                    &bull;
                                                    {{ $vehicle->year }}
                                                @endif

                                            </p>

                                            <p class="rh-vehicle-category">
                                                {{ $category }}
                                            </p>

                                        </div>

                                        <span
                                            class="rh-radio-indicator"
                                            aria-hidden="true">
                                        </span>

                                    </div>

                                </label>

                            @empty

                                <div class="rh-empty-state">

                                    <i data-lucide="car-front"></i>

                                    <h4>No registered vehicles</h4>

                                    <p>
                                        Register your vehicle before
                                        requesting roadside assistance.
                                    </p>

                                </div>

                            @endforelse

                        </div>

                        {{-- Add another vehicle --}}

                        <a
                            href="{{ route('rider.vehicles.index') }}"
                            class="rh-add-vehicle">

                            <div class="rh-add-icon">
                                <i data-lucide="plus"></i>
                            </div>

                            <div class="rh-add-content">

                                <h4>Add Another Vehicle</h4>

                                <p>
                                    Register a vehicle to your account.
                                </p>

                            </div>

                            <i
                                data-lucide="chevron-right"
                                class="rh-add-arrow">
                            </i>

                        </a>

                    </section>

                    {{-- Continue button --}}

                    <div class="rh-actions end">

                        <button
                            type="button"
                            id="rh-continue-services"
                            class="rh-btn rh-btn-primary"
                            disabled>

                            Continue to services

                            <i data-lucide="arrow-right"></i>

                        </button>

                    </div>

                </div>

                {{-- ========================================
                     STEP 2: SELECT SERVICES
                     ======================================== --}}

                <div data-step-panel="2" hidden>

                    <section class="rh-section">

                        <div class="rh-section-heading">

                            <i data-lucide="wrench"></i>

                            <h3>Select Emergency Services</h3>

                        </div>

                        <div class="rh-service-toolbar">

                            <p class="rh-description"
                               style="margin: 0">

                                Choose the emergency assistance you need.

                            </p>

                            <span
                                class="rh-selected-count"
                                id="rh-selected-count">

                                0 selected

                            </span>

                        </div>

                        <div style="
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:16px;
    margin:20px 0;
    padding:20px;
    background:#fff5f5;
    border:1px solid #fecaca;
    border-radius:14px;
">

    <div style="
        display:flex;
        align-items:center;
        gap:14px;
    ">

        <div style="
            display:flex;
            align-items:center;
            justify-content:center;
            width:48px;
            height:48px;
            background:#fee2e2;
            color:#c90000;
            border-radius:12px;
        ">

            <i data-lucide="calendar-days"></i>

        </div>

        <div>

            <h3 style="
                font-size:16px;
                font-weight:700;
                margin:0 0 5px;
            ">

                Need Maintenance or a Scheduled Repair?

            </h3>

            <p style="
                font-size:13px;
                color:#737373;
                margin:0;
            ">

                For routine maintenance, non-urgent concerns, or repairs requiring shop equipment, book an appointment instead.

            </p>

        </div>

    </div>

    <a
        id="appointment-link"
        href="{{ route('rider.appointments.create') }}"
        style="
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            background:#c90000;
            color:#ffffff;
            padding:12px 18px;
            border-radius:9px;
            font-size:13px;
            font-weight:700;
            text-decoration:none;
        "
    >

        <i data-lucide="calendar-plus"></i>

        Book Appointment

    </a>

</div>

<script>
document.addEventListener('click', function(event) {

    const link = event.target.closest('#appointment-link');

    if (!link) {
        return;
    }

    const vehicle = document.querySelector(
        'input[name="vehicle_id"]:checked'
    );

    if (vehicle) {

        const url = new URL(
            link.href,
            window.location.href
        );

        url.searchParams.set(
            'vehicle_id',
            vehicle.value
        );

        link.href = url.toString();

    }

});
</script>

<p id="fm-compatible-service-note" role="status" style="margin:0 0 14px;color:#475569;font-size:13px;">
    Select a vehicle to view compatible emergency services.
</p>

{{-- FM_EMERGENCY_SERVICE_NOTICE --}}

<style>

    .rh-emergency-notice {

        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        margin: 0 0 18px;
        border: 1px solid #fecaca;
        border-radius: 12px;
        background: #fff7f7;

    }

    .rh-emergency-notice-icon {

        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #fee2e2;
        color: #b91c1c;
        flex-shrink: 0;

    }

    .rh-emergency-notice-icon svg {

        width: 21px;
        height: 21px;

    }

    .rh-emergency-notice-content {

        flex: 1;
        min-width: 0;

    }

    .rh-emergency-notice-title {

        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #991b1b;
        margin-bottom: 5px;

    }

    .rh-emergency-notice-description {

        font-size: 12px;
        line-height: 1.7;
        color: #475569;
        margin: 0;

    }

    .rh-emergency-notice-safety {

        display: block;
        margin-top: 7px;
        font-size: 12px;
        line-height: 1.6;
        color: #991b1b;

    }

    .rh-service-option[hidden] {

        display: none !important;

    }

    @media (max-width: 600px) {

        .rh-emergency-notice {

            padding: 12px;
            gap: 10px;

        }

        .rh-emergency-notice-icon {

            width: 32px;
            height: 32px;

        }

    }

</style>

<div class="rh-emergency-notice" role="note">

    <div class="rh-emergency-notice-icon">

        <i data-lucide="alert-triangle"></i>

    </div>

    <div class="rh-emergency-notice-content">

        <span class="rh-emergency-notice-title">

            Emergency Roadside Assistance Only

        </span>

        <p class="rh-emergency-notice-description">

            Use this feature when your vehicle breaks
            down, cannot continue traveling, or develops
            a sudden problem that makes driving unsafe.

            For regular maintenance and non-urgent
            repairs, please book an appointment.

        </p>

        <span class="rh-emergency-notice-safety">

            For accidents involving injuries, fire,
            or immediate danger, contact emergency
            services instead.

        </span>

    </div>

</div>


{{-- BEGIN FM_GROUPED_EMERGENCY_SERVICES --}}

@php

    $fmGroups = [

        [
            'title' => 'Tire Assistance',
            'icon' => 'circle-dot',
            'services' => [
                'Flat tire' => 'Flat or punctured tire',
                'Tire Inflation' => 'Sudden loss of tire pressure',
                'Spare Tire Installation' => 'Damaged tire requiring a spare',
            ],
        ],

        [
            'title' => 'Battery and Starting Assistance',
            'icon' => 'battery-charging',
            'services' => [
                'Battery problem' => 'Weak battery or loose battery connection',
                'Battery Replacement' => 'Failed battery requiring replacement',
                'Battery Jump-start' => 'Discharged battery requiring starting assistance',
                'Starter System Diagnostics' => 'Engine does not crank or start',
                'Charging System Diagnostics' => 'Battery charging system failure',
            ],
        ],

        [
            'title' => 'Electrical Assistance',
            'icon' => 'zap',
            'services' => [
                'Electrical problem' => 'Sudden electrical failure or loss of electrical power',
            ],
        ],

        [
            'title' => 'Chain Assistance',
            'icon' => 'link',
            'services' => [
                'Chain problem' => 'Loose, damaged, or disconnected motorcycle chain',
            ],
        ],

        [
            'title' => 'Brake Assistance',
            'icon' => 'disc',
            'services' => [
                'Brake System Inspection' => 'Sudden loss of braking power or brakes not responding properly',
            ],
        ],

        [
            'title' => 'Overheating Assistance',
            'icon' => 'thermometer',
            'services' => [
                'Cooling System Inspection' => 'Engine overheating, temperature warning, or suspected coolant leakage',
            ],
        ],

        [
            'title' => 'Vehicle Diagnostics',
            'icon' => 'clipboard-list',
            'services' => [
                'Vehicle Diagnostics' => 'Sudden engine failure, loss of power, or unknown vehicle breakdown',
            ],
        ],

    ];

    $fmAvailable = \App\Services\ShopServiceCatalog::normalize(
        $availableServices ?? []
    );

    $fmSelected = \App\Services\ShopServiceCatalog::normalize(
        old('services', [])
    );

@endphp

<style>

    /* GROUPED SERVICE GRID */

    #fm-grouped-services {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        align-items: start;
        width: 100%;
    }

    #fm-grouped-services * {
        box-sizing: border-box;
    }

    /* SERVICE CATEGORY CARD */

    #fm-grouped-services .fm-group-card {
        background: #ffffff;
        border: 1px solid #e2e5e9;
        border-radius: 15px;
        padding: 19px;
        min-width: 0;
        transition: border-color .18s ease;
    }

    #fm-grouped-services .fm-group-card:hover {
        border-color: #cbd5e1;
    }

    #fm-grouped-services .fm-group-card:has(input:checked) {
        border-color: #dc071d;
        background: #fffafa;
    }

    /* SERVICE HEADER */

    #fm-grouped-services .fm-group-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    #fm-grouped-services .fm-group-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 45px;
        height: 45px;
        background: #f3f4f6;
        color: #52525b;
        border-radius: 11px;
    }

    #fm-grouped-services .fm-group-icon svg {
        width: 22px;
        height: 22px;
    }

    #fm-grouped-services .fm-group-title {
        margin: 0;
        font-size: 16px;
        font-weight: 750;
        color: #171717;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    /* ACTUAL HTML BULLET POINTS */

    #fm-grouped-services .fm-description-list {
        display: block !important;
        list-style-type: disc !important;
        list-style-position: outside !important;
        padding-left: 19px !important;
        margin: 0 !important;
    }

    #fm-grouped-services .fm-description-list > li {
        display: list-item !important;
        list-style-type: disc !important;
        margin: 4px 0 !important;
        padding: 0 !important;
        color: #64748b;
        font-size: 13px;
        font-weight: 400;
        line-height: 1.7;
    }

    #fm-grouped-services .fm-description-list > li::marker {
        color: #94a3b8;
        font-size: 13px;
    }

    /* SELECTABLE SERVICE ROW */

    #fm-grouped-services .rh-service-option {
        display: block;
        position: relative;
        margin: 0;
        padding: 0;
        cursor: pointer;
    }

    #fm-grouped-services .rh-service-option[hidden] {
        display: none !important;
    }

    #fm-grouped-services .rh-service-option input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
    }

    #fm-grouped-services .rh-service-card {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        min-height: 0 !important;
        height: auto !important;
        margin: 0;
        padding: 7px 8px;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
    }

    #fm-grouped-services .rh-service-card:hover {
        background: #f8fafc;
    }

    #fm-grouped-services .fm-bullet-description {
        display: block;
        flex: 1;
        min-width: 0;
        color: #64748b;
        font-size: 13px;
        font-weight: 400 !important;
        line-height: 1.7;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    /* CHECKBOX */

    #fm-grouped-services .rh-checkbox-indicator {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 19px;
        height: 19px;
        margin-top: 2px;
        border: 1px solid #a1a1aa;
        border-radius: 5px;
        background: #ffffff;
    }

    #fm-grouped-services .rh-checkbox-indicator svg {
        width: 13px;
        height: 13px;
        opacity: 0;
        color: #ffffff;
    }

    #fm-grouped-services input:checked + .rh-service-card {
        background: #fff1f2;
        border-color: #fecdd3;
    }

    #fm-grouped-services input:checked + .rh-service-card .fm-bullet-description {
        color: #991b1b;
    }

    #fm-grouped-services input:checked + .rh-service-card .rh-checkbox-indicator {
        background: #c50912;
        border-color: #c50912;
    }

    #fm-grouped-services input:checked + .rh-service-card .rh-checkbox-indicator svg {
        opacity: 1;
    }

    #fm-grouped-services input:focus-visible + .rh-service-card {
        outline: 2px solid #c50912;
        outline-offset: 2px;
    }

    /* HIDE INCOMPATIBLE SERVICES */

    #fm-grouped-services li:not(:has(.rh-service-option:not([hidden]))) {
        display: none !important;
    }

    #fm-grouped-services .fm-group-card:not(:has(.rh-service-option:not([hidden]))) {
        display: none !important;
    }

    /* EMPTY STATE */

    #fm-grouped-services .fm-group-empty {
        display: none;
        grid-column: 1 / -1;
        padding: 25px;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        text-align: center;
        font-size: 13px;
        color: #64748b;
        background: #f8fafc;
    }

    #fm-grouped-services:not(:has(.rh-service-option:not([hidden]))) .fm-group-empty {
        display: block;
    }

    /* RESPONSIVE DESIGN */

    @media(max-width: 760px) {

        #fm-grouped-services {
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
        }

        #fm-grouped-services .fm-group-card {
            padding: 15px;
        }

        #fm-grouped-services .fm-group-title {
            font-size: 15px;
        }

    }

</style>

<div id="fm-grouped-services">

    @foreach($fmGroups as $group)

        <section class="fm-group-card">

            <div class="fm-group-header">

                <div class="fm-group-icon">
                    <i data-lucide="{{ $group['icon'] }}"></i>
                </div>

                <h4 class="fm-group-title">
                    {{ $group['title'] }}
                </h4>

            </div>

            <ul class="fm-description-list">

                @foreach($group['services'] as $serviceKey => $description)

                    @php

                        $service = \App\Services\ShopServiceCatalog::normalize(
                            [$serviceKey]
                        )[0] ?? null;

                    @endphp

                    @if($service && in_array($service, $fmAvailable, true))

                        <li>

                            <label class="rh-service-option" hidden>

                                <input
                                    type="checkbox"
                                    name="services[]"
                                    value="{{ $service }}"
                                    data-service-label="{{ \App\Services\ShopServiceCatalog::label($service) }}"
                                    @checked(in_array($service, $fmSelected, true))
                                    disabled
                                >

                                <span class="rh-service-card">

                                    <span class="fm-bullet-description">

                                        {{ $description }}

                                    </span>

                                    <span class="rh-checkbox-indicator" aria-hidden="true">

                                        <i data-lucide="check"></i>

                                    </span>

                                </span>

                            </label>

                        </li>

                    @endif

                @endforeach

            </ul>

        </section>

    @endforeach

    <div class="fm-group-empty" role="status">

        No registered emergency services match your selected vehicle.
        Try another registered vehicle or check again later.

    </div>

</div>

{{-- END FM_GROUPED_EMERGENCY_SERVICES --}}


                        {{-- Maximum service validation --}}

                        <div
                            class="rh-validation"
                            id="rh-service-warning"
                            style="margin-top: 14px; margin-bottom: 0"
                            role="alert"
                            hidden>

                            You can select a maximum of 10 services.

                        </div>

                        {{-- Optional problem description --}}

                        <div class="rh-field">

                            <label
                                for="problem_description"
                                class="rh-field-label">

                                Problem Description

                                <span class="rh-optional">
                                    Optional
                                </span>

                            </label>

                            <textarea
                                name="problem_description"
                                id="problem_description"
                                class="rh-textarea"
                                maxlength="500"
                                placeholder="Describe what happened to your vehicle...">{{ old('problem_description') }}</textarea>

                            <div class="rh-input-footer">

                                <span>
                                    Describe any unusual noises, warning lights, or other symptoms you noticed.
                                </span>

                                <span id="rh-description-count">
                                    0 / 500
                                </span>

                            </div>

                        </div>

                    </section>

                    <div class="rh-actions">

                        <button
                            type="button"
                            id="rh-back-vehicle"
                            class="rh-btn rh-btn-secondary">

                            <i data-lucide="arrow-left"></i>

                            Back

                        </button>

                        <button
                            type="button"
                            id="rh-continue-location"
                            class="rh-btn rh-btn-primary"
                            disabled>

                            Continue to location

                            <i data-lucide="arrow-right"></i>

                        </button>

                    </div>

                </div>

                {{-- ========================================
                     STEP 3: LOCATION & REVIEW
                     ======================================== --}}

                <div data-step-panel="3" hidden>

                    <section class="rh-section">

                        <div class="rh-section-heading">

                            <i data-lucide="map-pin"></i>

                            <h3>Location &amp; Review</h3>

                        </div>

                        <p class="rh-description">

                            Set the location where your vehicle
                            needs assistance.

                        </p>

                        <div class="rh-location-actions">

                            <button
                                type="button"
                                id="rh-detect-location"
                                class="rh-location-btn">

                                <i data-lucide="locate-fixed"></i>

                                <span id="rh-gps-button-text">
                                    Use My Current Location
                                </span>

                            </button>

                            <button
                                type="button"
                                id="rh-reset-location"
                                class="rh-location-btn">

                                <i data-lucide="rotate-ccw"></i>

                                Reset Location

                            </button>

                        </div>

                        {{-- Map --}}

                        <div
                            id="rh-map"
                            aria-label="Select service location">
                        </div>

                        {{-- GPS status --}}

                        <div
                            class="rh-location-message"
                            id="rh-location-message"
                            role="status">

                            <i data-lucide="map-pin"></i>

                            <span id="rh-location-message-text">

                                Use your current location or
                                click the map to place your pin.

                            </span>

                        </div>

                        {{-- GPS coordinate fields --}}

                        <input
                            type="hidden"
                            name="latitude"
                            id="rh-latitude"
                            value="{{ old('latitude') }}">

                        <input
                            type="hidden"
                            name="longitude"
                            id="rh-longitude"
                            value="{{ old('longitude') }}">

                        <div class="rh-coordinate-grid">

                            <div class="rh-coordinate-card">

                                <small>Latitude</small>

                                <strong id="rh-display-latitude">
                                    Not selected
                                </strong>

                            </div>

                            <div class="rh-coordinate-card">

                                <small>Longitude</small>

                                <strong id="rh-display-longitude">
                                    Not selected
                                </strong>

                            </div>

                        </div>

                        {{-- Landmark --}}

                        <div class="rh-field">

                            <label
                                for="rh-landmark"
                                class="rh-field-label">

                                Nearby landmark

                                <span class="rh-optional">
                                    Optional
                                </span>

                            </label>

                            <input
                                type="text"
                                name="landmark"
                                id="rh-landmark"
                                class="rh-input"
                                maxlength="255"
                                value="{{ old('landmark') }}"
                                placeholder="e.g. Near a gasoline station or school">

                            <div class="rh-input-footer">

                                <span>

                                    Help the mechanic identify
                                    your service location.

                                </span>

                            </div>

                        </div>

                        {{-- Request summary --}}

                        <div class="rh-review">

                            <div class="rh-review-heading">

                                <i data-lucide="clipboard-list"></i>

                                <h3>Request Summary</h3>

                            </div>

                            <div class="rh-review-row">

                                <span class="rh-review-label">
                                    Selected vehicle
                                </span>

                                <span
                                    class="rh-review-value"
                                    id="rh-review-vehicle">

                                    Not selected

                                </span>

                            </div>

                            <div class="rh-review-row">

                                <span class="rh-review-label">
                                    Plate number
                                </span>

                                <span
                                    class="rh-review-value"
                                    id="rh-review-plate">

                                    Not specified

                                </span>

                            </div>

                            <div class="rh-review-row">

                                <span class="rh-review-label">
                                    Vehicle category
                                </span>

                                <span
                                    class="rh-review-value"
                                    id="rh-review-category">

                                    Not selected

                                </span>

                            </div>

                            <div class="rh-review-row">

                                <span class="rh-review-label">
                                    Selected services
                                </span>

                                <div
                                    class="rh-review-services"
                                    id="rh-review-services">

                                    No services selected

                                </div>

                            </div>

                            <div class="rh-review-row">

                                <span class="rh-review-label">
                                    Problem Description
                                </span>

                                <span
                                    class="rh-review-value"
                                    id="rh-review-description">

                                    Not specified

                                </span>

                            </div>

                            <div class="rh-review-row">

                                <span class="rh-review-label">
                                    Service location
                                </span>

                                <span
                                    class="rh-review-value"
                                    id="rh-review-location">

                                    Not selected

                                </span>

                            </div>

                            <div class="rh-review-row">

                                <span class="rh-review-label">
                                    Nearby landmark
                                </span>

                                <span
                                    class="rh-review-value"
                                    id="rh-review-landmark">

                                    Not specified

                                </span>

                            </div>

                        </div>

                    </section>

                    <div class="rh-actions">

                        <button
                            type="button"
                            id="rh-back-services"
                            class="rh-btn rh-btn-secondary">

                            <i data-lucide="arrow-left"></i>

                            Back

                        </button>

                        <button
                            type="button"
                            id="rh-submit-request"
                            class="rh-btn rh-btn-primary"
                            disabled>

                            <i data-lucide="send"></i>

                            Submit Request

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- ========================================
         SUBMISSION CONFIRMATION MODAL
         ======================================== --}}

    <dialog
        class="rh-dialog"
        id="rh-confirmation-dialog"
        aria-labelledby="rh-confirmation-title">

        <div class="rh-dialog-content">

            <div class="rh-dialog-icon">

                <i data-lucide="clipboard-check"></i>

            </div>

            <h3 id="rh-confirmation-title">

                Confirm Service Request?

            </h3>

            <p>

                Please review your selected vehicle,
                requested services, and pinned location.

                FixMoto will search for an available,
                qualified mechanic shop after you
                submit your request.

            </p>

            <div class="rh-dialog-actions">

                <button
                    type="button"
                    id="rh-cancel-submit"
                    class="rh-btn rh-btn-secondary">

                    Cancel

                </button>

                <button
                    type="button"
                    id="rh-confirm-submit"
                    class="rh-btn rh-btn-primary">

                    Confirm Request

                </button>

            </div>

        </div>

    </dialog>

</div>

{{-- ========================================
     JAVASCRIPT
     ======================================== --}}

<script>
(() => {

    'use strict';

    const config =
        {{ \Illuminate\Support\Js::from($requestConfig) }};

    let currentStep = 1;

    let map = null;

    let marker = null;

    let accuracyCircle = null;

    let hasValidLocation = false;

    let isSubmitting = false;

    let confirmedSubmission = false;

    const get = id => document.getElementById(id);

    const form = get('roadside-request-form');

    const vehicleRadios = Array.from(
        document.querySelectorAll(
            'input[name="vehicle_id"]'
        )
    );

    const serviceCheckboxes = Array.from(
        document.querySelectorAll(
            'input[name="services[]"]'
        )
    );

    const continueServices = get(
        'rh-continue-services'
    );

    const continueLocation = get(
        'rh-continue-location'
    );

    const submitRequest = get(
        'rh-submit-request'
    );

    const description = get(
        'problem_description'
    );

    const landmark = get(
        'rh-landmark'
    );

    const latitudeInput = get(
        'rh-latitude'
    );

    const longitudeInput = get(
        'rh-longitude'
    );

    const detectLocation = get(
        'rh-detect-location'
    );

    const confirmationDialog = get(
        'rh-confirmation-dialog'
    );

    const cancelSubmit = get(
        'rh-cancel-submit'
    );

    const confirmSubmit = get(
        'rh-confirm-submit'
    );

    /*
    |--------------------------------------------------------------------------
    | SELECTED VEHICLE
    |--------------------------------------------------------------------------
    */

    function selectedVehicle() {

        return vehicleRadios.find(
            input => input.checked
        ) || null;

    }

    /*
    |--------------------------------------------------------------------------
    | SELECTED SERVICES
    |--------------------------------------------------------------------------
    */

    function selectedServices() {

        return serviceCheckboxes.filter(
            input => input.checked && !input.disabled
        );

    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE VEHICLE BUTTON
    |--------------------------------------------------------------------------
    */

    function updateVehicleSelection() {

        const vehicle = selectedVehicle();
        let compatible = [];
        if (vehicle) {
            try { compatible = JSON.parse(vehicle.dataset.compatibleServices || '[]'); }
            catch (_) { compatible = []; }
        }

                // FM_REGISTERED_COMPATIBLE_SERVICES

        compatible = compatible.filter(service =>
            serviceCheckboxes.some(input =>
                input.value === service
            )
        );

        serviceCheckboxes.forEach(input => {

            const allowed = compatible.includes(input.value);
            input.disabled = !allowed;
            if (!allowed) input.checked = false;
            const card = input.closest('.rh-service-option');
            if (card) card.hidden = !allowed;
        });

        const note = get('fm-compatible-service-note');
        if (note) note.textContent = vehicle
            ? `${compatible.length} compatible emergency services offered by verified mechanic shops.`
            : 'Select a vehicle to view compatible emergency services.';

        continueServices.disabled = !vehicle;
        updateServiceSelection();

    }

    vehicleRadios.forEach(input => {

        input.addEventListener(
            'change',
            updateVehicleSelection
        );

    });

    /*
    |--------------------------------------------------------------------------
    | UPDATE SERVICE SELECTION
    |--------------------------------------------------------------------------
    */

    function updateServiceSelection(event) {

        let services = selectedServices();

        const warning = get(
            'rh-service-warning'
        );

        if (services.length > 10) {

            if (event?.target) {

                event.target.checked = false;

            } else {

                services.slice(10).forEach(input => {

                    input.checked = false;

                });

            }

            warning.hidden = false;

        } else {

            warning.hidden = true;

        }

        services = selectedServices();

        get('rh-selected-count').textContent =
            `${services.length} selected`;

        continueLocation.disabled =
            services.length === 0
            || services.length > 10;

        updateReview();

        updateSubmitButton();

    }

    serviceCheckboxes.forEach(input => {

        input.addEventListener(
            'change',
            updateServiceSelection
        );

    });

    /*
    |--------------------------------------------------------------------------
    | CHARACTER COUNTER
    |--------------------------------------------------------------------------
    */

    function updateDescriptionCount() {

        get('rh-description-count').textContent =
            `${description.value.length} / 500`;

        updateReview();

    }

    description.addEventListener(
        'input',
        updateDescriptionCount
    );

    landmark.addEventListener(
        'input',
        updateReview
    );

    /*
    |--------------------------------------------------------------------------
    | VALIDATE LOCATION
    |--------------------------------------------------------------------------
    |
    | These coordinate limits match the existing
    | RiderController validation.
    |
    */

    function validLocation(latitude, longitude) {

        return latitude !== null
            && longitude !== null
            && latitude !== ''
            && longitude !== ''
            && Number.isFinite(Number(latitude))
            && Number.isFinite(Number(longitude))
            && Number(latitude) >= 13.1
            && Number(latitude) <= 13.7
            && Number(longitude) >= 121.1
            && Number(longitude) <= 121.5;

    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE SUBMIT BUTTON
    |--------------------------------------------------------------------------
    */

    function updateSubmitButton() {

        const services = selectedServices();

        submitRequest.disabled =
            !selectedVehicle()
            || services.length === 0
            || services.length > 10
            || !hasValidLocation
            || isSubmitting;

    }

    /*
    |--------------------------------------------------------------------------
    | SHOW FORM STEP
    |--------------------------------------------------------------------------
    */

    function showStep(step, scroll = true) {

        if (step > 1 && !selectedVehicle()) {

            step = 1;

        }

        if (
            step > 2
            && (
                selectedServices().length === 0
                || selectedServices().length > 10
            )
        ) {

            step = 2;

        }

        currentStep = step;

        document.querySelectorAll(
            '[data-step-panel]'
        ).forEach(panel => {

            panel.hidden =
                Number(panel.dataset.stepPanel) !== step;

        });

        document.querySelectorAll(
            '[data-step-indicator]'
        ).forEach(indicator => {

            const number = Number(
                indicator.dataset.stepIndicator
            );

            indicator.classList.toggle(
                'active',
                number === step
            );

            indicator.classList.toggle(
                'completed',
                number < step
            );

            if (number === step) {

                indicator.setAttribute(
                    'aria-current',
                    'step'
                );

            } else {

                indicator.removeAttribute(
                    'aria-current'
                );

            }

            const badge = indicator.querySelector(
                '.rh-step-number'
            );

            badge.textContent =
                number < step ? '✓' : number;

        });

        document.querySelectorAll(
            '[data-step-line]'
        ).forEach(line => {

            line.classList.toggle(
                'completed',
                Number(line.dataset.stepLine) < step
            );

        });

        if (step === 3) {

            initializeMap();

            setTimeout(() => {

                if (map) {

                    map.invalidateSize();

                }

            }, 150);

            updateReview();

        }

        if (scroll) {

            document.querySelector(
                '.rh-card'
            )?.scrollIntoView({

                behavior: 'smooth',

                block: 'start'

            });

        }

        if (window.lucide) {

            window.lucide.createIcons();

        }

    }

    /*
    |--------------------------------------------------------------------------
    | NEXT AND BACK BUTTONS
    |--------------------------------------------------------------------------
    */

    continueServices.addEventListener(
        'click',
        () => {

            if (selectedVehicle()) {

                showStep(2);

            }

        }
    );

    get('rh-back-vehicle').addEventListener(
        'click',
        () => showStep(1)
    );

    continueLocation.addEventListener(
        'click',
        () => {

            const services = selectedServices();

            if (
                services.length > 0
                && services.length <= 10
            ) {

                showStep(3);

            }

        }
    );

    get('rh-back-services').addEventListener(
        'click',
        () => showStep(2)
    );

    /*
    |--------------------------------------------------------------------------
    | LOCATION STATUS MESSAGE
    |--------------------------------------------------------------------------
    */

    function setLocationMessage(message, type = '') {

        const wrapper = get(
            'rh-location-message'
        );

        wrapper.classList.remove(
            'success',
            'error'
        );

        if (type) {

            wrapper.classList.add(type);

        }

        get(
            'rh-location-message-text'
        ).textContent = message;

    }

    /*
    |--------------------------------------------------------------------------
    | MAP MARKER ICON
    |--------------------------------------------------------------------------
    */

    function createLocationIcon() {

        return L.divIcon({

            className: '',

            html:
                '<div class="rh-map-marker">R</div>',

            iconSize: [37, 37],

            iconAnchor: [18, 18],

            popupAnchor: [0, -20]

        });

    }

    /*
    |--------------------------------------------------------------------------
    | SET SELECTED LOCATION
    |--------------------------------------------------------------------------
    */

    function setLocation(
        latitude,
        longitude,
        source = 'manual',
        accuracy = null
    ) {

        latitude = Number(latitude);

        longitude = Number(longitude);

        if (!validLocation(latitude, longitude)) {

            setLocationMessage(

                'This location is outside the configured FixMoto service area. Please select a valid location in Calapan City.',

                'error'

            );

            return false;

        }

        if (accuracyCircle && map) {

            map.removeLayer(accuracyCircle);

            accuracyCircle = null;

        }

        latitudeInput.value =
            latitude.toFixed(7);

        longitudeInput.value =
            longitude.toFixed(7);

        get(
            'rh-display-latitude'
        ).textContent = latitude.toFixed(7);

        get(
            'rh-display-longitude'
        ).textContent = longitude.toFixed(7);

        hasValidLocation = true;

        if (map) {

            if (!marker) {

                marker = L.marker(

                    [latitude, longitude],

                    {

                        draggable: true,

                        icon: createLocationIcon()

                    }

                ).addTo(map);

                marker.bindPopup(
                    'Your service location'
                );

                marker.on('dragend', () => {

                    const previous = [

                        Number(latitudeInput.value),

                        Number(longitudeInput.value)

                    ];

                    const position =
                        marker.getLatLng();

                    const accepted = setLocation(

                        position.lat,

                        position.lng,

                        'manual'

                    );

                    if (!accepted) {

                        marker.setLatLng(previous);

                    }

                });

            } else {

                marker.setLatLng(
                    [latitude, longitude]
                );

            }

            if (
                source === 'gps'
                && Number.isFinite(accuracy)
                && accuracy > 0
            ) {

                accuracyCircle = L.circle(

                    [latitude, longitude],

                    {

                        radius: accuracy,

                        color: '#2563eb',

                        fillColor: '#93c5fd',

                        fillOpacity: 0.15,

                        weight: 1,

                        interactive: false

                    }

                ).addTo(map);

            }

        }

        if (source === 'gps') {

            const accuracyMessage =
                Number.isFinite(accuracy)

                    ? ` GPS accuracy: approximately ${Math.round(accuracy)} meters.`

                    : '';

            setLocationMessage(

                'Current location detected. Verify the pin before submitting your request.'
                + accuracyMessage,

                'success'

            );

        } else {

            setLocationMessage(

                'Service location selected. You can drag the pin to adjust your exact location.',

                'success'

            );

        }

        updateReview();

        updateSubmitButton();

        return true;

    }

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE LEAFLET MAP
    |--------------------------------------------------------------------------
    */

    function initializeMap() {

        if (map) {

            return;

        }

        if (typeof L === 'undefined') {

            get('rh-map').textContent =
                'Unable to load the map. Please refresh the page.';

            setLocationMessage(

                'The map library could not be loaded.',

                'error'

            );

            return;

        }

        map = L.map('rh-map', {

            zoomControl: true,

            scrollWheelZoom: true

        }).setView(

            [

                config.defaultLatitude,

                config.defaultLongitude

            ],

            14

        );

        L.tileLayer(

            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',

            {

                maxZoom: 19,

                attribution:
                    '&copy; OpenStreetMap contributors'

            }

        ).addTo(map);

        /*
         * Allow the rider to manually pin
         * the service location.
         */

        map.on('click', event => {

            setLocation(

                event.latlng.lat,

                event.latlng.lng,

                'manual'

            );

        });

        /*
         * Restore previous coordinates when
         * Laravel validation redirects back.
         */

        if (

            validLocation(

                config.latitude,

                config.longitude

            )

        ) {

            setLocation(

                config.latitude,

                config.longitude,

                'manual'

            );

            map.setView(

                [

                    Number(config.latitude),

                    Number(config.longitude)

                ],

                17

            );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | DETECT CURRENT GPS LOCATION
    |--------------------------------------------------------------------------
    */

    detectLocation.addEventListener(
        'click',
        () => {

            initializeMap();

            if (!navigator.geolocation) {

                setLocationMessage(

                    'Your browser does not support GPS. Please select your location manually on the map.',

                    'error'

                );

                return;

            }

            if (!window.isSecureContext) {

                setLocationMessage(

                    'GPS requires HTTPS or localhost. You can still pin your location manually.',

                    'error'

                );

                return;

            }

            detectLocation.disabled = true;

            get(
                'rh-gps-button-text'
            ).textContent = 'Detecting location...';

            setLocationMessage(

                'Detecting your current GPS location...'

            );

            navigator.geolocation.getCurrentPosition(

                position => {

                    const latitude =
                        position.coords.latitude;

                    const longitude =
                        position.coords.longitude;

                    const accuracy =
                        position.coords.accuracy;

                    const accepted = setLocation(

                        latitude,

                        longitude,

                        'gps',

                        accuracy

                    );

                    if (accepted && map) {

                        map.setView(

                            [latitude, longitude],

                            17

                        );

                    }

                    detectLocation.disabled = false;

                    get(
                        'rh-gps-button-text'
                    ).textContent =
                        'Use My Current Location';

                },

                error => {

                    let message =
                        'Unable to detect your GPS location. Please select your location manually.';

                    if (error.code === 1) {

                        message =
                            'Location permission was denied. Allow location access or pin your location manually.';

                    } else if (error.code === 2) {

                        message =
                            'Your current location is unavailable. Please try again or pin your location manually.';

                    } else if (error.code === 3) {

                        message =
                            'Location detection timed out. Please try again.';

                    }

                    setLocationMessage(

                        message,

                        'error'

                    );

                    detectLocation.disabled = false;

                    get(
                        'rh-gps-button-text'
                    ).textContent =
                        'Use My Current Location';

                },

                {

                    enableHighAccuracy: true,

                    timeout: 20000,

                    maximumAge: 0

                }

            );

        }
    );

    /*
    |--------------------------------------------------------------------------
    | RESET LOCATION
    |--------------------------------------------------------------------------
    */

    get('rh-reset-location').addEventListener(
        'click',
        () => {

            latitudeInput.value = '';

            longitudeInput.value = '';

            hasValidLocation = false;

            config.latitude = null;

            config.longitude = null;

            get(
                'rh-display-latitude'
            ).textContent = 'Not selected';

            get(
                'rh-display-longitude'
            ).textContent = 'Not selected';

            if (marker && map) {

                map.removeLayer(marker);

                marker = null;

            }

            if (accuracyCircle && map) {

                map.removeLayer(accuracyCircle);

                accuracyCircle = null;

            }

            if (map) {

                map.setView(

                    [

                        config.defaultLatitude,

                        config.defaultLongitude

                    ],

                    14

                );

            }

            setLocationMessage(

                'Location cleared. Click the map or use your current location to place a new pin.'

            );

            updateReview();

            updateSubmitButton();

        }
    );

    /*
    |--------------------------------------------------------------------------
    | UPDATE REQUEST REVIEW
    |--------------------------------------------------------------------------
    */

    function updateReview() {

        const vehicle = selectedVehicle();

        const services = selectedServices();

        get(
            'rh-review-vehicle'
        ).textContent = vehicle

            ? vehicle.dataset.vehicleName

            : 'Not selected';

        get(
            'rh-review-plate'
        ).textContent = vehicle

            ? vehicle.dataset.vehiclePlate

            : 'Not specified';

        get(
            'rh-review-category'
        ).textContent = vehicle

            ? vehicle.dataset.vehicleCategory

            : 'Not selected';

        /*
         * Use textContent when displaying user
         * or database values.
         */

        const serviceContainer = get(
            'rh-review-services'
        );

        serviceContainer.replaceChildren();

        if (services.length === 0) {

            serviceContainer.textContent =
                'No services selected';

        } else {

            services.forEach(input => {

                const tag = document.createElement(
                    'span'
                );

                tag.className = 'rh-review-tag';

                tag.textContent =
                    input.dataset.serviceLabel;

                serviceContainer.appendChild(tag);

            });

        }

        get(
            'rh-review-description'
        ).textContent =

            description.value.trim()

            || 'Not specified';

        get(
            'rh-review-landmark'
        ).textContent =

            landmark.value.trim()

            || 'Not specified';

        get(
            'rh-review-location'
        ).textContent = hasValidLocation

            ? `${latitudeInput.value}, ${longitudeInput.value}`

            : 'Not selected';

    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE REQUEST BEFORE SUBMISSION
    |--------------------------------------------------------------------------
    */

    function validateRequest() {

        if (!selectedVehicle()) {

            showStep(1);

            return false;

        }

        const services = selectedServices();

        if (
            services.length === 0
            || services.length > 10
        ) {

            showStep(2);

            return false;

        }

        if (
            !hasValidLocation
            || !validLocation(
                latitudeInput.value,
                longitudeInput.value
            )
        ) {

            showStep(3);

            setLocationMessage(

                'Please select a valid service location before submitting your request.',

                'error'

            );

            return false;

        }

        if (description.value.length > 500) {

            showStep(2);

            return false;

        }

        if (landmark.value.length > 255) {

            showStep(3);

            return false;

        }

        return true;

    }

    /*
    |--------------------------------------------------------------------------
    | OPEN CONFIRMATION MODAL
    |--------------------------------------------------------------------------
    */

    submitRequest.addEventListener(
        'click',
        () => {

            if (
                isSubmitting
                || !validateRequest()
            ) {

                return;

            }

            updateReview();

            if (
                confirmationDialog
                && !confirmationDialog.open
            ) {

                confirmationDialog.showModal();

            }

        }
    );

    /*
    |--------------------------------------------------------------------------
    | CLOSE CONFIRMATION MODAL
    |--------------------------------------------------------------------------
    */

    cancelSubmit.addEventListener(
        'click',
        () => {

            if (!isSubmitting) {

                confirmationDialog.close();

            }

        }
    );

    confirmationDialog.addEventListener(
        'cancel',
        event => {

            if (isSubmitting) {

                event.preventDefault();

            }

        }
    );

    confirmationDialog.addEventListener(
        'click',
        event => {

            if (
                event.target === confirmationDialog
                && !isSubmitting
            ) {

                confirmationDialog.close();

            }

        }
    );

    /*
    |--------------------------------------------------------------------------
    | CONFIRM AND SUBMIT REQUEST
    |--------------------------------------------------------------------------
    */

    confirmSubmit.addEventListener(
        'click',
        () => {

            if (
                isSubmitting
                || !validateRequest()
            ) {

                return;

            }

            confirmedSubmission = true;

            form.requestSubmit();

        }
    );

    /*
    |--------------------------------------------------------------------------
    | PREVENT DUPLICATE REQUESTS
    |--------------------------------------------------------------------------
    */

    form.addEventListener(
        'submit',
        event => {

            if (isSubmitting) {

                event.preventDefault();

                return;

            }

            if (!validateRequest()) {

                event.preventDefault();

                confirmedSubmission = false;

                return;

            }

            if (!confirmedSubmission) {

                event.preventDefault();

                showStep(3);

                if (!confirmationDialog.open) {

                    confirmationDialog.showModal();

                }

                return;

            }

            isSubmitting = true;

            submitRequest.disabled = true;

            confirmSubmit.disabled = true;

            cancelSubmit.disabled = true;

            confirmSubmit.textContent =
                'Submitting...';

            submitRequest.textContent =
                'Submitting Request...';

        }
    );

    /*
    |--------------------------------------------------------------------------
    | RESTORE BUTTONS AFTER BROWSER BACK
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        'pageshow',
        event => {

            if (!event.persisted) {

                return;

            }

            isSubmitting = false;

            confirmedSubmission = false;

            confirmSubmit.disabled = false;

            cancelSubmit.disabled = false;

            confirmSubmit.textContent =
                'Confirm Request';

            submitRequest.innerHTML =
                '<i data-lucide="send"></i> Submit Request';

            if (confirmationDialog.open) {

                confirmationDialog.close();

            }

            updateSubmitButton();

            if (window.lucide) {

                window.lucide.createIcons();

            }

            map?.invalidateSize();

        }
    );

    /*
    |--------------------------------------------------------------------------
    | INITIALIZE REQUEST PAGE
    |--------------------------------------------------------------------------
    */

    function initializePage() {

        updateVehicleSelection();

        updateServiceSelection();

        updateDescriptionCount();

        updateReview();

        /*
         * Restore the appropriate step after
         * a Laravel validation redirect.
         */

        if (

            selectedVehicle()

            && selectedServices().length > 0

        ) {

            showStep(3, false);

        } else if (

            selectedVehicle()

        ) {

            showStep(2, false);

        } else {

            showStep(1, false);

        }

        if (window.lucide) {

            window.lucide.createIcons();

        }

    }

    if (document.readyState === 'complete') {

        initializePage();

    } else {

        window.addEventListener(

            'load',

            initializePage,

            { once: true }

        );

    }

})();
</script>







@endsection