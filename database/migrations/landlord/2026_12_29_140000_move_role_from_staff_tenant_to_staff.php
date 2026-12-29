<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * The role now belongs to the staff member: admins can access every tenant,
     * other roles only the tenants they are assigned to in staff_tenant.
     */
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->string('role')->default('support')->after('email');
        });

        Schema::table('staff_tenant', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_tenant', function (Blueprint $table) {
            $table->string('role')->default('support')->after('tenant_id');
        });

        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
