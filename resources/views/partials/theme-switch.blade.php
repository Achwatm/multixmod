{{--
    Light / dark switch for the logged-in user. Expects $action (the theme update URL).
    With JavaScript the theme changes instantly and is saved in the background; without it, it is a normal form.
--}}
<form method="POST" action="{{ $action }}" class="theme-switch" aria-label="Theme" data-theme-switch>
    @csrf
    @method('PUT')

    @foreach ([
        'light' => ['Light', '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>'],
        'dark' => ['Dark', '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>'],
    ] as $mode => [$label, $icon])
        <button type="submit" name="theme" value="{{ $mode }}" title="{{ $label }}" aria-label="{{ $label }}" @class(['active' => $themeMode === $mode]) aria-pressed="{{ $themeMode === $mode ? 'true' : 'false' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
        </button>
    @endforeach
</form>

<script>
    (function () {
        var form = document.querySelector('[data-theme-switch]');
        var root = document.documentElement;

        function apply(theme) {
            root.dataset.theme = theme;

            form.querySelectorAll('button[name="theme"]').forEach(function (button) {
                var active = button.value === theme;
                button.classList.toggle('active', active);
                button.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            try {
                localStorage.setItem('theme', theme);
            } catch (e) {
                // Storage unavailable: the account setting is still saved below.
            }
        }

        form.addEventListener('submit', function (event) {
            var theme = event.submitter && event.submitter.value;
            var previous = root.dataset.theme;

            if (! theme || theme === previous) {
                event.preventDefault();
                return;
            }

            event.preventDefault();
            apply(theme);

            fetch(form.action, {
                method: 'PUT',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                },
                body: JSON.stringify({ theme: theme }),
            }).then(function (response) {
                if (! response.ok) {
                    throw new Error('Saving the theme failed with status ' + response.status);
                }
            }).catch(function (error) {
                apply(previous);
                console.error(error);
            });
        });
    })();
</script>
