<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kendaraan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('parking.dashboard') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Manajemen Kendaraan</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <!-- Add Vehicle Button -->
            <div class="mb-6">
                <a href="{{ route('vehicles.create') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition">
                    + Tambah Kendaraan
                </a>
            </div>

            <!-- Vehicles Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Plat Nomor</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Kendaraan</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Pemilik</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Telepon</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($vehicles as $vehicle)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $vehicle->license_plate }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $vehicle->vehicleType->name }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $vehicle->owner_name }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $vehicle->owner_phone ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="bg-pink-600 text-white px-3 py-1 rounded hover:bg-pink-700 text-sm transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('vehicles.destroy', $vehicle->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-sm transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                        Tidak ada kendaraan terdaftar
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $vehicles->links() }}
            </div>
        </main>
    </div>

    @if(session('success'))
        <script>
            alert('{{ session('success') }}');
        </script>
    @endif
</body>
</html>
