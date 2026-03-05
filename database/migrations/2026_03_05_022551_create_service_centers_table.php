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
        Schema::create('service_centers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subholding_id')->nullable()->constrained()->nullOnDelete();
            $table->string('center_type')->index();
            $table->string('name');
            $table->string('city')->index();
            $table->text('address');
            $table->string('phone')->nullable();
            $table->string('maps_url')->nullable();
            $table->string('operating_hours')->nullable();
            $table->boolean('is_test_ride_available')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_centers');
    }
};
