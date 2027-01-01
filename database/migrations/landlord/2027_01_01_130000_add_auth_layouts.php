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
        Schema::table('layouts', function (Blueprint $table) {
            $table->string('type')->default('app')->after('id')->index();
        });

        $now = now();
        DB::table('layouts')->insert(array_map(fn (array $layout, int $i) => $layout + [
            'type' => 'auth',
            'view' => "tenant.layouts.auth.{$layout['slug']}",
            'path' => "resources/views/tenant/layouts/auth/{$layout['slug']}.blade.php",
            'sort_order' => ($i + 1) * 10,
            'is_active' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ], $this->layouts(), array_keys($this->layouts())));

        Schema::table('tenants', function (Blueprint $table) {
            $table->foreignId('auth_layout_id')->nullable()->after('layout_id')->constrained('layouts')->nullOnDelete();
        });

        DB::table('tenants')->update(['auth_layout_id' => DB::table('layouts')->where('slug', 'split')->value('id')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('auth_layout_id');
        });

        DB::table('layouts')->where('type', 'auth')->delete();

        Schema::table('layouts', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropColumn('type');
        });
    }

    /**
     * @return list<array<string, string>>
     */
    private function layouts(): array
    {
        return [
            ['slug' => 'split', 'group' => 'split', 'name' => 'Form left, panel right', 'preview_path' => 'auth-layouts/desc-right.html',
                'description' => 'The form on the left and a panel in the tenant colors on the right. Only the form shows on small screens.'],
            ['slug' => 'split-reverse', 'group' => 'split', 'name' => 'Panel left, form right', 'preview_path' => 'auth-layouts/desc-left.html',
                'description' => 'The tenant panel on the left and the form on the right. Only the form shows on small screens.'],
            ['slug' => 'boxed', 'group' => 'split', 'name' => 'Boxed split', 'preview_path' => 'auth-layouts/boxed.html',
                'description' => 'The form and the panel together in one centred box, like a dialog.'],
            ['slug' => 'centered', 'group' => 'single', 'name' => 'Centred form', 'preview_path' => 'auth-layouts/center.html',
                'description' => 'Only the form, in the middle of the page. Best for a quiet, focused sign-in.'],
            ['slug' => 'banner', 'group' => 'single', 'name' => 'Banner on top', 'preview_path' => 'auth-layouts/stacked.html',
                'description' => 'The welcome text as a wide banner, with the form card overlapping its lower edge. The banner also shows on phones.'],
        ];
    }
};
