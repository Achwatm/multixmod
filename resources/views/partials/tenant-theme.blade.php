{{--
    The tenant's theme, if it has one. Include after the page styles so these variables win.
    Every value comes from App\Models\Theme::cssVariables() (validated hex colors only).
--}}
@if ($theme = $tenant->theme)
    @php($light = $theme->cssVariables('light'))
    @php($dark = $theme->cssVariables('dark'))
    <style>
        :root {
            @foreach ($light as $variable => $value)
                {{ $variable }}: {{ $value }};
            @endforeach
        }

        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                @foreach ($dark as $variable => $value)
                    {{ $variable }}: {{ $value }};
                @endforeach
            }
        }

        :root[data-theme="dark"] {
            @foreach ($dark as $variable => $value)
                {{ $variable }}: {{ $value }};
            @endforeach
        }
    </style>
@endif
