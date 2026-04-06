<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Minecraft Parking System</title>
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
                <h2 style="color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0; font-size: 16px;">⚙️ ADMIN DASHBOARD</h2>
                <p style="color: #ffd700; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); margin: 4px 0 0 0; font-size: 8px;">User: {{ session('user_name') }} | Admin Mode</p>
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
                <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;"
                <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h1 style="font-size: 20px; color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0 0 8px 0;">📊 ADMIN PANEL</h1>
                        <p style="color: #ffd700; margin: 0; font-size: 9px;">Pantau aktivitas parkir dan kelola sistem</p>
                    </div>
                    <button onclick="openResetConfirmModal()" class="minecraft-btn btn-danger" style="padding: 10px 16px;">
                        🔄 RESET
                    </button>
                </div>

                <!-- Statistics Section -->
                <div class="minecraft-panel-stone pop-in" style="padding: 16px; margin-bottom: 20px; animation-delay: 0s;">
                    <h2 style="font-size: 14px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.7); margin: 0 0 16px 0; text-align: center;">📈 STATISTIK HARI INI</h2>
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

                <!-- Manajemen Harga Section -->
                <div class="minecraft-panel pop-in" style="padding: 16px; margin-bottom: 20px; animation-delay: 0.1s;">
                    <h2 style="font-size: 14px; color: #333; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); margin: 0 0 12px 0;">💰 TARIF KENDARAAN</h2>
                    <p style="font-size: 9px; color: #555; margin: 0 0 12px 0;">Atur harga parkir untuk setiap jenis kendaraan:</p>

                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; background: #fefae0; border: 2px solid #000;">
                            <thead style="background: linear-gradient(135deg, #d4af37 0%, #c9a030 100%); border-bottom: 2px solid #000;">
                                <tr>
                                    <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 9px;">JENIS</th>
                                    <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 9px;">JAM</th>
                                    <th style="padding: 8px; text-align: left; border-right: 2px solid #000; color: #000; font-size: 9px;">HARIAN</th>
                                    <th style="padding: 8px; text-align: center; color: #000; font-size: 9px;">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vehicleTypes ?? [] as $type)
                                    <tr style="border-bottom: 1px solid #ccc;">
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 9px; font-weight: bold;">{{ $type->name }}</td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 9px;">Rp {{ number_format($type->hourly_rate, 0, ',', '.') }}</td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 9px;">
                                            @if($type->daily_rate)
                                                Rp {{ number_format($type->daily_rate, 0, ',', '.') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td style="padding: 8px; text-align: center;">
                                            <button onclick="openEditPriceModal({{ $type->id }}, '{{ $type->name }}', {{ $type->hourly_rate }}, {{ $type->daily_rate ?? 0 }})" class="minecraft-btn btn-gold" style="font-size: 8px; padding: 6px 10px;">
                                                EDIT
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="padding: 16px; text-align: center; color: #999; font-size: 9px;">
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
                    <p style="font-size: 9px; color: #f0f0f0; margin: 0 0 12px 0;">Daftar semua kendaraan yang masuk dan keluar:</p>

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
                                    $allRecords = \App\Models\ParkingRecord::with(['vehicle', 'parkingSpace'])->orderBy('check_in', 'desc')->get();
                                @endphp
                                @forelse($allRecords as $record)
                                    <tr style="border-bottom: 1px solid #ccc;">
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px; font-weight: bold;">{{ $record->vehicle->license_plate ?? '-' }}</td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">{{ $record->vehicle->vehicleType->name ?? '-' }}</td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">{{ $record->parkingSpace->space_number ?? '-' }}</td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">
                                            @if($record->check_in)
                                                {{ $record->check_in->format('d/m/Y H:i') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td style="padding: 8px; border-right: 1px solid #ccc; color: #000; font-size: 8px;">
                                            @if($record->check_out)
                                                {{ $record->check_out->format('d/m/Y H:i') }}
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

                <!-- Cek Area Parkir Section -->
                <div class="minecraft-panel-stone pop-in" style="padding: 16px; margin-bottom: 20px; animation-delay: 0.3s;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                        <h2 style="font-size: 14px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.7); margin: 0;">🅿️ AREA PARKIR</h2>
                        <button onclick="openAddAreaModal()" class="minecraft-btn btn-grass" style="font-size: 8px; padding: 8px 12px; color: #fff; font-weight: bold;">
                            ➕ TAMBAH
                        </button>
                    </div>

                    <!-- Parking Status Legend -->
                    <div style="margin-bottom: 12px; padding: 8px; background: rgba(0,0,0,0.2); border: 1px solid rgba(0,0,0,0.3);">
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

                    <!-- Parking Spaces Grid - Minecraft Style -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(32px, 1fr)); gap: 4px;">
                        @foreach($allParkingSpaces as $space)
                            <div style="
                                position: relative;
                                aspect-ratio: 1;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                border: 2px solid #000;
                                font-size: 8px;
                                font-weight: bold;
                                cursor: pointer;
                                transition: all 0.1s;
                                @if($space->is_occupied)
                                    background: #ff6b6b;
                                    color: #fff;
                                    text-shadow: 1px 1px 0 rgba(0,0,0,0.5);
                                @else
                                    background: #5fb644;
                                    color: #fff;
                                    text-shadow: 1px 1px 0 rgba(0,0,0,0.5);
                                @endif
                                box-shadow: 2px 2px 0 rgba(0,0,0,0.3);
                            " 
                            class="parking-space"
                            @if(!$space->is_occupied)
                                onmouseover="this.style.boxShadow='3px 3px 0 rgba(0,0,0,0.4)'"
                                onmouseout="this.style.boxShadow='2px 2px 0 rgba(0,0,0,0.3)'"
                            @endif>
                                <span>{{ $space->space_number }}</span>
                                @if(!$space->is_occupied)
                                    <button onclick="openDeleteConfirmModal({{ $space->id }}, '{{ $space->space_number }}')" style="
                                        position: absolute;
                                        top: -8px;
                                        right: -8px;
                                        width: 16px;
                                        height: 16px;
                                        background: #ff6b6b;
                                        color: #fff;
                                        border: 1px solid #000;
                                        cursor: pointer;
                                        font-size: 10px;
                                        font-weight: bold;
                                        display: none;
                                        align-items: center;
                                        justify-content: center;
                                    " 
                                    class="delete-btn"
                                    onmouseover="this.style.background='#cc0000'"
                                    onmouseout="this.style.background='#ff6b6b'">
                                        ✕
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <style>
                        .parking-space:hover .delete-btn {
                            display: flex !important;
                        }
                    </style>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Area Parkir -->
    <div id="addAreaModal" class="minecraft-modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 50; flex: 1; align-items: center; justify-content: center;">
        <div style="max-width: 400px; width: 100%;">
            <div class="minecraft-panel" style="padding: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <h2 style="font-size: 12px; color: #333; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); margin: 0;">➕ TAMBAH AREA</h2>
                    <button onclick="closeAddAreaModal()" style="background: none; border: none; font-size: 16px; cursor: pointer; font-weight: bold;">✕</button>
                </div>

                <form action="{{ route('parking.add-space') }}" method="POST" style="margin: 0;">
                    @csrf
                    <div style="margin-bottom: 12px;">
                        <label style="font-size: 9px; font-weight: bold; color: #333; display: block; margin-bottom: 4px;">NAMA AREA *</label>
                        <input 
                            type="text" 
                            id="space_number" 
                            name="space_number" 
                            required 
                            style="width: 100%; padding: 6px; border: 2px solid #000; background: #fffacd; color: #000; font-family: 'Press Start 2P', Arial, sans-serif; font-size: 9px; text-transform: uppercase;"
                            placeholder="A1, B5, C10"
                            value="{{ old('space_number') }}"
                        >
                        @error('space_number')
                            <span style="color: #ff6b6b; font-size: 8px; display: block; margin-top: 4px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="minecraft-btn btn-grass" style="flex: 1; color: #fff; font-weight: bold;">TAMBAH</button>
                        <button type="button" onclick="closeAddAreaModal()" class="minecraft-btn btn-dirt" style="flex: 1; color: #fff; font-weight: bold;">BATAL</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Harga Kendaraan -->
    <div id="editPriceModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 50; flex: 1; align-items: center; justify-content: center;">
        <div style="max-width: 400px; width: 100%;">
            <div class="minecraft-panel" style="padding: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <h2 style="font-size: 12px; color: #333; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); margin: 0;">✏️ EDIT HARGA</h2>
                    <button onclick="closeEditPriceModal()" style="background: none; border: none; font-size: 16px; cursor: pointer; font-weight: bold;">✕</button>
                </div>

                <form action="{{ route('parking.update-price') }}" method="POST" style="margin: 0;">
                    @csrf

                    <input type="hidden" id="vehicle_type_id" name="vehicle_type_id">

                    <!-- Vehicle Type Name -->
                    <div style="margin-bottom: 12px;">
                        <label style="font-size: 9px; font-weight: bold; color: #333; display: block; margin-bottom: 4px;">JENIS KENDARAAN</label>
                        <div id="vehicleTypeName" style="padding: 6px; background: #fffacd; border: 2px solid #000; color: #333; font-weight: bold; font-size: 9px;">
                        </div>
                    </div>

                    <!-- Hourly Rate -->
                    <div style="margin-bottom: 12px;">
                        <label for="hourly_rate" style="font-size: 9px; font-weight: bold; color: #333; display: block; margin-bottom: 4px;">JAM (Rp) *</label>
                        <input 
                            type="number" 
                            id="hourly_rate" 
                            name="hourly_rate" 
                            required 
                            min="0"
                            style="width: 100%; padding: 6px; border: 2px solid #000; background: #fffacd; color: #000; font-family: 'Press Start 2P', Arial, sans-serif; font-size: 9px;"
                            placeholder="2000"
                        >
                    </div>

                    <!-- Daily Rate -->
                    <div style="margin-bottom: 12px;">
                        <label for="daily_rate" style="font-size: 9px; font-weight: bold; color: #333; display: block; margin-bottom: 4px;">HARIAN (Rp)</label>
                        <input 
                            type="number" 
                            id="daily_rate" 
                            name="daily_rate" 
                            min="0"
                            style="width: 100%; padding: 6px; border: 2px solid #000; background: #fffacd; color: #000; font-family: 'Press Start 2P', Arial, sans-serif; font-size: 9px;"
                            placeholder="15000"
                        >
                    </div>

                    <div style="display: flex; gap: 8px;">
                        <button type="submit" class="minecraft-btn btn-diamond" style="flex: 1; color: #000; font-weight: bold;">SIMPAN</button>
                        <button type="button" onclick="closeEditPriceModal()" class="minecraft-btn btn-dirt" style="flex: 1; color: #fff; font-weight: bold;">BATAL</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Area Parkir -->
    <div id="deleteConfirmModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 50; flex: 1; align-items: center; justify-content: center;">
        <div style="max-width: 400px; width: 100%;">
            <div class="minecraft-panel-stone" style="padding: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <h2 style="font-size: 12px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.7); margin: 0;">⚠️ HAPUS AREA</h2>
                    <button onclick="closeDeleteConfirmModal()" style="background: none; border: none; font-size: 16px; cursor: pointer; font-weight: bold; color: #fff;">✕</button>
                </div>

                <p style="font-size: 10px; color: #fff; margin: 0 0 12px 0;">Yakin hapus area <strong id="deleteSpaceNumber"></strong>?</p>

                <form id="deleteForm" action="" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>

                <div style="display: flex; gap: 8px;">
                    <button type="button" onclick="submitDeleteForm()" class="minecraft-btn btn-danger" style="flex: 1; color: #fff; font-weight: bold; font-size: 10px;">HAPUS</button>
                    <button type="button" onclick="closeDeleteConfirmModal()" class="minecraft-btn btn-stone" style="flex: 1; color: #fff; font-weight: bold; font-size: 10px;">BATAL</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Reset Aktivitas -->
    <div id="resetConfirmModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); z-index: 50; flex: 1; align-items: center; justify-content: center;">
        <div style="max-width: 400px; width: 100%;">
            <div class="minecraft-panel-stone" style="padding: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <h2 style="font-size: 12px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.7); margin: 0;">⚠️ RESET SISTEM</h2>
                    <button onclick="closeResetConfirmModal()" style="background: none; border: none; font-size: 16px; cursor: pointer; font-weight: bold; color: #fff;">✕</button>
                </div>

                <p style="font-size: 10px; color: #fff; margin: 0 0 8px 0; font-weight: bold;">DATA AKAN HILANG SELAMANYA!</p>
                
                <form id="resetForm" action="{{ route('parking.reset-activity') }}" method="POST" style="display: none;">
                    @csrf
                </form>

                <div style="display: flex; gap: 8px;">
                    <button type="button" onclick="submitResetForm()" class="minecraft-btn btn-danger" style="flex: 1; color: #fff; font-weight: bold; font-size: 9px;">RESET</button>
                    <button type="button" onclick="closeResetConfirmModal()" class="minecraft-btn btn-stone" style="flex: 1; color: #fff; font-weight: bold; font-size: 9px;">BATAL</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openAddAreaModal() {
            document.getElementById('addAreaModal').style.display = 'flex';
        }

        function closeAddAreaModal() {
            document.getElementById('addAreaModal').style.display = 'none';
        }

        function openEditPriceModal(id, name, hourlyRate, dailyRate) {
            document.getElementById('vehicle_type_id').value = id;
            document.getElementById('vehicleTypeName').textContent = name;
            document.getElementById('hourly_rate').value = hourlyRate;
            document.getElementById('daily_rate').value = dailyRate;
            document.getElementById('editPriceModal').style.display = 'flex';
        }

        function closeEditPriceModal() {
            document.getElementById('editPriceModal').style.display = 'none';
        }

        function openDeleteConfirmModal(spaceId, spaceNumber) {
            document.getElementById('deleteSpaceNumber').textContent = spaceNumber;
            document.getElementById('deleteForm').action = '/parking/delete-space/' + spaceId;
            document.getElementById('deleteConfirmModal').style.display = 'flex';
        }

        function closeDeleteConfirmModal() {
            document.getElementById('deleteConfirmModal').style.display = 'none';
        }

        function submitDeleteForm() {
            document.getElementById('deleteForm').submit();
        }

        function openResetConfirmModal() {
            document.getElementById('resetConfirmModal').style.display = 'flex';
        }

        function closeResetConfirmModal() {
            document.getElementById('resetConfirmModal').style.display = 'none';
        }

        function submitResetForm() {
            document.getElementById('resetForm').submit();
        }

        // Close modals when clicking outside
        document.getElementById('addAreaModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAddAreaModal();
            }
        });

        document.getElementById('editPriceModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditPriceModal();
            }
        });

        document.getElementById('deleteConfirmModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteConfirmModal();
            }
        });

        document.getElementById('resetConfirmModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeResetConfirmModal();
            }
        });

        // Close modals on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAddAreaModal();
                closeEditPriceModal();
                closeDeleteConfirmModal();
                closeResetConfirmModal();
            }
        });
    </script>
</body>
</html>
