<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIGADAM — Sistem Informasi Geografis Hidran</title>
<meta name="description" content="SIGADAM membantu petugas Damkar Kab. Sumedang memetakan titik hidran, memantau kondisi, dan menentukan sumber air terdekat secara cepat dan akurat.">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
/* ===== RESET & BASE ===== */
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{
    font-family:'Plus Jakarta Sans',sans-serif;
    background:#F8FAFC;
    color:#0F172A;
    overflow-x:hidden;
}

/* ===== DESIGN TOKENS ===== */
:root{
    --merah:#DC2626;
    --merah-deep:#991B1B;
    --merah-glow:rgba(220,38,38,.3);
    --amber:#F59E0B;
    --emerald:#10B981;
    --sky:#0EA5E9;
    --bg-light:#F8FAFC;
    --bg-card:rgba(255,255,255,.75);
    --bg-card-hover:rgba(255,255,255,.95);
    --border:rgba(0,0,0,.06);
    --border-hover:rgba(0,0,0,.12);
    --text-primary:#0F172A;
    --text-secondary:#475569;
    --text-muted:#64748B;
    --radius-sm:10px;
    --radius-md:16px;
    --radius-lg:24px;
    --radius-xl:32px;
}

/* ===== SCROLL REVEAL ===== */
.reveal{
    opacity:0;
    transform:translateY(40px);
    transition:opacity .7s cubic-bezier(.16,1,.3,1),transform .7s cubic-bezier(.16,1,.3,1);
}
.reveal.visible{
    opacity:1;
    transform:translateY(0);
}

/* ===== NAVBAR ===== */
.navbar{
    position:fixed;
    top:0;left:0;right:0;
    z-index:1000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 40px;
    height:72px;
    background:rgba(248,250,252,.7);
    backdrop-filter:blur(20px) saturate(1.4);
    -webkit-backdrop-filter:blur(20px) saturate(1.4);
    border-bottom:1px solid var(--border);
    transition:background .3s,box-shadow .3s;
}
.navbar.scrolled{
    background:rgba(255,255,255,.95);
    box-shadow:0 4px 30px rgba(0,0,0,.05);
}

.brand{
    display:flex;
    align-items:center;
    gap:14px;
    text-decoration:none;
}
.logo{
    width:44px;height:44px;
    border-radius:12px;
    overflow:hidden;
    flex-shrink:0;
}
.logo img{
    width:100%;height:100%;
    object-fit:contain;
}
.brand-text h1{
    font-size:18px;font-weight:800;
    color:var(--text-primary);
    letter-spacing:-.3px;
    line-height:1.2;
}
.brand-text small{
    font-size:11.5px;
    color:var(--text-muted);
    font-weight:500;
}

.navbar-links{
    display:flex;
    gap:6px;
    align-items:center;
}
.navbar-links a,
.navbar-links button{
    padding:9px 18px;
    border-radius:var(--radius-sm);
    text-decoration:none;
    color:var(--text-secondary);
    font-weight:600;
    font-size:13.5px;
    border:none;
    background:transparent;
    cursor:pointer;
    transition:all .2s;
    font-family:inherit;
}
.navbar-links a:hover,
.navbar-links button:hover{
    color:var(--text-primary);
    background:rgba(0,0,0,.04);
}
.navbar-links .active{
    background:#1E3A8A;
    color:#fff;
    font-weight:600;
    box-shadow:0 2px 10px rgba(30,58,138,.25);
}
.navbar-links .active:hover {
    background:#1E40AF;
    color:#fff;
}

/* ===== HERO ===== */
.hero{
    position:relative;
    min-height:100vh;
    display:flex;
    align-items:center;
    padding:120px 40px 80px;
    overflow:hidden;
}
.hero::before{
    content:'';
    position:absolute;inset:0;
    background:
        radial-gradient(ellipse 800px 500px at 20% 30%, rgba(220,38,38,.06), transparent),
        radial-gradient(ellipse 600px 400px at 80% 60%, rgba(14,165,233,.05), transparent),
        radial-gradient(ellipse 500px 300px at 50% 80%, rgba(16,185,129,.05), transparent);
    pointer-events:none;
}

/* Animated Grid Pattern */
.hero-grid{
    position:absolute;inset:0;
    background-image:
        linear-gradient(rgba(0,0,0,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,0,0,.03) 1px, transparent 1px);
    background-size:60px 60px;
    mask-image:radial-gradient(ellipse 70% 60% at 50% 40%, black 30%, transparent 70%);
    -webkit-mask-image:radial-gradient(ellipse 70% 60% at 50% 40%, black 30%, transparent 70%);
    animation:grid-drift 20s linear infinite;
}
@keyframes grid-drift{
    0%{background-position:0 0}
    100%{background-position:60px 60px}
}

/* Floating Particles */
#particles{position:absolute;inset:0;pointer-events:none;z-index:1;}

.hero-inner{
    position:relative;z-index:2;
    max-width:1320px;
    margin:auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
    align-items:center;
    width:100%;
}

/* Left Content */
.hero-content{animation:fade-up .9s cubic-bezier(.16,1,.3,1) both}
@keyframes fade-up{
    from{opacity:0;transform:translateY(30px)}
    to{opacity:1;transform:translateY(0)}
}

.hero-badge{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:7px 16px 7px 8px;
    border-radius:999px;
    background:rgba(220,38,38,.08);
    border:1px solid rgba(220,38,38,.15);
    margin-bottom:28px;
    font-size:12.5px;
    font-weight:600;
    color:var(--merah);
}
.hero-badge .dot{
    width:7px;height:7px;
    border-radius:50%;
    background:var(--merah);
    animation:blink 1.4s infinite;
}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}

.hero h2{
    font-size:clamp(36px,5vw,58px);
    line-height:1.08;
    font-weight:800;
    letter-spacing:-1.5px;
    margin-bottom:22px;
    color:var(--text-primary);
}
.hero h2 .accent{
    background:linear-gradient(135deg,var(--merah),#F97316);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
    background-clip:text;
}
.hero-desc{
    color:var(--text-secondary);
    line-height:1.8;
    font-size:16px;
    margin-bottom:36px;
    max-width:520px;
}

.hero-actions{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:48px;}

.btn{
    padding:14px 26px;
    border-radius:var(--radius-md);
    font-weight:700;
    font-size:14px;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:10px;
    transition:all .25s cubic-bezier(.16,1,.3,1);
    border:none;
    cursor:pointer;
    font-family:inherit;
}
.btn-primary{
    background:linear-gradient(135deg,var(--merah),#B91C1C);
    color:#fff;
    box-shadow:0 8px 25px var(--merah-glow),inset 0 1px 0 rgba(255,255,255,.2);
}
.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 30px rgba(220,38,38,.4),inset 0 1px 0 rgba(255,255,255,.2);
}
.btn-secondary{
    background:var(--bg-card);
    color:var(--text-primary);
    border:1px solid rgba(0,0,0,0.1);
    backdrop-filter:blur(10px);
}
.btn-secondary:hover{
    transform:translateY(-2px);
    background:var(--bg-card-hover);
    border-color:rgba(0,0,0,0.15);
    box-shadow:0 8px 20px rgba(0,0,0,.06);
}

/* Quick Stats under hero */
.hero-stats{
    display:flex;
    gap:32px;
}
.hero-stat{
    display:flex;
    flex-direction:column;
}
.hero-stat-value{
    font-size:28px;
    font-weight:800;
    color:var(--text-primary);
    font-family:'JetBrains Mono',monospace;
}
.hero-stat-label{
    font-size:12px;
    color:var(--text-muted);
    font-weight:500;
    margin-top:2px;
}

/* Right: Map Card */
.hero-map{
    animation:fade-up .9s cubic-bezier(.16,1,.3,1) .15s both;
}
.map-card{
    position:relative;
    background:var(--bg-card);
    border:1px solid rgba(255,255,255,1);
    border-radius:var(--radius-xl);
    padding:16px;
    backdrop-filter:blur(16px);
    box-shadow:0 25px 50px rgba(0,0,0,.05), 0 4px 10px rgba(0,0,0,.02);
    overflow:hidden;
}
.map-card::before{
    content:'';
    position:absolute;top:0;left:0;right:0;height:1px;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.8),transparent);
}

.map-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:12px;
    padding:4px 8px;
}
.map-header strong{color:var(--text-primary);font-size:14px}
.map-live{
    display:flex;
    align-items:center;
    gap:6px;
    color:var(--emerald);
    font-weight:600;
    font-size:12px;
}
.live-dot{
    width:7px;height:7px;
    border-radius:50%;
    background:var(--emerald);
    animation:blink 1.4s infinite;
}

#map{
    width:100%;
    height:440px;
    border-radius:var(--radius-lg);
    overflow:hidden;
}

/* Marker */
.hydrant-marker{
    width:22px;height:22px;
    border-radius:50%;
    background:var(--merah);
    border:3px solid #fff;
    box-shadow:0 0 0 0 var(--merah-glow);
    animation:pulse 2s infinite;
}
@keyframes pulse{
    0%{box-shadow:0 0 0 0 var(--merah-glow)}
    70%{box-shadow:0 0 0 18px rgba(220,38,38,0)}
    100%{box-shadow:0 0 0 0 rgba(220,38,38,0)}
}

/* Detail Panel */
.detail-panel{
    position:absolute;
    top:20px;right:20px;
    width:290px;
    background:rgba(255,255,255,.95);
    backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,0.8);
    border-radius:var(--radius-lg);
    padding:18px;
    box-shadow:0 20px 40px rgba(0,0,0,.15);
    transform:translateX(120%);opacity:0;
    transition:.4s cubic-bezier(.16,1,.3,1);
    z-index:999;
}
.detail-panel.active{transform:translateX(0);opacity:1}

.close-panel{
    position:absolute;top:12px;right:12px;
    width:30px;height:30px;
    border:none;border-radius:8px;
    background:rgba(0,0,0,.04);
    color:var(--text-secondary);
    cursor:pointer;
    font-size:13px;
    display:flex;align-items:center;justify-content:center;
    transition:background .15s;
}
.close-panel:hover{background:rgba(0,0,0,.08)}

.panel-head{
    display:flex;gap:12px;
    align-items:center;
    margin-bottom:16px;
}
.panel-icon{
    width:44px;height:44px;
    border-radius:12px;
    background:linear-gradient(135deg,var(--merah),var(--merah-deep));
    display:flex;align-items:center;justify-content:center;
    color:#fff;font-size:20px;
    flex-shrink:0;
}
.panel-head h3{font-size:14px;color:var(--text-primary)}
.panel-head p{font-size:12px;color:var(--text-muted)}

.panel-row{
    display:flex;
    justify-content:space-between;
    padding:10px 12px;
    border-radius:var(--radius-sm);
    background:rgba(0,0,0,.03);
    margin-bottom:8px;
    font-size:13px;
}
.panel-row span{color:var(--text-muted)}
.panel-row strong{color:var(--text-primary)}

.btn-route{
    width:100%;padding:12px;
    border:none;border-radius:var(--radius-md);
    background:linear-gradient(135deg,var(--merah),var(--merah-deep));
    color:#fff;font-weight:700;font-size:13px;
    cursor:pointer;margin-top:6px;
    box-shadow:0 6px 20px var(--merah-glow);
    transition:all .2s;
    font-family:inherit;
}
.btn-route:hover{transform:translateY(-1px);box-shadow:0 10px 28px var(--merah-glow)}

/* ===== STATS SECTION ===== */
.section{
    max-width:1320px;
    margin:auto;
    padding:0 40px 100px;
}

.section-label{
    display:inline-flex;
    align-items:center;
    gap:8px;
    font-size:12px;
    font-weight:700;
    color:var(--merah);
    text-transform:uppercase;
    letter-spacing:1.5px;
    margin-bottom:12px;
}
.section-label::before{
    content:'';width:24px;height:2px;
    background:var(--merah);border-radius:2px;
}

.section-title{
    font-size:clamp(24px,3vw,36px);
    font-weight:800;
    color:var(--text-primary);
    margin-bottom:14px;
    letter-spacing:-.5px;
}
.section-desc{
    color:var(--text-muted);
    font-size:15px;
    line-height:1.7;
    max-width:560px;
    margin-bottom:48px;
}

.stats{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}

.stat{
    position:relative;
    background:var(--bg-card);
    border:1px solid rgba(255,255,255,0.8);
    border-radius:var(--radius-lg);
    padding:28px 24px;
    transition:all .35s cubic-bezier(.16,1,.3,1);
    overflow:hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.03);
}
.stat::before{
    content:'';
    position:absolute;top:0;left:0;right:0;height:3px;
    border-radius:3px 3px 0 0;
    opacity:.8;
}
.stat:nth-child(1)::before{background:linear-gradient(90deg,var(--merah),#F97316)}
.stat:nth-child(2)::before{background:linear-gradient(90deg,var(--emerald),#34D399)}
.stat:nth-child(3)::before{background:linear-gradient(90deg,var(--amber),#FBBF24)}
.stat:nth-child(4)::before{background:linear-gradient(90deg,#EF4444,#F87171)}

.stat:hover{
    transform:translateY(-6px);
    background:var(--bg-card-hover);
    border-color:rgba(255,255,255,1);
    box-shadow:0 15px 35px rgba(0,0,0,.08);
}

.stat-icon{
    width:48px;height:48px;
    border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    font-size:22px;
    margin-bottom:18px;
}
.stat:nth-child(1) .stat-icon{background:rgba(220,38,38,.1);color:var(--merah)}
.stat:nth-child(2) .stat-icon{background:rgba(16,185,129,.1);color:var(--emerald)}
.stat:nth-child(3) .stat-icon{background:rgba(245,158,11,.1);color:var(--amber)}
.stat:nth-child(4) .stat-icon{background:rgba(239,68,68,.1);color:#EF4444}

.stat strong{
    font-size:36px;
    font-weight:800;
    display:block;
    margin-bottom:4px;
    font-family:'JetBrains Mono',monospace;
    color:var(--text-primary);
}
.stat span{
    color:var(--text-secondary);
    font-size:13px;
    font-weight:500;
}

/* ===== FEATURES ===== */
.features{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.feature{
    position:relative;
    background:var(--bg-card);
    border:1px solid rgba(255,255,255,0.8);
    border-radius:var(--radius-lg);
    padding:32px 28px;
    transition:all .35s cubic-bezier(.16,1,.3,1);
    overflow:hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.03);
}
.feature::after{
    content:'';position:absolute;
    top:-50%;right:-50%;width:200px;height:200px;
    border-radius:50%;
    opacity:0;transition:opacity .4s;
}
.feature:nth-child(1)::after{background:radial-gradient(circle,rgba(220,38,38,.06),transparent 70%)}
.feature:nth-child(2)::after{background:radial-gradient(circle,rgba(56,189,248,.06),transparent 70%)}
.feature:nth-child(3)::after{background:radial-gradient(circle,rgba(16,185,129,.06),transparent 70%)}

.feature:hover{
    transform:translateY(-6px);
    background:var(--bg-card-hover);
    border-color:rgba(255,255,255,1);
    box-shadow:0 15px 35px rgba(0,0,0,.08);
}
.feature:hover::after{opacity:1}

.feature-icon{
    width:56px;height:56px;
    border-radius:16px;
    display:flex;align-items:center;justify-content:center;
    font-size:26px;
    margin-bottom:22px;
}
.feature:nth-child(1) .feature-icon{background:rgba(220,38,38,.1);color:var(--merah)}
.feature:nth-child(2) .feature-icon{background:rgba(14,165,233,.1);color:var(--sky)}
.feature:nth-child(3) .feature-icon{background:rgba(16,185,129,.1);color:var(--emerald)}

.feature h3{
    font-size:17px;
    font-weight:700;
    margin-bottom:10px;
    color:var(--text-primary);
}
.feature p{
    color:var(--text-secondary);
    line-height:1.7;
    font-size:14px;
    margin-bottom:20px;
}
.feature-link{
    display:inline-flex;
    align-items:center;
    gap:6px;
    color:var(--merah);
    font-weight:600;
    font-size:13px;
    text-decoration:none;
    transition:all .2s;
}
.feature-link:hover{
    color:var(--merah-deep);
    gap:10px;
}
.feature-link .arrow{
    transition:transform .2s;
}
.feature-link:hover .arrow{
    transform:translateX(3px);
}

/* ===== CTA SECTION ===== */
.cta-section{
    max-width:1320px;
    margin:0 auto 100px;
    padding:0 40px;
}
.cta-card{
    position:relative;
    background:linear-gradient(135deg, rgba(255,255,255,1), rgba(255,255,255,0.8));
    border:1px solid rgba(220,38,38,.15);
    border-radius:var(--radius-xl);
    padding:60px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:40px;
    overflow:hidden;
    box-shadow: 0 15px 40px rgba(220,38,38,.08);
}
.cta-card::before{
    content:'';position:absolute;
    top:-100px;right:-100px;width:300px;height:300px;
    border-radius:50%;
    background:radial-gradient(circle,rgba(220,38,38,.08),transparent 70%);
    pointer-events:none;
}
.cta-content h3{
    font-size:28px;font-weight:800;
    color:var(--text-primary);
    margin-bottom:12px;
    letter-spacing:-.3px;
}
.cta-content p{
    color:var(--text-secondary);
    font-size:15px;
    line-height:1.7;
    max-width:480px;
}
.cta-actions{flex-shrink:0}

/* ===== FOOTER ===== */
footer{
    border-top:1px solid rgba(0,0,0,0.06);
    padding:40px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    max-width:1320px;
    margin:auto;
}
.footer-left{
    display:flex;align-items:center;gap:14px;
}
.footer-logo{
    width:36px;height:36px;
}
.footer-logo img{width:100%;height:100%;object-fit:contain}
.footer-text{
    font-size:12.5px;
    color:var(--text-secondary);
    line-height:1.6;
}
.footer-right{
    font-size:12px;
    color:var(--text-muted);
    font-family:'JetBrains Mono',monospace;
}

/* ===== RESPONSIVE ===== */
@media (max-width:1024px){
    .hero-inner{grid-template-columns:1fr;gap:40px}
    .stats{grid-template-columns:repeat(2,1fr)}
    .features{grid-template-columns:1fr 1fr}
    .cta-card{flex-direction:column;text-align:center;padding:40px 32px}
    .cta-content p{margin:0 auto}
}
@media (max-width:640px){
    .navbar{
        padding:0 20px;height:64px;
    }
    .nav-links{gap:4px}
    .nav-links a,.nav-links button{
        padding:7px 12px;font-size:12px;
    }
    .hero{padding:100px 20px 60px}
    .section{padding:0 20px 80px}
    .stats{grid-template-columns:1fr}
    .features{grid-template-columns:1fr}
    .hero-stats{gap:24px}
    .hero-stat-value{font-size:22px}
    #map{height:320px}
    .detail-panel{
        width:calc(100% - 32px);
        left:16px;right:16px;
        top:auto;bottom:16px;
    }
    .cta-section{padding:0 20px}
    footer{flex-direction:column;gap:16px;text-align:center;padding:30px 20px}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="brand">
        <div class="logo"><img src="/images/logo-sumedang.png" alt="Logo Sumedang"></div>
        <div class="brand-text">
            <h1>SIGADAM</h1>
            <small>Damkar Kabupaten Sumedang</small>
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
            <button type="submit" style="color:#DC2626; font-weight:600; font-size:13.5px; border:none; background:transparent; cursor:pointer; padding:9px 18px; font-family:inherit; transition:all .2s;" onmouseover="this.style.background='#FEE2E2'; this.style.borderRadius='8px';" onmouseout="this.style.background='transparent';">Keluar</button>
        </form>
        @else
        <a href="/login" style="background:#2563EB; color:white; border-radius:8px;">Masuk</a>
        @endauth
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-grid"></div>
    <canvas id="particles"></canvas>

    <div class="hero-inner">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="dot"></span>
                Dinas Pemadam Kebakaran & Penyelamatan
            </div>

            <h2>Temukan hidran terdekat <span class="accent">dalam hitungan detik</span></h2>

            <p class="hero-desc">
                SIGADAM membantu petugas Damkar memetakan titik hidran, memantau kondisi,
                dan menentukan sumber air terdekat secara cepat dan akurat saat terjadi kebakaran.
            </p>

            <div class="hero-actions">
                <a href="/cari-terdekat" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Cari Hidran Terdekat
                </a>
                <a href="/peta" class="btn btn-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
                    Lihat Peta Sebaran
                </a>
            </div>

            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="hero-stat-value" id="heroTotal">—</span>
                    <span class="hero-stat-label">Total Hidran</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value" id="heroAktif">—</span>
                    <span class="hero-stat-label">Aktif & Siap</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-value">24/7</span>
                    <span class="hero-stat-label">Monitoring</span>
                </div>
            </div>
        </div>

        <div class="hero-map">
            <div class="map-card">
                <div class="map-header">
                    <strong>Peta Hidran Sumedang</strong>
                    <div class="map-live"><span class="live-dot"></span>Live</div>
                </div>

                <div id="map"></div>

                <div class="detail-panel" id="detailPanel">
                    <button class="close-panel" onclick="closePanel()">✕</button>
                    <div class="panel-head">
                        <div class="panel-icon">🧯</div>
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
                    <button class="btn-route" onclick="navigateToHydrant()">🧭 Navigasi ke Hidran</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="section reveal" id="statsSection">
    <div class="section-label">Ringkasan</div>
    <h3 class="section-title">Data Hidran Kabupaten Sumedang</h3>
    <p class="section-desc">Pantau kondisi dan jumlah hidran secara real-time untuk memastikan kesiapan tanggap darurat kebakaran.</p>

    <div class="stats" id="statsGrid">
        <div class="stat">
            <div class="stat-icon">🧯</div>
            <strong id="statTotal">...</strong>
            <span>Total Hidran</span>
        </div>
        <div class="stat">
            <div class="stat-icon">✅</div>
            <strong id="statAktif">...</strong>
            <span>Kondisi Aktif</span>
        </div>
        <div class="stat">
            <div class="stat-icon">🔧</div>
            <strong id="statPerbaikan">...</strong>
            <span>Dalam Perbaikan</span>
        </div>
        <div class="stat">
            <div class="stat-icon">⚠️</div>
            <strong id="statRusak">...</strong>
            <span>Kondisi Rusak</span>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="section reveal" id="featuresSection">
    <div class="section-label">Fitur</div>
    <h3 class="section-title">Alat Bantu Petugas Damkar</h3>
    <p class="section-desc">Fitur yang dirancang khusus untuk mempercepat respon dan meningkatkan efisiensi penanganan kebakaran.</p>

    <div class="features">
        <div class="feature">
            <div class="feature-icon">🔎</div>
            <h3>Cari Hidran Terdekat</h3>
            <p>Menampilkan hidran terdekat dari lokasi kejadian beserta jarak dan estimasi rute tercepat.</p>
            <a href="/cari-terdekat" class="feature-link">
                Gunakan fitur <span class="arrow">→</span>
            </a>
        </div>

        <div class="feature">
            <div class="feature-icon">🗺️</div>
            <h3>Peta Interaktif</h3>
            <p>Lihat seluruh titik hidran lengkap dengan status kondisi dan informasi debit air secara visual.</p>
            <a href="/peta" class="feature-link">
                Buka peta <span class="arrow">→</span>
            </a>
        </div>

        <div class="feature">
            <div class="feature-icon">📋</div>
            <h3>Kelola Data Hidran</h3>
            <p>Tambah, ubah, dan hapus data hidran langsung melalui antarmuka web yang mudah digunakan.</p>
            <a href="/kelola" class="feature-link">
                Kelola data <span class="arrow">→</span>
            </a>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section reveal">
    <div class="cta-card">
        <div class="cta-content">
            <h3>Siap untuk tanggap darurat?</h3>
            <p>Akses peta hidran secara instan dan temukan sumber air terdekat dari lokasi kejadian kebakaran.</p>
        </div>
        <div class="cta-actions">
            <a href="/cari-terdekat" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                Mulai Pencarian
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-left">
        <div class="footer-logo"><img src="/images/logo-sumedang.png" alt="Logo"></div>
        <div class="footer-text">
            SIGADAM — Sistem Informasi Geografis Hidran<br>
            Dinas Pemadam Kebakaran dan Penyelamatan Kabupaten Sumedang
        </div>
    </div>
    <div class="footer-right">© 2026</div>
</footer>

<script>
// ===== NAVBAR SCROLL =====
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
});

// ===== SCROLL REVEAL =====
const reveals = document.querySelectorAll('.reveal');
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });
reveals.forEach(el => revealObserver.observe(el));

// ===== PARTICLES =====
const canvas = document.getElementById('particles');
const ctx = canvas.getContext('2d');
let particles = [];

function resizeCanvas() {
    canvas.width = canvas.parentElement.offsetWidth;
    canvas.height = canvas.parentElement.offsetHeight;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

class Particle {
    constructor() {
        this.reset();
    }
    reset() {
        this.x = Math.random() * canvas.width;
        this.y = Math.random() * canvas.height;
        this.size = Math.random() * 1.8 + 0.4;
        this.speedX = (Math.random() - 0.5) * 0.3;
        this.speedY = (Math.random() - 0.5) * 0.3;
        this.opacity = Math.random() * 0.3 + 0.1;
        this.pulse = Math.random() * Math.PI * 2;
    }
    update() {
        this.x += this.speedX;
        this.y += this.speedY;
        this.pulse += 0.015;
        if (this.x < 0 || this.x > canvas.width || this.y < 0 || this.y > canvas.height) {
            this.reset();
        }
    }
    draw() {
        const o = this.opacity * (0.6 + Math.sin(this.pulse) * 0.4);
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(220,38,38,${o})`;
        ctx.fill();
    }
}

for (let i = 0; i < 60; i++) particles.push(new Particle());

function animateParticles() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach(p => { p.update(); p.draw(); });
    requestAnimationFrame(animateParticles);
}
animateParticles();

// ===== MAP =====
const map = L.map('map', { zoomControl: false }).setView([-6.8575, 107.9213], 12);
L.control.zoom({ position: 'bottomright' }).addTo(map);

// Menggunakan basemap CartoDB Positron (tema terang bersih)
L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
    attribution: '&copy; OpenStreetMap & CartoDB'
}).addTo(map);

// Marker Damkar
const iconDamkar = L.divIcon({
    html: '<div style="background:#B91C1C;width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(185,28,28,0.4);border:2px solid white;"><span style="font-size:18px;">🚒</span></div>',
    className: '', iconSize: [34, 34], iconAnchor: [17, 17]
});

L.marker([-6.8485, 107.9290], { icon: iconDamkar, interactive: true })
    .addTo(map)
    .bindPopup(`
        <div class="popup-title" style="font-size:14px;color:#B91C1C;margin-bottom:4px;">Dinas Pemadam Kebakaran dan Penyelamatan</div>
        <div style="font-size:12px;font-weight:600;margin-bottom:4px;">Kabupaten Sumedang</div>
        <div style="font-size:11px;color:#475569;line-height:1.4;">Jl. Prabu Gajah Agung No.305, Situ,<br>Kec. Sumedang Utara, Kabupaten Sumedang,<br>Jawa Barat 45621</div>
    `);

const hydrants = [
    { name: 'Hidran Alun-Alun Sumedang', lat: -6.8582, lng: 107.9208, status: 'Aktif', debit: '1200 L/menit', lokasi: 'Jl. Prabu Gajah Agung' },
    { name: 'Hidran Pasar Sumedang', lat: -6.8504, lng: 107.9271, status: 'Perbaikan', debit: '900 L/menit', lokasi: 'Jl. Mayor Abdurahman' },
    { name: 'Hidran Terminal Ciakar', lat: -6.8669, lng: 107.9354, status: 'Rusak', debit: '700 L/menit', lokasi: 'Terminal Ciakar' }
];

let selectedHydrant = null;

function openPanel(h) {
    selectedHydrant = h;
    document.getElementById('panelTitle').textContent = h.name;
    document.getElementById('panelStatus').textContent = 'Status: ' + h.status;
    document.getElementById('panelLocation').textContent = h.lokasi;
    document.getElementById('panelDebit').textContent = h.debit;
    document.getElementById('panelCondition').textContent = h.status;
    document.getElementById('detailPanel').classList.add('active');
}

function closePanel() {
    document.getElementById('detailPanel').classList.remove('active');
    selectedHydrant = null;
}

function navigateToHydrant() {
    if (selectedHydrant) {
        window.open(`https://www.google.com/maps/dir/?api=1&destination=${selectedHydrant.lat},${selectedHydrant.lng}`, '_blank');
    }
}

hydrants.forEach(h => {
    const icon = L.divIcon({
        className: '',
        html: '<div class="hydrant-marker"></div>',
        iconSize: [22, 22],
        iconAnchor: [11, 11]
    });

    const marker = L.marker([h.lat, h.lng], { icon }).addTo(map);

    marker.on('click', () => {
        map.flyTo([h.lat, h.lng], 16, { animate: true, duration: 1.2 });
        openPanel(h);
    });
});

// ===== LOAD STATS =====
async function loadStats() {
    try {
        const res = await fetch('/api/hidran');
        const data = await res.json();

        const total = data.length;
        const aktif = data.filter(h => h.status === 'Aktif').length;
        const rusak = data.filter(h => h.status === 'Rusak').length;
        const perbaikan = data.filter(h => h.status === 'Perbaikan').length;

        animateCounter('statTotal', total);
        animateCounter('statAktif', aktif);
        animateCounter('statRusak', rusak);
        animateCounter('statPerbaikan', perbaikan);

        // Hero stats
        document.getElementById('heroTotal').textContent = total;
        document.getElementById('heroAktif').textContent = aktif;
    } catch (e) {
        document.getElementById('statsGrid').innerHTML = '<div class="stat" style="grid-column:1/-1;text-align:center;color:var(--text-muted)">⚠️ Gagal memuat statistik data.</div>';
    }
}

function animateCounter(id, target) {
    const el = document.getElementById(id);
    if (!el) return;
    let current = 0;
    const step = Math.ceil(target / 30);
    const timer = setInterval(() => {
        current += step;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        el.textContent = current;
    }, 30);
}

loadStats();
</script>

@include('_faq_modal')
</body>
</html>
