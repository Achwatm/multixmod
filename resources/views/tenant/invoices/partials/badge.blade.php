<span class="badge invoice-{{ $invoice->status->value }}">{{ $invoice->status->label() }}</span>
@if ($invoice->isOverdue())
    <span class="badge invoice-overdue">Overdue</span>
@endif
