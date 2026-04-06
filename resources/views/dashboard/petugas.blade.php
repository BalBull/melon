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
<body>
    <div style="min-height: 100vh; display: flex; flex-direction: column;">
        <!-- Header -->
        <header style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: linear-gradient(135deg, #7c5025 0%, #5c3a1f 100%); border-bottom: 4px solid #000;">
            <div>
                <h2 style="color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0; font-size: 16px;">🅿️ PETUGAS DASHBOARD</h2>
                <p style="color: #ffd700; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); margin: 4px 0 0 0; font-size: 8px;">User: {{ session('user_name') }} | Petugas Mode</p>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="minecraft-btn btn-danger">🚪 EXIT</button>
            </form>
        </header>

        <!-- Main Content -->
        <div style="flex: 1; padding: 20px;">
            <div style="max-width: 1200px; margin: 0 auto;">
                <!-- Page Title -->
                <div style="margin-bottom: 24px;">
                    <h1 style="font-size: 20px; color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0 0 8px 0;">📊 PETUGAS PANEL</h1>
                    <p style="color: #ffd700; margin: 0; font-size: 9px;">Kelola parkir kendaraan dan pantau area</p>
                </div>

                <!-- Quick Actions Menu -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; margin-bottom: 20px;" class="pop-in" style="animation-delay: 0s;">
                    <!-- Parkir Sekarang -->
                    <button onclick="openParkingModal()" style="
                        background: linear-gradient(135deg, #90ee90 0%, #7cb342 100%);
                        border: 2px solid #000;
                        padding: 20px;
                        text-align: center;
                        cursor: pointer;
                        transition: all 0.1s;
                        box-shadow: 4px 4px 0 rgba(0,0,0,0.2);
                    "
                    onmouseover="this.style.boxShadow='5px 5px 0 rgba(0,0,0,0.3)'"
                    onmouseout="this.style.boxShadow='4px 4px 0 rgba(0,0,0,0.2)'">
                        <div style="font-size: 36px; margin-bottom: 8px;">🚗</div>
                        <p style="font-size: 10px; font-weight: bold; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.3); margin: 0;">PARKIR</p>
                        <p style="font-size: 8px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.3); margin: 4px 0 0 0;">Masukkan Kendaraan</p>
                    </button>

                    <!-- Keluar Parkir -->
                    <a href="{{ route('parking.exit-parking') }}" style="
                        background: linear-gradient(135deg, #ffb366 0%, #ff8c42 100%);
                        border: 2px solid #000;
                        padding: 20px;
                        text-align: center;
                        text-decoration: none;
                        transition: all 0.1s;
                        box-shadow: 4px 4px 0 rgba(0,0,0,0.2);
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                    "
                    onmouseover="this.style.boxShadow='5px 5px 0 rgba(0,0,0,0.3)'"
                    onmouseout="this.style.boxShadow='4px 4px 0 rgba(0,0,0,0.2)'">
                        <div style="font-size: 36px; margin-bottom: 8px;">📤</div>
                        <p style="font-size: 10px; font-weight: bold; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.3); margin: 0;">KELUAR</p>
                        <p style="font-size: 8px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.3); margin: 4px 0 0 0;">Keluarkan Kendaraan</p>
                    </a>

                    <!-- Cek Area -->
                    <a href="{{ route('parking.check-in') }}" style="
                        background: linear-gradient(135deg, #87ceeb 0%, #4a9eff 100%);
                        border: 2px solid #000;
                        padding: 20px;
                        text-align: center;
                        text-decoration: none;
                        transition: all 0.1s;
                        box-shadow: 4px 4px 0 rgba(0,0,0,0.2);
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                    "
                    onmouseover="this.style.boxShadow='5px 5px 0 rgba(0,0,0,0.3)'"
                    onmouseout="this.style.boxShadow='4px 4px 0 rgba(0,0,0,0.2)'">
                        <div style="font-size: 36px; margin-bottom: 8px;">📍</div>
                        <p style="font-size: 10px; font-weight: bold; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.3); margin: 0;">CEK AREA</p>
                        <p style="font-size: 8px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.3); margin: 4px 0 0 0;">Lihat Slot Kosong</p>
                    </a>
                </div>

                <!-- Statistics Section -->
                <div class="minecraft-panel-stone pop-in" style="padding: 16px; animation-delay: 0.1s;">
                    <h2 style="font-size: 14px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.7); margin: 0 0 12px 0;">📈 STATISTIK HARI INI</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px;">
                        <div class="stat-box">
                            <div style="font-size: 28px; font-weight: bold; color: #000; margin: 8px 0;">
                                @php
                                    $totalParkedToday = \App\Models\ParkingRecord::whereDate('check_in', today())->count();
                                    echo $totalParkedToday;
                                @endphp
                            </div>
                            <div style="font-size: 8px; color: #333; text-align: center;">MASUK</div>
                        </div>
                        <div class="stat-box">
                            <div style="font-size: 28px; font-weight: bold; color: #000; margin: 8px 0;">
                                @php
                                    $totalCheckedOutToday = \App\Models\ParkingRecord::whereDate('check_out', today())->count();
                                    echo $totalCheckedOutToday;
                                @endphp
                            </div>
                            <div style="font-size: 8px; color: #333; text-align: center;">KELUAR</div>
                        </div>
                        <div class="stat-box">
                            <div style="font-size: 28px; font-weight: bold; color: #000; margin: 8px 0;">
                                @php
                                    $currentlyParked = \App\Models\ParkingRecord::whereNull('check_out')->count();
                                    echo $currentlyParked;
                                @endphp
                            </div>
                            <div style="font-size: 8px; color: #333; text-align: center;">PARKIR</div>
                        </div>
                        <div class="stat-box">
                            <div style="font-size: 20px; font-weight: bold; color: #000; margin: 8px 0;">
                                Rp @php
                                    $todayRevenue = \App\Models\ParkingRecord::whereDate('check_out', today())
                                        ->sum('total_cost');
                                    echo number_format($todayRevenue, 0, ',', '.');
                                @endphp
                            </div>
                            <div style="font-size: 8px; color: #333; text-align: center;">REVENUE</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Input Parkir -->
    <div id="parkingModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 50; flex: 1; align-items: center; justify-content: center;">
        <div style="max-width: 500px; width: 100%;">
            <div class="minecraft-panel" style="padding: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <h2 style="font-size: 14px; color: #333; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); margin: 0;">🚗 INPUT PARKIR</h2>
                    <button onclick="closeParkingModal()" style="background: none; border: none; font-size: 18px; cursor: pointer; font-weight: bold;">✕</button>
                </div>

                <form action="{{ route('parking.store-park-now') }}" method="POST" style="margin: 0;">
                    @csrf

                    <!-- License Plate -->
                    <div style="margin-bottom: 14px;">
                        <label for="license_plate" style="font-size: 9px; font-weight: bold; color: #333; display: block; margin-bottom: 4px; text-shadow: 1px 1px 0 rgba(255,255,255,0.5);">NOMOR PLAT *</label>
                        <input 
                            type="text" 
                            id="license_plate" 
                            name="license_plate" 
                            required 
                            style="width: 100%; padding: 6px; border: 2px solid #000; background: #fffacd; color: #000; font-family: 'Press Start 2P', Arial, sans-serif; font-size: 9px; text-transform: uppercase; box-sizing: border-box;"
                            placeholder="B 1234 ABC"
                            value="{{ old('license_plate') }}"
                        >
                        @error('license_plate')
                            <span style="color: #ff6b6b; font-size: 8px; display: block; margin-top: 3px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Vehicle Type -->
                    <div style="margin-bottom: 14px;">
                        <label for="vehicle_type_id" style="font-size: 9px; font-weight: bold; color: #333; display: block; margin-bottom: 4px; text-shadow: 1px 1px 0 rgba(255,255,255,0.5);">JENIS KENDARAAN *</label>
                        <select id="vehicle_type_id" name="vehicle_type_id" required style="width: 100%; padding: 6px; border: 2px solid #000; background: #fffacd; color: #000; font-family: 'Press Start 2P', Arial, sans-serif; font-size: 8px; box-sizing: border-box;">
                            <option value="">-- PILIH --</option>
                            @foreach($vehicleTypes ?? [] as $type)
                                <option value="{{ $type->id }}" {{ old('vehicle_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('vehicle_type_id')
                            <span style="color: #ff6b6b; font-size: 8px; display: block; margin-top: 3px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Parking Space -->
                    <div style="margin-bottom: 18px;">
                        <label for="parking_space_id" style="font-size: 9px; font-weight: bold; color: #333; display: block; margin-bottom: 4px; text-shadow: 1px 1px 0 rgba(255,255,255,0.5);">AREA PARKIR *</label>
                        <select id="parking_space_id" name="parking_space_id" required style="width: 100%; padding: 6px; border: 2px solid #000; background: #fffacd; color: #000; font-family: 'Press Start 2P', Arial, sans-serif; font-size: 8px; box-sizing: border-box;">
                            <option value="">-- PILIH --</option>
                            @foreach($availableParkingSpaces ?? [] as $space)
                                <option value="{{ $space->id }}">{{ $space->space_number }}</option>
                            @endforeach
                        </select>
                        @error('parking_space_id')
                            <span style="color: #ff6b6b; font-size: 8px; display: block; margin-top: 3px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="minecraft-btn btn-grass" style="flex: 1; color: #fff; font-weight: bold; font-size: 10px;">PARKIR</button>
                        <button type="button" onclick="closeParkingModal()" class="minecraft-btn btn-dirt" style="flex: 1; color: #fff; font-weight: bold; font-size: 10px;">BATAL</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openParkingModal() {
            document.getElementById('parkingModal').style.display = 'flex';
        }

        function closeParkingModal() {
            document.getElementById('parkingModal').style.display = 'none';
        }

        // Close modal when clicking outside
        document.getElementById('parkingModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeParkingModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeParkingModal();
            }
        });
    </script>
</body>
</html>
