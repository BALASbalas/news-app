<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * DeviceReading
 *
 * Temporary buffer for raw ESP8266 + HX711 weight scale readings.
 *
 * IMPORTANT ARCHITECTURE:
 * - This table stores ONLY serial_number + weight_kg
 * - NO child_id – the device is SHARED across all children
 * - Only the LATEST reading per serial_number is kept (upsert by serial_number)
 * - When a user clicks "Save Measurement" in the UI with a selected child,
 *   the weight is taken from here, assigned to child_id, and saved to
 *   child_weights (or growth_measurements).
 *
 * @property int $id
 * @property string $serial_number
 * @property float $weight_kg
 * @property \Illuminate\Support\Carbon|null $measured_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class DeviceReading extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'device_readings';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'serial_number',
        'weight_kg',
        'measured_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'weight_kg'   => 'decimal:2',
        'measured_at' => 'datetime',
    ];

    /**
     * Scope: get the latest reading for a given serial_number.
     */
    public function scopeForSerial($query, string $serialNumber)
    {
        return $query->where('serial_number', $serialNumber);
    }

    /**
     * Scope: get readings newer than a given timestamp.
     */
    public function scopeSince($query, $timestamp)
    {
        return $query->where('measured_at', '>=', $timestamp);
    }
}