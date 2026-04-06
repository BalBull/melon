<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('vehicleType')->paginate(10);
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $vehicleTypes = VehicleType::all();
        return view('vehicles.create', compact('vehicleTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'license_plate' => 'required|unique:vehicles',
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
            'owner_name' => 'required|string',
            'owner_phone' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        Vehicle::create($validated);
        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil ditambahkan');
    }

    public function edit(Vehicle $vehicle)
    {
        $vehicleTypes = VehicleType::all();
        return view('vehicles.edit', compact('vehicle', 'vehicleTypes'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'license_plate' => 'required|unique:vehicles,license_plate,' . $vehicle->id,
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
            'owner_name' => 'required|string',
            'owner_phone' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $vehicle->update($validated);
        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil diperbarui');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil dihapus');
    }
}
