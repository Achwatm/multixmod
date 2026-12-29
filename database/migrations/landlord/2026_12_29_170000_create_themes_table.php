<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Palette colors, stored once for light and once for dark mode (light_bg, dark_bg, ...). */
    private const COLORS = ['bg', 'surface', 'surface_2', 'text', 'muted', 'border', 'input_border', 'accent', 'accent_2'];

    /**
     * Run the migrations.
     *
     * Shared themes for tenant portals. A tenant without a theme uses the default colors; empty
     * colors in a theme fall back to the defaults too. The staff area always uses the defaults.
     */
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();

            foreach (['light', 'dark'] as $mode) {
                foreach (self::COLORS as $color) {
                    $table->string("{$mode}_{$color}", 7)->nullable();
                }
            }

            $table->timestamps();
        });

        $now = now();
        DB::table('themes')->insert(array_map(
            fn (array $theme) => $theme + ['created_at' => $now, 'updated_at' => $now],
            $this->readyMadeThemes(),
        ));

        Schema::table('tenants', function (Blueprint $table) {
            $table->foreignId('theme_id')->nullable()->after('database')->constrained('themes')->nullOnDelete();
        });

        // Keep accent colors that were already set on tenants as their own theme.
        foreach (DB::table('tenants')->whereNotNull('accent_color')->get() as $tenant) {
            $accent2 = $tenant->accent_color_2 ?? $tenant->accent_color;

            $themeId = DB::table('themes')->insertGetId([
                'name' => "{$tenant->name} (custom)",
                'light_accent' => $tenant->accent_color,
                'light_accent_2' => $accent2,
                'dark_accent' => $this->lighten($tenant->accent_color),
                'dark_accent_2' => $this->lighten($accent2),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('tenants')->where('id', $tenant->id)->update(['theme_id' => $themeId]);
        }

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['accent_color', 'accent_color_2']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('accent_color', 7)->nullable()->after('database');
            $table->string('accent_color_2', 7)->nullable()->after('accent_color');
        });

        foreach (DB::table('tenants')->whereNotNull('theme_id')->get() as $tenant) {
            $theme = DB::table('themes')->find($tenant->theme_id);

            DB::table('tenants')->where('id', $tenant->id)->update([
                'accent_color' => $theme?->light_accent,
                'accent_color_2' => $theme?->light_accent_2,
            ]);
        }

        Schema::table('tenants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('theme_id');
        });

        Schema::dropIfExists('themes');
    }

    /**
     * Mix a "#rrggbb" color with 30% white, as the old accent-only dark mode did.
     */
    private function lighten(string $hex): string
    {
        return '#'.implode('', array_map(
            fn (string $channel) => sprintf('%02x', (int) round(hexdec($channel) + (255 - hexdec($channel)) * 0.3)),
            str_split(ltrim($hex, '#'), 2),
        ));
    }

    /**
     * @return list<array<string, string>>
     */
    private function readyMadeThemes(): array
    {
        return [
            [
                'name' => 'Emerald',
                'light_bg' => '#f6faf8', 'light_surface' => '#ffffff', 'light_surface_2' => '#ecf5f0', 'light_text' => '#0b1f17',
                'light_muted' => '#5a6e65', 'light_border' => '#dceae3', 'light_input_border' => '#c3d6cc',
                'light_accent' => '#059669', 'light_accent_2' => '#0d9488',
                'dark_bg' => '#06110d', 'dark_surface' => '#0c1a14', 'dark_surface_2' => '#13261e', 'dark_text' => '#e8f5ee',
                'dark_muted' => '#8ba89a', 'dark_border' => '#1a2e26', 'dark_input_border' => '#2a4639',
                'dark_accent' => '#34d399', 'dark_accent_2' => '#2dd4bf',
            ],
            [
                'name' => 'Rose',
                'light_bg' => '#fdf7f8', 'light_surface' => '#ffffff', 'light_surface_2' => '#fbeef1', 'light_text' => '#2a0f17',
                'light_muted' => '#7a5c65', 'light_border' => '#f1dde3', 'light_input_border' => '#e3c3cd',
                'light_accent' => '#e11d48', 'light_accent_2' => '#db2777',
                'dark_bg' => '#14080c', 'dark_surface' => '#1d0e14', 'dark_surface_2' => '#2a141d', 'dark_text' => '#fbeef2',
                'dark_muted' => '#b08c98', 'dark_border' => '#331a24', 'dark_input_border' => '#4d2836',
                'dark_accent' => '#fb7185', 'dark_accent_2' => '#f472b6',
            ],
            [
                'name' => 'Amber',
                'light_bg' => '#fdfaf3', 'light_surface' => '#ffffff', 'light_surface_2' => '#f8f1e2', 'light_text' => '#24190a',
                'light_muted' => '#75684f', 'light_border' => '#efe5cf', 'light_input_border' => '#e0d2b3',
                'light_accent' => '#b45309', 'light_accent_2' => '#c2410c',
                'dark_bg' => '#120d05', 'dark_surface' => '#1b140a', 'dark_surface_2' => '#271d0f', 'dark_text' => '#fbf3e4',
                'dark_muted' => '#b3a07e', 'dark_border' => '#30240f', 'dark_input_border' => '#4a3818',
                'dark_accent' => '#fbbf24', 'dark_accent_2' => '#fb923c',
            ],
            [
                'name' => 'Ocean',
                'light_bg' => '#f5f9fc', 'light_surface' => '#ffffff', 'light_surface_2' => '#e9f2f9', 'light_text' => '#0a1a2b',
                'light_muted' => '#56697d', 'light_border' => '#d8e6f1', 'light_input_border' => '#bfd3e4',
                'light_accent' => '#0284c7', 'light_accent_2' => '#0891b2',
                'dark_bg' => '#060e18', 'dark_surface' => '#0b1724', 'dark_surface_2' => '#112233', 'dark_text' => '#e8f2fb',
                'dark_muted' => '#8aa3ba', 'dark_border' => '#172a3d', 'dark_input_border' => '#24405a',
                'dark_accent' => '#38bdf8', 'dark_accent_2' => '#22d3ee',
            ],
        ];
    }
};
