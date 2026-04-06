<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Minecraft Parking System</title>
    <link rel="stylesheet" href="{{ asset('css/minecraft.css') }}">
    <style>
        @keyframes popIn {
            0% {
                transform: scale(0) translateY(30px);
                opacity: 0;
            }
            50% {
                transform: scale(1.05) translateY(-5px);
            }
            100% {
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }

        .pop-in {
            animation: popIn 1.2s cubic-bezier(0.34, 0.8, 0.64, 1);
            transform-origin: center center;
        }
    </style>
</head>
<body style="
    background: linear-gradient(180deg, #87ceeb 0%, #87ceeb 70%, #5fb644 70%, #5fb644 100%);
    min-height: 100vh;
">
    <div style="min-height: 100vh; display: flex; flex-direction: column;">
        <!-- Header -->
        <header style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: linear-gradient(135deg, #7c5025 0%, #5c3a1f 100%); border-bottom: 4px solid #000;">
            <div>
                <h2 style="color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0; font-size: 16px;">🅿️ PETUGAS PARKING AREA</h2>
                <p style="color: #ffd700; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); margin: 4px 0 0 0; font-size: 8px;">Role: Petugas | User: {{ auth()->user()->name ?? 'Petugas' }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="minecraft-btn btn-danger">🚪 EXIT</button>
            </form>
        </header>

        <!-- Main Content -->
        <main style="flex: 1; padding: 20px;">
            <div style="max-width: 1200px; margin: 0 auto;">
                <div style="margin-bottom: 24px;">
                    <h1 style="font-size: 20px; color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0 0 8px 0;">📊 DASHBOARD PETUGAS</h1>
                    <p style="color: #ffd700; margin: 0; font-size: 9px;">Kelola kendaraan dan tempat parkir dengan mudah</p>
                </div>

                <!-- Menu Cards -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                    
                    <!-- Card 1: Parkir Kendaraan -->
                    <div class="minecraft-panel pop-in" style="padding: 16px; animation-delay: 0s;">
                        <div style="text-align: center; font-size: 32px; margin-bottom: 12px;">🚗</div>
                        <h3 style="font-size: 12px; font-weight: bold; color: #333; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); margin: 0 0 8px 0; text-align: center;">PARKIR KENDARAAN</h3>
                        <p style="font-size: 9px; color: #555; margin: 0 0 12px 0; text-align: center;">Masukkan nomor kendaraan yang akan parkir</p>
                        <a href="{{ route('parking.park-now') }}" class="minecraft-btn btn-grass" style="display: block; text-align: center; padding: 10px; font-size: 9px; color: #fff; font-weight: bold; text-decoration: none;">
                            INPUT PARKIR →
                        </a>
                    </div>

                    <!-- Card 2: Pilih Jenis Kendaraan -->
                    <div class="minecraft-panel pop-in" style="padding: 16px; animation-delay: 0.1s;">
                        <div style="text-align: center; font-size: 32px; margin-bottom: 12px;">🚙</div>
                        <h3 style="font-size: 12px; font-weight: bold; color: #333; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); margin: 0 0 8px 0; text-align: center;">JENIS KENDARAAN</h3>
                        <p style="font-size: 9px; color: #555; margin: 0 0 12px 0; text-align: center;">Tentukan jenis kendaraan (mobil, motor, dsb.)</p>
                        <a href="{{ route('vehicles.index') }}" class="minecraft-btn btn-grass" style="display: block; text-align: center; padding: 10px; font-size: 9px; color: #fff; font-weight: bold; text-decoration: none;">
                            PILIH JENIS →
                        </a>
                    </div>

                    <!-- Card 3: Cek Area Parkir -->
                    <div class="minecraft-panel pop-in" style="padding: 16px; animation-delay: 0.2s;">
                        <div style="text-align: center; font-size: 32px; margin-bottom: 12px;">📍</div>
                        <h3 style="font-size: 12px; font-weight: bold; color: #333; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); margin: 0 0 8px 0; text-align: center;">CEK AREA PARKIR</h3>
                        <p style="font-size: 9px; color: #555; margin: 0 0 12px 0; text-align: center;">Lihat slot parkir yang kosong</p>
                        <a href="{{ route('parking.check-in') }}" class="minecraft-btn btn-grass" style="display: block; text-align: center; padding: 10px; font-size: 9px; color: #fff; font-weight: bold; text-decoration: none;">
                            CEK AREA →
                        </a>
                    </div>

                </div>
            </div>
        </main>
    </div>

    @if(session('success'))
        <script>
            alert('{{ session('success') }}');
        </script>
    @endif
    @if(session('error'))
        <script>
            alert('{{ session('error') }}');
        </script>
    @endif
</body>
</html>
