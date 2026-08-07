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

        /* Navbar */
        .navbar {
            background: var(--merah);
            color: var(--white);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            position: relative;
            z-index: 1100;
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; }
        .navbar-brand .icon { font-size: 22px; }
        .navbar-brand .text { line-height: 1.1; }
        .navbar-brand .title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 16px; }
        .navbar-brand .subtitle { font-size: 11px; opacity: 0.85; }
        .navbar-links { display: flex; gap: 6px; }
        .navbar-links a {
            color: var(--white);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 6px;
            transition: background 0.15s;
        }
        .navbar-links a:hover { background: rgba(255,255,255,0.15); }
        .navbar-links a.active { background: var(--white); color: var(--merah); font-weight: 600; }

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
            <span class="icon">🚒</span>
            <div class="text">
                <div class="title">SIGADAM</div>
                <div class="subtitle">SIG Hidran — Damkar Kab. Sumedang</div>
            </div>
        </div>
        <div class="navbar-links">
            <a href="/">Beranda</a>
            <a href="/peta" class="active">Peta Sebaran</a>
            <a href="/cari-terdekat">Cari Terdekat</a>
            <a href="/kelola">Kelola Data</a>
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

        // Toggle tampil/sembunyi coverage area
        document.getElementById('toggleCoverage').addEventListener('change', function (e) {
            if (e.target.checked) {
                coverageLayer.addTo(map);
            } else {
                map.removeLayer(coverageLayer);
            }
        });
    </script>
</body>
</html>