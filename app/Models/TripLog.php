<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripLog extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'departed_at' => 'datetime',
        'returned_at' => 'datetime',
        'is_full_compliant' => 'boolean',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}