@extends('tenant.layouts.app')

@section('title', $client->name)

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/clients.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.clients.index') }}" class="back"><x-icon name="back" class="i" /> Clients</a>

    <div class="page-head">
        <div class="member-head">
            <span class="avatar">{{ mb_strtoupper(mb_substr($client->first_name, 0, 1).mb_substr($client->last_name, 0, 1)) }}</span>
            <div>
                <h1>{{ $client->name }}
                    <span @class(['badge', $client->is_active ? 'badge-success' : 'badge-muted'])>{{ $client->is_active ? 'Active' : 'Inactive' }}</span>
                </h1>
                <p class="muted">{{ $client->company_name ?? $client->email }}</p>
            </div>
        </div>
        <div class="head-actions">
            @can('toggleStatus', $client)
                <button type="button" class="btn btn-secondary" data-status-toggle data-id="{{ $client->id }}" data-name="{{ $client->name }}" data-active="{{ $client->is_active ? '1' : '0' }}" data-action="{{ route('tenant.clients.status', $client) }}">
                    <x-icon :name="$client->is_active ? 'x' : 'check'" class="i" /> {{ $client->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            @endcan
            @can('update', $client)
                <a href="{{ route('tenant.clients.edit', $client) }}" class="btn"><x-icon name="edit" class="i" /> Edit</a>
            @endcan
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <div class="detail-grid">
        <div class="card">
            <h2>Contact</h2>
            <dl class="facts">
                <dt>Name</dt><dd>{{ $client->name }}</dd>
                <dt>Email</dt><dd>@if ($client->email) <a href="mailto:{{ $client->email }}">{{ $client->email }}</a> @else — @endif</dd>
                <dt>Phone</dt><dd>@if ($client->phone) <a href="tel:{{ $client->phone }}">{{ $client->phone }}</a> @else — @endif</dd>
                <dt>Status</dt><dd>{{ $client->is_active ? 'Active' : 'Inactive' }}</dd>
                <dt>Added</dt><dd>{{ $client->created_at?->format('d M Y, H:i') }}</dd>
                <dt>Updated</dt><dd>{{ $client->updated_at?->format('d M Y, H:i') }}</dd>
            </dl>
        </div>

        <div class="card">
            <h2>Company and address</h2>
            <dl class="facts">
                <dt>Company</dt><dd>{{ $client->company_name ?? '—' }}</dd>
                <dt>Tax number</dt><dd>{{ $client->tax_number ?? '—' }}</dd>
                <dt>Address</dt><dd>
                    @forelse ($client->addressLines() as $line)
                        {{ $line }}@unless ($loop->last)<br>@endunless
                    @empty
                        —
                    @endforelse
                </dd>
            </dl>
        </div>

        @include('partials.manage.custom-fields-card', ['owner' => $client, 'relation' => 'fields'])
    </div>

    @can('toggleStatus', $client)
        @include('partials.manage.status-modal', ['statusModel' => \App\Models\Client::class, 'statusRoute' => 'tenant.clients.status', 'statusBag' => 'toggleClient', 'statusTexts' => ['deactivate' => 'The client will be marked as inactive. You can activate them again at any time.', 'activate' => 'The client will be marked as active again.']])
    @endcan
@endsection
