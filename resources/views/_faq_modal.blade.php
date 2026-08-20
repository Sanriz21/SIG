{{-- ══════════════════════════════════════════════════════════════════
     MODAL FAQ GLOBAL — Include di setiap halaman sebelum </body>
     Dipanggil dengan: openFaqModal() / closeFaqModal()
     Ikon ? di navbar memanggil: onclick="openFaqModal(); return false;"
════════════════════════════════════════════════════════════════════ --}}

<!-- FAQ Modal Overlay -->
<div id="faqModal" style="
    display:none; position:fixed; inset:0; z-index:99999;
    background:rgba(15,23,42,0.65); backdrop-filter:blur(6px);
    -webkit-backdrop-filter:blur(6px);
    animation: faqFadeIn .25s ease;
" onclick="if(event.target===this) closeFaqModal()">

    <!-- Modal Container -->
    <div style="
        position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);
        width:min(720px, 96vw); max-height:90vh;
        background:#fff; border-radius:20px;
        box-shadow:0 32px 80px rgba(0,0,0,.35);
        display:flex; flex-direction:column; overflow:hidden;
        animation: faqSlideUp .3s cubic-bezier(.16,1,.3,1);
    ">
        <!-- Header -->
        <div style="
            background:linear-gradient(135deg,#1E3A8A,#2563EB);
            padding:20px 24px; display:flex; align-items:center; justify-content:space-between;
            flex-shrink:0;
        ">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="
                    width:40px;height:40px;border-radius:12px;
                    background:rgba(255,255,255,.15);
                    display:flex;align-items:center;justify-content:center;
                    font-size:20px;font-weight:900;color:white;
                ">?</div>
                <div>
                    <div style="color:white;font-weight:700;font-size:16px;font-family:'Poppins',sans-serif;">Pertanyaan yang Sering Diajukan</div>
                    <div style="color:rgba(255,255,255,.7);font-size:12px;">SIGADAM — Sistem Informasi Geografis Hidran</div>
                </div>
            </div>
            <button onclick="closeFaqModal()" style="
                background:rgba(255,255,255,.15); border:none; color:white;
                width:32px;height:32px;border-radius:8px; cursor:pointer;
                font-size:18px; display:flex;align-items:center;justify-content:center;
                transition:background .15s;
            " onmouseover="this.style.background='rgba(255,255,255,.25)'" onmouseout="this.style.background='rgba(255,255,255,.15)'">&times;</button>
        </div>

        <!-- Search Bar -->
        <div style="padding:16px 24px 0; flex-shrink:0; background:#fff;">
            <div style="position:relative;">
                <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94A3B8;font-size:15px;">🔍</span>
                <input id="faqModalSearch" type="text" placeholder="Cari pertanyaan..." oninput="filterFaqModal(this.value)"
                    style="
                        width:100%; padding:10px 14px 10px 38px;
                        border:1.5px solid #E2E8F0; border-radius:10px;
                        font-size:13.5px; font-family:inherit; color:#1E293B;
                        outline:none; transition:border .2s; box-sizing:border-box;
                    "
                    onfocus="this.style.borderColor='#2563EB'" onblur="this.style.borderColor='#E2E8F0'">
            </div>
        </div>

        <!-- Category Tabs -->
        <div style="padding:12px 24px 0; display:flex; gap:6px; flex-wrap:wrap; flex-shrink:0; background:#fff;">
            <button class="faq-modal-tab active" onclick="filterFaqModalCat('semua',this)">Semua</button>
            <button class="faq-modal-tab" onclick="filterFaqModalCat('umum',this)">ℹ️ Umum</button>
            <button class="faq-modal-tab" onclick="filterFaqModalCat('peta',this)">🗺️ Peta & Hidran</button>
            <button class="faq-modal-tab" onclick="filterFaqModalCat('kejadian',this)">🔥 Kejadian</button>
            <button class="faq-modal-tab" onclick="filterFaqModalCat('laporan',this)">📋 Laporan</button>
            <button class="faq-modal-tab" onclick="filterFaqModalCat('akun',this)">🔐 Akun</button>
        </div>

        <!-- Scrollable Content -->
        <div style="overflow-y:auto; padding:16px 24px 24px; flex:1;" id="faqModalContent">
            <div id="faqModalNoResult" style="display:none;text-align:center;padding:32px;color:#94A3B8;font-size:13px;">
                Tidak ada pertanyaan yang cocok. Coba kata kunci lain.
            </div>

            <!-- ══ UMUM ══ -->
            <div class="faqm-group" data-group="umum">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;margin:12px 0 8px;">ℹ️ Informasi Umum</div>

                <div class="faqm-item" data-cat="umum" data-q="apa itu sigadam">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Apa itu SIGADAM?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p><strong>SIGADAM</strong> (Sistem Informasi Geografis Hidran) adalah platform berbasis web untuk Dinas Pemadam Kebakaran Kabupaten Sumedang. Sistem ini membantu petugas memetakan hidran, menemukan hidran terdekat saat kebakaran, serta mengelola laporan insiden secara digital.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="umum" data-q="siapa yang bisa menggunakan sigadam akses">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Siapa yang dapat menggunakan SIGADAM?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>SIGADAM memiliki dua tingkat akses:<br>
                        • <strong>Publik (tanpa login):</strong> Beranda, Peta, Dasbor, dan Tentukan Titik Kejadian.<br>
                        • <strong>Petugas (login diperlukan):</strong> Kelola Data, Pusat Panggilan, dan seluruh modul pelaporan.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="umum" data-q="browser yang didukung chrome firefox">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Browser apa yang direkomendasikan?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>SIGADAM berjalan optimal di: ✅ Google Chrome (direkomendasikan), ✅ Mozilla Firefox, ✅ Microsoft Edge. Pastikan JavaScript aktif agar peta dan fitur interaktif berfungsi.</p>
                    </div>
                </div>
            </div>

            <!-- ══ PETA & HIDRAN ══ -->
            <div class="faqm-group" data-group="peta">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;margin:16px 0 8px;">🗺️ Peta & Data Hidran</div>

                <div class="faqm-item" data-cat="peta" data-q="cara menambah hidran baru kelola data">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Bagaimana cara menambah data hidran baru?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Login → buka <strong>Kelola Data</strong> → klik titik lokasi di peta → isi nama, jenis, kondisi hidran → klik <strong>💾 Simpan Data</strong>. Koordinat otomatis terisi saat Anda mengklik peta.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="peta" data-q="arti warna marker hidran hijau merah kuning peta">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Apa arti warna marker hidran di peta?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>🟢 <strong>Hijau</strong> — Hidran Aktif &amp; siap digunakan<br>
                        🔴 <strong>Merah</strong> — Hidran Rusak, tidak dapat digunakan<br>
                        🟡 <strong>Kuning</strong> — Hidran dalam proses Perbaikan<br>
                        Prioritaskan marker hijau saat merespons kejadian.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="peta" data-q="cara edit hapus data hidran">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Bagaimana cara mengedit atau menghapus data hidran?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Di halaman <strong>Kelola Data</strong>:<br>
                        • <strong>Edit:</strong> Klik ✏️ pada baris hidran → ubah data → simpan.<br>
                        • <strong>Hapus:</strong> Klik 🗑️ → konfirmasi. Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="peta" data-q="area padat penduduk polygon merah peta">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Apa maksud area berwarna merah di peta?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Area polygon merah transparan menandakan <strong>Zona Padat Penduduk</strong> seperti Talun, Panyingkiran, Cimanggung, dll. Jika titik kejadian berada di dalam zona ini, sistem akan menampilkan peringatan otomatis agar petugas meningkatkan kesiapsiagaan.</p>
                    </div>
                </div>
            </div>

            <!-- ══ KEJADIAN ══ -->
            <div class="faqm-group" data-group="kejadian">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;margin:16px 0 8px;">🔥 Penanganan Kejadian</div>

                <div class="faqm-item" data-cat="kejadian" data-q="alur penanganan kejadian kebakaran sigadam">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Bagaimana alur penanganan kejadian kebakaran?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>1️⃣ <strong>Tentukan Titik</strong> — Klik lokasi kebakaran di peta<br>
                        2️⃣ <strong>Kunci Lokasi</strong> — Pilih "Ya, Kunci Lokasi"<br>
                        3️⃣ <strong>Lanjut ke Pusat Panggilan</strong> — Koordinat otomatis terbawa<br>
                        4️⃣ <strong>Isi Form</strong> — Nama pelapor, nomor HP, jenis objek<br>
                        5️⃣ <strong>Buat Laporan</strong> — Data masuk ke Kelola Data<br>
                        6️⃣ <strong>Selesaikan</strong> — Update status → data masuk History</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="kejadian" data-q="kunci lokasi lock titik kejadian koordinat">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Apa itu "Kunci Lokasi" dan bagaimana cara kerjanya?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Setelah mengklik peta, muncul konfirmasi modal. Pilih <strong>"Ya, Kunci Lokasi (Buat Insiden)"</strong> untuk menyimpan koordinat secara permanen di sesi browser. Marker berubah menjadi 🔒. Koordinat ini otomatis terbawa ke halaman Pusat Panggilan.</p>
                        <p>Pilih <strong>"Tidak, Hanya Cari Hidran"</strong> jika hanya ingin melihat hidran terdekat tanpa membuat insiden resmi.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="kejadian" data-q="pencarian hidran terdekat tidak muncul">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Mengapa daftar hidran terdekat tidak muncul?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Kemungkinan penyebab:<br>
                        • Belum ada data hidran di database<br>
                        • Semua hidran memiliki koordinat tidak valid<br>
                        • Koneksi internet terputus<br>
                        Pastikan admin sudah menginput data hidran dengan koordinat yang valid di halaman Kelola Data.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="kejadian" data-q="routing rute jalan osrm hidran terdekat jarak waktu">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Bagaimana fitur Routing ke Hidran bekerja?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Setelah titik kejadian ditentukan, sistem otomatis menggambar <strong>rute jalan nyata</strong> (bukan garis lurus) dari lokasi kebakaran ke hidran terdekat (#1) menggunakan engine <strong>OSRM</strong> dengan profil kendaraan mobil.</p>
                        <p>Sistem menampilkan <strong>jarak tempuh aktual (km)</strong> dan <strong>estimasi waktu (~mnt)</strong>. Untuk hidran #2 dan seterusnya, klik tombol <strong>"🛣️ Rute Jalan Kesini"</strong> untuk menghitung rute alternatif.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="kejadian" data-q="koordinat call center sudah terisi otomatis">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Mengapa koordinat di Pusat Panggilan sudah terisi otomatis?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Saat Anda mengunci lokasi di halaman <strong>Laporan Kejadian</strong>, koordinat disimpan sementara di sesi browser (<em>sessionStorage</em>). Ketika halaman Pusat Panggilan dibuka, sistem membaca koordinat itu secara otomatis.</p>
                        <p>Jika ingin mengubah titik, klik <strong>"Hapus Titik Koordinat"</strong> di halaman Pusat Panggilan untuk mereset.</p>
                    </div>
                </div>
            </div>

            <!-- ══ LAPORAN ══ -->
            <div class="faqm-group" data-group="laporan">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;margin:16px 0 8px;">📋 Laporan & History</div>

                <div class="faqm-item" data-cat="laporan" data-q="cara cetak laporan pdf kejadian">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Bagaimana cara mencetak laporan PDF?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Buka <strong>Kelola Data</strong> → scroll ke bagian <strong>"History Laporan"</strong> → klik tombol <strong>🖨️ Cetak</strong> pada baris kejadian → halaman preview terbuka di tab baru → klik <strong>"Cetak / Simpan PDF"</strong>.</p>
                        <p>Tombol cetak hanya tersedia di bagian History (laporan yang sudah selesai).</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="laporan" data-q="gagal menyimpan laporan error nomor laporan">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Muncul pesan "Gagal menyimpan laporan". Apa penyebabnya?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Penyebab umum:<br>
                        • <strong>Nomor laporan duplikat</strong> — gunakan nomor yang berbeda atau kosongkan.<br>
                        • <strong>Format tanggal tidak valid</strong> — periksa isian tanggal kejadian.<br>
                        • <strong>Koneksi terputus</strong> — refresh halaman lalu ulangi.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="laporan" data-q="update status kejadian dalam proses selesai dipadamkan">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Bagaimana cara memperbarui status kejadian?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Di halaman <strong>Kelola Data</strong>, kolom <strong>"Aksi Status"</strong> memiliki dropdown:<br>
                        🚨 Dalam Proses | 🛡️ Sudah Dicegah | ✅ Selesai Dipadamkan<br>
                        Pilih status yang sesuai — tersimpan otomatis. Setelah laporan diisi lengkap, data berpindah ke tabel <strong>History</strong>.</p>
                    </div>
                </div>
            </div>

            <!-- ══ AKUN ══ -->
            <div class="faqm-group" data-group="akun">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:#94A3B8;margin:16px 0 8px;">🔐 Akun & Akses</div>

                <div class="faqm-item" data-cat="akun" data-q="cara login masuk sigadam email password">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Bagaimana cara masuk ke SIGADAM?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Klik tombol <strong>Masuk</strong> di pojok kanan atas navbar → masukkan email dan password → klik <strong>Masuk</strong>. Setelah berhasil, menu Kelola Data dan Pusat Panggilan akan muncul.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="akun" data-q="lupa password akun reset">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Bagaimana jika lupa password akun?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Fitur lupa password belum tersedia mandiri. Hubungi <strong>administrator sistem</strong> atau penanggung jawab IT Dinas Pemadam Kebakaran Kabupaten Sumedang untuk reset password secara manual.</p>
                    </div>
                </div>

                <div class="faqm-item" data-cat="akun" data-q="diarahkan ke login kelola data akses ditolak">
                    <button class="faqm-q" onclick="toggleFaqModal(this)">
                        <span>Saya diarahkan ke halaman Masuk saat akses Kelola Data. Mengapa?</span>
                        <svg class="faqm-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                    </button>
                    <div class="faqm-a">
                        <p>Halaman <strong>Kelola Data</strong> dan <strong>Pusat Panggilan</strong> hanya dapat diakses petugas yang sudah login. Ini adalah fitur keamanan untuk mencegah perubahan data oleh pihak yang tidak berwenang. Silakan login menggunakan akun petugas Anda.</p>
                    </div>
                </div>
            </div>

            <!-- CTA Hubungi -->
            <div style="
                margin-top:20px; padding:16px; border-radius:12px;
                background:linear-gradient(135deg,#1E3A8A,#2563EB);
                display:flex; align-items:center; gap:12px;
            ">
                <div style="font-size:24px;">💬</div>
                <div style="flex:1;">
                    <div style="color:white;font-weight:700;font-size:13.5px;">Masih Ada Pertanyaan?</div>
                    <div style="color:rgba(255,255,255,.75);font-size:12px;">Hubungi tim kami via WhatsApp untuk bantuan langsung</div>
                </div>
                <a href="https://wa.me/6282111124802" target="_blank" style="
                    background:white; color:#1E3A8A; padding:8px 14px;
                    border-radius:8px; font-size:12px; font-weight:700;
                    text-decoration:none; white-space:nowrap;
                    transition:opacity .15s;
                " onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">Chat WhatsApp</a>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes faqFadeIn { from{opacity:0} to{opacity:1} }
    @keyframes faqSlideUp { from{opacity:0;transform:translate(-50%,-44%)} to{opacity:1;transform:translate(-50%,-50%)} }

    .faq-modal-tab {
        padding: 5px 12px; border-radius: 20px; border: 1.5px solid #E2E8F0;
        background: transparent; color: #64748B; font-size: 12px; font-weight: 600;
        cursor: pointer; font-family: inherit; transition: all .15s;
    }
    .faq-modal-tab:hover { background: #F1F5F9; color: #1E293B; }
    .faq-modal-tab.active { background: #1E3A8A; color: white; border-color: #1E3A8A; }

    .faqm-item { border-bottom: 1px solid #F1F5F9; }
    .faqm-q {
        width: 100%; background: transparent; border: none;
        padding: 12px 0; display: flex; align-items: center; justify-content: space-between;
        gap: 12px; cursor: pointer; text-align: left; font-family: inherit;
        font-size: 13.5px; font-weight: 600; color: #1E293B; transition: color .15s;
    }
    .faqm-q:hover { color: #2563EB; }
    .faqm-arrow { flex-shrink: 0; color: #94A3B8; transition: transform .25s; }
    .faqm-item.open .faqm-arrow { transform: rotate(180deg); }
    .faqm-item.open .faqm-q { color: #2563EB; }

    .faqm-a {
        max-height: 0; overflow: hidden;
        transition: max-height .3s ease, padding .2s ease;
        font-size: 13px; color: #475569; line-height: 1.7;
    }
    .faqm-a p { margin: 0 0 8px; }
    .faqm-a p:last-child { margin-bottom: 12px; }
    .faqm-item.open .faqm-a { max-height: 600px; }

    /* Scrollbar dalam modal */
    #faqModalContent::-webkit-scrollbar { width: 5px; }
    #faqModalContent::-webkit-scrollbar-track { background: transparent; }
    #faqModalContent::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 99px; }

    /* Tombol ? di navbar */
    .faq-question-btn {
        width: 34px !important; height: 34px !important;
        padding: 0 !important;
        display: flex !important; align-items: center !important; justify-content: center !important;
        border-radius: 50% !important;
        font-weight: 800 !important; font-size: 17px !important;
        margin-left: 4px !important;
        border: 2px solid transparent !important;
        transition: all .2s !important;
    }
    .faq-question-btn:hover {
        background: #1E3A8A !important;
        color: white !important;
        border-color: #1E3A8A !important;
    }
</style>

<script>
    function openFaqModal() {
        const modal = document.getElementById('faqModal');
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
        // Reset search & filter
        document.getElementById('faqModalSearch').value = '';
        filterFaqModal('');
        filterFaqModalCat('semua', document.querySelector('.faq-modal-tab'));
    }

    function closeFaqModal() {
        document.getElementById('faqModal').style.display = 'none';
        document.body.style.overflow = '';
    }

    // Tutup dengan Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeFaqModal();
    });

    function toggleFaqModal(btn) {
        const item = btn.closest('.faqm-item');
        const isOpen = item.classList.contains('open');
        document.querySelectorAll('#faqModal .faqm-item.open').forEach(el => el.classList.remove('open'));
        if (!isOpen) item.classList.add('open');
    }

    function filterFaqModal(query) {
        const q = query.toLowerCase().trim();
        let visible = 0;
        document.querySelectorAll('#faqModal .faqm-item').forEach(item => {
            const text = (item.dataset.q + ' ' + item.querySelector('.faqm-q span').textContent + ' ' + (item.querySelector('.faqm-a') ? item.querySelector('.faqm-a').textContent : '')).toLowerCase();
            const show = !q || text.includes(q);
            item.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        document.querySelectorAll('#faqModal .faqm-group').forEach(group => {
            const hasVisible = [...group.querySelectorAll('.faqm-item')].some(i => i.style.display !== 'none');
            group.style.display = hasVisible ? '' : 'none';
        });
        document.getElementById('faqModalNoResult').style.display = visible === 0 ? 'block' : 'none';
    }

    function filterFaqModalCat(cat, btn) {
        // Update active tab
        document.querySelectorAll('.faq-modal-tab').forEach(t => t.classList.remove('active'));
        if (btn) btn.classList.add('active');

        document.querySelectorAll('#faqModal .faqm-item').forEach(item => {
            item.style.display = (cat === 'semua' || item.dataset.cat === cat) ? '' : 'none';
        });
        document.querySelectorAll('#faqModal .faqm-group').forEach(group => {
            const hasVisible = [...group.querySelectorAll('.faqm-item')].some(i => i.style.display !== 'none');
            group.style.display = hasVisible ? '' : 'none';
        });
        // Reset search
        document.getElementById('faqModalSearch').value = '';
        document.getElementById('faqModalNoResult').style.display = 'none';
    }
</script>
