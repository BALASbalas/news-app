<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the device_readings table – a temporary buffer for raw data
     * received from the ESP8266 + HX711 weight scale.
     *
     * IMPORTANT: This table stores ONLY:
     *   - serial_number (device identifier)
     *   - weight_kg     (raw reading from device)
     *
     * NO child_id is stored here. The device is shared across all children.
     * Child assignment happens LATER when a user selects a child and
     * saves the measurement (see DeviceWeightController::store or
     * GrowthMeasurementController::store with is_from_device=true).
     */
    public function up(): void
    {
        Schema::create('device_readings', function (Blueprint $table) {
            $table->id();
            $table->string('serial_number', 100)->index();
            $table->decimal('weight_kg', 8, 2);
            $table->timestamp('measured_at')->nullable()->comment('Timestamp from device or server when received');
            $table->timestamps();

            // Unique per serial_number so we always have the latest reading
            $table->unique('serial_number', 'device_readings_serial_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_readings');
    }
};