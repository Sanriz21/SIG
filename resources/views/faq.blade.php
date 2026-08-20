<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ — SIGADAM Sumedang</title>
    <meta name="description" content="Pertanyaan Umum seputar SIGADAM — Sistem Informasi Geografis Hidran Dinas Pemadam Kebakaran Kabupaten Sumedang.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        :root {
            --merah: #DC2626;
            --merah-deep: #991B1B;
            --merah-light: #FEF2F2;
            --merah-border: #FECACA;
            --bg: #F8FAFC;
            --white: #FFFFFF;
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-muted: #94A3B8;
            --border: #E2E8F0;
            --card-shadow: 0 1px 3px rgba(0,0,0,0.07), 0 4px 12px rgba(0,0,0,0.05);
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .navbar {
            position: sticky; top: 0; z-index: 100;
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 32px; height: 64px;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }
        .navbar-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .navbar-brand .icon img { width: 36px; height: 36px; object-fit: contain; }
        .navbar-brand .title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 17px; font-weight: 800; color: var(--merah); letter-spacing: -0.3px; }
        .navbar-brand .subtitle { font-size: 11px; color: var(--text-muted); font-weight: 500; }
        .navbar-links { display: flex; align-items: center; gap: 4px; }
        .navbar-links a {
            text-decoration: none; padding: 7px 14px; border-radius: 999px;
            font-size: 13.5px; font-weight: 600; color: var(--text-secondary);
            transition: all 0.2s;
        }
        .navbar-links a:hover { background: #F1F5F9; color: var(--text-primary); }
        .navbar-links a.active {
            background: linear-gradient(135deg, #FEF2F2, #FFF5F5);
            color: var(--merah);
            border: 1px solid var(--merah-border);
            box-shadow: 0 2px 8px rgba(220,38,38,0.12);
        }

        /* ── HERO SECTION ── */
        .hero-faq {
            background: linear-gradient(135deg, #FFF5F5 0%, #FEF2F2 40%, #FFFBEB 100%);
            border-bottom: 1px solid var(--merah-border);
            padding: 72px 40px 64px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero-faq::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 30% 50%, rgba(220,38,38,0.06) 0%, transparent 70%),
                        radial-gradient(ellipse at 70% 50%, rgba(245,158,11,0.05) 0%, transparent 70%);
        }
        .hero-faq .badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: white; border: 1px solid var(--merah-border);
            color: var(--merah); border-radius: 999px;
            padding: 6px 16px; font-size: 12.5px; font-weight: 700;
            letter-spacing: 0.3px; margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(220,38,38,0.1);
        }
        .hero-faq h1 {
            font-size: clamp(28px, 5vw, 44px); font-weight: 800;
            color: var(--text-primary); line-height: 1.2; margin-bottom: 16px;
            letter-spacing: -1px;
        }
        .hero-faq h1 span { color: var(--merah); }
        .hero-faq p {
            font-size: 16px; color: var(--text-secondary); max-width: 540px; margin: 0 auto 32px;
            line-height: 1.7; font-weight: 500;
        }

        /* ── SEARCH ── */
        .search-wrapper {
            display: flex; justify-content: center; position: relative; z-index: 1;
        }
        .search-box {
            display: flex; align-items: center; gap: 10px;
            background: white; border: 1.5px solid var(--border); border-radius: 14px;
            padding: 12px 20px; width: 100%; max-width: 520px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .search-box:focus-within {
            border-color: var(--merah);
            box-shadow: 0 4px 20px rgba(220,38,38,0.12);
        }
        .search-box svg { color: var(--text-muted); flex-shrink: 0; }
        .search-box input {
            flex: 1; border: none; outline: none; font-family: inherit;
            font-size: 14.5px; font-weight: 500; color: var(--text-primary);
            background: transparent;
        }
        .search-box input::placeholder { color: var(--text-muted); }

        /* ── LAYOUT ── */
        .faq-layout {
            max-width: 900px; margin: 0 auto;
            padding: 56px 24px 80px;
        }

        /* ── CATEGORIES ── */
        .categories {
            display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 40px;
            justify-content: center;
        }
        .cat-btn {
            padding: 8px 18px; border-radius: 999px; font-size: 13px; font-weight: 600;
            cursor: pointer; border: 1.5px solid var(--border);
            background: white; color: var(--text-secondary);
            transition: all 0.2s; font-family: inherit;
        }
        .cat-btn:hover { border-color: var(--merah); color: var(--merah); background: var(--merah-light); }
        .cat-btn.active { background: var(--merah); color: white; border-color: var(--merah); box-shadow: 0 4px 12px rgba(220,38,38,0.25); }

        /* ── FAQ GROUP ── */
        .faq-group { margin-bottom: 40px; }
        .faq-group-title {
            display: flex; align-items: center; gap: 10px;
            font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px;
            color: var(--text-muted); margin-bottom: 16px; padding-bottom: 12px;
            border-bottom: 1px solid var(--border);
        }
        .faq-group-title .dot {
            width: 8px; height: 8px; border-radius: 50%; background: var(--merah);
            box-shadow: 0 0 0 3px rgba(220,38,38,0.15);
        }

        /* ── FAQ ITEM ── */
        .faq-item {
            background: white; border: 1px solid var(--border);
            border-radius: 14px; margin-bottom: 10px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .faq-item:hover { border-color: #CBD5E1; box-shadow: 0 4px 16px rgba(0,0,0,0.08); }
        .faq-item.open { border-color: var(--merah-border); box-shadow: 0 4px 20px rgba(220,38,38,0.08); }

        .faq-question {
            display: flex; justify-content: space-between; align-items: center;
            padding: 18px 22px; cursor: pointer; user-select: none; gap: 16px;
        }
        .faq-question-text {
            font-size: 14.5px; font-weight: 700; color: var(--text-primary);
            line-height: 1.4; flex: 1;
        }
        .faq-item.open .faq-question-text { color: var(--merah); }
        .faq-icon {
            width: 30px; height: 30px; border-radius: 50%; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            background: #F1F5F9; transition: all 0.3s;
        }
        .faq-item.open .faq-icon {
            background: var(--merah-light); transform: rotate(180deg);
        }
        .faq-icon svg { transition: all 0.3s; }
        .faq-item.open .faq-icon svg { color: var(--merah); }

        .faq-answer {
            max-height: 0; overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .faq-answer-inner {
            padding: 0 22px 20px;
            font-size: 14px; color: var(--text-secondary); line-height: 1.8;
            border-top: 1px solid var(--merah-border);
            padding-top: 16px;
        }
        .faq-answer-inner p + p { margin-top: 10px; }
        .faq-answer-inner ol, .faq-answer-inner ul { padding-left: 20px; margin-top: 8px; }
        .faq-answer-inner li { margin-bottom: 6px; }
        .faq-answer-inner strong { color: var(--text-primary); }
        .faq-answer-inner .highlight-box {
            background: var(--merah-light); border: 1px solid var(--merah-border);
            border-radius: 8px; padding: 12px 14px; margin-top: 12px; font-size: 13px;
        }
        .faq-answer-inner .step-badge {
            display: inline-block; background: var(--merah); color: white;
            border-radius: 50%; width: 20px; height: 20px; text-align: center;
            line-height: 20px; font-size: 11px; font-weight: 700; margin-right: 6px;
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center; padding: 60px 20px;
            display: none;
        }
        .empty-state.show { display: block; }
        .empty-state .icon { font-size: 48px; margin-bottom: 16px; }
        .empty-state h3 { font-size: 18px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px; }
        .empty-state p { color: var(--text-muted); font-size: 14px; }

        /* ── STILL CONFUSED ── */
        .contact-cta {
            background: linear-gradient(135deg, var(--merah), #B91C1C);
            border-radius: 20px; padding: 40px; text-align: center;
            color: white; margin-top: 56px;
            box-shadow: 0 8px 32px rgba(220,38,38,0.3);
            position: relative; overflow: hidden;
        }
        .contact-cta::before {
            content: '';
            position: absolute; top: -50%; right: -10%;
            width: 300px; height: 300px; border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }
        .contact-cta h3 { font-size: 22px; font-weight: 800; margin-bottom: 10px; }
        .contact-cta p { font-size: 14px; opacity: 0.85; margin-bottom: 24px; line-height: 1.6; max-width: 400px; margin-left: auto; margin-right: auto; }
        .contact-cta .btn-white {
            display: inline-flex; align-items: center; gap: 8px;
            background: white; color: var(--merah); padding: 12px 28px;
            border-radius: 999px; font-weight: 700; font-size: 14px;
            text-decoration: none; transition: all 0.2s;
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }
        .contact-cta .btn-white:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.2); }

        /* ── FOOTER ── */
        footer {
            text-align: center; padding: 28px 20px;
            border-top: 1px solid var(--border);
            color: var(--text-muted); font-size: 12.5px; background: white;
        }

        /* ── NO RESULTS ── */
        #noResults { display: none; text-align: center; padding: 60px 20px; }

        @media (max-width: 640px) {
            .navbar { padding: 0 16px; }
            .navbar-links { gap: 2px; }
            .navbar-links a { padding: 6px 10px; font-size: 12px; }
            .hero-faq { padding: 48px 20px 40px; }
            .faq-layout { padding: 40px 16px 60px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a class="navbar-brand" href="/">
        <span class="icon"><img src="/images/logo-sumedang.png" alt="Logo Sumedang"></span>
        <div>
            <div class="title">SIGADAM</div>
            <div class="subtitle">SIG Hidran — Damkar Kab. Sumedang</div>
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

<!-- HERO -->
<section class="hero-faq">
    <div class="badge">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Pusat Bantuan & FAQ
    </div>
    <h1>Pertanyaan yang Sering <span>Ditanyakan</span></h1>
    <p>Temukan jawaban atas pertanyaan seputar penggunaan SIGADAM — sistem informasi geografis hidran Damkar Kabupaten Sumedang.</p>

    <div class="search-wrapper">
        <div class="search-box">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" id="searchInput" placeholder="Cari pertanyaan… (mis: cara kunci lokasi, cetak PDF)" autocomplete="off">
        </div>
    </div>
</section>

<!-- FAQ CONTENT -->
<div class="faq-layout">

    <!-- CATEGORY FILTER -->
    <div class="categories" id="categoryBar">
        <button class="cat-btn active" data-cat="all">🗂️ Semua</button>
        <button class="cat-btn" data-cat="umum">ℹ️ Umum</button>
        <button class="cat-btn" data-cat="peta">🗺️ Peta & Hidran</button>
        <button class="cat-btn" data-cat="kejadian">🔥 Kejadian</button>
        <button class="cat-btn" data-cat="laporan">📋 Laporan</button>
        <button class="cat-btn" data-cat="akun">🔐 Akun</button>
    </div>

    <!-- NO RESULTS -->
    <div id="noResults">
        <div style="font-size:52px; margin-bottom:16px;">🔍</div>
        <h3 style="font-size:18px; font-weight:700; color:#0F172A; margin-bottom:8px;">Tidak ada hasil ditemukan</h3>
        <p style="color:#94A3B8; font-size:14px;">Coba kata kunci lain atau pilih kategori berbeda.</p>
    </div>

    <!-- ═══ UMUM ═══ -->
    <div class="faq-group" data-group="umum">
        <div class="faq-group-title"><div class="dot"></div> Informasi Umum</div>

        <div class="faq-item" data-cat="umum" data-q="apa itu sigadam">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Apa itu SIGADAM?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p><strong>SIGADAM</strong> (Sistem Informasi Geografis Hidran) adalah platform berbasis web yang dikembangkan untuk Dinas Pemadam Kebakaran dan Penyelamatan Kabupaten Sumedang.</p>
                    <p>Sistem ini membantu petugas dalam:</p>
                    <ul>
                        <li>Memetakan dan memantau kondisi seluruh hidran di wilayah Sumedang</li>
                        <li>Menemukan hidran terdekat saat terjadi kebakaran secara real-time</li>
                        <li>Mengelola laporan insiden kebakaran dari tahap Call Center hingga history akhir</li>
                        <li>Mencetak laporan resmi per kejadian dalam format PDF</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="umum" data-q="siapa yang bisa mengakses sigadam">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Siapa yang dapat menggunakan SIGADAM?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>SIGADAM memiliki dua tingkat akses:</p>
                    <ul>
                        <li><strong>Publik (tanpa login):</strong> Dapat mengakses Beranda, Peta Sebaran Hidran, dan fitur Tentukan Titik Kejadian untuk melihat jarak hidran terdekat.</li>
                        <li><strong>Petugas (login diperlukan):</strong> Dapat mengakses fitur Kelola Data, Call Center, dan seluruh modul pelaporan kejadian.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="umum" data-q="browser apa yang didukung">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Browser apa yang direkomendasikan untuk menggunakan SIGADAM?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>SIGADAM berjalan optimal di browser modern yang mendukung JavaScript dan fitur peta interaktif:</p>
                    <ul>
                        <li>✅ <strong>Google Chrome</strong> (versi 90+) — direkomendasikan</li>
                        <li>✅ <strong>Mozilla Firefox</strong> (versi 88+)</li>
                        <li>✅ <strong>Microsoft Edge</strong> (Chromium)</li>
                        <li>⚠️ Safari — mungkin ada perbedaan tampilan minor</li>
                    </ul>
                    <p>Pastikan JavaScript aktif di browser Anda agar peta dan fitur interaktif berfungsi dengan baik.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ PETA & HIDRAN ═══ -->
    <div class="faq-group" data-group="peta">
        <div class="faq-group-title"><div class="dot"></div> Peta & Data Hidran</div>

        <div class="faq-item" data-cat="peta" data-q="cara menambah hidran baru">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Bagaimana cara menambah data hidran baru?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>Untuk menambah hidran baru, ikuti langkah-langkah berikut:</p>
                    <ol>
                        <li>Login sebagai petugas dan buka menu <strong>Kelola Data</strong></li>
                        <li>Klik titik lokasi pada peta yang tersedia di bagian atas halaman</li>
                        <li>Form input akan otomatis terisi koordinat dari titik yang diklik</li>
                        <li>Isi data: Nama Hidran, Jenis, Kondisi, Debit Air, dan Keterangan</li>
                        <li>Klik tombol <strong>💾 Simpan Data</strong></li>
                    </ol>
                    <div class="highlight-box">
                        💡 <strong>Tips:</strong> Koordinat akan otomatis terisi saat Anda mengklik peta. Anda tidak perlu memasukkan Lat/Lng secara manual.
                    </div>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="peta" data-q="arti warna marker hidran di peta">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Apa arti warna marker hidran di peta?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>Setiap marker pada peta mewakili kondisi hidran:</p>
                    <ul>
                        <li>🟢 <strong>Hijau</strong> — Hidran dalam kondisi <strong>Aktif</strong> dan siap digunakan</li>
                        <li>🔴 <strong>Merah</strong> — Hidran dalam kondisi <strong>Rusak</strong> dan tidak dapat digunakan</li>
                        <li>🟡 <strong>Kuning/Oranye</strong> — Hidran sedang dalam proses <strong>Perbaikan</strong></li>
                    </ul>
                    <p>Selalu prioritaskan hidran berwarna hijau saat merespons kejadian kebakaran.</p>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="peta" data-q="cara edit atau hapus data hidran">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Bagaimana cara mengedit atau menghapus data hidran?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>Pengelolaan data hidran dilakukan di halaman <strong>Kelola Data</strong> (memerlukan login):</p>
                    <ul>
                        <li><strong>Edit:</strong> Klik tombol ✏️ <em>Edit</em> pada baris hidran yang ingin diubah. Form akan otomatis terisi data lama, lalu simpan perubahan.</li>
                        <li><strong>Hapus:</strong> Klik tombol 🗑️ <em>Hapus</em>, kemudian konfirmasi penghapusan. Tindakan ini tidak dapat dibatalkan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ KEJADIAN ═══ -->
    <div class="faq-group" data-group="kejadian">
        <div class="faq-group-title"><div class="dot"></div> Alur Penanganan Kejadian</div>

        <div class="faq-item" data-cat="kejadian" data-q="alur penanganan kejadian kebakaran">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Bagaimana alur penanganan kejadian kebakaran di SIGADAM?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>SIGADAM menggunakan alur yang terstruktur untuk menghindari data ganda:</p>
                    <ol>
                        <li><span class="step-badge">1</span> <strong>Tentukan Titik Kejadian</strong> — Klik lokasi kebakaran di peta. Sistem akan otomatis menampilkan 5 hidran terdekat.</li>
                        <li><span class="step-badge">2</span> <strong>Kunci Lokasi</strong> — Pilih "Ya, Kunci Lokasi" untuk menyimpan koordinat sementara. Waktu kejadian otomatis dicatat.</li>
                        <li><span class="step-badge">3</span> <strong>Lanjutkan ke Call Center</strong> — Klik tombol "Lanjutkan ke Call Center". Koordinat akan otomatis terbawa.</li>
                        <li><span class="step-badge">4</span> <strong>Isi Data Call Center</strong> — Isi nama pelapor, nomor HP, jenis objek terbakar, dan catatan.</li>
                        <li><span class="step-badge">5</span> <strong>Buat Laporan</strong> — Klik "Buat Laporan". Data masuk ke modul <strong>Kelola Data</strong> sebagai kejadian aktif.</li>
                        <li><span class="step-badge">6</span> <strong>Kelola & Selesaikan</strong> — Petugas mengisi detail laporan lengkap, memperbarui status, lalu data masuk ke History.</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="kejadian" data-q="cara kunci lokasi kejadian koordinat">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Mengapa koordinat di Call Center sudah terisi otomatis?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>Saat Anda mengunci lokasi di halaman <strong>Tentukan Titik Kejadian</strong>, koordinat (Lat & Lng) disimpan sementara di sesi browser Anda (<em>sessionStorage</em>).</p>
                    <p>Ketika halaman Call Center dibuka, sistem secara otomatis membaca koordinat tersebut dan mengisi field lokasi serta menampilkan marker kunci (🔒) pada peta Call Center.</p>
                    <p>Hal ini mencegah petugas harus memasukkan koordinat dua kali dan memastikan data lokasi tetap akurat.</p>
                    <div class="highlight-box">
                        ⚠️ Jika ingin mengubah titik lokasi, klik tombol <strong>"Hapus Titik Koordinat"</strong> di halaman Call Center untuk mereset dan memilih ulang.
                    </div>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="kejadian" data-q="5 hidran terdekat tidak muncul">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Mengapa daftar hidran terdekat tidak muncul saat klik peta?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>Beberapa kemungkinan penyebabnya:</p>
                    <ul>
                        <li>Belum ada data hidran yang tersimpan di database sistem.</li>
                        <li>Semua hidran yang tersimpan memiliki koordinat kosong atau tidak valid.</li>
                        <li>Koneksi internet terputus sehingga data tidak dapat dimuat.</li>
                    </ul>
                    <p>Pastikan admin sudah menginput data hidran di halaman <strong>Kelola Data</strong> dan setiap hidran memiliki koordinat yang valid.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ LAPORAN ═══ -->
    <div class="faq-group" data-group="laporan">
        <div class="faq-group-title"><div class="dot"></div> Laporan & History</div>

        <div class="faq-item" data-cat="laporan" data-q="cara cetak laporan pdf per kejadian">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Bagaimana cara mencetak laporan PDF untuk satu kejadian?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <ol>
                        <li>Buka halaman <strong>Kelola Data</strong></li>
                        <li>Scroll ke bagian <strong>"History Laporan (Sudah Disimpan)"</strong></li>
                        <li>Temukan data kejadian yang ingin dicetak</li>
                        <li>Klik tombol <strong>🖨️ Cetak</strong> pada baris kejadian tersebut</li>
                        <li>Halaman preview laporan akan terbuka di tab baru dengan kop surat resmi dan detail kejadian</li>
                        <li>Klik <strong>"Cetak / Simpan PDF"</strong> untuk mencetak atau mengunduh sebagai PDF</li>
                    </ol>
                    <div class="highlight-box">
                        💡 Tombol 🖨️ Cetak <strong>hanya tersedia di bagian History</strong>, bukan di tabel "Daftar Proses", karena hanya laporan yang sudah selesai yang dapat dicetak resmi.
                    </div>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="laporan" data-q="gagal menyimpan laporan nomor laporan sudah ada">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Muncul pesan "Gagal menyimpan laporan" saat mengisi form. Apa penyebabnya?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>Penyebab umum yang sering terjadi:</p>
                    <ul>
                        <li><strong>Nomor Laporan sudah digunakan:</strong> Field "ID Kejadian / No. Laporan" bersifat unik. Gunakan nomor yang berbeda atau kosongkan jika tidak perlu.</li>
                        <li><strong>Format tanggal tidak valid:</strong> Pastikan tanggal kejadian terisi dengan benar.</li>
                        <li><strong>Koneksi terputus:</strong> Coba refresh halaman dan ulangi proses penyimpanan.</li>
                    </ul>
                    <p>Pesan error yang lebih spesifik kini ditampilkan pada alert untuk membantu mengidentifikasi masalah.</p>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="laporan" data-q="cara update status kejadian dalam proses selesai">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Bagaimana cara memperbarui status kejadian dari "Dalam Proses" menjadi selesai?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>Di halaman <strong>Kelola Data</strong>, pada kolom <strong>"Aksi Status"</strong> setiap baris kejadian terdapat dropdown pilihan status:</p>
                    <ul>
                        <li>🚨 <strong>Dalam Proses</strong> — Kebakaran masih aktif ditangani</li>
                        <li>🛡️ <strong>Sudah Dicegah</strong> — Kebakaran berhasil dicegah sebelum parah</li>
                        <li>✅ <strong>Sudah Dipadamkan</strong> — Kebakaran berhasil dipadamkan</li>
                    </ul>
                    <p>Pilih status yang sesuai dari dropdown. Status akan langsung tersimpan secara otomatis tanpa perlu klik tombol simpan tambahan.</p>
                    <p>Setelah status diperbarui dan laporan disimpan melalui form <strong>📝 Laporan</strong>, data akan otomatis berpindah ke tabel <strong>History</strong>.</p>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="laporan" data-q="data nama pelapor jenis objek otomatis terisi">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Mengapa Nama Pelapor dan Jenis Objek sudah otomatis terisi di form Laporan?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>Data tersebut diambil otomatis dari informasi yang sudah diinput saat proses <strong>Call Center</strong> sebelumnya. Hal ini menerapkan prinsip "jangan input data yang sama dua kali".</p>
                    <p>Field yang bersifat read-only (tidak bisa diubah) ditandai dengan latar belakang abu-abu. Petugas hanya perlu melengkapi data operasional yang belum ada, seperti tingkat keparahan, waktu respon, dan regu penanganan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ AKUN ═══ -->
    <div class="faq-group" data-group="akun">
        <div class="faq-group-title"><div class="dot"></div> Akun & Akses</div>

        <div class="faq-item" data-cat="akun" data-q="cara login ke sigadam">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Bagaimana cara login ke SIGADAM?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <ol>
                        <li>Klik tautan <strong>Masuk</strong> di pojok kanan atas halaman.</li>
                        <li>Masukkan email dan password admin yang terdaftar.</li>
                        <li>Klik tombol <strong>Masuk</strong></li>
                    </ol>
                    <p>Setelah berhasil masuk, menu <strong>Kelola Data</strong> akan muncul di navigasi dan <strong>Pusat Panggilan</strong> akan dapat diakses.</p>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="akun" data-q="lupa password akun">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Bagaimana jika lupa password akun?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>Saat ini fitur <em>lupa password</em> belum tersedia secara mandiri. Jika Anda lupa password, hubungi <strong>administrator sistem</strong> atau penanggung jawab IT di Dinas Pemadam Kebakaran Kabupaten Sumedang untuk dilakukan reset password secara manual.</p>
                </div>
            </div>
        </div>

        <div class="faq-item" data-cat="akun" data-q="akses kelola data ditolak redirect login">
            <div class="faq-question" onclick="toggleFAQ(this)">
                <span class="faq-question-text">Saya diarahkan ke halaman login saat mencoba akses Kelola Data. Mengapa?</span>
                <div class="faq-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg></div>
            </div>
            <div class="faq-answer">
                <div class="faq-answer-inner">
                    <p>Halaman <strong>Kelola Data</strong> dan <strong>Pusat Panggilan</strong> hanya dapat diakses oleh admin atau operator pemadam kebakaran. Masyarakat umum hanya dapat melihat Peta, Dasbor, dan melacak hidran terdekat melalui Tentukan Titik Kejadian.</p>
                    <p>Silakan login terlebih dahulu menggunakan akun petugas Anda untuk melanjutkan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTACT CTA -->
    <div class="contact-cta">
        <h3>Masih Ada Pertanyaan?</h3>
        <p>Jika pertanyaan Anda tidak ada di daftar ini, jangan ragu untuk menghubungi kami langsung melalui WhatsApp. Tim kami siap membantu Anda!</p>
        <a href="https://wa.me/6282111124802" target="_blank" class="btn-white">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
            </svg>
            Chat WhatsApp — 0821-1112-4802
        </a>
    </div>

</div>

<!-- FOOTER -->
<footer>
    SIGADAM © 2026 — Sistem Informasi Geografis Hidran · Dinas Pemadam Kebakaran dan Penyelamatan Kabupaten Sumedang
</footer>

<script>
    // ── TOGGLE FAQ ──────────────────────────────────────────────────────────
    function toggleFAQ(questionEl) {
        const item = questionEl.closest('.faq-item');
        const answer = item.querySelector('.faq-answer');
        const isOpen = item.classList.contains('open');

        // Close all
        document.querySelectorAll('.faq-item.open').forEach(el => {
            el.classList.remove('open');
            el.querySelector('.faq-answer').style.maxHeight = '0';
        });

        // Open clicked if it was closed
        if (!isOpen) {
            item.classList.add('open');
            answer.style.maxHeight = answer.scrollHeight + 'px';
        }
    }

    // ── SEARCH ──────────────────────────────────────────────────────────────
    const searchInput = document.getElementById('searchInput');
    const noResults = document.getElementById('noResults');

    searchInput.addEventListener('input', function () {
        const q = this.value.toLowerCase().trim();
        const items = document.querySelectorAll('.faq-item');
        const groups = document.querySelectorAll('.faq-group');
        let totalVisible = 0;

        items.forEach(item => {
            const text = (item.dataset.q + ' ' + item.querySelector('.faq-question-text').textContent + ' ' + item.querySelector('.faq-answer-inner').textContent).toLowerCase();
            const match = !q || text.includes(q);
            item.style.display = match ? '' : 'none';
            if (match) totalVisible++;
        });

        groups.forEach(group => {
            const visibleItems = [...group.querySelectorAll('.faq-item')].filter(i => i.style.display !== 'none');
            group.style.display = visibleItems.length > 0 ? '' : 'none';
        });

        noResults.style.display = totalVisible === 0 ? 'block' : 'none';

        // Reset category to "all"
        document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
        document.querySelector('[data-cat="all"]').classList.add('active');
    });

    // ── CATEGORY FILTER ─────────────────────────────────────────────────────
    document.querySelectorAll('.cat-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const cat = this.dataset.cat;

            document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            searchInput.value = '';

            const items = document.querySelectorAll('.faq-item');
            const groups = document.querySelectorAll('.faq-group');

            items.forEach(item => {
                item.style.display = (cat === 'all' || item.dataset.cat === cat) ? '' : 'none';
            });

            groups.forEach(group => {
                const groupCat = group.dataset.group;
                const visibleItems = [...group.querySelectorAll('.faq-item')].filter(i => i.style.display !== 'none');
                group.style.display = (cat === 'all' || groupCat === cat) && visibleItems.length > 0 ? '' : 'none';
            });

            noResults.style.display = 'none';
        });
    });
</script>
</body>
</html>
