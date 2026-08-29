<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peta Sebaran Hidran — SIGADAM Sumedang</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --merah: #C1272D;
            --merah-dark: #8F1D22;
            --abu-gelap: #1F2933;
            --abu: #52606D;
            --kuning: #F0A202;
            --hijau: #16A34A;
            --merah-status: #DC2626;
            --bg: #F7F7F8;
            --white: #FFFFFF;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--abu-gelap);
        }

        /* Navbar — Light, Modern, Soft */
        .navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px) saturate(1.4);
            -webkit-backdrop-filter: blur(16px) saturate(1.4);
            color: var(--abu-gelap);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            position: relative;
            z-index: 1100;
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; }
        .navbar-brand .icon { width: 36px; height: 36px; }
        .navbar-brand .icon img { width: 100%; height: 100%; object-fit: contain; }
        .navbar-brand .text { line-height: 1.1; }
        .navbar-brand .title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 16px; color: #1E293B; }
        .navbar-brand .subtitle { font-size: 11px; color: #64748B; }
        .navbar-links { display: flex; gap: 4px; align-items: center; }
        .navbar-links a {
            color: #475569;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.2s ease;
            position: relative;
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

        #map { height: calc(100vh - 58px); width: 100%; }

        .info-box {
            position: absolute; top: 74px; left: 16px; z-index: 1000;
            background: var(--white); padding: 12px 16px; border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.18); font-size: 13px;
            border-left: 4px solid var(--merah);
        }
        .info-box strong { font-family: 'Poppins', sans-serif; font-size: 14px; display: block; margin-bottom: 2px; }

        .legend {
            position: absolute; bottom: 24px; right: 16px; z-index: 1000;
            background: var(--white); padding: 10px 14px; border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.18); font-size: 12px;
        }
        .legend div { display: flex; align-items: center; gap: 6px; margin: 4px 0; }
        .dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

        .popup-title { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 13px; }
        .badge {
            display: inline-block; padding: 2px 10px; border-radius: 999px;
            font-size: 11px; font-weight: 600; color: white; margin-top: 4px;
        }

        .coverage-toggle {
            position: absolute; top: 74px; right: 16px; z-index: 1000;
            background: var(--white); padding: 10px 14px; border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.18); font-size: 12.5px;
            display: flex; align-items: center; gap: 10px; font-weight: 600;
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
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <span class="icon"><img src="/images/logo-sumedang.png" alt="Logo Sumedang"></span>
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

    <div class="info-box">
        <strong>Peta Sebaran Hidran</strong>
        Kabupaten Sumedang
    </div>

    <div class="coverage-toggle">
        <span>Tampilkan Coverage Area (150m)</span>
        <label class="switch">
            <input type="checkbox" id="toggleCoverage">
            <span class="slider"></span>
        </label>
    </div>

    <div class="legend">
        <div><span class="dot" style="background:#16A34A"></span> Aktif</div>
        <div><span class="dot" style="background:#DC2626"></span> Rusak</div>
        <div><span class="dot" style="background:#F0A202"></span> Perbaikan</div>
        <div style="margin-top: 8px; border-top: 1px solid #E2E8F0; padding-top: 6px; display: flex; align-items: center; gap: 6px;">
            <span style="display:inline-block; width:16px; height:10px; background:rgba(239, 68, 68, 0.15); border:1px dashed #EF4444; border-radius:2px;"></span> Area Padat Penduduk
        </div>
    </div>

    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([-6.8404, 107.9227], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const warnaStatus = { Aktif: '#16A34A', Rusak: '#DC2626', Perbaikan: '#F0A202' };
        const RADIUS_COVERAGE = 150; // meter, sesuai standar SNI 03-1745-2000
        let coverageLayer = L.layerGroup(); // hanya ditambahkan ke peta saat toggle aktif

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
                interactive: false
            }).addTo(map)
              .bindTooltip(`Zona Padat: ${zona.nama}`, { sticky: true });
        });

        fetch('/api/hidran')
            .then(response => response.json())
            .then(data => {
                data.forEach(hidran => {
                    const lat = parseFloat(hidran.lat);
                    const lng = parseFloat(hidran.lng);
                    const warna = warnaStatus[hidran.status] || '#52606D';

                    L.circleMarker([lat, lng], {
                        radius: 9,
                        fillColor: warna,
                        color: '#fff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.95
                    })
                    .addTo(map)
                    .bindPopup(`
                        <div class="popup-title">${hidran.nama_hidran}</div>
                        <span class="badge" style="background:${warna}">${hidran.status}</span><br>
                        <div style="margin-top:6px;">Debit Air: ${hidran.debit_air ?? '-'} L/menit</div>
                    `);

                    // Lingkaran coverage hanya untuk hidran berstatus Aktif
                    if (hidran.status === 'Aktif') {
                        L.circle([lat, lng], {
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
            .catch(error => console.error('Gagal mengambil data hidran:', error));

        // Fetch & tampilkan titik kebakaran (History & Active)
        const iconKebakaranActive = L.divIcon({
            html: '<div style="background:#DC2626;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(0,0,0,0.4);border:2px solid white;"><span style="transform:rotate(45deg);font-size:15px;">🔥</span></div>',
            className: '', iconSize: [30, 30], iconAnchor: [15, 30]
        });

        const iconKebakaranTercegah = L.divIcon({
            html: '<div style="background:#16A34A;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(0,0,0,0.4);border:2px solid white;"><span style="transform:rotate(45deg);font-size:15px;">🛡️</span></div>',
            className: '', iconSize: [30, 30], iconAnchor: [15, 30]
        });

        const iconKebakaranSelesai = L.divIcon({
            html: '<div style="background:#2563EB;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(0,0,0,0.4);border:2px solid white;"><span style="transform:rotate(45deg);font-size:15px;">✅</span></div>',
            className: '', iconSize: [30, 30], iconAnchor: [15, 30]
        });

        fetch('/api/kebakaran', { cache: 'no-store' })
            .then(res => res.json())
            .then(data => {
                data.forEach(k => {
                    const lat = parseFloat(k.lat);
                    const lng = parseFloat(k.lng);
                    if (isNaN(lat) || isNaN(lng)) return;

                    let icon = iconKebakaranActive;
                    let badgeWarna = '#DC2626';
                    if (k.status === 'Sudah Dicegah') { icon = iconKebakaranTercegah; badgeWarna = '#16A34A'; }
                    if (k.status === 'Sudah Dipadamkan') { icon = iconKebakaranSelesai; badgeWarna = '#2563EB'; }

                    L.marker([lat, lng], { icon: icon })
                        .addTo(map)
                        .bindPopup(`
                            <div class="popup-title">🔒 ${k.nama_lokasi}</div>
                            <span class="badge" style="background:${badgeWarna}">${k.status}</span><br>
                            <div style="font-size:11px;color:#64748B;margin-top:6px;">Waktu: ${new Date(k.created_at).toLocaleString('id-ID')}</div>
    <div class="legend">
        <div><span class="dot" style="background:#16A34A"></span> Aktif</div>
        <div><span class="dot" style="background:#DC2626"></span> Rusak</div>
        <div><span class="dot" style="background:#F0A202"></span> Perbaikan</div>
        <div style="margin-top: 8px; border-top: 1px solid #E2E8F0; padding-top: 6px; display: flex; align-items: center; gap: 6px;">
            <span style="display:inline-block; width:16px; height:10px; background:rgba(239, 68, 68, 0.15); border:1px dashed #EF4444; border-radius:2px;"></span> Area Padat Penduduk
        </div>
    </div>

    <div id="map"></div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([-6.8404, 107.9227], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const warnaStatus = { Aktif: '#16A34A', Rusak: '#DC2626', Perbaikan: '#F0A202' };
        const RADIUS_COVERAGE = 150; // meter, sesuai standar SNI 03-1745-2000
        let coverageLayer = L.layerGroup(); // hanya ditambahkan ke peta saat toggle aktif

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
                interactive: false
            }).addTo(map)
              .bindTooltip(`Zona Padat: ${zona.nama}`, { sticky: true });
        });

        fetch('/api/hidran')
            .then(response => response.json())
            .then(data => {
                data.forEach(hidran => {
                    const lat = parseFloat(hidran.lat);
                    const lng = parseFloat(hidran.lng);
                    const warna = warnaStatus[hidran.status] || '#52606D';

                    L.circleMarker([lat, lng], {
                        radius: 9,
                        fillColor: warna,
                        color: '#fff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.95
                    })
                    .addTo(map)
                    .bindPopup(`
                        <div class="popup-title">${hidran.nama_hidran}</div>
                        <span class="badge" style="background:${warna}">${hidran.status}</span><br>
                        <div style="margin-top:6px;">Debit Air: ${hidran.debit_air ?? '-'} L/menit</div>
                    `);

                    // Lingkaran coverage hanya untuk hidran berstatus Aktif
                    if (hidran.status === 'Aktif') {
                        L.circle([lat, lng], {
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
            .catch(error => console.error('Gagal mengambil data hidran:', error));

        // Fetch & tampilkan titik kebakaran (History & Active)
        const iconKebakaranActive = L.divIcon({
            html: '<div style="background:#DC2626;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(0,0,0,0.4);border:2px solid white;"><span style="transform:rotate(45deg);font-size:15px;">🔥</span></div>',
            className: '', iconSize: [30, 30], iconAnchor: [15, 30]
        });

        const iconKebakaranTercegah = L.divIcon({
            html: '<div style="background:#16A34A;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(0,0,0,0.4);border:2px solid white;"><span style="transform:rotate(45deg);font-size:15px;">🛡️</span></div>',
            className: '', iconSize: [30, 30], iconAnchor: [15, 30]
        });

        const iconKebakaranSelesai = L.divIcon({
            html: '<div style="background:#2563EB;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(0,0,0,0.4);border:2px solid white;"><span style="transform:rotate(45deg);font-size:15px;">✅</span></div>',
            className: '', iconSize: [30, 30], iconAnchor: [15, 30]
        });

        fetch('/api/kebakaran', { cache: 'no-store' })
            .then(res => res.json())
            .then(data => {
                data.forEach(k => {
                    const lat = parseFloat(k.lat);
                    const lng = parseFloat(k.lng);
                    if (isNaN(lat) || isNaN(lng)) return;

                    let icon = iconKebakaranActive;
                    let badgeWarna = '#DC2626';
                    if (k.status === 'Sudah Dicegah') { icon = iconKebakaranTercegah; badgeWarna = '#16A34A'; }
                    if (k.status === 'Sudah Dipadamkan') { icon = iconKebakaranSelesai; badgeWarna = '#2563EB'; }

                    L.marker([lat, lng], { icon: icon })
                        .addTo(map)
                        .bindPopup(`
                            <div class="popup-title">🔒 ${k.nama_lokasi}</div>
                            <span class="badge" style="background:${badgeWarna}">${k.status}</span><br>
                            <div style="font-size:11px;color:#64748B;margin-top:6px;">Waktu: ${new Date(k.created_at).toLocaleString('id-ID')}</div>
                        `);
                });
            })
            .catch(err => console.error('Gagal memuat data kebakaran:', err));

        // Toggle tampil/sembunyi coverage area
        document.getElementById('toggleCoverage').addEventListener('change', function (e) {
            if (e.target.checked) {
                coverageLayer.addTo(map);
            } else {
                map.removeLayer(coverageLayer);
            }
        });

        // Marker Damkar
        const iconDamkar = L.divIcon({
            html: '<div style="background:#B91C1C;width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(185,28,28,0.4);border:2px solid white;"><span style="font-size:18px;">🚒</span></div>',
            className: '', iconSize: [34, 34], iconAnchor: [17, 17]
        });

        L.marker([-6.8485, 107.9290], { icon: iconDamkar })
            .addTo(map)
            .bindPopup(`
                <div class="popup-title" style="font-size:14px;color:#B91C1C;margin-bottom:4px;">Dinas Pemadam Kebakaran dan Penyelamatan</div>
                <div style="font-size:12px;font-weight:600;margin-bottom:4px;">Kabupaten Sumedang</div>
                <div style="font-size:11px;color:#475569;line-height:1.4;">Jl. Prabu Gajah Agung No.305, Situ,<br>Kec. Sumedang Utara, Kabupaten Sumedang,<br>Jawa Barat 45621</div>
            `);
    </script>
@include('_faq_modal')
</body>
</html>
