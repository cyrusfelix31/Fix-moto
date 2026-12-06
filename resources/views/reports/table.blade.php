<div class="report-table">

    <table>

        <thead>

            <tr>

                <th>Reference / Date</th>

                <th>Rider</th>

                <th>Shop / Mechanic</th>

                <th>Barangay / City</th>

                <th>Vehicle</th>

                <th>Service / Specialization</th>

                <th>Accommodation</th>

                <th>Service Status</th>

                <th>Response Time</th>

                <th>Mechanic Waiting Time</th>

            </tr>

        </thead>

        <tbody>

            @forelse($records as $row)

                @php

                    $accommodation = strtolower(
                        $row['accommodation'] ?? 'pending'
                    );

                    $serviceStatus = strtolower(
                        $row['status'] ?? ''
                    );

                    $serviceClass = match ($serviceStatus) {

                        'completed' => 'completed',

                        'cancelled' => 'cancelled',

                        'pending' => 'pending',

                        'accepted',
                        'on the way',
                        'arrived',
                        'diagnosing',
                        'repairing',
                        'repair in progress',
                        'in progress' => 'in-progress',

                        default => '',

                    };

                @endphp

                <tr>

                    {{-- REFERENCE AND DATE --}}

                    <td>

                        @if(
                            $role === 'rider'
                            && empty($filters['print'])
                            && \Illuminate\Support\Facades\Route::has(
                                'rider.requests.show'
                            )
                        )

                            <a
                                href="{{ route(
                                    'rider.requests.show',
                                    $row['id']
                                ) }}"
                            >

                                {{ $row['reference'] ?? '—' }}

                            </a>

                        @else

                            <strong>

                                {{ $row['reference'] ?? '—' }}

                            </strong>

                        @endif

                        <span class="report-secondary">

                            {{ $row['date'] ?? 'Not recorded' }}

                        </span>

                    </td>

                    {{-- RIDER --}}

                    <td>

                        <strong>

                            {{ $row['rider'] ?? 'Unknown' }}

                        </strong>

                    </td>

                    {{-- MECHANIC SHOP --}}

                    <td>

                        <strong>

                            {{ $row['shop'] ?? 'Unassigned' }}

                        </strong>

                        <span class="report-secondary">

                            Mechanic:

                            {{ $row['member'] ?? '—' }}

                        </span>

                    </td>

                    {{-- BARANGAY AND CITY --}}

                    <td>

                        <strong>

                            {{ $row['barangay'] ?? 'Unmatched' }}

                        </strong>

                        <span class="report-secondary">

                            {{ $row['city'] ?? 'Not recorded' }}

                        </span>

                    </td>

                    {{-- VEHICLE --}}

                    <td>

                        {{ $row['vehicle'] ?? 'Unknown' }}

                    </td>

                    {{-- SERVICE AND SPECIALIZATION --}}

                    <td>

                        <strong>

                            {{ $row['services'] ?? 'Not recorded' }}

                        </strong>

                        <span class="report-secondary">

                            Specialization:

                            {{ $row['specialization'] ?? '—' }}

                        </span>

                    </td>

                    {{-- ACCOMMODATION --}}

                    <td>

                        <span class="report-status {{ $accommodation }}">

                            {{ ucfirst($accommodation) }}

                        </span>

                    </td>

                    {{-- SERVICE STATUS --}}

                    <td>

                        <span class="report-status {{ $serviceClass }}">

                            {{ $row['status'] ?? 'Not recorded' }}

                        </span>

                    </td>

                    {{-- RESPONSE TIME --}}

                    <td>

                        @if(
                            isset($row['response'])
                            && is_numeric($row['response'])
                            && $row['response'] >= 0
                        )

                            @php

                                $response = (int) $row['response'];

                                $responseHours = intdiv(
                                    $response,
                                    3600
                                );

                                $responseMinutes = intdiv(
                                    $response % 3600,
                                    60
                                );

                                $responseSeconds = $response % 60;

                            @endphp

                            <strong>

                                @if($responseHours > 0)

                                    {{ $responseHours }}h

                                @endif

                                {{ $responseMinutes }}m

                                {{ $responseSeconds }}s

                            </strong>

                        @else

                            <span class="report-secondary">

                                Not recorded

                            </span>

                        @endif

                    </td>

                    {{-- MECHANIC WAITING TIME --}}

                    <td>

                        @if(
                            isset($row['wait'])
                            && is_numeric($row['wait'])
                            && $row['wait'] >= 0
                        )

                            @php

                                $wait = (int) $row['wait'];

                                $waitHours = intdiv(
                                    $wait,
                                    3600
                                );

                                $waitMinutes = intdiv(
                                    $wait % 3600,
                                    60
                                );

                                $waitSeconds = $wait % 60;

                            @endphp

                            <strong>

                                @if($waitHours > 0)

                                    {{ $waitHours }}h

                                @endif

                                {{ $waitMinutes }}m

                                {{ $waitSeconds }}s

                            </strong>

                        @else

                            <span class="report-secondary">

                                Not recorded

                            </span>

                        @endif

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="10" class="report-empty">

                        <strong>

                            No service records found

                        </strong>

                        No records match your selected filters.

                        <br>

                        Try selecting another date range or
                        resetting the filters.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>