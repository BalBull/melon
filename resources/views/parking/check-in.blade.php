<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Area Parkir - Minecraft Parking System</title>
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
                <h2 style="color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0; font-size: 16px;">🅿️ CEK AREA PARKIR</h2>
                <p style="color: #ffd700; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); margin: 4px 0 0 0; font-size: 8px;">Lihat status semua area parkir</p>
            </div>
            <a href="{{ route('dashboard.petugas') }}" class="minecraft-btn btn-gold" style="padding: 8px 12px; font-size: 9px; color: #000; font-weight: bold; text-decoration: none;">
                ← KEMBALI
            </a>
        </header>

        <!-- Main Content -->
        <main style="flex: 1; padding: 20px;">
            <div style="max-width: 1200px; margin: 0 auto;">
                <!-- Parking Spaces Grid -->
                <div class="minecraft-panel-stone pop-in" style="padding: 16px;">
                    <h2 style="font-size: 14px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.7); margin: 0 0 12px 0;">STATUS AREA PARKIR</h2>
                    
                    <!-- Legend -->
                    <div style="margin-bottom: 16px; padding: 8px; background: rgba(0,0,0,0.2); border: 1px solid rgba(0,0,0,0.3);">
                        <div style="font-size: 9px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); display: flex; gap: 24px; justify-content: center;">
                            <div>
                                <span style="display: inline-block; width: 12px; height: 12px; background: #5fb644; border: 1px solid #000; margin-right: 4px;"></span>
                                KOSONG ({{ $availableParkingSpaces->count() }})
                            </div>
                            <div>
                                <span style="display: inline-block; width: 12px; height: 12px; background: #ff6b6b; border: 1px solid #000; margin-right: 4px;"></span>
                                TERISI ({{ $allParkingSpaces->count() - $availableParkingSpaces->count() }})
                            </div>
                        </div>
                    </div>

                    <!-- Parking Grid -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(32px, 1fr)); gap: 4px;">
                        @foreach($allParkingSpaces as $space)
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
                </div>
            </div>
        </main>
    </div>
</body>
</html>
