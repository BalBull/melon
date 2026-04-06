<?php

namespace Database\Seeders;

use App\Models\ParkingSpace;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Database\Seeder;

class ParkingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat jenis kendaraan
        $vehicleTypes = [
            ['name' => 'Sepeda', 'hourly_rate' => 1000, 'daily_rate' => 5000],
            ['name' => 'Motor', 'hourly_rate' => 2000, 'daily_rate' => 15000],
            ['name' => 'Truk/Bus', 'hourly_rate' => 10000, 'daily_rate' => 60000],
        ];

        foreach ($vehicleTypes as $type) {
            VehicleType::create($type);
        }

        // Buat tempat parkir
        $parkingAreas = ['A', 'B', 'C', 'D', 'E'];
        $spaceNumbers = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

        foreach ($parkingAreas as $area) {
            foreach ($spaceNumbers as $number) {
                ParkingSpace::create([
                    'space_number' => $area . $number,
                    'vehicle_type_id' => null,
                    'is_occupied' => false,
                ]);
            }
        }

        // Buat kendaraan sample untuk testing
        $sampleVehicles = [
            ['license_plate' => 'B 1234 ABC', 'vehicle_type_id' => 2, 'owner_name' => 'Budi Santoso', 'owner_phone' => '08123456789', 'notes' => 'Motor pribadi'],
            ['license_plate' => 'B 5678 DEF', 'vehicle_type_id' => 1, 'owner_name' => 'Siti Nurhaliza', 'owner_phone' => '08234567890', 'notes' => 'Sepeda'],
            ['license_plate' => 'B 9012 GHI', 'vehicle_type_id' => 2, 'owner_name' => 'Ahmad Syaiful', 'owner_phone' => '08345678901', 'notes' => 'Motor operasional'],
            ['license_plate' => 'B 3456 JKL', 'vehicle_type_id' => 3, 'owner_name' => 'PT Maju Jaya', 'owner_phone' => '08456789012', 'notes' => 'Bus pengiriman'],
            ['license_plate' => 'B 7890 MNO', 'vehicle_type_id' => 2, 'owner_name' => 'Rini Wijaya', 'owner_phone' => '08567890123', 'notes' => 'Motor kantor'],
        ];

        foreach ($sampleVehicles as $vehicle) {
            Vehicle::create($vehicle);
        }
    }
}
