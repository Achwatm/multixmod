@extends('staff.layouts.app')

@section('title', "{$tenant->name} · Client fields")

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
    @include('staff.modules.partials.styles')
    @include('staff.tenants.client-fields.partials.styles')
@endpush

@section('content')
    @include('staff.tenants.partials.header', ['tab' => 'client-fields'])

    @unless ($moduleActive)
        <div class="status status-error">The Clients module is not active for this tenant. You can prepare fields now; they are used once the module is activated.</div>
    @endunless

    <div class="page-head" style="margin-bottom: 16px">
        <p class="muted" style="margin: 0">Extra client data this tenant keeps, besides the standard client details.</p>
        @can('update', $tenant)
            <div class="head-actions">
                <a href="{{ route('admin.tenants.client-fields.create', $tenant) }}" class="btn"><x-icon name="plus" class="i" /> New field</a>
            </div>
        @endcan
    </div>

    <div class="card t-list">
        @if ($fields->isEmpty())
            <p class="empty">No client fields yet.</p>
        @else
            <div class="t-row cf-row t-head">
                <span>Field</span>
                <span>Type</span>
                <span>Values</span>
                <span>Added</span>
                <span></span>
            </div>

            @foreach ($fields as $field)
                <div class="t-row cf-row">
                    <div class="t-name">
                        <span class="module-mark"><x-icon name="list" class="i" /></span>
                        <div style="min-width: 0">
                            <strong>{{ $field->display_name }}</strong>
                            <small><code>{{ $field->machine_name }}</code></small>
                        </div>
                    </div>
                    <div class="t-cell"><span class="badge">{{ $field->type->label() }}</span></div>
                    <div class="t-cell">{{ $field->clients_count }}</div>
                    <div class="t-cell muted">{{ $field->created_at?->format('d M Y') }}</div>
                    @can('update', $tenant)
                        <details class="dropdown">
                            <summary aria-label="Actions for {{ $field->display_name }}"><x-icon name="more" class="i" /></summary>
                            <div class="dropdown-menu">
                                <a href="{{ route('admin.tenants.client-fields.edit', [$tenant, $field->id]) }}"><x-icon name="edit" class="i" /> Edit</a>
                                <button type="button" class="danger" data-delete-field data-id="{{ $field->id }}" data-name="{{ $field->display_name }}" data-count="{{ $field->clients_count }}" data-action="{{ route('admin.tenants.client-fields.destroy', [$tenant, $field->id]) }}">
                                    <x-icon name="trash" class="i" /> Delete
                                </button>
                            </div>
                        </details>
                    @else
                        <span></span>
                    @endcan
                </div>
            @endforeach
        @endif
    </div>

    @cannot('update', $tenant)
        <p class="muted" style="font-size: 14px">Only admins and managers can add or change client fields.</p>
    @endcannot

    @can('update', $tenant)
        @include('staff.tenants.client-fields.partials.delete-modal')
    @endcan
@endsection

@push('scripts')
    <script>
        document.addEventListener('click', (event) => {
            document.querySelectorAll('details.dropdown[open]').forEach((dropdown) => {
                if (! dropdown.contains(event.target)) dropdown.open = false;
            });
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') document.querySelectorAll('details.dropdown[open]').forEach((dropdown) => (dropdown.open = false));
        });
    </script>
@endpush
