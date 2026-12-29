{{--
    The tenant's own accent colors, if set. Include after the page styles so these win.
    Values are validated "#rrggbb" colors (App\Casts\HexColor); dark mode uses a lighter mix of them.
--}}
@if ($tenant->accent_color)
    @php($accent = $tenant->accent_color)
    @php($accent2 = $tenant->accent_color_2 ?? $tenant->accent_color)
    <style>
        :root {
            --accent: {{ $accent }};
            --accent-2: {{ $accent2 }};
            --accent-soft: color-mix(in srgb, {{ $accent }} 12%, transparent);
        }

        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                --accent: color-mix(in srgb, {{ $accent }} 70%, white);
                --accent-2: color-mix(in srgb, {{ $accent2 }} 70%, white);
                --accent-soft: color-mix(in srgb, {{ $accent }} 18%, transparent);
            }
        }

        :root[data-theme="dark"] {
            --accent: color-mix(in srgb, {{ $accent }} 70%, white);
            --accent-2: color-mix(in srgb, {{ $accent2 }} 70%, white);
            --accent-soft: color-mix(in srgb, {{ $accent }} 18%, transparent);
        }
    </style>
@endif
