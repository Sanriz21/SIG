<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pusat Panggilan Darurat — SIGADAM Sumedang</title>
    <meta name="description" content="Pusat Panggilan Darurat 24 Jam DAMKAR Kabupaten Sumedang — Pencatatan laporan kebakaran dari masyarakat.">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --merah: #DC2626;
            --merah-dark: #B91C1C;
            --merah-light: #FEF2F2;
            --merah-border: #FCA5A5;
            --abu-gelap: #0F172A;
            --abu-sub: #334155;
            --abu-muted: #64748B;
            --bg-page: #F8FAFC;
            --bg-card: #FFFFFF;
            --bg-input: #F8FAFC;
            --border-color: #E2E8F0;
            --border-focus: #DC2626;
            --hijau: #16A34A;
            --biru: #1D4ED8;
            --kuning: #D97706;
            --white: #FFFFFF;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-page);
            color: var(--abu-gelap);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR — Light, Modern, Soft */
        .navbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(16px) saturate(1.4);
            -webkit-backdrop-filter: blur(16px) saturate(1.4);
            color: #1E293B;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 1200;
        }
        .navbar-brand { display: flex; align-items: center; gap: 12px; }
        .navbar-brand img { width: 38px; height: 38px; object-fit: contain; }
        .navbar-brand .title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 17px; color: #0F172A; }
        .navbar-brand .subtitle { font-size: 11.5px; color: #64748B; }
        .navbar-links { display: flex; align-items: center; gap: 4px; }
        .navbar-links a {
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .navbar-links a:hover {
            color: #0F172A;
            background: rgba(0,0,0,0.04);
        }
        .navbar-links a.active {
            background: #1E3A8A;
            color: #fff;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(30, 58, 138, 0.25);
        }
        .navbar-links a.active:hover {
            background: #1E40AF;
            color: #fff;
        }

        /* HERO HEADER BAR */
        .hero-bar {
            background: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
            padding: 20px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }
        .hero-title {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: #0F172A;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .hero-sub { font-size: 13.5px; color: #64748B; margin-top: 4px; font-weight: 500; }

        /* LIVE CLOCK BLOCK */
        .live-clock-block {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }
        .live-time {
            font-family: 'Poppins', sans-serif;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 1px;
            color: var(--merah);
            line-height: 1;
        }
        .live-date { font-size: 12.5px; color: #64748B; font-weight: 500; }
        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #FEF2F2;
            border: 1px solid #FCA5A5;
            color: var(--merah-dark);
            border-radius: 999px;
            padding: 4px 14px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .pulse-dot {
            width: 8px; height: 8px;
            background: #DC2626;
            border-radius: 50%;
            animation: pulse 1.5s ease-in-out infinite;
        }
        @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.4;transform:scale(1.3)} }

        /* MAIN LAYOUT — MAP CENTER, PANEL RIGHT */
        .main-wrap {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 440px;
            gap: 0;
            min-height: calc(100vh - 145px);
            background: var(--bg-page);
        }

        /* CENTER: MAP AREA */
        .left-panel {
            display: flex;
            flex-direction: column;
            position: relative;
            background: #E2E8F0;
        }
        #ccMap {
            flex: 1;
            width: 100%;
            min-height: 480px;
        }
        .map-hint {
            position: absolute;
            top: 16px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            color: #1E293B;
            font-size: 13px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 999px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            border: 1px solid rgba(226,232,240,0.8);
            display: flex;
            align-items: center;
            gap: 8px;
            pointer-events: none;
        }

        /* RIGHT: FORM PANEL (SOFT & CLEAN) */
        .right-panel {
            background: var(--bg-card);
            border-left: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            box-shadow: -4px 0 20px rgba(0,0,0,0.02);
        }
        .form-section {
            padding: 24px 28px;
            border-bottom: 1px solid var(--border-color);
        }
        .form-section-title {
            font-family: 'Poppins', sans-serif;
            font-size: 14.5px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: -0.2px;
        }
        
        .form-group {
            margin-bottom: 16px;
        }
        .form-group:last-child {
            margin-bottom: 0;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--abu-sub);
            margin-bottom: 7px;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 16px;
            background: var(--bg-input);
            border: 1.5px solid var(--border-color);
            border-radius: 11px;
            color: var(--abu-gelap);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        input::placeholder, textarea::placeholder { color: #94A3B8; }
        input:focus, select:focus, textarea:focus {
            outline: none;
            background: #FFFFFF;
            border-color: var(--border-focus);
            box-shadow: 0 0 0 3.5px rgba(220, 38, 38, 0.1);
        }
        input[readonly] { background: #F1F5F9; color: #64748B; cursor: not-allowed; border-color: #E2E8F0; }
        select option { background: #FFFFFF; color: #0F172A; }
        textarea { resize: vertical; min-height: 90px; }

        .coord-display {
            background: #EFF6FF;
            border: 1.5px solid #BFDBFE;
            border-radius: 11px;
            padding: 12px 16px;
            font-family: monospace;
            font-size: 13.5px;
            font-weight: 700;
            color: #1E40AF;
            text-align: center;
            min-height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .coord-display.empty { color: #64748B; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 500; background: #F8FAFC; border-color: #E2E8F0; }

        .btn-submit {
            width: 100%;
            padding: 14px 20px;
            background: linear-gradient(135deg, var(--merah), var(--merah-dark));
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 20px;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.28);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(220, 38, 38, 0.38); }
        .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

        .btn-reset-coord {
            margin-top: 8px;
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #CBD5E1;
            border-radius: 9px;
            padding: 8px 14px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: 0.2s;
        }
        .btn-reset-coord:hover { background: #E2E8F0; color: #1E293B; }

        /* SUCCESS ALERT */
        .alert-success {
            display: none;
            background: #ECFDF5;
            border: 1px solid #6EE7B7;
            border-radius: 11px;
            padding: 14px 18px;
            margin-top: 16px;
            color: #065F46;
            font-size: 13.5px;
            font-weight: 600;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn { from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)} }

        /* LAPORAN TABLE STRIP */
        .laporan-strip {
            background: #FFFFFF;
            border-top: 1px solid var(--border-color);
            padding: 24px 32px;
            overflow-x: auto;
        }
        .strip-title {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 16px;
            color: #0F172A;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .strip-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        .strip-table th {
            background: #F8FAFC;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 12px 16px;
            text-align: left;
            border-bottom: 2px solid var(--border-color);
        }
        .strip-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #F1F5F9;
            color: #334155;
            vertical-align: middle;
        }
        .strip-table tr:hover td { background: #F8FAFC; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            color: white;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .main-wrap { grid-template-columns: 1fr; }
            .right-panel { border-left: none; border-top: 1px solid var(--border-color); width: 100%; }
            #ccMap { height: 400px; flex: none; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="navbar-brand">
        <img src="/images/logo-sumedang.png" alt="Logo Sumedang">
        <div>
            <div class="title">SIGADAM</div>
            <div class="subtitle">SIG Hidran — Damkar Kab. Sumedang</div>
        </div>
    </div>
    <div class="navbar-links">
        <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a>
        <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dasbor</a>
        <a href="/peta" class="{{ request()->is('peta') ? 'active' : '' }}">Peta</a>
        <a href="/cari-terdekat" class="{{ request()->is('cari-terdekat') ? 'active' : '' }}">Laporan Kejadian</a>
        <a href="/kelola" class="{{ request()->is('kelola') ? 'active' : '' }}">Kelola Data</a>
        <a href="/call-center" class="{{ request()->is('call-center') ? 'active' : '' }}">Pusat Panggilan</a>
        <a href="#" onclick="openFaqModal(); return false;" title="Pertanyaan yang Sering Diajukan" class="faq-question-btn">?</a>
        
        @auth
        <form action="/logout" method="POST" style="margin:0; display:inline;">
            @csrf
            <button type="submit" style="color:#DC2626; font-weight:600; font-size:13px; border:none; background:transparent; cursor:pointer; padding:7px 14px; font-family:inherit; transition:all .2s;" onmouseover="this.style.background='#FEE2E2'; this.style.borderRadius='8px';" onmouseout="this.style.background='transparent';">Keluar</button>
        </form>
        @else
        <a href="/login" style="background:#2563EB; color:white; border-radius:8px;">Masuk</a>
        @endauth
    </div>
</nav>

<!-- HERO BAR -->
<div class="hero-bar">
    <div>
        <div class="hero-title">
            <span>🚒</span> Pusat Panggilan Darurat
        </div>
        <div class="hero-sub">Pencatatan Laporan Kebakaran Darurat dari Masyarakat</div>
        <div style="margin-top:10px;">
            <span class="live-badge">
                <span class="pulse-dot"></span> LAYANAN AKTIF 24 JAM
            </span>
        </div>
    </div>
    <div class="live-clock-block">
        <div class="live-time" id="liveClock">00:00:00</div>
        <div class="live-date" id="liveDate">—</div>
    </div>
</div>

<!-- MAIN LAYOUT: MAP CENTER, PANEL RIGHT -->
<div class="main-wrap">

    <!-- CENTER AREA: MAP -->
    <div class="left-panel">
        <div class="map-hint">📍 Klik pada peta untuk menentukan lokasi titik kebakaran</div>
        <div id="ccMap"></div>
    </div>

    <!-- RIGHT AREA: CALL CENTER FORM -->
    <div class="right-panel">

        <!-- PELAPOR -->
        <div class="form-section">
            <div class="form-section-title">👤 Data Pelapor</div>
            <div class="form-group">
                <label>Nama Pelapor</label>
                <input type="text" id="cc_nama_pelapor" placeholder="Nama warga yang melapor...">
            </div>
            <div class="form-group">
                <label>No. HP / Telepon</label>
                <input type="tel" id="cc_no_hp" placeholder="Contoh: 08123456789">
            </div>
            <div class="form-group">
                <label>Waktu Laporan Diterima</label>
                <input type="text" id="cc_waktu_laporan" readonly>
            </div>
        </div>

        <!-- LOKASI -->
        <div class="form-section">
            <div class="form-section-title">📍 Lokasi Kejadian</div>
            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;">
                    Deskripsi Lokasi (Nama Jalan / Desa / Kampung)
                    <span id="autoFillBadge" style="display:none;background:#D1FAE5;color:#065F46;font-size:10px;font-weight:700;padding:2px 8px;border-radius:999px;border:1px solid #6EE7B7;">
                        ✨ Auto-filled
                    </span>
                </label>
                <input type="text" id="cc_nama_lokasi" placeholder="Contoh: Jl. Prabu Geusan Ulun, Ds. Margajaya...">
            </div>
            <div class="form-group">
                <label>Koordinat (Klik Peta)</label>
                <div class="coord-display empty" id="cc_coord_display">
                    🖱️ Belum ada titik dipilih — klik peta
                </div>
                <input type="hidden" id="cc_lat">
                <input type="hidden" id="cc_lng">
                <button class="btn-reset-coord" onclick="resetCoord()" id="btnResetCoord" style="display:none;">✕ Hapus Titik Koordinat</button>
            </div>
        </div>

        <!-- KETERANGAN -->
        <div class="form-section">
            <div class="form-section-title">📋 Keterangan Kejadian</div>
            <div class="form-group">
                <label>Jenis Objek yang Terbakar</label>
                <input type="text" id="cc_jenis_objek" placeholder="Contoh: Rumah tinggal, gudang, kebun...">
            </div>
            <div class="form-group">
                <label>Keterangan / Deskripsi Singkat</label>
                <textarea id="cc_catatan" placeholder="Ceritakan situasi kejadian dari pelapor..."></textarea>
            </div>

            <button class="btn-submit" id="btnBuatLaporan" onclick="buatLaporan()">
                🚒 Buat Laporan & Kirim ke Proses
            </button>
            <div class="alert-success" id="alertSuccess">
                ✅ Laporan berhasil dibuat dan masuk ke daftar Proses!
            </div>
        </div>

    </div>
</div>

<!-- LAPORAN HARI INI -->
<div class="laporan-strip">
    <div class="strip-title">📋 Laporan Masuk Hari Ini <span id="badgeLaporanHariIni" style="background:var(--merah);color:white;padding:3px 12px;border-radius:999px;font-size:12px;font-weight:700;margin-left:8px;">0</span></div>
    <div style="overflow-x:auto;">
        <table class="strip-table" id="tabelLaporanHariIni">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Waktu</th>
                    <th>Nama Pelapor</th>
                    <th>No. HP</th>
                    <th>Lokasi</th>
                    <th>Koordinat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="bodyLaporanHariIni">
                <tr><td colspan="7" style="text-align:center;color:#64748B;padding:24px;">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    // ── LIVE CLOCK ──────────────────────────────────────────────────────────
    function updateClock() {
        const now = new Date();
        document.getElementById('liveClock').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
        document.getElementById('liveDate').textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        document.getElementById('cc_waktu_laporan').value = now.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'medium' });
    }
    updateClock();
    setInterval(updateClock, 1000);

    // ── MAP ──────────────────────────────────────────────────────────────────
    let isMapLocked = false;
    let initialLat = -6.855;
    let initialLng = 107.925;
    let initialZoom = 12;

    const lockedLat     = sessionStorage.getItem('locked_lat');
    const lockedLng     = sessionStorage.getItem('locked_lng');
    const lockedAddress = sessionStorage.getItem('locked_address');

    if (lockedLat && lockedLng) {
        initialLat = parseFloat(lockedLat);
        initialLng = parseFloat(lockedLng);
        initialZoom = 16;
        isMapLocked = true;

        // Auto-fill field nama lokasi jika ada alamat hasil geocoding
        if (lockedAddress) {
            const namaLokasiField = document.getElementById('cc_nama_lokasi');
            if (namaLokasiField && !namaLokasiField.value) {
                namaLokasiField.value = lockedAddress;
                // Tampilkan badge Auto-filled
                const badge = document.getElementById('autoFillBadge');
                if (badge) badge.style.display = 'inline-block';
            }
        }
    }

    const map = L.map('ccMap', { zoomControl: true }).setView([initialLat, initialLng], initialZoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    let activeMarker = null;

    const iconApi = L.divIcon({
        html: '<div style="background:#DC2626;width:36px;height:36px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(220,38,38,0.6);border:3px solid white;"><span style="transform:rotate(45deg);font-size:16px;">🔥</span></div>',
        className: '', iconSize: [36, 36], iconAnchor: [18, 36]
    });
    
    const iconApiLocked = L.divIcon({
        html: '<div style="background:#B91C1C;width:36px;height:36px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(185,28,28,0.6);border:3px solid #FEF08A;"><span style="transform:rotate(45deg);font-size:18px;">🔒</span></div>',
        className: '', iconSize: [36, 36], iconAnchor: [18, 36]
    });

    function setCoordinate(lat, lng, lockStyle = false) {
        if (activeMarker) map.removeLayer(activeMarker);
        activeMarker = L.marker([lat, lng], { icon: lockStyle ? iconApiLocked : iconApi })
            .addTo(map)
            .bindPopup(lockStyle ? '<b>🔒 Titik Kebakaran (Terkunci)</b>' : '<b>📍 Titik Kebakaran Dipilih</b>')
            .openPopup();

        document.getElementById('cc_lat').value = lat;
        document.getElementById('cc_lng').value = lng;

        const coordDisplay = document.getElementById('cc_coord_display');
        if (lockStyle) {
            coordDisplay.className = 'coord-display locked-session';
            coordDisplay.style.background = '#FEF2F2';
            coordDisplay.style.color = '#991B1B';
            coordDisplay.style.border = '1px solid #FCA5A5';
            coordDisplay.innerHTML = `🔒 Terkunci: ${parseFloat(lat).toFixed(6)}, ${parseFloat(lng).toFixed(6)}`;
            document.querySelector('.map-hint').innerHTML = '🔒 Lokasi dikunci dari halaman Tentukan Titik Kejadian';
        } else {
            coordDisplay.className = 'coord-display';
            coordDisplay.style = '';
            coordDisplay.innerHTML = `📍 ${parseFloat(lat).toFixed(6)}, ${parseFloat(lng).toFixed(6)}`;
            document.querySelector('.map-hint').innerHTML = '📍 Klik pada peta untuk menentukan lokasi titik kebakaran';
        }
        document.getElementById('btnResetCoord').style.display = 'block';
    }

    if (isMapLocked) {
        setCoordinate(initialLat, initialLng, true);
    }

    map.on('click', function(e) {
        if (isMapLocked) {
            alert('Titik lokasi dikunci dari pencarian. Klik "Hapus Titik Koordinat" jika ingin mengubah.');
            return;
        }
        setCoordinate(e.latlng.lat, e.latlng.lng, false);
    });

    // Load existing markers (non-history)
    fetch('/api/kebakaran', { cache: 'no-store' })
        .then(r => r.json())
        .then(data => {
            data.filter(k => !k.is_history).forEach(k => {
                const lat = parseFloat(k.lat), lng = parseFloat(k.lng);
                if (isNaN(lat) || isNaN(lng)) return;
                const ghost = L.divIcon({
                    html: '<div style="background:#374151;width:20px;height:20px;border-radius:50%;opacity:0.5;border:2px solid #6B7280;"></div>',
                    className: '', iconSize: [20, 20], iconAnchor: [10, 10]
                });
                L.marker([lat, lng], { icon: ghost }).addTo(map)
                    .bindPopup(`<b style="color:#1F2933">🔒 ${k.nama_lokasi}</b><br><span style="font-size:11px;color:#64748B">${k.status}</span>`);
            });
        });

    function resetCoord() {
        if (activeMarker) { map.removeLayer(activeMarker); activeMarker = null; }
        document.getElementById('cc_lat').value = '';
        document.getElementById('cc_lng').value = '';

        // Hapus session lock jika ada
        sessionStorage.removeItem('locked_lat');
        sessionStorage.removeItem('locked_lng');
        sessionStorage.removeItem('locked_address');
        isMapLocked = false;

        const coordDisplay = document.getElementById('cc_coord_display');
        coordDisplay.className = 'coord-display empty';
        coordDisplay.style = '';
        coordDisplay.innerHTML = '🖱️ Belum ada titik dipilih — klik peta';
        document.querySelector('.map-hint').innerHTML = '📍 Klik pada peta untuk menentukan lokasi titik kebakaran';
        document.getElementById('btnResetCoord').style.display = 'none';
    }

    // ── BUAT LAPORAN ─────────────────────────────────────────────────────────
    function buatLaporan() {
        const lat = document.getElementById('cc_lat').value;
        const lng = document.getElementById('cc_lng').value;
        const namaLokasi = document.getElementById('cc_nama_lokasi').value.trim();
        const namaPelapor = document.getElementById('cc_nama_pelapor').value.trim();
        const noHp = document.getElementById('cc_no_hp').value.trim();
        const jenisObjek = document.getElementById('cc_jenis_objek').value.trim();
        const catatan = document.getElementById('cc_catatan').value.trim();

        if (!lat || !lng) {
            alert('⚠️ Silakan klik pada peta untuk menentukan titik lokasi kebakaran terlebih dahulu.');
            return;
        }
        if (!namaPelapor) {
            alert('⚠️ Nama pelapor wajib diisi.');
            return;
        }

        const btn = document.getElementById('btnBuatLaporan');
        btn.disabled = true;
        btn.innerHTML = '⏳ Mengirim laporan...';

        const namaFinal = namaLokasi || `Laporan Call Center (${parseFloat(lat).toFixed(4)}, ${parseFloat(lng).toFixed(4)})`;

        fetch('/api/kebakaran', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                lat: parseFloat(lat),
                lng: parseFloat(lng),
                nama_lokasi: namaFinal + (jenisObjek ? ` — ${jenisObjek}` : ''),
                nama_pelapor: namaPelapor,
                no_hp_pelapor: noHp,
                jenis_objek: jenisObjek,
                dari_callcenter: true,
                catatan: (catatan ? `[Laporan Call Center]\n${catatan}` : '[Laporan Call Center]'),
            })
        })
        .then(async res => {
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Gagal membuat laporan');
            return data;
        })
        .then(data => {
            // Reset form
            document.getElementById('cc_nama_pelapor').value = '';
            document.getElementById('cc_no_hp').value = '';
            document.getElementById('cc_nama_lokasi').value = '';
            document.getElementById('cc_jenis_objek').value = '';
            document.getElementById('cc_catatan').value = '';
            resetCoord();

            // Show success
            const alert = document.getElementById('alertSuccess');
            alert.style.display = 'block';
            setTimeout(() => { alert.style.display = 'none'; }, 5000);

            // Reload table
            muatLaporanHariIni();
        })
        .catch(err => {
            alert('❌ Gagal membuat laporan: ' + err.message);
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '🚒 Buat Laporan & Kirim ke Proses';
        });
    }

    // ── TABEL LAPORAN HARI INI ────────────────────────────────────────────────
    function muatLaporanHariIni() {
        fetch('/api/kebakaran', { cache: 'no-store' })
            .then(r => r.json())
            .then(data => {
                const today = new Date().toLocaleDateString('id-ID');
                const laporanHariIni = data.filter(k => {
                    const tgl = new Date(k.created_at).toLocaleDateString('id-ID');
                    return tgl === today;
                }).sort((a, b) => new Date(b.created_at) - new Date(a.created_at));

                document.getElementById('badgeLaporanHariIni').textContent = laporanHariIni.length;

                const tbody = document.getElementById('bodyLaporanHariIni');
                if (laporanHariIni.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#475569;padding:24px;">Belum ada laporan masuk hari ini.</td></tr>';
                    return;
                }

                tbody.innerHTML = laporanHariIni.map((k, i) => {
                    let badgeColor = '#DC2626';
                    if (k.status === 'Sudah Dicegah') badgeColor = '#16A34A';
                    if (k.status === 'Sudah Dipadamkan') badgeColor = '#1D4ED8';

                    const waktu = new Date(k.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                    const lat = parseFloat(k.lat), lng = parseFloat(k.lng);
                    const coordStr = (!isNaN(lat) && !isNaN(lng)) ? `${lat.toFixed(5)}, ${lng.toFixed(5)}` : '—';
                    const fromCC = k.dari_callcenter ? '<span class="badge" style="background:#7C3AED;font-size:10px;">📞 CC</span> ' : '';
                    const historyTag = k.is_history ? '<span class="badge" style="background:#0F766E;font-size:10px;">📜 History</span>' : '<span class="badge" style="background:#DC2626;font-size:10px;">🚨 Proses</span>';

                    return `<tr>
                        <td style="font-weight:700;color:#64748B;">${i+1}</td>
                        <td style="font-family:monospace;font-weight:700;color:#0F172A;">${waktu}</td>
                        <td style="font-weight:600;color:#0F172A;">${k.nama_pelapor || '<span style="color:#94A3B8;font-style:italic;">—</span>'}</td>
                        <td style="color:#334155;">${k.no_hp_pelapor || '<span style="color:#94A3B8;">—</span>'}</td>
                        <td style="color:#0F172A;">${fromCC}${k.nama_lokasi}</td>
                        <td style="font-family:monospace;font-size:12px;color:#64748B;">${coordStr}</td>
                        <td><span class="badge" style="background:${badgeColor}">${k.status}</span> ${historyTag}</td>
                    </tr>`;
                }).join('');
            });
    }

    muatLaporanHariIni();
    // Auto refresh tabel setiap 30 detik
    setInterval(muatLaporanHariIni, 30000);
</script>
@include('_faq_modal')
</body>
</html>
