<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->string('theme')->default('dark')->after('role');
        });

        // Optional brand colors for a tenant's portal. Empty means the default colors.
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('accent_color', 7)->nullable()->after('database');
            $table->string('accent_color_2', 7)->nullable()->after('accent_color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['accent_color', 'accent_color_2']);
        });

        Schema::table('staff', function (Blueprint $table) {
            $table->dropColumn('theme');
        });
    }
};
