<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the child_weights table for storing real-time weight data
     * from ESP8266 + HX711 IoT devices.
     */
    public function up(): void
    {
        Schema::create('child_weights', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number', 100)->index();
            $table->decimal('weight', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('child_weights');
    }
};