<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the Landing page module and switches it on for existing tenants, so their start page stays as it was.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        if (DB::table('modules')->where('model', 'App\Modules\LandingPage')->doesntExist()) {
            DB::table('modules')->insert([
                'name' => 'Landing page',
                'model' => 'App\Modules\LandingPage',
                'description' => 'A public start page for the portal with its modules and a sign-in link. Without it, visitors go straight to the log-in page.',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $module = DB::table('modules')->where('model', 'App\Modules\LandingPage')->value('id');
        $active = DB::table('module_tenant')->where('module_id', $module)->pluck('tenant_id');

        DB::table('module_tenant')->insert(DB::table('tenants')->whereNotIn('id', $active)->pluck('id')->map(fn ($tenant) => [
            'module_id' => $module,
            'tenant_id' => $tenant,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all());
    }

    public function down(): void
    {
        $module = DB::table('modules')->where('model', 'App\Modules\LandingPage')->value('id');

        DB::table('module_tenant')->where('module_id', $module)->delete();
        DB::table('modules')->where('id', $module)->delete();
    }
};
