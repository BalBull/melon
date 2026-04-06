<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model
{
    protected $fillable = ['name', 'hourly_rate', 'daily_rate'];

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function parkingSpaces()
    {
        return $this->hasMany(ParkingSpace::class);
    }
}
