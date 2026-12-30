@extends('staff.layouts.app')

@section('title', 'Modules')

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
    @include('staff.modules.partials.styles')
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Modules <span class="badge">{{ $modules->total() }}</span></h1>
            <p class="muted">Features that can be activated per tenant. New modules are added by the module seeder.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <div class="card t-list">
        @if ($modules->isEmpty())
            <p class="empty">No modules yet. Run <code class="db">php artisan db:seed --class=ModuleSeeder</code> to add them.</p>
        @else
            <div class="t-row mod-row t-head">
                <span>Module</span>
                <span>Model</span>
                <span>Tenants</span>
                <span>Updated</span>
                <span></span>
            </div>

            @foreach ($modules as $module)
                <div class="t-row mod-row">
                    <div class="t-name">
                        <span class="module-mark"><x-icon name="puzzle" class="i" /></span>
                        <div style="min-width: 0">
                            <a href="{{ route('admin.modules.show', $module) }}">{{ $module->name }}</a>
                            <small>{{ $module->description }}</small>
                        </div>
                    </div>
                    <div class="t-cell"><code class="db">{{ class_basename($module->model) }}</code></div>
                    <div class="t-cell">{{ $module->tenants_count }}</div>
                    <div class="t-cell muted">{{ $module->updated_at?->format('d M Y') }}</div>
                    <details class="dropdown">
                        <summary aria-label="Actions for {{ $module->name }}"><x-icon name="more" class="i" /></summary>
                        <div class="dropdown-menu">
                            <a href="{{ route('admin.modules.show', $module) }}"><x-icon name="eye" class="i" /> Show</a>
                            @can('update', $module)
                                <a href="{{ route('admin.modules.edit', $module) }}"><x-icon name="edit" class="i" /> Edit</a>
                            @endcan
                        </div>
                    </details>
                </div>
            @endforeach
        @endif
    </div>

    {{ $modules->links('partials.pagination') }}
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
