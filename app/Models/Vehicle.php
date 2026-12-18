<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $guarded = ['id'];

    public function tripLogs()
    {
        return $this->hasMany(TripLog::class);
    }

    public function activeTrip()
    {
        return $this->hasOne(TripLog::class)->where('status', 'ongoing')->latestOfMany();
    }
}