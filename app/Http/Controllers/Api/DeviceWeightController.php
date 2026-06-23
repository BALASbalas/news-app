<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceReading;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DeviceWeightController extends Controller
{
    /**
     * Handle incoming weight data from ESP8266 + HX711 scale.
     *
     * The ESP sends ONLY:
     *   - serial_number (the device's unique identifier)
     *   - weight_kg     (the measured weight in kilograms)
     *
     * NO child_id here. The device is SHARED across all children.
     * This endpoint simply stores the latest reading per serial_number
     * in the device_readings buffer table.
     *
     * When a user later creates a GrowthMeasurement, they select a child
     * and the latest reading from this device gets assigned to that child.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // GET request = API info (health check)
        if ($request->isMethod('get')) {
            return response()->json([
                'status'   => 'ok',
                'message'  => 'ESP8266 weight endpoint. Send POST with serial_number + weight_kg.',
                'endpoint' => '/api/device/weight',
                'method'   => 'POST',
                'expected_fields' => [
                    'serial_number' => 'string|required - Device serial number (e.g. "68C63AD1A1A4")',
                    'weight_kg'     => 'numeric|required - Weight in kilograms (e.g. 12.50)',
                ],
            ]);
        }

        // Validate: only serial_number and weight_kg are required
        $validated = $request->validate([
            'serial_number' => 'required|string|max:100',
            'weight_kg'     => 'required|numeric|min:0|max:999.999',
        ]);

        $serialNumber = $validated['serial_number'];
        $weightKg     = $validated['weight_kg'];

        Log::info('ESP8266 weight reading received', [
            'serial_number' => $serialNumber,
            'weight_kg'     => $weightKg,
        ]);

        // UPSERT: keep only the latest reading per serial_number
        // Using updateOrCreate ensures one row per device (unique by serial_number)
        $reading = DeviceReading::updateOrCreate(
            ['serial_number' => $serialNumber],
            [
                'weight_kg'   => $weightKg,
                'measured_at' => now(),
            ]
        );

        Log::info('DeviceReading saved/updated', [
            'id'            => $reading->id,
            'serial_number' => $serialNumber,
            'weight_kg'     => $weightKg,
        ]);

        return response()->json([
            'status'        => 'ok',
            'message'       => 'Weight reading stored successfully.',
            'serial_number' => $serialNumber,
            'weight_kg'     => (float) $weightKg,
            'stored_at'     => $reading->measured_at->toIso8601String(),
        ]);
    }
}