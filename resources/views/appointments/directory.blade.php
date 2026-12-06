@extends('layouts.app')
@section('title', 'Appointments')
@section('page_title', 'Appointments')
@section('content')

<style>

    .appointment-directory-page {
        width: 100%;
        max-width: 1500px;
        min-width: 0;
        padding: 26px 30px;
        margin: 0 auto;
        box-sizing: border-box;
    }

    .appointment-directory-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 23px;
    }

    .appointment-directory-kicker {
        display: block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.4px;
        color: #c90000;
        margin-bottom: 7px;
    }

    .appointment-directory-heading h1 {
        font-size: 29px;
        font-weight: 800;
        line-height: 1.3;
        color: #171717;
        margin: 0 0 8px;
    }

    .appointment-directory-heading p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    .appointment-directory-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 53px;
        height: 53px;
        flex: 0 0 53px;
        background: #fce8e8;
        color: #c90000;
        border-radius: 13px;
    }

    .appointment-directory-heading-icon svg {
        width: 26px;
        height: 26px;
    }

    .directory-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border: 1px solid #fecaca;
        background: #fef2f2;
        color: #b91c1c;
        border-radius: 9px;
        font-size: 13px;
    }

    .directory-alert svg {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }

    @@media (max-width: 768px) {

        .appointment-directory-page {
            padding: 18px 15px;
        }

        .appointment-directory-heading h1 {
            font-size: 24px;
        }

        .appointment-directory-heading p {
            font-size: 13px;
        }
    }

    @@media (max-width: 480px) {

        .appointment-directory-heading-icon {
            display: none;
        }

        .appointment-directory-heading {
            margin-bottom: 18px;
        }
    }

</style>


<div class="appointment-directory-page">

    {{-- PAGE HEADING --}}

    <header class="appointment-directory-heading">

        <div>

            <span class="appointment-directory-kicker">

                FIXMOTO / SCHEDULED SERVICES

            </span>

            <h1>Find a mechanic shop</h1>

            <p>

                Choose a trusted mechanic shop and
                schedule your vehicle repair.

            </p>

        </div>

        <div class="appointment-directory-heading-icon">

            <i data-lucide="calendar-days"></i>

        </div>

    </header>


    {{-- VALIDATION ERROR --}}

    @if($errors->any())

        <div class="directory-alert" role="alert">

            <i data-lucide="alert-circle"></i>

            <span>
                {{ $errors->first() }}
            </span>

        </div>

    @endif


    {{-- MECHANIC SHOP DIRECTORY --}}

    @include('appointments.shops')

</div>

@endsection
