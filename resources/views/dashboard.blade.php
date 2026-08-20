<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — SIGADAM Sumedang</title>
    <meta name="description" content="Dashboard WebGIS Pemadam Kebakaran Kabupaten Sumedang — statistik hidran, grafik kejadian, dan peta sebaran.">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <style>
    /* ══ RESET ══════════════════════════════════════════════════════════════ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: #F1F5F9;
        color: #0F172A;
        min-height: 100vh;
    }

    /* ══ DESIGN TOKENS ══════════════════════════════════════════════════════ */
    :root {
        --blue:    #2563EB;
        --blue-l:  #EFF6FF;
        --green:   #16A34A;
        --green-l: #F0FDF4;
        --red:     #DC2626;
        --red-l:   #FEF2F2;
        --amber:   #D97706;
        --amber-l: #FFFBEB;
        --purple:  #7C3AED;
        --purple-l:#F5F3FF;
        --sky:     #0EA5E9;
        --sky-l:   #F0F9FF;
        --border:  #E2E8F0;
        --muted:   #64748B;
        --card-bg: #FFFFFF;
        --nav-h:   64px;
    }

    /* ══ NAVBAR ══════════════════════════════════════════════════════════════ */
    .navbar {
        position: sticky; top: 0; z-index: 1200;
        height: var(--nav-h);
        background: rgba(255,255,255,.9);
        backdrop-filter: blur(16px) saturate(1.4);
        -webkit-backdrop-filter: blur(16px) saturate(1.4);
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center;
        justify-content: space-between;
        padding: 0 28px;
        box-shadow: 0 1px 4px rgba(0,0,0,.05);
    }
    .navbar-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
    .navbar-brand img { width: 36px; height: 36px; object-fit: contain; }
    .navbar-brand .brand-name { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 17px; color: #0F172A; }
    .navbar-brand .brand-sub  { font-size: 11px; color: var(--muted); }
    .navbar-links { display: flex; align-items: center; gap: 2px; }
    .navbar-links a {
        color: #475569; text-decoration: none; font-size: 13px; font-weight: 600;
        padding: 7px 14px; border-radius: 8px; transition: all .2s;
    }
    .navbar-links a:hover { background: #F1F5F9; color: #0F172A; }
    .navbar-links a.active { background: #1E3A8A; color: #fff; box-shadow: 0 2px 10px rgba(30,58,138,.25); }

    /* ══ PAGE SHELL ══════════════════════════════════════════════════════════ */
    .page-header {
        background: linear-gradient(135deg, #1E3A8A 0%, #1D4ED8 50%, #2563EB 100%);
        padding: 32px 32px 28px;
        color: white;
    }
    .page-header h1 {
        font-family: 'Poppins', sans-serif; font-size: 22px; font-weight: 700;
        margin-bottom: 4px;
    }
    .page-header p { font-size: 13px; opacity: .75; }

    /* ══ FILTER BAR ══════════════════════════════════════════════════════════ */
    .filter-bar {
        background: white;
        border-bottom: 1px solid var(--border);
        padding: 14px 32px;
        display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end;
    }
    .filter-group { display: flex; flex-direction: column; gap: 4px; }
    .filter-group label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; }
    .filter-group input, .filter-group select {
        border: 1.5px solid var(--border); border-radius: 8px;
        padding: 7px 12px; font-size: 12.5px; font-family: inherit;
        background: #F8FAFC; color: #0F172A;
        transition: border-color .2s;
        min-width: 140px;
    }
    .filter-group input:focus, .filter-group select:focus {
        outline: none; border-color: var(--blue);
        background: white; box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }
    .btn-filter {
        padding: 8px 20px; background: var(--blue); color: white;
        border: none; border-radius: 8px; font-size: 13px; font-weight: 700;
        cursor: pointer; transition: .2s; font-family: inherit;
        box-shadow: 0 2px 8px rgba(37,99,235,.25);
    }
    .btn-filter:hover { background: #1D4ED8; transform: translateY(-1px); }
    .btn-reset {
        padding: 8px 16px; background: transparent; color: var(--muted);
        border: 1.5px solid var(--border); border-radius: 8px; font-size: 13px;
        cursor: pointer; transition: .2s; font-family: inherit; font-weight: 600;
    }
    .btn-reset:hover { border-color: var(--red); color: var(--red); }

    /* ══ MAIN CONTENT ════════════════════════════════════════════════════════ */
    .main { padding: 28px 32px; max-width: 1600px; margin: 0 auto; }

    /* ══ STAT CARDS ══════════════════════════════════════════════════════════ */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }
    .stat-card {
        background: var(--card-bg); border-radius: 16px;
        padding: 20px; border: 1px solid var(--border);
        display: flex; align-items: center; gap: 16px;
        box-shadow: 0 1px 4px rgba(0,0,0,.04);
        transition: transform .2s, box-shadow .2s;
        position: relative; overflow: hidden;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
    .stat-card::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0;
        height: 3px; border-radius: 16px 16px 0 0;
    }
    .stat-card.blue::before   { background: var(--blue); }
    .stat-card.green::before  { background: var(--green); }
    .stat-card.red::before    { background: var(--red); }
    .stat-card.amber::before  { background: var(--amber); }
    .stat-card.purple::before { background: var(--purple); }
    .stat-card.sky::before    { background: var(--sky); }

    .stat-icon {
        width: 48px; height: 48px; border-radius: 12px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
    }
    .stat-card.blue   .stat-icon { background: var(--blue-l); }
    .stat-card.green  .stat-icon { background: var(--green-l); }
    .stat-card.red    .stat-icon { background: var(--red-l); }
    .stat-card.amber  .stat-icon { background: var(--amber-l); }
    .stat-card.purple .stat-icon { background: var(--purple-l); }
    .stat-card.sky    .stat-icon { background: var(--sky-l); }

    .stat-body .stat-value {
        font-family: 'Poppins', sans-serif;
        font-size: 26px; font-weight: 800; line-height: 1.1;
        transition: all .4s;
    }
    .stat-card.blue   .stat-value { color: var(--blue); }
    .stat-card.green  .stat-value { color: var(--green); }
    .stat-card.red    .stat-value { color: var(--red); }
    .stat-card.amber  .stat-value { color: var(--amber); }
    .stat-card.purple .stat-value { color: var(--purple); }
    .stat-card.sky    .stat-value { color: var(--sky); }

    .stat-body .stat-label { font-size: 12px; color: var(--muted); font-weight: 600; margin-top: 2px; }

    /* ══ GRID CHARTS ═════════════════════════════════════════════════════════ */
    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 28px;
    }
    .charts-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 28px;
    }
    .card {
        background: var(--card-bg); border-radius: 16px; padding: 24px;
        border: 1px solid var(--border);
        box-shadow: 0 1px 4px rgba(0,0,0,.04);
    }
    .card-title {
        font-family: 'Poppins', sans-serif; font-size: 14px; font-weight: 700;
        color: #0F172A; margin-bottom: 4px;
    }
    .card-subtitle { font-size: 12px; color: var(--muted); margin-bottom: 20px; }
    .chart-wrap { position: relative; }

    /* ══ MAP ═════════════════════════════════════════════════════════════════ */
    .map-card { margin-bottom: 28px; }
    #dashMap { height: 430px; border-radius: 12px; overflow: hidden; }

    /* ══ MAP LEGEND ══════════════════════════════════════════════════════════ */
    .map-legend {
        display: flex; flex-wrap: wrap; gap: 16px;
        margin-top: 14px; font-size: 12px; color: var(--muted); font-weight: 600;
    }
    .map-legend-item { display: flex; align-items: center; gap: 6px; }
    .legend-dot { width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0; }

    /* ══ TABLE ACTIVITY ══════════════════════════════════════════════════════ */
    .table-scroll { overflow-x: auto; margin-top: 4px; }
    table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
    thead th {
        background: #F8FAFC; color: var(--muted);
        padding: 10px 14px; text-align: left;
        font-size: 11px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .5px; border-bottom: 1px solid var(--border);
    }
    tbody tr { border-bottom: 1px solid #F1F5F9; transition: background .15s; }
    tbody tr:hover { background: #F8FAFC; }
    tbody td { padding: 10px 14px; color: #334155; }
    .badge {
        display: inline-block; padding: 3px 10px; border-radius: 999px;
        font-size: 10.5px; font-weight: 700;
    }
    .badge-proses  { background: #FEF9C3; color: #713F12; }
    .badge-dicegah { background: #DCFCE7; color: #166534; }
    .badge-selesai { background: #DBEAFE; color: #1E40AF; }

    /* ══ LOADING STATE ═══════════════════════════════════════════════════════ */
    .skeleton {
        background: linear-gradient(90deg, #F1F5F9 25%, #E2E8F0 50%, #F1F5F9 75%);
        background-size: 200% 100%; animation: shimmer 1.5s infinite;
        border-radius: 8px; display: inline-block;
    }
    @keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }

    /* ══ RESPONSIVE ══════════════════════════════════════════════════════════ */
    @media (max-width: 900px) {
        .charts-grid   { grid-template-columns: 1fr; }
        .charts-grid-2 { grid-template-columns: 1fr; }
        .main { padding: 20px 16px; }
        .filter-bar { padding: 12px 16px; }
        .page-header { padding: 24px 16px 20px; }
        .navbar { padding: 0 16px; }
        .navbar-brand .brand-sub { display: none; }
        .stat-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 500px) {
        .stat-grid { grid-template-columns: 1fr 1fr; }
        .stat-card { padding: 14px; }
        .stat-body .stat-value { font-size: 22px; }
    }
    </style>
</head>
<body>

<!-- ══ NAVBAR ══════════════════════════════════════════════════════════════ -->
<nav class="navbar">
    <a class="navbar-brand" href="/">
        <img src="/images/logo-sumedang.png" alt="Logo Sumedang">
        <div>
            <div class="brand-name">SIGADAM</div>
            <div class="brand-sub">SIG Hidran — Damkar Kab. Sumedang</div>
        </div>
    </a>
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

<!-- ══ PAGE HEADER ══════════════════════════════════════════════════════════ -->
<div class="page-header">
    <h1>📊 Dashboard WebGIS Pemadam Kebakaran</h1>
    <p>Kabupaten Sumedang · Statistik real-time hidran & kejadian kebakaran</p>
</div>

<!-- ══ FILTER BAR ══════════════════════════════════════════════════════════ -->
<div class="filter-bar">
    <div class="filter-group">
        <label>Dari Tanggal</label>
        <input type="date" id="fDateFrom">
    </div>
    <div class="filter-group">
        <label>Sampai Tanggal</label>
        <input type="date" id="fDateTo">
    </div>
    <div class="filter-group">
        <label>Status Kebakaran</label>
        <select id="fStatus">
            <option value="">Semua Status</option>
            <option value="Dalam Proses">Dalam Proses</option>
            <option value="Sudah Dicegah">Sudah Dicegah</option>
            <option value="Sudah Dipadamkan">Sudah Dipadamkan</option>
        </select>
    </div>
    <div class="filter-group">
        <label>Kecamatan / Wilayah</label>
        <input type="text" id="fKecamatan" placeholder="Cth: Cimanggung, Jatinangor">
    </div>
    <button class="btn-filter" onclick="applyFilter()">🔍 Terapkan Filter</button>
    <button class="btn-reset" onclick="resetFilter()">↺ Reset</button>
</div>

<!-- ══ MAIN ══════════════════════════════════════════════════════════════════ -->
<div class="main">

    <!-- ── Stat Cards ──────────────────────────────────────────────── -->
    <div class="stat-grid" id="statGrid">
        <div class="stat-card blue">
            <div class="stat-icon">💧</div>
            <div class="stat-body">
                <div class="stat-value" id="sHidranTotal">–</div>
                <div class="stat-label">Total Hidran</div>
            </div>
        </div>
        <div class="stat-card green">
            <div class="stat-icon">✅</div>
            <div class="stat-body">
                <div class="stat-value" id="sHidranAktif">–</div>
                <div class="stat-label">Hidran Aktif</div>
            </div>
        </div>
        <div class="stat-card red">
            <div class="stat-icon">🔴</div>
            <div class="stat-body">
                <div class="stat-value" id="sHidranRusak">–</div>
                <div class="stat-label">Hidran Rusak</div>
            </div>
        </div>
        <div class="stat-card amber">
            <div class="stat-icon">🔧</div>
            <div class="stat-body">
                <div class="stat-value" id="sHidranPerbaikan">–</div>
                <div class="stat-label">Dalam Perbaikan</div>
            </div>
        </div>
        <div class="stat-card purple">
            <div class="stat-icon">🔥</div>
            <div class="stat-body">
                <div class="stat-value" id="sKebakaranTotal">–</div>
                <div class="stat-label">Total Kejadian</div>
            </div>
        </div>
        <div class="stat-card amber">
            <div class="stat-icon">⏳</div>
            <div class="stat-body">
                <div class="stat-value" id="sKebakaranProses">–</div>
                <div class="stat-label">Dalam Proses</div>
            </div>
        </div>
        <div class="stat-card sky">
            <div class="stat-icon">🛡️</div>
            <div class="stat-body">
                <div class="stat-value" id="sKebakaranDicegah">–</div>
                <div class="stat-label">Berhasil Dicegah</div>
            </div>
        </div>
        <div class="stat-card green">
            <div class="stat-icon">🏁</div>
            <div class="stat-body">
                <div class="stat-value" id="sKebakaranSelesai">–</div>
                <div class="stat-label">Selesai Dipadamkan</div>
            </div>
        </div>
    </div>

    <!-- ── Charts Row 1 ────────────────────────────────────────────── -->
    <div class="charts-grid">
        <!-- Grafik Kejadian per Bulan (Line) -->
        <div class="card">
            <div class="card-title">📅 Kejadian Kebakaran per Bulan</div>
            <div class="card-subtitle">12 bulan terakhir</div>
            <div class="chart-wrap" style="height:220px;">
                <canvas id="chartBulan"></canvas>
            </div>
        </div>

        <!-- Grafik Kondisi Hidran (Donut) -->
        <div class="card">
            <div class="card-title">💧 Kondisi Hidran</div>
            <div class="card-subtitle">Berdasarkan status operasional</div>
            <div class="chart-wrap" style="height:220px; display:flex; align-items:center; justify-content:center;">
                <canvas id="chartHidran"></canvas>
            </div>
        </div>
    </div>

    <!-- ── Charts Row 2 ────────────────────────────────────────────── -->
    <div class="charts-grid-2">
        <!-- Bar chart per kecamatan -->
        <div class="card">
            <div class="card-title">📍 Kejadian per Kecamatan / Wilayah</div>
            <div class="card-subtitle">Top 8 wilayah dengan kejadian terbanyak</div>
            <div class="chart-wrap" style="height:220px;">
                <canvas id="chartKecamatan"></canvas>
            </div>
        </div>

        <!-- Donut skala keparahan -->
        <div class="card">
            <div class="card-title">⚠️ Distribusi Skala Keparahan</div>
            <div class="card-subtitle">Berdasarkan kategori keparahan kejadian</div>
            <div class="chart-wrap" style="height:220px; display:flex; align-items:center; justify-content:center;">
                <canvas id="chartSkala"></canvas>
            </div>
        </div>
    </div>

    <!-- ── Peta ──────────────────────────────────────────────────────── -->
    <div class="card map-card">
        <div class="card-title">🗺️ Peta Sebaran Hidran & Kejadian Kebakaran</div>
        <div class="card-subtitle">Klik marker untuk detail — polygon merah = zona padat penduduk</div>
        <div id="dashMap"></div>
        <div class="map-legend">
            <div class="map-legend-item"><span class="legend-dot" style="background:#16A34A"></span>Hidran Aktif</div>
            <div class="map-legend-item"><span class="legend-dot" style="background:#DC2626"></span>Hidran Rusak</div>
            <div class="map-legend-item"><span class="legend-dot" style="background:#F0A202"></span>Hidran Perbaikan</div>
            <div class="map-legend-item"><span style="font-size:16px;">🔥</span>Kebakaran Aktif</div>
            <div class="map-legend-item"><span style="font-size:16px;">🛡️</span>Berhasil Dicegah</div>
            <div class="map-legend-item"><span style="font-size:16px;">✅</span>Selesai Dipadamkan</div>
            <div class="map-legend-item">
                <span style="display:inline-block;width:18px;height:10px;background:rgba(239,68,68,.15);border:1px dashed #EF4444;border-radius:2px;"></span>
                Zona Padat Penduduk
            </div>
        </div>
    </div>

    <!-- ── Tabel Aktivitas Terakhir ──────────────────────────────────── -->
    <div class="card">
        <div class="card-title">🗒️ Laporan Kejadian Terbaru</div>
        <div class="card-subtitle">10 laporan kejadian kebakaran paling baru</div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Lokasi Kejadian</th>
                        <th>No. Laporan</th>
                        <th>Kecamatan</th>
                        <th>Skala</th>
                        <th>Status</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody id="tblKejadian">
                    <tr><td colspan="7" style="text-align:center;color:#94A3B8;padding:24px;">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

</div><!-- /.main -->

<!-- Scripts -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
'use strict';

/* ══ ZONA PADAT PENDUDUK (shared) ═════════════════════════════════════════ */
const ZONAS = [
    { nama: "Talun",           coords: [[-6.836,107.917],[-6.831,107.917],[-6.831,107.923],[-6.836,107.923]] },
    { nama: "Panyingkiran",    coords: [[-6.830,107.922],[-6.824,107.922],[-6.824,107.929],[-6.830,107.929]] },
    { nama: "Angkrek",         coords: [[-6.839,107.910],[-6.833,107.910],[-6.833,107.916],[-6.839,107.916]] },
    { nama: "Desa Sayang",     coords: [[-6.935,107.768],[-6.928,107.768],[-6.928,107.775],[-6.935,107.775]] },
    { nama: "Ciseke",          coords: [[-6.932,107.771],[-6.926,107.771],[-6.926,107.778],[-6.932,107.778]] },
    { nama: "Cibesi",          coords: [[-6.925,107.762],[-6.918,107.762],[-6.918,107.769],[-6.925,107.769]] },
    { nama: "Manggung Arga",   coords: [[-6.962,107.808],[-6.955,107.808],[-6.955,107.815],[-6.962,107.815]] },
    { nama: "Cikahuripan",     coords: [[-6.957,107.822],[-6.950,107.822],[-6.950,107.829],[-6.957,107.829]] },
    { nama: "Cimanggung",      coords: [[-6.971,107.814],[-6.964,107.814],[-6.964,107.821],[-6.971,107.821]] }
];

/* ══ CHART INSTANCES ══════════════════════════════════════════════════════ */
let chartBulan, chartHidran, chartKecamatan, chartSkala;

/* ══ FILTER VALUES ════════════════════════════════════════════════════════ */
function getFilters() {
    return {
        date_from: document.getElementById('fDateFrom').value  || '',
        date_to:   document.getElementById('fDateTo').value    || '',
        status:    document.getElementById('fStatus').value    || '',
        kecamatan: document.getElementById('fKecamatan').value || '',
    };
}

function applyFilter() { loadDashboard(); }
function resetFilter() {
    ['fDateFrom','fDateTo','fKecamatan'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('fStatus').value = '';
    loadDashboard();
}

/* ══ LOAD STATS ═══════════════════════════════════════════════════════════ */
function loadDashboard() {
    const f = getFilters();
    const qs = new URLSearchParams(f).toString();
    fetch(`/api/dashboard-stats?${qs}`)
        .then(r => r.json())
        .then(data => {
            updateStatCards(data);
            drawChartBulan(data.per_bulan);
            drawChartHidran(data.hidran);
            drawChartKecamatan(data.per_kecamatan);
            drawChartSkala(data.per_skala);
        })
        .catch(err => console.error('Dashboard stats error:', err));

    loadRecentTable();
}

/* ══ STAT CARDS ═══════════════════════════════════════════════════════════ */
function animateValue(el, newVal) {
    const end = parseInt(newVal);
    if (isNaN(end)) { el.textContent = newVal; return; }
    let start = 0, dur = 700, step = 16;
    const inc = end / (dur / step);
    const timer = setInterval(() => {
        start += inc;
        if (start >= end) { el.textContent = end; clearInterval(timer); }
        else { el.textContent = Math.floor(start); }
    }, step);
}

function updateStatCards(d) {
    animateValue(document.getElementById('sHidranTotal'),      d.hidran.total);
    animateValue(document.getElementById('sHidranAktif'),      d.hidran.aktif);
    animateValue(document.getElementById('sHidranRusak'),      d.hidran.rusak);
    animateValue(document.getElementById('sHidranPerbaikan'),  d.hidran.perbaikan);
    animateValue(document.getElementById('sKebakaranTotal'),   d.kebakaran.total);
    animateValue(document.getElementById('sKebakaranProses'),  d.kebakaran.proses);
    animateValue(document.getElementById('sKebakaranDicegah'), d.kebakaran.dicegah);
    animateValue(document.getElementById('sKebakaranSelesai'), d.kebakaran.selesai);
}

/* ══ CHART: KEBAKARAN PER BULAN ══════════════════════════════════════════ */
function drawChartBulan(data) {
    // Generate 12-month labels
    const labels = [], now = new Date();
    for (let i = 11; i >= 0; i--) {
        const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
        labels.push(`${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`);
    }
    const dataMap = {};
    data.forEach(r => dataMap[r.bulan] = parseInt(r.total));
    const values = labels.map(l => dataMap[l] || 0);
    const labelsFmt = labels.map(l => {
        const [y,m] = l.split('-');
        const names = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
        return `${names[parseInt(m)-1]} ${y}`;
    });

    if (chartBulan) chartBulan.destroy();
    chartBulan = new Chart(document.getElementById('chartBulan'), {
        type: 'line',
        data: {
            labels: labelsFmt,
            datasets: [{
                label: 'Kejadian',
                data: values,
                fill: true,
                backgroundColor: 'rgba(37,99,235,.08)',
                borderColor: '#2563EB',
                borderWidth: 2.5,
                tension: 0.4,
                pointBackgroundColor: '#2563EB',
                pointRadius: 4, pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0, font: { size: 11 } }, grid: { color: '#F1F5F9' } },
                x: { ticks: { font: { size: 10 }, maxRotation: 45 }, grid: { display: false } }
            }
        }
    });
}

/* ══ CHART: KONDISI HIDRAN (Donut) ═══════════════════════════════════════ */
function drawChartHidran(h) {
    if (chartHidran) chartHidran.destroy();
    chartHidran = new Chart(document.getElementById('chartHidran'), {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Rusak', 'Perbaikan'],
            datasets: [{
                data: [h.aktif, h.rusak, h.perbaikan],
                backgroundColor: ['#16A34A', '#DC2626', '#F0A202'],
                borderWidth: 0, hoverOffset: 8
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: { position: 'bottom', labels: { font: { size: 12 }, padding: 14 } }
            }
        }
    });
}

/* ══ CHART: PER KECAMATAN (Bar horizontal) ═══════════════════════════════ */
function drawChartKecamatan(data) {
    if (chartKecamatan) chartKecamatan.destroy();
    const labels = data.map(d => d.kecamatan || 'Lainnya');
    const values = data.map(d => parseInt(d.total));
    chartKecamatan = new Chart(document.getElementById('chartKecamatan'), {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Kejadian',
                data: values,
                backgroundColor: 'rgba(124,58,237,.75)',
                borderRadius: 6, borderSkipped: false,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { precision: 0, font: { size: 11 } }, grid: { color: '#F1F5F9' } },
                y: { ticks: { font: { size: 11 } }, grid: { display: false } }
            }
        }
    });
}

/* ══ CHART: SKALA KEPARAHAN (Pie) ════════════════════════════════════════ */
function drawChartSkala(data) {
    if (chartSkala) chartSkala.destroy();
    const colorMap = { Kecil: '#BBF7D0', Menengah: '#FDE68A', Besar: '#FCA5A5' };
    const textMap  = { Kecil: '#166534', Menengah: '#713F12', Besar: '#991B1B' };
    const labels = data.map(d => d.skala_keparahan || 'Tidak Diisi');
    const values = data.map(d => parseInt(d.total));
    const bgs    = data.map(d => colorMap[d.skala_keparahan] || '#E2E8F0');

    if (!labels.length) {
        labels.push('Belum Ada Data'); values.push(1); bgs.push('#E2E8F0');
    }

    chartSkala = new Chart(document.getElementById('chartSkala'), {
        type: 'pie',
        data: {
            labels,
            datasets: [{ data: values, backgroundColor: bgs, borderWidth: 0, hoverOffset: 8 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { font: { size: 12 }, padding: 12 } } }
        }
    });
}

/* ══ TABEL KEJADIAN ══════════════════════════════════════════════════════ */
function loadRecentTable() {
    fetch('/api/kebakaran?limit=10')
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('tblKejadian');
            if (!data.length) {
                tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;color:#94A3B8;padding:24px;">Belum ada kejadian tercatat.</td></tr>`;
                return;
            }
            const recent = data.slice(0, 10);
            tbody.innerHTML = recent.map((k, i) => {
                const bCls = k.status === 'Sudah Dicegah' ? 'badge-dicegah' : (k.status === 'Sudah Dipadamkan' ? 'badge-selesai' : 'badge-proses');
                const tgl = new Date(k.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
                const skala = k.skala_keparahan
                    ? `<span style="font-size:10px;padding:2px 7px;border-radius:999px;background:${k.skala_keparahan==='Besar'?'#FCA5A5':k.skala_keparahan==='Menengah'?'#FDE68A':'#BBF7D0'};color:#333;">${k.skala_keparahan}</span>`
                    : '<span style="color:#CBD5E1;font-size:11px;">—</span>';
                return `<tr>
                    <td style="color:#94A3B8;font-weight:700;">${i+1}</td>
                    <td style="font-weight:600;">${k.nama_lokasi || '—'}</td>
                    <td style="font-family:monospace;font-size:11px;color:#64748B;">${k.no_laporan || '—'}</td>
                    <td>${k.kecamatan_desa || '<span style="color:#CBD5E1;">—</span>'}</td>
                    <td>${skala}</td>
                    <td><span class="badge ${bCls}">${k.status}</span></td>
                    <td style="color:#64748B;font-size:11.5px;">${tgl}</td>
                </tr>`;
            }).join('');
        });
}

/* ══ LEAFLET MAP ══════════════════════════════════════════════════════════ */
function initMap() {
    const map = L.map('dashMap').setView([-6.8700, 107.9000], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Polygon zona padat penduduk
    ZONAS.forEach(z => {
        L.polygon(z.coords, {
            fillColor: '#EF4444', fillOpacity: .13,
            color: '#EF4444', weight: 1.2, dashArray: '3,4',
            interactive: false
        }).addTo(map).bindTooltip(`Zona Padat: ${z.nama}`, { sticky: true });
    });

    // Hidran markers
    const warnaStatus = { Aktif: '#16A34A', Rusak: '#DC2626', Perbaikan: '#F0A202' };
    fetch('/api/hidran')
        .then(r => r.json())
        .then(data => {
            data.forEach(h => {
                const w = warnaStatus[h.status] || '#64748B';
                L.circleMarker([h.lat, h.lng], {
                    radius: 8, fillColor: w, color: '#fff',
                    weight: 2, fillOpacity: .95
                }).addTo(map).bindPopup(`
                    <div style="font-family:'Plus Jakarta Sans',sans-serif;min-width:180px;">
                        <div style="font-weight:700;font-size:13px;color:#0F172A;margin-bottom:6px;">💧 ${h.nama_hidran}</div>
                        <div style="font-size:12px;color:#64748B;">${h.alamat || 'Alamat tidak tersedia'}</div>
                        <div style="margin-top:8px;">
                            <span style="background:${w};color:#fff;padding:2px 10px;border-radius:999px;font-size:11px;font-weight:700;">${h.status}</span>
                        </div>
                        <div style="font-size:11px;color:#94A3B8;margin-top:6px;">Debit: ${h.debit_air ?? '–'} L/mnt</div>
                    </div>
                `);
            });
        });

    // Kebakaran markers
    const iconFn = (emoji, bg) => L.divIcon({
        html: `<div style="background:${bg};width:28px;height:28px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(0,0,0,.35);border:2px solid #fff;"><span style="transform:rotate(45deg);font-size:14px;">${emoji}</span></div>`,
        className: '', iconSize: [28, 28], iconAnchor: [14, 28]
    });

    fetch('/api/kebakaran', { cache: 'no-store' })
        .then(r => r.json())
        .then(data => {
            data.forEach(k => {
                const lat = parseFloat(k.lat), lng = parseFloat(k.lng);
                if (isNaN(lat) || isNaN(lng)) return;
                let icon, badgeBg;
                if (k.status === 'Sudah Dicegah')   { icon = iconFn('🛡️','#16A34A'); badgeBg='#16A34A'; }
                else if (k.status === 'Sudah Dipadamkan') { icon = iconFn('✅','#2563EB'); badgeBg='#2563EB'; }
                else { icon = iconFn('🔥','#DC2626'); badgeBg='#DC2626'; }

                const tgl = new Date(k.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
                L.marker([lat, lng], { icon }).addTo(map)
                    .bindPopup(`
                        <div style="font-family:'Plus Jakarta Sans',sans-serif;min-width:200px;">
                            <div style="font-weight:700;font-size:13px;color:#0F172A;margin-bottom:6px;">🔒 ${k.nama_lokasi}</div>
                            ${k.kecamatan_desa ? `<div style="font-size:11.5px;color:#64748B;">📍 ${k.kecamatan_desa}</div>` : ''}
                            ${k.no_laporan ? `<div style="font-size:11px;color:#94A3B8;font-family:monospace;">No: ${k.no_laporan}</div>` : ''}
                            <div style="margin-top:8px;">
                                <span style="background:${badgeBg};color:#fff;padding:2px 10px;border-radius:999px;font-size:11px;font-weight:700;">${k.status}</span>
                            </div>
                            <div style="font-size:11px;color:#94A3B8;margin-top:6px;">${tgl}</div>
                        </div>
                    `);
            });
        });
}

/* ══ INIT ══════════════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
    loadDashboard();
    initMap();
});
</script>
@include('_faq_modal')
</body>
</html>
