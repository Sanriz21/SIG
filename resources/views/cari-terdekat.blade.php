<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentukan Titik Kejadian — SIGADAM Sumedang</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Hide Leaflet Routing Machine default itinerary panel */
        .leaflet-routing-container { display: none !important; }
        :root {
            --merah: #C1272D;
            --merah-dark: #8F1D22;
            --abu-gelap: #1F2933;
            --abu: #52606D;
            --kuning: #F0A202;
            --hijau: #16A34A;
            --biru: #2563EB;
            --merah-status: #DC2626;
            --bg: #F7F7F8;
            --white: #FFFFFF;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg); color: var(--abu-gelap); }

        /* Navbar — Light, Modern, Soft */
        .navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px) saturate(1.4);
            -webkit-backdrop-filter: blur(16px) saturate(1.4);
            color: #1E293B;
            padding: 14px 24px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            position: relative; z-index: 1100;
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; }
        .navbar-brand .icon { font-size: 22px; }
        .navbar-brand .icon img { width: 36px; height: 36px; object-fit: contain; }
        .navbar-brand .title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 16px; color: #1E293B; }
        .navbar-brand .subtitle { font-size: 11px; color: #64748B; }
        .navbar-links { display: flex; gap: 4px; align-items: center; }
        .navbar-links a {
            color: #475569; text-decoration: none; font-size: 13px; font-weight: 600;
            padding: 8px 16px; border-radius: 8px; transition: all 0.2s ease;
        }
        .navbar-links a:hover { color: #1E293B; background: rgba(0,0,0,0.04); }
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

        .layout { display: flex; height: calc(100vh - 58px); }
        .sidebar {
            width: 380px; background: var(--white); padding: 20px;
            overflow-y: auto; box-shadow: 2px 0 10px rgba(0,0,0,0.05); z-index: 500;
            display: flex; flex-direction: column; gap: 14px;
        }
        .sidebar h2 { font-family: 'Poppins', sans-serif; font-size: 16px; margin: 0 0 4px; }
        .sidebar .desc { font-size: 12.5px; color: var(--abu); margin: 0 0 12px; line-height: 1.5; }

        /* TAB SELECTOR IN SIDEBAR */
        .sidebar-tabs {
            display: flex; background: #F1F5F9; border-radius: 10px; padding: 4px; gap: 4px;
        }
        .tab-btn {
            flex: 1; padding: 8px 12px; border: none; border-radius: 8px; font-size: 12px; font-weight: 600;
            cursor: pointer; background: transparent; color: var(--abu); transition: all 0.2s;
        }
        .tab-btn.active { background: var(--white); color: var(--merah); box-shadow: 0 2px 6px rgba(0,0,0,0.08); }

        .status-box {
            background: #FEF3C7; border-left: 4px solid var(--kuning);
            padding: 10px 12px; border-radius: 8px; font-size: 12.5px;
            color: #92400E; font-weight: 500;
        }
        .status-box.ready { background: #DCFCE7; border-left-color: var(--hijau); color: #166534; }
        .status-box.locked { background: #FEE2E2; border-left-color: var(--merah); color: #991B1B; }

        /* LOCKED LOCATION BANNER CARD */
        .lock-card {
            background: linear-gradient(135deg, #FFF5F5, #FEF2F2);
            border: 1.5px solid #FCA5A5; border-radius: 12px; padding: 14px;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.08);
        }
        .lock-card-header {
            display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;
        }
        .lock-title { font-family: 'Poppins', sans-serif; font-size: 13.5px; font-weight: 700; color: var(--merah); }
        .status-badge {
            display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; color: white;
        }
        .badge-penanganan { background: var(--merah-status); }
        .badge-tercegah { background: var(--hijau); }
        .badge-selesai { background: var(--biru); }

        .status-select-group {
            margin-top: 10px; display: flex; flex-direction: column; gap: 4px;
        }
        .status-select-group label { font-size: 11px; font-weight: 700; color: var(--abu-gelap); text-transform: uppercase; }
        .status-select-group select {
            padding: 8px 12px; border-radius: 8px; border: 1px solid #CBD5E1; font-size: 12.5px; font-weight: 600; background: white;
        }

        .toggle-row {
            display: flex; align-items: center; justify-content: space-between;
            background: #F7F7F8; padding: 10px 12px; border-radius: 8px;
            font-size: 12.5px; font-weight: 600;
        }
        .switch { position: relative; display: inline-block; width: 38px; height: 21px; flex-shrink: 0; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute; cursor: pointer; inset: 0;
            background-color: #D9DEE3; transition: 0.2s; border-radius: 999px;
        }
        .slider::before {
            position: absolute; content: ""; height: 15px; width: 15px;
            left: 3px; bottom: 3px; background-color: white; transition: 0.2s; border-radius: 50%;
        }
        input:checked + .slider { background-color: var(--merah); }
        input:checked + .slider::before { transform: translateX(17px); }

        #map { flex: 1; }

        .result-card {
            border: 1px solid #E4E7EB; border-radius: 10px; padding: 12px 14px;
            margin-bottom: 10px; position: relative; background: white;
        }
        .result-card.rank-1 { border-color: var(--merah); background: #FDF2F2; }
        .result-rank {
            position: absolute; top: -10px; left: 12px; background: var(--merah); color: white;
            font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 999px;
        }
        .result-name { font-weight: 600; font-size: 13.5px; margin-top: 4px; }
        .result-meta { font-size: 12px; color: var(--abu); margin-top: 4px; display: flex; justify-content: space-between; }
        .result-jarak { font-weight: 700; color: var(--merah); }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 10.5px; font-weight: 700; color: white; }

        /* HISTORY CARD */
        .history-card {
            background: white; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px;
            margin-bottom: 10px; transition: border-color 0.2s; cursor: pointer;
        }
        .history-card:hover { border-color: var(--merah); }
        .history-card-header { display: flex; justify-content: space-between; align-items: flex-start; }
        .history-title { font-weight: 600; font-size: 13px; color: var(--abu-gelap); }
        .history-time { font-size: 11px; color: var(--abu); margin-top: 4px; }

        .btn-reset, .btn-unlock {
            width: 100%; margin-top: 8px; padding: 10px; border: none; border-radius: 8px;
            font-weight: 600; cursor: pointer; font-size: 13px; transition: all 0.2s;
        }
        .btn-reset { background: #E4E7EB; color: var(--abu-gelap); }
        .btn-reset:hover { background: #D2D6DB; }
        .btn-unlock { background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A; }
        .btn-unlock:hover { background: #FDE68A; }

        /* MODAL POPUP CONFIRMATION */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px); z-index: 2000; display: flex;
            align-items: center; justify-content: center; opacity: 0; pointer-events: none;
            transition: opacity 0.25s ease;
        }
        .modal-overlay.active { opacity: 1; pointer-events: auto; }

        .modal-card {
            background: white; width: 420px; max-width: calc(100% - 32px); border-radius: 16px;
            padding: 24px; box-shadow: 0 20px 40px rgba(0,0,0,0.25); text-align: center;
            transform: scale(0.9); transition: transform 0.25s ease;
        }
        .modal-overlay.active .modal-card { transform: scale(1); }

        .modal-icon {
            width: 60px; height: 60px; border-radius: 50%; background: #FEE2E2;
            color: var(--merah); display: flex; align-items: center; justify-content: center;
            font-size: 28px; margin: 0 auto 16px; border: 3px solid #FECACA;
        }
        .modal-card h3 { font-family: 'Poppins', sans-serif; font-size: 18px; color: var(--abu-gelap); margin-bottom: 8px; }
        .modal-card p { font-size: 13.5px; color: var(--abu); margin-bottom: 20px; line-height: 1.5; }
        .modal-coords {
            background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 8px;
            padding: 8px; font-size: 12px; font-weight: 600; color: #475569; margin-bottom: 20px;
        }
        .modal-actions { display: flex; gap: 10px; }
        .btn-modal-yes {
            flex: 1; padding: 11px; background: var(--merah); color: white; border: none;
            border-radius: 10px; font-weight: 700; font-size: 13.5px; cursor: pointer;
            box-shadow: 0 4px 12px rgba(193, 39, 45, 0.3); transition: all 0.2s;
        }
        .btn-modal-yes:hover { background: var(--merah-dark); }
        .btn-modal-no {
            flex: 1; padding: 11px; background: #E2E8F0; color: #475569; border: none;
            border-radius: 10px; font-weight: 600; font-size: 13.5px; cursor: pointer; transition: all 0.2s;
        }
        .btn-modal-no:hover { background: #CBD5E1; }

        /* ── LOCATION INFO PANEL ──────────────────────────────────────────── */
        .loc-panel {
            background: linear-gradient(135deg, #F0F9FF, #E0F2FE);
            border: 1.5px solid #BAE6FD;
            border-radius: 12px; padding: 14px 14px 10px;
            display: none;
            animation: fadeSlideIn 0.3s ease;
        }
        .loc-panel.visible { display: block; }
        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .loc-panel-header {
            display: flex; align-items: center; gap: 8px; margin-bottom: 10px;
        }
        .loc-panel-header .lp-icon {
            width: 32px; height: 32px; background: #0284C7; border-radius: 8px;
            display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;
        }
        .loc-panel-title {
            font-family: 'Poppins', sans-serif; font-size: 13px; font-weight: 700; color: #0C4A6E;
        }
        .loc-panel-subtitle { font-size: 11px; color: #0369A1; margin-top: 1px; }
        .loc-row {
            display: flex; align-items: flex-start; gap: 8px;
            padding: 7px 0; border-bottom: 1px solid #E0F2FE; font-size: 12px;
        }
        .loc-row:last-child { border-bottom: none; padding-bottom: 0; }
        .loc-row-icon { font-size: 14px; flex-shrink: 0; margin-top: 1px; }
        .loc-row-label { font-size: 11px; color: #0369A1; font-weight: 600; text-transform: uppercase; display: block; }
        .loc-row-value { color: #0C4A6E; font-weight: 600; line-height: 1.4; }
        .loc-coords {
            margin-top: 8px; background: rgba(2, 132, 199, 0.08); border-radius: 8px;
            padding: 6px 10px; font-size: 11px; color: #0369A1; font-family: monospace; font-weight: 600;
        }
        /* Loading skeleton */
        .loc-loading {
            display: flex; align-items: center; gap: 10px;
            font-size: 12.5px; color: #0369A1; font-weight: 600; padding: 6px 0;
        }
        .loc-loading-spinner {
            width: 18px; height: 18px; border: 2.5px solid #BAE6FD; border-top-color: #0284C7;
            border-radius: 50%; animation: spin 0.7s linear infinite; flex-shrink: 0;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <span class="icon"><img src="/images/logo-sumedang.png" alt="Logo Sumedang" style="width:36px;height:36px;object-fit:contain;"></span>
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

    <div class="layout">
        <div class="sidebar">
            <div>
                <h2>🔎 Tentukan Titik Kejadian</h2>
                <p class="desc">Klik lokasi kejadian kebakaran pada peta untuk menemukan 5 hidran terdekat dan mengunci lokasi kejadian.</p>
            </div>

            <!-- SIDEBAR TABS -->
            <div class="sidebar-tabs">
                <button class="tab-btn active" id="tabPencarianBtn" onclick="switchSidebarTab('pencarian')">📍 Pencarian Aktif</button>
                <button class="tab-btn" id="tabHistoryBtn" onclick="switchSidebarTab('history')">📜 History Kebakaran</button>
                <button class="tab-btn" id="btnPetunjukArah" style="background:#2563EB; color:white; box-shadow:0 2px 6px rgba(37,99,235,0.3);" onclick="bukaPetunjukArahGoogleMaps()">🧭 Petunjuk Arah</button>
            </div>

            <!-- TAB 1: PENCARIAN AKTIF -->
            <div id="tabPencarian">
                <div class="status-box" id="statusBox">
                    📍 Klik di peta untuk memilih lokasi kebakaran
                </div>

                <!-- ── PANEL INFO LOKASI (REVERSE GEOCODING) ── -->
                <div class="loc-panel" id="locPanel">
                    <div class="loc-panel-header">
                        <div class="lp-icon">📌</div>
                        <div>
                            <div class="loc-panel-title">Informasi Lokasi</div>
                            <div class="loc-panel-subtitle" id="locPanelSubtitle">Memuat alamat...</div>
                        </div>
                    </div>
                    <div id="locPanelBody">
                        <div class="loc-loading">
                            <div class="loc-loading-spinner"></div>
                            Mengambil detail alamat...
                        </div>
                    </div>
                    <div class="loc-coords" id="locCoords"></div>
                </div>

                <!-- CARD UPDATE STATUS (TAMPIL SAAT DIKUNCI) -->
                <div class="lock-card" id="lockCard" style="display:none;">
                    <div class="lock-card-header">
                        <span class="lock-title">🔒 Lokasi Terkunci</span>
                    </div>
                    <p style="font-size:12.5px; color:#64748B; margin-bottom:12px; line-height:1.5;" id="lockedLocationName">
                        Lokasi kejadian telah dikunci. Lanjutkan ke Call Center untuk mengisi detail pelapor dan membuat Laporan Resmi.
                    </p>

                    <!-- ZONA PADAT PENDUDUK WARNING BANNER -->
                    <div id="densityWarning" style="display:none; margin-bottom:14px; background:#FEF2F2; border-left:4px solid #EF4444; padding:10px 12px; border-radius:8px; font-size:12px; color:#991B1B; font-weight:600; line-height:1.4;">
                        ⚠️ Lokasi berada di area padat penduduk (<span id="densityZoneName"></span>)
                    </div>

                    <button onclick="lanjutKeCallCenter()" style="width:100%; padding:10px 14px; background:var(--merah); color:white; border:none; border-radius:8px; font-weight:700; font-family:'Inter', sans-serif; cursor:pointer; font-size:13px; box-shadow:0 4px 12px rgba(220, 38, 38, 0.2); transition: 0.2s;">
                        Lanjutkan ke Call Center ➔
                    </button>
                </div>

                <div class="toggle-row" style="margin-top:12px; margin-bottom:12px;">
                    <span>Tampilkan Coverage Area (150m)</span>
                    <label class="switch">
                        <input type="checkbox" id="toggleCoverage">
                        <span class="slider"></span>
                    </label>
                </div>

                <div id="hasilList"></div>

                <button class="btn-reset" id="btnReset" style="display:none;" onclick="resetPencarian()">Reset Pencarian</button>
            </div>

            <!-- TAB 2: HISTORY KEBAKARAN -->
            <div id="tabHistory" style="display:none;">
                <p style="font-size:12px; color:var(--abu); margin-bottom:10px;">Daftar lokasi kebakaran yang telah dikunci dan dicatat di sistem:</p>
                <div id="historyList"></div>
            </div>
        </div>

        <div id="map"></div>
    </div>

    <!-- MODAL CONFIRMATION POPUP -->
    <div class="modal-overlay" id="confirmModal">
        <div class="modal-card">
            <div class="modal-icon">🔥</div>
            <h3>Titik Kebakaran Dipilih</h3>
            <p>Ingin mengunci lokasi ini dan menyimpan ke <strong>History Kebakaran</strong>?</p>
            <div class="modal-coords" id="modalCoordsText">
                Memuat informasi lokasi...
            </div>
            <div id="modalAddressText" style="font-size:12px;color:#334155;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:8px 10px;margin-bottom:12px;text-align:left;display:none;">
            </div>
            <p style="font-size:11.5px;color:#64748B;margin-bottom:14px;background:#F1F5F9;padding:8px 10px;border-radius:8px;">
                🔴 <strong>Ya</strong> → Kunci lokasi &amp; simpan ke History Kebakaran<br>
                🔵 <strong>Tidak</strong> → Hanya tampilkan jarak hidran terdekat
            </p>
            <div class="modal-actions">
                <button class="btn-modal-no" onclick="hanyaCariHidran()">Tidak, Cari Saja</button>
                <button class="btn-modal-yes" onclick="konfirmasiKunciLokasi()">Ya, Kunci Lokasi</button>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <script>
        const warnaStatus = { Aktif: '#16A34A', Rusak: '#DC2626', Perbaikan: '#F0A202' };
        const map = L.map('map').setView([-6.8404, 107.9227], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Marker Damkar
        const iconDamkar = L.divIcon({
            html: '<div style="background:#B91C1C;width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(185,28,28,0.4);border:2px solid white;"><span style="font-size:18px;">🚒</span></div>',
            className: '', iconSize: [34, 34], iconAnchor: [17, 17]
        });

        L.marker([-6.8485, 107.9290], { icon: iconDamkar, interactive: true })
            .addTo(map)
            .bindPopup(`
                <div class="popup-title" style="font-size:14px;color:#B91C1C;margin-bottom:4px;">Dinas Pemadam Kebakaran dan Penyelamatan</div>
                <div style="font-size:12px;font-weight:600;margin-bottom:4px;">Kabupaten Sumedang</div>
                <div style="font-size:11px;color:#475569;line-height:1.4;">Jl. Prabu Gajah Agung No.305, Situ,<br>Kec. Sumedang Utara, Kabupaten Sumedang,<br>Jawa Barat 45621</div>
            `);

        // ── DEFINISI ZONA PADAT PENDUDUK ─────────────────────────────────────
        const zonaPadatList = [
            {
                nama: "Talun",
                coords: [
                    [-6.836, 107.917],
                    [-6.831, 107.917],
                    [-6.831, 107.923],
                    [-6.836, 107.923]
                ]
            },
            {
                nama: "Panyingkiran",
                coords: [
                    [-6.830, 107.922],
                    [-6.824, 107.922],
                    [-6.824, 107.929],
                    [-6.830, 107.929]
                ]
            },
            {
                nama: "Angkrek",
                coords: [
                    [-6.839, 107.910],
                    [-6.833, 107.910],
                    [-6.833, 107.916],
                    [-6.839, 107.916]
                ]
            },
            {
                nama: "Desa Sayang",
                coords: [
                    [-6.935, 107.768],
                    [-6.928, 107.768],
                    [-6.928, 107.775],
                    [-6.935, 107.775]
                ]
            },
            {
                nama: "Ciseke",
                coords: [
                    [-6.932, 107.771],
                    [-6.926, 107.771],
                    [-6.926, 107.778],
                    [-6.932, 107.778]
                ]
            },
            {
                nama: "Cibesi",
                coords: [
                    [-6.925, 107.762],
                    [-6.918, 107.762],
                    [-6.918, 107.769],
                    [-6.925, 107.769]
                ]
            },
            {
                nama: "Manggung Arga",
                coords: [
                    [-6.962, 107.808],
                    [-6.955, 107.808],
                    [-6.955, 107.815],
                    [-6.962, 107.815]
                ]
            },
            {
                nama: "Cikahuripan",
                coords: [
                    [-6.957, 107.822],
                    [-6.950, 107.822],
                    [-6.950, 107.829],
                    [-6.957, 107.829]
                ]
            },
            {
                nama: "Cimanggung",
                coords: [
                    [-6.971, 107.814],
                    [-6.964, 107.814],
                    [-6.964, 107.821],
                    [-6.971, 107.821]
                ]
            }
        ];

        // Gambar Polygon Zona Padat Penduduk di peta (soft merah transparan)
        zonaPadatList.forEach(zona => {
            L.polygon(zona.coords, {
                fillColor: '#EF4444',
                fillOpacity: 0.15,
                color: '#EF4444',
                weight: 1.2,
                dashArray: '3, 4',
                interactive: false // Agar tidak menutupi event click pada peta
            }).addTo(map)
              .bindTooltip(`Zona Padat: ${zona.nama}`, { sticky: true });
        });

        // Ray-casting Point in Polygon Algorithm
        function isPointInPolygon(lat, lng, polygon) {
            let x = lat, y = lng;
            let inside = false;
            for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) {
                let xi = polygon[i][0], yi = polygon[i][1];
                let xj = polygon[j][0], yj = polygon[j][1];
                let intersect = ((yi > y) !== (yj > y))
                    && (x < (xj - xi) * (y - yi) / (yj - yi) + xi);
                if (intersect) inside = !inside;
            }
            return inside;
        }

        // Cek apakah koordinat berada di dalam salah satu zona padat
        function dapatkanZonaPadatTerpilih(lat, lng) {
            let terpilih = [];
            zonaPadatList.forEach(z => {
                if (isPointInPolygon(lat, lng, z.coords)) {
                    terpilih.push(z.nama);
                }
            });
            return terpilih;
        }

        // Ikon khusus buat titik kejadian (normal vs terkunci)
        const iconKejadian = L.divIcon({
            html: '<div style="background:#C1272D;width:32px;height:32px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(193,39,45,0.5);border:2px solid white;"><span style="transform:rotate(45deg);font-size:16px;">🔥</span></div>',
            className: '',
            iconSize: [32, 32],
            iconAnchor: [16, 32]
        });

        const iconKejadianLocked = L.divIcon({
            html: '<div style="background:#B91C1C;width:36px;height:36px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(185,28,28,0.6);border:3px solid #FEF08A;"><span style="transform:rotate(45deg);font-size:18px;">🔒</span></div>',
            className: '',
            iconSize: [36, 36],
            iconAnchor: [18, 36]
        });

        let markerKejadian = null;
        let markerHidranLayer = L.layerGroup().addTo(map);
        let garisLayer = L.layerGroup().addTo(map);
        let coverageLayer = L.layerGroup();
        let routingControl = null; // Tambahkan routing control global
        const RADIUS_COVERAGE = 150;

        // State penguncian
        let isLocked = false;
        let activeKebakaranId = null;
        let pendingLat = null;
        let pendingLng = null;

        // Muat coverage hidran
        fetch('/api/hidran')
            .then(res => res.json())
            .then(data => {
                data.forEach(h => {
                    if (h.status === 'Aktif') {
                        L.circle([h.lat, h.lng], {
                            radius: RADIUS_COVERAGE,
                            color: '#16A34A',
                            weight: 1.5,
                            fillColor: '#16A34A',
                            fillOpacity: 0.12,
                            dashArray: '4,4'
                        }).addTo(coverageLayer);
                    }
                });
            })
            .catch(err => console.error('Gagal memuat coverage area:', err));

        document.getElementById('toggleCoverage').addEventListener('change', function (e) {
            if (e.target.checked) {
                coverageLayer.addTo(map);
            } else {
                map.removeLayer(coverageLayer);
            }
        });

        // Muat history kebakaran awal
        loadHistoryKebakaran();

        // ── State reverse geocoding ──────────────────────────────────────────
        let pendingGeocodedAddress = null; // hasil geocoding untuk modal & panel

        map.on('click', function (e) {
            if (isLocked) {
                alert('🔒 Lokasi kebakaran saat ini sedang DIKUNCI.\nReset pencarian jika ingin memilih titik baru.');
                return;
            }
            pendingLat = e.latlng.lat;
            pendingLng = e.latlng.lng;
            pendingGeocodedAddress = null;

            // Tampilkan panel lokasi dengan loading state
            tampilkanLocPanel(pendingLat, pendingLng);

            // Lakukan reverse geocoding, lalu buka modal konfirmasi
            reverseGeocode(pendingLat, pendingLng, function(addr) {
                pendingGeocodedAddress = addr;
                tampilkanPopupKonfirmasi(pendingLat, pendingLng, addr);
            });
        });

        // ── Reverse Geocoding via Nominatim ──────────────────────────────────
        function reverseGeocode(lat, lng, callback) {
            // PENTING: Nominatim menggunakan 'lon' bukan 'lng'
            const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1&accept-language=id`;
            fetch(url, { headers: { 'Accept-Language': 'id' } })
                .then(r => r.json())
                .then(data => {
                    const a = data.address || {};
                    const addr = {
                        displayName : data.display_name || '',
                        jalan       : a.road || a.pedestrian || a.footway || a.path || a.residential || '',
                        gedung      : a.amenity || a.building || a.shop || a.tourism || a.leisure || a.office || '',
                        kelurahan   : a.village || a.suburb || a.neighbourhood || a.quarter || '',
                        kecamatan   : a.city_district || a.town || a.municipality || '',
                        kabupaten   : a.city || a.county || a.state_district || '',
                        provinsi    : a.state || '',
                        kodePos     : a.postcode || '',
                        raw         : a
                    };
                    callback(addr);
                })
                .catch(() => {
                    callback(null); // geocoding gagal, tetap lanjut
                });
        }

        // ── Tampilkan panel informasi lokasi di sidebar ───────────────────────
        function tampilkanLocPanel(lat, lng, addr) {
            const panel = document.getElementById('locPanel');
            const body  = document.getElementById('locPanelBody');
            const coords = document.getElementById('locCoords');
            const subtitle = document.getElementById('locPanelSubtitle');

            panel.classList.add('visible');
            coords.innerText = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;

            if (!addr) {
                // loading state
                body.innerHTML = `<div class="loc-loading"><div class="loc-loading-spinner"></div> Mengambil detail alamat...</div>`;
                subtitle.innerText = 'Memuat alamat...';
                return;
            }

            subtitle.innerText = addr.kelurahan || addr.kecamatan || 'Lokasi dipilih';

            let rows = '';
            if (addr.gedung)    rows += lokasiRow('🏢', 'Tempat / Gedung', addr.gedung);
            if (addr.jalan)     rows += lokasiRow('🛣️', 'Nama Jalan',      addr.jalan);
            if (addr.kelurahan) rows += lokasiRow('🏘️', 'Kelurahan / Desa', addr.kelurahan);
            if (addr.kecamatan) rows += lokasiRow('📍', 'Kecamatan',       addr.kecamatan);
            if (addr.kabupaten) rows += lokasiRow('🗺️', 'Kabupaten / Kota', addr.kabupaten);
            if (addr.provinsi)  rows += lokasiRow('📌', 'Provinsi',        addr.provinsi);
            if (addr.kodePos)   rows += lokasiRow('📮', 'Kode Pos',        addr.kodePos);

            if (!rows) {
                rows = `<div class="loc-row"><span style="font-size:12px;color:#0369A1;">${addr.displayName || 'Detail alamat tidak tersedia'}</span></div>`;
            }

            body.innerHTML = rows;
        }

        function lokasiRow(icon, label, value) {
            return `<div class="loc-row">
                <span class="loc-row-icon">${icon}</span>
                <div><span class="loc-row-label">${label}</span><span class="loc-row-value">${value}</span></div>
            </div>`;
        }

        function tampilkanPopupKonfirmasi(lat, lng, addr) {
            const coordEl = document.getElementById('modalCoordsText');
            const addrEl  = document.getElementById('modalAddressText');

            coordEl.innerText = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;

            if (addr) {
                const parts = [addr.gedung, addr.jalan, addr.kelurahan, addr.kecamatan, addr.kabupaten].filter(Boolean);
                addrEl.innerHTML = `📍 <strong>${parts.join(', ') || addr.displayName}</strong>`;
                addrEl.style.display = 'block';
            } else {
                addrEl.style.display = 'none';
            }

            document.getElementById('confirmModal').classList.add('active');
        }

        // Tidak — hanya tampilkan jarak hidran tanpa lock/history
        function hanyaCariHidran() {
            document.getElementById('confirmModal').classList.remove('active');
            if (!pendingLat || !pendingLng) return;

            const lat = pendingLat;
            const lng = pendingLng;
            const addr = pendingGeocodedAddress;
            pendingLat = null; pendingLng = null; pendingGeocodedAddress = null;

            // Update panel lokasi dengan hasil geocoding
            tampilkanLocPanel(lat, lng, addr);

            document.getElementById('statusBox').className = 'status-box';
            document.getElementById('statusBox').innerHTML = '⏳ Mencari hidran terdekat...';
            document.getElementById('lockCard').style.display = 'none';

            prosesPencarianHidran(lat, lng, false, addr);

            setTimeout(() => {
                document.getElementById('statusBox').className = 'status-box ready';
                document.getElementById('statusBox').innerHTML = '📍 Menampilkan jarak hidran terdekat (tanpa dikunci)';
            }, 400);
        }

        function konfirmasiKunciLokasi() {
            document.getElementById('confirmModal').classList.remove('active');
            if (!pendingLat || !pendingLng) return;

            const lat  = pendingLat;
            const lng  = pendingLng;
            const addr = pendingGeocodedAddress;
            pendingLat = null; pendingLng = null; pendingGeocodedAddress = null;

            // Simpan ke sessionStorage
            sessionStorage.setItem('locked_lat', lat);
            sessionStorage.setItem('locked_lng', lng);
            if (addr) {
                // Susun nama alamat terbaik: prioritas nama jalan + kelurahan
                const namaJalan = addr.jalan;
                const namaGedung = addr.gedung;
                const namaKelurahan = addr.kelurahan;
                const namaKecamatan = addr.kecamatan;

                // Buat string alamat: Gedung (jika ada), Jalan, Kelurahan, Kecamatan
                const bagian = [namaGedung, namaJalan, namaKelurahan, namaKecamatan].filter(Boolean);
                const alamatLengkap = bagian.join(', ') || addr.displayName.split(',').slice(0, 3).join(',').trim();
                sessionStorage.setItem('locked_address', alamatLengkap);
            }

            isLocked = true;

            // Check dense area
            const matchedZones = dapatkanZonaPadatTerpilih(lat, lng);
            const warningEl = document.getElementById('densityWarning');
            const zoneNameEl = document.getElementById('densityZoneName');
            if (matchedZones.length > 0) {
                zoneNameEl.innerText = matchedZones.join(', ');
                warningEl.style.display = 'block';
            } else {
                warningEl.style.display = 'none';
            }

            // Update panel lokasi final
            tampilkanLocPanel(lat, lng, addr);

            document.getElementById('statusBox').className = 'status-box locked';
            document.getElementById('statusBox').innerHTML = '🔒 <strong>Lokasi Dikunci (Belum Dilaporkan)</strong>';
            document.getElementById('lockCard').style.display = 'block';

            // Perbarui teks deskripsi lokasi di lock card
            if (addr) {
                const namaRingkas = [addr.gedung, addr.jalan, addr.kelurahan, addr.kecamatan]
                    .filter(Boolean).join(', ');
                document.getElementById('lockedLocationName').innerText =
                    namaRingkas || 'Lokasi kejadian telah dikunci.';
            }

            prosesPencarianHidran(lat, lng, true, addr);
        }

        function lanjutKeCallCenter() {
            window.location.href = '/call-center';
        }

        function prosesPencarianHidran(lat, lng, locked, addr) {
            markerHidranLayer.clearLayers();
            garisLayer.clearLayers();
            if (markerKejadian) map.removeLayer(markerKejadian);

            const iconDipakai = locked ? iconKejadianLocked : iconKejadian;

            const matchedZones = dapatkanZonaPadatTerpilih(lat, lng);

            // Buat konten popup yang kaya info alamat
            let popupHtml = `<div style="font-family:'Inter',sans-serif;min-width:180px;">`;
            popupHtml += `<div style="font-weight:700;font-size:13px;color:${locked ? '#B91C1C' : '#1E293B'};margin-bottom:6px;">${locked ? '🔒 Titik Kebakaran Terkunci' : '📍 Titik Kejadian'}</div>`;
            if (addr) {
                if (addr.gedung)    popupHtml += `<div style="font-size:11.5px;color:#334155;">🏢 ${addr.gedung}</div>`;
                if (addr.jalan)     popupHtml += `<div style="font-size:11.5px;color:#334155;">🛣️ ${addr.jalan}</div>`;
                if (addr.kelurahan) popupHtml += `<div style="font-size:11.5px;color:#334155;">🏘️ ${addr.kelurahan}</div>`;
                if (addr.kecamatan) popupHtml += `<div style="font-size:11.5px;color:#334155;">📍 ${addr.kecamatan}</div>`;
            }
            if (matchedZones.length > 0) {
                popupHtml += `<div style="font-size:11px;color:#EF4444;font-weight:700;margin-top:6px;display:flex;align-items:center;gap:4px;border-top:1px dashed #EF4444;padding-top:4px;">⚠️ Area Padat: ${matchedZones.join(', ')}</div>`;
            }
            popupHtml += `<div style="font-size:10.5px;color:#64748B;margin-top:6px;border-top:1px solid #E2E8F0;padding-top:4px;">${lat.toFixed(5)}, ${lng.toFixed(5)}</div>`;
            popupHtml += `</div>`;

            markerKejadian = L.marker([lat, lng], { icon: iconDipakai }).addTo(map)
                .bindPopup(popupHtml, { maxWidth: 260 }).openPopup();

            fetch(`/api/hidran-terdekat?lat=${lat}&lng=${lng}`)
                .then(res => res.json())
                .then(data => {
                    tampilkanHasil(data, lat, lng);
                })
                .catch(err => {
                    document.getElementById('statusBox').innerText = '❌ Gagal mencari data hidran.';
                });
        }

        function tampilkanHasil(data, latAsal, lngAsal) {
            const hasilList = document.getElementById('hasilList');
            const btnReset = document.getElementById('btnReset');

            btnReset.style.display = 'block';
            hasilList.innerHTML = '';

            if (data.length === 0) {
                hasilList.innerHTML = '<div style="font-size:12.5px; color:var(--abu);">Belum ada hidran di sekitar lokasi.</div>';
                return;
            }

            // Simpan data global untuk fungsi rute manual
            window.currentHidranData = data;
            window.currentLatAsal = latAsal;
            window.currentLngAsal = lngAsal;

            data.forEach((h, index) => {
                const warna = warnaStatus[h.status] || '#52606D';
                const jarakTampil = h.jarak_meter >= 1000
                    ? (h.jarak_meter / 1000).toFixed(2) + ' km'
                    : h.jarak_meter + ' m';

                L.circleMarker([h.lat, h.lng], {
                    radius: 8, fillColor: warna, color: '#fff', weight: 2, opacity: 1, fillOpacity: 0.95
                }).addTo(markerHidranLayer)
                  .bindPopup(`<strong>#${index + 1} ${h.nama_hidran}</strong><br>Jarak: ${jarakTampil}`);

                // Default rute jalan hanya untuk hidran #1
                let extraUI = '';
                if (index === 0) {
                    extraUI = `<div id="route-info-0" style="margin-top:6px; font-size:11.5px; font-weight:600; color:var(--biru);">Sedang menghitung rute...</div>`;
                } else {
                    // Garis putus-putus untuk hidran lain
                    L.polyline([[latAsal, lngAsal], [h.lat, h.lng]], {
                        color: '#9CA3AF',
                        weight: 1.5,
                        dashArray: '5,5'
                    }).addTo(garisLayer);
                    extraUI = `<div id="route-info-${index}" style="margin-top:6px;"><button onclick="gambarRuteManual(${index})" style="padding:4px 8px; border:1px solid #CBD5E1; background:white; border-radius:4px; font-size:10px; font-weight:600; cursor:pointer;">🛣️ Rute Jalan Kesini</button></div>`;
                }

                hasilList.innerHTML += `
                    <div class="result-card ${index === 0 ? 'rank-1' : ''}" id="card-hidran-${index}">
                        <span class="result-rank">#${index + 1}</span>
                        <div class="result-name">${h.nama_hidran}</div>
                        <div class="result-meta" style="margin-top:2px;">
                            <span class="badge" style="background:${warna}; margin-right:6px;">${h.status}</span>
                            <span class="result-jarak">Garis Lurus: ${jarakTampil}</span>
                        </div>
                        ${extraUI}
                    </div>`;
            });

            const group = new L.featureGroup([markerKejadian, ...markerHidranLayer.getLayers()]);
            map.fitBounds(group.getBounds().pad(0.3));

            // Otomatis gambar rute ke hidran #1
            gambarRuteManual(0);
        }

        function gambarRuteManual(index) {
            const h = window.currentHidranData[index];

            // ── TITIK ASAL: Pos Damkar Sumedang (koordinat tetap) ──
            const latDamkar = -6.8485;
            const lngDamkar = 107.9290;

            // ── TITIK KEJADIAN: dari marker yang diklik ──
            const latKejadian = window.currentLatAsal;
            const lngKejadian = window.currentLngAsal;

            // Hapus rute OSRM sebelumnya jika ada
            if (routingControl) {
                map.removeControl(routingControl);
            }
            
            // Ubah UI tombol rute
            window.currentHidranData.forEach((_, i) => {
                const infoDiv = document.getElementById(`route-info-${i}`);
                if (!infoDiv) return;
                if (i === index) {
                    infoDiv.innerHTML = `<span style="font-size:11.5px; font-weight:600; color:var(--biru);">⏳ Menghitung rute...</span>`;
                } else {
                    infoDiv.innerHTML = `<button onclick="gambarRuteManual(${i})" style="padding:4px 8px; border:1px solid #CBD5E1; background:white; border-radius:4px; font-size:10px; font-weight:600; cursor:pointer; color:#475569;">🛣️ Rute Jalan Kesini</button>`;
                }
            });

            // Buat routing: Pos Damkar → Hidran (ambil air) → Titik Kejadian
            routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(latDamkar, lngDamkar),   // Asal: Pos Damkar
                    L.latLng(h.lat, h.lng),            // Singgah: Hidran (ambil air)
                    L.latLng(latKejadian, lngKejadian) // Tujuan: Titik Kejadian
                ],
                routeWhileDragging: false,
                addWaypoints: false,
                fitSelectedRoutes: true,
                showAlternatives: false,
                lineOptions: {
                    styles: [{color: '#C1272D', opacity: 0.9, weight: 4}]
                },
                createMarker: function() { return null; } // Jangan buat marker baru dari waypoint
            }).addTo(map);

            routingControl.on('routesfound', function(e) {
                const routes = e.routes;
                const summary = routes[0].summary;
                
                // Konversi waktu dan jarak
                const jarakKm = (summary.totalDistance / 1000).toFixed(2);
                const waktuMenit = Math.round(summary.totalTime / 60);
                
                document.getElementById(`route-info-${index}`).innerHTML = `
                    <div style="background:#EFF6FF; border:1px solid #BFDBFE; padding:6px 8px; border-radius:6px; color:#1E3A8A;">
                        <div style="font-size:11px; font-weight:700; margin-bottom:2px;">🛣️ Rute Jalan (OSRM)</div>
                        <div style="font-size:11.5px; display:flex; justify-content:space-between;">
                            <span>Jarak: <strong>${jarakKm} km</strong></span>
                            <span>Waktu: <strong>~${waktuMenit} mnt</strong></span>
                        </div>
                        <div style="font-size:10px; color:#3B82F6; margin-top:3px;">📍 Damkar → Hidran #${index+1} → Kejadian</div>
                    </div>
                `;
            });
            
            routingControl.on('routingerror', function() {
                document.getElementById(`route-info-${index}`).innerHTML = `<span style="font-size:11px; color:#DC2626; font-weight:600;">❌ Rute jalan tidak ditemukan</span>`;
            });
        }

        function perbaruiStatusKebakaran(newStatus) {
            if (!activeKebakaranId) return;

            fetch(`/api/kebakaran/${activeKebakaranId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: newStatus })
            })
            .then(res => res.json())
            .then(data => {
                updateStatusBadgeUI(newStatus);
                loadHistoryKebakaran();
            })
            .catch(err => {
                console.error('Gagal memperbarui status:', err);
                alert('Gagal memperbarui status kebakaran.');
            });
        }

        function updateStatusBadgeUI(status) {
            const badge = document.getElementById('lockedStatusBadge');
            badge.innerText = status;
            badge.className = 'status-badge';

            if (status === 'Sudah Tercegah') {
                badge.classList.add('badge-tercegah');
            } else if (status === 'Selesai Dipadamkan') {
                badge.classList.add('badge-selesai');
            } else {
                badge.classList.add('badge-penanganan');
            }
        }

        function resetPencarian() {
            isLocked = false;
            activeKebakaranId = null;
            pendingLat = null;
            pendingLng = null;
            pendingGeocodedAddress = null;

            markerHidranLayer.clearLayers();
            garisLayer.clearLayers();
            if (routingControl) {
                map.removeControl(routingControl);
                routingControl = null;
            }
            if (markerKejadian) { map.removeLayer(markerKejadian); markerKejadian = null; }

            document.getElementById('hasilList').innerHTML = '';
            document.getElementById('btnReset').style.display = 'none';
            document.getElementById('lockCard').style.display = 'none';
            document.getElementById('densityWarning').style.display = 'none';
            document.getElementById('locPanel').classList.remove('visible');
            document.getElementById('statusBox').className = 'status-box';
            document.getElementById('statusBox').innerHTML = '📍 Klik di peta untuk memilih lokasi kebakaran';
        }

        function switchSidebarTab(tab) {
            if (tab === 'pencarian') {
                document.getElementById('tabPencarian').style.display = 'block';
                document.getElementById('tabHistory').style.display = 'none';
                document.getElementById('tabPencarianBtn').classList.add('active');
                document.getElementById('tabHistoryBtn').classList.remove('active');
            } else {
                document.getElementById('tabPencarian').style.display = 'none';
                document.getElementById('tabHistory').style.display = 'block';
                document.getElementById('tabPencarianBtn').classList.remove('active');
                document.getElementById('tabHistoryBtn').classList.add('active');
                loadHistoryKebakaran();
            }
        }

        function loadHistoryKebakaran() {
            fetch('/api/kebakaran')
                .then(res => res.json())
                .then(data => {
                    const listEl = document.getElementById('historyList');
                    listEl.innerHTML = '';
                    if (data.length === 0) {
                        listEl.innerHTML = '<div style="font-size:12.5px; color:var(--abu);">Belum ada riwayat kebakaran.</div>';
                        return;
                    }
                    data.forEach(item => {
                        let badgeClass = 'badge-penanganan';
                        if (item.status === 'Sudah Tercegah') badgeClass = 'badge-tercegah';
                        if (item.status === 'Selesai Dipadamkan') badgeClass = 'badge-selesai';

                        const dateFormatted = new Date(item.created_at).toLocaleString('id-ID', {
                            dateStyle: 'medium', timeStyle: 'short'
                        });

                        listEl.innerHTML += `
                            <div class="history-card" onclick="focusHistoryOnMap(${item.lat}, ${item.lng}, '${item.nama_lokasi}', ${item.id}, '${item.status}')">
                                <div class="history-card-header">
                                    <span class="history-title">🔒 ${item.nama_lokasi}</span>
                                    <span class="status-badge ${badgeClass}">${item.status}</span>
                                </div>
                                <div class="history-time">📅 ${dateFormatted}</div>
                            </div>`;
                    });
                })
                .catch(err => console.error('Gagal memuat history kebakaran:', err));
        }

        function focusHistoryOnMap(lat, lng, nama, id, status) {
            switchSidebarTab('pencarian');
            isLocked = true;
            activeKebakaranId = id;

            document.getElementById('statusBox').className = 'status-box locked';
            document.getElementById('statusBox').innerHTML = '🔒 <strong>Lokasi Dikunci (History)</strong>';
            document.getElementById('lockCard').style.display = 'block';
            document.getElementById('lockedLocationName').innerText = nama;
            document.getElementById('statusSelect').value = status;
            updateStatusBadgeUI(status);

            // Check dense area
            const matchedZones = dapatkanZonaPadatTerpilih(lat, lng);
            const warningEl = document.getElementById('densityWarning');
            const zoneNameEl = document.getElementById('densityZoneName');
            if (matchedZones.length > 0) {
                zoneNameEl.innerText = matchedZones.join(', ');
                warningEl.style.display = 'block';
            } else {
                warningEl.style.display = 'none';
            }

            prosesPencarianHidran(lat, lng, true);
        }

        // ── PETUNJUK ARAH KE GOOGLE MAPS ─────────────────────────────────────
        // Rute: Pos Damkar → Titik Kejadian → Hidran Terdekat #1
        // Format: Google Maps Platform URL (api=1) — paling reliable & modern
        function bukaPetunjukArahGoogleMaps() {
            if (!markerKejadian) {
                alert('⚠️ Belum ada titik kejadian.\nKlik pada peta untuk menentukan lokasi kejadian terlebih dahulu.');
                return;
            }

            // ── TITIK AWAL: Pos Damkar Sumedang (koordinat tetap) ──
            var originLat = -6.8485;
            var originLng = 107.9290;

            // ── TITIK TUJUAN: dari marker Leaflet (WGS84 / EPSG:4326) ──
            var latlng = markerKejadian.getLatLng();
            var destLat = latlng.lat;
            var destLng = latlng.lng;

            var gmapsUrl;

            // Cek apakah ada data hidran untuk dijadikan waypoint (ambil air dulu)
            if (window.currentHidranData && window.currentHidranData.length > 0) {
                var h1 = window.currentHidranData[0];
                if (h1.lat && h1.lng) {
                    // Rute 3 titik: Damkar (origin) → Hidran #1 (waypoint, ambil air) → Kejadian (destination)
                    gmapsUrl = 'https://www.google.com/maps/dir/?api=1'
                        + '&origin=' + originLat + ',' + originLng
                        + '&waypoints=' + h1.lat + ',' + h1.lng
                        + '&destination=' + destLat + ',' + destLng
                        + '&travelmode=driving';
                }
            }

            // Jika tidak ada data hidran: rute 2 titik saja (Damkar → Kejadian)
            if (!gmapsUrl) {
                gmapsUrl = 'https://www.google.com/maps/dir/?api=1'
                    + '&origin=' + originLat + ',' + originLng
                    + '&destination=' + destLat + ',' + destLng
                    + '&travelmode=driving';
            }

            console.log('[Petunjuk Arah] URL:', gmapsUrl);

            // Buka Google Maps — pakai anchor tag agar tidak diblokir popup blocker
            var link = document.createElement('a');
            link.href = gmapsUrl;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    </script>
@include('_faq_modal')
</body>
</html>
