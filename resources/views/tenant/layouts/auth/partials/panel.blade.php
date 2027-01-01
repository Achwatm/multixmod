<aside class="auth-aside">
    <div class="auth-panel">
        <h2>{{ $headline }}</h2>
        <p>{{ $text }}</p>

        @if ($tenant->modules->isNotEmpty())
            <ul class="auth-chips" aria-label="Modules in the portal">
                @foreach ($tenant->modules->sortBy('name') as $module)
                    <li><x-icon :name="$module->icon()" class="inline-icon" /> {{ $module->name }}</li>
                @endforeach
            </ul>
        @endif

        @if ($portals ?? true)
            <div class="portals">
                @include('partials.portal-preview', ['theme' => $tenant->theme, 'name' => $tenant->name, 'url' => $tenant->domain, 'mode' => 'light', 'class' => 'portal-left'])
                @include('partials.portal-preview', ['theme' => $tenant->theme, 'name' => $tenant->name, 'url' => $tenant->domain, 'class' => 'portal-center'])
                @include('partials.portal-preview', ['theme' => $tenant->theme, 'name' => $tenant->name, 'url' => $tenant->domain, 'mode' => 'dark', 'class' => 'portal-right'])
            </div>
        @endif
    </div>
</aside>
