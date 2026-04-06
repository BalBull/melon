<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parkir Sekarang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('parking.dashboard') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Parkir Sekarang</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <!-- Error/Success Notification -->
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-600 text-red-700 rounded">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">❌</span>
                        <div>
                            <p class="font-bold">Error</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-600 text-green-700 rounded">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">✅</span>
                        <div>
                            <p class="font-bold">Sukses</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
                <form action="{{ route('parking.store-park-now') }}" method="POST">
                    @csrf

                    <!-- License Plate -->
                    <div class="mb-6">
                        <label for="license_plate" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Plat Kendaraan *</label>
                        <input 
                            type="text" 
                            id="license_plate" 
                            name="license_plate" 
                            required 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent uppercase"
                            placeholder="Contoh: B 1234 ABC"
                            value="{{ old('license_plate') }}"
                        >
                        @error('license_plate')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Vehicle Type -->
                    <div class="mb-6">
                        <label for="vehicle_type_id" class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kendaraan *</label>
                        <select id="vehicle_type_id" name="vehicle_type_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            <option value="">-- Pilih Jenis Kendaraan --</option>
                            @foreach($vehicleTypes as $type)
                                <option value="{{ $type->id }}" {{ old('vehicle_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} (Rp {{ number_format($type->hourly_rate, 0, ',', '.') }}/jam)
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_type_id')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Parking Space Selection -->
                    <div class="mb-6">
                        <label for="parking_space_id" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Area Parkir *</label>
                        <select id="parking_space_id" name="parking_space_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                            <option value="">-- Pilih Area Parkir --</option>
                            @foreach($availableParkingSpaces as $space)
                                <option value="{{ $space->id }}">{{ $space->space_number }}</option>
                            @endforeach
                        </select>
                        @error('parking_space_id')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                            ✓ Parkir Sekarang
                        </button>
                        <a href="{{ route('parking.dashboard') }}" class="flex-1 bg-gray-400 text-white px-6 py-3 rounded-lg hover:bg-gray-500 transition font-semibold text-center">
                            Batal
                        </a>
                    </div>
                </form>
            </div>


        </main>
    </div>
</body>
</html>
