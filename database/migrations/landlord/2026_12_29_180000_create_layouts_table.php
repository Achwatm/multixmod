<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('layouts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('group');
            $table->string('view');
            $table->string('path');
            $table->string('preview_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('layouts')->insert(array_map(fn (array $layout, int $i) => $layout + [
            'view' => "tenant.layouts.nav.{$layout['slug']}",
            'path' => "resources/views/tenant/layouts/nav/{$layout['slug']}.blade.php",
            'sort_order' => ($i + 1) * 10,
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ], $this->layouts(), array_keys($this->layouts())));

        Schema::table('tenants', function (Blueprint $table) {
            $table->foreignId('layout_id')->nullable()->after('theme_id')->constrained('layouts')->nullOnDelete();
        });

        DB::table('tenants')->update(['layout_id' => DB::table('layouts')->where('slug', 'classic')->value('id')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('layout_id');
        });

        Schema::dropIfExists('layouts');
    }

    /**
     * @return list<array<string, string>>
     */
    private function layouts(): array
    {
        return [
            ['slug' => 'classic', 'group' => 'sidebar', 'name' => 'Classic sidebar', 'preview_path' => 'sidebar-previews/sidebar-classic.html',
                'description' => 'A full sidebar with labelled sections and a user card. Slides in as a drawer on small screens. Best for many menu items.'],
            ['slug' => 'rail', 'group' => 'sidebar', 'name' => 'Rail', 'preview_path' => 'sidebar-previews/sidebar-rail.html',
                'description' => 'A compact icon rail that expands on hover and can be pinned open. Becomes a bottom tab bar on phones. Best for maximum content space.'],
            ['slug' => 'floating', 'group' => 'sidebar', 'name' => 'Floating sidebar', 'preview_path' => 'sidebar-previews/sidebar-floating.html',
                'description' => 'A rounded card sidebar with collapsible groups and a floating top bar. Slides in as a floating panel on small screens.'],
            ['slug' => 'brand', 'group' => 'sidebar', 'name' => 'Brand sidebar', 'preview_path' => 'sidebar-previews/sidebar-brand.html',
                'description' => "A sidebar filled with the tenant's accent colors that can be collapsed to icons. Best for a strong brand presence."],
            ['slug' => 'dual', 'group' => 'sidebar', 'name' => 'Dual sidebar', 'preview_path' => 'sidebar-previews/sidebar-dual.html',
                'description' => 'An icon rail picks the section, a second panel lists its pages. Both slide in together on small screens. Best for large, deep menus.'],
            ['slug' => 'topbar', 'group' => 'topbar', 'name' => 'Top bar', 'preview_path' => 'sidebar-previews/topbar-simple.html',
                'description' => 'A horizontal menu with an underlined active page and a dropdown menu on small screens. Best for few main pages.'],
            ['slug' => 'tabs', 'group' => 'topbar', 'name' => 'Two-tier header', 'preview_path' => 'sidebar-previews/topbar-tabs.html',
                'description' => 'A header row and a row of tabs that scroll sideways on small screens. Best for several equal sections.'],
            ['slug' => 'mega', 'group' => 'topbar', 'name' => 'Mega menu', 'preview_path' => 'sidebar-previews/topbar-mega.html',
                'description' => 'Top bar groups open large panels with icons and descriptions; expandable sections on small screens. Best for grouped features.'],
            ['slug' => 'pill', 'group' => 'topbar', 'name' => 'Floating pill', 'preview_path' => 'sidebar-previews/topbar-pill.html',
                'description' => 'A centered, floating pill menu that moves to the bottom on phones. Best for a light, app-like feel.'],
        ];
    }
};
