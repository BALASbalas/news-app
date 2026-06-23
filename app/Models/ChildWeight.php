<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChildWeight extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'child_weights';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'child_id',
        'serial_number',
        'measurement_type',
        'weight',
        'height_cm',
        'muac_cm',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'weight' => 'decimal:2',
        'height_cm' => 'decimal:2',
        'muac_cm' => 'decimal:2',
    ];

    /**
     * Get the child that owns this weight record.
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }
}