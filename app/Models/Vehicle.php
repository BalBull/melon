<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = ['license_plate', 'vehicle_type_id', 'owner_name', 'owner_phone', 'notes'];

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class);
    }

    public function parkingRecords()
    {
        return $this->hasMany(ParkingRecord::class);
    }
}
