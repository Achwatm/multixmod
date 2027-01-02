{{-- The invoice as printed: used by the preview and the PDF. --}}
@php($seller = $invoice->sellerDetails())
@php($buyer = $invoice->buyer ?? [])
<div class="inv-doc">
    <table class="inv-top">
        <tr>
            <td>
                <div class="inv-seller-name">{{ $seller['company'] ?? \App\Models\Tenant::current()?->name }}</div>
                @if (isset($seller['email']) || isset($seller['phone']))
                    <div class="muted">{{ implode(', ', array_filter([$seller['email'] ?? null, $seller['phone'] ?? null])) }}</div>
                @endif
            </td>
            <td class="right">
                <div class="inv-kind">Invoice</div>
                <div class="inv-number">{{ $invoice->invoice_number ?? 'Draft' }}</div>
                @if ($invoice->isDraft())
                    <span class="inv-flag">Draft, not issued yet</span>
                @elseif ($invoice->status === \App\Enums\InvoiceStatus::Paid)
                    <span class="inv-flag inv-flag-paid">Paid{{ $invoice->paid_at ? ' on '.$invoice->paid_at->format('d M Y') : '' }}</span>
                @elseif ($invoice->status === \App\Enums\InvoiceStatus::Cancelled)
                    <span class="inv-flag inv-flag-cancelled">Cancelled</span>
                @endif
            </td>
        </tr>
    </table>

    <table class="inv-parties">
        <tr>
            <td>
                <p class="inv-label">Seller</p>
                <div class="inv-party-name">{{ $seller['company'] ?? '—' }}</div>
                @foreach (\App\Models\Invoice::addressLines($seller) as $line)
                    <div>{{ $line }}</div>
                @endforeach
                @isset($seller['tax_number'])<div class="muted">Tax number {{ $seller['tax_number'] }}</div>@endisset
            </td>
            <td>
                <p class="inv-label">Bill to</p>
                <div class="inv-party-name">{{ $buyer['company'] ?? $buyer['name'] ?? '—' }}</div>
                @if (isset($buyer['company'], $buyer['name']))<div>{{ $buyer['name'] }}</div>@endif
                @foreach (\App\Models\Invoice::addressLines($buyer) as $line)
                    <div>{{ $line }}</div>
                @endforeach
                @isset($buyer['tax_number'])<div class="muted">Tax number {{ $buyer['tax_number'] }}</div>@endisset
                @isset($buyer['email'])<div class="muted">{{ $buyer['email'] }}</div>@endisset
            </td>
        </tr>
    </table>

    <table class="inv-dates">
        <tr>
            <td><span class="muted">Issue date</span><strong>{{ $invoice->issue_date?->format('d M Y') ?? '—' }}</strong></td>
            <td><span class="muted">Sale date</span><strong>{{ ($invoice->sale_date ?? $invoice->issue_date)?->format('d M Y') ?? '—' }}</strong></td>
            <td><span class="muted">Due date</span><strong>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</strong></td>
            <td><span class="muted">Payment</span><strong>{{ $invoice->payment_method?->label() ?? 'Bank transfer' }}</strong></td>
        </tr>
    </table>

    <table class="inv-lines">
        <thead>
            <tr>
                <th class="pos">#</th>
                <th>Description</th>
                <th class="num">Qty</th>
                <th class="num">Unit price</th>
                <th class="num">Discount</th>
                <th class="num">VAT</th>
                <th class="num">Net</th>
                <th class="num">Gross</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoice->items as $item)
                <tr>
                    <td class="pos">{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}@if ($item->sku)<small>{{ $item->sku }}</small>@endif</td>
                    <td class="num">{{ $item->quantityLabel() }} {{ $item->unit }}</td>
                    <td class="num">{{ $invoice->money($item->unit_price) }}</td>
                    <td class="num">{{ (float) $item->discount_percent ? rtrim(rtrim((string) $item->discount_percent, '0'), '.').'%' : '—' }}</td>
                    <td class="num">{{ $item->rateLabel() }}</td>
                    <td class="num">{{ $invoice->money($item->net_total) }}</td>
                    <td class="num">{{ $invoice->money($item->gross_total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="inv-bottom">
        <tr>
            <td>
                <table class="inv-vat">
                    <thead><tr><th>VAT rate</th><th>Net</th><th>VAT</th><th>Gross</th></tr></thead>
                    <tbody>
                        @foreach ($invoice->taxSummary() as $row)
                            <tr><td>{{ $row['rate'] }}</td><td>{{ $invoice->money($row['net']) }}</td><td>{{ $invoice->money($row['tax']) }}</td><td>{{ $invoice->money($row['gross']) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
            <td>
                <table class="inv-totals">
                    <tr><td class="muted">Net total</td><td>{{ $invoice->money((float) $invoice->total - (float) $invoice->tax_total) }}</td></tr>
                    @if ((float) $invoice->discount_total)
                        <tr><td class="muted">Discount included</td><td>&minus;{{ $invoice->money($invoice->discount_total) }}</td></tr>
                    @endif
                    <tr><td class="muted">VAT</td><td>{{ $invoice->money($invoice->tax_total) }}</td></tr>
                    <tr class="inv-due"><td>{{ $invoice->status === \App\Enums\InvoiceStatus::Paid ? 'Total paid' : 'Total due' }}</td><td>{{ $invoice->money($invoice->total) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    @if (isset($seller['bank_account']) && $invoice->status !== \App\Enums\InvoiceStatus::Cancelled)
        <div class="inv-pay">
            <p class="inv-label">How to pay</p>
            <table>
                <tr>
                    <td><span class="muted">Bank account</span><br><strong>{{ $seller['bank_account'] }}</strong></td>
                    @isset($seller['bank_name'])<td><span class="muted">Bank</span><br><strong>{{ $seller['bank_name'] }}</strong></td>@endisset
                    <td><span class="muted">Reference</span><br><strong>{{ $invoice->invoice_number ?? 'Given when issued' }}</strong></td>
                </tr>
            </table>
        </div>
    @endif

    @if ($invoice->notes)
        <div class="inv-notes"><p class="inv-label">Notes</p>{{ $invoice->notes }}</div>
    @endif

    @isset($seller['footer_note'])
        <div class="inv-footer">{{ $seller['footer_note'] }}</div>
    @endisset
</div>
