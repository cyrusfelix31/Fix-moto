
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>FixMoto Appointment Report</title>

    <style>
        body {
            font: 13px Arial, sans-serif;
            color: #222;
            margin: 24px;
        }

        h1 {
            color: #b90000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            text-align: left;
            padding: 8px;
            vertical-align: top;
        }

        th {
            background: #eee;
        }

        @@page {
            size: A4 landscape;
            margin: 12mm;
        }

        @@media print {

            button {
                display: none;
            }

            thead {
                display: table-header-group;
            }

            tr {
                break-inside: avoid;
            }

        }
    </style>

</head>

<body>

    <button onclick="window.print()">
        Print / Save as PDF
    </button>

    <h1>
        FixMoto Appointment Report
    </h1>

    <p>

        Calapan City

        · {{ now('Asia/Manila')->format('M d, Y h:i A') }}

        · {{ $records->count() }} matching records

    </p>

    <p>

        Status: {{ request('status') ?: 'All' }}

        |

        Search: {{ request('search') ?: 'All records' }}

    </p>

    <table>

        <thead>

            <tr>

                <th>Reference</th>

                <th>Schedule (PHT)</th>

                <th>Rider / Vehicle</th>

                <th>Shop</th>

                <th>Mechanic</th>

                <th>Services</th>

                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @forelse($records as $a)

                <tr>

                    <td>

                        {{ $a->reference }}

                    </td>

                    <td>

                        {{ $a->scheduled_at->format('M d, Y h:i A') }}

                    </td>

                    <td>

                        {{ $a->rider?->name }}

                        /

                        {{ $a->vehicle?->brand }}

                        {{ $a->vehicle?->model }}

                    </td>

                    <td>

                        {{ $a->shop?->shop_name }}

                    </td>

                    <td>

                        {{ $a->member?->name ?? 'Not assigned' }}

                    </td>

                    <td>

                        {{ implode(
                            ', ',
                            array_map(
                                fn ($s) =>
                                    \App\Services\ShopServiceCatalog::label($s),
                                $a->services
                            )
                        ) }}

                    </td>

                    <td>

                        {{ ucfirst(str_replace('_', ' ', $a->status)) }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7">

                        No matching records.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</body>

</html>
