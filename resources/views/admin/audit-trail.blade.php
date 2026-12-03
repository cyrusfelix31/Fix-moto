
@extends('admin.layouts.app')

@section('title', 'Audit Logs')
@section('page_title', 'Audit Logs')

@section('content')

<style>
    /* ==========================================
       FIXMOTO AUDIT LOGS
    ========================================== */

    .fm-audit {
        --fm-red: #dc0000;
        --fm-red-hover: #b90000;
        --fm-text: #17191f;
        --fm-muted: #6b7280;
        --fm-border: #e2e5ea;
        --fm-white: #ffffff;

        width: 100%;
        min-width: 0;
        container-type: inline-size;
        color: var(--fm-text);
    }

    .fm-audit * {
        box-sizing: border-box;
    }

    .fm-audit input,
    .fm-audit select,
    .fm-audit button {
        font-family: inherit;
    }

    /* ==========================================
       PAGE HEADER
    ========================================== */

    .fm-audit-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .fm-audit-heading h1 {
        margin: 0 0 7px;
        color: var(--fm-text);
        font-size: 30px;
        font-weight: 750;
        line-height: 1.2;
        letter-spacing: -0.8px;
    }

    .fm-breadcrumb {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 10px;
        color: var(--fm-muted);
        font-size: 12px;
    }

    .fm-breadcrumb a {
        color: var(--fm-muted);
        text-decoration: none;
    }

    .fm-breadcrumb a:hover {
        color: var(--fm-red);
    }

    .fm-breadcrumb svg {
        width: 13px;
        height: 13px;
    }

    .fm-breadcrumb span {
        color: #374151;
        font-weight: 600;
    }

    .fm-audit-description {
        margin: 0;
        color: var(--fm-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .fm-current-date {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 11px 14px;
        border: 1px solid var(--fm-border);
        border-radius: 8px;
        background: #f8f9fb;
        color: #4b5563;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .fm-current-date svg {
        width: 16px;
        height: 16px;
    }

    /* ==========================================
       GENERAL CARD
    ========================================== */

    .fm-audit-card {
        width: 100%;
        min-width: 0;
        margin-bottom: 22px;
        background: #ffffff;
        border: 1px solid var(--fm-border);
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.025);
    }

    /* ==========================================
       FILTER CARD
    ========================================== */

    .fm-filter-card {
        padding: 20px;
    }

    .fm-filter-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding-bottom: 17px;
        margin-bottom: 18px;
        border-bottom: 1px solid #edf0f3;
    }

    .fm-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .fm-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 9px;
        background: #fff0f0;
        color: var(--fm-red);
    }

    .fm-section-icon svg {
        width: 20px;
        height: 20px;
        stroke-width: 1.9;
    }

    .fm-section-heading h2 {
        margin: 0;
        color: var(--fm-text);
        font-size: 17px;
        font-weight: 700;
        letter-spacing: -0.25px;
    }

    .fm-section-heading p {
        margin: 5px 0 0;
        color: var(--fm-muted);
        font-size: 12px;
    }

    /* ==========================================
       BUTTONS
    ========================================== */

    .fm-filter-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .fm-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 0 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: 0.15s ease;
    }

    .fm-button svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    .fm-button-reset {
        color: #374151;
        background: #ffffff;
        border: 1px solid #dfe3e8;
    }

    .fm-button-reset:hover {
        background: #f5f6f8;
        border-color: #c7cbd2;
        color: #111827;
        text-decoration: none;
    }

    .fm-button-apply {
        color: #ffffff;
        background: var(--fm-red);
        border: 1px solid var(--fm-red);
    }

    .fm-button-apply:hover {
        background: var(--fm-red-hover);
        border-color: var(--fm-red-hover);
    }

    /* ==========================================
       FILTER FIELDS
    ========================================== */

    .fm-filter-grid {
        display: grid;
        grid-template-columns:
            minmax(190px, 1.2fr)
            minmax(115px, 0.75fr)
            minmax(145px, 1fr)
            minmax(270px, 1.4fr);
        align-items: end;
        gap: 15px;
    }

    .fm-filter-field {
        min-width: 0;
    }

    .fm-field-label {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: #374151;
        font-size: 12px;
        font-weight: 650;
    }

    .fm-field-label svg {
        width: 15px;
        height: 15px;
    }

    .fm-input,
    .fm-select {
        width: 100%;
        min-width: 0;
        height: 42px;
        padding: 0 12px;
        border: 1px solid #dfe3e8;
        border-radius: 8px;
        background-color: #ffffff;
        color: #374151;
        font-size: 12px;
        outline: none;
        transition: 0.15s ease;
    }

    .fm-input::placeholder {
        color: #9298a1;
    }

    .fm-input:hover,
    .fm-select:hover {
        border-color: #bfc5ce;
    }

    .fm-input:focus,
    .fm-select:focus {
        border-color: var(--fm-red);
        box-shadow: 0 0 0 3px rgba(220, 0, 0, 0.06);
    }

    /* Search */

    .fm-search-wrapper {
        position: relative;
        width: 100%;
    }

    .fm-search-wrapper > svg,
    .fm-search-wrapper > i {
        position: absolute;
        top: 50%;
        left: 12px;
        width: 17px;
        height: 17px;
        transform: translateY(-50%);
        color: #8b919b;
        pointer-events: none;
    }

    .fm-search-wrapper .fm-input {
        padding-left: 38px;
    }

    /* Dropdown */

    .fm-select {
        appearance: none;
        cursor: pointer;
        padding-right: 30px;

        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' stroke='%236b7280' stroke-width='1.7'%3E%3Cpath d='m4 6 4 4 4-4'/%3E%3C/svg%3E");

        background-repeat: no-repeat;
        background-position: right 10px center;
    }

    /* ==========================================
       DATE RANGE
    ========================================== */

    .fm-date-range {
        display: flex;
        align-items: center;
        gap: 5px;
        width: 100%;
        min-height: 42px;
        padding: 0 7px;
        border: 1px solid #dfe3e8;
        border-radius: 8px;
        background: #ffffff;
    }

    .fm-date-range:hover {
        border-color: #bfc5ce;
    }

    .fm-date-range:focus-within {
        border-color: var(--fm-red);
        box-shadow: 0 0 0 3px rgba(220, 0, 0, 0.06);
    }

    .fm-date-range input {
        flex: 1;
        width: 100%;
        min-width: 0;
        height: 40px;
        padding: 0 3px;
        border: none;
        background: transparent;
        color: #374151;
        font-size: 12px;
        outline: none;
    }

    .fm-date-range input::-webkit-calendar-picker-indicator {
        cursor: pointer;
        opacity: 0.7;
    }

    .fm-date-separator {
        color: #9ca3af;
        font-size: 12px;
        flex-shrink: 0;
    }

    .fm-sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    /* ==========================================
       ACTIVE FILTERS
    ========================================== */

    .fm-active-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        padding-top: 15px;
        margin-top: 17px;
        border-top: 1px solid #edf0f3;
    }

    .fm-active-label {
        color: #6b7280;
        font-size: 12px;
        font-weight: 600;
    }

    .fm-filter-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        max-width: 100%;
        padding: 6px 10px;
        border: 1px solid #e4e7eb;
        border-radius: 6px;
        background: #f5f6f8;
        color: #4b5563;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .fm-filter-chip a {
        display: inline-flex;
        align-items: center;
        color: #6b7280;
        text-decoration: none;
    }

    .fm-filter-chip a:hover {
        color: var(--fm-red);
    }

    .fm-filter-chip svg {
        width: 13px;
        height: 13px;
    }

    /* ==========================================
       VALIDATION ERROR
    ========================================== */

    .fm-validation-error {
        padding: 13px 15px;
        margin-bottom: 20px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: #fef2f2;
        color: #b91c1c;
        font-size: 13px;
    }

    .fm-validation-error ul {
        margin: 8px 0 0;
        padding-left: 18px;
    }

    /* ==========================================
       ACTIVITY RECORDS
    ========================================== */

    .fm-records-card {
        padding: 20px;
    }

    .fm-records-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 18px;
    }

    /* ==========================================
       TABLE
    ========================================== */

    .fm-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid var(--fm-border);
        border-radius: 9px;
    }

    .fm-audit-table {
        width: 100%;
        min-width: 790px;
        margin: 0;
        border-collapse: collapse;
        border-spacing: 0;
        text-align: left;
    }

    .fm-audit-table thead th {
        padding: 13px 14px;
        border-bottom: 1px solid #e0e3e7;
        background: #f2f3f5;
        color: #374151;
        font-size: 12px;
        font-weight: 700;
        text-transform: none;
        letter-spacing: 0;
        white-space: nowrap;
        vertical-align: middle;
    }

    .fm-audit-table tbody td {
        padding: 15px 14px;
        border-bottom: 1px solid #e9ecf0;
        background: #ffffff;
        font-size: 12px;
        line-height: 1.5;
        vertical-align: middle;
    }

    .fm-audit-table tbody tr:nth-child(even) td {
        background: #fcfcfd;
    }

    .fm-audit-table tbody tr:hover td {
        background: #f8f9fb;
    }

    .fm-audit-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* ==========================================
       COLUMN SORTING
    ========================================== */

    .fm-sort-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: inherit;
        text-decoration: none;
    }

    .fm-sort-link:hover {
        color: var(--fm-red);
    }

    .fm-sort-link svg {
        width: 14px;
        height: 14px;
        color: #747981;
    }

    .fm-sort-link.active svg {
        color: var(--fm-red);
    }

    /* ==========================================
       DATE AND TIME
    ========================================== */

    .fm-date-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
    }

    .fm-date-cell > svg {
        width: 17px;
        height: 17px;
        color: #6b7280;
        flex-shrink: 0;
    }

    .fm-log-date {
        display: block;
        color: #17191f;
        font-size: 12px;
        font-weight: 650;
    }

    .fm-log-time {
        display: block;
        margin-top: 3px;
        color: #6b7280;
        font-size: 11px;
    }

    /* ==========================================
       USER INFORMATION
    ========================================== */

    .fm-actor {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .fm-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #eef0f3;
        color: #4b5563;
        font-size: 11px;
        font-weight: 750;
    }

    .fm-avatar-admin {
        background: #fee2e2;
        color: #b91c1c;
    }

    .fm-avatar-mechanic {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .fm-avatar-rider {
        background: #dcfce7;
        color: #15803d;
    }

    .fm-actor-info {
        min-width: 0;
    }

    .fm-actor-name {
        display: block;
        color: #17191f;
        font-size: 12px;
        font-weight: 650;
        overflow-wrap: anywhere;
    }

    .fm-actor-email {
        display: block;
        margin-top: 4px;
        color: #6b7280;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    /* ==========================================
       USER ROLE BADGES
    ========================================== */

    .fm-role {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        border-radius: 6px;
        background: #f0f2f4;
        color: #4b5563;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
    }

    .fm-role svg {
        width: 13px;
        height: 13px;
    }

    .fm-role-admin {
        background: #fef0f0;
        color: #b91c1c;
    }

    .fm-role-mechanic {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .fm-role-rider {
        background: #edf8ef;
        color: #15803d;
    }

    /* ==========================================
       ACTIVITY
    ========================================== */

    .fm-activity {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .fm-activity-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 7px;
        background: #f0f2f4;
        color: #4b5563;
    }

    .fm-activity-icon svg {
        width: 15px;
        height: 15px;
    }

    .fm-activity-name {
        color: #252930;
        font-size: 12px;
        font-weight: 600;
    }

    /* ==========================================
       ACTIVITY DETAILS
    ========================================== */

    .fm-details {
        min-width: 150px;
        max-width: 400px;
        color: #4b5563;
        font-size: 12px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .fm-detail-line + .fm-detail-line {
        margin-top: 5px;
    }

    .fm-detail-line strong {
        color: #374151;
        font-weight: 650;
    }

    /* ==========================================
       EMPTY STATE
    ========================================== */

    .fm-empty-state {
        padding: 48px 20px;
        text-align: center;
    }

    .fm-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        margin: 0 auto 15px;
        border-radius: 12px;
        background: #f1f3f5;
        color: #8b919b;
    }

    .fm-empty-icon svg {
        width: 24px;
        height: 24px;
    }

    .fm-empty-state h3 {
        margin: 0 0 8px;
        color: #374151;
        font-size: 16px;
        font-weight: 700;
    }

    .fm-empty-state p {
        margin: 0 0 16px;
        color: #6b7280;
        font-size: 12px;
    }

    /* ==========================================
       TABLE FOOTER
    ========================================== */

    .fm-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        padding-top: 20px;
    }

    .fm-per-page {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #6b7280;
        font-size: 12px;
    }

    .fm-per-page .fm-select {
        width: 72px;
        height: 36px;
    }

    /* ==========================================
       PAGINATION
    ========================================== */

    .fm-pagination {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .fm-page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 35px;
        height: 35px;
        padding: 0 11px;
        border: 1px solid #dfe3e8;
        border-radius: 7px;
        background: #ffffff;
        color: #4b5563;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.15s ease;
    }

    .fm-page-link svg {
        width: 14px;
        height: 14px;
    }

    .fm-page-link:hover {
        background: #f5f6f8;
        color: #111827;
        text-decoration: none;
    }

    .fm-page-link.active {
        background: var(--fm-red);
        border-color: var(--fm-red);
        color: #ffffff;
    }

    .fm-page-link.disabled {
        background: #f9fafb;
        color: #a3a8b1;
        cursor: not-allowed;
    }

    .fm-page-dots {
        padding: 0 4px;
        color: #6b7280;
        font-size: 12px;
    }

    .fm-audit a:focus-visible,
    .fm-audit button:focus-visible {
        outline: 2px solid var(--fm-red);
        outline-offset: 3px;
    }

    /* ==========================================
       RESPONSIVE DESIGN
    ========================================== */

    @container (max-width: 850px) {

        .fm-filter-grid {
            grid-template-columns: repeat(
                2,
                minmax(0, 1fr)
            );
        }

    }

    @container (max-width: 520px) {

        .fm-audit-header {
            flex-direction: column;
            gap: 13px;
        }

        .fm-audit-heading h1 {
            font-size: 25px;
        }

        .fm-filter-card,
        .fm-records-card {
            padding: 15px;
        }

        .fm-filter-header {
            align-items: flex-start;
        }

        .fm-filter-actions {
            width: 100%;
        }

        .fm-filter-actions .fm-button {
            flex: 1;
        }

        .fm-filter-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
        }

        .fm-table-footer {
            flex-direction: column;
            align-items: flex-start;
        }

        .fm-pagination {
            width: 100%;
        }

    }
</style>

@php

    /*
    |--------------------------------------------------------------------------
    | CURRENT FILTER VALUES
    |--------------------------------------------------------------------------
    */

    $search = $search ?? '';
    $role = $role ?? '';
    $action = $action ?? '';
    $dateFrom = $dateFrom ?? '';
    $dateTo = $dateTo ?? '';

    $currentSort = $sort ?? 'created_at';

    $currentDirection = $direction ?? 'desc';

    $currentPerPage = $perPage ?? 25;

    $roleOptions = $roleOptions ?? [
        'admin' => 'Administrator',
        'mechanic' => 'Mechanic',
        'rider' => 'Rider',
    ];

    $actionOptions = $actionOptions ?? collect();

    $hasFilters = $hasFilters ?? false;


    /*
    |--------------------------------------------------------------------------
    | ACTIVITY LABELS
    |--------------------------------------------------------------------------
    */

    $formatAction = function ($value) {

        $label = str_replace(
            ['.', '_', '-'],
            ' ',
            (string) $value
        );

        return match(strtolower($label)) {

            'login',
            'user login',
            'user logged in',
            'logged in' => 'User logged in',

            'logout',
            'user logout',
            'user logged out',
            'logged out' => 'User logged out',

            'user registered' => 'Account registered',

            'service request created' =>
                'Service request created',

            default => ucfirst($label),

        };

    };


    /*
    |--------------------------------------------------------------------------
    | ACTIVITY ICONS
    |--------------------------------------------------------------------------
    */

    $activityIcon = function ($value) {

        $value = strtolower((string) $value);

        $value = str_replace(
            ['.', '_', '-'],
            ' ',
            $value
        );

        return match(true) {

            str_contains($value, 'logout'),
            str_contains($value, 'logged out') =>
                'log-out',

            str_contains($value, 'login'),
            str_contains($value, 'logged in') =>
                'log-in',

            str_contains($value, 'approve') =>
                'shield-check',

            str_contains($value, 'reject') =>
                'shield-x',

            str_contains($value, 'register') =>
                'user-plus',

            str_contains($value, 'delete') =>
                'trash-2',

            str_contains($value, 'update') =>
                'pencil',

            str_contains($value, 'complete') =>
                'circle-check',

            str_contains($value, 'request') =>
                'clipboard-list',

            str_contains($value, 'create') =>
                'file-plus',

            default => 'activity',

        };

    };


    /*
    |--------------------------------------------------------------------------
    | PROTECT SENSITIVE DETAILS
    |--------------------------------------------------------------------------
    */

    $sanitizeDetails = function (
        $value,
        $key = ''
    ) use (&$sanitizeDetails) {

        $normalizedKey = strtolower(
            preg_replace(
                '/[^a-zA-Z0-9]/',
                '',
                (string) $key
            )
        );

        $protectedKeys = [
            'password',
            'token',
            'secret',
            'otp',
            'authorization',
            'cookie',
            'apikey',
            'credential',
            'privatekey',
            'session',
            'remembertoken',
        ];

        foreach ($protectedKeys as $protectedKey) {

            if (
                str_contains(
                    $normalizedKey,
                    $protectedKey
                )
            ) {

                return '[Protected]';

            }

        }

        if (is_object($value)) {

            $value = (array) $value;

        }

        if (is_array($value)) {

            foreach ($value as $childKey => $childValue) {

                $value[$childKey] = $sanitizeDetails(
                    $childValue,
                    $childKey
                );

            }

        }

        return $value;

    };


    /*
    |--------------------------------------------------------------------------
    | FORMAT DETAIL VALUES
    |--------------------------------------------------------------------------
    */

    $formatValue = function (
        $value
    ) use (&$formatValue) {

        if (is_bool($value)) {

            return $value ? 'Yes' : 'No';

        }

        if ($value === null || $value === '') {

            return 'Not recorded';

        }

        if (is_array($value)) {

            if (empty($value)) {

                return 'None recorded';

            }

            $items = [];

            foreach ($value as $key => $item) {

                $formatted = $formatValue($item);

                if (is_numeric($key)) {

                    $items[] = $formatted;

                } else {

                    $items[] =
                        \Illuminate\Support\Str::headline(
                            $key
                        )
                        . ': '
                        . $formatted;

                }

            }

            return implode('; ', $items);

        }

        if (is_object($value)) {

            return $formatValue((array) $value);

        }

        return (string) $value;

    };


    /*
    |--------------------------------------------------------------------------
    | SORTING URL
    |--------------------------------------------------------------------------
    */

    $sortUrl = function (
        $column
    ) use (
        $currentSort,
        $currentDirection
    ) {

        $nextDirection = (
            $currentSort === $column &&
            $currentDirection === 'asc'
        ) ? 'desc' : 'asc';

        return route(
            'admin.audit-trail',
            array_merge(
                request()->except(['page']),
                [
                    'sort' => $column,
                    'direction' => $nextDirection,
                ]
            )
        );

    };


    /*
    |--------------------------------------------------------------------------
    | SORTING ICON
    |--------------------------------------------------------------------------
    */

    $sortIcon = function (
        $column
    ) use (
        $currentSort,
        $currentDirection
    ) {

        if ($currentSort !== $column) {

            return 'arrow-down-up';

        }

        return $currentDirection === 'asc'
            ? 'arrow-up'
            : 'arrow-down';

    };


    /*
    |--------------------------------------------------------------------------
    | ACTIVE FILTER CHIPS
    |--------------------------------------------------------------------------
    */

    $activeFilters = collect([

        'search' => $search !== ''
            ? 'Search: '.$search
            : null,

        'role' => $role !== ''
            ? 'Role: '.ucfirst($role)
            : null,

        'action' => $action !== ''
            ? 'Activity: '.$formatAction($action)
            : null,

        'date_from' => $dateFrom !== ''
            ? 'From: '.$dateFrom
            : null,

        'date_to' => $dateTo !== ''
            ? 'To: '.$dateTo
            : null,

    ])->filter();

@endphp


<div class="admin-page fm-audit">

    {{-- ========================================
         PAGE HEADER
    ========================================= --}}

    <header class="fm-audit-header">

        <div class="fm-audit-heading">

            <h1>Audit Logs</h1>

            <div class="fm-breadcrumb">

                <a href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>

                <i data-lucide="chevron-right"></i>

                <span>Audit Logs</span>

            </div>

            <p class="fm-audit-description">

                Review and track important activities
                performed by admins, riders, mechanics,
                and shops.

            </p>

        </div>

        <div class="fm-current-date">

            <i data-lucide="calendar-days"></i>

            <span id="fm-current-date">

                {{ now('Asia/Manila')->format('M d, Y') }}

                &bull;

                {{ now('Asia/Manila')->format('h:i A') }}

            </span>

        </div>

    </header>


    {{-- ========================================
         VALIDATION ERRORS
    ========================================= --}}

    @if($errors->any())

        <div
            class="fm-validation-error"
            role="alert"
        >

            <strong>
                Please check your selected filters.
            </strong>

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    {{-- ========================================
         FILTER SECTION
    ========================================= --}}

    <section class="fm-audit-card fm-filter-card">

        <form
            method="GET"
            action="{{ route('admin.audit-trail') }}"
            id="fm-filter-form"
        >

            <input
                type="hidden"
                name="sort"
                value="{{ $currentSort }}"
            >

            <input
                type="hidden"
                name="direction"
                value="{{ $currentDirection }}"
            >

            <input
                type="hidden"
                name="per_page"
                value="{{ $currentPerPage }}"
            >


            {{-- FILTER HEADER --}}

            <div class="fm-filter-header">

                <div class="fm-section-heading">

                    <span class="fm-section-icon">

                        <i data-lucide="filter"></i>

                    </span>

                    <h2>Filter Activity Logs</h2>

                </div>

                <div class="fm-filter-actions">

                    <a
                        href="{{ route('admin.audit-trail') }}"
                        class="fm-button fm-button-reset"
                    >

                        <i data-lucide="rotate-ccw"></i>

                        Reset

                    </a>

                    <button
                        type="submit"
                        class="fm-button fm-button-apply"
                    >

                        <i data-lucide="filter"></i>

                        Apply Filters

                    </button>

                </div>

            </div>


            {{-- FILTER FIELDS --}}

            <div class="fm-filter-grid">


                {{-- SEARCH --}}

                <div class="fm-filter-field">

                    <label
                        for="fm-search"
                        class="fm-field-label"
                    >

                        Search

                    </label>

                    <div class="fm-search-wrapper">

                        <i data-lucide="search"></i>

                        <input
                            type="search"
                            name="search"
                            id="fm-search"
                            class="fm-input"
                            maxlength="200"
                            value="{{ old('search', $search) }}"
                            placeholder="Search name, email, or details..."
                        >

                    </div>

                </div>


                {{-- USER ROLE --}}

                <div class="fm-filter-field">

                    <label
                        for="fm-role"
                        class="fm-field-label"
                    >

                        <i data-lucide="users"></i>

                        User Role

                    </label>

                    <select
                        name="role"
                        id="fm-role"
                        class="fm-select"
                    >

                        <option value="">

                            All roles

                        </option>

                        @foreach($roleOptions as $value => $label)

                            <option
                                value="{{ $value }}"
                                @selected(
                                    old('role', $role) === $value
                                )
                            >

                                {{ $value === 'admin'
                                    ? 'Admin'
                                    : $label }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- ACTIVITY TYPE --}}

                <div class="fm-filter-field">

                    <label
                        for="fm-action"
                        class="fm-field-label"
                    >

                        <i data-lucide="layers"></i>

                        Activity Type

                    </label>

                    <select
                        name="action"
                        id="fm-action"
                        class="fm-select"
                    >

                        <option value="">

                            All activities

                        </option>

                        @foreach($actionOptions as $actionOption)

                            <option
                                value="{{ $actionOption }}"
                                @selected(
                                    old('action', $action)
                                    === $actionOption
                                )
                            >

                                {{ $formatAction($actionOption) }}

                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- DATE RANGE --}}

                <div class="fm-filter-field">

                    <div
                        class="fm-field-label"
                        id="fm-date-range-label"
                    >

                        <i data-lucide="calendar-range"></i>

                        Date Range

                    </div>

                    <div
                        class="fm-date-range"
                        role="group"
                        aria-labelledby="fm-date-range-label"
                    >

                        <label
                            for="fm-date-from"
                            class="fm-sr-only"
                        >

                            Start date

                        </label>

                        <input
                            type="date"
                            name="date_from"
                            id="fm-date-from"
                            title="Start date"
                            value="{{ old('date_from', $dateFrom) }}"
                        >

                        <span class="fm-date-separator">

                            &ndash;

                        </span>

                        <label
                            for="fm-date-to"
                            class="fm-sr-only"
                        >

                            End date

                        </label>

                        <input
                            type="date"
                            name="date_to"
                            id="fm-date-to"
                            title="End date"
                            value="{{ old('date_to', $dateTo) }}"
                        >

                    </div>

                </div>

            </div>


            {{-- ACTIVE FILTERS --}}

            @if($activeFilters->isNotEmpty())

                <div class="fm-active-filters">

                    <span class="fm-active-label">

                        Active filters:

                    </span>

                    @foreach($activeFilters as $key => $label)

                        <span class="fm-filter-chip">

                            {{ $label }}

                            <a
                                href="{{ route('admin.audit-trail', request()->except([$key, 'page'])) }}"
                                aria-label="Remove {{ $key }} filter"
                            >

                                <i data-lucide="x"></i>

                            </a>

                        </span>

                    @endforeach

                </div>

            @endif

        </form>

    </section>


    {{-- ========================================
         ACTIVITY RECORDS
    ========================================= --}}

    <section class="fm-audit-card fm-records-card">

        <div class="fm-records-header">

            <div class="fm-section-heading">

                <span class="fm-section-icon">

                    <i data-lucide="clipboard-list"></i>

                </span>

                <div>

                    <h2>Activity Records</h2>

                    <p>

                        @if($auditLogs->total() > 0)

                            Showing

                            {{ $auditLogs->firstItem() ?? 0 }}

                            &ndash;

                            {{ $auditLogs->lastItem() ?? 0 }}

                            of

                            {{ number_format($auditLogs->total()) }}

                            records

                        @else

                            No records found

                        @endif

                    </p>

                </div>

            </div>

        </div>


        {{-- ====================================
             ACTIVITY TABLE
        ===================================== --}}

        <div class="fm-table-wrapper">

            <table class="fm-audit-table">

                <thead>

                    <tr>

                        <th
                            style="width:17%"
                            aria-sort="{{ $currentSort === 'created_at' ? ($currentDirection === 'asc' ? 'ascending' : 'descending') : 'none' }}"
                        >

                            <a
                                href="{{ $sortUrl('created_at') }}"
                                class="fm-sort-link {{ $currentSort === 'created_at' ? 'active' : '' }}"
                            >

                                Date &amp; Time

                                <i data-lucide="{{ $sortIcon('created_at') }}"></i>

                            </a>

                        </th>


                        <th style="width:24%">

                            Performed By

                        </th>


                        <th
                            style="width:13%"
                            aria-sort="{{ $currentSort === 'role' ? ($currentDirection === 'asc' ? 'ascending' : 'descending') : 'none' }}"
                        >

                            <a
                                href="{{ $sortUrl('role') }}"
                                class="fm-sort-link {{ $currentSort === 'role' ? 'active' : '' }}"
                            >

                                Role

                                <i data-lucide="{{ $sortIcon('role') }}"></i>

                            </a>

                        </th>


                        <th
                            style="width:21%"
                            aria-sort="{{ $currentSort === 'action' ? ($currentDirection === 'asc' ? 'ascending' : 'descending') : 'none' }}"
                        >

                            <a
                                href="{{ $sortUrl('action') }}"
                                class="fm-sort-link {{ $currentSort === 'action' ? 'active' : '' }}"
                            >

                                Activity

                                <i data-lucide="{{ $sortIcon('action') }}"></i>

                            </a>

                        </th>


                        <th style="width:25%">

                            Details

                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($auditLogs as $auditLog)

                        @php

                            /*
                            |--------------------------------------------------------------------------
                            | IDENTIFY ACTUAL ACTOR
                            |--------------------------------------------------------------------------
                            */

                            $actor = $auditLog->admin_id !== null
                                ? $auditLog->admin
                                : $auditLog->user;

                            $actorName = $actor?->name;

                            if (!$actorName) {

                                if ($auditLog->admin_id !== null) {

                                    $actorName =
                                        'Administrator #'
                                        .$auditLog->admin_id;

                                } elseif (
                                    $auditLog->user_id !== null
                                ) {

                                    $actorName =
                                        'User #'
                                        .$auditLog->user_id;

                                } else {

                                    $actorName =
                                        'Unknown account';

                                }

                            }

                            $actorRole = $auditLog->admin_id !== null

                                ? 'admin'

                                : strtolower(
                                    $auditLog->role
                                    ?? $actor?->role
                                    ?? 'unknown'
                                );

                            $roleClass = match($actorRole) {

                                'admin' => 'admin',

                                'mechanic' => 'mechanic',

                                'rider' => 'rider',

                                default => 'unknown',

                            };

                            $roleLabel = match($actorRole) {

                                'admin' => 'Admin',

                                'mechanic' => 'Mechanic',

                                'rider' => 'Rider',

                                default =>
                                    ucfirst($actorRole),

                            };

                            $roleIcon = match($actorRole) {

                                'admin' => 'shield-check',

                                'mechanic' => 'wrench',

                                'rider' => 'user-round',

                                default => 'user-round',

                            };


                            /*
                            |--------------------------------------------------------------------------
                            | USER INITIALS
                            |--------------------------------------------------------------------------
                            */

                            $nameParts = preg_split(
                                '/\s+/u',
                                trim($actorName),
                                -1,
                                PREG_SPLIT_NO_EMPTY
                            );

                            $initials = collect(
                                $nameParts ?: []
                            )
                            ->take(2)
                            ->map(
                                fn($part) =>
                                    mb_strtoupper(
                                        mb_substr(
                                            $part,
                                            0,
                                            1
                                        )
                                    )
                            )
                            ->implode('');


                            /*
                            |--------------------------------------------------------------------------
                            | ACTIVITY INFORMATION
                            |--------------------------------------------------------------------------
                            */

                            $activityLabel = $formatAction(
                                $auditLog->action
                                ?? 'Unknown activity'
                            );


                            /*
                            |--------------------------------------------------------------------------
                            | DECODE EXISTING DETAILS
                            |--------------------------------------------------------------------------
                            */

                            $rawDetails = $auditLog->details;

                            if (is_string($rawDetails)) {

                                $decoded = json_decode(
                                    $rawDetails,
                                    true
                                );

                                if (
                                    json_last_error()
                                    === JSON_ERROR_NONE
                                ) {

                                    $rawDetails = $decoded;

                                }

                            }

                            /*
                             * Only structured records are displayed.
                             * Unstructured payloads are not exposed.
                             */

                            $details = is_array($rawDetails)

                                ? $sanitizeDetails($rawDetails)

                                : [];


                            /*
                            |--------------------------------------------------------------------------
                            | FALLBACK DETAILS
                            |--------------------------------------------------------------------------
                            */

                            $description = match(
                                strtolower($activityLabel)
                            ) {

                                'user logged in' =>

                                    $roleLabel
                                    .' account login.',

                                'user logged out' =>

                                    $roleLabel
                                    .' account logout.',

                                'account registered' =>

                                    $roleLabel
                                    .' account registered.',

                                'vehicle created' =>

                                    'Vehicle registration recorded.',

                                'service request created' =>

                                    'Service request creation recorded.',

                                'mechanic shop member updated' =>

                                    'Mechanic shop member update recorded.',

                                'mechanic verification updated' =>

                                    'Mechanic verification update recorded.',

                                'user suspension updated' =>

                                    'Account status update recorded.',

                                'system status updated' =>

                                    'System status update recorded.',

                                'dispatch settings updated' =>

                                    'Dispatch settings update recorded.',

                                default =>

                                    'No additional details recorded.',

                            };


                            /*
                            |--------------------------------------------------------------------------
                            | DATE AND TIME
                            |--------------------------------------------------------------------------
                            */

                            $logDate = $auditLog->created_at;

                        @endphp


                        <tr>

                            {{-- DATE AND TIME --}}

                            <td>

                                <div class="fm-date-cell">

                                    <i data-lucide="calendar-days"></i>

                                    @if($logDate)

                                        <time datetime="{{ $logDate->toIso8601String() }}">

                                            <span class="fm-log-date">

                                                {{ $logDate->format('M d, Y') }}

                                            </span>

                                            <span class="fm-log-time">

                                                {{ $logDate->format('h:i:s A') }}

                                            </span>

                                        </time>

                                    @else

                                        <span>

                                            Not recorded

                                        </span>

                                    @endif

                                </div>

                            </td>


                            {{-- PERFORMED BY --}}

                            <td>

                                <div class="fm-actor">

                                    <span class="fm-avatar fm-avatar-{{ $roleClass }}">

                                        {{ $initials ?: 'U' }}

                                    </span>

                                    <div class="fm-actor-info">

                                        <span class="fm-actor-name">

                                            {{ $actorName }}

                                        </span>

                                        <span class="fm-actor-email">

                                            {{ $actor?->email
                                                ?: 'Email not recorded' }}

                                        </span>

                                    </div>

                                </div>

                            </td>


                            {{-- ROLE --}}

                            <td>

                                <span class="fm-role fm-role-{{ $roleClass }}">

                                    <i data-lucide="{{ $roleIcon }}"></i>

                                    {{ $roleLabel }}

                                </span>

                            </td>


                            {{-- ACTIVITY --}}

                            <td>

                                <div class="fm-activity">

                                    <span class="fm-activity-icon">

                                        <i data-lucide="{{ $activityIcon($auditLog->action) }}"></i>

                                    </span>

                                    <span class="fm-activity-name">

                                        {{ $activityLabel }}

                                    </span>

                                </div>

                            </td>


                            {{-- DETAILS --}}

                            <td>

                                <div class="fm-details">

                                    {{-- Affected account --}}

                                    @if(
                                        $auditLog->admin_id !== null &&
                                        $auditLog->user_id !== null &&
                                        $auditLog->admin_id !== $auditLog->user_id
                                    )

                                        <div class="fm-detail-line">

                                            <strong>

                                                Affected account:

                                            </strong>

                                            {{ $auditLog->user?->name
                                                ?? 'User #'.$auditLog->user_id }}

                                        </div>

                                        <div class="fm-detail-line">

                                            <strong>

                                                Account role:

                                            </strong>

                                            {{ ucfirst(
                                                $auditLog->role
                                                ?? 'Unknown'
                                            ) }}

                                        </div>

                                    @endif


                                    {{-- Actual details --}}

                                    @forelse($details as $key => $value)

                                        <div class="fm-detail-line">

                                            @if(
                                                !is_numeric($key) &&
                                                !in_array(
                                                    strtolower((string) $key),
                                                    [
                                                        'message',
                                                        'description',
                                                        'details',
                                                    ]
                                                )
                                            )

                                                <strong>

                                                    {{ \Illuminate\Support\Str::headline($key) }}:

                                                </strong>

                                            @endif

                                            {{ $formatValue($value) }}

                                        </div>

                                    @empty

                                        <span>

                                            {{ $description }}

                                        </span>

                                    @endforelse

                                </div>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td colspan="5">

                                <div class="fm-empty-state">

                                    <span class="fm-empty-icon">

                                        <i data-lucide="{{ $hasFilters ? 'search-x' : 'clipboard-list' }}"></i>

                                    </span>

                                    <h3>

                                        {{ $hasFilters
                                            ? 'No matching audit logs'
                                            : 'No audit logs recorded' }}

                                    </h3>

                                    <p>

                                        {{ $hasFilters
                                            ? 'Try adjusting your search or selected filters.'
                                            : 'Recorded account and system activities will appear here.' }}

                                    </p>

                                    @if($hasFilters)

                                        <a
                                            href="{{ route('admin.audit-trail') }}"
                                            class="fm-button fm-button-reset"
                                        >

                                            <i data-lucide="rotate-ccw"></i>

                                            Reset Filters

                                        </a>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- ====================================
             TABLE FOOTER
        ===================================== --}}

        <div class="fm-table-footer">

            {{-- ENTRIES PER PAGE --}}

            <div class="fm-per-page">

                <label for="fm-per-page">

                    Show

                </label>

                <select
                    id="fm-per-page"
                    class="fm-select"
                    aria-label="Entries per page"
                >

                    @foreach([10, 25, 50, 100] as $size)

                        <option
                            value="{{ $size }}"
                            @selected(
                                $currentPerPage == $size
                            )
                        >

                            {{ $size }}

                        </option>

                    @endforeach

                </select>

                <span>

                    entries per page

                </span>

            </div>


            {{-- PAGINATION --}}

            @if($auditLogs->total() > 0)

                <nav
                    class="fm-pagination"
                    aria-label="Audit logs pagination"
                >

                    {{-- Previous --}}

                    @if($auditLogs->onFirstPage())

                        <span
                            class="fm-page-link disabled"
                            aria-disabled="true"
                        >

                            <i data-lucide="chevron-left"></i>

                            Previous

                        </span>

                    @else

                        <a
                            href="{{ $auditLogs->previousPageUrl() }}"
                            class="fm-page-link"
                        >

                            <i data-lucide="chevron-left"></i>

                            Previous

                        </a>

                    @endif


                    @php

                        $firstPage = max(
                            1,
                            $auditLogs->currentPage() - 2
                        );

                        $lastPage = min(
                            $auditLogs->lastPage(),
                            $auditLogs->currentPage() + 2
                        );

                    @endphp


                    @if($firstPage > 1)

                        <a
                            href="{{ $auditLogs->url(1) }}"
                            class="fm-page-link"
                        >

                            1

                        </a>

                        @if($firstPage > 2)

                            <span class="fm-page-dots">

                                ...

                            </span>

                        @endif

                    @endif


                    {{-- Page numbers --}}

                    @for(
                        $page = $firstPage;
                        $page <= $lastPage;
                        $page++
                    )

                        @if(
                            $page === $auditLogs->currentPage()
                        )

                            <span
                                class="fm-page-link active"
                                aria-current="page"
                            >

                                {{ $page }}

                            </span>

                        @else

                            <a
                                href="{{ $auditLogs->url($page) }}"
                                class="fm-page-link"
                            >

                                {{ $page }}

                            </a>

                        @endif

                    @endfor


                    @if(
                        $lastPage < $auditLogs->lastPage()
                    )

                        @if(
                            $lastPage
                            < $auditLogs->lastPage() - 1
                        )

                            <span class="fm-page-dots">

                                ...

                            </span>

                        @endif

                        <a
                            href="{{ $auditLogs->url($auditLogs->lastPage()) }}"
                            class="fm-page-link"
                        >

                            {{ $auditLogs->lastPage() }}

                        </a>

                    @endif


                    {{-- Next --}}

                    @if($auditLogs->hasMorePages())

                        <a
                            href="{{ $auditLogs->nextPageUrl() }}"
                            class="fm-page-link"
                        >

                            Next

                            <i data-lucide="chevron-right"></i>

                        </a>

                    @else

                        <span
                            class="fm-page-link disabled"
                            aria-disabled="true"
                        >

                            Next

                            <i data-lucide="chevron-right"></i>

                        </span>

                    @endif

                </nav>

            @endif

        </div>

    </section>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | FILTER ELEMENTS
    |--------------------------------------------------------------------------
    */

    const filterForm =
        document.getElementById('fm-filter-form');

    const dateFrom =
        document.getElementById('fm-date-from');

    const dateTo =
        document.getElementById('fm-date-to');

    const perPage =
        document.getElementById('fm-per-page');

    const clock =
        document.getElementById('fm-current-date');


    /*
    |--------------------------------------------------------------------------
    | DATE RANGE VALIDATION
    |--------------------------------------------------------------------------
    */

    function validateDateRange() {

        if (!dateFrom || !dateTo) {

            return true;

        }

        dateTo.setCustomValidity('');

        if (
            dateFrom.value &&
            dateTo.value &&
            dateTo.value < dateFrom.value
        ) {

            dateTo.setCustomValidity(
                'End date cannot be earlier than start date.'
            );

            return false;

        }

        return true;

    }


    function updateDateLimits() {

        if (!dateFrom || !dateTo) {

            return;

        }

        dateTo.min = dateFrom.value || '';

        dateFrom.max = dateTo.value || '';

        validateDateRange();

    }


    dateFrom?.addEventListener(
        'change',
        updateDateLimits
    );

    dateTo?.addEventListener(
        'change',
        updateDateLimits
    );

    filterForm?.addEventListener(
        'submit',
        function (event) {

            if (!validateDateRange()) {

                event.preventDefault();

                dateTo.reportValidity();

            }

        }
    );

    updateDateLimits();


    /*
    |--------------------------------------------------------------------------
    | ENTRIES PER PAGE
    |--------------------------------------------------------------------------
    */

    perPage?.addEventListener(
        'change',
        function () {

            const url = new URL(
                window.location.href
            );

            url.searchParams.set(
                'per_page',
                this.value
            );

            url.searchParams.delete('page');

            window.location.assign(
                url.toString()
            );

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CURRENT PHILIPPINE DATE AND TIME
    |--------------------------------------------------------------------------
    */

    function updateClock() {

        if (!clock) {

            return;

        }

        const now = new Date();

        const date = new Intl.DateTimeFormat(
            'en-US',
            {
                timeZone: 'Asia/Manila',
                month: 'short',
                day: '2-digit',
                year: 'numeric'
            }
        ).format(now);

        const time = new Intl.DateTimeFormat(
            'en-US',
            {
                timeZone: 'Asia/Manila',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            }
        ).format(now);

        clock.textContent =
            date + ' • ' + time;

    }

    updateClock();

    setInterval(updateClock, 30000);


    /*
    |--------------------------------------------------------------------------
    | INITIALIZE LUCIDE ICONS
    |--------------------------------------------------------------------------
    */

    if (
        typeof window.lucide?.createIcons
        === 'function'
    ) {

        window.lucide.createIcons();

    }

});

</script>

@endsection
