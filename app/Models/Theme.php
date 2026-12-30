<?php

namespace App\Models;

use App\Casts\HexColor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Multitenancy\Models\Concerns\UsesLandlordConnection;

/**
 * A color palette for tenant portals, shared by any number of tenants. Empty colors use the defaults.
 */
class Theme extends Model
{
    use UsesLandlordConnection;

    /** Theme column suffix => CSS variable it overrides (see partials/app-styles and landing-styles). */
    public const COLORS = [
        'bg' => '--bg',
        'surface' => '--surface',
        'surface_2' => '--surface-2',
        'text' => '--text',
        'muted' => '--muted',
        'border' => '--border',
        'input_border' => '--input-border',
        'accent' => '--accent',
        'accent_2' => '--accent-2',
    ];

    public const LABELS = [
        'bg' => 'Background',
        'surface' => 'Surface',
        'surface_2' => 'Secondary surface',
        'text' => 'Text',
        'muted' => 'Muted text',
        'border' => 'Border',
        'input_border' => 'Input border',
        'accent' => 'Accent',
        'accent_2' => 'Second accent',
    ];

    public const DEFAULTS = [
        'light' => ['bg' => '#f8fafc', 'surface' => '#ffffff', 'surface_2' => '#f1f5f9', 'text' => '#0f172a', 'muted' => '#64748b', 'border' => '#e2e8f0', 'input_border' => '#cbd5e1', 'accent' => '#6366f1', 'accent_2' => '#06b6d4'],
        'dark' => ['bg' => '#0b1120', 'surface' => '#111827', 'surface_2' => '#1e293b', 'text' => '#f1f5f9', 'muted' => '#94a3b8', 'border' => '#1f2a3c', 'input_border' => '#334155', 'accent' => '#818cf8', 'accent_2' => '#22d3ee'],
    ];

    protected $guarded = ['id'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        $casts = [];

        foreach (['light', 'dark'] as $mode) {
            foreach (array_keys(self::COLORS) as $color) {
                $casts["{$mode}_{$color}"] = HexColor::class;
            }
        }

        return $casts;
    }

    /**
     * @return array<string, string>
     */
    public static function palette(?self $theme, string $mode): array
    {
        $colors = self::DEFAULTS[$mode];

        foreach (array_keys($colors) as $color) {
            $colors[$color] = $theme?->{"{$mode}_{$color}"} ?? $colors[$color];
        }

        return $colors;
    }

    /**
     * @return array<string, mixed>
     */
    public static function preview(?self $theme): array
    {
        return [
            'name' => $theme?->name ?? 'Default',
            'light' => self::palette($theme, 'light'),
            'dark' => self::palette($theme, 'dark'),
        ];
    }

    /**
     * @return HasMany<Tenant, $this>
     */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    /**
     * CSS variables for "light" or "dark" mode. Values are validated hex colors, or color-mix()
     * expressions built from them, so they are safe to print inside a <style> block.
     *
     * @return array<string, string>
     */
    public function cssVariables(string $mode): array
    {
        $variables = [];

        foreach (self::COLORS as $color => $variable) {
            if ($value = $this->{"{$mode}_{$color}"}) {
                $variables[$variable] = $value;
            }
        }

        // Without dark accents, lighten the light ones.
        if ($mode === 'dark') {
            foreach (['accent' => '--accent', 'accent_2' => '--accent-2'] as $color => $variable) {
                if (! isset($variables[$variable]) && $light = $this->{"light_{$color}"}) {
                    $variables[$variable] = "color-mix(in srgb, {$light} 70%, white)";
                }
            }
        }

        // Derived colors follow the theme.
        if (isset($variables['--accent'])) {
            $variables['--accent-soft'] = "color-mix(in srgb, {$variables['--accent']} ".($mode === 'dark' ? '16%' : '12%').', transparent)';
        }

        if (isset($variables['--text'])) {
            $variables['--grid-line'] = "color-mix(in srgb, {$variables['--text']} ".($mode === 'dark' ? '4%' : '5%').', transparent)';
        }

        return $variables;
    }
}
