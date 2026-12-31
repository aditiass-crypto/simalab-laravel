<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Calibration extends Model
{
    protected $fillable = [
        'equipment_id',
        'calibration_date',
        'due_date',
        'certificate_number',
        'provider',
        'result',
        'cost',
        'notes',
    ];

    protected $casts = [
        'calibration_date' => 'date',
        'due_date' => 'date',
        'cost' => 'decimal:2',
    ];

    public const RESULTS = [
        'lulus' => 'Lulus',
        'lulus_bersyarat' => 'Lulus Bersyarat',
        'tidak_lulus' => 'Tidak Lulus',
    ];

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
