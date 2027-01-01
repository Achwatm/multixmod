<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The Tasks module becomes Tickets. The row keeps its id, so tenants that had it switched on keep it.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('modules')->where('model', 'App\Models\Task')->update([
            'name' => 'Tickets',
            'model' => 'App\Models\Ticket',
            'description' => 'Support requests from clients and staff, with priorities, due dates and a status from open to closed.',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('modules')->where('model', 'App\Models\Ticket')->update([
            'name' => 'Tasks',
            'model' => 'App\Models\Task',
            'description' => 'To-dos with assignees, due dates and priorities to keep the team on track.',
            'updated_at' => now(),
        ]);
    }
};
