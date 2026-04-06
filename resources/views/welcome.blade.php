<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Parkir - Parkir Edition</title>
    <link rel="stylesheet" href="{{ asset('css/minecraft.css') }}">
</head>
<body>
    <div style="min-height: 100vh; display: flex; flex-direction: column;">
        <!-- Header -->
        <header style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: linear-gradient(135deg, #7c5025 0%, #5c3a1f 100%); border-bottom: 4px solid #000;">
            <div>
                <h2 style="color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0; font-size: 14px;">🅿️ PARKIR PARKING</h2>
                <p style="color: #ffd700; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); margin: 4px 0 0 0; font-size: 8px;">{{ session('user_name') }} | {{ ucfirst(session('user_role')) }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="minecraft-btn btn-danger">🚪 LOGOUT</button>
            </form>
        </header>

        <!-- Main Content -->
        <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 20px;">
            <div style="text-align: center; max-width: 800px;">
                <!-- Minecraft Title -->
                <div style="margin-bottom: 32px;">
                    <h1 style="
                        font-size: 28px; 
                        color: #fff;
                        text-shadow: 
                            4px 4px 0 #ffff00,
                            6px 6px 0 #ff6600,
                            8px 8px 0 #000;
                        margin: 0 0 16px 0;
                        letter-spacing: 3px;
                    ">MINECRAFT PARKIR EDITION</h1>
                    <p style="
                        font-size: 10px;
                        color: #ffd700;
                        text-shadow: 2px 2px 0 rgba(0,0,0,0.7);
                        margin: 0;
                    ">SELAMAT DATANG, {{ strtoupper(session('user_name')) }}!</p>
                </div>

                <!-- Main Menu Panel -->
                <div class="minecraft-panel" style="max-width: 600px; margin: 20px auto; padding: 20px;">
                    <h2 style="margin-top: 0; margin-bottom: 16px; font-size: 16px; color: #333; text-shadow: 1px 1px 0 rgba(255,255,255,0.5);">📋 MENU UTAMA</h2>
                    
                    @if (session('user_role') === 'admin')
                        <p style="font-size: 9px; color: #333; margin: 0 0 16px 0;">Anda adalah ADMIN dengan akses penuh ke sistem</p>
                        <a href="{{ route('dashboard.admin') }}" style="display: block; margin: 10px 0;">
                            <button class="minecraft-btn btn-diamond" style="width: 100%; padding: 12px;">
                                ⚙️ DASHBOARD ADMIN
                            </button>
                        </a>
                        <a href="{{ route('vehicles.index') }}" style="display: block; margin: 10px 0;">
                            <button class="minecraft-btn btn-gold" style="width: 100%; padding: 12px;">
                                🚗 MANAJEMEN KENDARAAN
                            </button>
                        </a>

                    @elseif (session('user_role') === 'petugas')
                        <p style="font-size: 9px; color: #333; margin: 0 0 16px 0;">Anda adalah PETUGAS parkir</p>
                        <a href="{{ route('dashboard.petugas') }}" style="display: block; margin: 10px 0;">
                            <button class="minecraft-btn btn-grass" style="width: 100%; padding: 12px; color: #fff; font-weight: bold;">
                                📊 DASHBOARD PETUGAS
                            </button>
                        </a>
                        <a href="{{ route('parking.park-now') }}" style="display: block; margin: 10px 0;">
                            <button class="minecraft-btn btn-emerald" style="width: 100%; padding: 12px; color: #fff; font-weight: bold;">
                                🅿️ PARKIR SEKARANG
                            </button>
                        </a>
                        <a href="{{ route('vehicles.index') }}" style="display: block; margin: 10px 0;">
                            <button class="minecraft-btn btn-stone" style="width: 100%; padding: 12px; color: #fff; font-weight: bold;">
                                🚙 DATA KENDARAAN
                            </button>
                        </a>

                    @elseif (session('user_role') === 'owner')
                        <p style="font-size: 9px; color: #333; margin: 0 0 16px 0;">Anda adalah PEMILIK area parkir</p>
                        <a href="{{ route('dashboard.owner') }}" style="display: block; margin: 10px 0;">
                            <button class="minecraft-btn btn-gold" style="width: 100%; padding: 12px; color: #000; font-weight: bold;">
                                💎 DASHBOARD PEMILIK
                            </button>
                        </a>
                        <a href="{{ route('parking.dashboard') }}" style="display: block; margin: 10px 0;">
                            <button class="minecraft-btn btn-stone" style="width: 100%; padding: 12px; color: #fff; font-weight: bold;">
                                📈 STATISTIK PARKIR
                            </button>
                        </a>
                    @endif
                </div>

                <!-- Quick Access -->
                <div style="margin-top: 24px;">
                    <h3 style="font-size: 12px; color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin-bottom: 12px;">⚡ AKSES CEPAT</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px;">
                        <a href="{{ route('parking.dashboard') }}" style="text-decoration: none;">
                            <div class="menu-item" style="background: linear-gradient(135deg, #87ceeb 0%, #4a9eff 100%); min-height: 80px;">
                                <div class="menu-icon" style="font-size: 36px;">📊</div>
                                <div class="menu-label">Dashboard</div>
                            </div>
                        </a>
                        <a href="{{ route('parking.park-now') }}" style="text-decoration: none;">
                            <div class="menu-item" style="background: linear-gradient(135deg, #90ee90 0%, #7cb342 100%); min-height: 80px;">
                                <div class="menu-icon" style="font-size: 36px;">🅿️</div>
                                <div class="menu-label">Parkir</div>
                            </div>
                        </a>
                        <a href="{{ route('vehicles.index') }}" style="text-decoration: none;">
                            <div class="menu-item" style="background: linear-gradient(135deg, #ffb366 0%, #ff8c42 100%); min-height: 80px;">
                                <div class="menu-icon" style="font-size: 36px;">🚗</div>
                                <div class="menu-label">Kendaraan</div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Footer Info -->
                <div style="margin-top: 24px; padding-top: 16px; border-top: 2px solid rgba(0,0,0,0.3);">
                    <p style="font-size: 8px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.7); margin: 0;">
                        MINECRAFT PARKING SYSTEM v1.0 | 2026
                    </p>
                    <p style="font-size: 8px; color: #ffd700; margin: 4px 0 0 0;">
                        © 2026 All Rights Reserved
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
