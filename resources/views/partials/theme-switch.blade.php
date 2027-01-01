{{--
    Light / dark switch. With $action (the theme update URL) the choice is saved to the logged-in account:
    instantly with JavaScript, as a normal form without it. Without $action (guests) it is only kept on this device.
--}}
@php($saves = filled($action ?? null))
<form @if ($saves) method="POST" action="{{ $action }}" @endif class="theme-switch" aria-label="Theme" data-theme-switch @unless ($saves) data-theme-local @endunless>
    @if ($saves)
        @csrf
        @method('PUT')
    @endif

    @foreach ([
        'light' => ['Light', '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>'],
        'dark' => ['Dark', '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>'],
    ] as $mode => [$modeLabel, $icon])
        <button type="{{ $saves ? 'submit' : 'button' }}" name="theme" value="{{ $mode }}" title="{{ $modeLabel }}" aria-label="{{ $modeLabel }}" @class(['active' => $themeMode === $mode]) aria-pressed="{{ $themeMode === $mode ? 'true' : 'false' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
        </button>
    @endforeach
</form>
