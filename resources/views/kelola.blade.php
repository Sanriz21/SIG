<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Data Hidran — SIGADAM Sumedang</title>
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
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; }
        .navbar-brand .icon { font-size: 22px; }
        .navbar-brand .text { line-height: 1.1; }
        .navbar-brand .title { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 16px; }
        .navbar-brand .subtitle { font-size: 11px; opacity: 0.85; }
        .navbar-links { display: flex; align-items: center; gap: 6px; }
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

        .page-header { padding: 24px 24px 0; }
        .page-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            margin: 0 0 4px;
            color: var(--abu-gelap);
        }
        .page-header p { margin: 0; color: var(--abu); font-size: 13px; }

        .container { display: flex; gap: 20px; flex-wrap: wrap; padding: 16px 24px 32px; }
        .form-box, .table-box {
            background: var(--white);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .form-box { flex: 1; min-width: 320px; }
        .table-box { flex: 2; min-width: 400px; }

        .form-box h3, .table-box h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            margin: 0 0 12px;
            color: var(--merah);
        }

        label { display: block; margin-top: 14px; font-size: 12.5px; font-weight: 600; color: var(--abu-gelap); }
        input, select {
            width: 100%; padding: 9px 10px; margin-top: 5px;
            border: 1px solid #D9DEE3; border-radius: 8px;
            font-family: 'Inter', sans-serif; font-size: 13.5px;
            transition: border-color 0.15s;
        }
        input:focus, select:focus { outline: none; border-color: var(--merah); }

        button {
            padding: 10px 18px; border: none; border-radius: 8px;
            cursor: pointer; font-weight: 600; font-size: 13.5px;
            font-family: 'Inter', sans-serif;
        }
        .btn-save { background: var(--merah); color: var(--white); }
        .btn-save:hover { background: var(--merah-dark); }
        .btn-cancel { background: #E4E7EB; color: var(--abu-gelap); margin-left: 8px; }
        .btn-cancel:hover { background: #D2D6DB; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 10px 8px; text-align: left; border-bottom: 1px solid #EEF0F2; }
        th { color: var(--abu); font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.03em; font-weight: 700; }
        tr:hover td { background: #FAFAFA; }

        .btn-edit, .btn-delete {
            border: none; padding: 5px 10px; border-radius: 6px;
            cursor: pointer; font-size: 12px; font-weight: 600;
        }
        .btn-edit { background: #FEF3C7; color: #92400E; }
        .btn-edit:hover { background: #FDE68A; }
        .btn-delete { background: #FEE2E2; color: #991B1B; margin-left: 6px; }
        .btn-delete:hover { background: #FECACA; }

        .badge {
            display: inline-block; padding: 3px 10px; border-radius: 999px;
            font-size: 11px; font-weight: 700; color: var(--white);
        }

        #pickMap { height: 190px; margin-top: 10px; border-radius: 10px; overflow: hidden; }
        .hint { font-size: 12px; color: var(--abu); margin-top: 12px; display: flex; align-items: center; gap: 4px; }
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
            <a href="/peta">Peta Sebaran</a>
            <a href="/cari-terdekat">Cari Terdekat</a>
            <a href="/kelola" class="active">Kelola Data</a>
        </div>
    </nav>

    <div class="page-header">
        <h1>Kelola Data Hidran</h1>
        <p>Tambah, ubah, atau hapus data titik hidran kebakaran.</p>
    </div>

    <div class="container">
        <div class="form-box">
            <h3 id="formTitle">Tambah Hidran Baru</h3>
            <input type="hidden" id="hidranId">

            <label>Nama Hidran</label>
            <input type="text" id="nama_hidran" placeholder="Contoh: Hidran Jl. Prabu Geusan Ulun">

            <label>Status</label>
            <select id="status">
                <option value="Aktif">Aktif</option>
                <option value="Rusak">Rusak</option>
                <option value="Perbaikan">Perbaikan</option>
            </select>

            <label>Debit Air (liter/menit)</label>
            <input type="number" id="debit_air" placeholder="Contoh: 500">

            <label>Latitude</label>
            <input type="text" id="lat" placeholder="Klik di peta bawah" readonly>

            <label>Longitude</label>
            <input type="text" id="lng" placeholder="Klik di peta bawah" readonly>

            <p class="hint">📍 Klik di peta untuk menentukan lokasi hidran</p>
            <div id="pickMap"></div>

            <div style="margin-top: 16px;">
                <button class="btn-save" onclick="simpanHidran()">Simpan</button>
                <button class="btn-cancel" onclick="resetForm()">Batal</button>
            </div>
        </div>

        <div class="table-box">
            <h3>Daftar Hidran</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama</th><th>Status</th><th>Debit</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelHidran"></tbody>
            </table>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const API_URL = '/api/hidran';
        const warnaStatus = { Aktif: '#16A34A', Rusak: '#DC2626', Perbaikan: '#F0A202' };

        const pickMap = L.map('pickMap').setView([-6.8404, 107.9227], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(pickMap);

        let pickerMarker = null;
        pickMap.on('click', function (e) {
            document.getElementById('lat').value = e.latlng.lat.toFixed(6);
            document.getElementById('lng').value = e.latlng.lng.toFixed(6);
            if (pickerMarker) pickMap.removeLayer(pickerMarker);
            pickerMarker = L.marker(e.latlng).addTo(pickMap);
        });

        function muatData() {
            fetch(API_URL)
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('tabelHidran');
                    tbody.innerHTML = '';
                    data.forEach(h => {
                        const warna = warnaStatus[h.status] || '#52606D';
                        tbody.innerHTML += `
                            <tr>
                                <td>${h.nama_hidran}</td>
                                <td><span class="badge" style="background:${warna}">${h.status}</span></td>
                                <td>${h.debit_air ?? '-'}</td>
                                <td>
                                    <button class="btn-edit" onclick='editHidran(${JSON.stringify(h)})'>Edit</button>
                                    <button class="btn-delete" onclick="hapusHidran(${h.id})">Hapus</button>
                                </td>
                            </tr>`;
                    });
                });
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
            .then(() => { resetForm(); muatData(); })
            .catch(err => alert('Gagal menyimpan data: ' + err));
        }

        function editHidran(h) {
            document.getElementById('formTitle').innerText = 'Edit Hidran';
            document.getElementById('hidranId').value = h.id;
            document.getElementById('nama_hidran').value = h.nama_hidran;
            document.getElementById('status').value = h.status;
            document.getElementById('debit_air').value = h.debit_air ?? '';
            document.getElementById('lat').value = h.lat;
            document.getElementById('lng').value = h.lng;

            if (pickerMarker) pickMap.removeLayer(pickerMarker);
            pickerMarker = L.marker([h.lat, h.lng]).addTo(pickMap);
            pickMap.setView([h.lat, h.lng], 15);
        }

        function hapusHidran(id) {
            if (!confirm('Yakin ingin menghapus data ini?')) return;
            fetch(`${API_URL}/${id}`, { method: 'DELETE' }).then(() => muatData());
        }

        function resetForm() {
            document.getElementById('formTitle').innerText = 'Tambah Hidran Baru';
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