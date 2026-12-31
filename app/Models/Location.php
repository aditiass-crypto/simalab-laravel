<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = ['name', 'building', 'pic_name', 'description'];

    public function equipments(): HasMany
    {
        return $this->hasMany(Equipment::class);
    }
}
