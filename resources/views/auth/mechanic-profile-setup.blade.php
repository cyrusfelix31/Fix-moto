@extends('layouts.app')

@section('title', 'Account Setup | FixMoto')
@section('page_title', 'Account Setup')

@section('content')

<style>
    .fm-setup-page {
        --setup-red: #dc101b;
        --setup-dark: #17191e;
        --setup-muted: #717780;
        --setup-border: #e3e5e9;

        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
        padding: 32px;
        font-family: Inter, "Segoe UI", Arial, sans-serif;
    }

    .fm-setup-page * {
        box-sizing: border-box;
    }

    .fm-setup-card {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        background: #ffffff;
        border: 1px solid var(--setup-border);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.06);
    }

    .fm-setup-main {
        min-width: 0;
        padding: 36px;
    }

    /* ACCOUNT SETUP HEADER */

    .fm-setup-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--setup-muted);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        margin-bottom: 24px;
    }

    .fm-setup-eyebrow svg {
        width: 17px;
        height: 17px;
        color: var(--setup-red);
    }

    /* SETUP PROGRESS */

    .fm-setup-progress {
        display: flex;
        align-items: flex-start;
        padding-bottom: 28px;
        margin-bottom: 28px;
        border-bottom: 1px solid var(--setup-border);
    }

    .fm-setup-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        flex: 1;
        position: relative;
    }

    .fm-setup-step:not(:last-child)::after {
        content: "";
        position: absolute;
        top: 17px;
        left: calc(50% + 23px);
        width: calc(100% - 46px);
        height: 2px;
        background: #e2e5e9;
    }

    .fm-setup-step.is-completed::after {
        background: var(--setup-red);
    }

    .fm-step-circle {
        display: grid;
        place-items: center;
        width: 36px;
        height: 36px;
        border: 1px solid #dce0e5;
        background: #f5f6f8;
        color: #9297a0;
        border-radius: 50%;
        font-size: 12px;
        font-weight: 800;
    }

    .fm-step-circle svg {
        width: 17px;
        height: 17px;
    }

    .fm-setup-step.is-completed .fm-step-circle {
        background: #fff0f0;
        border-color: #f6c8cc;
        color: var(--setup-red);
    }

    .fm-setup-step.is-current .fm-step-circle {
        background: var(--setup-red);
        border-color: var(--setup-red);
        color: white;
        box-shadow: 0 0 0 4px #fce9eb;
    }

    .fm-step-label {
        color: #777d86;
        font-size: 11px;
        font-weight: 700;
        text-align: center;
    }

    .fm-setup-step.is-current .fm-step-label {
        color: var(--setup-red);
    }

    /* WELCOME SECTION */

    .fm-setup-heading {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 30px;
    }

    .fm-setup-heading-icon {
        width: 54px;
        height: 54px;
        min-width: 54px;
        display: grid;
        place-items: center;
        border-radius: 15px;
        background: var(--setup-red);
        color: #ffffff;
        box-shadow: 0 5px 15px rgba(220, 16, 27, 0.18);
    }

    .fm-setup-heading-icon svg {
        width: 27px;
        height: 27px;
    }

    .fm-setup-heading h2 {
        margin: 0 0 8px;
        font-size: clamp(24px, 2.5vw, 32px);
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -1px;
        color: var(--setup-dark);
    }

    .fm-setup-heading h2 span {
        color: var(--setup-red);
    }

    .fm-setup-heading p {
        margin: 0;
        color: var(--setup-muted);
        font-size: 14px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    /* PHOTO UPLOAD SECTION */

    .fm-photo-section {
        display: grid;
        grid-template-columns: minmax(150px, 210px) minmax(0, 1fr);
        gap: 25px;
        align-items: center;
        padding: 25px 0;
    }

    .fm-avatar-column {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .fm-avatar-frame {
        position: relative;
        width: 100%;
        max-width: 190px;
        aspect-ratio: 1 / 1;
        padding: 7px;
        border: 2px dashed #ccd1d8;
        border-radius: 50%;
    }

    .fm-avatar-preview {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        border-radius: 50%;
        background: #eef0f3;
        touch-action: none;
        user-select: none;
    }

    .fm-avatar-preview.has-image {
        cursor: grab;
    }

    .fm-avatar-preview.is-dragging {
        cursor: grabbing;
    }

    .fm-avatar-default {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        pointer-events: none;
    }

    .fm-avatar-image {
        position: absolute;
        top: 50%;
        left: 50%;
        max-width: none !important;
        max-height: none !important;
        pointer-events: none;
        transform-origin: center;
    }

    .fm-avatar-image[hidden],
    .fm-avatar-default[hidden] {
        display: none !important;
    }

    .fm-camera-button {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 45px;
        height: 45px;
        display: grid;
        place-items: center;
        border: 3px solid #ffffff;
        background: var(--setup-red);
        border-radius: 50%;
        color: #ffffff;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.13);
    }

    .fm-camera-button:hover {
        background: #b90c16;
    }

    .fm-camera-button svg {
        width: 20px;
        height: 20px;
    }

    .fm-avatar-caption {
        font-size: 12px;
        font-weight: 700;
        color: var(--setup-muted);
    }

    .fm-upload-column {
        min-width: 0;
    }

    .fm-upload-column h3 {
        font-size: 18px;
        font-weight: 750;
        color: var(--setup-dark);
        margin: 0 0 8px;
    }

    .fm-upload-description {
        font-size: 13px;
        color: var(--setup-muted);
        line-height: 1.6;
        margin: 0 0 18px;
    }

    .fm-upload-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        min-height: 48px;
        border: 1px solid var(--setup-red);
        border-radius: 10px;
        background: var(--setup-red);
        color: #ffffff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .fm-upload-button:hover {
        background: #b90c16;
        border-color: #b90c16;
    }

    .fm-upload-button svg {
        width: 18px;
        height: 18px;
    }

    .fm-hidden-file {
        position: absolute;
        width: 1px !important;
        height: 1px !important;
        padding: 0 !important;
        overflow: hidden;
        clip-path: inset(50%);
        white-space: nowrap;
        opacity: 0;
    }

    .fm-file-display {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 43px;
        margin-top: 12px;
        padding: 10px 12px;
        background: #f7f8fa;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        color: #717780;
        font-size: 12px;
    }

    .fm-file-display > svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
    }

    .fm-file-name {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fm-remove-photo {
        border: 0;
        background: none;
        padding: 3px;
        color: var(--setup-red);
        cursor: pointer;
    }

    .fm-remove-photo svg {
        width: 16px;
        height: 16px;
    }

    .fm-remove-photo[hidden] {
        display: none;
    }

    .fm-file-requirements {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 13px 0 0;
        color: var(--setup-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .fm-file-requirements svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    /* PHOTO ZOOM AND PREVIEW */

    .fm-preview-controls {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        align-items: center;
        gap: 20px;
        padding: 20px;
        margin-top: 12px;
        background: #f7f8fa;
        border: 1px solid #e6e8ec;
        border-radius: 14px;
    }

    .fm-preview-information {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .fm-preview-information > svg {
        width: 25px;
        height: 25px;
        min-width: 25px;
        color: #59616d;
    }

    .fm-preview-information strong {
        display: block;
        color: var(--setup-dark);
        font-size: 13px;
        margin-bottom: 5px;
    }

    .fm-preview-information p {
        margin: 0;
        color: var(--setup-muted);
        font-size: 11px;
        line-height: 1.7;
    }

    .fm-zoom-controls {
        min-width: 0;
    }

    .fm-zoom-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
    }

    .fm-zoom-heading label {
        display: block;
        color: var(--setup-dark);
        font-size: 12px;
        font-weight: 700;
    }

    .fm-zoom-value {
        background: #ffffff;
        border: 1px solid #e1e4e8;
        border-radius: 7px;
        padding: 4px 8px;
        color: #414853;
        font-size: 11px;
        font-weight: 700;
    }

    .fm-zoom-slider {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .fm-zoom-slider svg {
        width: 17px;
        height: 17px;
        flex-shrink: 0;
        color: #717780;
    }

    .fm-zoom-slider input[type="range"] {
        width: 100%;
        min-width: 0;
        height: 6px;
        padding: 0;
        border: 0;
        accent-color: var(--setup-red);
        cursor: pointer;
    }

    .fm-zoom-slider input:disabled {
        cursor: not-allowed;
        opacity: 0.45;
    }

    .fm-reset-button {
        border: 0;
        background: transparent;
        padding: 0;
        margin-top: 12px;
        font-size: 11px;
        font-weight: 700;
        color: var(--setup-red);
        cursor: pointer;
    }

    .fm-reset-button:disabled {
        color: #9ca3af;
        cursor: not-allowed;
    }

    /* ERRORS */

    .fm-setup-error {
        padding: 13px 15px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 18px;
    }

    .fm-setup-error[hidden] {
        display: none !important;
    }

    .fm-setup-error p {
        margin: 0;
    }

    /* FOOTER BUTTONS */

    .fm-setup-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
        padding-top: 23px;
        border-top: 1px solid var(--setup-border);
    }

    .fm-skip-button,
    .fm-save-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 47px;
        padding: 12px 20px;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .fm-skip-button {
        background: #ffffff;
        border: 1px solid #dfe2e7;
        color: #59616d;
    }

    .fm-skip-button:hover {
        background: #f5f6f8;
        color: #17191e;
    }

    .fm-save-button {
        background: var(--setup-red);
        border: 1px solid var(--setup-red);
        color: #ffffff;
    }

    .fm-save-button:hover {
        background: #b90c16;
    }

    .fm-save-button:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .fm-save-button svg {
        width: 17px;
        height: 17px;
    }

    .fm-setup-page button:focus-visible {
        outline: 3px solid #f2a7ad;
        outline-offset: 3px;
    }

    /* RIGHT BRANDING PANEL */

    .fm-brand-panel {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 0;
        overflow: hidden;
        padding: 32px 26px;
        color: #ffffff;
        background:
            radial-gradient(
                circle at 100% 0%,
                rgba(220, 16, 27, 0.28),
                transparent 45%
            ),
            linear-gradient(145deg, #22262e, #101216);
    }

    .fm-brand-panel::before {
        content: "";
        position: absolute;
        width: 300px;
        height: 95px;
        top: -15px;
        right: -125px;
        background: var(--setup-red);
        transform: rotate(-45deg);
        opacity: 0.85;
    }

    .fm-brand-panel::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 70px;
        bottom: -20px;
        left: -100px;
        background: var(--setup-red);
        transform: rotate(-45deg);
        opacity: 0.7;
    }

    .fm-brand-content {
        position: relative;
        z-index: 2;
    }

    .fm-brand-logo {
        display: block;
        width: 190px;
        max-width: 100%;
        height: auto;
        margin-bottom: 24px;
    }

    .fm-brand-tagline {
        color: #bbc0c9;
        font-size: 10px;
        letter-spacing: 2px;
        line-height: 1.8;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 25px;
    }

    .fm-brand-line {
        width: 45px;
        height: 3px;
        background: var(--setup-red);
        border-radius: 5px;
        margin: 0 0 26px;
    }

    .fm-brand-panel h3 {
        color: #ffffff;
        font-size: 25px;
        line-height: 1.35;
        letter-spacing: -0.7px;
        margin: 0 0 12px;
    }

    .fm-brand-description {
        color: #b7bdc6;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 26px;
    }

    .fm-brand-features {
        display: grid;
        gap: 19px;
    }

    .fm-brand-feature {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .fm-brand-feature-icon {
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        min-width: 40px;
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.07);
    }

    .fm-brand-feature-icon svg {
        width: 19px;
        height: 19px;
        color: #ffffff;
    }

    .fm-brand-feature span {
        color: #e2e5ea;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;
    }

    .fm-brand-footer {
        margin-top: 32px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 11px;
        color: #969da9;
        line-height: 1.7;
    }

    /* RESPONSIVE LAYOUT */

    @media (max-width: 1200px) {
        .fm-setup-page {
            padding: 24px;
        }

        .fm-setup-card {
            grid-template-columns: minmax(0, 1fr) 260px;
        }

        .fm-setup-main {
            padding: 28px;
        }

        .fm-photo-section {
            grid-template-columns: minmax(130px, 160px) minmax(0, 1fr);
            gap: 18px;
        }
    }

    @media (max-width: 1050px) {
        .fm-setup-card {
            grid-template-columns: minmax(0, 1fr);
        }

        .fm-brand-panel {
            display: none;
        }
    }

    @media (max-width: 600px) {
        .fm-setup-page {
            padding: 16px;
        }

        .fm-setup-card {
            border-radius: 16px;
        }

        .fm-setup-main {
            padding: 24px 18px;
        }

        .fm-setup-heading {
            gap: 11px;
        }

        .fm-setup-heading-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 11px;
        }

        .fm-setup-heading-icon svg {
            width: 22px;
            height: 22px;
        }

        .fm-photo-section {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .fm-avatar-frame {
            max-width: 170px;
        }

        .fm-upload-column h3,
        .fm-upload-description {
            text-align: center;
        }

        .fm-preview-controls {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .fm-setup-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .fm-skip-button,
        .fm-save-button {
            width: 100%;
        }

        .fm-step-label {
            font-size: 10px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .fm-setup-page * {
            transition: none !important;
        }
    }
</style>

<div class="fm-setup-page">

    <section class="fm-setup-card">

        {{-- MAIN ACCOUNT SETUP PANEL --}}

        <div class="fm-setup-main">

            <div class="fm-setup-eyebrow">

                <i data-lucide="settings"></i>

                Account Setup

            </div>


            {{-- ACCOUNT SETUP PROGRESS --}}

            <div class="fm-setup-progress"
                 aria-label="Account setup progress">

                <div class="fm-setup-step is-completed">

                    <span class="fm-step-circle">

                        <i data-lucide="check"></i>

                    </span>

                    <span class="fm-step-label">
                        Verification
                    </span>

                </div>

                <div class="fm-setup-step is-completed">

                    <span class="fm-step-circle">

                        <i data-lucide="check"></i>

                    </span>

                    <span class="fm-step-label">
                        Password
                    </span>

                </div>

                <div class="fm-setup-step is-current"
                     aria-current="step">

                    <span class="fm-step-circle">
                        3
                    </span>

                    <span class="fm-step-label">
                        Profile Photo
                    </span>

                </div>

                <div class="fm-setup-step">

                    <span class="fm-step-circle">
                        4
                    </span>

                    <span class="fm-step-label">
                        Complete
                    </span>

                </div>

            </div>


            {{-- WELCOME HEADING --}}

            <div class="fm-setup-heading">

                <div class="fm-setup-heading-icon">

                    <i data-lucide="store"></i>

                </div>

                <div>

                    <h2>

                        Your shop is <span>ready.</span>

                    </h2>

                    <p>

                        Add a profile photo for
                        <strong>{{ $user->name }}</strong>.

                        You can also skip this step and use
                        the default avatar.

                    </p>

                </div>

            </div>


            {{-- SERVER VALIDATION ERRORS --}}

            @if ($errors->any())

                <div class="fm-setup-error" role="alert">

                    @foreach ($errors->all() as $error)

                        <p>{{ $error }}</p>

                    @endforeach

                </div>

            @endif


            {{-- CLIENT VALIDATION ERROR --}}

            <div id="fmPhotoError"
                 class="fm-setup-error"
                 role="alert"
                 hidden>
            </div>


            {{-- PROFILE PHOTO FORM --}}

            <form id="fmProfileSetupForm"
                  method="POST"
                  action="{{ route('mechanic.profile.setup.save') }}"
                  enctype="multipart/form-data">

                @csrf

                <div class="fm-photo-section">


                    {{-- CIRCULAR PHOTO PREVIEW --}}

                    <div class="fm-avatar-column">

                        <div class="fm-avatar-frame">

                            <div id="fmAvatarPreview"
                                 class="fm-avatar-preview">

                                <img
                                    id="fmDefaultAvatar"
                                    class="fm-avatar-default"
                                    src="{{ asset('images/default-profile-avatar.svg') }}"
                                    alt="Default profile avatar"
                                    draggable="false"
                                >

                                <img
                                    id="fmSelectedAvatar"
                                    class="fm-avatar-image"
                                    alt="Selected profile photo"
                                    draggable="false"
                                    hidden
                                >

                            </div>

                            <button
                                type="button"
                                id="fmCameraButton"
                                class="fm-camera-button"
                                aria-label="Choose profile photo">

                                <i data-lucide="camera"></i>

                            </button>

                        </div>

                        <span class="fm-avatar-caption">

                            Profile Photo Preview

                        </span>

                    </div>


                    {{-- PHOTO UPLOAD CONTROLS --}}

                    <div class="fm-upload-column">

                        <h3>Upload Profile Photo</h3>

                        <p class="fm-upload-description">

                            Personalize your account and
                            make your profile easier to recognize.

                        </p>

                        <input
                            type="file"
                            name="profile_photo"
                            id="fmProfilePhoto"
                            class="fm-hidden-file"
                            accept="image/jpeg,image/png,image/webp"
                            aria-label="Profile photo"
                        >

                        <button
                            type="button"
                            class="fm-upload-button"
                            id="fmUploadButton">

                            <i data-lucide="upload"></i>

                            Choose Profile Photo

                        </button>

                        <div class="fm-file-display">

                            <i data-lucide="image"></i>

                            <span
                                id="fmFileName"
                                class="fm-file-name">

                                No file selected

                            </span>

                            <button
                                type="button"
                                id="fmRemovePhoto"
                                class="fm-remove-photo"
                                aria-label="Remove selected photo"
                                hidden>

                                <i data-lucide="x"></i>

                            </button>

                        </div>

                        <p class="fm-file-requirements">

                            <i data-lucide="info"></i>

                            JPG, PNG or WEBP. Maximum 5 MB.

                        </p>

                    </div>

                </div>


                {{-- PHOTO POSITION AND ZOOM --}}

                <div class="fm-preview-controls">

                    <div class="fm-preview-information">

                        <i data-lucide="scan"></i>

                        <div>

                            <strong>

                                Adjust your photo

                            </strong>

                            <p>

                                Drag the image to position it.
                                Use the slider to adjust the zoom.

                            </p>

                        </div>

                    </div>

                    <div class="fm-zoom-controls">

                        <div class="fm-zoom-heading">

                            <label for="fmZoom">

                                Zoom

                            </label>

                            <span
                                id="fmZoomValue"
                                class="fm-zoom-value">

                                100%

                            </span>

                        </div>

                        <div class="fm-zoom-slider">

                            <i data-lucide="zoom-out"></i>

                            <input
                                type="range"
                                id="fmZoom"
                                min="1"
                                max="3"
                                step="0.05"
                                value="1"
                                disabled
                            >

                            <i data-lucide="zoom-in"></i>

                        </div>

                        <button
                            type="button"
                            id="fmResetPhoto"
                            class="fm-reset-button"
                            disabled>

                            Reset adjustments

                        </button>

                    </div>

                </div>


                {{-- ACTION BUTTONS --}}

                <div class="fm-setup-actions">

                    <button
                        type="submit"
                        name="choice"
                        value="skip"
                        id="fmSkipButton"
                        class="fm-skip-button"
                        formnovalidate>

                        Skip for Now

                    </button>

                    <button
                        type="submit"
                        name="choice"
                        value="save"
                        id="fmSaveButton"
                        class="fm-save-button"
                        disabled>

                        <span id="fmSaveText">

                            Save and Continue

                        </span>

                        <i data-lucide="arrow-right"></i>

                    </button>

                </div>

            </form>

        </div>


        {{-- RIGHT FIXMOTO BRANDING PANEL --}}

        <aside class="fm-brand-panel">

            <div class="fm-brand-content">

                <img
                    class="fm-brand-logo"
                    src="{{ asset('images/fixmoto-sidebar-logo.png') }}?v=1"
                    alt="FixMoto"
                >

                <div class="fm-brand-tagline">

                    GPS-Based Mechanic
                    Dispatch Platform

                </div>

                <div class="fm-brand-line"></div>

                <h3>

                    Your next service starts here.

                </h3>

                <p class="fm-brand-description">

                    Manage your shop, connect with nearby
                    riders, and provide roadside assistance
                    through one reliable platform.

                </p>


                <div class="fm-brand-features">

                    <div class="fm-brand-feature">

                        <div class="fm-brand-feature-icon">

                            <i data-lucide="map-pin"></i>

                        </div>

                        <span>

                            Connect with nearby riders

                        </span>

                    </div>

                    <div class="fm-brand-feature">

                        <div class="fm-brand-feature-icon">

                            <i data-lucide="wrench"></i>

                        </div>

                        <span>

                            Manage service requests

                        </span>

                    </div>

                    <div class="fm-brand-feature">

                        <div class="fm-brand-feature-icon">

                            <i data-lucide="users"></i>

                        </div>

                        <span>

                            Organize your mechanic team

                        </span>

                    </div>

                    <div class="fm-brand-feature">

                        <div class="fm-brand-feature-icon">

                            <i data-lucide="shield-check"></i>

                        </div>

                        <span>

                            Verified mechanic account

                        </span>

                    </div>

                </div>


                <div class="fm-brand-footer">

                    Built for mechanics.
                    Designed for better roadside assistance.

                </div>

            </div>

        </aside>

    </section>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById(
        'fmProfileSetupForm'
    );

    const fileInput = document.getElementById(
        'fmProfilePhoto'
    );

    const uploadButton = document.getElementById(
        'fmUploadButton'
    );

    const cameraButton = document.getElementById(
        'fmCameraButton'
    );

    const preview = document.getElementById(
        'fmAvatarPreview'
    );

    const defaultAvatar = document.getElementById(
        'fmDefaultAvatar'
    );

    const selectedAvatar = document.getElementById(
        'fmSelectedAvatar'
    );

    const fileName = document.getElementById(
        'fmFileName'
    );

    const removeButton = document.getElementById(
        'fmRemovePhoto'
    );

    const zoomSlider = document.getElementById(
        'fmZoom'
    );

    const zoomValue = document.getElementById(
        'fmZoomValue'
    );

    const resetButton = document.getElementById(
        'fmResetPhoto'
    );

    const saveButton = document.getElementById(
        'fmSaveButton'
    );

    const skipButton = document.getElementById(
        'fmSkipButton'
    );

    const saveText = document.getElementById(
        'fmSaveText'
    );

    const errorBox = document.getElementById(
        'fmPhotoError'
    );


    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    const maximumSize = 5 * 1024 * 1024;

    let originalFile = null;
    let objectUrl = null;

    let imageWidth = 0;
    let imageHeight = 0;

    let zoom = 1;
    let positionX = 0;
    let positionY = 0;

    let dragging = false;
    let startX = 0;
    let startY = 0;

    let submitting = false;
    let selectionVersion = 0;


    // SHOW VALIDATION ERROR

    function showError(message) {

        errorBox.textContent = message;

        errorBox.hidden = false;

    }


    // HIDE VALIDATION ERROR

    function hideError() {

        errorBox.textContent = '';

        errorBox.hidden = true;

    }


    // OPEN FILE SELECTOR

    uploadButton.addEventListener('click', function () {

        fileInput.click();

    });

    cameraButton.addEventListener('click', function () {

        fileInput.click();

    });


    // COMPUTE IMAGE SIZE FOR CIRCULAR PREVIEW

    function getImageDimensions() {

        const size = preview.clientWidth;

        const baseScale = Math.max(
            size / imageWidth,
            size / imageHeight
        );

        return {
            width: imageWidth * baseScale * zoom,
            height: imageHeight * baseScale * zoom,
            size: size
        };

    }


    // PREVENT EMPTY AREAS WHEN DRAGGING

    function constrainPosition() {

        if (!originalFile || !imageWidth || !imageHeight) {
            return;
        }

        const dimensions = getImageDimensions();

        const limitX = Math.max(
            0,
            (dimensions.width - dimensions.size) / 2
        );

        const limitY = Math.max(
            0,
            (dimensions.height - dimensions.size) / 2
        );

        positionX = Math.max(
            -limitX,
            Math.min(limitX, positionX)
        );

        positionY = Math.max(
            -limitY,
            Math.min(limitY, positionY)
        );

    }


    // UPDATE IMAGE PREVIEW

    function updatePreview() {

        if (!originalFile || !imageWidth || !imageHeight) {
            return;
        }

        constrainPosition();

        const dimensions = getImageDimensions();

        selectedAvatar.style.width =
            dimensions.width + 'px';

        selectedAvatar.style.height =
            dimensions.height + 'px';

        selectedAvatar.style.transform =
            'translate(-50%, -50%) translate(' +
            positionX + 'px, ' +
            positionY + 'px)';

        zoomValue.textContent =
            Math.round(zoom * 100) + '%';

    }


    // RESET PHOTO POSITION AND ZOOM

    function resetAdjustments() {

        zoom = 1;

        positionX = 0;

        positionY = 0;

        zoomSlider.value = '1';

        zoomValue.textContent = '100%';

        updatePreview();

    }


    // REMOVE CURRENT PHOTO

    function clearPhoto() {

        selectionVersion++;

        if (objectUrl) {

            URL.revokeObjectURL(objectUrl);

            objectUrl = null;

        }

        originalFile = null;

        imageWidth = 0;

        imageHeight = 0;

        fileInput.value = '';

        selectedAvatar.hidden = true;

        selectedAvatar.removeAttribute('src');

        defaultAvatar.hidden = false;

        preview.classList.remove(
            'has-image',
            'is-dragging'
        );

        fileName.textContent = 'No file selected';

        removeButton.hidden = true;

        zoomSlider.disabled = true;

        resetButton.disabled = true;

        saveButton.disabled = true;

        dragging = false;

        resetAdjustments();

    }


    // VALIDATE AND DISPLAY SELECTED IMAGE

    fileInput.addEventListener('change', function () {

        hideError();

        const file = fileInput.files[0];

        if (!file) {

            clearPhoto();

            return;

        }

        if (!allowedTypes.includes(file.type)) {

            clearPhoto();

            showError(
                'Please upload a JPG, PNG, or WEBP image.'
            );

            return;

        }

        if (file.size > maximumSize) {

            clearPhoto();

            showError(
                'The selected photo must be 5 MB or smaller.'
            );

            return;

        }

        const currentVersion = ++selectionVersion;

        if (objectUrl) {

            URL.revokeObjectURL(objectUrl);

        }

        saveButton.disabled = true;

        originalFile = file;

        imageWidth = 0;

        imageHeight = 0;

        objectUrl = URL.createObjectURL(file);

        const loader = new Image();

        loader.onload = function () {

            if (currentVersion !== selectionVersion) {
                return;
            }

            imageWidth = loader.naturalWidth;

            imageHeight = loader.naturalHeight;

            selectedAvatar.src = objectUrl;

            selectedAvatar.hidden = false;

            defaultAvatar.hidden = true;

            preview.classList.add('has-image');

            fileName.textContent = file.name;

            removeButton.hidden = false;

            zoomSlider.disabled = false;

            resetButton.disabled = false;

            saveButton.disabled = false;

            resetAdjustments();

        };

        loader.onerror = function () {

            if (currentVersion !== selectionVersion) {
                return;
            }

            clearPhoto();

            showError(
                'Unable to open this image. Please choose another photo.'
            );

        };

        loader.src = objectUrl;

    });


    // REMOVE PHOTO BUTTON

    removeButton.addEventListener('click', function () {

        clearPhoto();

        hideError();

    });


    // ZOOM SLIDER

    zoomSlider.addEventListener('input', function () {

        zoom = Number(this.value);

        updatePreview();

    });


    // RESET ADJUSTMENTS BUTTON

    resetButton.addEventListener('click', function () {

        resetAdjustments();

    });


    // START DRAGGING THE IMAGE

    preview.addEventListener('pointerdown', function (event) {

        if (!originalFile || !imageWidth || submitting) {
            return;
        }

        if (event.pointerType === 'mouse' && event.button !== 0) {
            return;
        }

        event.preventDefault();

        dragging = true;

        startX = event.clientX - positionX;

        startY = event.clientY - positionY;

        preview.classList.add('is-dragging');

        preview.setPointerCapture(event.pointerId);

    });


    // MOVE IMAGE INSIDE CIRCULAR PREVIEW

    preview.addEventListener('pointermove', function (event) {

        if (!dragging) {
            return;
        }

        positionX = event.clientX - startX;

        positionY = event.clientY - startY;

        updatePreview();

    });


    // STOP DRAGGING

    function stopDragging(event) {

        dragging = false;

        preview.classList.remove('is-dragging');

        if (preview.hasPointerCapture(event.pointerId)) {

            preview.releasePointerCapture(event.pointerId);

        }

    }

    preview.addEventListener(
        'pointerup',
        stopDragging
    );

    preview.addEventListener(
        'pointercancel',
        stopDragging
    );

    preview.addEventListener(
        'lostpointercapture',
        function () {

            dragging = false;

            preview.classList.remove('is-dragging');

        }
    );


    // RESPONSIVE IMAGE PREVIEW

    window.addEventListener('resize', function () {

        updatePreview();

    });


    // CREATE THE FINAL CROPPED PROFILE PHOTO

    function createCroppedPhoto() {

        return new Promise(function (resolve, reject) {

            const dimensions = getImageDimensions();

            const outputSize = 600;

            if (!dimensions.size) {

                reject(
                    new Error('The photo preview is unavailable.')
                );

                return;

            }

            const ratio = outputSize / dimensions.size;

            const canvas = document.createElement('canvas');

            canvas.width = outputSize;

            canvas.height = outputSize;

            const context = canvas.getContext('2d');

            if (!context) {

                reject(
                    new Error('Unable to process the photo.')
                );

                return;

            }

            context.fillStyle = '#ffffff';

            context.fillRect(
                0,
                0,
                outputSize,
                outputSize
            );

            const drawWidth = dimensions.width * ratio;

            const drawHeight = dimensions.height * ratio;

            const drawX =
                (outputSize - drawWidth) / 2 +
                positionX * ratio;

            const drawY =
                (outputSize - drawHeight) / 2 +
                positionY * ratio;

            try {

                context.drawImage(
                    selectedAvatar,
                    drawX,
                    drawY,
                    drawWidth,
                    drawHeight
                );

            } catch (error) {

                reject(error);

                return;

            }

            canvas.toBlob(function (blob) {

                if (!blob) {

                    reject(
                        new Error('Unable to process the photo.')
                    );

                    return;

                }

                const croppedFile = new File(
                    [blob],
                    'profile-photo.jpg',
                    {
                        type: 'image/jpeg'
                    }
                );

                resolve(croppedFile);

            }, 'image/jpeg', 0.92);

        });

    }


    // SAVE OR SKIP ACCOUNT SETUP

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (submitting) {
            return;
        }

        hideError();

        const submitter = event.submitter;

        const choice = submitter
            ? submitter.value
            : 'save';


        // SKIP PHOTO UPLOAD

        if (choice === 'skip') {

            submitting = true;

            fileInput.disabled = true;

            skipButton.disabled = true;

            saveButton.disabled = true;

            const hiddenChoice =
                document.createElement('input');

            hiddenChoice.type = 'hidden';

            hiddenChoice.name = 'choice';

            hiddenChoice.value = 'skip';

            form.appendChild(hiddenChoice);

            skipButton.textContent = 'Continuing...';

            HTMLFormElement.prototype.submit.call(form);

            return;

        }


        // VALIDATE IMAGE BEFORE SAVING

        if (!originalFile || !imageWidth || !imageHeight) {

            showError(
                'Choose a profile photo or select Skip for Now.'
            );

            return;

        }

        submitting = true;

        saveButton.disabled = true;

        skipButton.disabled = true;

        uploadButton.disabled = true;

        cameraButton.disabled = true;

        removeButton.disabled = true;

        zoomSlider.disabled = true;

        resetButton.disabled = true;

        saveText.textContent = 'Saving profile...';

        try {

            const croppedFile = await createCroppedPhoto();

            const transfer = new DataTransfer();

            transfer.items.add(croppedFile);

            fileInput.files = transfer.files;

            const hiddenChoice =
                document.createElement('input');

            hiddenChoice.type = 'hidden';

            hiddenChoice.name = 'choice';

            hiddenChoice.value = 'save';

            form.appendChild(hiddenChoice);

            HTMLFormElement.prototype.submit.call(form);

        } catch (error) {

            console.error(error);

            submitting = false;

            saveButton.disabled = false;

            skipButton.disabled = false;

            uploadButton.disabled = false;

            cameraButton.disabled = false;

            removeButton.disabled = false;

            zoomSlider.disabled = false;

            resetButton.disabled = false;

            saveText.textContent = 'Save and Continue';

            showError(
                'Unable to save the photo. Please try again.'
            );

        }

    });


    // INITIALIZE LUCIDE ICONS

    if (window.lucide) {

        window.lucide.createIcons();

    }

});
</script>

@endsection