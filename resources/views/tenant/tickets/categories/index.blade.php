@extends('tenant.layouts.app')

@section('title', 'Ticket categories')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/tickets.css'])
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Categories <span class="badge">{{ $categories->total() }}</span></h1>
            <p class="muted">Group tickets by topic so they reach the right people.</p>
        </div>
        @can('create', \App\Models\TicketCategory::class)
            <div class="head-actions">
                <a href="{{ route('tenant.tickets.categories.create') }}" class="btn"><x-icon name="plus" class="i" /> New category</a>
            </div>
        @endcan
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @include('tenant.tickets.partials.tabs', ['tab' => 'categories'])

    <div class="card t-list">
        @if ($categories->isEmpty())
            <p class="empty">No categories yet.</p>
        @else
            <div class="t-row cat-row t-head">
                <span>Category</span>
                <span>Tickets</span>
                <span>Added</span>
                <span></span>
            </div>

            @foreach ($categories as $category)
                <div class="t-row cat-row">
                    <div class="t-name">
                        <span class="ticket-mark"><x-icon name="tag" class="i" /></span>
                        <div style="min-width: 0">
                            <strong>{{ $category->name }}</strong>
                            <small>{{ $category->slug }}</small>
                        </div>
                    </div>
                    <div class="t-cell num">{{ $category->tickets_count }}</div>
                    <div class="t-cell muted">{{ $category->created_at?->format('d M Y') }}</div>
                    <details class="dropdown">
                        <summary aria-label="Actions for {{ $category->name }}"><x-icon name="more" class="i" /></summary>
                        <div class="dropdown-menu">
                            @can('update', $category)
                                <a href="{{ route('tenant.tickets.categories.edit', $category) }}"><x-icon name="edit" class="i" /> Edit</a>
                            @endcan
                            @can('delete', $category)
                                <button type="button" class="danger" data-delete-open data-id="{{ $category->id }}" data-name="{{ $category->name }}" data-action="{{ route('tenant.tickets.categories.destroy', $category) }}"
                                    @if ($category->tickets_count) data-text="{{ $category->tickets_count }} {{ $category->tickets_count === 1 ? 'ticket is' : 'tickets are' }} in this category and will be left without one. Confirm with your password." @endif>
                                    <x-icon name="trash" class="i" /> Delete
                                </button>
                            @endcan
                        </div>
                    </details>
                </div>
            @endforeach
        @endif
    </div>

    {{ $categories->links('partials.pagination') }}

    @include('partials.manage.delete-modal', ['deleteModel' => \App\Models\TicketCategory::class, 'deleteRoute' => 'tenant.tickets.categories.destroy', 'deleteBag' => 'deleteTicketCategory', 'deleteNoun' => 'category', 'deleteText' => 'No tickets are in this category. Confirm with your password.'])
@endsection
