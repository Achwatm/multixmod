@extends('tenant.layouts.app')

@section('title', $invoice->title())

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/invoices.css'])
    @include('tenant.invoices.partials.document-styles')
@endpush

@section('content')
    <a href="{{ route('tenant.invoices.index') }}" class="back"><x-icon name="back" class="i" /> Invoices</a>

    <div class="page-head">
        <div class="inv-head">
            <span class="inv-mark"><x-icon name="receipt" class="i" /></span>
            <div>
                <h1>{{ $invoice->title() }} @include('tenant.invoices.partials.badge')</h1>
                @php($fromOrder = $invoice->order ? (auth()->user()->can('view', $invoice->order) ? '<a href="'.e(route('tenant.orders.show', $invoice->order)).'">'.e($invoice->order->order_number).'</a>' : e($invoice->order->order_number)) : null)
                <p class="muted">{{ $invoice->buyerName() }}, {{ $invoice->money($invoice->total) }}@if ($fromOrder), made from {!! $fromOrder !!}@endif</p>
            </div>
        </div>
        <div class="head-actions">
            @can('delete', $invoice)
                <button type="button" class="btn btn-secondary" data-delete-open data-id="{{ $invoice->id }}" data-name="draft invoice" data-action="{{ route('tenant.invoices.destroy', $invoice) }}">
                    <x-icon name="trash" class="i" /> Delete
                </button>
            @endcan
            @can('cancel', $invoice)
                <form method="POST" action="{{ route('tenant.invoices.cancel', $invoice) }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary"><x-icon name="x" class="i" /> Cancel invoice</button>
                </form>
            @endcan
            @can('markUnpaid', $invoice)
                <form method="POST" action="{{ route('tenant.invoices.unpaid', $invoice) }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Mark as unpaid</button>
                </form>
            @endcan
            @can('update', $invoice)
                <a href="{{ route('tenant.invoices.edit', $invoice) }}" class="btn btn-secondary"><x-icon name="edit" class="i" /> Edit</a>
            @endcan
            @can('download', $invoice)
                <a href="{{ route('tenant.invoices.pdf', $invoice) }}" @class(['btn', 'btn-secondary' => auth()->user()->can('markPaid', $invoice)])><x-icon name="download" class="i" /> Download PDF</a>
            @endcan
            @can('markPaid', $invoice)
                <form method="POST" action="{{ route('tenant.invoices.paid', $invoice) }}">
                    @csrf
                    <button type="submit" class="btn"><x-icon name="check" class="i" /> Mark as paid</button>
                </form>
            @endcan
            @can('issue', $invoice)
                <form method="POST" action="{{ route('tenant.invoices.issue', $invoice) }}">
                    @csrf
                    <button type="submit" class="btn" @disabled(! $settingsComplete)><x-icon name="send" class="i" /> Issue invoice</button>
                </form>
            @endcan
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif
    @error('issue') <div class="status status-error">{{ $message }}</div> @enderror

    @if ($invoice->isDraft())
        <div class="inv-notice">
            <x-icon name="clock" class="i" />
            <p>
                @if (! $settingsComplete)
                    This draft can't be issued yet: the company name and address for the seller are missing.
                    @can('manageSettings', \App\Models\Invoice::class)
                        <a href="{{ route('tenant.invoices.settings') }}">Fill in the invoice settings</a>.
                    @else
                        Ask a tenant admin to fill in the invoice settings.
                    @endcan
                @else
                    This is a draft. Issuing it gives it the next number and locks it, so check it first.
                @endif
            </p>
        </div>
    @elseif ($invoice->status === \App\Enums\InvoiceStatus::Cancelled)
        <div class="inv-notice inv-notice-danger">
            <x-icon name="x" class="i" />
            <p>Cancelled on {{ $invoice->cancelled_at?->format('d M Y') }}. It keeps its number, so the numbering has no gaps.</p>
        </div>
    @endif

    <div class="inv-paper-wrap">
        <div class="inv-paper">
            @include('tenant.invoices.partials.document')
        </div>
    </div>

    @can('delete', $invoice)
        @include('partials.manage.delete-modal', ['deleteModel' => \App\Models\Invoice::class, 'deleteRoute' => 'tenant.invoices.destroy', 'deleteBag' => 'deleteInvoice', 'deleteNoun' => 'draft invoice', 'deleteText' => 'Only drafts can be deleted. Issued invoices stay and can be cancelled instead. Confirm with your password.'])
    @endcan
@endsection
