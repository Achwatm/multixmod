@extends('tenant.layouts.app')

@section('title', 'Invoices')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/invoices.css'])
@endpush

@section('content')
    @php($isAgent = auth()->user()->hasRole(\App\Enums\TenantRole::Admin, \App\Enums\TenantRole::Employee))

    <div class="page-head">
        <div>
            <h1>Invoices <span class="badge">{{ $counts->sum() }}</span></h1>
            <p class="muted">{{ $isAgent ? 'Drafts, issued and paid invoices.' : 'Invoices made out to you. Open one to see it or download the PDF.' }}</p>
        </div>
        @can('create', \App\Models\Invoice::class)
            <div class="head-actions">
                <a href="{{ route('tenant.invoices.create') }}" class="btn"><x-icon name="plus" class="i" /> New invoice</a>
            </div>
        @endcan
    </div>

    @include('tenant.invoices.partials.tabs', ['tab' => 'invoices'])

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <nav class="status-filter" aria-label="Filter by status">
        <a href="{{ route('tenant.invoices.index') }}" @class(['active' => ! $status])>All <small>{{ $counts->sum() }}</small></a>
        @foreach (\App\Enums\InvoiceStatus::cases() as $case)
            @if ($isAgent || $case !== \App\Enums\InvoiceStatus::Draft)
                <a href="{{ route('tenant.invoices.index', ['status' => $case->value]) }}" @class(['active' => $status === $case])>{{ $case->label() }} <small>{{ $counts[$case->value] ?? 0 }}</small></a>
            @endif
        @endforeach
    </nav>

    <div class="card t-list">
        @if ($invoices->isEmpty())
            <p class="empty">{{ $status ? 'No invoices with this status.' : ($isAgent ? 'No invoices yet. Make one with New invoice.' : 'No invoices yet.') }}</p>
        @else
            <div class="t-row inv-row t-head">
                <span>Invoice</span>
                <span>Issued</span>
                <span>Due</span>
                <span>Total</span>
                <span>Status</span>
                <span></span>
            </div>

            @foreach ($invoices as $invoice)
                <div class="t-row inv-row">
                    <div class="t-name">
                        <span class="inv-mark"><x-icon name="receipt" class="i" /></span>
                        <div style="min-width: 0">
                            <a href="{{ route('tenant.invoices.show', $invoice) }}">{{ $invoice->title() }}</a>
                            <small>{{ $invoice->buyerName() }}</small>
                        </div>
                    </div>
                    <div class="t-cell muted">{{ $invoice->issue_date?->format('d M Y') ?? '—' }}</div>
                    <div @class(['t-cell', 'muted' => ! $invoice->isOverdue(), 'overdue' => $invoice->isOverdue()])>{{ $invoice->due_date?->format('d M Y') ?? '—' }}</div>
                    <div class="t-cell num keep">{{ $invoice->money($invoice->total) }}</div>
                    <div class="t-cell keep">@include('tenant.invoices.partials.badge')</div>
                    <details class="dropdown">
                        <summary aria-label="Actions for {{ $invoice->title() }}"><x-icon name="more" class="i" /></summary>
                        <div class="dropdown-menu">
                            <a href="{{ route('tenant.invoices.show', $invoice) }}"><x-icon name="eye" class="i" /> Preview</a>
                            @can('download', $invoice)
                                <a href="{{ route('tenant.invoices.pdf', $invoice) }}"><x-icon name="download" class="i" /> Download PDF</a>
                            @endcan
                            @can('update', $invoice)
                                <a href="{{ route('tenant.invoices.edit', $invoice) }}"><x-icon name="edit" class="i" /> Edit</a>
                            @endcan
                            @can('delete', $invoice)
                                <button type="button" class="danger" data-delete-open data-id="{{ $invoice->id }}" data-name="draft invoice" data-action="{{ route('tenant.invoices.destroy', $invoice) }}">
                                    <x-icon name="trash" class="i" /> Delete
                                </button>
                            @endcan
                        </div>
                    </details>
                </div>
            @endforeach
        @endif
    </div>

    {{ $invoices->links('partials.pagination') }}

    @can('create', \App\Models\Invoice::class)
        @include('partials.manage.delete-modal', ['deleteModel' => \App\Models\Invoice::class, 'deleteRoute' => 'tenant.invoices.destroy', 'deleteBag' => 'deleteInvoice', 'deleteNoun' => 'draft invoice', 'deleteText' => 'Only drafts can be deleted. Issued invoices stay and can be cancelled instead. Confirm with your password.'])
    @endcan
@endsection
