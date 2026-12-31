<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'code',
        'name',
        'brand',
        'model',
        'serial_number',
        'category_id',
        'location_id',
        'purchase_date',
        'purchase_price',
        'condition',
        'status',
        'calibration_interval_months',
        'last_calibration_date',
        'next_calibration_date',
        'maintenance_interval_months',
        'last_maintenance_date',
        'next_maintenance_date',
        'notes',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'purchase_price' => 'decimal:2',
        'last_calibration_date' => 'date',
        'next_calibration_date' => 'date',
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
    ];

    public const CONDITIONS = [
        'baik' => 'Baik',
        'rusak_ringan' => 'Rusak Ringan',
        'rusak_berat' => 'Rusak Berat',
        'dalam_perbaikan' => 'Dalam Perbaikan',
        'tidak_aktif' => 'Tidak Aktif',
    ];

    public const STATUSES = [
        'aktif' => 'Aktif',
        'nonaktif' => 'Nonaktif',
        'dipinjam' => 'Dipinjam',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class)->latest('maintenance_date');
    }

    public function calibrations(): HasMany
    {
        return $this->hasMany(Calibration::class)->latest('calibration_date');
    }

    public function getConditionLabelAttribute(): string
    {
        return self::CONDITIONS[$this->condition] ?? ucfirst($this->condition);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getCalibrationStatusAttribute(): string
    {
        if (!$this->next_calibration_date) {
            return 'belum_terjadwal';
        }
        $today = Carbon::today();
        if ($this->next_calibration_date->lt($today)) {
            return 'terlambat';
        }
        if ($this->next_calibration_date->lte($today->copy()->addDays(30))) {
            return 'segera';
        }
        return 'aman';
    }

    public function getMaintenanceStatusAttribute(): string
    {
        if (!$this->next_maintenance_date) {
            return 'belum_terjadwal';
        }
        $today = Carbon::today();
        if ($this->next_maintenance_date->lt($today)) {
            return 'terlambat';
        }
        if ($this->next_maintenance_date->lte($today->copy()->addDays(30))) {
            return 'segera';
        }
        return 'aman';
    }
}
