<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kendaraan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-blue-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('vehicles.index') }}" class="text-blue-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Edit Kendaraan</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
                <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- License Plate -->
                    <div class="mb-6">
                        <label for="license_plate" class="block text-sm font-semibold text-gray-700 mb-2">Plat Nomor *</label>
                        <input 
                            type="text" 
                            id="license_plate" 
                            name="license_plate" 
                            required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            value="{{ old('license_plate', $vehicle->license_plate) }}"
                        >
                        @error('license_plate')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Vehicle Type -->
                    <div class="mb-6">
                        <label for="vehicle_type_id" class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kendaraan *</label>
                        <select id="vehicle_type_id" name="vehicle_type_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">-- Pilih Jenis Kendaraan --</option>
                            @foreach($vehicleTypes as $type)
                                <option value="{{ $type->id }}" {{ old('vehicle_type_id', $vehicle->vehicle_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_type_id')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Owner Name -->
                    <div class="mb-6">
                        <label for="owner_name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Pemilik *</label>
                        <input 
                            type="text" 
                            id="owner_name" 
                            name="owner_name" 
                            required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            value="{{ old('owner_name', $vehicle->owner_name) }}"
                        >
                        @error('owner_name')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Owner Phone -->
                    <div class="mb-6">
                        <label for="owner_phone" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon</label>
                        <input 
                            type="text" 
                            id="owner_phone" 
                            name="owner_phone" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            value="{{ old('owner_phone', $vehicle->owner_phone) }}"
                        >
                        @error('owner_phone')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="mb-6">
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Catatan</label>
                        <textarea 
                            id="notes" 
                            name="notes" 
                            rows="4"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        >{{ old('notes', $vehicle->notes) }}</textarea>
                        @error('notes')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                            ✓ Simpan
                        </button>
                        <a href="{{ route('vehicles.index') }}" class="flex-1 bg-gray-400 text-white px-6 py-3 rounded-lg hover:bg-gray-500 transition font-semibold text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
