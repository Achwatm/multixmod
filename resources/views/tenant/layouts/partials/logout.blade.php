<form method="POST" action="{{ route('tenant.logout') }}" class="tl-inline-form">
    @csrf
    <button type="submit" class="{{ $class ?? 'tl-icon-btn' }}" aria-label="Log out" title="Log out"><x-icon name="logout" class="tl-icon-sm" />@isset($label)<span class="tl-label">{{ $label }}</span>@endisset</button>
</form>
