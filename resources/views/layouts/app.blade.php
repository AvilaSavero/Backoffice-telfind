<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Backoffice') - Tel-Find</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Poppins', Arial, sans-serif; background: #efefef; color: #333; display: flex; min-height: 100vh; }
        .sidebar { width: 240px; background: #fff; border-right: 1px solid #ddd; padding: 20px 16px; flex-shrink: 0; }
        .brand { font-size: 26px; font-weight: 700; letter-spacing: 1px; color: #1a1a1a; margin-bottom: 28px; }
        .brand span { color: #e60000; }
        .brand small { display: block; font-size: 9px; letter-spacing: 3px; color: #777; font-weight: 500; }
        .menu-title { font-size: 12px; font-weight: 600; margin: 18px 0 8px; color: #333; border-bottom: 1px solid #f0b9b9; padding-bottom: 6px; }
        .menu { display: block; padding: 10px 14px; border-radius: 6px; color: #444; text-decoration: none; font-size: 14px; margin-bottom: 6px; }
        .menu:hover { background: #fbeaea; }
        .menu.active { background: #ff0000; color: #fff; box-shadow: 0 3px 6px rgba(255,0,0,.3); }
        .content { flex: 1; min-width: 0; }
        .topbar { background: #efefef; border-bottom: 1px solid #ddd; padding: 14px 32px; display: flex; justify-content: flex-end; }
        .user { display: flex; align-items: center; gap: 14px; font-size: 14px; font-weight: 500; text-transform: uppercase; }
        .user form { margin: 0; }
        main { padding: 28px 32px; max-width: 1100px; }
        .greet { font-size: 28px; margin: 0 0 4px; }
        .sub { color: #777; margin: 0 0 24px; font-size: 14px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; }
        .stat { background: #efefef; border-radius: 8px; padding: 16px 18px; box-shadow: 0 1px 4px rgba(0,0,0,.18); }
        .stat span { font-size: 13px; color: #777; }
        .stat strong { display: block; font-size: 32px; margin: 4px 0; }
        .stat small { color: #999; font-size: 11px; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,.12); }
        .card h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #e3e3e3; font-size: 14px; }
        th { background: #fafafa; }
        .btn { display: inline-block; padding: 8px 14px; border: 0; border-radius: 6px; color: #fff; text-decoration: none; cursor: pointer; font-size: 13px; font-family: inherit; }
        .btn-primary { background: #b00000; }
        .btn-warning { background: #f9a825; }
        .btn-danger { background: #c62828; }
        .btn-secondary { background: #607d8b; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
        .alert-success { background: #e8f5e9; color: #1b5e20; }
        .alert-error { background: #ffebee; color: #b71c1c; }
        label { display: block; margin: 12px 0 4px; font-weight: 600; }
        input[type=text], textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-family: inherit; }
        .error-text { color: #b71c1c; font-size: 13px; margin-top: 4px; }
        .actions form { display: inline; }
        @media (max-width: 800px) { .sidebar { display: none; } main { padding: 20px 16px; } }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">Tel<span>-</span>Find<small>LOST &amp; FOUND</small></div>

        <div class="menu-title">UTAMA</div>
        <a href="{{ route('dashboard') }}" class="menu {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

        <div class="menu-title">KELOLA</div>
        <a href="{{ route('kategori.index') }}" class="menu {{ request()->routeIs('kategori.*') ? 'active' : '' }}">Kategori Barang</a>
    </aside>

    <div class="content">
        <div class="topbar">
            <div class="user">
                {{ session('admin.nama') }}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Keluar</button>
                </form>
            </div>
        </div>

        <main>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>