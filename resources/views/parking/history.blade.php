<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-pink-600 text-white p-6">
            <div class="container mx-auto">
                <a href="{{ route('parking.dashboard') }}" class="text-pink-100 hover:text-white">← Kembali</a>
                <h1 class="text-3xl font-bold mt-2">Riwayat Parkir</h1>
            </div>
        </header>

        <!-- Main Content -->
        <main class="container mx-auto p-6">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Plat Nomor</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Kendaraan</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Pemilik</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tempat Parkir</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Check-In</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Check-Out</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Durasi</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Biaya</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse($records as $record)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $record->vehicle->license_plate }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $record->vehicle->vehicleType->name }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $record->vehicle->owner_name }}</td>
                                    <td class="px-6 py-4 font-semibold">{{ $record->parkingSpace->space_number }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $record->check_in->format('d/m/Y H:i') }}</td>
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $record->check_out ? $record->check_out->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
                                        @if($record->check_out)
                                            {{ $record->check_in->diffInHours($record->check_out) + 1 }} jam
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-green-600">
                                        @if($record->total_cost)
                                            Rp {{ number_format($record->total_cost, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                        Tidak ada riwayat parkir
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $records->links() }}
            </div>
        </main>
    </div>
</body>
</html>
