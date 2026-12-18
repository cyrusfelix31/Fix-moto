<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        FM-INV-{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}
        - FixMoto
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            background: #f3f4f6;
            color: #171717;
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            max-width: 780px;
            margin: 0 auto 18px;
        }

        .toolbar a,
        .toolbar button {
            padding: 11px 18px;
            background: #c50912;
            color: white;
            border: 0;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .invoice {
            max-width: 780px;
            margin: auto;
            padding: 38px;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            background: white;
        }

        .header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 3px solid #c50912;
            padding-bottom: 22px;
        }

        .brand {
            font-size: 32px;
            font-weight: 900;
            color: #c50912;
            font-style: italic;
        }

        .heading {
            font-size: 21px;
            font-weight: bold;
            margin: 0;
        }

        .muted {
            font-size: 12px;
            color: #64748b;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin: 26px 0;
        }

        .details div {
            overflow-wrap: anywhere;
        }

        .label {
            display: block;
            color: #64748b;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
        }

        th {
            background: #f3f4f6;
            text-align: left;
            font-size: 12px;
            padding: 12px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        .amount {
            text-align: right;
            white-space: nowrap;
        }

        .total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px;
            margin-top: 18px;
            background: #fff1f2;
            border-radius: 9px;
            font-weight: bold;
        }

        .total strong {
            color: #c50912;
            font-size: 25px;
        }

        .notes {
            margin-top: 25px;
            overflow-wrap: anywhere;
        }

        .notice {
            margin-top: 25px;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
            color: #64748b;
            font-size: 12px;
        }

        @media(max-width: 550px) {

            .invoice {
                padding: 19px;
            }

            .details {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .total strong {
                font-size: 20px;
            }

        }

        @page {
            size: A4;
            margin: 15mm;
        }

        @media print {

            body {
                padding: 0;
                background: white;
            }

            .toolbar {
                display: none !important;
            }

            .invoice {
                border: 0;
                padding: 0;
                max-width: none;
            }

            tr,
            .total,
            .header {
                break-inside: avoid;
            }

        }

    </style>

</head>

<body>

<div class="toolbar">

    <a href="{{ route($role . '.invoices') }}">
        Back to Payment
    </a>

    <button type="button" onclick="window.print()">
        Print / Save as PDF
    </button>

</div>

<main class="invoice">

    <header class="header">

        <div>
            <div class="brand">FixMoto</div>
            <div class="muted">Vehicle Repair Services</div>
        </div>

        <div>

            <h1 class="heading">PAYMENT INVOICE</h1>

            <div>
                FM-INV-{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}
            </div>

            <div class="muted">
                {{ \Illuminate\Support\Carbon::parse($invoice->created_at)->timezone('Asia/Manila')->format('M d, Y') }}
            </div>

        </div>

    </header>

    <section class="details">

        <div>

            <span class="label">Issued by</span>

            <strong>{{ $invoice->shop_name }}</strong>

            <div>{{ $invoice->shop_address }}</div>

        </div>

        <div>

            <span class="label">Billed to</span>

            <strong>{{ $invoice->rider_name }}</strong>

        </div>

        <div>

            <span class="label">Service Reference</span>

            {{ $invoice->service_reference }}

        </div>

        <div>

            <span class="label">Service Type</span>

            {{ $invoice->source_type === 'request' ? 'Request Help' : 'Appointment' }}

        </div>

        <div>

            <span class="label">Vehicle</span>

            {{ $invoice->vehicle_name }}

        </div>

        <div>

            <span class="label">Completed Service</span>

            {{ $invoice->services }}

        </div>

    </section>

    <table>

        <thead>
            <tr>
                <th>Description</th>
                <th class="amount">Amount (PHP)</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>Labor Fee</td>
                <td class="amount">
                    &#8369;{{ number_format($invoice->labor_cents / 100, 2) }}
                </td>
            </tr>

            <tr>
                <td>Parts and Materials</td>
                <td class="amount">
                    &#8369;{{ number_format($invoice->parts_cents / 100, 2) }}
                </td>
            </tr>

            <tr>
                <td>Other Fees</td>
                <td class="amount">
                    &#8369;{{ number_format($invoice->other_cents / 100, 2) }}
                </td>
            </tr>

        </tbody>

    </table>

    <div class="total">

        <span>Total Amount Due</span>

        <strong>
            &#8369;{{ number_format($invoice->total_cents / 100, 2) }}
        </strong>

    </div>

    @if($invoice->notes)

        <section class="notes">

            <span class="label">Charge Details</span>

            {!! nl2br(e($invoice->notes)) !!}

        </section>

    @endif

    <footer class="notice">

        This document records vehicle service charges only.
        Payment is arranged directly with the mechanic shop.

        It is not proof of payment or an official tax invoice.

    </footer>

</main>

</body>
</html>