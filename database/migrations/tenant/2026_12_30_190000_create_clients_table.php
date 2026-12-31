<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('company_name')->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('phone', 30)->nullable();
            $table->string('tax_number', 30)->nullable();
            $table->string('street')->nullable();
            $table->string('building_number', 20)->nullable();
            $table->string('apartment_number', 20)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('city', 100)->nullable();
            $table->char('country_code', 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['last_name', 'first_name']);
        });

        Schema::create('client_fields', function (Blueprint $table) {
            $table->id();
            $table->string('machine_name', 64)->unique();
            $table->string('display_name');
            $table->string('type', 20);
            $table->timestamps();
        });

        Schema::create('client_field_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_field_id')->constrained()->cascadeOnDelete();
            $table->text('value')->nullable();
            $table->timestamps();

            $table->unique(['client_id', 'client_field_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_field_values');
        Schema::dropIfExists('client_fields');
        Schema::dropIfExists('clients');
    }
};
