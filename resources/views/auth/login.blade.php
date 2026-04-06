<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Minecraft Parking System</title>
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
        }

        .copy-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            border: 1px solid #000;
            background: #fffacd;
            cursor: pointer;
            font-size: 10px;
            font-weight: bold;
            margin-left: 6px;
            transition: all 0.1s;
        }

        .copy-btn:hover {
            background: #ffed4e;
            box-shadow: 1px 1px 0 rgba(0,0,0,0.3);
        }

        .copy-btn.copied {
            background: #5fb644;
            color: #fff;
        }

        .demo-row {
            display: flex;
            align-items: center;
            margin: 0;
        }
    </style>
    <script>
        function copyToClipboard(text, button) {
            navigator.clipboard.writeText(text).then(() => {
                button.textContent = '✓';
                button.classList.add('copied');
                setTimeout(() => {
                    button.textContent = '📋';
                    button.classList.remove('copied');
                }, 1500);
            }).catch(() => {
                alert('Gagal menyalin!');
            });
        }
    </script>
</head>
<body style="
    background: linear-gradient(180deg, #87ceeb 0%, #87ceeb 70%, #5fb644 70%, #5fb644 100%);
    min-height: 100vh;
">
    <div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;">
        <div style="width: 100%; max-width: 420px;">
            <!-- Logo Section -->
            <div style="text-align: center; margin-bottom: 24px;">
                <h1 style="
                    font-size: 28px; 
                    color: #fff;
                    text-shadow: 
                        4px 4px 0 #ffff00,
                        6px 6px 0 #ff6600,
                        8px 8px 0 #000;
                    margin: 0 0 12px 0;
                    letter-spacing: 3px;
                ">PARKIR LOGIN</h1>
                <p style="
                    font-size: 10px;
                    color: #ffd700;
                    text-shadow: 2px 2px 0 rgba(0,0,0,0.7);
                    margin: 0;
                ">PARKIR EDITION v2.026</p>
            </div>

            <!-- Error/Success Messages -->
            @if(session('error'))
                <div class="minecraft-alert alert-error">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 16px;">❌</span>
                        <p style="margin: 0; font-size: 9px;">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="minecraft-alert alert-success">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 16px;">✅</span>
                        <p style="margin: 0; font-size: 9px;">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Login Form Panel -->
            <div class="minecraft-panel pop-in" style="padding: 20px; margin-bottom: 20px; transform-origin: center center;">
                <form action="{{ route('login') }}" method="POST" style="margin: 0;">
                    @csrf

                    <!-- Phone Number Field -->
                    <div style="margin-bottom: 16px;">
                        <label for="phone" style="
                            display: block;
                            font-size: 10px;
                            font-weight: bold;
                            color: #333;
                            text-shadow: 1px 1px 0 rgba(255,255,255,0.5);
                            margin-bottom: 6px;
                        ">NOMOR TELEPON *</label>
                        <input 
                            type="text" 
                            id="phone" 
                            name="phone" 
                            required 
                            style="
                                width: 100%;
                                padding: 8px;
                                border: 2px solid #000;
                                background: #fffacd;
                                color: #000;
                                font-family: 'Press Start 2P', Arial, sans-serif;
                                font-size: 9px;
                                box-sizing: border-box;
                            "
                            placeholder="08XXXXXXXXXX"
                            value="{{ old('phone') }}"
                        >
                        @error('phone')
                            <span style="color: #ff6b6b; font-size: 8px; display: block; margin-top: 4px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div style="margin-bottom: 20px;">
                        <label for="password" style="
                            display: block;
                            font-size: 10px;
                            font-weight: bold;
                            color: #333;
                            text-shadow: 1px 1px 0 rgba(255,255,255,0.5);
                            margin-bottom: 6px;
                        ">PASSWORD *</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            style="
                                width: 100%;
                                padding: 8px;
                                border: 2px solid #000;
                                background: #fffacd;
                                color: #000;
                                font-family: 'Press Start 2P', Arial, sans-serif;
                                font-size: 9px;
                                box-sizing: border-box;
                            "
                            placeholder="PASSWORD"
                        >
                        @error('password')
                            <span style="color: #ff6b6b; font-size: 8px; display: block; margin-top: 4px;">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Login Button -->
                    <button 
                        type="submit" 
                        class="minecraft-btn btn-diamond"
                        style="
                            width: 100%;
                            color: #000;
                            font-weight: bold;
                            padding: 12px;
                            font-size: 10px;
                        "
                    >
                        🔓 MASUK
                    </button>
                </form>
            </div>

            <!-- Demo Credentials Section -->
            <div class="minecraft-panel-oak pop-in" style="padding: 16px; animation-delay: 0.2s; transform-origin: center center;">
                <h3 style="
                    font-size: 12px;
                    color: #fff;
                    text-shadow: 1px 1px 0 rgba(0,0,0,0.7);
                    margin: 0 0 12px 0;
                ">📋 AKUN DEMO</h3>

                <!-- Admin Account -->
                <div style="
                    background: linear-gradient(135deg, #d4af37 0%, #c9a030 100%);
                    border: 2px solid #000;
                    padding: 10px;
                    margin-bottom: 10px;
                ">
                    <p style="
                        font-size: 9px;
                        font-weight: bold;
                        color: #333;
                        margin: 0 0 6px 0;
                    ">⚙️ ADMIN (Pengelola Sistem)</p>
                    <p class="demo-row" style="font-size: 8px; color: #333; margin: 0; margin-left: 8px;">Telp: 083800798705 <button type="button" class="copy-btn" onclick="copyToClipboard('083800798705', this)">📋</button></p>
                    <p class="demo-row" style="font-size: 8px; color: #333; margin: 2px 0 0 8px;">Pass: ibalaja <button type="button" class="copy-btn" onclick="copyToClipboard('ibalaja', this)">📋</button></p>
                </div>

                <!-- Officer Account -->
                <div style="
                    background: linear-gradient(135deg, #90ee90 0%, #7cb342 100%);
                    border: 2px solid #000;
                    padding: 10px;
                    margin-bottom: 10px;
                ">
                    <p style="
                        font-size: 9px;
                        font-weight: bold;
                        color: #fff;
                        text-shadow: 1px 1px 0 rgba(0,0,0,0.3);
                        margin: 0 0 6px 0;
                    ">👷 PETUGAS (Parkir)</p>
                    <p class="demo-row" style="font-size: 8px; color: #fff; margin: 0; margin-left: 8px; text-shadow: 1px 1px 0 rgba(0,0,0,0.3);">Telp: 082111111111 <button type="button" class="copy-btn" onclick="copyToClipboard('082111111111', this)" style="background: rgba(0,0,0,0.2); color: #fff; border-color: rgba(0,0,0,0.4);">📋</button></p>
                    <p class="demo-row" style="font-size: 8px; color: #fff; margin: 2px 0 0 8px; text-shadow: 1px 1px 0 rgba(0,0,0,0.3);">Pass: petugas123 <button type="button" class="copy-btn" onclick="copyToClipboard('petugas123', this)" style="background: rgba(0,0,0,0.2); color: #fff; border-color: rgba(0,0,0,0.4);">📋</button></p>
                </div>

                <!-- Owner Account -->
                <div style="
                    background: linear-gradient(135deg, #87ceeb 0%, #4a9eff 100%);
                    border: 2px solid #000;
                    padding: 10px;
                ">
                    <p style="
                        font-size: 9px;
                        font-weight: bold;
                        color: #fff;
                        text-shadow: 1px 1px 0 rgba(0,0,0,0.3);
                        margin: 0 0 6px 0;
                    ">💼 PEMILIK (Area Parkir)</p>
                    <p class="demo-row" style="font-size: 8px; color: #fff; margin: 0; margin-left: 8px; text-shadow: 1px 1px 0 rgba(0,0,0,0.3);">Telp: 081222222222 <button type="button" class="copy-btn" onclick="copyToClipboard('081222222222', this)" style="background: rgba(0,0,0,0.2); color: #fff; border-color: rgba(0,0,0,0.4);">📋</button></p>
                    <p class="demo-row" style="font-size: 8px; color: #fff; margin: 2px 0 0 8px; text-shadow: 1px 1px 0 rgba(0,0,0,0.3);">Pass: owner123 <button type="button" class="copy-btn" onclick="copyToClipboard('owner123', this)" style="background: rgba(0,0,0,0.2); color: #fff; border-color: rgba(0,0,0,0.4);">📋</button></p>
                </div>
            </div>

            <!-- Footer -->
            <div style="text-align: center; margin-top: 16px;">
                <p style="
                    font-size: 8px;
                    color: #ffd700;
                    text-shadow: 1px 1px 0 rgba(0,0,0,0.7);
                    margin: 0;
                ">© 2026 Minecraft Parking System</p>
            </div>
        </div>
    </div>
</body>
</html>
