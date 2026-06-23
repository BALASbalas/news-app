<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceReading;
use Illuminate\Http\Request;

class LatestWeightController extends Controller
{
    /**
     * Return the latest device weight reading from the ESP8266 scale.
     *
     * The device is SHARED across all children, so this endpoint does NOT
     * use child_id. Instead it queries the device_readings buffer table
     * which stores the latest reading per serial_number.
     *
     * GET /api/device/latest-weight?serial_number=68C63AD1A1A4
     * GET /api/device/latest-weight  (returns the single most recent reading overall)
     *
     * Returns:
     *   {
     *       "weight": 12.50,
     *       "serial_number": "68C63AD1A1A4",
     *       "measured_at": "2026-06-23T14:30:00+00:00"
     *   }
     *
     * If no reading exists, returns 404 with "No device measurement available."
     */
    public function latest(Request $request)
    {
        // Validate optional serial_number
        $validated = $request->validate([
            'serial_number' => 'sometimes|string|max:100',
        ]);

        $query = DeviceReading::query();

        // If a specific serial_number is requested, filter by it
        if (!empty($validated['serial_number'])) {
            $query->forSerial($validated['serial_number']);
        }

        // Get the most recent reading (latest updated_at)
        $latest = $query->latest('updated_at')->first();

        if (!$latest) {
            return response()->json([
                'message' => 'No device measurement available.',
            ], 404);
        }

        return response()->json([
            'weight'        => (float) $latest->weight_kg,
            'serial_number' => $latest->serial_number,
            'measured_at'   => $latest->measured_at
                ? $latest->measured_at->format('Y-m-d H:i:s')
                : $latest->created_at->format('Y-m-d H:i:s'),
        ]);
    }
}