<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Parkir</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="text-center">
            <!-- Logo / Title -->
            <div class="mb-8">
                <div class="inline-block bg-blue-600 text-white px-8 py-4 rounded-full text-4xl font-bold mb-4">
                    🅿️ PARKIR
                </div>
                <h1 class="text-5xl font-bold text-gray-900 mb-2">Sistem Manajemen Parkir</h1>
                <p class="text-xl text-gray-600">Kelola area parkir Anda dengan mudah dan efisien</p>
            </div>

            <!-- Features -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto mb-12">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="text-4xl mb-4">📊</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Dashboard</h3>
                    <p class="text-gray-600">Lihat statistik real-time tempat parkir yang terisi dan tersedia</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="text-4xl mb-4">🚗</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Kelola Kendaraan</h3>
                    <p class="text-gray-600">Daftarkan dan kelola data kendaraan dengan mudah</p>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="text-4xl mb-4">💰</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Perhitungan Biaya</h3>
                    <p class="text-gray-600">Hitung biaya parkir otomatis berdasarkan durasi</p>
                </div>
            </div>

            <!-- Action Button -->
            <div class="flex flex-col gap-4 max-w-md mx-auto">
                <a href="{{ route('parking.dashboard') }}" class="bg-blue-600 text-white px-8 py-4 rounded-lg hover:bg-blue-700 transition text-lg font-semibold w-full text-center">
                    → Buka Dashboard Parkir
                </a>
                <a href="{{ route('vehicles.index') }}" class="bg-gray-200 text-gray-900 px-8 py-4 rounded-lg hover:bg-gray-300 transition text-lg font-semibold w-full text-center">
                    → Manajemen Kendaraan
                </a>
            </div>

            <!-- Footer -->
            <div class="mt-16 text-gray-600 text-sm">
                <p>Aplikasi Manajemen Parkir &copy; 2026</p>
            </div>
        </div>
    </div>
</body>
</html>
