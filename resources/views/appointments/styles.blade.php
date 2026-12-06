
<style>

    /* ========================================
       FIXMOTO APPOINTMENT BASE STYLES
    ======================================== */

    .apt-page {

        --apt-primary: #c90000;
        --apt-primary-dark: #a90000;
        --apt-green: #15803d;
        --apt-text: #171717;
        --apt-muted: #6b7280;
        --apt-border: #e5e7eb;

        width: 100%;
        max-width: 1300px;
        min-width: 0;
        padding: 26px;
        margin: 0 auto;
        color: var(--apt-text);

    }

    .apt-page,
    .apt-page * {
        box-sizing: border-box;
    }

    .apt-page [hidden] {
        display: none !important;
    }

    .apt-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .apt-head small {
        color: var(--apt-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .apt-head h1 {
        font-size: 28px;
        font-weight: 800;
        margin: 7px 0;
    }

    .apt-page p {
        color: var(--apt-muted);
        font-size: 14px;
        line-height: 1.6;
    }

    /* ========================================
       PAGE HEADER
    ======================================== */

    .booking-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 24px;
    }

    .booking-heading {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .booking-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        flex: 0 0 58px;
        border-radius: 14px;
        background: #fce8e8;
        color: var(--apt-primary);
    }

    .booking-heading-icon svg {
        width: 28px;
        height: 28px;
    }

    .booking-kicker {
        display: block;
        margin-bottom: 6px;
        color: var(--apt-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .booking-heading h1 {
        font-size: 28px;
        line-height: 1.3;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .booking-heading p {
        margin: 0;
        font-size: 13px;
        color: var(--apt-muted);
    }

    /* ========================================
       SELECTED SHOP CARD
    ======================================== */

    .booking-selected-shop {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px;
        margin-bottom: 20px;
        background: #ffffff;
        border: 1px solid var(--apt-border);
        border-radius: 15px;
    }

    .booking-shop-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 54px;
        height: 54px;
        flex: 0 0 54px;
        border-radius: 13px;
        background: #fce8e8;
        color: var(--apt-primary);
    }

    .booking-shop-icon svg {
        width: 27px;
        height: 27px;
    }

    .booking-shop-info {
        flex: 1;
        min-width: 0;
    }

    .booking-shop-info > small {
        display: block;
        color: var(--apt-muted);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .booking-shop-info h2 {
        color: var(--apt-text);
        font-size: 20px;
        font-weight: 800;
        margin: 0 0 6px;
        overflow-wrap: anywhere;
    }

    .booking-shop-address {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        font-size: 12px;
        color: var(--apt-muted);
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .booking-shop-address svg {
        flex-shrink: 0;
        width: 15px;
        height: 15px;
        margin-top: 2px;
    }

    .booking-shop-status {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
    }

    .booking-verified {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        color: #15803d;
        font-weight: 700;
        white-space: nowrap;
    }

    .booking-verified svg {
        width: 15px;
        height: 15px;
    }

    .booking-online-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 25px;
        font-size: 11px;
        font-weight: 700;
    }

    .booking-online-status::before {
        content: '';
        width: 7px;
        height: 7px;
        flex: 0 0 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .booking-online-status.online {
        background: #dcfce7;
        color: #15803d;
    }

    .booking-online-status.offline {
        background: #f3f4f6;
        color: #6b7280;
    }

    /* ========================================
       GENERAL APPOINTMENT CARDS
    ======================================== */

    .apt-card {
        min-width: 0;
        padding: 24px;
        margin-bottom: 20px;
        background: #ffffff;
        border: 1px solid var(--apt-border);
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,.025);
    }

    .apt-card h2 {
        font-size: 19px;
        font-weight: 750;
        margin: 0 0 14px;
    }

    .booking-section-header {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 22px;
    }

    .booking-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        border-radius: 11px;
        background: #fce8e8;
        color: var(--apt-primary);
    }

    .booking-section-icon svg {
        width: 22px;
        height: 22px;
    }

    .booking-section-header h2 {
        margin: 0 0 4px;
        font-size: 18px;
        line-height: 1.4;
        font-weight: 750;
    }

    .booking-section-header p {
        margin: 0;
        color: var(--apt-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .booking-section-title {
        flex: 1;
        min-width: 0;
    }

    /* ========================================
       FORM INPUTS
    ======================================== */

    .apt-page label {
        display: block;
        margin: 8px 0;
        color: #262626;
        font-size: 13px;
        font-weight: 650;
    }

    .apt-page input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
    .apt-page select,
    .apt-page textarea {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 46px;
        padding: 11px 14px;
        background: #ffffff;
        color: var(--apt-text);
        border: 1px solid #d1d5db;
        border-radius: 9px;
        font-size: 14px;
        font-family: inherit;
        box-sizing: border-box;
        transition: border-color .2s, box-shadow .2s;
    }

    .apt-page textarea {
        min-height: 110px;
        resize: vertical;
    }

    .apt-page input:focus,
    .apt-page select:focus,
    .apt-page textarea:focus {
        outline: none;
        border-color: var(--apt-primary);
        box-shadow: 0 0 0 3px rgba(201,0,0,.08);
    }

    .apt-page select:disabled,
    .apt-page input:disabled {
        background: #f5f5f5;
        color: #737373;
        cursor: not-allowed;
    }

    .booking-field {
        margin-bottom: 18px;
        min-width: 0;
    }

    .booking-field label {
        margin: 0 0 9px;
        font-size: 13px;
        font-weight: 700;
    }

    .booking-required {
        color: var(--apt-primary);
    }

    .booking-field-description {
        margin: 0 0 12px;
        font-size: 12px !important;
    }

    /* ========================================
       VEHICLE SELECTION
    ======================================== */

    .booking-vehicle-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .apt-page label.booking-vehicle-card {
        position: relative;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 12px;
        padding: 15px !important;
        margin: 0 !important;
        min-height: 80px;
        background: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        cursor: pointer;
        transition: .2s ease;
    }

    .booking-vehicle-card:hover {
        background: #fffafa;
        border-color: #d7a5a5;
    }

    .booking-vehicle-card:has(input:checked) {
        background: #fff1f1 !important;
        border-color: var(--apt-primary) !important;
        box-shadow: 0 0 0 1px var(--apt-primary);
    }

    .booking-vehicle-card input[type="radio"] {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        min-width: 1px !important;
        padding: 0 !important;
        margin: 0 !important;
        opacity: 0;
    }

    .booking-vehicle-card:has(input:focus-visible) {
        outline: 2px solid var(--apt-primary);
        outline-offset: 3px;
    }

    .booking-vehicle-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        background: #f3f4f6;
        color: #525252;
        border-radius: 10px;
    }

    .booking-vehicle-icon svg {
        width: 22px;
        height: 22px;
    }

    .booking-vehicle-card:has(input:checked)
    .booking-vehicle-icon {
        background: #fee2e2;
        color: var(--apt-primary);
    }

    .booking-vehicle-details {
        flex: 1;
        min-width: 0;
    }

    .booking-vehicle-details strong {
        display: block;
        color: var(--apt-text);
        font-size: 14px;
        font-weight: 750;
        margin-bottom: 5px;
        overflow-wrap: anywhere;
    }

    .booking-vehicle-details small {
        display: block;
        font-size: 12px;
        color: var(--apt-muted);
        font-weight: 500;
    }

    .booking-radio-indicator {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 20px !important;
        height: 20px !important;
        min-width: 20px !important;
        flex: 0 0 20px !important;
        padding: 0 !important;
        margin: 0 !important;
        border: 1px solid #b5b5b5;
        background: #ffffff;
        border-radius: 50%;
    }

    .booking-vehicle-card:has(input:checked)
    .booking-radio-indicator {
        border: 2px solid var(--apt-primary);
    }

    .booking-vehicle-card:has(input:checked)
    .booking-radio-indicator::after {
        content: '';
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--apt-primary);
    }

    /* ========================================
       SERVICE SELECTION COUNTER
    ======================================== */

    .booking-selected-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        padding: 7px 11px;
        background: #fff1f1;
        border: 1px solid #fecaca;
        color: var(--apt-primary);
        border-radius: 8px;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .booking-service-information {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 12px 14px;
        margin-bottom: 16px;
        background: #f8f9fa;
        border: 1px solid #eeeeee;
        border-radius: 9px;
        color: #60646c;
        font-size: 12px;
        line-height: 1.6;
    }

    .booking-service-information svg {
        width: 17px;
        height: 17px;
        flex: 0 0 17px;
        margin-top: 1px;
    }

    /* ========================================
       SERVICE CARDS
    ======================================== */

    .booking-service-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .apt-page label.booking-service-card {
        position: relative;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 12px !important;
        width: 100%;
        min-width: 0;
        min-height: 72px;
        margin: 0 !important;
        padding: 13px !important;
        border: 1px solid #e0e0e0;
        border-radius: 11px;
        background: #ffffff;
        cursor: pointer;
        transition: .2s ease;
    }

    .booking-service-card:hover {
        background: #fffafa !important;
        border-color: #d7a5a5 !important;
    }

    .booking-service-card:has(input:checked) {
        background: #fff1f1 !important;
        border-color: var(--apt-primary) !important;
        box-shadow: 0 0 0 1px var(--apt-primary);
    }

    .apt-service-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        background: #f3f4f6;
        color: #525252;
        border-radius: 10px;
    }

    .apt-service-icon svg {
        width: 21px;
        height: 21px;
    }

    .booking-service-card:has(input:checked)
    .apt-service-icon {
        background: #fee2e2;
        color: var(--apt-primary);
    }

    .apt-page .booking-service-name {
        display: block !important;
        flex: 1 !important;
        width: auto !important;
        min-width: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        text-align: left !important;
        font-size: 14px;
        font-weight: 650;
        line-height: 1.5;
        color: var(--apt-text);
        overflow-wrap: anywhere;
    }

    /* FIX CHECKBOX SIZE AND ALIGNMENT */

    .apt-page
    .booking-service-card
    input[type="checkbox"] {
        display: block !important;
        position: static !important;
        appearance: auto !important;
        -webkit-appearance: checkbox !important;
        width: 19px !important;
        height: 19px !important;
        min-width: 19px !important;
        max-width: 19px !important;
        min-height: 19px !important;
        max-height: 19px !important;
        flex: 0 0 19px !important;
        margin: 0 0 0 auto !important;
        padding: 0 !important;
        opacity: 1 !important;
        transform: none !important;
        accent-color: var(--apt-primary);
        cursor: pointer;
    }

    .booking-service-card:has(input:focus-visible) {
        outline: 2px solid var(--apt-primary);
        outline-offset: 3px;
    }

    /* ========================================
       SELECTED SERVICE TAGS
    ======================================== */

    .booking-selected-services {
        padding: 15px;
        margin-top: 20px;
        background: #f8f9fa;
        border: 1px solid #eeeeee;
        border-radius: 11px;
    }

    .booking-selected-services > strong {
        display: block;
        margin-bottom: 11px;
        color: #404040;
        font-size: 13px;
        font-weight: 750;
    }

    .booking-service-tags {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .booking-service-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border: 1px solid #fecaca;
        border-radius: 7px;
        background: #ffffff;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .booking-service-tag:hover {
        background: #fee2e2;
    }

    .booking-inline-error {
        margin-top: 10px;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 600;
    }

    /* ========================================
       APPOINTMENT SCHEDULE
    ======================================== */

    .booking-schedule-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 14px;
        align-items: end;
    }

    .booking-check-field .apt-btn {
        min-height: 46px;
    }

    .booking-availability-message {
        margin-bottom: 18px;
        padding: 12px 14px;
        border-radius: 9px;
        border: 1px solid #e5e7eb;
        background: #f8f9fa;
        color: #60646c;
        font-size: 13px;
        line-height: 1.6;
    }

    .booking-availability-message.success {
        background: #f0fdf4;
        color: #166534;
        border-color: #bbf7d0;
    }

    .booking-availability-message.error {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #fecaca;
    }

    .booking-availability-message.loading {
        background: #f3f4f6;
        color: #525252;
    }

    .booking-address-preview {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        margin-top: 10px;
        color: var(--apt-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .booking-address-preview svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* ========================================
       AVAILABLE TIME SLOT BUTTONS
    ======================================== */

    .booking-time-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .booking-time-btn {
        min-height: 45px;
        padding: 10px 12px;
        background: #ffffff;
        border: 1px solid #d9d9d9;
        border-radius: 9px;
        color: #404040;
        font-size: 13px;
        font-weight: 650;
        cursor: pointer;
        transition: .2s ease;
    }

    .booking-time-btn:hover {
        border-color: var(--apt-primary);
        color: var(--apt-primary);
        background: #fffafa;
    }

    .booking-time-btn.active {
        border-color: var(--apt-primary);
        background: #fff1f1;
        color: var(--apt-primary);
        box-shadow: 0 0 0 1px var(--apt-primary);
    }

    .booking-time-placeholder {
        grid-column: 1 / -1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 85px;
        padding: 18px;
        background: #fafafa;
        border: 1px dashed #d4d4d4;
        border-radius: 10px;
        color: #737373;
        font-size: 13px;
        text-align: center;
    }

    .booking-time-placeholder svg {
        width: 18px;
        height: 18px;
    }

    /* ========================================
       NOTES CHARACTER COUNTER
    ======================================== */

    .booking-character-count {
        margin-top: 7px;
        text-align: right;
        color: var(--apt-muted);
        font-size: 11px;
    }

    /* ========================================
       APPOINTMENT REVIEW
    ======================================== */

    .booking-review-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 20px;
    }

    .booking-review-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        min-width: 0;
        padding: 14px;
        background: #f8f9fa;
        border: 1px solid #eeeeee;
        border-radius: 10px;
    }

    .booking-review-item > svg {
        width: 19px;
        height: 19px;
        flex: 0 0 19px;
        color: #737373;
        margin-top: 2px;
    }

    .booking-review-item > div {
        min-width: 0;
    }

    .booking-review-item small {
        display: block;
        color: var(--apt-muted);
        font-size: 12px;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .booking-review-item strong {
        display: block;
        color: var(--apt-text);
        font-size: 13px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .booking-review-full {
        grid-column: 1 / -1;
    }

    .booking-reminder {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px;
        background: #fff8ed;
        border: 1px solid #fcd9a5;
        border-radius: 11px;
        color: #92400e;
    }

    .booking-reminder > svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .booking-reminder strong {
        font-size: 13px;
        font-weight: 750;
    }

    .booking-reminder p {
        margin: 5px 0 0;
        color: #92400e;
        font-size: 12px;
        line-height: 1.6;
    }

    /* ========================================
       BUTTONS
    ======================================== */

    .apt-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 17px;
        background: var(--apt-primary);
        color: #ffffff !important;
        border: 1px solid var(--apt-primary);
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.4;
        text-decoration: none !important;
        cursor: pointer;
        transition: .2s ease;
    }

    .apt-btn svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .apt-btn:hover {
        background: var(--apt-primary-dark);
        border-color: var(--apt-primary-dark);
    }

    .apt-btn.secondary {
        background: #ffffff;
        border-color: #d4d4d4;
        color: #404040 !important;
    }

    .apt-btn.secondary:hover {
        background: #f5f5f5;
        border-color: #bdbdbd;
    }

    .apt-btn.green {
        background: #15803d;
        border-color: #15803d;
    }

    .apt-btn.green:hover {
        background: #166534;
        border-color: #166534;
    }

    .apt-btn:disabled {
        background: #e5e7eb !important;
        border-color: #e5e7eb !important;
        color: #737373 !important;
        cursor: not-allowed;
        opacity: 1;
    }

    .booking-form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 20px;
        margin-top: 20px;
        border-top: 1px solid #eeeeee;
    }

    /* ========================================
       ERROR AND EMPTY STATES
    ======================================== */

    .apt-error {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 15px;
        margin-bottom: 20px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 10px;
        font-size: 13px;
    }

    .apt-error svg {
        width: 19px;
        height: 19px;
        flex-shrink: 0;
    }

    .apt-error ul {
        margin: 8px 0 0;
        padding-left: 18px;
    }

    .apt-error li {
        margin: 4px 0;
    }

    .booking-empty {
        grid-column: 1 / -1;
        padding: 30px 18px;
        border: 1px dashed #d4d4d4;
        border-radius: 11px;
        background: #fafafa;
        text-align: center;
    }

    .booking-empty > svg {
        width: 35px;
        height: 35px;
        color: #a3a3a3;
        margin-bottom: 10px;
    }

    .booking-empty h3 {
        font-size: 16px;
        font-weight: 750;
        margin: 0 0 7px;
    }

    .booking-empty p {
        margin: 0 0 15px;
        font-size: 13px;
    }

    /* ========================================
       SHARED MECHANIC AND ADMIN STYLES
    ======================================== */

    .apt-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .apt-page label.apt-choice {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 10px;
        min-width: 0;
        padding: 12px !important;
        margin: 0 !important;
        border: 1px solid #dddddd;
        border-radius: 10px;
        background: #ffffff;
        cursor: pointer;
    }

    .apt-page
    .apt-choice
    input[type="checkbox"] {
        position: static !important;
        appearance: auto !important;
        width: 18px !important;
        height: 18px !important;
        min-width: 18px !important;
        max-width: 18px !important;
        flex: 0 0 18px !important;
        padding: 0 !important;
        margin: 0 !important;
        accent-color: var(--apt-primary);
    }

    .apt-page .apt-choice > span {
        flex: 1;
        width: auto !important;
        min-width: 0;
        text-align: left !important;
        overflow-wrap: anywhere;
    }

    .apt-choice:has(input:checked) {
        background: #fff1f1 !important;
        border-color: var(--apt-primary) !important;
    }

    .apt-meta {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin: 16px 0;
    }

    .apt-meta small {
        display: block;
        margin-bottom: 5px;
        font-size: 12px;
        color: var(--apt-muted);
    }

    .apt-meta strong {
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .apt-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 20px;
        background: #f3f4f6;
        color: #525252;
        font-size: 12px;
        font-weight: 700;
    }

    .apt-status.pending,
    .apt-status.awaiting_completion {
        background: #fef3c7;
        color: #92400e;
    }

    .apt-status.confirmed,
    .apt-status.completed {
        background: #dcfce7;
        color: #166534;
    }

    .apt-status.checked_in {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .apt-status.repairing {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .apt-status.declined,
    .apt-status.cancelled,
    .apt-status.no_show {
        background: #fee2e2;
        color: #b91c1c;
    }

    .apt-actions {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 15px;
        border-top: 1px solid #eeeeee;
    }

    .apt-actions form {
        flex: 1;
        min-width: 180px;
    }

    .apt-actions button {
        margin-top: 8px;
    }

    .apt-filter {
        display: grid;
        grid-template-columns: 2fr 1fr auto auto;
        gap: 12px;
        align-items: end;
    }

    /* ========================================
       ACCESSIBILITY
    ======================================== */

    .apt-page button:focus-visible,
    .apt-page a:focus-visible {
        outline: 2px solid var(--apt-primary);
        outline-offset: 3px;
    }

    /* ========================================
       TABLET RESPONSIVENESS
    ======================================== */

    @@media (max-width: 1000px) {

        .apt-page {
            padding: 20px;
        }

        .booking-service-name {
            font-size: 13px !important;
        }

        .booking-time-grid {
            grid-template-columns:
                repeat(3, minmax(0, 1fr));
        }

    }

    /* ========================================
       MOBILE RESPONSIVENESS
    ======================================== */

    @@media (max-width: 768px) {

        .apt-page {
            padding: 15px;
        }

        .apt-card {
            padding: 17px;
            margin-bottom: 15px;
        }

        .booking-header {
            align-items: stretch;
        }

        .booking-heading h1 {
            font-size: 24px;
        }

        .booking-heading-icon {
            width: 45px;
            height: 45px;
            flex-basis: 45px;
        }

        .booking-heading-icon svg {
            width: 23px;
            height: 23px;
        }

        .booking-vehicle-grid,
        .booking-service-grid,
        .booking-review-grid,
        .apt-grid,
        .apt-meta,
        .apt-filter {
            grid-template-columns: minmax(0, 1fr);
        }

        .booking-schedule-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 0;
        }

        .booking-check-field .apt-btn {
            width: 100%;
        }

        .booking-section-header h2 {
            font-size: 16px;
        }

        .booking-section-header {
            margin-bottom: 17px;
        }

        .booking-section-icon {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
        }

        .booking-section-icon svg {
            width: 19px;
            height: 19px;
        }

        .booking-service-card {
            min-height: 65px !important;
        }

        .booking-review-full {
            grid-column: auto;
        }

        .apt-actions form {
            flex-basis: 100%;
        }

    }

    @@media (max-width: 480px) {

        .apt-page {
            padding: 12px;
        }

        .booking-heading {
            gap: 10px;
        }

        .booking-heading h1 {
            font-size: 21px;
        }

        .booking-kicker {
            font-size: 9px;
            letter-spacing: .5px;
        }

        .booking-selected-shop {
            flex-wrap: wrap;
            padding: 15px;
        }

        .booking-shop-status {
            width: 100%;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }

        .booking-shop-info h2 {
            font-size: 17px;
        }

        .booking-section-header {
            flex-wrap: wrap;
        }

        .booking-selected-count {
            font-size: 11px;
            padding: 6px 8px;
        }

        .booking-time-grid {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

        .booking-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .booking-form-actions .apt-btn {
            width: 100%;
        }

        .apt-service-icon {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
        }

        .apt-service-icon svg {
            width: 19px;
            height: 19px;
        }

    }

    /* ========================================
       REDUCED MOTION
    ======================================== */

    @@media (prefers-reduced-motion: reduce) {

        .apt-page * {
            transition: none !important;
        }

    }

    /* ========================================
       PRINT STYLES
    ======================================== */

    @@media print {

        .apt-no-print,
        .booking-form-actions {
            display: none !important;
        }

        .apt-page {
            padding: 0;
        }

        .apt-card {
            break-inside: avoid;
            box-shadow: none;
        }

    }

</style>
