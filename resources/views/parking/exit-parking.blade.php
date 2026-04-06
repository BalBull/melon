<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keluar Parkir - Minecraft Parking System</title>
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
                <h2 style="color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0; font-size: 16px;">📤 KELUAR PARKIR</h2>
                <p style="color: #ffd700; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); margin: 4px 0 0 0; font-size: 8px;">Riwayat kendaraan yang sedang parkir</p>
            </div>
            <a href="{{ route('dashboard.petugas') }}" class="minecraft-btn btn-gold" style="padding: 8px 12px; font-size: 9px; color: #000; font-weight: bold; text-decoration: none;">
                ← KEMBALI
            </a>
        </header>

        <!-- Main Content -->
        <main style="flex: 1; padding: 20px;">
            <div style="max-width: 1200px; margin: 0 auto;">
                <!-- Error/Success Notification -->
                @if(session('error'))
                    <div class="minecraft-alert alert-error pop-in" style="margin-bottom: 16px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 16px;">❌</span>
                            <p style="margin: 0; font-size: 9px;">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('success'))
                    <div class="minecraft-alert alert-success pop-in" style="margin-bottom: 16px;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="font-size: 16px;">✅</span>
                            <p style="margin: 0; font-size: 9px;">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Kendaraan yang Sedang Parkir -->
                @if($currentRecords->count() > 0)
                    <div class="minecraft-panel-oak pop-in" style="padding: 16px;">
                        <h2 style="font-size: 14px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.7); margin: 0 0 12px 0;">📋 KENDARAAN YANG SEDANG PARKIR ({{ $currentRecords->count() }})</h2>
                        
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse; background: #fefae0; border: 2px solid #000;">
                                <thead style="background: linear-gradient(135deg, #d4af37 0%, #c9a030 100%); border-bottom: 2px solid #000;">
                                    <tr>
                                        <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">PLAT</th>
                                        <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">JENIS</th>
                                        <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">AREA</th>
                                        <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">MASUK</th>
                                        <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">DURASI</th>
                                        <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 8px;">TARIF/JAM</th>
                                        <th style="padding: 8px; text-align: center; color: #000; font-size: 8px;">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($currentRecords as $record)
                                        <tr style="border-bottom: 1px solid #ccc;">
                                            <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px; font-weight: bold;">{{ $record->vehicle->license_plate }}</td>
                                            <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">{{ $record->vehicle->vehicleType->name }}</td>
                                            <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px; font-weight: bold; background: #5fb644; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.5);">{{ $record->parkingSpace->space_number }}</td>
                                            <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">{{ $record->check_in->format('d/m H:i') }}</td>
                                            <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">
                                                @php
                                                    $duration = $record->check_in->diff(now());
                                                    echo $duration->format('%H jam %I menit');
                                                @endphp
                                            </td>
                                            <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">Rp {{ number_format($record->vehicle->vehicleType->hourly_rate, 0, ',', '.') }}</td>
                                            <td style="padding: 8px; text-align: center;">
                                                <form action="{{ route('parking.check-out', $record->id) }}" method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="minecraft-btn btn-danger" style="font-size: 8px; padding: 6px 10px; color: #fff; font-weight: bold;">
                                                        KELUAR
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="minecraft-panel pop-in" style="padding: 24px; text-align: center;">
                        <div style="font-size: 32px; margin-bottom: 12px;">🅿️</div>
                        <h2 style="font-size: 14px; color: #333; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); margin: 0 0 8px 0;">TIDAK ADA KENDARAAN YANG PARKIR</h2>
                        <p style="font-size: 9px; color: #555; margin: 0 0 16px 0;">Semua kendaraan sudah keluar atau belum ada yang parkir saat ini.</p>
                        <a href="{{ route('dashboard.petugas') }}" class="minecraft-btn btn-grass" style="display: inline-block; padding: 10px 16px; font-size: 9px; color: #fff; font-weight: bold; text-decoration: none;">
                            KEMBALI KE DASHBOARD
                        </a>
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
