<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pond extends Model
{
    protected $fillable = [
        'farmer_id',
        'pond_name',
        'location',
        'fish_species',
        'size',
        'size_unit',
        'stocking_capacity',
        'description',
        'status',
    ];

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function sensors(): HasMany
    {
        return $this->hasMany(Sensor::class);
    }
}
