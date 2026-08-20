<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Data Hidran — SIGADAM Sumedang</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --merah: #C1272D;
            --merah-dark: #8F1D22;
            --abu-gelap: #1F2933;
            --abu: #52606D;
            --kuning: #F0A202;
            --hijau: #16A34A;
            --merah-status: #DC2626;
            --bg: #F4F6F9;
            --white: #FFFFFF;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--abu-gelap);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar — Light, Modern, Soft */
        .navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px) saturate(1.4);
            -webkit-backdrop-filter: blur(16px) saturate(1.4);
            color: #1E293B;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 1200;
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; }
        .navbar-brand .icon { font-size: 24px; }
        .navbar-brand .icon img { width: 36px; height: 36px; object-fit: contain; }
        .navbar-brand .text { line-height: 1.1; }
        .navbar-brand .title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 17px; letter-spacing: 0.5px; color: #1E293B; }
        .navbar-brand .subtitle { font-size: 11px; color: #64748B; }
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
            color: #1E293B;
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

        /* SECTION 1: MAP FULL WIDTH ATAS */
        .section-map {
            position: relative;
            width: 100%;
            height: 560px;
            background: #E5E7EB;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        #pickMap {
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        /* FLOATING FORM OVERLAY ON MAP (DRAGGABLE) */
        .form-floating-card {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 1000;
            width: 380px;
            max-width: calc(100% - 40px);
            max-height: calc(100% - 40px);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 12px 36px rgba(15, 23, 42, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.85);
            overflow-y: auto;
            transition: transform 0.25s ease, opacity 0.25s ease;
        }

        .form-floating-card.collapsed {
            transform: translateX(-420px);
            opacity: 0;
            pointer-events: none;
        }

        .form-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 2px solid #F3F4F6;
            cursor: grab;
            user-select: none;
        }
        .form-header:active {
            cursor: grabbing;
        }

        .form-header-title {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .drag-icon {
            font-size: 18px;
            color: #94A3B8;
            cursor: grab;
        }

        .form-header h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 15.5px;
            color: var(--merah);
            font-weight: 700;
        }

        .toggle-form-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 999;
            background: var(--merah);
            color: var(--white);
            border: none;
            padding: 10px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(193, 39, 45, 0.4);
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .toggle-form-btn:hover { background: var(--merah-dark); transform: translateY(-2px); }

        .hint-badge {
            background: #FEF3C7;
            color: #92400E;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .form-group-full { grid-column: span 2; }

        label {
            display: block;
            margin-top: 8px;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--abu-gelap);
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        input, select {
            width: 100%;
            padding: 9px 12px;
            margin-top: 4px;
            border: 1px solid #D9DEE3;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            background: var(--white);
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        input:focus, select:focus {
            outline: none;
            border-color: var(--merah);
            box-shadow: 0 0 0 3px rgba(193, 39, 45, 0.15);
        }
        input[readonly] {
            background: #F8FAFC;
            color: #64748B;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 16px;
        }

        button {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
        }
        .btn-save { background: var(--merah); color: var(--white); flex: 2; box-shadow: 0 4px 12px rgba(193, 39, 45, 0.3); }
        .btn-save:hover { background: var(--merah-dark); }
        .btn-cancel { background: #E4E7EB; color: var(--abu-gelap); flex: 1; }
        .btn-cancel:hover { background: #D2D6DB; }

        .map-legend-overlay {
            position: absolute;
            bottom: 24px;
            right: 24px;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            padding: 10px 16px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            font-size: 12px;
            font-weight: 600;
            display: flex;
            gap: 14px;
            align-items: center;
        }
        .legend-item { display: flex; align-items: center; gap: 6px; }
        .legend-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

        /* SECTION 2: DATA HIDRAN (BAWAH) */
        .section-table {
            max-width: 1320px;
            width: 100%;
            margin: 28px auto 40px;
            padding: 0 24px;
        }

        .table-card {
            background: var(--white);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
            border: 1px solid #E5E7EB;
        }

        .table-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
        }

        .table-header-row h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--abu-gelap);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-search-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .table-search-box input {
            width: 240px;
            padding: 8px 14px;
            margin: 0;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #F1F5F9;
        }
        th {
            background: #F8FAFC;
            color: #64748B;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
        }
        tr:hover td { background: #F8FAFC; }

        .btn-edit, .btn-delete {
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: transform 0.15s;
        }
        .btn-edit { background: #FEF3C7; color: #92400E; }
        .btn-edit:hover { background: #FDE68A; transform: translateY(-1px); }
        .btn-delete { background: #FEE2E2; color: #991B1B; margin-left: 6px; }
        .btn-delete:hover { background: #FECACA; transform: translateY(-1px); }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            color: var(--white);
        }

        footer {
            margin-top: auto;
            text-align: center;
            padding: 20px;
            color: var(--abu);
            font-size: 12.5px;
            border-top: 1px solid #E5E7EB;
            background: var(--white);
        }

        @media (max-width: 768px) {
            .section-map { height: 460px; }
            .form-floating-card { width: calc(100% - 32px); left: 16px; top: 16px; }
            .table-search-box input { width: 100%; }
        }

        /* PRINT STYLES */
        .btn-cetak {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            background: linear-gradient(135deg, #1D4ED8, #1E40AF);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(29, 78, 216, 0.3);
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
        }
        .btn-cetak:hover { background: linear-gradient(135deg, #1E40AF, #1e3a8a); transform: translateY(-1px); }

        @media print {
            body * { visibility: hidden; }
            #printArea, #printArea * { visibility: visible; }
            #printArea { position: absolute; inset: 0; padding: 20px; }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-brand">
            <span class="icon"><img src="/images/logo-sumedang.png" alt="Logo Sumedang" style="width:36px;height:36px;object-fit:contain;"></span>
            <div class="text">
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

    <!-- SECTION 1: PETA FULL WIDTH (ATAS) -->
    <div class="section-map" id="mapSection">
        <!-- Button toggle form if collapsed -->
        <button class="toggle-form-btn" id="openFormBtn" onclick="toggleFormCard(true)" style="display: none;">
            <span>➕</span> Form Data Hidran
        </button>

        <!-- Floating Form Box Overlay (DRAGGABLE) -->
        <div class="form-floating-card" id="formCard">
            <div class="form-header" id="formHeader" title="Tarik / Geser form ini ke mana saja">
                <div class="form-header-title">
                    <span class="drag-icon">⠿</span>
                    <h3 id="formTitle">📍 Tambah Hidran Baru</h3>
                </div>
                <button type="button" onclick="toggleFormCard(false)" style="background:none; border:none; font-size:16px; cursor:pointer; color:#94A3B8;">✕</button>
            </div>

            <div class="hint-badge">
                <span>📍 Klik di peta untuk isi lokasi</span>
                <span style="font-size: 11px; opacity: 0.8;">🖐️ Form bisa digeser</span>
            </div>

            <input type="hidden" id="hidranId">

            <div class="form-group-full">
                <label>Nama Hidran</label>
                <input type="text" id="nama_hidran" placeholder="Contoh: Hidran Alun-Alun">
            </div>

            <div class="form-group-full">
                <label>Nama Jalan/Alamat</label>
                <input type="text" id="alamat" placeholder="Contoh: Jl. Prabu Geusan Ulun No. 36">
            </div>

            <div class="form-grid">
                <div>
                    <label>Jenis Hidran</label>
                    <select id="jenis_hidran">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Hidran Kota">Hidran Kota</option>
                        <option value="Hidran Gedung">Hidran Gedung</option>
                    </select>
                </div>
                <div>
                    <label>Kondisi Hidran</label>
                    <select id="status">
                        <option value="Aktif">Aktif</option>
                        <option value="Rusak">Rusak</option>
                        <option value="Perbaikan">Perbaikan</option>
                    </select>
                </div>
            </div>

            <div class="form-grid">
                <div>
                    <label>Debit (L/mnt)</label>
                    <input type="number" id="debit_air" placeholder="Contoh: 500">
                </div>
                <div>
                    <label>Keterangan</label>
                    <input type="text" id="keterangan" placeholder="Contoh: Tekanan stabil">
                </div>
            </div>

            <div class="form-grid" style="background:#F8FAFC; padding:10px; border-radius:8px; margin-top:8px;">
                <div style="grid-column: span 2;">
                    <label style="margin-top:0; color:#64748B;">📍 Koordinat Lokasi</label>
                </div>
                <div>
                    <input type="text" id="lat" placeholder="Latitude" readonly style="margin-top:0">
                </div>
                <div>
                    <input type="text" id="lng" placeholder="Longitude" readonly style="margin-top:0">
                </div>
            </div>

            <div class="form-actions">
                <button class="btn-save" onclick="simpanHidran()">💾 Simpan Data</button>
                <button class="btn-cancel" onclick="resetForm()">Batal</button>
            </div>
        </div>

        <!-- Fullscreen Map Container -->
        <div id="pickMap"></div>

        <!-- Legend Overlay -->
        <div class="map-legend-overlay">
            <div class="legend-item"><span class="legend-dot" style="background:#16A34A"></span> Aktif</div>
            <div class="legend-item"><span class="legend-dot" style="background:#DC2626"></span> Rusak</div>
            <div class="legend-item"><span class="legend-dot" style="background:#F0A202"></span> Perbaikan</div>
        </div>
    </div>

    <!-- SECTION 2: DATA TABLE (BAWAH) -->
    <div class="section-table">
        <!-- LAPORAN AKTIF -->
        <div class="table-card" style="margin-bottom: 24px; border: 2px solid #FECACA; background: #FEF2F2;">
            <div class="table-header-row">
                <h3 style="color:#DC2626;">🚨 Daftar Proses (Belum Disimpan)</h3>
                <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                    <div class="table-search-box">
                        <input type="text" id="searchAktifInput" onkeyup="filterTabelKebakaran()" placeholder="🔍 Cari nama / lokasi..." style="background: white;">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead style="background: #C1272D; color: white;">
                        <tr>
                            <th style="color:white;">#</th>
                            <th style="color:white;">Nama Lokasi</th>
                            <th style="color:white;">Status Kejadian</th>
                            <th style="color:white;">Status Lock</th>
                            <th style="color:white;">Waktu Dicatat</th>
                            <th style="color:white;">Koordinat</th>
                            <th style="color:white;">Aksi Status</th>
                        </tr>
                    </thead>
                    <tbody id="tabelLaporanAktif"></tbody>
                </table>
            </div>
        </div>

        <!-- HISTORY SELESAI -->
        <div class="table-card" style="margin-bottom: 24px;">
            <div class="table-header-row">
                <h3>📜 History Laporan (Sudah Disimpan)</h3>
                <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                    <div class="table-search-box">
                        <input type="text" id="searchHistoryInput" onkeyup="filterTabelKebakaran()" placeholder="🔍 Cari nama / status...">
                    </div>
                    <button class="btn-cetak" id="btnCetakHistory" onclick="cetakHistory()">
                        🖨️ Cetak History Lengkap
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Lokasi</th>
                            <th>Status Kejadian</th>
                            <th>Status Lock</th>
                            <th>Waktu Dicatat</th>
                            <th>Koordinat</th>
                            <th>Aksi Status</th>
                        </tr>
                    </thead>
                    <tbody id="tabelHistorySelesai"></tbody>
                </table>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header-row">
                <h3>📋 Daftar & Kelola Data Hidran</h3>
                <div class="table-search-box">
                    <input type="text" id="searchInput" onkeyup="filterTabel()" placeholder="🔍 Cari nama / status / debit...">
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Hidran</th>
                            <th>Status</th>
                            <th>Debit Air</th>
                            <th>Koordinat (Lat, Lng)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tabelHidran"></tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>
        SIGADAM © 2026 — Sistem Informasi Geografis Hidran Dinas Pemadam Kebakaran Kab. Sumedang
    </footer>

    <!-- MODAL LAPORAN LENGKAP -->
    <div id="laporanModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.7); backdrop-filter:blur(4px); z-index:9999; align-items:center; justify-content:center; opacity:0; transition:opacity 0.25s;">
        <div style="background:white; width:850px; max-width:95vw; max-height:90vh; border-radius:16px; display:flex; flex-direction:column; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
            <div style="padding:16px 24px; border-bottom:1px solid #E5E7EB; display:flex; justify-content:space-between; align-items:center;">
                <h3 style="margin:0; font-family:'Poppins',sans-serif; color:var(--merah); display:flex; align-items:center; gap:8px;">
                    📝 <span>Form Laporan Insiden Kebakaran</span>
                </h3>
                <button onclick="closeLaporanModal()" style="background:none; border:none; font-size:22px; cursor:pointer; color:#9CA3AF; padding:4px;">✕</button>
            </div>
            <div style="padding:24px; overflow-y:auto; flex:1;">
                <form id="laporanForm" onsubmit="submitLaporan(event)">
                    <input type="hidden" id="lap_id">
                    
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                        <div>
                            <label style="margin-top:0;">ID Kejadian / No. Laporan</label>
                            <input type="text" id="lap_no_laporan" placeholder="Contoh: LAP/2026/08/001">
                        </div>
                        <div>
                            <label style="margin-top:0;">Tanggal & Waktu Kejadian (Otomatis)</label>
                            <input type="datetime-local" id="lap_waktu_kejadian" readonly style="background: #F1F5F9; color: #64748B; cursor: not-allowed;">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                        <div>
                            <label style="margin-top:0;">Kecamatan / Desa</label>
                            <input type="text" id="lap_kecamatan_desa" placeholder="Contoh: Kec. Sumedang Utara">
                        </div>
                        <div>
                            <label style="margin-top:0;">Jenis Objek Terbakar (Dari Call Center)</label>
                            <input type="text" id="lap_jenis_objek" readonly style="background: #F1F5F9; color: #64748B; cursor: not-allowed;" placeholder="Otomatis dari Call Center">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px; margin-bottom:20px;">
                        <div>
                            <label style="margin-top:0;">Tingkat Keparahan</label>
                            <select id="lap_skala_keparahan">
                                <option value="">-- Pilih --</option>
                                <option value="Kecil">Kecil</option>
                                <option value="Menengah">Menengah</option>
                                <option value="Besar">Besar</option>
                            </select>
                        </div>
                        <div>
                            <label style="margin-top:0;">Waktu Respon (menit)</label>
                            <input type="number" id="lap_waktu_respon" placeholder="Contoh: 12">
                        </div>
                        <div>
                            <label style="margin-top:0;">Nama Pelapor (Dari Call Center)</label>
                            <input type="text" id="lap_nama_pelapor" readonly style="background: #F1F5F9; color: #64748B; cursor: not-allowed;" placeholder="Otomatis dari Call Center">
                        </div>
                    </div>

                    <div style="background:#F8FAFC; padding:16px; border-radius:10px; border:1px solid #E2E8F0; margin-bottom:20px;">
                        <h4 style="margin:0 0 12px 0; font-size:13px; color:#475569;">💧 Data Operasional & Penanganan</h4>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:12px;">
                            <div>
                                <label style="margin-top:0;">Hidran Terdekat Digunakan</label>
                                <input type="text" id="lap_hidran_terdekat_digunakan" placeholder="Contoh: Hidran Alun-Alun">
                            </div>
                            <div>
                                <label style="margin-top:0;">Jarak ke Hidran (meter)</label>
                                <input type="number" step="0.1" id="lap_jarak_hidran" placeholder="Contoh: 150">
                            </div>
                        </div>
                        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:16px;">
                            <div>
                                <label style="margin-top:0;">Ketersediaan Air</label>
                                <select id="lap_ketersediaan_air">
                                    <option value="">-- Pilih --</option>
                                    <option value="Cukup">Cukup</option>
                                    <option value="Kurang">Kurang</option>
                                    <option value="Kering">Kering</option>
                                </select>
                            </div>
                            <div>
                                <label style="margin-top:0;">Jml. Unit/Armada</label>
                                <input type="number" id="lap_jumlah_unit" placeholder="Contoh: 3">
                            </div>
                            <div>
                                <label style="margin-top:0;">Regu/Petugas PJ</label>
                                <input type="text" id="lap_regu_petugas" placeholder="Contoh: Regu A">
                            </div>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:2fr 1fr; gap:16px; margin-bottom:16px;">
                        <div>
                            <label style="margin-top:0;">Catatan / Keterangan</label>
                            <textarea id="lap_catatan" rows="4" style="width:100%; padding:10px; border:1px solid #D9DEE3; border-radius:8px; font-family:'Inter',sans-serif; font-size:13px;"></textarea>
                        </div>
                        <div>
                            <label style="margin-top:0;">Foto Dokumentasi</label>
                            <input type="file" id="lap_foto_dokumentasi" accept="image/*" onchange="previewFoto(event)" style="padding:6px; background:white; font-size:11px;">
                            <div id="lap_foto_preview_container" style="margin-top:8px; text-align:center;">
                                <img id="lap_foto_preview" style="max-width:100%; max-height:90px; border-radius:6px; border:1px solid #CBD5E1; display:none;">
                                <a id="lap_foto_link" href="#" target="_blank" style="display:none; font-size:11px; margin-top:4px; color:var(--merah); font-weight:600;">Lihat Foto Tersimpan</a>
                            </div>
                        </div>
                    </div>

                    <div style="display:flex; justify-content:flex-end; gap:10px; padding-top:16px; border-top:1px solid #E5E7EB;">
                        <button type="button" class="btn-cancel" onclick="closeLaporanModal()" style="padding:10px 20px;">Batal</button>
                        <button type="submit" class="btn-save" id="btnSubmitLaporan" style="padding:10px 24px; flex:none;">💾 Simpan Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- PRINT AREA (HIDDEN, DIPAKAI SAAT PRINT) -->
    <div id="printArea" style="display:none;"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const API_URL = '/api/hidran';
        const warnaStatus = { Aktif: '#16A34A', Rusak: '#DC2626', Perbaikan: '#F0A202' };
        let dataHidranGlobal = [];
        let allMarkersMap = L.layerGroup();

        // Inisialisasi Peta Full Width
        const pickMap = L.map('pickMap', { zoomControl: false }).setView([-6.8404, 107.9227], 13);
        L.control.zoom({ position: 'topright' }).addTo(pickMap);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(pickMap);

        allMarkersMap.addTo(pickMap);

        let pickerMarker = null;

        // Mencegah interaksi peta saat pengguna mengklik/menggeser form card
        const formCardEl = document.getElementById('formCard');
        L.DomEvent.disableClickPropagation(formCardEl);
        L.DomEvent.disableScrollPropagation(formCardEl);

        // FITUR DRAGGABLE FORM CARD (Dapat Digeser)
        const formHeaderEl = document.getElementById('formHeader');
        let isDragging = false;
        let startX = 0, startY = 0;
        let initialLeft = 0, initialTop = 0;

        formHeaderEl.addEventListener('mousedown', initDrag);
        formHeaderEl.addEventListener('touchstart', initDrag, { passive: false });

        function initDrag(e) {
            if (e.target.tagName === 'BUTTON' || e.target.closest('button')) return;

            isDragging = true;
            formHeaderEl.style.cursor = 'grabbing';

            const event = e.touches ? e.touches[0] : e;
            startX = event.clientX;
            startY = event.clientY;

            const rect = formCardEl.getBoundingClientRect();
            const parentRect = document.getElementById('mapSection').getBoundingClientRect();

            initialLeft = rect.left - parentRect.left;
            initialTop = rect.top - parentRect.top;

            document.addEventListener('mousemove', doDrag);
            document.addEventListener('touchmove', doDrag, { passive: false });
            document.addEventListener('mouseup', stopDrag);
            document.addEventListener('touchend', stopDrag);
        }

        function doDrag(e) {
            if (!isDragging) return;
            if (e.cancelable) e.preventDefault();

            const event = e.touches ? e.touches[0] : e;
            const deltaX = event.clientX - startX;
            const deltaY = event.clientY - startY;

            const parentRect = document.getElementById('mapSection').getBoundingClientRect();
            const cardWidth = formCardEl.offsetWidth;
            const cardHeight = formCardEl.offsetHeight;

            let newLeft = initialLeft + deltaX;
            let newTop = initialTop + deltaY;

            // Batasi agar card tidak keluar dari area peta
            const maxLeft = parentRect.width - cardWidth;
            const maxTop = parentRect.height - cardHeight;

            newLeft = Math.max(0, Math.min(newLeft, maxLeft));
            newTop = Math.max(0, Math.min(newTop, maxTop));

            formCardEl.style.left = newLeft + 'px';
            formCardEl.style.top = newTop + 'px';
        }

        function stopDrag() {
            isDragging = false;
            formHeaderEl.style.cursor = 'grab';
            document.removeEventListener('mousemove', doDrag);
            document.removeEventListener('touchmove', doDrag);
            document.removeEventListener('mouseup', stopDrag);
            document.removeEventListener('touchend', stopDrag);
        }

        // Event klik di peta untuk pilih lokasi
        pickMap.on('click', function (e) {
            document.getElementById('lat').value = e.latlng.lat.toFixed(6);
            document.getElementById('lng').value = e.latlng.lng.toFixed(6);

            if (pickerMarker) pickMap.removeLayer(pickerMarker);

            const pinIcon = L.divIcon({
                html: '<div style="background:#C1272D;width:24px;height:24px;border-radius:50%;border:3px solid white;box-shadow:0 0 10px rgba(193,39,45,0.8);"></div>',
                className: '',
                iconSize: [24, 24],
                iconAnchor: [12, 12]
            });

            pickerMarker = L.marker(e.latlng, { icon: pinIcon }).addTo(pickMap);
            toggleFormCard(true);
        });

        function toggleFormCard(show) {
            const card = document.getElementById('formCard');
            const btn = document.getElementById('openFormBtn');
            if (show) {
                card.classList.remove('collapsed');
                btn.style.display = 'none';
            } else {
                card.classList.add('collapsed');
                btn.style.display = 'flex';
            }
        }

        function renderMapMarkers(data) {
            allMarkersMap.clearLayers();
            data.forEach(h => {
                const lat = parseFloat(h.lat);
                const lng = parseFloat(h.lng);
                if (isNaN(lat) || isNaN(lng)) return;

                const warna = warnaStatus[h.status] || '#52606D';
                const circle = L.circleMarker([lat, lng], {
                    radius: 8,
                    fillColor: warna,
                    color: '#fff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.95
                }).bindPopup(`
                    <div style="font-family:'Inter',sans-serif;">
                        <strong style="font-size:13px;">${h.nama_hidran}</strong><br>
                        <span class="badge" style="background:${warna};margin-top:4px;">${h.status}</span>
                        <div style="font-size:12px;margin-top:4px;">Debit: ${h.debit_air ?? '-'} L/menit</div>
                    </div>
                `);
                allMarkersMap.addLayer(circle);
            });
        }

        let dataKebakaranGlobal = [];

        function muatData() {
            fetch(API_URL)
                .then(res => res.json())
                .then(data => {
                    dataHidranGlobal = data;
                    renderMapMarkers(data);
                    renderTabel(data);
                })
                .catch(err => console.error('Gagal memuat data hidran:', err));

            muatDataKebakaran();
        }

        function muatDataKebakaran() {
            fetch('/api/kebakaran', { cache: 'no-store' })
                .then(res => res.json())
                .then(data => {
                    dataKebakaranGlobal = data;
                    renderTabelKebakaran(data);
                })
                .catch(err => console.error('Gagal memuat history kebakaran:', err));
        }

        function renderTabelKebakaran(data) {
            const tbodyAktif = document.getElementById('tabelLaporanAktif');
            const tbodyHistory = document.getElementById('tabelHistorySelesai');
            tbodyAktif.innerHTML = '';
            tbodyHistory.innerHTML = '';

            const dataAktif = data.filter(k => !k.is_history);
            const dataHistory = data.filter(k => k.is_history);

            if (dataAktif.length === 0) {
                tbodyAktif.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#94A3B8;padding:24px;">Tidak ada laporan insiden aktif saat ini.</td></tr>';
            } else {
                renderRows(dataAktif, tbodyAktif);
            }

            if (dataHistory.length === 0) {
                tbodyHistory.innerHTML = '<tr><td colspan="7" style="text-align:center;color:#94A3B8;padding:24px;">Belum ada history kebakaran yang selesai diproses.</td></tr>';
            } else {
                renderRows(dataHistory, tbodyHistory);
            }
        }

        function renderRows(data, tbody) {
            data.forEach((k, index) => {
                let badgeWarna = '#DC2626';
                if (k.status === 'Sudah Dicegah') badgeWarna = '#16A34A';
                if (k.status === 'Sudah Dipadamkan') badgeWarna = '#2563EB';

                const dateFormatted = new Date(k.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
                const ccBadge = k.dari_callcenter ? '<span style="display:inline-block;background:#7C3AED;color:white;padding:2px 7px;border-radius:999px;font-size:10px;font-weight:700;margin-right:5px;">📞 CC</span>' : '';
                const pelaporInfo = k.nama_pelapor ? `<br><span style="font-size:11px;color:#64748B;">👤 ${k.nama_pelapor}${k.no_hp_pelapor ? ' — ' + k.no_hp_pelapor : ''}</span>` : '';

                const cetakBtnHtml = k.is_history ? `<button onclick='cetakLaporan(${JSON.stringify(k).replace(/'/g, "&#39;")})' style="border:none; padding:4px 8px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600; background:#FEF2F2; color:#DC2626; margin-left:4px; transition:0.2s;">🖨️ Cetak</button>` : '';

                tbody.innerHTML += `
                    <tr>
                        <td style="font-weight:600;color:#94A3B8;">${index + 1}</td>
                        <td style="font-weight:600;">🔒 ${ccBadge}${k.nama_lokasi}${pelaporInfo}</td>
                        <td><span class="badge" style="background:${badgeWarna}">${k.status}</span></td>
                        <td><span style="font-size:11px;font-weight:700;color:${k.is_locked ? '#DC2626' : '#64748B'}">${k.is_locked ? '🔒 TERKUNCI' : '🔓 DIBUKA'}</span></td>
                        <td style="font-size:12px;color:#64748B;">${dateFormatted}</td>
                        <td style="font-family:monospace;font-size:12px;color:#64748B;">${parseFloat(k.lat).toFixed(5)}, ${parseFloat(k.lng).toFixed(5)}</td>
                        <td>
                            <select onchange="updateStatusKebakaranDirect(${k.id}, this.value)" style="padding:4px 8px;font-size:12px;border-radius:6px;width:auto;display:inline-block;">
                                <option value="Dalam Proses" ${k.status === 'Dalam Proses' ? 'selected' : ''}>🚨 Dalam Proses</option>
                                <option value="Sudah Dicegah" ${k.status === 'Sudah Dicegah' ? 'selected' : ''}>🛡️ Sudah Dicegah</option>
                                <option value="Sudah Dipadamkan" ${k.status === 'Sudah Dipadamkan' ? 'selected' : ''}>✅ Sudah Dipadamkan</option>
                            </select>
                            <button onclick='openLaporanModal(${JSON.stringify(k).replace(/'/g, "&#39;")})' style="border:none; padding:4px 8px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600; background:#E0F2FE; color:#0369A1; margin-left:4px; transition:0.2s;">📝 Laporan</button>
                            ${cetakBtnHtml}
                            <button class="btn-delete" onclick="hapusKebakaran(${k.id})" style="margin-left:4px;">🗑️</button>
                        </td>
                    </tr>`;
            });
        }

        function filterTabelKebakaran() {
            const inputAktif = document.getElementById('searchAktifInput').value.toLowerCase();
            const inputHistory = document.getElementById('searchHistoryInput').value.toLowerCase();

            const dataAktif = dataKebakaranGlobal.filter(k => 
                !k.is_history && 
                ((k.nama_lokasi && k.nama_lokasi.toLowerCase().includes(inputAktif)) || 
                 (k.status && k.status.toLowerCase().includes(inputAktif)))
            );
            const dataHistory = dataKebakaranGlobal.filter(k => 
                k.is_history && 
                ((k.nama_lokasi && k.nama_lokasi.toLowerCase().includes(inputHistory)) || 
                 (k.status && k.status.toLowerCase().includes(inputHistory)))
            );

            const tbodyAktif = document.getElementById('tabelLaporanAktif');
            const tbodyHistory = document.getElementById('tabelHistorySelesai');
            tbodyAktif.innerHTML = '';
            tbodyHistory.innerHTML = '';

            if (dataAktif.length === 0) tbodyAktif.innerHTML = '<tr><td colspan="7" style="text-align:center;">Tidak ada laporan aktif yang cocok.</td></tr>';
            else renderRows(dataAktif, tbodyAktif);

            if (dataHistory.length === 0) tbodyHistory.innerHTML = '<tr><td colspan="7" style="text-align:center;">Tidak ada history kebakaran yang cocok.</td></tr>';
            else renderRows(dataHistory, tbodyHistory);
        }

        function updateStatusKebakaranDirect(id, status) {
            fetch(`/api/kebakaran/${id}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: status })
            })
            .then(res => res.json())
            .then(() => muatDataKebakaran())
            .catch(err => alert('Gagal memperbarui status: ' + err));
        }

        function hapusKebakaran(id) {
            if (!confirm('Yakin ingin menghapus riwayat lokasi kebakaran ini?')) return;
            fetch(`/api/kebakaran/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(() => muatDataKebakaran());
        }

        function renderTabel(data) {
            const tbody = document.getElementById('tabelHidran');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#94A3B8;padding:24px;">Belum ada data hidran.</td></tr>';
                return;
            }

            data.forEach((h, index) => {
                const warna = warnaStatus[h.status] || '#52606D';
                tbody.innerHTML += `
                    <tr>
                        <td style="font-weight:600;color:#94A3B8;">${index + 1}</td>
                        <td style="font-weight:600;">${h.nama_hidran}</td>
                        <td><span class="badge" style="background:${warna}">${h.status}</span></td>
                        <td>${h.debit_air ? h.debit_air + ' L/menit' : '-'}</td>
                        <td style="font-family:monospace;font-size:12px;color:#64748B;">${h.lat}, ${h.lng}</td>
                        <td>
                            <button class="btn-edit" onclick='editHidran(${JSON.stringify(h)})'>✏️ Edit</button>
                            <button class="btn-delete" onclick="hapusHidran(${h.id})">🗑️ Hapus</button>
                        </td>
                    </tr>`;
            });
        }

        function filterTabel() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const filtered = dataHidranGlobal.filter(h =>
                (h.nama_hidran && h.nama_hidran.toLowerCase().includes(query)) ||
                (h.status && h.status.toLowerCase().includes(query)) ||
                (h.debit_air && h.debit_air.toString().includes(query))
            );
            renderTabel(filtered);
        }

        function simpanHidran() {
            const id = document.getElementById('hidranId').value;
            const payload = {
                nama_hidran: document.getElementById('nama_hidran').value,
                alamat: document.getElementById('alamat').value,
                jenis_hidran: document.getElementById('jenis_hidran').value,
                status: document.getElementById('status').value,
                debit_air: document.getElementById('debit_air').value,
                keterangan: document.getElementById('keterangan').value,
                lat: document.getElementById('lat').value,
                lng: document.getElementById('lng').value,
            };

            if (!payload.nama_hidran || !payload.lat || !payload.lng) {
                alert('Nama, latitude, dan longitude wajib diisi. Klik di peta untuk menentukan lokasi.');
                return;
            }

            const url = id ? `${API_URL}/${id}` : API_URL;
            const method = id ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(() => {
                resetForm();
                muatData();
            })
            .catch(err => alert('Gagal menyimpan data: ' + err));
        }

        function editHidran(h) {
            document.getElementById('formTitle').innerText = '✏️ Edit Data Hidran';
            document.getElementById('hidranId').value = h.id;
            document.getElementById('nama_hidran').value = h.nama_hidran;
            document.getElementById('alamat').value = h.alamat ?? '';
            document.getElementById('jenis_hidran').value = h.jenis_hidran ?? '';
            document.getElementById('status').value = h.status;
            document.getElementById('debit_air').value = h.debit_air ?? '';
            document.getElementById('keterangan').value = h.keterangan ?? '';
            document.getElementById('lat').value = h.lat;
            document.getElementById('lng').value = h.lng;

            if (pickerMarker) pickMap.removeLayer(pickerMarker);
            pickerMarker = L.marker([h.lat, h.lng]).addTo(pickMap);
            pickMap.setView([h.lat, h.lng], 16);
            toggleFormCard(true);

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function hapusHidran(id) {
            if (!confirm('Yakin ingin menghapus data hidran ini?')) return;
            fetch(`${API_URL}/${id}`, { method: 'DELETE' }).then(() => muatData());
        }

        function resetForm() {
            document.getElementById('formTitle').innerText = '📍 Tambah Hidran Baru';
            document.getElementById('hidranId').value = '';
            document.getElementById('nama_hidran').value = '';
            document.getElementById('alamat').value = '';
            document.getElementById('jenis_hidran').value = '';
            document.getElementById('status').value = 'Aktif';
            document.getElementById('debit_air').value = '';
            document.getElementById('keterangan').value = '';
            document.getElementById('lat').value = '';
            document.getElementById('lng').value = '';
            if (pickerMarker) { pickMap.removeLayer(pickerMarker); pickerMarker = null; }
        }

        muatData();

        // ─── FUNGSI CETAK HISTORY KEBAKARAN ───────────────────────────────
        function cetakHistory() {
            const dataHistory = dataKebakaranGlobal.filter(k => k.is_history);
            if (dataHistory.length === 0) {
                alert('Belum ada data history kebakaran (yang sudah selesai/tercegah) untuk dicetak.');
                return;
            }

            const tanggalCetak = new Date().toLocaleString('id-ID', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
                hour: '2-digit', minute: '2-digit'
            });

            const totalData = dataHistory.length;
            const totalTercegah = dataHistory.filter(k => k.status === 'Sudah Dicegah').length;
            const totalSelesai = dataHistory.filter(k => k.status === 'Sudah Dipadamkan').length;

            let barisTabel = '';
            dataHistory.forEach((k, idx) => {
                let statusWarna = '#DC2626';
                if (k.status === 'Sudah Dicegah') statusWarna = '#16A34A';
                if (k.status === 'Sudah Dipadamkan') statusWarna = '#2563EB';

                const waktu = new Date(k.created_at).toLocaleString('id-ID', {
                    dateStyle: 'medium', timeStyle: 'short'
                });

                barisTabel += `
                <div style="border: 1px solid #CBD5E1; border-radius: 8px; padding: 12px; margin-bottom: 12px; background: #fff; page-break-inside: avoid;">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #F1F5F9; padding-bottom: 8px; margin-bottom: 8px;">
                        <div>
                            <span style="font-size:14px; font-weight:700; color:#1E293B;">${k.no_laporan ? k.no_laporan : 'Insiden #' + (idx+1)}</span>
                            <span style="color:#64748B; font-size:11px; margin-left:8px;">${k.nama_lokasi}</span>
                        </div>
                        <div>
                            <span style="background:${statusWarna};color:white;padding:3px 10px;border-radius:999px;font-size:10px;font-weight:700;">${k.status}</span>
                            <span style="color:#64748B; font-size:10px; margin-left:6px;">${waktu}</span>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; font-size: 11px;">
                        <div>
                            <strong>Kecamatan:</strong> ${k.kecamatan_desa || '-'}<br>
                            <strong>Objek:</strong> ${k.jenis_objek || '-'}<br>
                            <strong>Keparahan:</strong> ${k.skala_keparahan || '-'}
                        </div>
                        <div>
                            <strong>Waktu Respon:</strong> ${k.waktu_respon ? k.waktu_respon + ' mnt' : '-'}<br>
                            <strong>Jml. Unit:</strong> ${k.jumlah_unit || '-'}<br>
                            <strong>Regu:</strong> ${k.regu_petugas || '-'}
                        </div>
                        <div>
                            <strong>Hidran Terdekat:</strong> ${k.hidran_terdekat_digunakan || '-'}<br>
                            <strong>Jarak / Air:</strong> ${k.jarak_hidran ? k.jarak_hidran + 'm' : '-'} / ${k.ketersediaan_air || '-'}<br>
                            <strong>Sumber Lap:</strong> ${k.sumber_laporan || '-'}
                        </div>
                    </div>
                    ${k.catatan ? `<div style="margin-top:8px; padding-top:8px; border-top:1px dashed #E2E8F0; font-size:10.5px; color:#475569;"><strong>Catatan:</strong> ${k.catatan}</div>` : ''}
                </div>`;
            });

            const htmlLaporan = `<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan History Kebakaran — SIGADAM Sumedang</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        @page { size: A4 portrait; margin: 1.5cm; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; color: #1F2933; background: white; font-size: 12px; }

        .kop {
            display: flex; align-items: center; gap: 18px;
            border-bottom: 3px solid #C1272D;
            padding-bottom: 14px; margin-bottom: 18px;
        }
        .kop-logo {
            width: 64px; height: 64px; border-radius: 14px;
            background: linear-gradient(135deg, #C1272D, #8F1D22);
            display: flex; align-items: center; justify-content: center;
            font-size: 30px; flex-shrink: 0;
        }
        .kop-text { flex: 1; }
        .kop-instansi { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 16px; color: #C1272D; }
        .kop-sub { font-size: 11.5px; color: #52606D; margin-top: 2px; }
        .kop-alamat { font-size: 10.5px; color: #9CA3AF; margin-top: 3px; }

        .judul-laporan {
            text-align: center; margin-bottom: 16px; padding: 12px;
            background: linear-gradient(135deg, #FEF2F2, #FFF5F5);
            border: 1px solid #FECACA; border-radius: 8px;
        }
        .judul-laporan h2 {
            font-family: 'Poppins', sans-serif; font-size: 15px; color: #C1272D; font-weight: 700;
        }
        .judul-laporan p { font-size: 11px; color: #64748B; margin-top: 4px; }

        .ringkasan {
            display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap;
        }
        .stat-box {
            flex: 1; min-width: 120px; padding: 10px 14px; border-radius: 8px;
            text-align: center; border: 1px solid #E5E7EB;
        }
        .stat-box .angka { font-family: 'Poppins', sans-serif; font-size: 22px; font-weight: 700; }
        .stat-box .label { font-size: 10px; color: #64748B; margin-top: 2px; font-weight: 600; }
        .stat-total { background: #F8FAFC; border-color: #CBD5E1; }
        .stat-total .angka { color: #1F2933; }
        .stat-penanganan { background: #FEF2F2; border-color: #FECACA; }
        .stat-penanganan .angka { color: #DC2626; }
        .stat-tercegah { background: #F0FDF4; border-color: #BBF7D0; }
        .stat-tercegah .angka { color: #16A34A; }
        .stat-selesai { background: #EFF6FF; border-color: #BFDBFE; }
        .stat-selesai .angka { color: #2563EB; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        thead { background: #C1272D; color: white; }
        th { padding: 9px 10px; text-align: left; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
        td { padding: 8px 10px; border-bottom: 1px solid #F1F5F9; vertical-align: middle; }
        tr:nth-child(even) td { background: #F8FAFC; }
        tr:hover td { background: #FEF2F2; }

        .footer-cetak {
            border-top: 2px solid #E5E7EB; padding-top: 14px; margin-top: 20px;
            display: flex; justify-content: space-between; align-items: flex-end;
        }
        .footer-cetak .ttd-area { text-align: center; min-width: 180px; }
        .footer-cetak .ttd-area .ttd-label { font-size: 11px; margin-bottom: 60px; }
        .footer-cetak .ttd-area .ttd-name { font-weight: 700; font-size: 12px; border-top: 1px solid #374151; padding-top: 4px; }
        .footer-cetak .info-cetak { font-size: 10px; color: #9CA3AF; }

        @media print {
            body { margin: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div style="padding: 24px 28px; max-width: 960px; margin: auto;">

        <!-- KOP SURAT -->
        <div class="kop">
            <div class="kop-logo"><img src="/images/logo-sumedang.png" alt="Logo Sumedang" style="width:100%;height:100%;object-fit:contain;"></div>
            <div class="kop-text">
                <div class="kop-instansi">DINAS PEMADAM KEBAKARAN DAN PENYELAMATAN</div>
                <div class="kop-sub">KABUPATEN SUMEDANG</div>
                <div class="kop-alamat">Jl. Ibrahim Adjie No.1, Sumedang, Jawa Barat — SIGADAM (Sistem Informasi Geografis Hidran) © 2026</div>
            </div>
        </div>

        <!-- JUDUL LAPORAN -->
        <div class="judul-laporan">
            <h2>📜 LAPORAN HISTORY LOKASI KEBAKARAN</h2>
            <p>Dicetak pada: ${tanggalCetak}</p>
        </div>

        <!-- RINGKASAN STATISTIK -->
        <div class="ringkasan">
            <div class="stat-box stat-total">
                <div class="angka">${totalData}</div>
                <div class="label">Total History Selesai</div>
            </div>
            <div class="stat-box stat-tercegah">
                <div class="angka">${totalTercegah}</div>
                <div class="label">Sudah Tercegah</div>
            </div>
            <div class="stat-box stat-selesai">
                <div class="angka">${totalSelesai}</div>
                <div class="label">Selesai Dipadamkan</div>
            </div>
        </div>

        <!-- TABEL DATA -->
        <div style="margin-top:20px;">
            <h3 style="font-family:'Poppins',sans-serif; font-size:14px; margin-bottom:12px; color:#1F2933;">Rincian Data Insiden Kebakaran</h3>
            ${barisTabel}
        </div>

        <!-- FOOTER & TANDA TANGAN -->
        <div class="footer-cetak">
            <div class="info-cetak">
                <div>Dokumen ini dicetak secara otomatis melalui SIGADAM</div>
                <div>Sistem Informasi Geografis Hidran — Damkar Kab. Sumedang</div>
                <div style="margin-top:4px; color:#CBD5E1;">Total data: ${totalData} kejadian kebakaran</div>
            </div>
            <div class="ttd-area">
                <div class="ttd-label">Petugas yang berwenang,</div>
                <div class="ttd-name">( ________________________________ )</div>
                <div style="font-size:10px;color:#9CA3AF;margin-top:2px;">NIP. ___________________________</div>
            </div>
        </div>

        <!-- TOMBOL CETAK (TIDAK TERCETAK) -->
        <div class="no-print" style="margin-top:20px; text-align:center;">
            <button onclick="window.print()" style="padding:10px 28px;background:#C1272D;color:white;border:none;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;margin-right:10px;">🖨️ Cetak / Simpan PDF</button>
            <button onclick="window.close()" style="padding:10px 20px;background:#E4E7EB;color:#374151;border:none;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">✕ Tutup</button>
        </div>
    </div>
</body>
</html>`;

            const jendela = window.open('', '_blank', 'width=1000,height=750,scrollbars=yes');
            jendela.document.write(htmlLaporan);
            jendela.document.close();

            // Auto trigger print setelah font dimuat
            jendela.onload = function () {
                jendela.focus();
            };
        }

        // ─── FUNGSI CETAK LAPORAN PER KEJADIAN ───────────────────────────────
        function cetakLaporan(k) {
            const tanggalCetak = new Date().toLocaleString('id-ID', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
                hour: '2-digit', minute: '2-digit'
            });
            
            const wKejadian = k.waktu_kejadian || k.created_at;
            let waktuKejadianFormatted = '-';
            if (wKejadian) {
                waktuKejadianFormatted = new Date(wKejadian).toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'short' }) + ' WIB';
            }

            let fotoHtml = '';
            if (k.foto_dokumentasi) {
                fotoHtml = `
                <div style="margin-top: 24px; text-align: center; page-break-inside: avoid;">
                    <h4 style="margin-bottom: 12px; color: #1F2933; font-family: 'Poppins', sans-serif;">Foto Dokumentasi Insiden</h4>
                    <img src="/storage/${k.foto_dokumentasi}" style="max-width: 100%; max-height: 350px; border-radius: 8px; border: 1px solid #CBD5E1; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                </div>`;
            }

            const htmlLaporan = `<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Insiden ${k.no_laporan || ''} — SIGADAM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        @page { size: A4 portrait; margin: 1.5cm; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; color: #1F2933; background: white; font-size: 13px; line-height: 1.6; }
        
        .kop { display: flex; align-items: center; gap: 18px; border-bottom: 3px solid #C1272D; padding-bottom: 14px; margin-bottom: 24px; }
        .kop-logo { width: 64px; height: 64px; border-radius: 14px; background: linear-gradient(135deg, #C1272D, #8F1D22); display: flex; align-items: center; justify-content: center; }
        .kop-text { flex: 1; }
        .kop-instansi { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 16px; color: #C1272D; }
        .kop-sub { font-size: 11.5px; color: #52606D; margin-top: 2px; }
        .kop-alamat { font-size: 10.5px; color: #9CA3AF; margin-top: 3px; }
        
        .judul-laporan { text-align: center; margin-bottom: 24px; padding: 14px; background: linear-gradient(135deg, #FEF2F2, #FFF5F5); border: 1px solid #FECACA; border-radius: 8px; }
        .judul-laporan h2 { font-family: 'Poppins', sans-serif; font-size: 16px; color: #C1272D; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
        .judul-laporan p { font-size: 12px; color: #64748B; font-weight: 500; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th, td { padding: 12px 16px; border: 1px solid #E2E8F0; vertical-align: top; }
        th { background: #F8FAFC; width: 35%; font-weight: 600; color: #475569; text-align: left; }
        td { font-weight: 500; color: #0F172A; }
        tr:nth-child(even) td { background: #F8FAFC; }
        
        .badge-status { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; color: white; }
        
        .footer-cetak { border-top: 2px solid #E5E7EB; padding-top: 16px; margin-top: 40px; display: flex; justify-content: space-between; align-items: flex-end; page-break-inside: avoid; }
        .footer-cetak .ttd-area { text-align: center; min-width: 220px; }
        .footer-cetak .ttd-area .ttd-label { font-size: 12px; margin-bottom: 75px; color: #475569; }
        .footer-cetak .ttd-area .ttd-name { font-weight: 700; font-size: 13px; border-top: 1px solid #1F2933; padding-top: 6px; }
        
        @media print { body { margin: 0; } .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div style="padding: 24px 28px; max-width: 960px; margin: auto;">
        <!-- KOP SURAT -->
        <div class="kop">
            <div class="kop-logo"><img src="/images/logo-sumedang.png" alt="Logo" style="width:100%;height:100%;object-fit:contain;"></div>
            <div class="kop-text">
                <div class="kop-instansi">DINAS PEMADAM KEBAKARAN DAN PENYELAMATAN</div>
                <div class="kop-sub">KABUPATEN SUMEDANG</div>
                <div class="kop-alamat">Jl. Ibrahim Adjie No.1, Sumedang, Jawa Barat — SIGADAM © 2026</div>
            </div>
        </div>

        <!-- JUDUL -->
        <div class="judul-laporan">
            <h2>Laporan Insiden Kebakaran</h2>
            <p>ID Kejadian / No. Laporan: <strong>${k.no_laporan || '-'}</strong></p>
        </div>
        
        <!-- DATA TABEL -->
        <table>
            <tr><th>Tanggal & Waktu Kejadian</th><td>${waktuKejadianFormatted}</td></tr>
            <tr><th>Nama / Lokasi Kejadian</th><td>${k.nama_lokasi || '-'}</td></tr>
            <tr><th>Kecamatan / Desa</th><td>${k.kecamatan_desa || '-'}</td></tr>
            <tr><th>Jenis Objek Terbakar</th><td>${k.jenis_objek || '-'}</td></tr>
            <tr><th>Koordinat Lokasi</th><td style="font-family: monospace;">${parseFloat(k.lat).toFixed(6)}, ${parseFloat(k.lng).toFixed(6)}</td></tr>
            <tr><th>Tingkat Keparahan</th><td>${k.skala_keparahan || '-'}</td></tr>
            <tr>
                <th>Status Kejadian</th>
                <td>
                    <span class="badge-status" style="background: ${k.status === 'Sudah Dipadamkan' ? '#2563EB' : (k.status === 'Sudah Dicegah' ? '#16A34A' : '#DC2626')}">
                        ${k.status || '-'}
                    </span>
                </td>
            </tr>
            <tr><th>Waktu Respon</th><td>${k.waktu_respon ? k.waktu_respon + ' Menit' : '-'}</td></tr>
            <tr><th>Hidran Terdekat Digunakan</th><td>${k.hidran_terdekat_digunakan || '-'}</td></tr>
            <tr><th>Jarak ke Hidran</th><td>${k.jarak_hidran ? k.jarak_hidran + ' Meter' : '-'}</td></tr>
            <tr><th>Ketersediaan Air</th><td>${k.ketersediaan_air || '-'}</td></tr>
            <tr><th>Jumlah Unit / Armada</th><td>${k.jumlah_unit || '-'}</td></tr>
            <tr><th>Regu / Petugas PJ</th><td>${k.regu_petugas || '-'}</td></tr>
            <tr><th>Nama Pelapor</th><td>${k.nama_pelapor || '-'} ${k.no_hp_pelapor ? '(' + k.no_hp_pelapor + ')' : ''}</td></tr>
            <tr><th>Catatan / Keterangan</th><td>${k.catatan ? k.catatan.replace(/\\n/g, '<br>') : '-'}</td></tr>
        </table>
        
        <!-- FOTO -->
        ${fotoHtml}

        <!-- FOOTER TTD -->
        <div class="footer-cetak">
            <div style="font-size: 11px; color: #9CA3AF; max-width: 250px;">
                Dokumen ini dicetak secara otomatis melalui SIGADAM pada:<br>
                <strong>${tanggalCetak}</strong>
            </div>
            <div class="ttd-area">
                <div class="ttd-label">Petugas Penanggung Jawab,</div>
                <div class="ttd-name">( ________________________________ )</div>
                <div style="font-size:10px; color:#9CA3AF; margin-top:4px;">NIP. ___________________________</div>
            </div>
        </div>

        <!-- TOMBOL PRINT -->
        <div class="no-print" style="margin-top:30px; text-align:center;">
            <button onclick="window.print()" style="padding:10px 28px; background:#C1272D; color:white; border:none; border-radius:8px; font-size:14px; font-weight:700; cursor:pointer; margin-right:12px; box-shadow: 0 4px 6px rgba(193,39,45,0.2);">🖨️ Cetak / Simpan PDF</button>
            <button onclick="window.close()" style="padding:10px 24px; background:#E2E8F0; color:#475569; border:none; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer;">✕ Tutup</button>
        </div>
    </div>
</body>
</html>`;

            const jendela = window.open('', '_blank', 'width=950,height=800,scrollbars=yes');
            jendela.document.write(htmlLaporan);
            jendela.document.close();
            
            jendela.onload = function () {
                jendela.focus();
            };
        }
        
        // ─── FUNGSI FORM LAPORAN LENGKAP ───────────────────────────────
        function openLaporanModal(k) {
            document.getElementById('lap_id').value = k.id;
            document.getElementById('lap_no_laporan').value = k.no_laporan || '';
            
            let wKejadian = '';
            const timeSource = k.waktu_kejadian || k.created_at;
            if (timeSource) {
                const date = new Date(timeSource);
                const tzOffset = (new Date()).getTimezoneOffset() * 60000;
                wKejadian = (new Date(date - tzOffset)).toISOString().slice(0, 16);
            }
            document.getElementById('lap_waktu_kejadian').value = wKejadian;

            document.getElementById('lap_kecamatan_desa').value = k.kecamatan_desa || '';
            document.getElementById('lap_jenis_objek').value = k.jenis_objek || '';
            document.getElementById('lap_skala_keparahan').value = k.skala_keparahan || '';
            document.getElementById('lap_waktu_respon').value = k.waktu_respon || '';
            document.getElementById('lap_hidran_terdekat_digunakan').value = k.hidran_terdekat_digunakan || '';
            document.getElementById('lap_jarak_hidran').value = k.jarak_hidran || '';
            document.getElementById('lap_ketersediaan_air').value = k.ketersediaan_air || '';
            document.getElementById('lap_jumlah_unit').value = k.jumlah_unit || '';
            document.getElementById('lap_regu_petugas').value = k.regu_petugas || '';
            document.getElementById('lap_nama_pelapor').value = k.nama_pelapor || '';
            document.getElementById('lap_catatan').value = k.catatan || '';
            
            document.getElementById('lap_foto_dokumentasi').value = '';
            const previewContainer = document.getElementById('lap_foto_preview_container');
            const preview = document.getElementById('lap_foto_preview');
            const link = document.getElementById('lap_foto_link');
            
            if (k.foto_dokumentasi) {
                previewContainer.style.display = 'block';
                preview.style.display = 'inline-block';
                preview.src = '/storage/' + k.foto_dokumentasi;
                link.style.display = 'inline-block';
                link.href = '/storage/' + k.foto_dokumentasi;
            } else {
                previewContainer.style.display = 'none';
                preview.style.display = 'none';
                link.style.display = 'none';
            }

            document.getElementById('laporanModal').style.display = 'flex';
            setTimeout(() => document.getElementById('laporanModal').style.opacity = '1', 10);
        }

        function closeLaporanModal() {
            document.getElementById('laporanModal').style.opacity = '0';
            setTimeout(() => document.getElementById('laporanModal').style.display = 'none', 250);
        }

        function previewFoto(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('lap_foto_preview');
            const container = document.getElementById('lap_foto_preview_container');
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'inline-block';
                container.style.display = 'block';
            }
        }

        function submitLaporan(e) {
            e.preventDefault();
            const id = document.getElementById('lap_id').value;
            const btn = document.getElementById('btnSubmitLaporan');
            btn.innerHTML = '⏳ Menyimpan...';
            btn.disabled = true;

            const formData = new FormData();
            formData.append('no_laporan', document.getElementById('lap_no_laporan').value);
            formData.append('waktu_kejadian', document.getElementById('lap_waktu_kejadian').value);
            formData.append('kecamatan_desa', document.getElementById('lap_kecamatan_desa').value);
            formData.append('jenis_objek', document.getElementById('lap_jenis_objek').value);
            formData.append('skala_keparahan', document.getElementById('lap_skala_keparahan').value);
            formData.append('waktu_respon', document.getElementById('lap_waktu_respon').value);
            formData.append('hidran_terdekat_digunakan', document.getElementById('lap_hidran_terdekat_digunakan').value);
            formData.append('jarak_hidran', document.getElementById('lap_jarak_hidran').value);
            formData.append('ketersediaan_air', document.getElementById('lap_ketersediaan_air').value);
            formData.append('jumlah_unit', document.getElementById('lap_jumlah_unit').value);
            formData.append('regu_petugas', document.getElementById('lap_regu_petugas').value);
            formData.append('nama_pelapor', document.getElementById('lap_nama_pelapor').value);
            formData.append('catatan', document.getElementById('lap_catatan').value);
            
            const fileInput = document.getElementById('lap_foto_dokumentasi');
            if (fileInput.files.length > 0) {
                formData.append('foto_dokumentasi', fileInput.files[0]);
            }

            fetch(`/api/kebakaran/${id}/laporan`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(async res => {
                const data = await res.json();
                if (!res.ok) {
                    let errorMessage = data.message || 'Validation error';
                    if (data.errors) {
                        const firstError = Object.values(data.errors)[0][0];
                        errorMessage += '\n' + firstError;
                    }
                    throw new Error(errorMessage);
                }
                return data;
            })
            .then(data => {
                alert('Laporan insiden berhasil disimpan!');
                closeLaporanModal();
                muatDataKebakaran();
            })
            .catch(err => {
                console.error(err);
                alert('Gagal menyimpan laporan:\n' + err.message);
            })
            .finally(() => {
                btn.innerHTML = '💾 Simpan Laporan';
                btn.disabled = false;
            });
        }
        // ──────────────────────────────────────────────────────────────────
    </script>
@include('_faq_modal')
</body>
</html>
