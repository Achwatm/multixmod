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
