<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Sedentary System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue:     #1D6FE8;
            --blue-mid: #2B83FF;
            --blue-lt:  #E8F1FD;
            --cyan:     #00C6D7;
            --dark:     #0A1628;
            --dark-mid: #112240;
            --gray:     #6B7A99;
            --white:    #FFFFFF;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            color: var(--dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .nav-brand { font-family: 'Sora', sans-serif; }

        /* ── NAVBAR ── */
        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 60px;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(29,111,232,0.08);
            transition: box-shadow .3s;
        }
        nav.scrolled { box-shadow: 0 4px 24px rgba(29,111,232,0.10); }

        .nav-brand {
            display: flex; align-items: center; gap: 10px;
            font-size: 1.15rem; font-weight: 700; color: var(--dark);
            text-decoration: none;
        }
        .nav-brand .icon-wrap {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, var(--blue), var(--cyan));
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: .9rem;
        }

        .nav-links { display: flex; gap: 36px; list-style: none; }
        .nav-links a {
            text-decoration: none; color: var(--gray);
            font-size: .9rem; font-weight: 500;
            transition: color .2s;
        }
        .nav-links a:hover { color: var(--blue); }

        .btn-login {
            padding: 10px 24px; border-radius: 50px;
            background: var(--blue); color: white;
            font-family: 'Sora', sans-serif;
            font-size: .85rem; font-weight: 600;
            text-decoration: none;
            transition: transform .2s, box-shadow .2s;
            box-shadow: 0 4px 16px rgba(29,111,232,0.30);
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(29,111,232,0.40); }

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            display: flex; align-items: center;
            padding: 120px 60px 80px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #f0f6ff 0%, #ffffff 50%, #e8f8fa 100%);
        }

        .hero-blob {
            position: absolute; border-radius: 50%;
            filter: blur(80px); opacity: 0.35; pointer-events: none;
        }
        .hero-blob-1 {
            width: 600px; height: 600px;
            background: radial-gradient(circle, #2B83FF, transparent);
            top: -150px; right: -100px;
        }
        .hero-blob-2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, #00C6D7, transparent);
            bottom: -100px; left: 30%;
        }

        .hero-content {
            flex: 1; max-width: 560px; position: relative; z-index: 2;
        }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 16px; border-radius: 50px;
            background: var(--blue-lt); color: var(--blue);
            font-size: .8rem; font-weight: 600; margin-bottom: 24px;
            animation: fadeUp .6s ease both;
        }
        .hero-badge span { width: 6px; height: 6px; border-radius: 50%; background: var(--cyan); }

        .hero h1 {
            font-size: 3.4rem; font-weight: 800; line-height: 1.1;
            color: var(--dark); margin-bottom: 20px;
            animation: fadeUp .6s .1s ease both;
        }
        .hero h1 em {
            font-style: normal;
            background: linear-gradient(135deg, var(--blue), var(--cyan));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        .hero p {
            color: var(--gray); font-size: 1.05rem; line-height: 1.7;
            margin-bottom: 36px;
            animation: fadeUp .6s .2s ease both;
        }

        .hero-cta {
            display: flex; gap: 16px; align-items: center;
            animation: fadeUp .6s .3s ease both;
        }

        .btn-primary {
            padding: 14px 32px; border-radius: 50px;
            background: linear-gradient(135deg, var(--blue), var(--blue-mid));
            color: white; font-family: 'Sora', sans-serif;
            font-weight: 600; font-size: .95rem;
            text-decoration: none;
            box-shadow: 0 8px 28px rgba(29,111,232,0.35);
            transition: transform .2s, box-shadow .2s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 14px 36px rgba(29,111,232,0.45); }

        .btn-secondary {
            padding: 14px 28px; border-radius: 50px;
            border: 1.5px solid rgba(29,111,232,0.25);
            color: var(--blue); font-family: 'Sora', sans-serif;
            font-weight: 600; font-size: .95rem;
            text-decoration: none;
            transition: background .2s, border-color .2s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-secondary:hover { background: var(--blue-lt); border-color: var(--blue); }

        .hero-visual {
            flex: 1; display: flex; justify-content: center; align-items: center;
            position: relative; z-index: 2;
            animation: fadeUp .7s .2s ease both;
        }

        .hero-card-main {
            background: white;
            border-radius: 28px;
            padding: 32px;
            box-shadow: 0 24px 80px rgba(29,111,232,0.15);
            width: 320px;
            position: relative;
        }

        .hero-card-main .card-top {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 24px;
        }
        .hero-card-main .card-title {
            font-family: 'Sora', sans-serif;
            font-size: .85rem; font-weight: 600; color: var(--gray);
        }
        .status-dot {
            display: flex; align-items: center; gap: 6px;
            font-size: .78rem; color: #22c55e; font-weight: 500;
        }
        .status-dot::before {
            content: ''; width: 8px; height: 8px; border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 3px rgba(34,197,94,0.2);
            animation: pulse 2s infinite;
        }

        .activity-bar {
            display: flex; align-items: flex-end; gap: 6px;
            height: 80px; margin-bottom: 20px;
        }
        .activity-bar .bar {
            flex: 1; border-radius: 6px;
            background: var(--blue-lt);
            transition: height .5s ease;
        }
        .activity-bar .bar.active { background: linear-gradient(180deg, var(--cyan), var(--blue)); }

        .metric-row {
            display: flex; gap: 12px;
        }
        .metric-box {
            flex: 1; background: var(--blue-lt);
            border-radius: 16px; padding: 14px;
        }
        .metric-box .val {
            font-family: 'Sora', sans-serif;
            font-size: 1.4rem; font-weight: 700; color: var(--blue);
        }
        .metric-box .lbl {
            font-size: .72rem; color: var(--gray); margin-top: 2px;
        }

        /* floating cards */
        .float-card {
            position: absolute;
            background: white; border-radius: 18px;
            padding: 14px 18px;
            box-shadow: 0 12px 40px rgba(29,111,232,0.15);
            display: flex; align-items: center; gap: 12px;
            animation: float 4s ease-in-out infinite;
        }
        .float-card.fc-1 { top: -30px; right: -60px; animation-delay: 0s; }
        .float-card.fc-2 { bottom: -20px; left: -70px; animation-delay: 2s; }
        .float-card .fc-icon {
            width: 38px; height: 38px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
        }
        .float-card .fc-text { font-size: .78rem; }
        .float-card .fc-text strong { display: block; font-family: 'Sora', sans-serif; font-size: .85rem; }

        /* ── STATS ── */
        .stats-bar {
            background: var(--dark);
            padding: 40px 60px;
            display: flex; justify-content: space-around; align-items: center;
            gap: 20px;
        }
        .stat-item { text-align: center; }
        .stat-item .num {
            font-family: 'Sora', sans-serif;
            font-size: 2.2rem; font-weight: 800;
            background: linear-gradient(135deg, var(--blue-mid), var(--cyan));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .stat-item .desc { color: #8899BB; font-size: .85rem; margin-top: 4px; }
        .stat-divider { width: 1px; height: 50px; background: rgba(255,255,255,0.08); }

        /* ── HOW IT WORKS ── */
        .section {
            padding: 100px 60px;
        }
        .section-label {
            font-size: .8rem; font-weight: 700; letter-spacing: .12em;
            text-transform: uppercase; color: var(--blue); margin-bottom: 12px;
        }
        .section-title {
            font-size: 2.2rem; font-weight: 800; color: var(--dark);
            line-height: 1.2; margin-bottom: 16px;
        }
        .section-sub { color: var(--gray); font-size: 1rem; max-width: 500px; line-height: 1.7; }

        .how-grid {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 24px; margin-top: 60px;
        }
        .how-step {
            padding: 32px 24px; border-radius: 24px;
            background: white;
            border: 1.5px solid rgba(29,111,232,0.08);
            position: relative; overflow: hidden;
            transition: transform .3s, box-shadow .3s, border-color .3s;
        }
        .how-step:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(29,111,232,0.12);
            border-color: rgba(29,111,232,0.20);
        }
        .how-step::before {
            content: attr(data-num);
            position: absolute; top: -10px; right: 16px;
            font-family: 'Sora', sans-serif;
            font-size: 5rem; font-weight: 800;
            color: rgba(29,111,232,0.04);
            line-height: 1;
        }
        .step-icon {
            width: 52px; height: 52px; border-radius: 16px;
            background: linear-gradient(135deg, var(--blue-lt), rgba(0,198,215,0.1));
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; color: var(--blue);
            margin-bottom: 20px;
        }
        .how-step h3 {
            font-size: 1rem; font-weight: 700; margin-bottom: 10px; color: var(--dark);
        }
        .how-step p { font-size: .88rem; color: var(--gray); line-height: 1.6; }

        /* ── FEATURES ── */
        .features-section {
            padding: 100px 60px;
            background: linear-gradient(160deg, #f5f9ff 0%, #ffffff 100%);
        }
        .features-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 60px; align-items: center; margin-top: 60px;
        }
        .feature-list { display: flex; flex-direction: column; gap: 24px; }
        .feature-item {
            display: flex; gap: 18px; align-items: flex-start;
            padding: 24px; border-radius: 20px; background: white;
            border: 1.5px solid transparent;
            transition: border-color .3s, box-shadow .3s;
            cursor: default;
        }
        .feature-item:hover {
            border-color: rgba(29,111,232,0.15);
            box-shadow: 0 8px 30px rgba(29,111,232,0.08);
        }
        .feature-item .fi-icon {
            width: 48px; height: 48px; min-width: 48px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }
        .feature-item h4 { font-size: .95rem; font-weight: 700; margin-bottom: 6px; }
        .feature-item p { font-size: .85rem; color: var(--gray); line-height: 1.6; }

        .feature-visual {
            position: relative; display: flex;
            justify-content: center; align-items: center;
        }
        .fv-card {
            background: var(--dark);
            border-radius: 28px; padding: 32px;
            width: 100%; max-width: 340px;
            box-shadow: 0 32px 80px rgba(10,22,40,0.3);
        }
        .fv-header {
            display: flex; align-items: center; gap: 10px; margin-bottom: 28px;
        }
        .fv-dot { width: 10px; height: 10px; border-radius: 50%; }
        .fv-title { font-family: 'Sora', sans-serif; font-size: .85rem; font-weight: 600; color: #8899BB; }

        .fv-chart {
            display: flex; align-items: flex-end; gap: 8px;
            height: 100px; margin-bottom: 24px;
        }
        .fv-bar {
            flex: 1; border-radius: 6px;
            background: rgba(255,255,255,0.06);
        }
        .fv-bar.on { background: linear-gradient(180deg, var(--cyan), var(--blue)); }

        .fv-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .fv-stat {
            background: rgba(255,255,255,0.05);
            border-radius: 14px; padding: 16px;
        }
        .fv-stat .v {
            font-family: 'Sora', sans-serif;
            font-size: 1.5rem; font-weight: 700; color: white;
        }
        .fv-stat .l { font-size: .72rem; color: #8899BB; margin-top: 3px; }

        .fv-alert {
            margin-top: 14px;
            background: rgba(0,198,215,0.12);
            border: 1px solid rgba(0,198,215,0.25);
            border-radius: 12px; padding: 12px 16px;
            display: flex; align-items: center; gap: 10px;
            color: var(--cyan); font-size: .8rem;
        }

        /* ── DEVICE SECTION ── */
        .device-section {
            padding: 100px 60px;
            background: var(--dark);
            position: relative; overflow: hidden;
        }
        .device-section::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 70% 50%, rgba(43,131,255,0.15), transparent 60%);
        }
        .device-grid {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 80px; align-items: center;
            position: relative; z-index: 2;
        }
        .device-section .section-label { color: var(--cyan); }
        .device-section .section-title { color: white; }
        .device-section .section-sub { color: #8899BB; }

        .device-specs { display: flex; flex-direction: column; gap: 16px; margin-top: 40px; }
        .spec-row {
            display: flex; align-items: center; gap: 16px;
            padding: 16px 20px; border-radius: 16px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            transition: background .2s;
        }
        .spec-row:hover { background: rgba(29,111,232,0.1); }
        .spec-row .s-icon {
            width: 40px; height: 40px; border-radius: 12px;
            background: rgba(29,111,232,0.2);
            display: flex; align-items: center; justify-content: center;
            color: var(--blue-mid); font-size: .95rem;
        }
        .spec-row .s-info { flex: 1; }
        .spec-row .s-name { font-size: .85rem; font-weight: 600; color: white; }
        .spec-row .s-desc { font-size: .78rem; color: #8899BB; margin-top: 2px; }
        .spec-row .s-badge {
            font-size: .7rem; font-weight: 700; padding: 4px 10px;
            border-radius: 50px; background: rgba(0,198,215,0.15);
            color: var(--cyan);
        }

        .device-visual {
            display: flex; justify-content: center; align-items: center;
        }
        .device-box {
            width: 240px; height: 240px; border-radius: 32px;
            background: linear-gradient(135deg, rgba(29,111,232,0.2), rgba(0,198,215,0.1));
            border: 1.5px solid rgba(255,255,255,0.1);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 12px;
            position: relative;
        }
        .device-box i { font-size: 4rem; color: var(--blue-mid); }
        .device-box span {
            font-family: 'Sora', sans-serif;
            font-size: .85rem; font-weight: 600; color: #8899BB;
        }
        .device-ping {
            position: absolute; top: -8px; right: -8px;
            width: 20px; height: 20px; border-radius: 50%;
            background: var(--cyan);
            box-shadow: 0 0 0 6px rgba(0,198,215,0.2);
            animation: pulse 2s infinite;
        }

        /* ── CTA ── */
        .cta-section {
            padding: 100px 60px;
            text-align: center;
            background: linear-gradient(160deg, #f0f6ff 0%, #e8f8fa 100%);
            position: relative; overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px; border-radius: 50%;
            background: radial-gradient(circle, rgba(29,111,232,0.08), transparent);
            top: 50%; left: 50%; transform: translate(-50%, -50%);
        }
        .cta-section h2 {
            font-size: 2.8rem; font-weight: 800; color: var(--dark);
            margin-bottom: 16px; position: relative;
        }
        .cta-section p {
            color: var(--gray); font-size: 1.05rem;
            margin-bottom: 40px; position: relative;
        }
        .cta-btns { display: flex; gap: 16px; justify-content: center; position: relative; }

        /* ── FOOTER ── */
        footer {
            background: var(--dark);
            padding: 40px 60px;
            display: flex; align-items: center; justify-content: space-between;
        }
        footer .brand { color: white; font-family: 'Sora', sans-serif; font-weight: 700; font-size: 1rem; }
        footer .copy { color: #8899BB; font-size: .82rem; }

        /* ── ANIMATIONS ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-12px); }
        }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(34,197,94,0.4); }
            50%       { box-shadow: 0 0 0 8px rgba(34,197,94,0); }
        }

        .reveal {
            opacity: 0; transform: translateY(30px);
            transition: opacity .6s ease, transform .6s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav id="navbar">
    <a href="#" class="nav-brand">
        <div class="icon-wrap"><i class="fas fa-chair"></i></div>
        Smart Sedentary
    </a>
    <ul class="nav-links">
        <li><a href="#how">Cara Kerja</a></li>
        <li><a href="#features">Fitur</a></li>
        <li><a href="#device">Perangkat</a></li>
    </ul>
    @auth
    <a href="{{ route('dashboard') }}" class="btn-login">{{ auth()->user()->name }} &rarr;</a>
@else
    <a href="{{ route('login') }}" class="btn-login">Login &rarr;</a>
@endauth
</nav>

{{-- HERO --}}
<section class="hero">
    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>

    <div class="hero-content">
        <div class="hero-badge">
            <span></span> Sistem Monitoring Aktif
        </div>
        <h1>Kenali Kebiasaan <em>Dudukmu</em> Sebelum Terlambat</h1>
        <p>Smart Sedentary System memantau postur dan durasi duduk kamu secara real-time menggunakan sensor cerdas, lalu mengingatkan kamu sebelum dampak buruknya terasa.</p>
        <div class="hero-cta">
            <a href="{{ route('login') }}" class="btn-primary">
                <i class="fas fa-sign-in-alt"></i> Masuk ke Dashboard
            </a>
            <a href="#how" class="btn-secondary">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>

    <div class="hero-visual">
        <div style="position:relative;">
            <div class="hero-card-main">
                <div class="card-top">
                    <span class="card-title">Aktivitas Hari Ini</span>
                    <span class="status-dot">Live</span>
                </div>
                <div class="activity-bar">
                    <div class="bar" style="height:30%"></div>
                    <div class="bar active" style="height:70%"></div>
                    <div class="bar active" style="height:90%"></div>
                    <div class="bar" style="height:45%"></div>
                    <div class="bar active" style="height:60%"></div>
                    <div class="bar" style="height:25%"></div>
                    <div class="bar active" style="height:80%"></div>
                    <div class="bar" style="height:35%"></div>
                </div>
                <div class="metric-row">
                    <div class="metric-box">
                        <div class="val">4.2 <span style="font-size:.9rem">jam</span></div>
                        <div class="lbl">Total Duduk</div>
                    </div>
                    <div class="metric-box">
                        <div class="val" style="color:#f59e0b;">87 <span style="font-size:.9rem">%</span></div>
                        <div class="lbl">Waktu Sedentary</div>
                    </div>
                </div>
            </div>

            <div class="float-card fc-1">
                <div class="fc-icon" style="background:#fff0f0;">
                    <i class="fas fa-bell" style="color:#ef4444;"></i>
                </div>
                <div class="fc-text">
                    <strong>Peringatan!</strong>
                    Sudah duduk 2 jam
                </div>
            </div>

            <div class="float-card fc-2">
                <div class="fc-icon" style="background:#f0fff4;">
                    <i class="fas fa-walking" style="color:#22c55e;"></i>
                </div>
                <div class="fc-text">
                    <strong>Yuk Gerak!</strong>
                    Istirahat 5 menit
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS --}}
<div class="stats-bar">
    <div class="stat-item reveal">
        <div class="num">8+ jam</div>
        <div class="desc">Rata-rata duduk orang kantoran per hari</div>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item reveal">
        <div class="num">60%</div>
        <div class="desc">Risiko penyakit kardiovaskular meningkat</div>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item reveal">
        <div class="num">Real-time</div>
        <div class="desc">Data monitoring langsung dari sensor</div>
    </div>
    <div class="stat-divider"></div>
    <div class="stat-item reveal">
        <div class="num">ESP32</div>
        <div class="desc">Powered by IoT hardware terpercaya</div>
    </div>
</div>

{{-- HOW IT WORKS --}}
<section class="section" id="how">
    <div style="text-align:center; margin-bottom:0;">
        <div class="section-label reveal">Cara Kerja</div>
        <h2 class="section-title reveal">Dari Sensor ke Notifikasi,<br>Semua Otomatis</h2>
        <p class="section-sub reveal" style="margin:0 auto;">Sistem bekerja di balik layar 24/7 agar kamu tidak perlu khawatir soal postur lagi.</p>
    </div>
    <div class="how-grid">
        <div class="how-step reveal" data-num="01">
            <div class="step-icon"><i class="fas fa-microchip"></i></div>
            <h3>Sensor Mendeteksi</h3>
            <p>Sensor pada kursi mendeteksi posisi duduk dan durasi secara real-time setiap saat.</p>
        </div>
        <div class="how-step reveal" data-num="02">
            <div class="step-icon"><i class="fas fa-wifi"></i></div>
            <h3>Data Dikirim via WiFi</h3>
            <p>ESP32 mengirim data sensor ke server web melalui koneksi WiFi secara otomatis.</p>
        </div>
        <div class="how-step reveal" data-num="03">
            <div class="step-icon"><i class="fas fa-brain"></i></div>
            <h3>Sistem Menganalisis</h3>
            <p>Backend memproses data, membandingkan dengan threshold yang kamu tetapkan sendiri.</p>
        </div>
        <div class="how-step reveal" data-num="04">
            <div class="step-icon"><i class="fas fa-bell"></i></div>
            <h3>Notifikasi Dikirim</h3>
            <p>Sistem mengirim peringatan via WhatsApp dan buzzer di kursi saat duduk terlalu lama.</p>
        </div>
    </div>
</section>

{{-- FEATURES --}}
<section class="features-section" id="features">
    <div class="features-grid">
        <div>
            <div class="section-label reveal">Fitur Unggulan</div>
            <h2 class="section-title reveal">Semua yang Kamu<br>Butuhkan Ada di Sini</h2>
            <p class="section-sub reveal">Dari monitoring hingga notifikasi, semuanya bisa dikontrol dari satu dashboard.</p>

            <div class="feature-list" style="margin-top:36px;">
                <div class="feature-item reveal">
                    <div class="fi-icon" style="background:#e8f1fd; color:#1D6FE8;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <h4>Monitoring Real-time</h4>
                        <p>Pantau aktivitas duduk secara langsung dengan grafik yang diperbarui otomatis.</p>
                    </div>
                </div>
                <div class="feature-item reveal">
                    <div class="fi-icon" style="background:#f0fff4; color:#22c55e;">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div>
                        <h4>Notifikasi WhatsApp</h4>
                        <p>Terima peringatan langsung di WhatsApp saat kamu duduk melebihi batas waktu.</p>
                    </div>
                </div>
                <div class="feature-item reveal">
                    <div class="fi-icon" style="background:#fff7ed; color:#f59e0b;">
                        <i class="fas fa-history"></i>
                    </div>
                    <div>
                        <h4>Riwayat Aktivitas</h4>
                        <p>Lihat histori lengkap aktivitasmu per hari, minggu, atau bulan kapan saja.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="feature-visual reveal">
            <div class="fv-card">
                <div class="fv-header">
                    <div class="fv-dot" style="background:#ff5f57;"></div>
                    <div class="fv-dot" style="background:#febc2e;"></div>
                    <div class="fv-dot" style="background:#28c840;"></div>
                    <span class="fv-title" style="margin-left:8px;">Dashboard</span>
                </div>

                <div class="fv-chart">
                    <div class="fv-bar" style="height:40%;"></div>
                    <div class="fv-bar on" style="height:75%;"></div>
                    <div class="fv-bar on" style="height:90%;"></div>
                    <div class="fv-bar" style="height:55%;"></div>
                    <div class="fv-bar on" style="height:65%;"></div>
                    <div class="fv-bar" style="height:30%;"></div>
                    <div class="fv-bar on" style="height:80%;"></div>
                </div>

                <div class="fv-stats">
                    <div class="fv-stat">
                        <div class="v">3.5h</div>
                        <div class="l">Duduk Hari Ini</div>
                    </div>
                    <div class="fv-stat">
                        <div class="v" style="color:var(--cyan);">12x</div>
                        <div class="l">Notif Terkirim</div>
                    </div>
                </div>

                <div class="fv-alert">
                    <i class="fas fa-exclamation-triangle"></i>
                    Duduk terlalu lama! Segera bergerak.
                </div>
            </div>
        </div>
    </div>
</section>

{{-- DEVICE --}}
<section class="device-section" id="device">
    <div class="device-grid">
        <div>
            <div class="section-label reveal">Perangkat</div>
            <h2 class="section-title reveal">Hardware yang<br>Powerful & Compact</h2>
            <p class="section-sub reveal">Dibangun di atas ESP32 dengan sensor berkualitas tinggi, ringan, dan mudah dipasang di kursi apapun.</p>

            <div class="device-specs">
                <div class="spec-row reveal">
                    <div class="s-icon"><i class="fas fa-microchip"></i></div>
                    <div class="s-info">
                        <div class="s-name">ESP32 Microcontroller</div>
                        <div class="s-desc">Dual-core 240MHz, WiFi & Bluetooth built-in</div>
                    </div>
                    <span class="s-badge">Core</span>
                </div>
                <div class="spec-row reveal">
                    <div class="s-icon"><i class="fas fa-weight"></i></div>
                    <div class="s-info">
                        <div class="s-name">Pressure Sensor</div>
                        <div class="s-desc">Deteksi tekanan duduk dengan presisi tinggi</div>
                    </div>
                    <span class="s-badge">Sensor</span>
                </div>
                <div class="spec-row reveal">
                    <div class="s-icon"><i class="fas fa-wifi"></i></div>
                    <div class="s-info">
                        <div class="s-name">WiFi Connectivity</div>
                        <div class="s-desc">Kirim data real-time ke server via HTTP</div>
                    </div>
                    <span class="s-badge">Network</span>
                </div>
                <div class="spec-row reveal">
                    <div class="s-icon"><i class="fas fa-volume-up"></i></div>
                    <div class="s-info">
                        <div class="s-name">Buzzer Alert</div>
                        <div class="s-desc">Peringatan suara langsung dari perangkat</div>
                    </div>
                    <span class="s-badge">Output</span>
                </div>
            </div>
        </div>

        <div class="device-visual reveal">
            <div style="position:relative;">
                <div class="device-box">
                    <i class="fas fa-chair"></i>
                    <span>Smart Chair Device</span>
                    <div class="device-ping"></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-section">
    <h2 class="reveal">Siap Mulai Memantau<br>Kesehatanmu?</h2>
    <p class="reveal">Masuk ke dashboard dan lihat data aktivitas dudukmu sekarang.</p>
    <div class="cta-btns reveal">
        <a href="{{ route('login') }}" class="btn-primary">
            <i class="fas fa-sign-in-alt"></i> Login Sekarang
        </a>
        <a href="{{ route('register') }}" class="btn-secondary">
            Daftar Akun Baru
        </a>
    </div>
</section>

{{-- FOOTER --}}
<footer>
    <span class="brand"><i class="fas fa-chair"></i> Smart Sedentary System</span>
    <span class="copy">&copy; {{ date('Y') }} · Sistem Monitoring Sedentary Berbasis IoT</span>
</footer>

<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 20);
    });

    // Reveal on scroll
    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                setTimeout(() => e.target.classList.add('visible'), i * 80);
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });
    reveals.forEach(r => observer.observe(r));
</script>

</body>
</html>