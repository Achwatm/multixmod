@can('manageSettings', \App\Models\Invoice::class)
    <nav class="page-tabs" aria-label="Invoice sections">
        <a href="{{ route('tenant.invoices.index') }}" @class(['active' => $tab === 'invoices']) @if ($tab === 'invoices') aria-current="page" @endif><x-icon name="receipt" class="i" /> Invoices</a>
        <a href="{{ route('tenant.invoices.settings') }}" @class(['active' => $tab === 'settings']) @if ($tab === 'settings') aria-current="page" @endif><x-icon name="settings" class="i" /> Settings</a>
    </nav>
@endcan
