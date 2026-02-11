<?php
// database/migrations/2024_01_01_000000_create_water_quality_data_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('water_quality_data', function (Blueprint $table) {
            $table->id();
            $table->decimal('ph', 4, 2);
            $table->decimal('turbidity', 6, 2);
            $table->decimal('temperature', 5, 2);
            $table->decimal('dissolved_oxygen', 5, 2);
            $table->decimal('depth', 8, 2);
            $table->decimal('conductivity', 8, 2)->nullable();
            $table->decimal('tds', 8, 2)->nullable();
            $table->decimal('salinity', 6, 2)->nullable();
            $table->decimal('battery_level', 5, 2);
            $table->decimal('distance_from_base', 8, 2);
            $table->decimal('water_pressure', 8, 2);
            $table->string('drone_status', 20);
            $table->json('gps_coordinates')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('water_quality_data');
    }
};