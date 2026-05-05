<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Smart Sedentary System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        :root {
            --blue:     #1D6FE8;
            --blue-mid: #2B83FF;
            --blue-lt:  #E8F1FD;
            --cyan:     #00C6D7;
            --dark:     #0A1628;
            --dark-mid: #112240;
            --gray:     #6B7A99;
        }
        body { font-family: 'DM Sans', sans-serif; background: #F0F5FF; color: var(--dark); margin: 0; }
        h1,h2,h3,h4,h5,.brand-name,.panel-title,.topbar-title { font-family: 'Sora', sans-serif; }

        /* SIDEBAR */
        .sidebar {
            width: 240px; min-height: 100vh;
            background: var(--dark);
            position: fixed; top: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 50; overflow: hidden;
        }
        .sidebar::before {
            content: ''; position: absolute;
            width: 320px; height: 320px; border-radius: 50%;
            background: radial-gradient(circle, rgba(43,131,255,0.18), transparent 70%);
            top: -80px; right: -80px; pointer-events: none;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 12px;
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            position: relative; z-index: 2; text-decoration: none;
        }
        .brand-icon {
            width: 38px; height: 38px; border-radius: 12px;
            background: linear-gradient(135deg, var(--blue), var(--cyan));
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: .95rem; flex-shrink: 0;
            box-shadow: 0 4px 16px rgba(29,111,232,0.4);
        }
        .brand-name { font-size: .92rem; font-weight: 700; color: white; line-height: 1.25; }
        .sidebar-nav { flex: 1; padding: 20px 14px; display: flex; flex-direction: column; gap: 3px; position: relative; z-index: 2; }
        .nav-section-label { font-size: .65rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: rgba(136,153,187,0.55); padding: 12px 12px 6px; }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 14px; border-radius: 14px;
            color: #8899BB; text-decoration: none;
            font-size: .875rem; font-weight: 500;
            transition: background .2s, color .2s;
        }
        .nav-item:hover { background: rgba(255,255,255,0.07); color: white; }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(29,111,232,0.28), rgba(0,198,215,0.14));
            color: white; border: 1px solid rgba(43,131,255,0.22);
        }
        .nav-item.active .nav-icon { color: var(--cyan); }
        .nav-icon { width: 18px; text-align: center; font-size: .9rem; flex-shrink: 0; }
        .sidebar-status {
            padding: 14px 20px; border-top: 1px solid rgba(255,255,255,0.07);
            display: flex; align-items: center; gap: 10px; position: relative; z-index: 2;
        }
        .online-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #22c55e; flex-shrink: 0;
            animation: pg 2s infinite;
        }
        @keyframes pg {
            0%,100% { box-shadow: 0 0 0 0 rgba(34,197,94,.4); }
            50% { box-shadow: 0 0 0 6px rgba(34,197,94,0); }
        }
        .status-text { font-size: .75rem; color: #8899BB; }
        .sidebar-footer { padding: 14px; border-top: 1px solid rgba(255,255,255,0.07); position: relative; z-index: 2; }
        .logout-btn {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 14px; border-radius: 14px;
            color: #f87171; text-decoration: none;
            font-size: .875rem; font-weight: 500; transition: background .2s; width: 100%;
        }
        .logout-btn:hover { background: rgba(248,113,113,0.1); }

        /* MAIN */
        .main-wrapper { margin-left: 240px; min-height: 100vh; display: flex; flex-direction: column; }

        /* TOPBAR */
        .topbar {
            height: 68px;
            background: rgba(255,255,255,0.85); backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(29,111,232,0.08);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 32px; position: sticky; top: 0; z-index: 40;
        }
        .topbar-title { font-size: 1.05rem; font-weight: 700; color: var(--dark); }
        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .topbar-time {
            font-size: .78rem; color: var(--gray);
            background: var(--blue-lt); padding: 5px 14px; border-radius: 20px;
        }
        .user-chip {
            display: flex; align-items: center; gap: 10px;
            padding: 6px 14px 6px 8px; background: white;
            border: 1px solid rgba(29,111,232,0.12); border-radius: 50px;
            box-shadow: 0 2px 8px rgba(29,111,232,0.06);
        }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, var(--blue), var(--cyan));
            display: flex; align-items: center; justify-content: center;
            color: white; font-family: 'Sora', sans-serif; font-size: .8rem; font-weight: 700;
        }
        .user-name { font-size: .82rem; font-weight: 600; color: var(--dark); }

        /* CONTENT */
        .content-area { flex: 1; padding: 32px; }

        /* CARDS & PANELS */
        .stat-card {
            background: white; border-radius: 20px; padding: 24px;
            border: 1px solid rgba(29,111,232,0.07);
            box-shadow: 0 4px 16px rgba(29,111,232,0.06);
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(29,111,232,0.12); }
        .panel {
            background: white; border-radius: 24px;
            border: 1px solid rgba(29,111,232,0.07);
            box-shadow: 0 4px 20px rgba(29,111,232,0.07); overflow: hidden;
        }
        .panel-header {
            padding: 20px 24px 16px; border-bottom: 1px solid rgba(29,111,232,0.07);
            display: flex; align-items: center; justify-content: space-between;
        }
        .panel-title { font-size: .9rem; font-weight: 700; color: var(--dark); }
        .panel-body { padding: 20px 24px; }

        /* BADGES */
        .badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 20px; font-size: .72rem; font-weight: 700; }
        .badge-blue  { background: var(--blue-lt); color: var(--blue); }
        .badge-green { background: #f0fdf4; color: #16a34a; }
        .badge-red   { background: #fff1f2; color: #e11d48; }
        .badge-amber { background: #fffbeb; color: #d97706; }
        .badge-cyan  { background: rgba(0,198,215,0.1); color: #0891b2; }

        /* ICON BOXES */
        .icon-box { width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; }
        .icon-box-blue  { background: var(--blue-lt); color: var(--blue); }
        .icon-box-cyan  { background: rgba(0,198,215,0.1); color: #0891b2; }
        .icon-box-green { background: #f0fdf4; color: #16a34a; }
        .icon-box-amber { background: #fffbeb; color: #d97706; }
        .icon-box-red   { background: #fff1f2; color: #e11d48; }

        /* BUTTONS */
        .btn-primary {
            padding: 10px 24px; border-radius: 50px;
            background: linear-gradient(135deg, var(--blue), var(--blue-mid));
            color: white; font-family: 'Sora', sans-serif; font-size: .82rem; font-weight: 600;
            border: none; cursor: pointer; box-shadow: 0 4px 16px rgba(29,111,232,0.3);
            transition: transform .2s, box-shadow .2s; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(29,111,232,0.4); color: white; }
        .btn-outline {
            padding: 10px 20px; border-radius: 50px;
            border: 1.5px solid rgba(29,111,232,0.2); color: var(--blue);
            font-family: 'Sora', sans-serif; font-size: .82rem; font-weight: 600;
            background: transparent; cursor: pointer; transition: background .2s, border-color .2s;
        }
        .btn-outline:hover { background: var(--blue-lt); border-color: var(--blue); }
        .btn-dark {
            padding: 10px 20px; border-radius: 50px;
            background: var(--dark); color: white;
            font-family: 'Sora', sans-serif; font-size: .82rem; font-weight: 600;
            border: none; cursor: pointer; transition: background .2s;
        }
        .btn-dark:hover { background: var(--dark-mid); }

        /* TABLE */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            font-family: 'Sora', sans-serif; font-size: .7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .08em; color: var(--gray);
            padding: 12px 20px; text-align: left;
            background: #FAFCFF; border-bottom: 1px solid rgba(29,111,232,0.07);
        }
        .data-table td {
            padding: 14px 20px; font-size: .875rem;
            color: var(--dark); border-bottom: 1px solid rgba(29,111,232,0.05);
        }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: #FAFCFF; }

        /* FORM */
        .form-label { font-size: .82rem; font-weight: 600; color: var(--dark); margin-bottom: 8px; display: block; }
        .form-input {
            width: 100%; border: 1.5px solid rgba(29,111,232,0.15);
            border-radius: 14px; padding: 12px 18px;
            font-family: 'DM Sans', sans-serif; font-size: .9rem; color: var(--dark);
            background: white; outline: none; transition: border-color .2s, box-shadow .2s;
        }
        .form-input:focus { border-color: var(--blue); box-shadow: 0 0 0 4px rgba(29,111,232,0.1); }
        .form-hint { font-size: .73rem; color: var(--gray); margin-top: 5px; }

        /* TOGGLE ROW */
        .toggle-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 0; border-bottom: 1px solid rgba(29,111,232,0.06);
        }
        .toggle-row:last-of-type { border-bottom: none; }
        .toggle-label { display: flex; align-items: center; gap: 12px; }
        .toggle-label .tl-text .tl-title { font-size: .88rem; font-weight: 600; color: var(--dark); }
        .toggle-label .tl-text .tl-sub { font-size: .75rem; color: var(--gray); margin-top: 1px; }

        input[type="checkbox"].styled-checkbox {
            width: 44px; height: 24px; appearance: none;
            background: #e2e8f0; border-radius: 50px;
            position: relative; cursor: pointer; transition: background .2s; flex-shrink: 0;
        }
        input[type="checkbox"].styled-checkbox::after {
            content: ''; position: absolute;
            width: 18px; height: 18px; border-radius: 50%;
            background: white; top: 3px; left: 3px;
            transition: transform .2s; box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        input[type="checkbox"].styled-checkbox:checked { background: linear-gradient(135deg, var(--blue), var(--cyan)); }
        input[type="checkbox"].styled-checkbox:checked::after { transform: translateX(20px); }

        /* SUMMARY STRIP */
        .summary-strip {
            background: linear-gradient(135deg, rgba(29,111,232,0.05), rgba(0,198,215,0.05));
            border: 1px solid rgba(29,111,232,0.12); border-radius: 16px;
            padding: 16px 24px; display: flex; gap: 32px; align-items: center;
        }
        .summary-strip .s-val {
            font-family: 'Sora', sans-serif; font-size: 1.25rem; font-weight: 700; color: var(--blue);
        }
        .summary-strip .s-lbl { font-size: .72rem; color: var(--gray); margin-top: 2px; }

        /* PAGE TITLE */
        .page-title { font-size: 1.5rem; font-weight: 800; color: var(--dark); margin-bottom: 6px; }
        .page-sub { font-size: .875rem; color: var(--gray); margin-bottom: 28px; }
    </style>
</head>

<body>

<div class="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="brand-icon"><i class="fas fa-chair"></i></div>
        <span class="brand-name">Smart<br>Sedentary</span>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt nav-icon"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('history') }}" class="nav-item {{ request()->routeIs('history') ? 'active' : '' }}">
            <i class="fas fa-history nav-icon"></i>
            <span>History</span>
        </a>
        <a href="{{ route('notifications') }}" class="nav-item {{ request()->routeIs('notifications') ? 'active' : '' }}">
            <i class="fas fa-bell nav-icon"></i>
            <span>Notifications</span>
        </a>
    </nav>

    <div class="sidebar-status">
        <div class="online-dot"></div>
        <span class="status-text">Sistem Aktif</span>
    </div>

    <div class="sidebar-footer">
        <a href="{{ route('logout') }}" class="logout-btn"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt nav-icon"></i>
            <span>Logout</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
    </div>
</div>

<div class="main-wrapper">
    <div class="topbar">
        <span class="topbar-title">@yield('title', 'Dashboard')</span>
        <div class="topbar-right">
            <span class="topbar-time" id="topbarTime"></span>
            <div class="user-chip">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</div>
                <span class="user-name">{{ Auth::user()->name ?? 'User' }}</span>
            </div>
        </div>
    </div>

    <div class="content-area">
        @yield('content')
    </div>
</div>

<script>
    function updateTime() {
        const now = new Date();
        document.getElementById('topbarTime').textContent = now.toLocaleString('id-ID', { weekday:'short', day:'numeric', month:'short', hour:'2-digit', minute:'2-digit' });
    }
    updateTime(); setInterval(updateTime, 60000);
</script>

</body>
</html>
