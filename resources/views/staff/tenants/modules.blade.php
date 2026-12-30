@extends('staff.layouts.app')

@section('title', "{$tenant->name} · Modules")

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
    @include('staff.modules.partials.styles')
@endpush

@section('content')
    @include('staff.tenants.partials.header', ['tab' => 'modules'])

    <div class="card t-list">
        @if ($modules->isEmpty())
            <p class="empty">No modules exist yet.</p>
        @else
            <div class="t-row mod-row tenant-mod t-head">
                <span>Module</span>
                <span>Model</span>
                <span>Status</span>
                <span></span>
            </div>

            @foreach ($modules as $module)
                @php($on = $active->has($module->id))
                <div @class(['t-row', 'mod-row', 'tenant-mod', 'off' => ! $on])>
                    <div class="t-name">
                        <span class="module-mark"><x-icon name="puzzle" class="i" /></span>
                        <div style="min-width: 0">
                            <a href="{{ route('admin.modules.show', $module) }}">{{ $module->name }}</a>
                            <small>{{ $module->description }}</small>
                        </div>
                    </div>
                    <div class="t-cell"><code class="db">{{ class_basename($module->model) }}</code></div>
                    <div class="t-cell keep">
                        <span @class(['badge', $on ? 'badge-success' : 'badge-muted'])>{{ $on ? 'Active' : 'Inactive' }}</span>
                        @if ($on) <span class="muted">since {{ $active[$module->id]->pivot->created_at?->format('d M Y') }}</span> @endif
                    </div>
                    @can('update', $tenant)
                        <form method="POST" action="{{ route($on ? 'admin.tenants.modules.destroy' : 'admin.tenants.modules.store', [$tenant, $module]) }}" class="tl-inline-form">
                            @csrf
                            @method($on ? 'DELETE' : 'PUT')
                            <button type="submit" @class(['btn', 'btn-sm', 'btn-secondary' => $on]) aria-label="{{ $on ? 'Deactivate' : 'Activate' }} {{ $module->name }}">
                                <x-icon :name="$on ? 'x' : 'check'" class="i" /> {{ $on ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                    @else
                        <span></span>
                    @endcan
                </div>
            @endforeach
        @endif
    </div>

    @cannot('update', $tenant)
        <p class="muted" style="font-size: 14px">Only admins and managers can activate or deactivate modules.</p>
    @endcannot
@endsection
