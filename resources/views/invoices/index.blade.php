@extends($role === 'admin' ? 'admin.layouts.app' : 'layouts.app')

@section('title', 'Payment - FixMoto')

@section('page_title', 'Payment')

@section('content')

<style>

.fm-invoices {
    display: grid;
    gap: 20px;
    min-width: 0;
}

.fm-invoices * {
    box-sizing: border-box;
}

.fm-invoice-panel {
    padding: 24px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
}

.fm-invoice-panel h2 {
    font-size: 20px;
    font-weight: 800;
    margin: 0 0 7px;
    color: #171717;
}

.fm-invoice-panel p {
    font-size: 13px;
    color: #64748b;
    line-height: 1.6;
    margin: 0 0 16px;
}

.fm-invoice-form {
    display: grid;
    gap: 18px;
    margin-top: 20px;
}

.fm-invoice-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.fm-invoice-field {
    display: grid;
    gap: 7px;
    min-width: 0;
}

.fm-invoice-field label {
    color: #334155;
    font-weight: 700;
    font-size: 13px;
}

.fm-invoice-field input,
.fm-invoice-field select,
.fm-invoice-field textarea {
    width: 100%;
    min-width: 0;
    padding: 12px;
    border: 1px solid #d1d5db;
    border-radius: 9px;
    color: #171717;
    background: white;
    font-size: 14px;
}

.fm-invoice-field input:focus,
.fm-invoice-field select:focus,
.fm-invoice-field textarea:focus {
    outline: 2px solid #fecdd3;
    border-color: #c50912;
}

.fm-invoice-total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 18px;
    background: #fff5f5;
    border: 1px solid #fecdd3;
    border-radius: 11px;
    color: #991b1b;
    font-weight: 700;
}

.fm-invoice-total output {
    font-size: 24px;
    font-weight: 800;
}

.fm-invoice-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 18px;
    color: white !important;
    background: #c50912;
    border: 0;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.fm-invoice-btn:hover {
    background: #a50810;
}

.fm-invoice-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    padding: 18px 0;
    border-bottom: 1px solid #e5e7eb;
}

.fm-invoice-row:last-child {
    border-bottom: 0;
}

.fm-invoice-row strong {
    color: #171717;
    font-size: 15px;
}

.fm-invoice-meta {
    color: #64748b;
    font-size: 12px;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.fm-invoice-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 14px;
}

.fm-invoice-amount {
    font-size: 18px;
    font-weight: 800;
    color: #c50912;
}

.fm-invoice-error {
    color: #b91c1c;
    background: #fef2f2;
    border-radius: 9px;
    padding: 14px;
    font-size: 13px;
}

.fm-invoice-pager {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 20px;
    font-size: 13px;
    color: #64748b;
}

.fm-invoice-pager a {
    color: #c50912;
    font-weight: 700;
}

@media(max-width: 760px) {

    .fm-invoice-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .fm-invoice-panel {
        padding: 17px;
    }

    .fm-invoice-actions {
        width: 100%;
        justify-content: space-between;
    }

}

</style>

<div class="fm-invoices">

    @if($role === 'mechanic')

        <section class="fm-invoice-panel">

            <h2>Create Payment Invoice</h2>

            <p>
                Issue an invoice for a completed service.
                Enter only the agreed and applicable charges.
            </p>

            @if($errors->any())

                <div class="fm-invoice-error" role="alert">

                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                </div>

            @endif

            @if($completedServices->isNotEmpty())

                <form
                    method="POST"
                    action="{{ route('mechanic.invoices.store') }}"
                    class="fm-invoice-form"
                    id="fm-invoice-form"
                >

                    @csrf

                    <div class="fm-invoice-field">

                        <label for="invoice-source">
                            Completed Service *
                        </label>

                        <select id="invoice-source" name="source" required>

                            <option value="">
                                Select a completed service
                            </option>

                            @foreach($completedServices as $service)

                                <option
                                    value="{{ $service['value'] }}"
                                    @selected(old('source') === $service['value'])
                                >
                                    {{ $service['label'] }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="fm-invoice-grid">

                        <div class="fm-invoice-field">

                            <label for="invoice-labor">
                                Labor Fee (PHP)
                            </label>

                            <input
                                id="invoice-labor"
                                type="number"
                                name="labor"
                                min="0"
                                max="999999.99"
                                step="0.01"
                                value="{{ old('labor', '0.00') }}"
                                required
                            >

                        </div>

                        <div class="fm-invoice-field">

                            <label for="invoice-parts">
                                Parts and Materials (PHP)
                            </label>

                            <input
                                id="invoice-parts"
                                type="number"
                                name="parts"
                                min="0"
                                max="999999.99"
                                step="0.01"
                                value="{{ old('parts', '0.00') }}"
                                required
                            >

                        </div>

                        <div class="fm-invoice-field">

                            <label for="invoice-other">
                                Other Fees (PHP)
                            </label>

                            <input
                                id="invoice-other"
                                type="number"
                                name="other"
                                min="0"
                                max="999999.99"
                                step="0.01"
                                value="{{ old('other', '0.00') }}"
                                required
                            >

                        </div>

                    </div>

                    <div class="fm-invoice-field">

                        <label for="invoice-notes">
                            Charge Details
                        </label>

                        <textarea
                            id="invoice-notes"
                            name="notes"
                            maxlength="2000"
                            rows="3"
                            placeholder="List the parts used, repair details, or additional fees..."
                        >{{ old('notes') }}</textarea>

                    </div>

                    <div class="fm-invoice-total">

                        <span>Total Amount Due</span>

                        <output id="fm-invoice-total">
                            PHP 0.00
                        </output>

                    </div>

                    <p>
                        This invoice records service charges only.
                        No payment will be processed.
                        Review all amounts before issuing the invoice.
                    </p>

                    <button type="submit" class="fm-invoice-btn">

                        <i data-lucide="file-check"></i>

                        Issue Payment Invoice

                    </button>

                </form>

            @else

                <p>
                    No completed services are available for invoicing.
                </p>

            @endif

        </section>

    @endif

    <section class="fm-invoice-panel">

        <h2>
            {{ $role === 'rider' ? 'My Payments' : 'Payment Records' }}
        </h2>

        <p>
            View and print your payment invoices.
        </p>

        @forelse($invoices as $invoice)

            <article class="fm-invoice-row">

                <div>

                    <strong>
                        FM-INV-{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}
                    </strong>

                    <div class="fm-invoice-meta">

                        {{ $invoice->service_reference }}

                        &bull;

                        {{ $invoice->source_type === 'request' ? 'Request Help' : 'Appointment' }}

                        <br>

                        {{ $invoice->vehicle_name }}

                        <br>

                        {{ $role === 'rider' ? $invoice->shop_name : $invoice->rider_name }}

                    </div>

                </div>

                <div class="fm-invoice-actions">

                    <span class="fm-invoice-amount">

                        &#8369;{{ number_format($invoice->total_cents / 100, 2) }}

                    </span>

                    <a
                        href="{{ route($role . '.invoices.show', $invoice->id) }}"
                        class="fm-invoice-btn"
                    >
                        View Payment Details
                    </a>

                </div>

            </article>

        @empty

            <p>No payment invoices have been issued yet.</p>

        @endforelse

        @if($invoices->hasPages())

            <nav class="fm-invoice-pager" aria-label="Invoice pagination">

                @if($invoices->previousPageUrl())
                    <a href="{{ $invoices->previousPageUrl() }}">
                        Previous
                    </a>
                @endif

                <span>
                    Page {{ $invoices->currentPage() }}
                    of {{ $invoices->lastPage() }}
                </span>

                @if($invoices->nextPageUrl())
                    <a href="{{ $invoices->nextPageUrl() }}">
                        Next
                    </a>
                @endif

            </nav>

        @endif

    </section>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('fm-invoice-form');

    if (!form) return;

    const amounts = [
        form.elements.labor,
        form.elements.parts,
        form.elements.other
    ];

    const output = document.getElementById('fm-invoice-total');

    function updateTotal() {

        const totalCents = amounts.reduce((sum, input) => {

            const amount = Number(input.value);

            return sum + (
                Number.isFinite(amount) && amount >= 0
                    ? Math.round(amount * 100)
                    : 0
            );

        }, 0);

        output.textContent = new Intl.NumberFormat(
            'en-PH',
            {
                style: 'currency',
                currency: 'PHP'
            }
        ).format(totalCents / 100);

    }

    amounts.forEach(input => {
        input.addEventListener('input', updateTotal);
    });

    form.addEventListener('submit', function (event) {

        if (!confirm(
            'Issue this invoice? Please verify the service and all charges.'
        )) {
            event.preventDefault();
        }

    });

    updateTotal();

});

</script>

@endsection