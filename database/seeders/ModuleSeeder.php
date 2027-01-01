<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Existing modules are left as they are, so names and descriptions changed in the app are kept.
     */
    public function run(): void
    {
        $modules = [
            ['name' => 'Clients', 'model' => 'App\Models\Client', 'description' => 'Client companies and contact people with their details, notes and history.'],
            ['name' => 'Products', 'model' => 'App\Models\Product', 'description' => 'The product and service catalogue with prices, SKUs and stock levels.'],
            ['name' => 'Orders', 'model' => 'App\Models\Order', 'description' => 'Client orders with their items, totals and status from placed to delivered.'],
            ['name' => 'Invoices', 'model' => 'App\Models\Invoice', 'description' => 'Invoices for orders and services, with due dates and payment status.'],
            ['name' => 'Messages', 'model' => 'App\Models\Message', 'description' => 'Conversations between employees and clients inside the portal.'],
            ['name' => 'Tickets', 'model' => 'App\Models\Ticket', 'description' => 'Support requests from clients and staff, with priorities, due dates and a status from open to closed.'],
            ['name' => 'Processes', 'model' => 'App\Models\Process', 'description' => 'Step-by-step workflows, such as onboarding or approvals, that track progress through each stage.'],
            ['name' => 'Lists', 'model' => 'App\Models\CustomList', 'description' => 'Custom lists for anything else the team wants to keep track of, like suppliers or checklists.'],
        ];

        foreach ($modules as $module) {
            Module::firstOrCreate(['model' => $module['model']], $module);
        }
    }
}
