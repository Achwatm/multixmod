@extends('staff.layouts.app')

@section('title', "{$tenant->name} · {$set->title()}")

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/staff/modules.css', 'resources/css/staff/custom-fields.css'])
@endpush

@section('content')
    @include('staff.tenants.partials.header', ['tab' => $set->value])

    @unless ($moduleActive)
        <div class="status status-error">The {{ $set->moduleName() }} module is not active for this tenant. You can prepare {{ $set->noun() }}s now; they are used once the module is activated.</div>
    @endunless

    <div class="page-head" style="margin-bottom: 16px">
        <p class="muted" style="margin: 0">Extra {{ $set->owner() }} data this tenant keeps, besides the standard {{ $set->owner() }} details.</p>
        @can('update', $tenant)
            <div class="head-actions">
                <a href="{{ route('admin.tenants.fields.create', [$tenant, $set]) }}" class="btn"><x-icon name="plus" class="i" /> New {{ $set->noun() }}</a>
            </div>
        @endcan
    </div>

    <div class="card t-list">
        @if ($fields->isEmpty())
            <p class="empty">No {{ mb_strtolower($set->title()) }} yet.</p>
        @else
            <div class="t-row cf-row t-head">
                <span>{{ ucfirst($set->noun()) }}</span>
                <span>Type</span>
                <span>Values</span>
                <span>Added</span>
                <span></span>
            </div>

            @foreach ($fields as $field)
                <div class="t-row cf-row">
                    <div class="t-name">
                        <span class="module-mark"><x-icon :name="$set->icon()" class="i" /></span>
                        <div style="min-width: 0">
                            <strong>{{ $field->display_name }}</strong>
                            <small><code>{{ $field->machine_name }}</code></small>
                        </div>
                    </div>
                    <div class="t-cell"><span class="badge">{{ $field->type->label() }}</span></div>
                    <div class="t-cell">{{ $field->values_count }}</div>
                    <div class="t-cell muted">{{ $field->created_at?->format('d M Y') }}</div>
                    @can('update', $tenant)
                        <details class="dropdown">
                            <summary aria-label="Actions for {{ $field->display_name }}"><x-icon name="more" class="i" /></summary>
                            <div class="dropdown-menu">
                                <a href="{{ route('admin.tenants.fields.edit', [$tenant, $set, $field->id]) }}"><x-icon name="edit" class="i" /> Edit</a>
                                <button type="button" class="danger" data-delete-field data-id="{{ $field->id }}" data-name="{{ $field->display_name }}" data-count="{{ $field->values_count }}" data-action="{{ route('admin.tenants.fields.destroy', [$tenant, $set, $field->id]) }}">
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
        <p class="muted" style="font-size: 14px">Only admins and managers can add or change {{ mb_strtolower($set->title()) }}.</p>
    @endcannot

    @can('update', $tenant)
        @include('staff.tenants.custom-fields.partials.delete-modal')
    @endcan
@endsection
