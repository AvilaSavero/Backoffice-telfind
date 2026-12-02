
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Tel-Find</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --red: #ed1c24;
            --red-dark: #b50912;
            --bg: #f3f3f3;
            --white: #ffffff;
            --text: #292929;
            --muted: #858585;
            --border: #e5e5e5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input {
            font-family: inherit;
        }

        /* TOPBAR */

        .topbar {
            height: 108px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            display: flex;
            align-items: center;
            padding: 0 40px 0 28px;
            background: #f1f1f1;
            border-bottom: 1px solid var(--border);
        }

        .topbar-brand {
            width: 243px;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 32px;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -1.5px;
        }

        .brand-name span {
            color: var(--red);
        }

        .brand-tag {
            margin-top: 7px;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 4px;
            color: #555;
        }

        .search-box {
            display: flex;
            align-items: center;
            width: 270px;
            height: 39px;
            padding: 0 12px;
            gap: 10px;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            background: #fafafa;
        }

        .search-box svg {
            width: 17px;
            height: 17px;
            color: #888;
            flex-shrink: 0;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 12px;
            color: var(--text);
        }

        .topbar-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .avatar {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #dedede;
            color: #555;
            font-size: 13px;
            font-weight: 700;
        }

        .admin-name {
            max-width: 190px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .topbar-divider {
            width: 1px;
            height: 23px;
            background: #ddd;
            margin: 0 4px;
        }

        .logout-btn {
            border: none;
            padding: 10px 17px;
            border-radius: 5px;
            background: #e5e5e5;
            color: #444;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .logout-btn:hover {
            background: #d5d5d5;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 108px;
            left: 0;
            bottom: 0;
            z-index: 90;
            width: 271px;
            padding: 25px 20px;
            overflow-y: auto;
            background: #f1f1f1;
            border-right: 1px solid var(--border);
        }

        .sidebar-label {
            padding: 0 4px 10px;
            margin-bottom: 11px;
            border-bottom: 1px solid #dedede;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .5px;
            color: #777;
        }

        .sidebar-label.group-gap {
            margin-top: 27px;
        }

        .nav-link {
            height: 43px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 0 12px;
            margin-bottom: 5px;
            border-radius: 5px;
            color: #555;
            font-size: 12px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .nav-link:hover:not(.disabled) {
            background: #ffe4e4;
            color: var(--red-dark);
        }

        .nav-link.active {
            background: var(--red);
            color: white;
            box-shadow: 0 3px 7px rgba(237, 28, 36, .2);
        }

        .nav-link.disabled {
            color: #aaa;
            cursor: not-allowed;
            opacity: .7;
        }

        .sidebar-footer {
            position: absolute;
            left: 24px;
            right: 24px;
            bottom: 22px;
            padding-top: 13px;
            border-top: 1px solid #ddd;
            color: #999;
            font-size: 10px;
        }

        /* MAIN */

        .main-area {
            min-height: 100vh;
            margin-left: 271px;
            padding-top: 108px;
        }

        .page-content {
            max-width: 1169px;
            margin: auto;
            padding: 38px 47px 55px;
        }

        .page-title {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            line-height: 1.4;
            color: #303030;
        }

        .page-description {
            margin: 7px 0 27px;
            color: #858585;
            font-size: 12px;
            line-height: 1.8;
        }

        .page-description strong {
            color: var(--red-dark);
            font-weight: 600;
        }

        /* ALERT */

        .alert {
            padding: 12px 16px;
            margin-bottom: 18px;
            border-radius: 5px;
            font-size: 12px;
        }

        .alert-success {
            background: #e5f5e8;
            color: #23743a;
        }

        .alert-error {
            background: #ffebeb;
            color: #b50912;
        }

        /* BUTTONS */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 9px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-primary {
            background: var(--red);
            color: white;
        }

        .btn-primary:hover {
            background: var(--red-dark);
        }

        .btn-secondary {
            background: #e6e6e6;
            color: #444;
        }

        .btn-warning {
            background: #fff1d7;
            color: #936000;
        }

        .btn-danger {
            background: #ffe5e5;
            color: #c00000;
        }

        /* CARDS */

        .card {
            padding: 22px;
            border: 1px solid #e2e2e2;
            border-radius: 7px;
            background: #fafafa;
            box-shadow: 0 3px 7px rgba(0,0,0,.05);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 18px;
        }

        .card-header h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .card-subtitle {
            margin: 5px 0 0;
            color: var(--muted);
            font-size: 11px;
        }

        /* DASHBOARD STATS */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin: 28px 0 30px;
        }

        .stat {
            min-height: 120px;
            padding: 17px;
            border: 1px solid #dedede;
            border-radius: 6px;
            background: #fafafa;
            box-shadow: 0 3px 6px rgba(0,0,0,.06);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-label {
            color: #777;
            font-size: 11px;
            font-weight: 500;
        }

        .stat-icon {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border-radius: 6px;
            background: #ffe5e5;
            color: var(--red);
        }

        .stat-icon svg {
            width: 18px;
            height: 18px;
        }

        .stat strong {
            display: block;
            margin-top: 9px;
            font-size: 27px;
            font-weight: 700;
            line-height: 1.2;
        }

        .stat small {
            display: block;
            margin-top: 5px;
            color: #999;
            font-size: 9px;
        }

        /* TABLE */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 620px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e8e8e8;
            font-size: 11px;
            vertical-align: middle;
        }

        th {
            background: #f1f1f1;
            color: #777;
            font-size: 10px;
            font-weight: 600;
        }

        td {
            color: #555;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fff;
        }

        .empty-state {
            padding: 30px;
            text-align: center;
            color: #999;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #eeeeee;
            color: #666;
            font-size: 10px;
        }

        /* FORM */

        label {
            display: block;
            margin: 14px 0 7px;
            font-size: 12px;
            font-weight: 600;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: #fafafa;
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(237,28,36,.08);
        }

        textarea {
            resize: vertical;
        }

        .error-text {
            margin-top: 5px;
            color: #c00000;
            font-size: 11px;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        /* RESPONSIVE */
        input[type="date"], select { width: 100%; padding: 12px 13px; border: 1px solid #ddd; border-radius: 5px; background: #fafafa; font-family: inherit; font-size: 12px; outline: none; }
    input[type="date"]:focus, select:focus { border-color: var(--red); box-shadow: 0 0 0 3px rgba(237,28,36,.08); }
    .toolbar { display: flex; gap: 10px; align-items: center; margin-bottom: 18px; }
    .toolbar input[type="text"] { flex: 1; }
    .toolbar select { width: 160px; }
    .row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .muted { color: var(--muted); }
    .chip { display: inline-block; font-size: 10px; border: 1px solid var(--red); color: var(--red-dark); border-radius: 20px; padding: 3px 10px; text-transform: capitalize; }
    .badge { display: inline-block; font-size: 10px; padding: 4px 10px; border-radius: 20px; background: #eeeeee; color: #666; text-transform: capitalize; }
    .badge-menunggu { background: #fff3cd; color: #856404; }
    .badge-diverifikasi { background: #d1ecf1; color: #0c5460; }
    .badge-diklaim { background: #e2d9f3; color: #4b2e83; }
    .badge-selesai { background: #d4edda; color: #155724; }

        @media(max-width: 1100px) {
            .stats {x
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .page-content {
                padding: 30px 28px 45px;
            }
        }

        @media(max-width: 760px) {
            .topbar {
                height: 80px;
                padding: 0 17px;
            }

            .topbar-brand {
                width: auto;
            }

            .brand-name {
                font-size: 26px;
            }

            .brand-tag {
                font-size: 7px;
            }

            .search-box {
                display: none;
            }

            .admin-name {
                max-width: 100px;
                font-size: 10px;
            }

            .sidebar {
                top: 80px;
                width: 72px;
                padding: 18px 9px;
            }

            .sidebar-label {
                font-size: 0;
                border: none;
                padding: 0;
                margin: 10px 0;
            }

            .sidebar-label::after {
                content: "";
                display: block;
                width: 25px;
                margin: auto;
                border-top: 1px solid #ccc;
            }

            .nav-link {
                justify-content: center;
                padding: 0;
                font-size: 0;
            }

            .nav-link svg {
                width: 22px;
                height: 22px;
            }

            .sidebar-footer {
                display: none;
            }

            .main-area {
                margin-left: 72px;
                padding-top: 80px;
            }

            .page-content {
                padding: 25px 17px 40px;
            }

            .page-title {
                font-size: 23px;
            }
        }

        @media(max-width: 460px) {
            .stats {
                gap: 9px;
            }

            .stat {
                padding: 12px;
                min-height: 105px;
            }

            .stat strong {
                font-size: 23px;
            }

            .card {
                padding: 15px;
            }

            .card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar-divider {
                display: none;
            }

            .avatar {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    <!-- TOPBAR -->
    <header class="topbar">

        <a href="{{ route('dashboard') }}" class="topbar-brand">
            <div class="brand-name">Tel<span>-</span>Find</div>
            <div class="brand-tag">LOST &amp; FOUND</div>
        </a>

        <div class="search-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <circle cx="10.8" cy="10.8" r="6.8"/>
                <path d="m16 16 5 5"/>
            </svg>
            <input type="search" placeholder="Cari menu...">
        </div>

        <div class="topbar-right">

            <div class="avatar">
                {{ strtoupper(substr(session('admin.nama', 'A'), 0, 1)) }}
            </div>

            <span class="admin-name">
                {{ session('admin.nama', 'ADMIN TEL-FIND') }}
            </span>

            <div class="topbar-divider"></div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    Keluar
                </button>
            </form>

        </div>
    </header>


    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-label">UTAMA</div>

        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <rect x="3" y="3" width="8" height="8" rx="1"/>
                <rect x="13" y="3" width="8" height="5" rx="1"/>
                <rect x="13" y="10" width="8" height="11" rx="1"/>
                <rect x="3" y="13" width="8" height="8" rx="1"/>
            </svg>

            Dashboard
        </a>


        <div class="sidebar-label group-gap">KELOLA</div>

        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <rect x="4" y="4" width="16" height="16" rx="2"/>
                <path d="M8 9h8M8 13h8M8 17h5"/>
            </svg>
            Kelola Laporan
        </a>

        <a href="#" class="nav-link disabled" title="Belum tersedia">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M3 7h18v13H3z"/>
                <path d="M8 7V4h8v3M8 12h8"/>
            </svg>
            Pengambilan Barang
        </a>

        <a href="#" class="nav-link disabled" title="Belum tersedia">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M4 19V5M4 19h17"/>
                <path d="m7 15 4-5 4 2 5-7"/>
            </svg>
            Statistik
        </a>

        <div class="sidebar-label group-gap">DATA MASTER</div>

        <a href="#" class="nav-link disabled" title="Belum tersedia">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                <path d="M12 7v5l3 2"/>
            </svg>
            Lokasi
        </a>

        <a href="#" class="nav-link disabled" title="Belum tersedia">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-7h6v7"/>
            </svg>
            Penyimpanan
        </a>

        <a href="{{ route('kategori.index') }}"
           class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H11l9 9-7 7-9-9z"/>
                <circle cx="8" cy="8" r="1"/>
            </svg>

            Kategori
        </a>

        <a href="#" class="nav-link disabled" title="Belum tersedia">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                <circle cx="9" cy="8" r="4"/>
                <path d="M2 21v-2a7 7 0 0 1 14 0v2M16 4a4 4 0 0 1 0 8M19 15a6 6 0 0 1 3 5"/>
            </svg>
            Pengguna
        </a>


        <div class="sidebar-footer">
            Tel-Find Admin Panel
            <br>
            SMK Telkom Purwokerto
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <div class="main-area">

        <main class="page-content">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>
