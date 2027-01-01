@php($palette = \App\Models\Theme::palette($tenant->theme, 'light'))
<a href="{{ route('admin.tenants.index') }}" class="back"><x-icon name="back" class="i" /> Tenants</a>

<div class="page-head">
    <div style="display: flex; align-items: center; gap: 14px">
        <span class="tenant-mark" style="width: 52px; height: 52px; font-size: 20px; --m-a: {{ $palette['accent'] }}; --m-b: {{ $palette['accent_2'] }};">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
        <div>
            <h1>{{ $tenant->name }}</h1>
            <p class="muted">{{ $tenant->domain }}</p>
        </div>
    </div>
    <div class="head-actions">
        <a href="{{ $tenant->url() }}" target="_blank" rel="noopener" class="btn btn-secondary"><x-icon name="external" class="i" /> Go to domain</a>
        @can('update', $tenant)
            <a href="{{ route('admin.tenants.edit', $tenant) }}" class="btn"><x-icon name="edit" class="i" /> Update tenant</a>
        @endcan
    </div>
</div>

@if (session('status') === 'tenant-updated')
    <div class="status">Tenant updated. The portal now uses the new theme and layout.</div>
@elseif (session('status'))
    <div class="status">{{ session('status') }}</div>
@endif

<nav class="page-tabs" aria-label="Tenant sections">
    <a href="{{ route('admin.tenants.show', $tenant) }}" @class(['active' => $tab === 'overview']) @if ($tab === 'overview') aria-current="page" @endif><x-icon name="building" class="i" /> Overview</a>
    <a href="{{ route('admin.tenants.modules.index', $tenant) }}" @class(['active' => $tab === 'modules']) @if ($tab === 'modules') aria-current="page" @endif><x-icon name="puzzle" class="i" /> Modules <span class="badge">{{ $tenant->modules()->count() }}</span></a>
    @foreach (\App\Enums\CustomFieldSet::cases() as $set)
        <a href="{{ route('admin.tenants.fields.index', [$tenant, $set]) }}" @class(['active' => $tab === $set->value]) @if ($tab === $set->value) aria-current="page" @endif><x-icon :name="$set->icon()" class="i" /> {{ $set->title() }}</a>
    @endforeach
</nav>

