<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the Logs, Calendar, Notifications and Documents modules as planned, without switching them on for any tenant.
 */
return new class extends Migration
{
    /**
     * @var list<array{name: string, model: string, description: string}>
     */
    private array $modules = [
        ['name' => 'Logs', 'model' => 'App\Models\ActivityLog', 'description' => 'A record of who did what and when, such as sign-ins and changes to clients, orders and tickets.'],
        ['name' => 'Calendar', 'model' => 'App\Models\Event', 'description' => 'Events, meetings and deadlines in a shared calendar, with reminders for the people taking part.'],
        ['name' => 'Notifications', 'model' => 'App\Models\Notification', 'description' => 'Alerts inside the portal and by email when something needs attention, like a new order or ticket reply.'],
        ['name' => 'Documents', 'model' => 'App\Models\Document', 'description' => 'Files such as contracts and manuals, organised in folders and shared with employees or clients.'],
    ];

    public function up(): void
    {
        $now = now();

        foreach ($this->modules as $module) {
            if (DB::table('modules')->where('model', $module['model'])->doesntExist()) {
                DB::table('modules')->insert($module + ['created_at' => $now, 'updated_at' => $now]);
            }
        }
    }

    public function down(): void
    {
        $modules = DB::table('modules')->whereIn('model', array_column($this->modules, 'model'))->pluck('id');

        DB::table('module_tenant')->whereIn('module_id', $modules)->delete();
        DB::table('modules')->whereIn('id', $modules)->delete();
    }
};
