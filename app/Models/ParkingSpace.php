<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingSpace extends Model
{
    protected $fillable = ['space_number', 'vehicle_type_id', 'is_occupied'];

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class);
    }

    public function parkingRecords()
    {
        return $this->hasMany(ParkingRecord::class);
    }
}
