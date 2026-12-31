<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Maintenance extends Model
{
    protected $fillable = [
        'equipment_id',
        'maintenance_date',
        'type',
        'technician',
        'description',
        'cost',
        'condition_after',
        'status',
        'next_due_date',
        'notes',
    ];

    protected $casts = [
        'maintenance_date' => 'date',
        'next_due_date' => 'date',
        'cost' => 'decimal:2',
    ];

    public const TYPES = [
        'preventif' => 'Preventif',
        'korektif' => 'Korektif / Perbaikan',
        'inspeksi' => 'Inspeksi Rutin',
    ];

    public const STATUSES = [
        'selesai' => 'Selesai',
        'proses' => 'Sedang Proses',
        'dijadwalkan' => 'Dijadwalkan',
    ];

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
