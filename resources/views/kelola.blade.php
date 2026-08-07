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

        /* Navbar */
        .navbar {
            background: var(--merah);
            color: var(--white);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 1200;
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; }
        .navbar-brand .icon { font-size: 24px; }
        .navbar-brand .text { line-height: 1.1; }
        .navbar-brand .title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 17px; letter-spacing: 0.5px; }
        .navbar-brand .subtitle { font-size: 11px; opacity: 0.85; }
        .navbar-links { display: flex; align-items: center; gap: 6px; }
        .navbar-links a {
            color: var(--white);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .navbar-links a:hover { background: rgba(255,255,255,0.18); }
        .navbar-links a.active { background: var(--white); color: var(--merah); font-weight: 700; }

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
    </style>
</head>
<body>
    <!-- NAVBAR -->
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
            <a href="/peta">Peta Sebaran</a>
            <a href="/cari-terdekat">Cari Terdekat</a>
            <a href="/kelola" class="active">Kelola Data</a>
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
                <input type="text" id="nama_hidran" placeholder="Contoh: Hidran Jl. Prabu Geusan Ulun">
            </div>

            <div class="form-grid">
                <div>
                    <label>Status</label>
                    <select id="status">
                        <option value="Aktif">Aktif</option>
                        <option value="Rusak">Rusak</option>
                        <option value="Perbaikan">Perbaikan</option>
                    </select>
                </div>

                <div>
                    <label>Debit (L/mnt)</label>
                    <input type="number" id="debit_air" placeholder="Contoh: 500">
                </div>
            </div>

            <div class="form-grid">
                <div>
                    <label>Latitude</label>
                    <input type="text" id="lat" placeholder="-6.84xxxx" readonly>
                </div>
                <div>
                    <label>Longitude</label>
                    <input type="text" id="lng" placeholder="107.92xxxx" readonly>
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

        function muatData() {
            fetch(API_URL)
                .then(res => res.json())
                .then(data => {
                    dataHidranGlobal = data;
                    renderMapMarkers(data);
                    renderTabel(data);
                })
                .catch(err => console.error('Gagal memuat data:', err));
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
                status: document.getElementById('status').value,
                debit_air: document.getElementById('debit_air').value,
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
            document.getElementById('status').value = h.status;
            document.getElementById('debit_air').value = h.debit_air ?? '';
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
            document.getElementById('status').value = 'Aktif';
            document.getElementById('debit_air').value = '';
            document.getElementById('lat').value = '';
            document.getElementById('lng').value = '';
            if (pickerMarker) { pickMap.removeLayer(pickerMarker); pickerMarker = null; }
        }

        muatData();
    </script>
</body>
</html>