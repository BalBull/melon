<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingRecord extends Model
{
    protected $fillable = ['vehicle_id', 'parking_space_id', 'check_in', 'check_out', 'total_cost'];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function parkingSpace()
    {
        return $this->belongsTo(ParkingSpace::class);
    }

    public function calculateCost()
    {
        if (!$this->check_out) {
            return null;
        }

        // check_in and check_out are already Carbon instances due to casts
        $hours = $this->check_in->diffInHours($this->check_out);
        $hours = max($hours, 1); // Minimal 1 jam

        $hourlyRate = $this->vehicle->vehicleType->hourly_rate;
        $dailyRate = $this->vehicle->vehicleType->daily_rate;

        // Jika lebih dari 8 jam, gunakan daily rate
        if ($hours >= 8 && $dailyRate) {
            return $dailyRate;
        }

        return $hours * $hourlyRate;
    }
}
