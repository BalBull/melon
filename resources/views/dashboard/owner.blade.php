<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik - Minecraft Parking System</title>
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
                <h2 style="color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0; font-size: 16px;">💎 PEMILIK DASHBOARD</h2>
                <p style="color: #ffd700; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); margin: 4px 0 0 0; font-size: 8px;">User: {{ session('user_name') }} | Pemilik Mode</p>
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
                    <h1 style="font-size: 20px; color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0 0 8px 0;">💎 PEMILIK PANEL</h1>
                    <p style="color: #ffd700; margin: 0; font-size: 9px;">Monitoring real-time aktivitas parkir (Read-Only)</p>
                </div>

                <!-- Statistics Section -->
                <div class="minecraft-panel-stone pop-in" style="padding: 16px; margin-bottom: 20px; animation-delay: 0s;">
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

                <!-- Tarif Kendaraan Section -->
                <div class="minecraft-panel pop-in" style="padding: 16px; margin-bottom: 20px; animation-delay: 0.1s;">
                    <h2 style="font-size: 14px; color: #333; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); margin: 0 0 12px 0;">💰 TARIF KENDARAAN</h2>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; background: #fefae0; border: 2px solid #000;">
                            <thead style="background: linear-gradient(135deg, #d4af37 0%, #c9a030 100%); border-bottom: 2px solid #000;">
                                <tr>
                                    <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 9px;">JENIS</th>
                                    <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 9px;">JAM</th>
                                    <th style="padding: 8px; text-align: left; color: #000; font-size: 9px;">HARIAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(\App\Models\VehicleType::all() as $type)
                                    <tr style="border-bottom: 1px solid #ccc;">
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 9px; font-weight: bold;">{{ $type->name }}</td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 9px;">Rp {{ number_format($type->hourly_rate, 0, ',', '.') }}</td>
                                        <td style="padding: 8px; color: #000; font-size: 9px;">
                                            @if($type->daily_rate)
                                                Rp {{ number_format($type->daily_rate, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="padding: 16px; text-align: center; color: #999; font-size: 9px;">
                                            Tidak ada jenis kendaraan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Riwayat Transaksi Section -->
                <div class="minecraft-panel-oak pop-in" style="padding: 16px; margin-bottom: 20px; animation-delay: 0.2s;">
                    <h2 style="font-size: 14px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.7); margin: 0 0 12px 0;">📋 RIWAYAT TRANSAKSI</h2>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; background: #fefae0; border: 2px solid #000;">
                            <thead style="background: linear-gradient(135deg, #d4af37 0%, #c9a030 100%); border-bottom: 2px solid #000;">
                                <tr>
                                    <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">PLAT</th>
                                    <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">JENIS</th>
                                    <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">AREA</th>
                                    <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">MASUK</th>
                                    <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">KELUAR</th>
                                    <th style="padding: 8px; text-align: right; color: #000; font-size: 8px;">BIAYA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $allRecords = \App\Models\ParkingRecord::with(['vehicle', 'parkingSpace'])->orderBy('check_in', 'desc')->limit(20)->get();
                                @endphp
                                @forelse($allRecords as $record)
                                    <tr style="border-bottom: 1px solid #ccc;">
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px; font-weight: bold;">{{ $record->vehicle->license_plate ?? '-' }}</td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">{{ $record->vehicle->vehicleType->name ?? '-' }}</td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">{{ $record->parkingSpace->space_number ?? '-' }}</td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">
                                            @if($record->check_in)
                                                {{ $record->check_in->format('d/m H:i') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">
                                            @if($record->check_out)
                                                {{ $record->check_out->format('d/m H:i') }}
                                            @else
                                                <span style="color: #ff9900; font-weight: bold;">PARKIR</span>
                                            @endif
                                        </td>
                                        <td style="padding: 8px; text-align: right; color: #000; font-size: 8px; font-weight: bold;">
                                            @if($record->total_cost)
                                                Rp {{ number_format($record->total_cost, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="padding: 16px; text-align: center; color: #999; font-size: 9px;">
                                            Tidak ada riwayat transaksi
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Area Parkir Status Section -->
                <div class="minecraft-panel-stone pop-in" style="padding: 16px; margin-bottom: 20px; animation-delay: 0.3s;">
                    <h2 style="font-size: 14px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.7); margin: 0 0 12px 0;">🅿️ STATUS AREA PARKIR</h2>
                    
                    <!-- Status Legend -->
                    <div style="margin-bottom: 12px; padding: 8px; background: rgba(0,0,0,0.2); border: 1px solid rgba(0,0,0,0.3);">
                        <div style="font-size: 9px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); display: flex; gap: 20px; justify-content: center;">
                            <div>
                                <span style="display: inline-block; width: 12px; height: 12px; background: #5fb644; border: 1px solid #000; margin-right: 4px;"></span>
                                KOSONG ({{ \App\Models\ParkingSpace::where('is_occupied', false)->count() }})
                            </div>
                            <div>
                                <span style="display: inline-block; width: 12px; height: 12px; background: #ff6b6b; border: 1px solid #000; margin-right: 4px;"></span>
                                TERISI ({{ \App\Models\ParkingSpace::where('is_occupied', true)->count() }})
                            </div>
                        </div>
                    </div>

                    <!-- Parking Grid -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(32px, 1fr)); gap: 4px; margin-bottom: 16px;">
                        @foreach(\App\Models\ParkingSpace::all() as $space)
                            <div style="
                                aspect-ratio: 1;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                border: 2px solid #000;
                                font-size: 8px;
                                font-weight: bold;
                                box-shadow: 2px 2px 0 rgba(0,0,0,0.3);
                                @if($space->is_occupied)
                                    background: #ff6b6b;
                                    color: #fff;
                                    text-shadow: 1px 1px 0 rgba(0,0,0,0.5);
                                @else
                                    background: #5fb644;
                                    color: #fff;
                                    text-shadow: 1px 1px 0 rgba(0,0,0,0.5);
                                @endif
                            ">
                                {{ $space->space_number }}
                            </div>
                        @endforeach
                    </div>

                    <!-- Area Stats -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px;">
                        <div class="stat-box">
                            <div style="font-size: 28px; font-weight: bold; color: #000; margin: 8px 0;">
                                {{ \App\Models\ParkingSpace::count() }}
                            </div>
                            <div style="font-size: 8px; color: #333; text-align: center;">TOTAL AREA</div>
                        </div>
                        <div class="stat-box">
                            <div style="font-size: 28px; font-weight: bold; color: #000; margin: 8px 0;">
                                {{ \App\Models\ParkingSpace::where('is_occupied', true)->count() }}
                            </div>
                            <div style="font-size: 8px; color: #333; text-align: center;">TERISI</div>
                        </div>
                        <div class="stat-box">
                            <div style="font-size: 28px; font-weight: bold; color: #000; margin: 8px 0;">
                                {{ \App\Models\ParkingSpace::where('is_occupied', false)->count() }}
                            </div>
                            <div style="font-size: 8px; color: #333; text-align: center;">KOSONG</div>
                        </div>
                    </div>
                </div>

                <!-- Info Notice -->
                <div class="minecraft-alert alert-warning">
                    <p style="font-size: 10px; color: #333; margin: 0; font-weight: bold;">ℹ️ INFO DASHBOARD PEMILIK</p>
                    <p style="font-size: 9px; color: #333; margin: 8px 0 0 0;">Dashboard ini hanya untuk monitoring real-time. Semua perubahan dilakukan oleh admin sistem.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>