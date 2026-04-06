<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Masuk Parkir - Minecraft Parking System</title>
    <link rel="stylesheet" href="{{ asset('css/minecraft.css') }}">
    <style>
        body {
            background: linear-gradient(180deg, #87ceeb 0%, #87ceeb 70%, #5fb644 70%, #5fb644 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        @media print {
            body {
                background: white;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none;
            }
            .receipt-container {
                max-width: 100%;
                box-shadow: none;
                page-break-inside: avoid;
            }
            header {
                display: none;
            }
        }

        .receipt-container {
            background: #fefae0;
            border: 4px solid #000;
            box-shadow: 8px 8px 0 rgba(0,0,0,0.3);
        }

        .receipt-section {
            padding: 16px;
            margin: 12px;
            border: 2px solid #000;
            background: #fefae0;
        }

        .receipt-section-header {
            background: linear-gradient(135deg, #d4af37 0%, #c9a030 100%);
            color: #000;
            padding: 8px;
            margin: -16px -16px 12px -16px;
            border-bottom: 2px solid #000;
            font-size: 12px;
            font-weight: bold;
            text-shadow: 1px 1px 0 rgba(255,255,255,0.5);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
            font-size: 10px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #000;
            font-weight: bold;
        }

        .info-value {
            color: #000;
            text-align: right;
        }

        .plate-number {
            background: linear-gradient(135deg, #ffd700 0%, #ffb43f 100%);
            padding: 8px 12px;
            border: 2px solid #000;
            font-size: 18px;
            font-weight: bold;
            color: #000;
            text-align: center;
            text-shadow: 1px 1px 0 rgba(255,255,255,0.5);
        }

        .parking-space {
            background: linear-gradient(135deg, #5fb644 0%, #4a9033 100%);
            padding: 12px;
            border: 2px solid #000;
            font-size: 24px;
            font-weight: bold;
            color: #fff;
            text-align: center;
            text-shadow: 1px 1px 0 rgba(0,0,0,0.5);
        }

        .receipt-footer {
            background: linear-gradient(135deg, #8b6f47 0%, #6b5638 100%);
            color: #fff;
            padding: 12px;
            text-align: center;
            margin: 0 -16px -16px -16px;
            border-top: 2px solid #000;
            font-size: 10px;
            text-shadow: 1px 1px 0 rgba(0,0,0,0.5);
        }

        .separator {
            text-align: center;
            color: #999;
            margin: 16px 0;
            font-size: 12px;
        }

        .reference-code {
            text-align: center;
            border: 2px solid #000;
            padding: 8px;
            background: #fff;
            margin: 16px;
            font-family: monospace;
            font-weight: bold;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div style="min-height: 100vh; display: flex; flex-direction: column;">
        <!-- Header -->
        <header style="display: flex; justify-content: space-between; align-items: center; padding: 12px; background: linear-gradient(135deg, #7c5025 0%, #5c3a1f 100%); border-bottom: 4px solid #000; no-print">
            <div>
                <h2 style="color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0; font-size: 16px;">🅿️ BUKTI MASUK PARKIR</h2>
                <p style="color: #ffd700; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); margin: 4px 0 0 0; font-size: 8px;">Minecraft Parking System</p>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="minecraft-btn btn-danger">🚪 EXIT</button>
            </form>
        </header>

        <!-- Main Content -->
        <div style="flex: 1; padding: 20px;">
            <div style="max-width: 600px; margin: 0 auto;">
                <!-- Receipt -->
                <div class="receipt-container">
                    <!-- Receipt Header -->
                    <div style="text-align: center; padding: 20px; border-bottom: 2px solid #000; background: linear-gradient(135deg, #87ceeb 0%, #4a9eff 100%);">
                        <h1 style="font-size: 20px; color: #fff; text-shadow: 2px 2px 0 rgba(0,0,0,0.7); margin: 0 0 4px 0;">🅿️ BUKTI MASUK PARKIR</h1>
                        <p style="font-size: 10px; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.5); margin: 0;">{{ date('d/m/Y H:i', strtotime($record->check_in)) }}</p>
                    </div>

                    <!-- Sections -->
                    <div style="padding: 16px;">
                        <!-- Vehicle Information -->
                        <div class="receipt-section" style="background: linear-gradient(135deg, #90ee90 0%, #7cb342 100%); border-color: #000;">
                            <div class="receipt-section-header" style="background: #5fb644; color: #fff; text-shadow: 1px 1px 0 rgba(0,0,0,0.5);">📋 INFORMASI KENDARAAN</div>
                            <div style="color: #333;">
                                <div class="info-row">
                                    <span class="info-label">Plat Nomor:</span>
                                </div>
                                <div style="background: #fefae0; padding: 8px; margin: 8px 0; border: 2px solid #000;">
                                    <div class="plate-number">{{ $record->vehicle->license_plate }}</div>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Jenis Kendaraan:</span>
                                    <span class="info-value">{{ $record->vehicle->vehicleType->name }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Area Parkir:</span>
                                </div>
                                <div style="background: #fefae0; padding: 8px; margin: 8px 0; border: 2px solid #000;">
                                    <div class="parking-space">{{ $record->parkingSpace->space_number }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Entry Information -->
                        <div class="receipt-section" style="background: linear-gradient(135deg, #d4af37 0%, #c9a030 100%);">
                            <div class="receipt-section-header" style="background: #b8860b; color: #fff;">🕐 WAKTU MASUK</div>
                            <div style="color: #333;">
                                <div class="info-row">
                                    <span class="info-label">Tanggal & Waktu:</span>
                                    <span class="info-value" style="font-family: monospace;">{{ $record->check_in->format('d/m/Y H:i:s') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Rate Information -->
                        <div class="receipt-section" style="background: linear-gradient(135deg, #87ceeb 0%, #4a9eff 100%);">
                            <div class="receipt-section-header" style="background: #3c5aa6; color: #fff;">💰 TARIF PARKIR</div>
                            <div style="color: #333;">
                                <div class="info-row">
                                    <span class="info-label">Jenis Kendaraan:</span>
                                    <span class="info-value">{{ $record->vehicle->vehicleType->name }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Tarif Per Jam:</span>
                                    <span class="info-value">Rp {{ number_format($record->vehicle->vehicleType->hourly_rate, 0, ',', '.') }}</span>
                                </div>
                                @if($record->vehicle->vehicleType->daily_rate)
                                <div class="info-row">
                                    <span class="info-label">Tarif Harian (≥ 8 jam):</span>
                                    <span class="info-value">Rp {{ number_format($record->vehicle->vehicleType->daily_rate, 0, ',', '.') }}</span>
                                </div>
                                @endif
                                <div style="font-size: 9px; color: #333; margin-top: 8px; padding-top: 8px; border-top: 1px solid #999;">
                                    ℹ️ Biaya parkir akan dihitung saat kendaraan keluar dari area parkir
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="receipt-footer">
                        <p style="margin: 0 0 6px 0; font-weight: bold;">Silakan tunjukkan bukti ini kepada petugas saat keluar</p>
                        <p style="margin: 0; font-size: 9px;">Bukti ini merupakan bukti sah masuk parkir</p>
                    </div>

                    <!-- Separator -->
                    <div class="separator">═══════════════════════════•═══════════════════════════</div>

                    <!-- Reference Code -->
                    <div class="reference-code">
                        REC-{{ str_pad($record->id, 6, '0', STR_PAD_LEFT) }}-{{ now()->format('dmY') }}
                    </div>
                </div>

                <!-- Action Buttons -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin: 20px 0; no-print">
                    <button onclick="window.print()" class="minecraft-btn btn-diamond" style="padding: 16px; font-size: 11px; color: #000; font-weight: bold;">
                        🖨️ CETAK BUKTI
                    </button>
                    <a href="{{ route('dashboard.petugas') }}" class="minecraft-btn btn-grass" style="padding: 16px; font-size: 11px; color: #fff; font-weight: bold; text-decoration: none; display: flex; align-items: center; justify-content: center;">
                        ✓ KEMBALI
                    </a>
                </div>

                <!-- Tips -->
                <div class="minecraft-alert alert-warning" style="no-print">
                    <p style="font-size: 10px; color: #333; margin: 0 0 6px 0; font-weight: bold;">💡 TIPS PRINTING:</p>
                    <p style="font-size: 9px; color: #333; margin: 0;">• Klik tombol CETAK BUKTI untuk mencetak bukti ini</p>
                    <p style="font-size: 9px; color: #333; margin: 4px 0 0 0;">• Berikan bukti ini kepada pemilik kendaraan saat keluar parkir</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
