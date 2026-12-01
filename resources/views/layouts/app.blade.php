<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Backoffice Telfind')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
        header { background: #b71c1c; color: #fff; padding: 16px 32px; font-size: 20px; font-weight: bold; }
        main { max-width: 900px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { text-align: left; padding: 10px; border-bottom: 1px solid #e3e3e3; }
        th { background: #fafafa; }
        .btn { display: inline-block; padding: 8px 14px; border: 0; border-radius: 6px; color: #fff; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-primary { background: #b71c1c; }
        .btn-warning { background: #f9a825; }
        .btn-danger { background: #c62828; }
        .btn-secondary { background: #607d8b; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; }
        .alert-success { background: #e8f5e9; color: #1b5e20; }
        .alert-error { background: #ffebee; color: #b71c1c; }
        label { display: block; margin: 12px 0 4px; font-weight: bold; }
        input[type=text], textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        .error-text { color: #b71c1c; font-size: 13px; margin-top: 4px; }
        .actions form { display: inline; }
    </style>
</head>
<body>
    <header>Backoffice Telfind</header>
    <main>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>