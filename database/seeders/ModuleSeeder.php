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
            ['name' => 'Landing page', 'model' => 'App\Modules\LandingPage', 'description' => 'A public start page for the portal with its modules and a sign-in link. Without it, visitors go straight to the log-in page.'],
            ['name' => 'Logs', 'model' => 'App\Models\ActivityLog', 'description' => 'A record of who did what and when, such as sign-ins and changes to clients, orders and tickets.'],
            ['name' => 'Calendar', 'model' => 'App\Models\Event', 'description' => 'Events, meetings and deadlines in a shared calendar, with reminders for the people taking part.'],
            ['name' => 'Notifications', 'model' => 'App\Models\Notification', 'description' => 'Alerts inside the portal and by email when something needs attention, like a new order or ticket reply.'],
            ['name' => 'Documents', 'model' => 'App\Models\Document', 'description' => 'Files such as contracts and manuals, organised in folders and shared with employees or clients.'],
            ['name' => 'Lists', 'model' => 'App\Models\CustomList', 'description' => 'Custom lists for anything else the team wants to keep track of, like suppliers or checklists.'],
        ];

        foreach ($modules as $module) {
            Module::firstOrCreate(['model' => $module['model']], $module);
        }
    }
}
