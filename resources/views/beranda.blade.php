<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIGADAM</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{
    font-family:'Inter',sans-serif;
    background:#f5f7fb;
    color:#111827;
}

/* NAVBAR */
.navbar{
    position:sticky;
    top:0;
    z-index:1000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px 32px;
    background:rgba(255,255,255,.85);
    backdrop-filter:blur(12px);
    box-shadow:0 2px 20px rgba(0,0,0,.05);
}

.brand{
    display:flex;
    align-items:center;
    gap:12px;
}

.logo{
    width:52px;
    height:52px;
    border-radius:16px;
    background:linear-gradient(135deg,#dc2626,#991b1b);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:24px;
    box-shadow:0 10px 20px rgba(220,38,38,.35);
}

.brand h1{font-size:22px;font-weight:800}
.brand small{color:#6b7280}

.nav-links{
    display:flex;
    gap:12px;
    align-items:center;
}

.nav-links a,
.nav-links button{
    padding:12px 18px;
    border-radius:14px;
    text-decoration:none;
    color:#4b5563;
    font-weight:600;
    border:none;
    background:#fff;
    cursor:pointer;
    transition:.2s;
    box-shadow:0 4px 12px rgba(0,0,0,.04);
}

.nav-links a:hover,
.nav-links button:hover{
    transform:translateY(-2px);
}

.nav-links .active{
    background:linear-gradient(135deg,#dc2626,#991b1b);
    color:#fff;
}

/* HERO */
.hero{
    max-width:1280px;
    margin:auto;
    padding:70px 28px;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
    align-items:center;
}

.badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:8px 14px;
    border-radius:999px;
    background:#fff;
    box-shadow:0 8px 20px rgba(0,0,0,.06);
    margin-bottom:20px;
    font-size:13px;
    font-weight:700;
    color:#dc2626;
}

.hero h2{
    font-size:56px;
    line-height:1.05;
    margin-bottom:18px;
    font-weight:800;
}

.hero h2 span{
    color:#dc2626;
}

.hero p{
    color:#6b7280;
    line-height:1.8;
    margin-bottom:28px;
    font-size:16px;
}

.hero-actions{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
}

.btn{
    padding:15px 24px;
    border-radius:18px;
    font-weight:700;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:10px;
    transition:.2s;
}

.btn-primary{
    background:linear-gradient(135deg,#dc2626,#991b1b);
    color:#fff;
    box-shadow:0 12px 24px rgba(220,38,38,.28);
}

.btn-outline{
    background:#fff;
    color:#111827;
    box-shadow:0 8px 20px rgba(0,0,0,.06);
}

.btn:hover{
    transform:translateY(-3px);
}

/* MAP CARD */
.map-card{
    position:relative;
    background:rgba(255,255,255,.75);
    backdrop-filter:blur(12px);
    border-radius:32px;
    padding:16px;
    box-shadow:0 24px 60px rgba(15,23,42,.12);
    border:1px solid rgba(255,255,255,.45);
}

.map-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:12px;
    padding:0 6px;
}

.map-live{
    display:flex;
    align-items:center;
    gap:6px;
    color:#16a34a;
    font-weight:600;
    font-size:13px;
}

.live-dot{
    width:8px;
    height:8px;
    border-radius:50%;
    background:#16a34a;
    animation:blink 1.3s infinite;
}

@keyframes blink{
    0%,100%{opacity:1}
    50%{opacity:.3}
}

#map{
    width:100%;
    height:500px;
    border-radius:24px;
    overflow:hidden;
}

/* MARKER */
.hydrant-marker{
    width:24px;
    height:24px;
    border-radius:50%;
    background:#dc2626;
    border:3px solid #fff;
    box-shadow:0 0 0 0 rgba(220,38,38,.7);
    animation:pulse 2s infinite;
}

@keyframes pulse{
    0%{box-shadow:0 0 0 0 rgba(220,38,38,.7)}
    70%{box-shadow:0 0 0 20px rgba(220,38,38,0)}
    100%{box-shadow:0 0 0 0 rgba(220,38,38,0)}
}

/* PANEL */
.detail-panel{
    position:absolute;
    top:20px;
    right:20px;
    width:300px;
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(14px);
    border-radius:24px;
    padding:18px;
    box-shadow:0 24px 50px rgba(15,23,42,.18);
    transform:translateX(120%);
    opacity:0;
    transition:.35s ease;
    z-index:999;
}

.detail-panel.active{
    transform:translateX(0);
    opacity:1;
}

.close-panel{
    position:absolute;
    top:10px;
    right:10px;
    width:34px;
    height:34px;
    border:none;
    border-radius:10px;
    background:#f3f4f6;
    cursor:pointer;
}

.panel-head{
    display:flex;
    gap:12px;
    align-items:center;
    margin-bottom:16px;
}

.panel-icon{
    width:52px;
    height:52px;
    border-radius:16px;
    background:linear-gradient(135deg,#dc2626,#991b1b);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:24px;
}

.panel-row{
    display:flex;
    justify-content:space-between;
    padding:12px 14px;
    border-radius:14px;
    background:#f8fafc;
    margin-bottom:10px;
}

.btn-route{
    width:100%;
    padding:14px;
    border:none;
    border-radius:16px;
    background:linear-gradient(135deg,#dc2626,#991b1b);
    color:#fff;
    font-weight:700;
    cursor:pointer;
    margin-top:8px;
}

/* STATS */
.section{
    max-width:1200px;
    margin:auto;
    padding:0 28px 70px;
}

.section-title{
    font-size:28px;
    font-weight:800;
    margin-bottom:22px;
}

.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
}

.stat{
    background:#fff;
    border-radius:24px;
    padding:24px;
    box-shadow:0 12px 30px rgba(15,23,42,.06);
    transition:.25s;
}

.stat:hover{
    transform:translateY(-6px);
}

.stat strong{
    font-size:34px;
    display:block;
    margin-bottom:6px;
}

.stat span{
    color:#6b7280;
}

/* FEATURES */
.features{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
}

.feature{
    background:#fff;
    border-radius:28px;
    padding:28px;
    box-shadow:0 12px 30px rgba(15,23,42,.06);
    transition:.25s;
}

.feature:hover{
    transform:translateY(-6px);
}

.feature .icon{
    width:64px;
    height:64px;
    border-radius:20px;
    background:linear-gradient(135deg,#dc2626,#991b1b);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    margin-bottom:18px;
}

.feature h3{
    margin-bottom:10px;
}

.feature p{
    color:#6b7280;
    line-height:1.7;
    margin-bottom:16px;
}

.feature a{
    color:#dc2626;
    font-weight:700;
    text-decoration:none;
}

/* FOOTER */
footer{
    text-align:center;
    padding:40px 20px;
    color:#6b7280;
    border-top:1px solid #e5e7eb;
}

/* RESPONSIVE */
@media (max-width:980px){
    .hero{
        grid-template-columns:1fr;
    }
    .stats{
        grid-template-columns:repeat(2,1fr);
    }
    .features{
        grid-template-columns:1fr;
    }
}

@media (max-width:560px){
    .navbar{
        flex-direction:column;
        align-items:flex-start;
        gap:12px;
    }
    .nav-links{
        width:100%;
        flex-wrap:wrap;
    }
    .nav-links a,
    .nav-links button{
        flex:1;
        text-align:center;
    }
    .stats{
        grid-template-columns:1fr;
    }
    .detail-panel{
        width:calc(100% - 24px);
        left:12px;
        right:12px;
        top:auto;
        bottom:12px;
    }
}
</style>
</head>
<body>

<nav class="navbar">
    <div class="brand">
        <div class="logo">🚒</div>
        <div>
            <h1>SIGADAM</h1>
            <small>Damkar Kabupaten Sumedang</small>
        </div>
    </div>

    <div class="nav-links">
        <a href="/" class="active">Beranda</a>
        <a href="/peta">Peta</a>
        <a href="/cari-terdekat">Cari Terdekat</a>
        <a href="/kelola">Kelola Data</a>

        @auth
        <form action="/logout" method="POST" style="margin:0">
            @csrf
            <button type="submit">Logout</button>
        </form>
        @else
        <a href="/login">Login</a>
        @endauth
    </div>
</nav>

<section class="hero">
    <div>
        <div class="badge">🚒 Dinas Pemadam Kebakaran & Penyelamatan</div>

        <h2>Temukan hidran terdekat <span>dalam hitungan detik</span></h2>

        <p>
            SIGADAM membantu petugas Damkar memetakan titik hidran, memantau kondisi,
            dan menentukan sumber air terdekat secara cepat dan akurat saat terjadi kebakaran.
        </p>

        <div class="hero-actions">
            <a href="/cari-terdekat" class="btn btn-primary">🔎 Cari Hidran Terdekat</a>
            <a href="/peta" class="btn btn-outline">🗺️ Lihat Peta Sebaran</a>
        </div>
    </div>

    <div class="map-card">
        <div class="map-header">
            <div><strong>Peta Hidran Sumedang</strong></div>
            <div class="map-live"><span class="live-dot"></span>Live</div>
        </div>

        <div id="map"></div>

        <div class="detail-panel" id="detailPanel">
            <button class="close-panel" onclick="closePanel()">✕</button>

            <div class="panel-head">
                <div class="panel-icon">🚒</div>
                <div>
                    <h3 id="panelTitle">Pilih hidran</h3>
                    <p id="panelStatus">Klik marker pada peta</p>
                </div>
            </div>

            <div class="panel-row">
                <span>📍 Lokasi</span>
                <strong id="panelLocation">-</strong>
            </div>

            <div class="panel-row">
                <span>💧 Debit</span>
                <strong id="panelDebit">-</strong>
            </div>

            <div class="panel-row">
                <span>🛠️ Kondisi</span>
                <strong id="panelCondition">-</strong>
            </div>

            <button class="btn-route">🧭 Navigasi ke Hidran</button>
        </div>
    </div>
</section>

<section class="section">
    <h3 class="section-title">Ringkasan Data Hidran</h3>

    <div class="stats" id="statsGrid">
        <div class="stat"><strong id="statTotal">...</strong><span>Total Hidran</span></div>
        <div class="stat"><strong id="statAktif">...</strong><span>Kondisi Aktif</span></div>
        <div class="stat"><strong id="statPerbaikan">...</strong><span>Dalam Perbaikan</span></div>
        <div class="stat"><strong id="statRusak">...</strong><span>Kondisi Rusak</span></div>
    </div>
</section>

<section class="section">
    <h3 class="section-title">Fitur Utama</h3>

    <div class="features">
        <div class="feature">
            <div class="icon">🔎</div>
            <h3>Cari Hidran Terdekat</h3>
            <p>Menampilkan hidran terdekat dari lokasi kejadian beserta jarak dan estimasi rute.</p>
            <a href="/cari-terdekat">Gunakan fitur →</a>
        </div>

        <div class="feature">
            <div class="icon">🗺️</div>
            <h3>Peta Interaktif</h3>
            <p>Lihat seluruh titik hidran lengkap dengan status kondisi dan informasi debit air secara visual.</p>
            <a href="/peta">Buka peta →</a>
        </div>

        <div class="feature">
            <div class="icon">📋</div>
            <h3>Kelola Data Hidran</h3>
            <p>Tambah, ubah, dan hapus data hidran langsung melalui antarmuka web yang mudah digunakan.</p>
            <a href="/kelola">Kelola data →</a>
        </div>
    </div>
</section>

<footer>
    SIGADAM © 2026 — Sistem Informasi Geografis Hidran Dinas Pemadam Kebakaran dan Penyelamatan Kabupaten Sumedang
</footer>

<script>
// MAP
const map = L.map('map',{zoomControl:false}).setView([-6.8575,107.9213],12);
L.control.zoom({position:'bottomright'}).addTo(map);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
    attribution:'&copy; OpenStreetMap contributors'
}).addTo(map);

const hydrants=[
    {name:'Hidran Alun-Alun Sumedang',lat:-6.8582,lng:107.9208,status:'Aktif',debit:'1200 L/menit',lokasi:'Jl. Prabu Gajah Agung'},
    {name:'Hidran Pasar Sumedang',lat:-6.8504,lng:107.9271,status:'Perbaikan',debit:'900 L/menit',lokasi:'Jl. Mayor Abdurahman'},
    {name:'Hidran Terminal Ciakar',lat:-6.8669,lng:107.9354,status:'Rusak',debit:'700 L/menit',lokasi:'Terminal Ciakar'}
];

function openPanel(h){
    document.getElementById('panelTitle').textContent=h.name;
    document.getElementById('panelStatus').textContent='Status: '+h.status;
    document.getElementById('panelLocation').textContent=h.lokasi;
    document.getElementById('panelDebit').textContent=h.debit;
    document.getElementById('panelCondition').textContent=h.status;
    document.getElementById('detailPanel').classList.add('active');
}

function closePanel(){
    document.getElementById('detailPanel').classList.remove('active');
}

hydrants.forEach(h=>{
    const icon=L.divIcon({
        className:'',
        html:'<div class="hydrant-marker"></div>',
        iconSize:[24,24],
        iconAnchor:[12,12]
    });

    const marker=L.marker([h.lat,h.lng],{icon}).addTo(map);

    marker.on('click',()=>{
        map.flyTo([h.lat,h.lng],16,{animate:true,duration:1.2});
        openPanel(h);
    });
});

// LOAD STATS
async function loadStats(){
    try{
        const res=await fetch('/api/hidran');
        const data=await res.json();

        document.getElementById('statTotal').textContent=data.length;
        document.getElementById('statAktif').textContent=data.filter(h=>h.status==='Aktif').length;
        document.getElementById('statRusak').textContent=data.filter(h=>h.status==='Rusak').length;
        document.getElementById('statPerbaikan').textContent=data.filter(h=>h.status==='Perbaikan').length;
    }catch(e){
        document.getElementById('statsGrid').innerHTML='<div class="stat" style="grid-column:1/-1;text-align:center">⚠️ Gagal memuat statistik data.</div>';
    }
}
loadStats();
</script>

</body>
</html>