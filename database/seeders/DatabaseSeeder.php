<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the landlord database.
     */
    public function run(): void
    {
        Staff::factory()->admin()->create([
            'name' => 'Test Staff',
            'email' => 'staff@example.com',
        ]);

        $this->call(ModuleSeeder::class);
    }
}
