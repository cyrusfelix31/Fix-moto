
@php
    $qualifiedMechanics =
        $qualifiedMechanicsByOffer[$offer->id]
        ?? collect();
@endphp

<style>
    .fm-qualified-picker {
        display: grid;
        gap: 12px;
        width: 100%;
        min-width: 0;
        margin: 16px 0;
        padding: 16px;
        border: 1px solid #dedede;
        border-radius: 12px;
        background: #f8f9fa;
    }

    .fm-picker-heading {
        font-size: 16px;
        font-weight: 750;
        color: #171717;
        padding: 0 6px;
    }

    .fm-picker-description {
        margin: 0;
        color: #62666d;
        font-size: 13px;
        line-height: 1.6;
    }

    .fm-qualified-option {
        display: flex !important;
        align-items: center;
        gap: 12px;
        padding: 14px;
        background: #ffffff;
        border: 1px solid #dedede;
        border-radius: 11px;
        cursor: pointer;
        transition: background .15s, border-color .15s;
    }

    .fm-qualified-option:hover {
        border-color: #dc2626;
    }

    .fm-qualified-option:has(input:checked) {
        border-color: #dc2626;
        background: #fff1f1;
    }

    .fm-qualified-option input[type="radio"] {
        width: 19px !important;
        height: 19px !important;
        min-height: 0 !important;
        flex-shrink: 0;
        padding: 0;
        margin: 0;
        accent-color: #dc2626;
    }

    .fm-qualified-avatar {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background: #eeeeef;
        overflow: hidden;
        flex-shrink: 0;
    }

    .fm-qualified-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .fm-qualified-avatar svg {
        width: 23px;
        height: 23px;
        color: #62666d;
    }

    .fm-qualified-details {
        display: grid;
        gap: 5px;
        flex: 1;
        min-width: 0;
    }

    .fm-qualified-details strong {
        font-size: 14px;
        font-weight: 700;
        color: #171717;
        overflow-wrap: anywhere;
    }

    .fm-qualified-specializations {
        font-size: 12px;
        font-weight: 400;
        color: #62666d;
        overflow-wrap: anywhere;
        line-height: 1.5;
    }

    .fm-qualified-status {
        color: #15803d;
        font-size: 12px;
        font-weight: 650;
    }

    .fm-picker-empty {
        padding: 14px;
        border: 1px solid #fed7aa;
        border-radius: 10px;
        background: #fff7ed;
        color: #92400e;
        font-size: 13px;
        line-height: 1.6;
    }

    .fm-picker-count {
        font-size: 12px;
        color: #62666d;
    }

    .fm-accept-offer-form {
        width: 100%;
    }

    .fm-accept-offer-form button:disabled {
        opacity: .55;
        cursor: not-allowed;
    }
</style>

<fieldset class="fm-qualified-picker">

    <legend class="fm-picker-heading">
        Assign Mechanic
    </legend>

    <p class="fm-picker-description">
        Choose the mechanic you want to send to the rider.
        Only available mechanics who specialize in all
        requested services are displayed.
    </p>

    @forelse($qualifiedMechanics as $member)

        <label class="fm-qualified-option">

            <input
                type="radio"
                name="mechanic_shop_member_id"
                value="{{ $member->id }}"
                data-qualified-mechanic
                required>

            <span class="fm-qualified-avatar">

                @if($member->profile_picture)

                    <img
                        src="{{ route(
                            'mechanic.shop-profile.members.photo',
                            $member
                        ) }}"
                        alt="Mechanic profile picture">

                @else

                    <i data-lucide="user-round"></i>

                @endif

            </span>

            <span class="fm-qualified-details">

                <strong>{{ $member->name }}</strong>

                <span class="fm-qualified-specializations">
                    {{ $member->specialization }}
                </span>

                @if($member->years_of_experience !== null)

                    <span class="fm-qualified-specializations">

                        {{ $member->years_of_experience }}
                        year(s) of experience

                    </span>

                @endif

                <span class="fm-qualified-status">
                    Available · Qualified
                </span>

            </span>

        </label>

    @empty

        <div class="fm-picker-empty">

            No qualified mechanic is currently available
            for this request.

            FixMoto will continue searching for another
            qualified shop.

        </div>

    @endforelse

    <span class="fm-picker-count">

        {{ $qualifiedMechanics->count() }}

        {{ $qualifiedMechanics->count() === 1
            ? 'qualified mechanic'
            : 'qualified mechanics' }}

        available

    </span>

</fieldset>
