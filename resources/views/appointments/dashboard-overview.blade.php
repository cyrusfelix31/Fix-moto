<style>

.fm-appointment-overview {
    margin: 20px 0;
    padding: 22px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    min-width: 0;
}

.fm-appointment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 20px;
}

.fm-appointment-header h2 {
    margin: 0;
    color: #171717;
    font-size: 19px;
    font-weight: 750;
}

.fm-appointment-header p {
    margin: 5px 0 0;
    color: #737373;
    font-size: 13px;
}

.fm-appointment-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 12px;
}

.fm-appointment-card {
    padding: 16px;
    background: #fafafa;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    min-width: 0;
}

.fm-appointment-icon {
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    border-radius: 10px;
    margin-bottom: 12px;
}

.fm-appointment-label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #666;
    margin-bottom: 8px;
}

.fm-appointment-value {
    display: block;
    font-size: 28px;
    font-weight: 800;
}

.fm-appointment-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 15px;
    color: #c90000 !important;
    background: #ffffff;
    border: 1px solid #fecaca;
    border-radius: 9px;
    text-decoration: none !important;
    font-size: 13px;
    font-weight: 700;
}

.fm-appointment-link:hover {
    background: #fff1f1;
}

@@media (max-width: 1100px) {

    .fm-appointment-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

}

@@media (max-width: 600px) {

    .fm-appointment-overview {
        padding: 14px;
    }

    .fm-appointment-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .fm-appointment-card {
        padding: 12px;
    }

    .fm-appointment-value {
        font-size: 24px;
    }

    .fm-appointment-link {
        width: 100%;
    }

}

</style>

@php

    $appointmentCards = [

        [
            'key' => 'pending',
            'label' => 'Pending Confirmation',
            'icon' => 'clock',
            'color' => '#b45309',
            'background' => '#fef3c7',
        ],

        [
            'key' => 'confirmed',
            'label' => 'Confirmed',
            'icon' => 'calendar-check',
            'color' => '#15803d',
            'background' => '#dcfce7',
        ],

        [
            'key' => 'active',
            'label' => 'In Progress',
            'icon' => 'wrench',
            'color' => '#2563eb',
            'background' => '#dbeafe',
        ],

        [
            'key' => 'completed',
            'label' => 'Completed',
            'icon' => 'circle-check',
            'color' => '#15803d',
            'background' => '#dcfce7',
        ],

        [
            'key' => 'closed',
            'label' => 'Closed / Missed',
            'icon' => 'calendar-x',
            'color' => '#b91c1c',
            'background' => '#fee2e2',
        ],

    ];

@endphp

<section class="fm-appointment-overview">

    <div class="fm-appointment-header">

        <div>

            <h2>
                {{ $appointmentRoute === 'rider.appointments'
                    ? 'My Appointment Overview'
                    : 'Appointment Overview' }}
            </h2>

            <p>
                {{ $appointmentRoute === 'rider.appointments'
                    ? 'Monitor your own scheduled vehicle repairs.'
                    : 'Monitor scheduled vehicle repairs.' }}
            </p>

        </div>

        <a
            class="fm-appointment-link"
            href="{{ $appointmentRoute === 'rider.appointments'
                ? route('rider.history', ['type' => 'appointment'])
                : route($appointmentRoute) }}"
        >
            {{ $appointmentRoute === 'rider.appointments'
                ? 'View My Appointments'
                : 'View Appointments' }}
        </a>

    </div>

    <div class="fm-appointment-grid">

        @foreach($appointmentCards as $card)

            <div class="fm-appointment-card">

                <div
                    class="fm-appointment-icon"
                    style="
                        color:{{ $card['color'] }};
                        background:{{ $card['background'] }};
                    "
                >

                    <i data-lucide="{{ $card['icon'] }}"></i>

                </div>

                <span class="fm-appointment-label">
                    {{ $card['label'] }}
                </span>

                <strong
                    class="fm-appointment-value"
                    style="color:{{ $card['color'] }}"
                >
                    {{ $appointmentOverview[$card['key']] ?? 0 }}
                </strong>

            </div>

        @endforeach

    </div>

</section>