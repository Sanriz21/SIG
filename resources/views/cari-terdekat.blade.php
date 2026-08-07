<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cari Hidran Terdekat — SIGADAM Sumedang</title>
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
        body { margin: 0; font-family: 'Inter', sans-serif; background: var(--bg); color: var(--abu-gelap); }

        .navbar {
            background: var(--merah); color: var(--white); padding: 14px 24px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15); position: relative; z-index: 1100;
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; }
        .navbar-brand .icon { font-size: 22px; }
        .navbar-brand .title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 16px; }
        .navbar-brand .subtitle { font-size: 11px; opacity: 0.85; }
        .navbar-links { display: flex; gap: 6px; }
        .navbar-links a {
            color: var(--white); text-decoration: none; font-size: 13px; font-weight: 500;
            padding: 8px 14px; border-radius: 6px; transition: background 0.15s;
        }
        .navbar-links a:hover { background: rgba(255,255,255,0.15); }
        .navbar-links a.active { background: var(--white); color: var(--merah); font-weight: 600; }

        .layout { display: flex; height: calc(100vh - 58px); }
        .sidebar {
            width: 340px; background: var(--white); padding: 20px;
            overflow-y: auto; box-shadow: 2px 0 10px rgba(0,0,0,0.05); z-index: 500;
        }
        .sidebar h2 { font-family: 'Poppins', sans-serif; font-size: 16px; margin: 0 0 6px; }
        .sidebar .desc { font-size: 12.5px; color: var(--abu); margin: 0 0 16px; line-height: 1.5; }

        .status-box {
            background: #FEF3C7; border-left: 4px solid var(--kuning);
            padding: 10px 12px; border-radius: 8px; font-size: 12.5px; margin-bottom: 16px;
            color: #92400E;
        }
        .status-box.ready { background: #DCFCE7; border-left-color: var(--hijau); color: #166534; }

        .toggle-row {
            display: flex; align-items: center; justify-content: space-between;
            background: #F7F7F8; padding: 10px 12px; border-radius: 8px;
            font-size: 12.5px; font-weight: 600; margin-bottom: 16px;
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
            margin-bottom: 10px; position: relative;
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

        .btn-reset {
            width: 100%; margin-top: 8px; padding: 10px; border: none; border-radius: 8px;
            background: #E4E7EB; color: var(--abu-gelap); font-weight: 600; cursor: pointer; font-size: 13px;
        }
        .btn-reset:hover { background: #D2D6DB; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <span class="icon">🚒</span>
            <div>
                <div class="title">SIGADAM</div>
                <div class="subtitle">SIG Hidran — Damkar Kab. Sumedang</div>
            </div>
        </div>
        <div class="navbar-links">
            <a href="/">Beranda</a>
            <a href="/peta">Peta Sebaran</a>
            <a href="/cari-terdekat" class="active">Cari Terdekat</a>
            <a href="/kelola">Kelola Data</a>
        </div>
    </nav>

    <div class="layout">
        <div class="sidebar">
            <h2>🔎 Cari Hidran Terdekat</h2>
            <p class="desc">Klik lokasi kejadian kebakaran pada peta untuk menemukan 5 hidran terdekat beserta jaraknya.</p>

            <div class="status-box" id="statusBox">
                📍 Klik di peta untuk mulai mencari
            </div>

            <div class="toggle-row">
                <span>Tampilkan Coverage Area (150m)</span>
                <label class="switch">
                    <input type="checkbox" id="toggleCoverage">
                    <span class="slider"></span>
                </label>
            </div>

            <div id="hasilList"></div>

            <button class="btn-reset" id="btnReset" style="display:none;" onclick="resetPencarian()">Reset Pencarian</button>
        </div>

        <div id="map"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const warnaStatus = { Aktif: '#16A34A', Rusak: '#DC2626', Perbaikan: '#F0A202' };
        const map = L.map('map').setView([-6.8404, 107.9227], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Ikon khusus buat titik kejadian
        const iconKejadian = L.divIcon({
            html: '<div style="background:#C1272D;width:30px;height:30px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,0.4);border:2px solid white;"><span style="transform:rotate(45deg);font-size:16px;">🔥</span></div>',
            className: '',
            iconSize: [30, 30],
            iconAnchor: [15, 30]
        });

        let markerKejadian = null;
        let markerHidranLayer = L.layerGroup().addTo(map);
        let garisLayer = L.layerGroup().addTo(map);
        let coverageLayer = L.layerGroup(); // hanya ditambahkan ke peta saat toggle aktif
        const RADIUS_COVERAGE = 150; // meter, sesuai standar SNI 03-1745-2000

        // Muat semua hidran aktif buat lingkaran coverage (dimuat langsung saat halaman dibuka)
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

        map.on('click', function (e) {
            cariHidranTerdekat(e.latlng.lat, e.latlng.lng);
        });

        function cariHidranTerdekat(lat, lng) {
            // Reset layer lama
            markerHidranLayer.clearLayers();
            garisLayer.clearLayers();
            if (markerKejadian) map.removeLayer(markerKejadian);

            // Tandai titik kejadian
            markerKejadian = L.marker([lat, lng], { icon: iconKejadian }).addTo(map)
                .bindPopup('<strong>Titik Kejadian</strong>').openPopup();

            document.getElementById('statusBox').className = 'status-box';
            document.getElementById('statusBox').innerText = '⏳ Mencari hidran terdekat...';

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
            const statusBox = document.getElementById('statusBox');
            const hasilList = document.getElementById('hasilList');
            const btnReset = document.getElementById('btnReset');

            if (data.length === 0) {
                statusBox.className = 'status-box';
                statusBox.innerText = '⚠️ Belum ada data hidran di sistem.';
                return;
            }

            statusBox.className = 'status-box ready';
            statusBox.innerText = `✅ Ditemukan ${data.length} hidran terdekat`;
            btnReset.style.display = 'block';

            hasilList.innerHTML = '';

            data.forEach((h, index) => {
                const warna = warnaStatus[h.status] || '#52606D';
                const jarakTampil = h.jarak_meter >= 1000
                    ? (h.jarak_meter / 1000).toFixed(2) + ' km'
                    : h.jarak_meter + ' m';

                // Marker hidran
                L.circleMarker([h.lat, h.lng], {
                    radius: 8, fillColor: warna, color: '#fff', weight: 2, opacity: 1, fillOpacity: 0.95
                }).addTo(markerHidranLayer)
                  .bindPopup(`<strong>#${index + 1} ${h.nama_hidran}</strong><br>Jarak: ${jarakTampil}`);

                // Garis penghubung
                L.polyline([[latAsal, lngAsal], [h.lat, h.lng]], {
                    color: index === 0 ? '#C1272D' : '#9CA3AF',
                    weight: index === 0 ? 3 : 1.5,
                    dashArray: index === 0 ? null : '5,5'
                }).addTo(garisLayer);

                // Card hasil di sidebar
                hasilList.innerHTML += `
                    <div class="result-card ${index === 0 ? 'rank-1' : ''}">
                        <span class="result-rank">#${index + 1}</span>
                        <div class="result-name">${h.nama_hidran}</div>
                        <div class="result-meta">
                            <span class="badge" style="background:${warna}">${h.status}</span>
                            <span class="result-jarak">${jarakTampil}</span>
                        </div>
                    </div>`;
            });

            // Zoom biar semua titik kelihatan
            const group = new L.featureGroup([markerKejadian, ...markerHidranLayer.getLayers()]);
            map.fitBounds(group.getBounds().pad(0.3));
        }

        function resetPencarian() {
            markerHidranLayer.clearLayers();
            garisLayer.clearLayers();
            if (markerKejadian) { map.removeLayer(markerKejadian); markerKejadian = null; }
            document.getElementById('hasilList').innerHTML = '';
            document.getElementById('btnReset').style.display = 'none';
            document.getElementById('statusBox').className = 'status-box';
            document.getElementById('statusBox').innerText = '📍 Klik di peta untuk mulai mencari';
        }
    </script>
</body>
</html>