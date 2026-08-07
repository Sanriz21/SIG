<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — SIGADAM Sumedang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <style>
        :root {
            --merah: #C1272D;
            --merah-dark: #8F1D22;
            --merah-bright: #E8383E;
            --amber: #F0A202;
            --air: #7DD3FC;
            --malam: #0B1220;
            --malam-2: #131C2E;
            --abu-gelap: #1F2933;
            --abu: #52606D;
            --white: #FFFFFF;
        }
        * { box-sizing: border-box; }
        html, body { height: 100%; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
        }

        /* ===== STAGE FULL-BLEED (background animasi satu layar penuh) ===== */
        .stage {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
            background:
                radial-gradient(ellipse 1100px 600px at 50% -10%, rgba(232,56,62,0.22), transparent),
                linear-gradient(180deg, var(--malam) 0%, var(--malam-2) 55%, #1A2438 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }
        .stars { position: absolute; inset: 0; }
        .stars span {
            position: absolute; width: 2px; height: 2px; background: white; border-radius: 50%;
            opacity: 0.5; animation: twinkle 3s ease-in-out infinite;
        }
        @keyframes twinkle { 0%,100% { opacity: 0.15; } 50% { opacity: 0.75; } }

        .stage-brand {
            position: absolute; top: 28px; left: 40px; z-index: 20;
            display: flex; align-items: center; gap: 10px; color: white;
        }
        .stage-brand .icon { font-size: 22px; }
        .stage-brand .title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 16px; }
        .stage-brand .subtitle { font-size: 10.5px; opacity: 0.65; }

        .skyline { position: absolute; bottom: 84px; left: 0; right: 0; height: 150px; z-index: 2; opacity: 0.45; }
        .skyline svg { width: 100%; height: 100%; }

        /* Jalan */
        .road { position: relative; height: 84px; background: #0A0F1A; z-index: 3; overflow: hidden; }
        .road::before {
            content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 3px;
            background: repeating-linear-gradient(90deg, #3A4356 0 28px, transparent 28px 56px);
            transform: translateY(-50%);
            animation: road-move 1.2s linear infinite;
        }
        @keyframes road-move { from { background-position-x: 0; } to { background-position-x: -56px; } }

        /* Hidran */
        .hydrant-wrap {
            position: absolute; bottom: 84px; z-index: 4;
            filter: drop-shadow(0 6px 14px rgba(0,0,0,0.5));
            animation: hydrant-sway 3.4s ease-in-out infinite;
            transform-origin: bottom center;
        }
        @keyframes hydrant-sway { 0%, 100% { transform: rotate(0deg); } 50% { transform: rotate(0.8deg); } }
        .hydrant-wrap svg { width: 62px; height: auto; display: block; }
        .cap-light { animation: cap-pulse 1.6s ease-in-out infinite; transform-origin: center; }
        @keyframes cap-pulse {
            0%, 100% { opacity: 0.55; filter: drop-shadow(0 0 2px var(--amber)); }
            50% { opacity: 1; filter: drop-shadow(0 0 9px var(--amber)); }
        }

        .water-drop {
            position: absolute; bottom: 118px; z-index: 4;
            width: 6px; height: 6px; border-radius: 50%; background: var(--air);
            opacity: 0; animation: arc 1.9s cubic-bezier(.35,.6,.4,1) infinite;
        }
        @keyframes arc {
            0%   { transform: translate(0, 0) scale(1); opacity: 0; }
            8%   { opacity: 0.9; }
            55%  { transform: translate(46px, -32px) scale(0.85); opacity: 0.9; }
            100% { transform: translate(92px, 28px) scale(0.4); opacity: 0; }
        }
        .water-drop:nth-child(2) { animation-delay: 0.28s; }
        .water-drop:nth-child(3) { animation-delay: 0.56s; }
        .water-drop:nth-child(4) { animation-delay: 0.84s; }

        /* Mobil damkar */
        .truck-track { position: absolute; bottom: 84px; left: 0; right: 0; height: 66px; z-index: 5; }
        .truck {
            position: absolute; bottom: 0; width: 172px;
            animation: drive 11s ease-in-out infinite;
        }
        .truck-bounce { animation: bounce 0.42s ease-in-out infinite; transform-origin: bottom center; }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-2px); }
        }
        .truck svg { width: 100%; height: auto; display: block; }
        @keyframes drive {
            0%   { left: -190px; }
            92%  { left: 105%; }
            100% { left: 105%; }
        }
        .wheel { animation: spin 0.45s linear infinite; transform-origin: center; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .beacon-red { animation: beacon-red 0.9s ease-in-out infinite; }
        .beacon-blue { animation: beacon-blue 0.9s ease-in-out infinite 0.45s; }
        @keyframes beacon-red { 0%, 100% { opacity: 0.25; } 50% { opacity: 1; filter: drop-shadow(0 0 5px #ff5b5b); } }
        @keyframes beacon-blue { 0%, 100% { opacity: 0.25; } 50% { opacity: 1; filter: drop-shadow(0 0 5px #5bb8ff); } }
        .headlight-beam { animation: beam-flicker 2.6s ease-in-out infinite; }
        @keyframes beam-flicker { 0%, 100% { opacity: 0.3; } 50% { opacity: 0.55; } }
        .smoke { animation: smoke-rise 2.4s ease-out infinite; transform-origin: center; }
        .smoke:nth-child(2) { animation-delay: 0.8s; }
        .smoke:nth-child(3) { animation-delay: 1.6s; }
        @keyframes smoke-rise {
            0%   { transform: translate(0,0) scale(0.5); opacity: 0.45; }
            100% { transform: translate(-14px,-16px) scale(1.3); opacity: 0; }
        }

        .stage-caption {
            position: relative; z-index: 5; padding: 16px 40px 22px; color: rgba(255,255,255,0.5);
            font-size: 11px; font-family: 'JetBrains Mono', monospace;
        }

        /* ===== KARTU LOGIN — DI TENGAH LAYAR, KACA BURAM ===== */
        .login-overlay {
            position: absolute; inset: 0; z-index: 15;
            display: flex; align-items: center; justify-content: center;
            padding: 24px;
        }
        .login-card {
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 20px;
            padding: 42px 36px;
            width: 100%;
            max-width: 380px;
            box-shadow: 0 40px 80px -20px rgba(0,0,0,0.55), 0 1px 0 rgba(255,255,255,0.4) inset;
            border: 1px solid rgba(255,255,255,0.5);
        }

        .login-header { text-align: center; margin-bottom: 26px; }
        .login-header .badge-icon {
            width: 54px; height: 54px; border-radius: 14px; margin: 0 auto 14px;
            background: linear-gradient(145deg, var(--merah-bright), var(--merah-dark));
            display: flex; align-items: center; justify-content: center; font-size: 25px;
            box-shadow: 0 10px 20px -6px rgba(193,39,45,0.5);
        }
        .login-header h1 {
            font-family: 'Poppins', sans-serif; font-size: 19px; font-weight: 700;
            margin: 0 0 4px; color: var(--abu-gelap);
        }
        .login-header p { font-size: 12.5px; color: var(--abu); margin: 0; }

        .alert-error {
            background: #FEE2E2; color: #991B1B; border-left: 4px solid #DC2626;
            padding: 10px 12px; border-radius: 8px; font-size: 12.5px; margin-bottom: 16px;
        }

        label { display: block; font-size: 12px; font-weight: 600; color: var(--abu-gelap); margin-top: 15px; letter-spacing: 0.01em; }
        .input-wrap { position: relative; margin-top: 6px; }
        .input-wrap span {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            font-size: 14px; opacity: 0.55;
        }
        input {
            width: 100%; padding: 10px 12px 10px 34px;
            border: 1.5px solid #E4E7EB; border-radius: 9px;
            font-family: 'Inter', sans-serif; font-size: 13.5px;
            background: rgba(255,255,255,0.7);
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus { outline: none; border-color: var(--merah); box-shadow: 0 0 0 3px rgba(193,39,45,0.12); }

        button {
            width: 100%; margin-top: 24px; padding: 12px; border: none; border-radius: 9px;
            background: linear-gradient(135deg, var(--merah-bright), var(--merah-dark));
            color: white; font-weight: 600; font-size: 14px; cursor: pointer;
            box-shadow: 0 10px 20px -8px rgba(193,39,45,0.55);
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        button:hover { transform: translateY(-1px); box-shadow: 0 14px 24px -8px rgba(193,39,45,0.6); }
        button:active { transform: translateY(0px); }

        .back-link {
            display: block; text-align: center; margin-top: 20px;
            font-size: 12.5px; color: var(--abu); text-decoration: none;
        }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="stage">
        <div class="stars" id="stars"></div>

        <div class="stage-brand">
            <span class="icon">🚒</span>
            <div>
                <div class="title">SIGADAM</div>
                <div class="subtitle">Damkar Kab. Sumedang</div>
            </div>
        </div>

        <div class="skyline">
            <svg viewBox="0 0 1200 150" preserveAspectRatio="none">
                <rect x="20" y="60" width="40" height="90" fill="#1A2438"/>
                <rect x="70" y="30" width="34" height="120" fill="#1A2438"/>
                <rect x="115" y="70" width="46" height="80" fill="#1A2438"/>
                <rect x="200" y="90" width="36" height="60" fill="#1A2438"/>
                <rect x="900" y="50" width="38" height="100" fill="#1A2438"/>
                <rect x="950" y="20" width="30" height="130" fill="#1A2438"/>
                <rect x="995" y="65" width="50" height="85" fill="#1A2438"/>
                <rect x="1050" y="40" width="30" height="110" fill="#1A2438"/>
                <rect x="1120" y="75" width="40" height="75" fill="#1A2438"/>
            </svg>
        </div>

        <div class="truck-track">
            <div class="truck">
                <div class="truck-bounce">
                <svg viewBox="0 0 172 66" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="86" cy="60" rx="75" ry="4" fill="black" opacity="0.35"/>

                    <!-- asap knalpot -->
                    <circle class="smoke" cx="14" cy="40" r="3.5" fill="#9AA5B5"/>
                    <circle class="smoke" cx="14" cy="40" r="3.5" fill="#9AA5B5"/>
                    <circle class="smoke" cx="14" cy="40" r="3.5" fill="#9AA5B5"/>

                    <!-- tangga di atap -->
                    <rect x="24" y="10" width="66" height="4" rx="1" fill="#E4E7EB"/>
                    <rect x="24" y="10" width="4" height="10" fill="#E4E7EB"/>
                    <rect x="86" y="10" width="4" height="10" fill="#E4E7EB"/>
                    <rect x="55" y="10" width="4" height="10" fill="#E4E7EB"/>

                    <!-- badan utama -->
                    <rect x="16" y="22" width="140" height="26" rx="4" fill="#C1272D"/>
                    <rect x="16" y="22" width="140" height="7" fill="#8F1D22"/>
                    <rect x="18" y="32" width="60" height="4" fill="#F0A202"/>

                    <!-- kabin -->
                    <path d="M112 10 h34 a4 4 0 0 1 4 4 v18 h-42 v-18 a4 4 0 0 1 4 -4 z" fill="#DA2E34"/>
                    <rect x="118" y="16" width="26" height="10" rx="1" fill="#9AD8F0" opacity="0.9"/>

                    <!-- lampu sirine -->
                    <rect class="beacon-red" x="118" y="4" width="9" height="6" rx="2" fill="#ff5b5b"/>
                    <rect class="beacon-blue" x="131" y="4" width="9" height="6" rx="2" fill="#5bb8ff"/>

                    <!-- lampu depan -->
                    <circle cx="153" cy="24" r="3" fill="#FFE9A8" class="headlight-beam"/>
                    <polygon class="headlight-beam" points="153,24 190,14 190,36" fill="#FFE9A8" opacity="0.22"/>

                    <!-- roda -->
                    <circle class="wheel" cx="42" cy="52" r="11" fill="#1F2933"/>
                    <circle cx="42" cy="52" r="4.5" fill="#8A94A3"/>
                    <circle class="wheel" cx="122" cy="52" r="11" fill="#1F2933"/>
                    <circle cx="122" cy="52" r="4.5" fill="#8A94A3"/>
                </svg>
                </div>
            </div>
        </div>

        <div class="hydrant-wrap" style="right: 14%;">
            <svg viewBox="0 0 40 70" xmlns="http://www.w3.org/2000/svg">
                <ellipse cx="20" cy="66" rx="14" ry="3" fill="black" opacity="0.3"/>
                <rect x="14" y="10" width="12" height="46" rx="4" fill="#C1272D"/>
                <rect x="16" y="14" width="8" height="38" rx="2" fill="#8F1D22" opacity="0.4"/>
                <rect x="6" y="24" width="9" height="8" rx="3" fill="#DA2E34"/>
                <rect x="25" y="24" width="9" height="8" rx="3" fill="#DA2E34"/>
                <circle class="cap-light" cx="20" cy="8" r="7" fill="var(--amber)"/>
                <rect x="10" y="52" width="20" height="8" rx="2" fill="#8F1D22"/>
            </svg>
        </div>
        <div class="water-drop" style="right: calc(14% + 58px);"></div>
        <div class="water-drop" style="right: calc(14% + 58px); bottom: 122px;"></div>
        <div class="water-drop" style="right: calc(14% + 58px); bottom: 114px;"></div>
        <div class="water-drop" style="right: calc(14% + 58px); bottom: 120px;"></div>

        <div class="road"></div>
        <div class="stage-caption">// respon cepat, jangkauan tepat</div>

        <div class="login-overlay">
            <div class="login-card">
                <div class="login-header">
                    <div class="badge-icon">🔥</div>
                    <h1>Login Admin</h1>
                    <p>Masuk untuk mengelola data hidran</p>
                </div>

                @if ($errors->any())
                    <div class="alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="/login">
                    @csrf
                    <label>Email</label>
                    <div class="input-wrap">
                        <span>✉️</span>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@sigadam.test" required autofocus>
                    </div>

                    <label>Password</label>
                    <div class="input-wrap">
                        <span>🔒</span>
                        <input type="password" name="password" placeholder="Masukkan password" required>
                    </div>

                    <button type="submit">Masuk ke Sistem</button>
                </form>

                <a href="/" class="back-link">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>

    <script>
        const starsContainer = document.getElementById('stars');
        for (let i = 0; i < 50; i++) {
            const star = document.createElement('span');
            star.style.left = Math.random() * 100 + '%';
            star.style.top = Math.random() * 55 + '%';
            star.style.animationDelay = (Math.random() * 3) + 's';
            starsContainer.appendChild(star);
        }
    </script>
</body>
</html>
